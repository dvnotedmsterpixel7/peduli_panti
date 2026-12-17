<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Donation;

class DonationSeeder extends Seeder
{
    public function run(): void
    {
        Donation::insert([
            [
                'nominal' => 1000000,
                'payment_method' => 'Transfer Bank',
                'donated_at' => '2026-12-14',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nominal' => 500000,
                'payment_method' => 'QRIS',
                'donated_at' => '2026-12-13',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nominal' => 750000,
                'payment_method' => 'E-Wallet',
                'donated_at' => '2026-12-12',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nominal' => 2500000,
                'payment_method' => 'Transfer Bank',
                'donated_at' => '2026-12-10',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}