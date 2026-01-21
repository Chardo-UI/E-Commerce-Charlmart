<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //
    protected $fillable = [
        'user_id',
        'order_no',
        'status',
        'subtotal',
        'profit',
        'paid_at',
    ];

    public function items()
    {
        return $this->hasMany(\App\Models\OrderItem::class);
    }

}
