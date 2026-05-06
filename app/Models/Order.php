<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'bot_id',
        'customer_name',
        'customer_phone',
        'wa_id',
        'status',
        'total_amount',
        'delivery_address',
        'special_instructions',
        'estimated_delivery_time',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'estimated_delivery_time' => 'datetime',
    ];

    public function bot()
    {
        return $this->belongsTo(Bot::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
