<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'user_id'       => 2, // Merujuk ke ID User biasa (Bukan Admin)
                'category_id'   => 1, // Kategori: Fotografi
                'name'          => 'Kamera Mirrorless Sony A6400',
                'price_per_day' => 150000,
                'description'   => 'Lengkap dengan lensa kit 16-50mm, 2 baterai, dan tas. Kondisi 98% mulus.',
                'image'         => 'sony-a6400.jpg',
                'status'        => 'available', //
            ],
            [
                'user_id'       => 2,
                'category_id'   => 2, // Kategori: Outdoor & Camping
                'name'          => 'Tenda Dome Kapasitas 4 Orang',
                'price_per_day' => 50000,
                'description'   => 'Double layer, tahan hujan badai. Merk Consina.',
                'image'         => 'tenda-dome.jpg',
                'status'        => 'available',
            ],
            [
                'user_id'       => 2,
                'category_id'   => 3, // Kategori: Gaming
                'name'          => 'Nintendo Switch OLED Version',
                'price_per_day' => 100000,
                'description'   => 'Sudah termasuk 3 game: Mario Kart, Zelda, dan Animal Crossing.',
                'image'         => 'nintendo-switch.jpg',
                'status'        => 'available',
            ],
            [
                'user_id'       => 2,
                'category_id'   => 5, // Kategori: Fashion & Branded
                'name'          => 'Sepatu Nike Air Jordan 1 Retro',
                'price_per_day' => 125000,
                'description'   => 'Original, size 42. Sangat cocok untuk konten atau acara formal.',
                'image'         => 'nike-jordan.jpg',
                'status'        => 'available',
            ],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}