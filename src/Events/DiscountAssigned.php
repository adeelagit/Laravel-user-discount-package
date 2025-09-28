<?php

namespace Adeela\UserDiscounts\Events;

use Illuminate\Queue\SerializesModels;
use App\Models\User;
use Adeela\UserDiscounts\Models\Discount;

class DiscountAssigned
{
    use SerializesModels;

    public $user;
    public $discount;

    public function __construct(User $user, Discount $discount)
    {
        $this->user = $user;
        $this->discount = $discount;
    }
}
