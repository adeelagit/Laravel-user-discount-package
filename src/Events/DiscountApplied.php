<?php

namespace Adeela\UserDiscounts\Events;

use Illuminate\Queue\SerializesModels;
use App\Models\User;
use Adeela\UserDiscounts\Models\Discount;

class DiscountApplied
{
    use SerializesModels;

    public $user;
    public $discount;
    public $orderReference;
    public $appliedValue;

    public function __construct(User $user, Discount $discount, $orderReference, $appliedValue)
    {
        $this->user = $user;
        $this->discount = $discount;
        $this->orderReference = $orderReference;
        $this->appliedValue = $appliedValue;
    }
}
