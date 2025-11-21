<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'buyer_id',
        'product_id',
        'quantity',
    ];

    /**
     * Get the buyer that owns the cart item.
     */
    public function buyer()
    {
        return $this->belongsTo(\App\Models\Buyer::class);
    }

    /**
     * Get the product for the cart item.
     */
    public function product()
    {
        return $this->belongsTo(\App\Models\Product::class);
    }
}
