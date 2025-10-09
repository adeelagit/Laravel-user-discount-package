<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Discount Stacking Order
    |--------------------------------------------------------------------------
    |
    | Defines in which order multiple discounts should be applied.
    | Options: 'highest_first', 'lowest_first', 'manual'
    |
    */
    'stacking_order' => env('DISCOUNT_STACKING_ORDER', 'highest_first'),

    /*
    |--------------------------------------------------------------------------
    | Maximum Percentage Cap
    |--------------------------------------------------------------------------
    |
    | Maximum allowed discount percentage for stacked discounts.
    | For example, if max_percentage_cap = 50, total discount cannot exceed 50%.
    |
    */
    'max_percentage_cap' => env('DISCOUNT_MAX_PERCENTAGE', 50),

    /*
    |--------------------------------------------------------------------------
    | Rounding Method
    |--------------------------------------------------------------------------
    |
    | How discount amounts should be rounded.
    | Options: 'floor', 'ceil', 'round'
    |
    */
    'rounding' => env('DISCOUNT_ROUNDING', 'round'),
];
