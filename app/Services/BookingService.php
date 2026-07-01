<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Participant;
use App\Models\Promo;
use App\Models\Trip;
use App\Models\TripDeparture;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * BookingService
 *
 * Menangani pembuatan booking dengan row-level locking pada TripDeparture
 * untuk mencegah race condition: dua user melakukan booking pada kuota
 * terakhir secara bersamaan akan menyebabkan overbooking jika tidak dikunci.
 */
class BookingService
{
    /**
     * @throws \RuntimeException jika kuota tidak mencukupi
     */
    public function createBooking(Trip $trip, int $departureId, array $data, int $userId): Booking
    {
        return DB::transaction(function () use ($trip, $departureId, $data, $userId) {
            // lockForUpdate() mengunci row ini sampai transaction selesai,
            // sehingga request booking lain untuk departure yang sama harus menunggu.
            $departure = TripDeparture::where('id', $departureId)
                ->where('trip_id', $trip->id)
                ->lockForUpdate()
                ->firstOrFail();

            $requested = (int) $data['total_participants'];

            if ($departure->quota_available < $requested) {
                throw new \RuntimeException('Kuota tidak mencukupi. Sisa kuota: ' . $departure->quota_available);
            }

            $pricePerPerson = $trip->has_promo && $trip->promo_price ? $trip->promo_price : $trip->price;
            $totalPrice     = $pricePerPerson * $requested;
            $discountAmount = 0;
            $promoId        = null;

            if (!empty($data['promo_code'])) {
                // Lock juga promo row agar usage_count tidak race
                $promo = Promo::where('code', $data['promo_code'])->lockForUpdate()->first();

                if ($promo && $promo->isValid() && $totalPrice >= $promo->min_purchase) {
                    $discountAmount = $promo->calculateDiscount($totalPrice);
                    $totalPrice    -= $discountAmount;
                    $promoId        = $promo->id;
                    $promo->increment('usage_count');
                }
            }

            $booking = Booking::create([
                'booking_code'       => Booking::generateCode(),
                'user_id'            => $userId,
                'trip_id'            => $trip->id,
                'departure_id'       => $departure->id,
                'promo_id'           => $promoId,
                'total_participants' => $requested,
                'price_per_person'   => $pricePerPerson,
                'discount_amount'    => $discountAmount,
                'total_price'        => $totalPrice,
                'contact_phone'      => $data['contact_phone'],
                'emergency_contact'  => $data['emergency_contact'] ?? null,
                'notes'              => $data['notes'] ?? null,
                'status'             => 'pending',
                'expires_at'         => now()->addHours(24),
            ]);

            foreach ($data['participants'] as $p) {
                Participant::create([
                    'booking_id' => $booking->id,
                    'name'       => $p['name'],
                    'gender'     => $p['gender'],
                    'phone'      => $p['phone'] ?? null,
                    'id_number'  => $p['id_number'] ?? null,
                ]);
            }

            // Kurangi kuota di dalam lock yang sama — aman dari race condition
            $departure->decrement('quota_available', $requested);

            Log::info('Booking created', [
                'booking_code' => $booking->booking_code,
                'trip_id'      => $trip->id,
                'departure_id' => $departure->id,
                'participants' => $requested,
            ]);

            return $booking;
        });
    }

    /**
     * Mengembalikan kuota ke departure ketika booking dibatalkan/expired.
     */
    public function releaseQuota(Booking $booking): void
    {
        DB::transaction(function () use ($booking) {
            $departure = TripDeparture::where('id', $booking->departure_id)
                ->lockForUpdate()
                ->first();

            if ($departure) {
                $departure->increment('quota_available', $booking->total_participants);

                if ($departure->status === 'full' && $departure->quota_available > 0) {
                    $departure->update(['status' => 'open']);
                }
            }
        });
    }
}
