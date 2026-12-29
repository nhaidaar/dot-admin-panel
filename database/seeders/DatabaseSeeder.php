<?php

namespace Database\Seeders;

use App\Enums\AssetCondition;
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
            ['Laptop Lenovo ThinkPad T480', 'Ruang IT', AssetCondition::Good, null],
            ['Printer Epson L3110', 'Ruang Admin', AssetCondition::MinorDamage, 'Hasil cetak bergaris'],
            ['AC Panasonic 1 PK', 'Ruang Meeting', AssetCondition::Good, null],
            ['Kursi Kerja', 'Ruang HRD', AssetCondition::MinorDamage, 'Roda kanan lepas'],
            ['Monitor Samsung 24 Inch', 'Ruang IT', AssetCondition::MajorDamage, 'Tidak menyala'],
            ['Dispenser Miyako', 'Pantry', AssetCondition::Good, null],
            ['Lemari Arsip Besi', 'Ruang Admin', AssetCondition::Good, null],
            ['Telepon Panasonic', 'Resepsionis', AssetCondition::Good, null],
            ['Meja Rapat', 'Ruang Meeting', AssetCondition::Good, null],
            ['Kulkas Sharp', 'Pantry', AssetCondition::Good, null],
            ['Proyektor Epson EB-X06', 'Ruang Meeting', AssetCondition::MinorDamage, 'Gambar mulai redup'],
            ['Mesin Penghancur Kertas', 'Ruang HRD', AssetCondition::Good, null],
            ['Router MikroTik', 'Ruang IT', AssetCondition::Good, null],
            ['Meja Kerja', 'Ruang Admin', AssetCondition::Good, null],
            ['Scanner Canon LiDE 300', 'Ruang Admin', AssetCondition::MajorDamage, 'Sensor tidak bergerak'],
            ['Kamera Logitech C920', 'Ruang Meeting', AssetCondition::Good, null],
            ['Kursi Tunggu', 'Resepsionis', AssetCondition::Good, null],
            ['Printer HP LaserJet', 'Ruang HRD', AssetCondition::MinorDamage, 'Kertas sering tersangkut'],
            ['Microwave Sharp', 'Pantry', AssetCondition::Good, null],
            ['Monitor LG 24 Inch', 'Ruang IT', AssetCondition::Good, null],
            ['UPS APC 650 VA', 'Ruang IT', AssetCondition::MajorDamage, 'Baterai bocor'],
            ['Papan Tulis Magnetik', 'Ruang Meeting', AssetCondition::Good, null],
            ['Lemari Dokumen', 'Ruang HRD', AssetCondition::MinorDamage, 'Kunci pintu macet'],
            ['Mesin Absensi Fingerspot', 'Resepsionis', AssetCondition::Good, null],
            ['Laptop Asus VivoBook 14', 'Ruang Admin', AssetCondition::Good, null],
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
