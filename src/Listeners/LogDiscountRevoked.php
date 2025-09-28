<?php

namespace Adeela\UserDiscounts\Listeners;

use Adeela\UserDiscounts\Events\DiscountRevoked;
use Illuminate\Support\Facades\Log;

class LogDiscountRevoked
{
    public function handle(DiscountRevoked $event)
    {
        Log::info("Discount '{$event->discount->code}' revoked from user ID {$event->user->id}.");
    }
}
