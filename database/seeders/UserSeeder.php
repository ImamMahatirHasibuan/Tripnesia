<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'              => 'Admin Tripnesia',
            'email'             => 'admin@tripnesia.id',
            'password'          => Hash::make('password'),
            'role'              => 'admin',
            'email_verified_at' => now(),
            'phone'             => '081234567890',
        ]);

        // Tour Leader
        $leaders = [
            ['name' => 'Budi Santoso',  'email' => 'budi@tripnesia.id'],
            ['name' => 'Siti Aminah',   'email' => 'siti@tripnesia.id'],
            ['name' => 'Doni Prasetyo', 'email' => 'doni@tripnesia.id'],
        ];

        foreach ($leaders as $l) {
            User::create([
                'name'              => $l['name'],
                'email'             => $l['email'],
                'password'          => Hash::make('password'),
                'role'              => 'tour_leader',
                'email_verified_at' => now(),
                'phone'             => '08' . rand(1000000000, 9999999999),
            ]);
        }

        // Sample customers
        $customers = [
            ['name' => 'Rina Marina',   'email' => 'rina@example.com'],
            ['name' => 'Dimas Prakoso', 'email' => 'dimas@example.com'],
            ['name' => 'Lila Pertiwi',  'email' => 'lila@example.com'],
            ['name' => 'Arif Rahman',   'email' => 'arif@example.com'],
            ['name' => 'Sarah Kusuma',  'email' => 'sarah@example.com'],
        ];

        foreach ($customers as $c) {
            User::create([
                'name'              => $c['name'],
                'email'             => $c['email'],
                'password'          => Hash::make('password'),
                'role'              => 'customer',
                'email_verified_at' => now(),
                'phone'             => '08' . rand(1000000000, 9999999999),
            ]);
        }

        $this->command->info('✅ Users seeded: 1 admin, 3 tour leaders, 5 customers');
    }
}
