<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Container;

class ContainerController extends Controller
{
    public function index()
    {
        // Ambil semua data tong
        $containers = Container::all();
        // Kirim ke view
        return view('containers.index', compact('containers'));
    }
}

class DashboardController extends Controller
{
    public function index()
    {
        // ambil data dari tabel containers
        $total = Container::count();
        $kosong = Container::where('status', 'kosong')->count();
        $berisi = Container::where('status', 'berisi')->count();
        $penuh = Container::where('status', 'penuh')->count();


        // ambil semua data untuk peta
        $containers = Container::all();

        return view('user.dashboard', compact('total', 'kosong', 'berisi', 'penuh', 'containers'));
    }

    // halaman khusus untuk status kosong
    public function kosong()
    {
        $containers = Container::where('status', 'kosong')->get();
        return view('infokosong', compact('containers'));
    }

    // halaman khusus untuk status setengah
    public function setengah()
    {
        $containers = Container::where('status', 'setengah')->get();
        return view('infosetengah', compact('containers'));
    }

    // halaman khusus untuk status penuh
    public function penuh()
    {
        $containers = Container::where('status', 'penuh')->get();
        return view('infopenuh', compact('containers'));
    }

    // halaman khusus untuk semua data (total)
    public function total()
    {
        $containers = Container::all(); // ambil semua data
        return view('infototal', compact('containers'));
    }

   
     

}
