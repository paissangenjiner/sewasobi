<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // User ID 1: Admin
        User::create([
            'name'     => 'Admin SewaSobi',
            'email'    => 'admin@mail.com',
            'password' => Hash::make('123456'),
            'role'     => 'admin',
        ]);

        // User ID 2: Budi (Pemilik Barang)
        User::create([
            'name'     => 'Budi Hobbyist',
            'email'    => 'budi@mail.com',
            'password' => Hash::make('111111'),
            'role'     => 'pemilik',
        ]);

        // User ID 3: Siska (Penyewa) 
        User::create([
            'name'     => 'Siska Explorer',
            'email'    => 'siska@mail.com',
            'password' => Hash::make('111111'),
            'role'     => 'penyewa',
        ]);
    }
}