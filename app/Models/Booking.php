<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code', 'user_id', 'trip_id', 'departure_id', 'promo_id',
        'total_participants', 'price_per_person', 'discount_amount', 'total_price',
        'contact_phone', 'emergency_contact', 'notes', 'status', 'expires_at',
    ];

    protected $casts = [
        'price_per_person' => 'decimal:2',
        'discount_amount'  => 'decimal:2',
        'total_price'      => 'decimal:2',
        'expires_at'       => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function departure()
    {
        return $this->belongsTo(TripDeparture::class);
    }

    public function participants()
    {
        return $this->hasMany(Participant::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function ticket()
    {
        return $this->hasOne(Ticket::class);
    }

    public function promo()
    {
        return $this->belongsTo(Promo::class);
    }

    public static function generateCode(): string
    {
        do {
            $code = 'TRP-' . strtoupper(substr(md5(uniqid()), 0, 8));
        } while (self::where('booking_code', $code)->exists());
        return $code;
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending'   => '<span class="badge bg-warning">Pending</span>',
            'paid'      => '<span class="badge bg-info">Paid</span>',
            'confirmed' => '<span class="badge bg-primary">Confirmed</span>',
            'completed' => '<span class="badge bg-success">Completed</span>',
            'cancelled' => '<span class="badge bg-danger">Cancelled</span>',
            'refunded'  => '<span class="badge bg-secondary">Refunded</span>',
            default     => '<span class="badge bg-secondary">' . $this->status . '</span>',
        };
    }
}
