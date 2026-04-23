<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// app/Models/CartItem.php
class CartItem extends Model
{
    protected $fillable = [
        'cart_id',
        'product_id',
        'product_variant_id',
        'qty',
        'sku_snapshot',
        'unit_price_snapshot',  // ← nama kolom yang benar (lihat bug 2)
    ];

    public function cart()    { return $this->belongsTo(Cart::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function variant() { return $this->belongsTo(ProductVariant::class, 'product_variant_id'); }
}