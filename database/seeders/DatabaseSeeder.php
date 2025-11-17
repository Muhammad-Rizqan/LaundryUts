<?php

namespace Database\Seeders;

use App\Models\Kostumer;
use App\Models\Order;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $kostumer1 = Kostumer::create([
            'nama' => 'Budi Santoso',
            'telepon' => '081234567890',
            'alamat' => 'Jl. Sudirman No.1, Jakarta'
        ]);

        $kostumer2 = Kostumer::create([
            'nama' => 'Siti Aminah',
            'telepon' => '082345678901',
            'alamat' => 'Jl. Thamrin No.2, Jakarta'
        ]);

        Order::create([
            'kostumer_id' => $kostumer1->id,
            'berat' => 2.5,
            'total_harga' => 15000,
            'status' => 'baru',
            'tanggal_penjemputan' => '2025-11-17'
        ]);

        Order::create([
            'kostumer_id' => $kostumer2->id,
            'berat' => 1.8,
            'total_harga' => 10800,
            'status' => 'diproses'
        ]);

        Order::create([
            'kostumer_id' => $kostumer1->id,
            'berat' => 3.0,
            'total_harga' => 18000,
            'status' => 'selesai'
        ]);
    }
}