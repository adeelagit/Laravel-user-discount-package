<?php

namespace Adeela\UserDiscounts\Listeners;

use Adeela\UserDiscounts\Events\DiscountApplied;
use Illuminate\Support\Facades\Log;

class LogDiscountApplied
{
    public function handle(DiscountApplied $event)
    {
        Log::info("Discount '{$event->discount->code}' applied for user ID {$event->user->id}, order '{$event->orderReference}', value: {$event->appliedValue}.");
    }
}
