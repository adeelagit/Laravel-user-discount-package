<?php

use Illuminate\Support\Facades\Route;
use Adeela\UserDiscounts\Models\Discount;
use App\Models\User;


// for testing url
Route::get('discount',function(){
    $service = new \Adeela\UserDiscounts\Services\DiscountService();

    $user = User::factory()->create();

    if (!Discount::exists()) {
        // No discount in the table
        Discount::factory()->count(5)->create();
    }

    // Get a random discount
    $discount = Discount::inRandomOrder()->first();

    // Assign to user
    $service->assign($user, $discount);

    $finalAmount = $service->apply($user, 200, 'ORDER-12345');
    dd("Final amount after discounts: {$finalAmount}");

});

// for seeding discount
Route::get('generate-discount', function(){
    // Create 5 random discounts
    Discount::factory()->count(5)->create();
    dd("Discount seeding completed");
});

