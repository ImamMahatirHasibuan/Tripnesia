<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TripDocumentation extends Model {
    protected $fillable = ['trip_id', 'departure_id', 'file_path', 'caption'];
    public function trip() { return $this->belongsTo(Trip::class); }
    public function departure() { return $this->belongsTo(TripDeparture::class); }
}
