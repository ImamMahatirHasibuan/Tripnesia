<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model {
    protected $fillable = ['booking_id', 'ticket_number', 'qr_code', 'pdf_path'];
    public function booking() { return $this->belongsTo(Booking::class); }
    public static function generateNumber(): string {
        return 'TKT-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));
    }
}
