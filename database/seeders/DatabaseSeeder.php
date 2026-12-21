<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TipeKamar;
use App\Models\Kamar;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Users
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@kos.com',
            'password' => 'Admin123!',
            'role' => 'admin',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Admin No. 1, Kota',
        ]);

        User::create([
            'name' => 'Budi Setiawan',
            'username' => 'budi',
            'email' => 'budi@kos.com',
            'password' => 'User123!',
            'role' => 'user',
            'no_hp' => '081298765432',
            'alamat' => 'Jl. Mawar No. 5, Kota',
        ]);

        User::create([
            'name' => 'Sari Indah',
            'username' => 'sari',
            'email' => 'sari@kos.com',
            'password' => 'User123!',
            'role' => 'user',
            'no_hp' => '081387654321',
            'alamat' => 'Jl. Melati No. 10, Kota',
        ]);

        // 2. Tipe Kamar
        $standar = TipeKamar::create([
            'nama_tipe' => 'Standar',
            'deskripsi' => 'Kamar ukuran 3x3 meter, kasur single, kipas angin, kamar mandi luar.',
        ]);

        $deluxe = TipeKamar::create([
            'nama_tipe' => 'Deluxe',
            'deskripsi' => 'Kamar ukuran 4x4 meter, kasur queen, AC, TV, kamar mandi dalam.',
        ]);

        $vip = TipeKamar::create([
            'nama_tipe' => 'VIP',
            'deskripsi' => 'Kamar ukuran 5x4 meter, kasur king, AC, TV, water heater, kulkas mini, kamar mandi dalam.',
        ]);

        // 3. Kamar (10 kamar realistis dengan campuran status)
        $kamarData = [
            ['tipe_kamar_id' => $standar->id, 'nomor_kamar' => 'S101', 'harga_bulanan' => 500000, 'fasilitas' => 'Kasur Single, Kipas Angin, Meja Belajar', 'status' => 'tersedia'],
            ['tipe_kamar_id' => $standar->id, 'nomor_kamar' => 'S102', 'harga_bulanan' => 500000, 'fasilitas' => 'Kasur Single, Kipas Angin, Meja Belajar', 'status' => 'terisi'],
            ['tipe_kamar_id' => $standar->id, 'nomor_kamar' => 'S103', 'harga_bulanan' => 550000, 'fasilitas' => 'Kasur Single, Kipas Angin, Lemari Baju', 'status' => 'perbaikan'],
            ['tipe_kamar_id' => $deluxe->id, 'nomor_kamar' => 'D201', 'harga_bulanan' => 1200000, 'fasilitas' => 'AC, Kasur Queen, TV 32 inch, Kamar Mandi Dalam', 'status' => 'tersedia'],
            ['tipe_kamar_id' => $deluxe->id, 'nomor_kamar' => 'D202', 'harga_bulanan' => 1200000, 'fasilitas' => 'AC, Kasur Queen, TV 32 inch, Kamar Mandi Dalam', 'status' => 'tersedia'],
            ['tipe_kamar_id' => $deluxe->id, 'nomor_kamar' => 'D203', 'harga_bulanan' => 1250000, 'fasilitas' => 'AC, Kasur Queen, TV 32 inch, Kmr Mandi Dalam, Balkon', 'status' => 'terisi'],
            ['tipe_kamar_id' => $deluxe->id, 'nomor_kamar' => 'D204', 'harga_bulanan' => 1200000, 'fasilitas' => 'AC, Kasur Queen, TV 32 inch, Kamar Mandi Dalam', 'status' => 'tersedia'],
            ['tipe_kamar_id' => $vip->id, 'nomor_kamar' => 'V301', 'harga_bulanan' => 2000000, 'fasilitas' => 'AC, Kasur King, TV 40 inch, Water Heater, Kulkas Mini', 'status' => 'tersedia'],
            ['tipe_kamar_id' => $vip->id, 'nomor_kamar' => 'V302', 'harga_bulanan' => 2000000, 'fasilitas' => 'AC, Kasur King, TV 40 inch, Water Heater, Kulkas Mini', 'status' => 'terisi'],
            ['tipe_kamar_id' => $vip->id, 'nomor_kamar' => 'V303', 'harga_bulanan' => 2100000, 'fasilitas' => 'AC, Kasur King, TV 40 inch, Water Heater, Kulkas Mini, Sofa', 'status' => 'tersedia'],
        ];

        foreach ($kamarData as $kamar) {
            Kamar::create($kamar);
        }
    }
}
