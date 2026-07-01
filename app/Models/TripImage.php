<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TripImage extends Model {
    protected $fillable = ['trip_id', 'image', 'order'];
    public function trip() { return $this->belongsTo(Trip::class); }
    public function getUrlAttribute(): string {
        return str_starts_with($this->image, 'http') ? $this->image : asset('storage/' . $this->image);
    }
}
