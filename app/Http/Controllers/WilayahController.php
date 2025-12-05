<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kecamatan;
use App\Models\Kelurahan;

class WilayahController extends Controller
{
    public function index()
    {
        // Ambil semua kecamatan beserta kelurahannya
        $kecamatans = Kecamatan::with('kelurahans')->get();
        return view('wilayah', compact('kecamatans'));
    }

    public function store(Request $request)
    { 
        $request->validate([
            'nama_kecamatan' => 'required|string|max:255',
            'nama_kelurahan.*' => 'required|string|max:255',
        ]);

        // Simpan data kecamatan baru
        $kecamatan = Kecamatan::create([
            'nama_kecamatan' => $request->nama_kecamatan,
        ]);

        // Simpan semua kelurahan yang diinput
        foreach ($request->nama_kelurahan as $nama) {
            Kelurahan::create([
                'id_kecamatan' => $kecamatan->id_kecamatan,
                'nama_kelurahan' => $nama,
            ]);
        }

        return redirect()->back()->with('success', 'Data wilayah berhasil disimpan.');
    }

    public function tambahKelurahan(Request $request)
{
    $request->validate([
        'id_kecamatan' => 'required|exists:kecamatans,id_kecamatan',
        'nama_kelurahan' => 'required|string|max:255',
    ]);

    $kelurahan = Kelurahan::create([
        'id_kecamatan' => $request->id_kecamatan,
        'nama_kelurahan' => $request->nama_kelurahan,
    ]);

    return response()->json(['success' => true, 'kelurahan' => $kelurahan]);
}

public function hapusKelurahan($id)
{
    $kelurahan = Kelurahan::findOrFail($id);
    $kelurahan->delete();

    return response()->json(['success' => true]);
}

public function hapusKecamatan($id)
{
    $kecamatan = Kecamatan::findOrFail($id);

    // Hapus semua kelurahan di bawah kecamatan ini
    $kecamatan->kelurahans()->delete();

    // Hapus kecamatannya
    $kecamatan->delete();

    return response()->json(['success' => true]);
}


}
