<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'status', 'total', 'customer_info', 'stripe_payment_id'
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'customer_info' => 'array',
    ];

    /**
     * Get the user that owns the order
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the order items
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the formatted total
     */
    public function getFormattedTotalAttribute()
    {
        return '$' . number_format($this->total, 2);
    }

    /**
     * Check if order is paid
     */
    public function isPaid()
    {
        return $this->status !== 'pending' && $this->status !== 'cancelled';
    }
}