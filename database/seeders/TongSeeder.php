<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tong;

class TongSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['lokasi' => 'Pasar Payakumbuh', 'status' => 'Kosong'],
            ['lokasi' => 'Balai Jariang', 'status' => 'Berisi'],
            ['lokasi' => 'Kampus Unand', 'status' => 'Hampir Penuh'],
            ['lokasi' => 'Lapangan Kubu Gadang', 'status' => 'Penuh'],
            ['lokasi' => 'Terminal Bukik Sibaluik', 'status' => 'Berisi'],
        ];

        foreach ($data as $tong) {
            Tong::create($tong);
        }
    }
}
