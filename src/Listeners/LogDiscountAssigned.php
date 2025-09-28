<?php

namespace Adeela\UserDiscounts\Listeners;

use Adeela\UserDiscounts\Events\DiscountAssigned;
use Illuminate\Support\Facades\Log;

class LogDiscountAssigned
{
    public function handle(DiscountAssigned $event)
    {
        Log::info("Discount '{$event->discount->code}' assigned to user ID {$event->user->id}.");
    }
}
