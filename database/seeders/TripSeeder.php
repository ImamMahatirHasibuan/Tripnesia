<?php

namespace Database\Seeders;

use App\Models\Trip;
use App\Models\TripDeparture;
use App\Models\TripImage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TripSeeder extends Seeder
{
    public function run(): void
    {
        $leader = User::where('role', 'tour_leader')->first();

        $trips = [
            [
                'title'       => 'Labuan Bajo Sailing Trip',
                'destination' => 'Labuan Bajo',
                'location'    => 'NTT',
                'price'       => 1750000,
                'quota'       => 20,
                'duration'    => 3,
                'is_featured' => true,
                'thumbnail'   => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=800&q=80',
                'description' => 'Jelajahi keindahan Labuan Bajo dan sekitarnya dengan pengalaman sailing yang tak terlupakan. Nikmati pemandangan laut biru, pulau-pulau eksotis, dan bertemu dengan komodo Varanus Komodoensis.',
                'meeting_point' => 'Bandara Komodo Labuan Bajo',
                'facilities'    => ['Hotel Bintang 3', 'Kapal Phinisi Privat', 'Snorkeling Equipment', 'Makan 3x Sehari', 'Guide Profesional', 'Asuransi Perjalanan'],
                'itinerary'     => [
                    ['Tiba di Labuan Bajo', 'Check-in hotel', 'Dinner bersama di Labuan Bajo', 'Briefing perjalanan'],
                    ['Boarding kapal pukul 07.00', 'Snorkeling di Pulau Kanawa', 'Makan siang di atas kapal', 'Kunjungi Pulau Padar', 'Sunset di Pink Beach'],
                    ['Sarapan di kapal', 'Kunjungi Pulau Komodo', 'Treking melihat Komodo', 'Balik ke Labuan Bajo', 'Transfer bandara'],
                ],
            ],
            [
                'title'        => 'Bromo Midnight Tour',
                'destination'  => 'Bromo',
                'location'     => 'Jawa Timur',
                'price'        => 450000,
                'quota'        => 30,
                'duration'     => 2,
                'is_bestseller' => true,
                'thumbnail'    => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&q=80',
                'description'  => 'Rasakan sensasi mendaki Bromo saat tengah malam untuk menyaksikan matahari terbit yang memukau di atas lautan awan. Pengalaman yang tidak akan terlupakan seumur hidup!',
                'meeting_point' => 'Terminal Probolinggo',
                'facilities'    => ['Jeep 4WD', 'Guide Lokal', 'Masker', 'Senter', 'Makan Pagi'],
                'itinerary'     => [
                    ['Kumpul di Malang pukul 23.00', 'Perjalanan menuju Bromo', 'Tiba di Penanjakan pukul 03.30', 'Mendaki ke Penanjakan 1', 'Sunrise di Penanjakan'],
                    ['Turun ke lautan pasir', 'Trekking ke kawah Bromo', 'Foto di Bukit Teletubbies', 'Perjalanan pulang siang hari'],
                ],
            ],
            [
                'title'       => 'Belitung Island Hopping',
                'destination' => 'Belitung',
                'location'    => 'Bangka Belitung',
                'price'       => 1250000,
                'quota'       => 15,
                'duration'    => 3,
                'is_featured' => true,
                'thumbnail'   => 'https://images.unsplash.com/photo-1544551763-92ab472cad5d?w=800&q=80',
                'description'  => 'Jelajahi keindahan Belitung yang terkenal dengan batu granit raksasanya, pantai berpasir putih yang bersih, dan air laut sebening kristal.',
                'meeting_point' => 'Bandara HAS Hanandjoeddin Belitung',
                'facilities'    => ['Hotel 3 Malam', 'Speedboat Pribadi', 'Snorkeling Gear', 'Makan 3x Sehari', 'Tour Guide'],
                'itinerary'     => [
                    ['Tiba Belitung', 'Check-in hotel', 'Wisata Kota Tanjung Pandan', 'Museum Kata Andrea Hirata'],
                    ['Island Hopping: Pulau Lengkuas, Pulau Kepayang, Pulau Batu Berlayar', 'Snorkeling di spot terbaik', 'Sunset di Tanjung Kelayang'],
                    ['Sarapan hotel', 'Pantai Tanjung Tinggi', 'Belanja oleh-oleh', 'Transfer bandara'],
                ],
            ],
            [
                'title'       => 'Raja Ampat Explorer',
                'destination' => 'Raja Ampat',
                'location'    => 'Papua Barat',
                'price'       => 3250000,
                'quota'       => 12,
                'duration'    => 4,
                'is_featured' => true,
                'thumbnail'   => 'https://images.unsplash.com/photo-1586968702461-7fc40bf7898b?w=800&q=80',
                'description'  => 'Petualangan ke surga bawah laut Raja Ampat. Snorkeling dan diving di salah satu perairan dengan keanekaragaman hayati laut tertinggi di dunia.',
                'meeting_point' => 'Bandara DEO Sorong',
                'facilities'    => ['Kapal Live-aboard', 'Diving Equipment Lengkap', 'Makan 4x Sehari', 'Divemaster', 'Asuransi'],
                'itinerary'     => [
                    ['Tiba di Sorong', 'Boarding kapal', 'Snorkeling perdana di Arborek'],
                    ['Diving di Mansuar', 'Kunjungi Desa Sauwandarek', 'Sunset di Pianemo'],
                    ['Diving di Cape Kri', 'Kunjungi Pulau Wayag', 'BBQ dinner di pantai'],
                    ['Morning snorkeling', 'Kembali ke Sorong', 'Transfer bandara'],
                ],
            ],
            [
                'title'      => 'Tumpak Sewu & Bromo',
                'destination' => 'Tumpak Sewu',
                'location'    => 'Jawa Timur',
                'price'       => 950000,
                'quota'       => 25,
                'duration'    => 3,
                'has_promo'   => true,
                'promo_price' => 799000,
                'thumbnail'   => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&q=80',
                'description'  => 'Kombinasi dua destinasi epic Jawa Timur: Air Terjun Tumpak Sewu yang megah dan Gunung Bromo dengan pemandangan sunrise terbaik.',
                'meeting_point' => 'Malang Kota',
                'facilities'    => ['Transport Jeep', 'Guide Profesional', 'Makan 2x Sehari', 'Dokumentasi'],
                'itinerary'     => [
                    ['Kumpul Malang pukul 06.00', 'Perjalanan ke Tumpak Sewu', 'Treking turun ke air terjun', 'Berenang di kolam alami', 'Kembali ke base camp'],
                    ['Pagi menuju Bromo', 'Jeep adventure lautan pasir', 'Kawah Bromo', 'Padang Savana', 'Kembali Malang'],
                    ['Free program atau kembali ke kota asal'],
                ],
            ],
            [
                'title'       => 'Nusa Penida West Side',
                'destination' => 'Nusa Penida',
                'location'    => 'Bali',
                'price'       => 850000,
                'quota'       => 20,
                'duration'    => 1,
                'is_bestseller' => true,
                'thumbnail'    => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=800&q=80',
                'description'  => 'Day trip ke sisi barat Nusa Penida, mengunjungi spot-spot Instagram terkenal seperti Kelingking Beach, Angel Billabong, Crystal Bay, dan Broken Beach.',
                'meeting_point' => 'Pelabuhan Sanur Bali',
                'facilities'    => ['Speedboat PP', 'Transport Lokal', 'Guide', 'Snorkeling Gear'],
                'itinerary'     => [
                    ['Berangkat dari Sanur pukul 07.00', 'Kelingking Beach (foto-foto)', 'Broken Beach & Angel Billabong', 'Makan siang seafood lokal', 'Crystal Bay snorkeling', 'Kembali Sanur sore'],
                ],
            ],
            [
                'title'       => 'Komodo Island Adventure',
                'destination' => 'Pulau Komodo',
                'location'    => 'NTT',
                'price'       => 2100000,
                'quota'       => 16,
                'duration'    => 4,
                'is_featured' => true,
                'thumbnail'   => 'https://images.unsplash.com/photo-1586523963981-e0327ee4d8c0?w=800&q=80',
                'description'  => 'Petualangan tak terlupakan ke Taman Nasional Komodo. Bertemu langsung dengan Komodo Raksasa, snorkeling di perairan jernih, dan menikmati keindahan Pink Beach.',
                'meeting_point' => 'Bandara Komodo Labuan Bajo',
                'facilities'    => ['Kapal Kayu Tradisional', 'Makan 3x Sehari', 'Guide Ranger', 'Snorkeling Equipment', 'Tiket Masuk TNKB'],
                'itinerary'     => [
                    ['Tiba Labuan Bajo', 'Check-in kapal', 'Snorkeling Pantai Merah'],
                    ['Pulau Komodo trekking', 'Jumpa Komodo', 'Pink Beach', 'Mancing dan BBQ'],
                    ['Pulau Rinca', 'Snorkeling Batu Bolong', 'Padar Island sunset'],
                    ['Pagi di kapal', 'Kembali Labuan Bajo', 'Transfer bandara'],
                ],
            ],
            [
                'title'       => 'Lombok Rinjani Basecamp',
                'destination' => 'Rinjani',
                'location'    => 'Lombok',
                'price'       => 1450000,
                'quota'       => 14,
                'duration'    => 3,
                'thumbnail'   => 'https://images.unsplash.com/photo-1573790387438-4da905039392?w=800&q=80',
                'description'  => 'Pendakian ke Gunung Rinjani via jalur Sembalun. Nikmati pemandangan Danau Segara Anak yang memukau, air panas alami, dan panorama Lombok dari ketinggian 3.726 mdpl.',
                'meeting_point' => 'Bandara Lombok (BIL)',
                'facilities'    => ['Porter', 'Tenda Camping', 'Sleeping Bag', 'Makan Selama Pendakian', 'P3K', 'Guide Berpengalaman'],
                'itinerary'     => [
                    ['Tiba Lombok', 'Perjalanan ke Sembalun', 'Briefing dan persiapan', 'Istirahat'],
                    ['Start pendakian pukul 06.00', 'Pos 1, 2, 3', 'Camp di Plawangan Sembalun (2.639m)'],
                    ['Summit attack pukul 02.00', 'Puncak Rinjani', 'Turun via Senaru', 'Kembali ke Mataram'],
                ],
            ],
        ];

        $leaders = User::where('role', 'tour_leader')->get();
        $leaderIdx = 0;

        foreach ($trips as $t) {
            $tripData = $t;
            $tripData['slug']           = Str::slug($t['title']) . '-' . time() . rand(100, 999);
            $tripData['tour_leader_id'] = $leaders[$leaderIdx % $leaders->count()]->id;
            $tripData['status']         = 'active';

            $trip = Trip::create($tripData);

            // Add departures (next 3 months)
            for ($i = 1; $i <= 4; $i++) {
                $depDate = now()->addWeeks($i * 2 + rand(0, 6));
                TripDeparture::create([
                    'trip_id'         => $trip->id,
                    'departure_date'  => $depDate,
                    'return_date'     => $depDate->copy()->addDays($t['duration'] - 1),
                    'quota_available' => $t['quota'] - rand(0, (int)($t['quota'] * 0.6)),
                    'status'          => 'open',
                ]);
            }

            $leaderIdx++;
        }

        $this->command->info('✅ ' . count($trips) . ' trips seeded with departures');
    }
}
