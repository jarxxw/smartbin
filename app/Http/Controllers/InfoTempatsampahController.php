<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Container;
use App\Models\Kecamatan;
use App\Models\Kelurahan;

class InfoTempatsampahController extends Controller
{
    /**
     * 🔹 Dashboard utama (User)
     */
    public function index(Request $request)
    {
        $kecamatanId = $request->input('kecamatan_id');
        $kelurahanId = $request->input('kelurahan_id');

        // Ambil semua kecamatan untuk dropdown
        $kecamatans = Kecamatan::all();

        // Ambil kelurahan berdasarkan kecamatan yang dipilih
        $kelurahans = collect();
        if ($kecamatanId) {
            $kelurahans = Kelurahan::where('id_kecamatan', $kecamatanId)->get();
        }

        // Query data tong sampah
        $query = Container::with(['kecamatan', 'kelurahan']);

        if ($kecamatanId) {
            $query->where('id_kecamatan', $kecamatanId);
        }

        if ($kelurahanId) {
            $query->where('id_kelurahan', $kelurahanId);
        }

        // Ambil hasil filter
        $containers = $query->get();

        // Hitung total berdasarkan hasil filter
        $kosong = $containers->where('status', 'Kosong')->count();
        $berisi = $containers->where('status', 'Berisi')->count();
        $penuh  = $containers->where('status', 'Penuh')->count();
        $total  = $containers->count();

        return view('user.dashboard', compact(
            'kecamatans',
            'kelurahans',
            'containers',
            'kosong',
            'berisi',
            'penuh',
            'total',
            'kecamatanId',
            'kelurahanId'
        ));
    }

    public function info()
    {
        // ambil semua container (untuk map/list)
        $containers = Container::all();

        // hitung berdasarkan status
        $kosong       = Container::where('status', 'Kosong')->get();
        $berisi       = Container::where('status', 'Berisi')->get();
        $penuh        = Container::where('status', 'Penuh')->get();

        // total semua alat
        $total = Container::count();

        // kirim ke view
        return view('info', compact(
            'containers',
            'kosong',
            'berisi',
            'penuh',
            'total'
        ));
    }

    /**
     * 🔹 Ambil kelurahan berdasarkan kecamatan (AJAX)
     */
    public function getKelurahan($id)
    {
        $kelurahans = Kelurahan::where('id_kecamatan', $id)
            ->get(['id_kelurahan as id', 'nama_kelurahan']);

        return response()->json($kelurahans);
    }

    

    /**
     * 🔹 Filter data untuk chart & card via AJAX
     */
    public function filter(Request $request)
    {
        $kecamatanId = $request->input('kecamatan_id');
        $kelurahanId = $request->input('kelurahan_id');

        $query = Container::query();

        if ($kecamatanId) {
            $query->where('id_kecamatan', $kecamatanId);
        }

        if ($kelurahanId) {
            $query->where('id_kelurahan', $kelurahanId);
        }

        $containers = $query->get();

        // Hitung ulang data hasil filter
        $kosong = $containers->where('status', 'Kosong')->count();
        $berisi = $containers->where('status', 'Berisi')->count();
        $penuh  = $containers->where('status', 'Penuh')->count();
        $total  = $containers->count();

        return response()->json([
            'kosong' => $kosong,
            'berisi' => $berisi,
            'penuh'  => $penuh,
            'total'  => $total,
        ]);
    }

    /**
     * 🔹 Filter kontainer untuk map via AJAX
     */
    public function filterTong(Request $request)
    {
        $query = Container::with(['kecamatan', 'kelurahan']);

        if ($request->filled('kecamatan_id')) {
            $query->where('id_kecamatan', $request->kecamatan_id);
        }

        if ($request->filled('kelurahan_id')) {
            $query->where('id_kelurahan', $request->kelurahan_id);
        }

        return response()->json($query->get());
    }

    // 🔹 Kategori per status (dengan filter Kecamatan & Kelurahan)
    // public function kosong(Request $request)
    // {
    //     $query = Container::where('status', 'Kosong')
    //         ->with(['kecamatan', 'kelurahan']);

    //     if ($request->filled('kecamatan_id')) {
    //         $query->where('id_kecamatan', $request->kecamatan_id);
    //     }

    //     if ($request->filled('kelurahan_id')) {
    //         $query->where('id_kelurahan', $request->kelurahan_id);
    //     }

    //     $data = $query->get();
    //     return view('user.infokosong', compact('data'));
    // }
    public function kosong(Request $request)
{
    $query = Container::where('status', 'Kosong')
        ->with(['kecamatan', 'kelurahan', 'penugasan.pengguna']); // 👈 tambahan

    if ($request->filled('kecamatan_id')) {
        $query->where('id_kecamatan', $request->kecamatan_id);
    }

    if ($request->filled('kelurahan_id')) {
        $query->where('id_kelurahan', $request->kelurahan_id);
    }

    $data = $query->get();
    return view('user.infokosong', compact('data'));
}


    public function berisi(Request $request)
    {
        $query = Container::where('status', 'Berisi')
            ->with(['kecamatan', 'kelurahan']);

        if ($request->filled('kecamatan_id')) {
            $query->where('id_kecamatan', $request->kecamatan_id);
        }

        if ($request->filled('kelurahan_id')) {
            $query->where('id_kelurahan', $request->kelurahan_id);
        }

        $data = $query->get();
        return view('user.infoberisi', compact('data'));
    }

    public function penuh(Request $request)
    {
        $query = Container::where('status', 'Penuh')
            ->with(['kecamatan', 'kelurahan']);

        if ($request->filled('kecamatan_id')) {
            $query->where('id_kecamatan', $request->kecamatan_id);
        }

        if ($request->filled('kelurahan_id')) {
            $query->where('id_kelurahan', $request->kelurahan_id);
        }

        $data = $query->get();
        return view('user.infopenuh', compact('data'));
    }

    public function total(Request $request)
    {
        $query = Container::with(['kecamatan', 'kelurahan']);

        if ($request->filled('kecamatan_id')) {
            $query->where('id_kecamatan', $request->kecamatan_id);
        }

        if ($request->filled('kelurahan_id')) {
            $query->where('id_kelurahan', $request->kelurahan_id);
        }

        $data = $query->get();  
        $total = $data->count();

        return view('user.infototal', compact('total', 'data'));
    }
}
