<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripDeparture extends Model
{
    use HasFactory;

    protected $fillable = ['trip_id', 'departure_date', 'return_date', 'quota_available', 'status'];

    protected $casts = [
        'departure_date' => 'date',
        'return_date'    => 'date',
    ];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'departure_id');
    }
}
