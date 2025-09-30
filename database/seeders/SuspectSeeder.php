<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Suspect;
use Carbon\Carbon;

class SuspectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suspectsData = [
            [
                'full_name' => 'Rudi Hartono',
                'nik' => '6171031204850004',
                'alias' => 'Rudi',
                'father_name' => 'Hartono Suryadi',
                'nationality' => 'Indonesia',
                'date_of_birth' => '1985-04-12',
                'birth_place' => 'Ketapang',
                'age' => 40,
                'address' => 'Jl. Sudirman No. 89, Ketapang',
                'occupation' => 'Pedagang',
                'phone_number' => '085512345678',
                'gender' => 'male',
            ],
            [
                'full_name' => 'Maya Sari',
                'nik' => '6171074508920005',
                'alias' => 'Maya',
                'father_name' => 'Sari Wijaya',
                'nationality' => 'Indonesia',
                'date_of_birth' => '1992-08-15',
                'birth_place' => 'Pontianak',
                'age' => 33,
                'address' => 'Jl. Ahmad Yani No. 156, Pontianak',
                'occupation' => 'Karyawan Swasta',
                'phone_number' => '085612345678',
                'gender' => 'female',
            ],
            [
                'full_name' => 'Joko Susilo',
                'nik' => '6171032801760006',
                'alias' => 'Joko',
                'father_name' => 'Susilo Bambang',
                'nationality' => 'Indonesia',
                'date_of_birth' => '1976-01-28',
                'birth_place' => 'Sanggau',
                'age' => 49,
                'address' => 'Jl. Gatot Subroto No. 234, Sanggau',
                'occupation' => 'Sopir Truk',
                'phone_number' => '085712345678',
                'gender' => 'male',
            ],
            [
                'full_name' => 'Dewi Kartika',
                'nik' => '6171071503950007',
                'alias' => 'Dewi',
                'father_name' => 'Kartika Sari',
                'nationality' => 'Indonesia',
                'date_of_birth' => '1995-03-15',
                'birth_place' => 'Sambas',
                'age' => 30,
                'address' => 'Jl. Pahlawan No. 78, Sambas',
                'occupation' => 'Guru',
                'phone_number' => '085812345678',
                'gender' => 'female',
            ],
            [
                'full_name' => 'Bambang Sutrisno',
                'nik' => '6171030501880008',
                'alias' => 'Bambang',
                'father_name' => 'Sutrisno Hadi',
                'nationality' => 'Indonesia',
                'date_of_birth' => '1988-01-05',
                'birth_place' => 'Singkawang',
                'age' => 37,
                'address' => 'Jl. Imam Bonjol No. 345, Singkawang',
                'occupation' => 'Buruh Bangunan',
                'phone_number' => '085912345678',
                'gender' => 'male',
            ],
            [
                'full_name' => 'Sari Indah',
                'nik' => '6171072209900009',
                'alias' => 'Sari',
                'father_name' => 'Indah Permata',
                'nationality' => 'Indonesia',
                'date_of_birth' => '1990-09-22',
                'birth_place' => 'Pontianak',
                'age' => 35,
                'address' => 'Jl. Teuku Umar No. 123, Pontianak',
                'occupation' => 'Penjaga Toko',
                'phone_number' => '086012345678',
                'gender' => 'female',
            ],
            [
                'full_name' => 'Agus Prasetyo',
                'nik' => '6171031807820010',
                'alias' => 'Agus',
                'father_name' => 'Prasetyo Wibowo',
                'nationality' => 'Indonesia',
                'date_of_birth' => '1982-07-18',
                'birth_place' => 'Ketapang',
                'age' => 43,
                'address' => 'Jl. Diponegoro No. 456, Ketapang',
                'occupation' => 'Nelayan',
                'phone_number' => '086112345678',
                'gender' => 'male',
            ],
            [
                'full_name' => 'Rina Wulandari',
                'nik' => '6171073004930011',
                'alias' => 'Rina',
                'father_name' => 'Wulandari Sari',
                'nationality' => 'Indonesia',
                'date_of_birth' => '1993-04-30',
                'birth_place' => 'Sanggau',
                'age' => 32,
                'address' => 'Jl. Merdeka No. 567, Sanggau',
                'occupation' => 'Perawat',
                'phone_number' => '086212345678',
                'gender' => 'female',
            ],
            [
                'full_name' => 'Eko Wijaya',
                'nik' => '6171031201960012',
                'alias' => 'Eko',
                'father_name' => 'Wijaya Santoso',
                'nationality' => 'Indonesia',
                'date_of_birth' => '1996-01-12',
                'birth_place' => 'Pontianak',
                'age' => 29,
                'address' => 'Jl. Gajah Mada No. 678, Pontianak',
                'occupation' => 'Karyawan Bank',
                'phone_number' => '086312345678',
                'gender' => 'male',
            ],
            [
                'full_name' => 'Lina Marlina',
                'nik' => '6171072508970013',
                'alias' => 'Lina',
                'father_name' => 'Marlina Sari',
                'nationality' => 'Indonesia',
                'date_of_birth' => '1997-08-25',
                'birth_place' => 'Sambas',
                'age' => 28,
                'address' => 'Jl. Ahmad Dahlan No. 789, Sambas',
                'occupation' => 'Mahasiswa',
                'phone_number' => '086412345678',
                'gender' => 'female',
            ],
        ];

        foreach ($suspectsData as $suspectData) {
            Suspect::firstOrCreate(
                ['nik' => $suspectData['nik']], 
                $suspectData
            );
        }

        $this->command->info('Successfully seeded 10 additional suspects!');
    }
}
