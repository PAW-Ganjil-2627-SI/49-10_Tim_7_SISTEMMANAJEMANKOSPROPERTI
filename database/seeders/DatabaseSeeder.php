<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Staff;
use App\Models\Aset;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pengguna (RBAC Demo)
        User::updateOrCreate(
            ['email' => 'admin@kos.com'],
            ['name' => 'Pemilik Kos (Admin)', 'password' => Hash::make('admin123'), 'role' => 'admin']
        );

        User::updateOrCreate(
            ['email' => 'staff@kos.com'],
            ['name' => 'Siti (Housekeeper/Staff)', 'password' => Hash::make('staff123'), 'role' => 'staff']
        );

        $userPenghuni = User::updateOrCreate(
            ['email' => 'penghuni@kos.com'],
            ['name' => 'Febriyan (Penghuni)', 'password' => Hash::make('penghuni123'), 'role' => 'penghuni']
        );

        // 2. Data Dummy Kamar (Case A)
        if (Kamar::count() === 0) {
            Kamar::create([
                'nomor_kamar'   => 'A-101',
                'nama_penghuni' => 'Budi Santoso',
                'tipe_kamar'    => 'Deluxe',
                'harga'         => 1500000,
                'fasilitas'     => 'AC, Kamar Mandi Dalam, Kasur Queen, Lemari',
                'status'        => 'Terisi',
                'keterangan'    => 'Lantai 1 dekat pintu keluar',
            ]);
            Kamar::create([
                'nomor_kamar'   => 'A-102',
                'nama_penghuni' => null,
                'tipe_kamar'    => 'Standard',
                'harga'         => 1000000,
                'fasilitas'     => 'Kipas Angin, Kasur Single, Lemari',
                'status'        => 'Tersedia',
                'keterangan'    => 'Lantai 1 menghadap taman',
            ]);
            Kamar::create([
                'nomor_kamar'   => 'B-201',
                'nama_penghuni' => 'Siti Nurhaliza',
                'tipe_kamar'    => 'VIP',
                'harga'         => 2000000,
                'fasilitas'     => 'AC, Kamar Mandi Dalam, Water Heater, TV, WiFi',
                'status'        => 'Terisi',
                'keterangan'    => 'Lantai 2 dengan balkon',
            ]);
            Kamar::create([
                'nomor_kamar'   => 'B-202',
                'nama_penghuni' => null,
                'tipe_kamar'    => 'Deluxe',
                'harga'         => 1500000,
                'fasilitas'     => 'AC, Kamar Mandi Dalam, Kasur Queen, Meja Belajar',
                'status'        => 'Tersedia',
                'keterangan'    => 'Lantai 2 dekat dapur bersama',
            ]);
        }

        // 3. Data Dummy Staff (Case C)
        if (\App\Models\Staff::count() === 0) {
            $dataStaff = [
                ['Siti Rahmawati', '081234567890', 'Lantai 1', 'Pagi', ['Sapu & Pel', 'Bersihkan Kamar Mandi', 'Buang Sampah'], 'Aktif'],
                ['Agus Prasetyo', '081298765432', 'Area Umum & Parkir', 'Siang', ['Sapu & Pel', 'Buang Sampah'], 'Aktif'],
                ['Dewi Lestari', '081234567803', 'Lantai 2', 'Malam', ['Ganti Sprei'], 'Cuti'],
                ['Budi Hartono', '081234567804', 'Lantai 3', 'Pagi', ['Sapu & Pel', 'Ganti Sprei'], 'Aktif'],
                ['Rina Marlina', '081234567805', 'Dapur Bersama', 'Siang', ['Buang Sampah'], 'Nonaktif'],
            ];

            foreach ($dataStaff as [$nama, $kontak, $area, $shift, $tugas, $status]) {
                \App\Models\Staff::create(compact('nama', 'kontak', 'area', 'shift', 'tugas', 'status'));
            }
        }

        // 4. Data Dummy Aset (Case D)
        if (Aset::count() === 0) {
            Aset::create([
                'nama_barang' => 'AC Split 1PK',
                'merek'       => 'Panasonic',
                'lokasi'      => 'Kamar A-101',
                'kondisi'     => 'Baik',
                'jumlah'      => 1,
            ]);
            Aset::create([
                'nama_barang' => 'Mesin Cuci 8Kg',
                'merek'       => 'LG',
                'lokasi'      => 'Dapur Bersama Lantai 1',
                'kondisi'     => 'Baik',
                'jumlah'      => 2,
            ]);
            Aset::create([
                'nama_barang' => 'Pompa Air Utama',
                'merek'       => 'Shimizu',
                'lokasi'      => 'Ruang Mesin Belakang',
                'kondisi'     => 'Rusak Ringan',
                'jumlah'      => 1,
            ]);
        }

        // 5. Data Dummy Penghuni (Case B)
        if (Penghuni::count() === 0) {
            Penghuni::create([
                'user_id'       => $userPenghuni->id,
                'nik'           => '3201012304990001',
                'nama_lengkap'  => 'Febriyan Pratama',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2001-04-23',
                'pekerjaan'     => 'Mahasiswa',
                'no_hp'         => '081387549643',
                'nama_darurat'  => 'Bapak Pratama',
                'hp_darurat'    => '081298765432',
                'alamat'        => 'Jl. Margonda Raya No. 45, Depok',
                'nomor_kamar'   => 'A-101',
                'tanggal_sewa'  => '2026-01-15',
            ]);
            Penghuni::create([
                'nik'           => '3201011505020002',
                'nama_lengkap'  => 'Rizky Ramadhan',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2002-05-15',
                'pekerjaan'     => 'Mahasiswa',
                'no_hp'         => '081234561122',
                'nama_darurat'  => 'Ibu Ramadhan',
                'hp_darurat'    => '081299887766',
                'alamat'        => 'Jl. Soekarno Hatta No. 12, Bandung',
                'nomor_kamar'   => 'A-102',
                'tanggal_sewa'  => '2026-02-01',
            ]);
            Penghuni::create([
                'nik'           => '3273014408000003',
                'nama_lengkap'  => 'Siti Nurhaliza',
                'jenis_kelamin' => 'Perempuan',
                'tanggal_lahir' => '2000-08-04',
                'pekerjaan'     => 'Karyawan Swasta',
                'no_hp'         => '081345672233',
                'nama_darurat'  => 'Bapak Haliza',
                'hp_darurat'    => '081311223344',
                'alamat'        => 'Jl. Buah Batu No. 88, Bandung',
                'nomor_kamar'   => 'B-201',
                'tanggal_sewa'  => '2026-03-10',
            ]);
            Penghuni::create([
                'nik'           => '3275021211010004',
                'nama_lengkap'  => 'Andi Wijaya',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2001-11-12',
                'pekerjaan'     => 'Freelancer',
                'no_hp'         => '081567893344',
                'nama_darurat'  => 'Ibu Wijaya',
                'hp_darurat'    => '081544332211',
                'alamat'        => 'Jl. Ahmad Yani No. 21, Bekasi',
                'nomor_kamar'   => 'B-202',
                'tanggal_sewa'  => '2026-04-05',
            ]);
        }
    }
}
