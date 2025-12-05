<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kecamatan;
use App\Models\Kelurahan;

class KecamatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kecamatans = [
            ['nama_kecamatan' => 'Payakumbuh'],
            ['nama_kecamatan' => 'Harau'],
            ['nama_kecamatan' => 'Lareh Sago Halaban'],
        ];

        foreach ($kecamatans as $kecamatan) {
            $kec = Kecamatan::create($kecamatan);

            // Buat kelurahan untuk setiap kecamatan
            if ($kec->nama_kecamatan == 'Payakumbuh') {
                Kelurahan::create(['nama_kelurahan' => 'Padang Karambia', 'id_kecamatan' => $kec->id_kecamatan]);
                Kelurahan::create(['nama_kelurahan' => 'Balai Jariang', 'id_kecamatan' => $kec->id_kecamatan]);
                Kelurahan::create(['nama_kelurahan' => 'Kubu Gadang', 'id_kecamatan' => $kec->id_kecamatan]);
            } elseif ($kec->nama_kecamatan == 'Harau') {
                Kelurahan::create(['nama_kelurahan' => 'Harau', 'id_kecamatan' => $kec->id_kecamatan]);
                Kelurahan::create(['nama_kelurahan' => 'Pangian', 'id_kecamatan' => $kec->id_kecamatan]);
            } elseif ($kec->nama_kecamatan == 'Lareh Sago Halaban') {
                Kelurahan::create(['nama_kelurahan' => 'Lareh Sago Halaban', 'id_kecamatan' => $kec->id_kecamatan]);
                Kelurahan::create(['nama_kelurahan' => 'Sungai Jambu', 'id_kecamatan' => $kec->id_kecamatan]);
            }
        }
    }
}
