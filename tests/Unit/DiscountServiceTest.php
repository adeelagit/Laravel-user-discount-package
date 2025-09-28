<?php

namespace Adeela\UserDiscounts\Tests\Unit;

use Tests\TestCase;
use Adeela\UserDiscounts\Services\DiscountService;
use Adeela\UserDiscounts\Models\Discount;
use Adeela\UserDiscounts\Models\UserDiscount;
use App\Models\User;
use Illuminate\Support\Facades\Log;


class DiscountServiceTest extends TestCase
{

    /** @test */
public function it_applies_percentage_discount_correctly()
{
    $user = User::factory()->create();

    $discount = Discount::create([
        'code' => 'Save20',
        'name' => 'Save 20%',
        'type'       => 'percentage',
        'value'      => 20,
        'active'     => 1,
        'starts_at'  => now()->subDay(),
        'ends_at'    => now()->addDay(),
    ]);

    // assign discount to user
    UserDiscount::create([
        'user_id'     => $user->id,
        'discount_id' => $discount->id,
        'used'        => 0,
    ]);

    $service = new DiscountService();

    $finalAmount = $service->apply($user, 100, 'ORDER-12345');
    Log::info($service->apply($user, 100, 'ORDER-12345'));
    $this->assertEquals(80, $finalAmount);

    // Assert DB updates
    $this->assertDatabaseHas('user_discounts', [
        'user_id'     => $user->id,
        'discount_id' => $discount->id,
        'used'        => 1,
    ]);

    $this->assertDatabaseHas('discount_audits', [
        'user_id'         => $user->id,
        'discount_id'     => $discount->id,
        'order_reference' => 'ORDER-12345',
    ]);
}

}
