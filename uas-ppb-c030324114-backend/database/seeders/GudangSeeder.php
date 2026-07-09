<?php

namespace Database\Seeders;

use App\Models\Gudang;
use Illuminate\Database\Seeder;

class GudangSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_gudang' => 'Gudang Banjarmasin Utara',
                'jenis_gudang' => 'Gudang Utama',
                'luas' => 850.50,
                'volume' => 2550.00,
                'keterangan' => 'Gudang pusat penyimpanan barang wilayah Banjarmasin Utara.',
            ],
            [
                'nama_gudang' => 'Gudang Banjarbaru',
                'jenis_gudang' => 'Gudang Cadangan',
                'luas' => 420.00,
                'volume' => 1260.00,
                'keterangan' => 'Digunakan sebagai cadangan saat gudang utama penuh.',
            ],
            [
                'nama_gudang' => 'Gudang Martapura',
                'jenis_gudang' => 'Gudang Transit',
                'luas' => 300.75,
                'volume' => 900.00,
                'keterangan' => 'Titik transit sebelum barang didistribusikan ke Kabupaten Banjar.',
            ],
            [
                'nama_gudang' => 'Gudang Palangka Raya',
                'jenis_gudang' => 'Gudang Utama',
                'luas' => 1020.00,
                'volume' => 3060.50,
                'keterangan' => 'Gudang utama wilayah Kalimantan Tengah.',
            ],
            [
                'nama_gudang' => 'Gudang Kapuas',
                'jenis_gudang' => 'Gudang Cadangan',
                'luas' => 265.25,
                'volume' => 795.00,
                'keterangan' => 'Melayani distribusi wilayah Kapuas dan sekitarnya.',
            ],
            [
                'nama_gudang' => 'Gudang Pelaihari',
                'jenis_gudang' => 'Gudang Transit',
                'luas' => 180.00,
                'volume' => 540.00,
                'keterangan' => 'Gudang transit kecil untuk wilayah Tanah Laut.',
            ],
            [
                'nama_gudang' => 'Gudang Kandangan',
                'jenis_gudang' => 'Gudang Cadangan',
                'luas' => 310.40,
                'volume' => 930.00,
                'keterangan' => null,
            ],
            [
                'nama_gudang' => 'Gudang Amuntai',
                'jenis_gudang' => 'Gudang Utama',
                'luas' => 675.00,
                'volume' => 2025.00,
                'keterangan' => 'Melayani wilayah Hulu Sungai Utara.',
            ],
            [
                'nama_gudang' => 'Gudang Tanjung',
                'jenis_gudang' => 'Gudang Transit',
                'luas' => 210.00,
                'volume' => 630.00,
                'keterangan' => 'Titik transit menuju wilayah Tabalong.',
            ],
            [
                'nama_gudang' => 'Gudang Sampit',
                'jenis_gudang' => 'Gudang Utama',
                'luas' => 940.80,
                'volume' => 2822.40,
                'keterangan' => 'Gudang utama wilayah Kotawaringin Timur.',
            ],
        ];

        foreach ($data as $item) {
            Gudang::create($item);
        }
    }
}
