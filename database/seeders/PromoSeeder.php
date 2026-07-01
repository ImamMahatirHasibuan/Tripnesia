<?php

namespace Database\Seeders;

use App\Models\Promo;
use Illuminate\Database\Seeder;

class PromoSeeder extends Seeder
{
    public function run(): void
    {
        $promos = [
            [
                'code'         => 'WELCOME10',
                'name'         => 'Selamat Datang',
                'description'  => 'Diskon 10% untuk booking pertamamu',
                'type'         => 'percentage',
                'discount'     => 10,
                'max_discount' => 200000,
                'min_purchase' => 500000,
                'usage_limit'  => 100,
                'start_date'   => now()->startOfMonth(),
                'end_date'     => now()->addMonths(3),
                'status'       => 'active',
            ],
            [
                'code'         => 'LIBURAN50K',
                'name'         => 'Promo Liburan',
                'description'  => 'Potongan Rp 50.000 untuk semua trip',
                'type'         => 'fixed',
                'discount'     => 50000,
                'max_discount' => null,
                'min_purchase' => 300000,
                'usage_limit'  => 200,
                'start_date'   => now()->startOfMonth(),
                'end_date'     => now()->addMonths(2),
                'status'       => 'active',
            ],
            [
                'code'         => 'EARLYBIRD',
                'name'         => 'Early Bird 15%',
                'description'  => 'Diskon 15% untuk pemesanan jauh hari',
                'type'         => 'percentage',
                'discount'     => 15,
                'max_discount' => 300000,
                'min_purchase' => 1000000,
                'usage_limit'  => 50,
                'start_date'   => now()->startOfMonth(),
                'end_date'     => now()->addMonth(),
                'status'       => 'active',
            ],
        ];

        foreach ($promos as $promo) {
            Promo::create($promo);
        }

        $this->command->info('✅ 3 promos seeded');
    }
}
