<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaction;
use Carbon\Carbon;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        // Contoh: Siska menyewa kamera selama 3 hari
        Transaction::create([
            'user_id'     => 3, // ID Siska (Penyewa)
            'item_id'     => 1, // Kamera Sony (Harga 150rb/hari)
            'start_date'  => Carbon::now()->addDays(1),
            'end_date'    => Carbon::now()->addDays(4),
            'total_price' => 450000, // 3 hari x 150.000
            'status'      => 'pending' // Menunggu approval pemilik barang
        ]);

        // Contoh: Transaksi yang sudah selesai
        Transaction::create([
            'user_id'     => 3,
            'item_id'     => 2, // Tenda Dome (Harga 50rb/hari)
            'start_date'  => Carbon::now()->subDays(10),
            'end_date'    => Carbon::now()->subDays(8),
            'total_price' => 100000,
            'status'      => 'finished'
        ]);
    }
}