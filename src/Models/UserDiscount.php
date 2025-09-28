<?php

namespace Adeela\UserDiscounts\Models;

use Illuminate\Database\Eloquent\Model;

class UserDiscount extends Model
{
    protected $table = 'user_discounts';

    protected $fillable = [
        'user_id', 'discount_id', 'used'
    ];

    protected $casts = [
        'used' => 'boolean',
    ];

    public function discount()
    {
        return $this->belongsTo(Discount::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
