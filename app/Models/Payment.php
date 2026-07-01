<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'booking_id', 'payment_method', 'transaction_id', 'midtrans_order_id',
        'amount', 'status', 'midtrans_response', 'paid_at', 'proof_image',
    ];

    protected $casts = [
        'midtrans_response' => 'array',
        'paid_at'           => 'datetime',
        'amount'            => 'decimal:2',
    ];

    public function booking() { return $this->belongsTo(Booking::class); }
}
