<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['email' => 'admin@example.com'], [
            'name' => 'Admin',
            'password' => 'inventaris123',
        ]);

        $assets = [
            ['Laptop Lenovo ThinkPad T480', 'Ruang IT', 'Baik', null],
            ['Printer Epson L3110', 'Ruang Admin', 'Rusak Ringan', 'Hasil cetak bergaris'],
            ['AC Panasonic 1 PK', 'Ruang Meeting', 'Baik', null],
            ['Kursi Kerja', 'Ruang HRD', 'Rusak Ringan', 'Roda kanan lepas'],
            ['Monitor Samsung 24 Inch', 'Ruang IT', 'Rusak Berat', 'Tidak menyala'],
            ['Dispenser Miyako', 'Pantry', 'Baik', null],
            ['Lemari Arsip Besi', 'Ruang Admin', 'Baik', null],
            ['Telepon Panasonic', 'Resepsionis', 'Baik', null],
            ['Meja Rapat', 'Ruang Meeting', 'Baik', null],
            ['Kulkas Sharp', 'Pantry', 'Baik', null],
            ['Proyektor Epson EB-X06', 'Ruang Meeting', 'Rusak Ringan', 'Gambar mulai redup'],
            ['Mesin Penghancur Kertas', 'Ruang HRD', 'Baik', null],
            ['Router MikroTik', 'Ruang IT', 'Baik', null],
            ['Meja Kerja', 'Ruang Admin', 'Baik', null],
            ['Scanner Canon LiDE 300', 'Ruang Admin', 'Rusak Berat', 'Sensor tidak bergerak'],
            ['Kamera Logitech C920', 'Ruang Meeting', 'Baik', null],
            ['Kursi Tunggu', 'Resepsionis', 'Baik', null],
            ['Printer HP LaserJet', 'Ruang HRD', 'Rusak Ringan', 'Kertas sering tersangkut'],
            ['Microwave Sharp', 'Pantry', 'Baik', null],
            ['Monitor LG 24 Inch', 'Ruang IT', 'Baik', null],
            ['UPS APC 650 VA', 'Ruang IT', 'Rusak Berat', 'Baterai bocor'],
            ['Papan Tulis Magnetik', 'Ruang Meeting', 'Baik', null],
            ['Lemari Dokumen', 'Ruang HRD', 'Rusak Ringan', 'Kunci pintu macet'],
            ['Mesin Absensi Fingerspot', 'Resepsionis', 'Baik', null],
            ['Laptop Asus VivoBook 14', 'Ruang Admin', 'Baik', null],
        ];

        foreach ($assets as $i => [$name, $room, $condition, $notes]) {
            $location = Location::firstOrCreate(['name' => $room]);

            Asset::firstOrCreate(['code' => sprintf('INV-%03d', $i + 1)], [
                'name' => $name,
                'location_id' => $location->id,
                'condition' => $condition,
                'notes' => $notes,
            ]);
        }
    }
}
