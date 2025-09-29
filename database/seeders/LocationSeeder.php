<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locations = [
            // Crime Scenes
            [
                'location_name' => 'Rumah Susun Pontianak',
                'address' => 'Jl. Ahmad Yani No. 123, Pontianak',
                'district' => 'Pontianak Selatan',
                'regency' => 'Kota Pontianak',
                'province' => 'Kalimantan Barat',
                'latitude' => -0.0263,
                'longitude' => 109.3425,
                'location_type' => 'crime_scene',
            ],
            [
                'location_name' => 'Warung Kopi Malam',
                'address' => 'Jl. Gajah Mada No. 45, Singkawang',
                'district' => 'Singkawang Tengah',
                'regency' => 'Kota Singkawang',
                'province' => 'Kalimantan Barat',
                'latitude' => 0.9092,
                'longitude' => 108.9849,
                'location_type' => 'crime_scene',
            ],
            [
                'location_name' => 'Terminal Bus Ketapang',
                'address' => 'Jl. Merdeka No. 78, Ketapang',
                'district' => 'Ketapang',
                'regency' => 'Ketapang',
                'province' => 'Kalimantan Barat',
                'latitude' => -1.8333,
                'longitude' => 109.9833,
                'location_type' => 'crime_scene',
            ],

            // Warehouses
            [
                'location_name' => 'Gudang Logistik PT. Maju',
                'address' => 'Jl. Industri No. 12, Pontianak',
                'district' => 'Pontianak Utara',
                'regency' => 'Kota Pontianak',
                'province' => 'Kalimantan Barat',
                'latitude' => -0.0167,
                'longitude' => 109.3333,
                'location_type' => 'warehouse',
            ],
            [
                'location_name' => 'Depot Bahan Bangunan',
                'address' => 'Jl. Raya Sintang No. 89, Sintang',
                'district' => 'Sintang',
                'regency' => 'Sintang',
                'province' => 'Kalimantan Barat',
                'latitude' => 0.0833,
                'longitude' => 111.5000,
                'location_type' => 'warehouse',
            ],

            // Courts
            [
                'location_name' => 'Pengadilan Negeri Pontianak',
                'address' => 'Jl. Sultan Syarif Abdurrahman No. 1, Pontianak',
                'district' => 'Pontianak Kota',
                'regency' => 'Kota Pontianak',
                'province' => 'Kalimantan Barat',
                'latitude' => -0.0333,
                'longitude' => 109.3333,
                'location_type' => 'court',
            ],
            [
                'location_name' => 'Pengadilan Negeri Singkawang',
                'address' => 'Jl. Diponegoro No. 15, Singkawang',
                'district' => 'Singkawang Selatan',
                'regency' => 'Kota Singkawang',
                'province' => 'Kalimantan Barat',
                'latitude' => 0.9000,
                'longitude' => 108.9833,
                'location_type' => 'court',
            ],

            // Prisons
            [
                'location_name' => 'Lembaga Pemasyarakatan Pontianak',
                'address' => 'Jl. Raya Landak No. 5, Pontianak',
                'district' => 'Pontianak Barat',
                'regency' => 'Kota Pontianak',
                'province' => 'Kalimantan Barat',
                'latitude' => -0.0500,
                'longitude' => 109.3167,
                'location_type' => 'prison',
            ],
            [
                'location_name' => 'Rutan Singkawang',
                'address' => 'Jl. Veteran No. 20, Singkawang',
                'district' => 'Singkawang Utara',
                'regency' => 'Kota Singkawang',
                'province' => 'Kalimantan Barat',
                'latitude' => 0.9167,
                'longitude' => 108.9833,
                'location_type' => 'prison',
            ],
        ];

        foreach ($locations as $location) {
            Location::create($location);
        }
    }
}
