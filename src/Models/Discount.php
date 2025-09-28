<?php

namespace Adeela\UserDiscounts\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Adeela\UserDiscounts\Database\Factories\DiscountFactory;

class Discount extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'name', 'type', 'value', 'max_discount',
        'starts_at', 'ends_at', 'active'
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'active' => 'boolean',
    ];

    /**
     * Users assigned to this discount
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_discounts')
                    ->withPivot('used')
                    ->withTimestamps();
    }

    /**
     * Discount usage audits
     */
    public function audits()
    {
        return $this->hasMany(DiscountAudit::class);
    }

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory()
    {
        return DiscountFactory::new();
    }
}
