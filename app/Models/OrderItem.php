<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    public function product()
    {
        return $this->belongsTo(\App\Models\Product::class);
    }
    protected $fillable = [
        'order_id',
        'product_id',
        'qty',
        'cost_price',
        'sell_price',
        'line_total',
        'line_profit',
    ];



}
