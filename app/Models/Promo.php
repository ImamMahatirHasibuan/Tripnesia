<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'name', 'description', 'type', 'discount',
        'max_discount', 'min_purchase', 'usage_limit', 'usage_count',
        'start_date', 'end_date', 'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'discount'   => 'decimal:2',
    ];

    public function bookings() { return $this->hasMany(Booking::class); }

    public function isValid(): bool
    {
        if ($this->status !== 'active') return false;
        if (now()->lt($this->start_date) || now()->gt($this->end_date)) return false;
        if ($this->usage_limit && $this->usage_count >= $this->usage_limit) return false;
        return true;
    }

    public function calculateDiscount(float $amount): float
    {
        if ($this->type === 'percentage') {
            $disc = $amount * ($this->discount / 100);
            if ($this->max_discount) $disc = min($disc, $this->max_discount);
            return $disc;
        }
        return min($this->discount, $amount);
    }
}
