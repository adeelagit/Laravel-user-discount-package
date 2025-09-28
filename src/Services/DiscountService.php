<?php

namespace Adeela\UserDiscounts\Services;

use App\Models\User;
use Adeela\UserDiscounts\Models\Discount;
use Adeela\UserDiscounts\Models\UserDiscount;
use Adeela\UserDiscounts\Models\DiscountAudit;
use Carbon\Carbon;
use Adeela\UserDiscounts\Events\DiscountAssigned;
use Illuminate\Support\Facades\Event;
use Adeela\UserDiscounts\Events\DiscountRevoked;
use Adeela\UserDiscounts\Events\DiscountApplied;
use Illuminate\Support\Facades\DB;

class DiscountService
{
    /**
     * Assign a discount to a user
     */
    public function assign(User $user, Discount $discount)
    {
        $userDiscount = UserDiscount::firstOrCreate([
            'user_id'     => $user->id,
            'discount_id' => $discount->id,
        ]);

        Event::dispatch(new DiscountAssigned($user, $discount));

        return $userDiscount;
    }

    /**
     * Revoke a discount from a user
     */
    public function revoke(User $user, Discount $discount)
    {
        $deleted = UserDiscount::where('user_id', $user->id)
            ->where('discount_id', $discount->id)
            ->delete();

        Event::dispatch(new DiscountRevoked($user, $discount));

        return $deleted;
    }

    /**
     * Check if user is eligible for a discount
     */
    public function eligibleFor(User $user, Discount $discount): bool
    {
        if (!$discount->active) return false;

        $now = Carbon::now();
        if ($discount->starts_at && $discount->starts_at > $now) return false;
        if ($discount->ends_at && $discount->ends_at < $now) return false;

        $userDiscount = UserDiscount::where('user_id', $user->id)
            ->where('discount_id', $discount->id)
            ->where('used', false)
            ->first();

        return $userDiscount !== null;
    }

    /**
     * Apply all eligible discounts for a user on a given amount
     */
    public function apply(User $user, float $amount, string $orderRef): float
    {
        if (!$orderRef) {
            throw new \Exception("Order reference is required for idempotency.");
        }

        return DB::transaction(function() use ($user, $amount, $orderRef) {

            $discounts = $user->discounts()
                ->where('used', false)
                ->where('active', true)
                ->get()
                ->filter(fn($discount) => $this->eligibleFor($user, $discount));

            $stackingOrder = config('userdiscounts.stacking_order', 'highest_first');
            if ($stackingOrder === 'highest_first') {
                $discounts = $discounts->sortByDesc('value');
            } elseif ($stackingOrder === 'lowest_first') {
                $discounts = $discounts->sortBy('value');
            }

            $totalDiscountValue = 0;

            foreach ($discounts as $discount) {

                $alreadyApplied = DiscountAudit::where('discount_id', $discount->id)
                    ->where('user_id', $user->id)
                    ->where('order_reference', $orderRef)
                    ->exists();

                if ($alreadyApplied) continue;

                if ($discount->usage_limit) {
                    $usedCount = DiscountAudit::where('discount_id', $discount->id)
                        ->where('user_id', $user->id)
                        ->count();
                    if ($usedCount >= $discount->usage_limit) continue;
                }

                $discountValue = $discount->type === 'percentage'
                    ? ($amount * ($discount->value / 100))
                    : $discount->value;

                $maxCap = config('userdiscounts.max_percentage_cap', 50);
                if ($discount->type === 'percentage' && $discountValue > ($amount * $maxCap / 100)) {
                    $discountValue = $amount * $maxCap / 100;
                }

                $rounding = config('userdiscounts.rounding', 'round');
                switch ($rounding) {
                    case 'floor':
                        $discountValue = floor($discountValue);
                        break;
                    case 'ceil':
                        $discountValue = ceil($discountValue);
                        break;
                    default:
                        $discountValue = round($discountValue, 2);
                        break;
                }

                $totalDiscountValue += $discountValue;

                UserDiscount::where('user_id', $user->id)
                    ->where('discount_id', $discount->id)
                    ->lockForUpdate()
                    ->update(['used' => 1]);

                DiscountAudit::firstOrCreate([
                    'discount_id'    => $discount->id,
                    'user_id'        => $user->id,
                    'order_reference'=> $orderRef,
                ], [
                    'applied_value'  => $discountValue,
                ]);

                Event::dispatch(new DiscountAssigned($user, $discount));
            }

            return max($amount - $totalDiscountValue, 0);
        });
    }


}
