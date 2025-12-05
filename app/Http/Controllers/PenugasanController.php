<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Container;
use App\Models\Penugasan;
use Illuminate\Http\Request;

class PenugasanController extends Controller
{
    public function index()
    {
        $penggunas = Pengguna::all();
        //$penggunas = Pengguna::aktif()->get();
        //$penggunas = Pengguna::where('status', 'Aktif')->get();
        //$penggunas = Pengguna::where('status', 'Aktif')->get(); // Hanya pengguna Aktif

        $assignments = Penugasan::with(['pengguna.kecamatan','pengguna.kelurahan','tong'])->paginate(10);
        return view('penugasan', compact('penggunas','assignments'));
    }

    // ambil data pengguna -> kecamatan & kelurahan
    public function getPengguna($id)
{
    $pengguna = Pengguna::with(['kecamatan','kelurahan'])->find($id);

    if (!$pengguna) {
        return response()->json(['error' => 'Pengguna tidak ditemukan'], 404);
    }

    return response()->json([
        'id_pengguna'     => $pengguna->id,
        'id_kecamatan'    => $pengguna->id_kecamatan,
        'id_kelurahan'    => $pengguna->id_kelurahan,
        'nama_kecamatan'  => $pengguna->kecamatan->nama_kecamatan ?? '',
        'nama_kelurahan'  => $pengguna->kelurahan->nama_kelurahan ?? '',
    ]);
}


//     public function getPengguna($id)
// {
//     $pengguna = Pengguna::with(['kecamatan','kelurahan'])
//                  ->where('status', 'Aktif') // filter aktif
//                  ->find($id);

//     if (!$pengguna) {
//         return response()->json(['error' => 'Pengguna tidak aktif'], 404);
//     }

//     return response()->json($pengguna);
// }




    // ambil tong berdasarkan kecamatan & kelurahan
    public function getTong($id_kecamatan, $id_kelurahan)
    {
        $tongs = Container::where('id_kecamatan', $id_kecamatan)
                          ->where('id_kelurahan', $id_kelurahan)
                          ->get();
        return response()->json($tongs);
    }

    public function store(Request $request)
{
    $request->validate([
        'pengguna_id' => 'required|exists:pengguna,id',
        'tong_id'     => 'required|array',
        'tong_id.*'   => 'exists:containers,id',
    ]);

    foreach($request->tong_id as $tongId){
        Penugasan::create([
            'pengguna_id' => $request->pengguna_id,
            'tong_id'     => $tongId,
        ]);
    }

    return redirect()->back()->with('success', 'Penugasan berhasil disimpan');
}

    public function destroy($id)
    {
        $penugasan = Penugasan::findOrFail($id);
        $penugasan->delete();

        return redirect()->route('penugasans.index')->with('success', 'Penugasan berhasil dihapus.');
    }


}
