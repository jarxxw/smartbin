<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Container;
use App\Models\Kecamatan;
use App\Models\Kelurahan;

class ContainerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil kecamatan dan kelurahan yang sudah ada
        $payakumbuh = Kecamatan::where('nama_kecamatan', 'Payakumbuh')->first();
        $harau = Kecamatan::where('nama_kecamatan', 'Harau')->first();
        $lareh = Kecamatan::where('nama_kecamatan', 'Lareh Sago Halaban')->first();

        if ($payakumbuh) {
            $padangKarambia = Kelurahan::where('nama_kelurahan', 'Padang Karambia')->where('id_kecamatan', $payakumbuh->id_kecamatan)->first();
            $balaiJariang = Kelurahan::where('nama_kelurahan', 'Balai Jariang')->where('id_kecamatan', $payakumbuh->id_kecamatan)->first();
            $kubuGadang = Kelurahan::where('nama_kelurahan', 'Kubu Gadang')->where('id_kecamatan', $payakumbuh->id_kecamatan)->first();

            if ($padangKarambia) {
                Container::create([
                    'kode' => 'CONT-001',
                    'lokasi' => 'Pasar Payakumbuh',
                    'id_kecamatan' => $payakumbuh->id_kecamatan,
                    'id_kelurahan' => $padangKarambia->id_kelurahan,
                    'kapasitas' => 100,
                    'persen' => 50,
                    'status' => 'Berisi',
                ]);
            }

            if ($balaiJariang) {
                Container::create([
                    'kode' => 'CONT-002',
                    'lokasi' => 'Balai Jariang',
                    'id_kecamatan' => $payakumbuh->id_kecamatan,
                    'id_kelurahan' => $balaiJariang->id_kelurahan,
                    'kapasitas' => 100,
                    'persen' => 20,
                    'status' => 'Kosong',
                ]);
            }

            if ($kubuGadang) {
                Container::create([
                    'kode' => 'CONT-003',
                    'lokasi' => 'Lapangan Kubu Gadang',
                    'id_kecamatan' => $payakumbuh->id_kecamatan,
                    'id_kelurahan' => $kubuGadang->id_kelurahan,
                    'kapasitas' => 100,
                    'persen' => 90,
                    'status' => 'Hampir Penuh',
                ]);
            }
        }

        if ($harau) {
            $harauKel = Kelurahan::where('nama_kelurahan', 'Harau')->where('id_kecamatan', $harau->id_kecamatan)->first();
            if ($harauKel) {
                Container::create([
                    'kode' => 'CONT-004',
                    'lokasi' => 'Kampus Unand',
                    'id_kecamatan' => $harau->id_kecamatan,
                    'id_kelurahan' => $harauKel->id_kelurahan,
                    'kapasitas' => 100,
                    'persen' => 100,
                    'status' => 'Penuh',
                ]);
            }
        }

        if ($lareh) {
            $larehKel = Kelurahan::where('nama_kelurahan', 'Lareh Sago Halaban')->where('id_kecamatan', $lareh->id_kecamatan)->first();
            if ($larehKel) {
                Container::create([
                    'kode' => 'CONT-005',
                    'lokasi' => 'Terminal Bukik Sibaluik',
                    'id_kecamatan' => $lareh->id_kecamatan,
                    'id_kelurahan' => $larehKel->id_kelurahan,
                    'kapasitas' => 100,
                    'persen' => 30,
                    'status' => 'Berisi',
                ]);
            }
        }
    }
}
