<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    protected $fillable = ['booking_id', 'name', 'gender', 'phone', 'id_number', 'emergency_contact', 'is_attended'];

    protected $casts = ['is_attended' => 'boolean'];

    public function booking() { return $this->belongsTo(Booking::class); }
}
