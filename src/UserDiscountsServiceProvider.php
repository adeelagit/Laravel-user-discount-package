<?php

namespace Adeela\UserDiscounts;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use Adeela\UserDiscounts\Events\DiscountAssigned;
use Adeela\UserDiscounts\Events\DiscountRevoked;
use Adeela\UserDiscounts\Events\DiscountApplied;
use Adeela\UserDiscounts\Listeners\LogDiscountAssigned;
use Adeela\UserDiscounts\Listeners\LogDiscountRevoked;
use Adeela\UserDiscounts\Listeners\LogDiscountApplied;
use App\Models\User;
use Adeela\UserDiscounts\Models\Discount;

class UserDiscountsServiceProvider extends ServiceProvider
{

    public function boot()
    {
        // Publish config for customization
        $this->publishes([
            __DIR__.'/../config/userdiscounts.php' => config_path('userdiscounts.php'),
        ], 'config');

        // Publish migrations
        $this->loadMigrationsFrom(__DIR__.'/database/migrations');

        // route for test
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');

        $this->loadFactoriesFrom(__DIR__ . '/database/factories');

        Event::listen(
            DiscountAssigned::class,
            LogDiscountAssigned::class
        );

        Event::listen(
            DiscountRevoked::class,
            LogDiscountRevoked::class
        );

        Event::listen(
            DiscountApplied::class,
            LogDiscountApplied::class
        );
        
        // Dynamically add discounts relation to User
        User::resolveRelationUsing('discounts', function ($userModel) {
            return $userModel->belongsToMany(
                Discount::class,
                'user_discounts'
            )->withPivot('used');
        });

    }

    public function register()
    {
        
    }
}
