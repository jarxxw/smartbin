<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Container;

class InfoTempatsampahController extends Controller
{
    // Dashboard utama
    public function index()
    {
        // ambil semua container (untuk map/list)
        $containers = Container::all();

        // hitung berdasarkan status
        $kosong       = Container::where('status', 'Kosong')->count();
        $berisi       = Container::where('status', 'Berisi')->count();
        $hampir_penuh = Container::where('status', 'Hampir Penuh')->count();
        $penuh        = Container::where('status', 'Penuh')->count();

        // total semua alat
        $total = Container::count();

        // kirim ke view
        return view('user.dashboard', compact(
            'kosong',
            'berisi',
            'hampir_penuh',
            'penuh',
            'total',
            'containers'
        ));
    }

    // Kategori Kosong
    public function kosong()
    {
        $data = Container::where('status', 'Kosong')->get();
        return view('user.infokosong', compact('data'));
    }

    // Kategori Berisi
    public function berisi()
    {
        $data = Container::where('status', 'Berisi')->get();
        return view('user.infoberisi', compact('data'));
    }

    // Kategori Hampir Penuh
    public function hampirPenuh()
    {
        $data = Container::where('status', 'Hampir Penuh')->get();
        return view('user.infohampirpenuh', compact('data'));
    }

    // Kategori Penuh
    public function penuh()
    {
        $data = Container::where('status', 'Penuh')->get();
        return view('user.infopenuh', compact('data'));
    }

    // Tambahan: Halaman khusus untuk TOTAL
    public function total()
    {
        $total = Container::count();
        $data  = Container::all(); // kalau mau tampilkan semua list juga

        return view('user.infototal', compact('total', 'data'));
    }

    // Halaman info dengan data dari database
    public function info()
    {
        // ambil semua container (untuk map/list)
        $containers = Container::all();

        // hitung berdasarkan status
        $kosong       = Container::where('status', 'Kosong')->get();
        $berisi       = Container::where('status', 'Berisi')->get();
        $hampir_penuh = Container::where('status', 'Hampir Penuh')->get();
        $penuh        = Container::where('status', 'Penuh')->get();

        // total semua alat
        $total = Container::count();

        // kirim ke view
        return view('info', compact(
            'containers',
            'kosong',
            'berisi',
            'hampir_penuh',
            'penuh',
            'total'
        ));
    }
}
