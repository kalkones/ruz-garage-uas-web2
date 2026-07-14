<?php

namespace Database\Seeders;

use App\Models\ServiceType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Ruz Garage ',
            'email' => 'admin@Ruz Garage .test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'User Demo',
            'email' => 'user@Ruz Garage .test',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        $types = [
            ['name' => 'Ganti Oli Mesin', 'interval_km' => 3000, 'interval_months' => 3, 'description' => 'Penggantian oli mesin rutin.'],
            ['name' => 'Servis Besar / Tune Up', 'interval_km' => 10000, 'interval_months' => 6, 'description' => 'Pemeriksaan menyeluruh mesin dan komponen utama.'],
            ['name' => 'Ganti Ban', 'interval_km' => 20000, 'interval_months' => 24, 'description' => 'Penggantian ban depan/belakang.'],
            ['name' => 'Ganti Aki', 'interval_km' => null, 'interval_months' => 18, 'description' => 'Penggantian aki/accu kendaraan.'],
            ['name' => 'Ganti Kampas Rem', 'interval_km' => 15000, 'interval_months' => 12, 'description' => 'Penggantian kampas rem depan/belakang.'],
        ];

        foreach ($types as $type) {
            ServiceType::create($type);
        }
    }
}
