<?php

namespace Adeela\UserDiscounts\Models;

use Illuminate\Database\Eloquent\Model;

class DiscountAudit extends Model
{
    protected $table = 'discount_audits';
    protected $fillable = [
        'discount_id', 'user_id', 'order_reference', 'applied_value'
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
