<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Container;

class ContainerController extends Controller
{
    // ========== BAGIAN API ==========
    // Ambil semua data (API)
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Container::all()
        ]);
    }

    // Simpan / update data (API)
    public function update(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string',
            'lokasi' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'kapasitas' => 'nullable|integer',
            'persen' => 'required|numeric',
            'update_waktu' => 'nullable|date',
        ]);

        // ===== Tentukan status berdasarkan persen =====
        if ($validated['persen'] == 0) {
            $status = 'Kosong';
        } elseif ($validated['persen'] >= 1 && $validated['persen'] <= 50) {
            $status = 'Berisi';
        } elseif ($validated['persen'] >= 60 && $validated['persen'] <= 80) {
            $status = 'Hampir Penuh';
        } elseif ($validated['persen'] >= 90) {
            $status = 'Penuh';
        } else {
            $status = 'Berisi'; // default
        }

        $validated['status'] = $status;

        $container = Container::updateOrCreate(
            ['kode' => $validated['kode']],
            $validated
        );

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil disimpan',
            'data' => $container
        ]);
    }

    // ========== BAGIAN WEB ==========
    // Dashboard ringkasan (untuk Blade view pertama kali)
    public function dashboard()
    {
        $jumlahKosong = Container::where('status', 'Kosong')->count();
        $jumlahBerisi = Container::where('status', 'Berisi')->count();
        $jumlahHampir = Container::where('status', 'Hampir Penuh')->count();
        $jumlahPenuh  = Container::where('status', 'Penuh')->count();
        $total        = Container::count();

        $containers = Container::all();

        return view('user.dashboard', compact(
            'jumlahKosong',
            'jumlahBerisi',
            'jumlahHampir',
            'jumlahPenuh',
            'total',
            'containers'
        ));
    }

    // API untuk data dashboard (dipakai JS auto-refresh)
    public function getDashboardData()
    {
        $jumlahKosong = Container::where('status', 'Kosong')->count();
        $jumlahBerisi = Container::where('status', 'Berisi')->count();
        $jumlahHampir = Container::where('status', 'Hampir Penuh')->count();
        $jumlahPenuh  = Container::where('status', 'Penuh')->count();
        $total        = Container::count();

        return response()->json([
            'kosong'       => $jumlahKosong,
            'berisi'       => $jumlahBerisi,
            'hampir_penuh' => $jumlahHampir,
            'penuh'        => $jumlahPenuh,
            'total'        => $total,
        ]);
    }

    // Tampilkan daftar sesuai status
    public function byStatus($status)
    {
        $data = Container::where('status', $status)->get();
        return view('user.info', compact('data', 'status'));
    }

    public function listView()
    {
        // Ambil semua data tong dari database
        $containers = \App\Models\Container::all();

        // Kirim data ke view Blade
        return view('datatong_admin', compact('containers'));
    }

}
