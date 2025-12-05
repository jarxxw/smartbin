<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Container;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use App\Models\Pengguna;
use App\Models\Penugasan;

class AdminController extends Controller
{
    // ====================== DASHBOARD ======================
    public function index()
    {
        $kosong = Container::where('status', 'kosong')->count();
        $berisi = Container::where('status', 'berisi')->count();
        $penuh = Container::where('status', 'penuh')->count();
        $total = Container::count();

        $containers = Container::all();

        return view('admin', compact(
            'kosong', 'berisi', 'penuh', 'total', 'containers'
        ));
    }

    // ====================== STATUS TONG ======================
    public function status($status)
    {
        $tongs = Container::where('status', $status)->get();
        return view('status', compact('status', 'tongs'));
    }

    public function total()
    {
        $tongs = Container::all();
        $status = "total";
        return view('status', compact('status', 'tongs'));
    }

    // ====================== DATA TONG ======================
    public function datatong()
    {
        $kecamatans = Kecamatan::all();
        $kelurahans = Kelurahan::all();
        $containers = Container::with(['kecamatan', 'kelurahan'])->get();
        return view('datatong_admin', compact('containers', 'kecamatans','kelurahans'));
    }

    

    public function tambahTong()
    {
        $kecamatans = Kecamatan::all();
        return view('tambahtong_admin', compact('kecamatans'));
    }

    public function getKelurahan($id_kecamatan)
    {
        $kelurahans = Kelurahan::where('id_kecamatan', $id_kecamatan)->get();
        return response()->json($kelurahans);
    }

    // Filter data tong berdasarkan kecamatan dan kelurahan
  public function filterTong(Request $request)
{
    $query = Container::with(['kecamatan', 'kelurahan']);

    if ($request->filled('kecamatan_id')) {
        $query->where('id_kecamatan', $request->kecamatan_id);
    }

    if ($request->filled('kelurahan_id')) {
        $query->where('id_kelurahan', $request->kelurahan_id);
    }

    $data = $query->get();

    // pastikan relasi ikut ter-load
    return response()->json($data->load(['kecamatan', 'kelurahan']));
}
 


    public function storeTong(Request $request)
    {
        $request->validate([
            'id_kecamatan' => ['required', Rule::exists('kecamatans', 'id_kecamatan')],
            'id_kelurahan' => ['required', Rule::exists('kelurahans', 'id_kelurahan')],
            'lokasi'       => 'required|string',
            'kapasitas'    => 'required|integer'
        ]);

        // Generate kode BIN unik
        do {
            $lastContainer = Container::orderBy('id', 'desc')->first();

            if ($lastContainer) {
                $lastNumber = intval(substr($lastContainer->kode, 4));
                $newNumber = $lastNumber + 1;
            } else {
                $newNumber = 1;
            }

            $kode = 'BIN-' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
            $exists = Container::where('kode', $kode)->exists();
        } while ($exists);

        Container::create([
            'kode'         => $kode,
            'id_kecamatan' => $request->id_kecamatan,
            'id_kelurahan' => $request->id_kelurahan,
            'lokasi'       => $request->lokasi,
            'kapasitas'    => $request->kapasitas,
            'persen'       => 0,
            'status'       => 'kosong',
            'update_waktu' => now()
        ]);

        return redirect()->route('data.tong')->with('success', 'Data tong berhasil ditambahkan');
    }

    public function editTong($id)
    {
        $container = Container::findOrFail($id);
        $kecamatans = Kecamatan::all();
        $kelurahans = Kelurahan::where('id_kecamatan', $container->id_kecamatan)->get();

        return view('edit_tong', compact('container', 'kecamatans', 'kelurahans'));
    }

    public function updateTong(Request $request, $id)
    {
        $request->validate([
            'id_kecamatan' => ['required', Rule::exists('kecamatans', 'id_kecamatan')],
            'id_kelurahan' => ['required', Rule::exists('kelurahans', 'id_kelurahan')],
            'lokasi'       => 'required|string',
            'kapasitas'    => 'required|integer'
        ]);

        $container = Container::findOrFail($id);
        $container->update([
            'id_kecamatan' => $request->id_kecamatan,
            'id_kelurahan' => $request->id_kelurahan,
            'lokasi'       => $request->lokasi,
            'kapasitas'    => $request->kapasitas,
            'update_waktu' => now()
        ]);

        return redirect()->route('data.tong')->with('success', 'Data tong berhasil diupdate');
    }

    public function deleteTong($id)
    {
        $container = Container::findOrFail($id);
        $container->delete();

        return redirect()->route('data.tong')->with('success', 'Data tong berhasil dihapus');
    }

    // ====================== PENGGUNA ======================
    public function dataPengguna()
    {
        $penggunas = Pengguna::all();
        return view('pengguna.index', compact('penggunas'));
    }

    public function tambahPengguna()
    {
        return view('pengguna.tambah');
    }

    public function storePengguna(Request $request)
    {
        $request->validate([
            'id_pengguna'  => 'required|string|max:20|unique:penggunas,id_pengguna',
            'nama'         => 'required|string|max:255',
            'password'     => 'required|string|min:6',
            'no_hp'        => 'required|string|max:20',
            'id_kecamatan' => 'required|exists:kecamatans,id_kecamatan',
            'id_kelurahan' => 'required|exists:kelurahans,id_kelurahan',
            'alamat'       => 'required|string|max:255',
            'status'       => 'required|in:Aktif,Tidak Aktif',
        ]);

        Pengguna::create([
            'id_pengguna'  => $request->id_pengguna,
            'nama'         => $request->nama,
            'password'     => bcrypt($request->password),
            'no_hp'        => $request->no_hp,
            'id_kecamatan' => $request->id_kecamatan,
            'id_kelurahan' => $request->id_kelurahan,
            'alamat'       => $request->alamat,
            'status'       => $request->status,
        ]);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil ditambahkan');
    }

    public function editPengguna($id)
    {
        $pengguna = Pengguna::findOrFail($id);
        return view('pengguna.edit', compact('pengguna'));
    }

    public function updatePengguna(Request $request, $id)
    {
        $pengguna = Pengguna::findOrFail($id);

        $request->validate([
            'nama'  => 'required|string|max:255',
            'email' => 'required|email|unique:penggunas,email,' . $pengguna->id,
            'role'  => 'required|string|max:50',
        ]);

        $pengguna->update([
            'nama'  => $request->nama,
            'email' => $request->email,
            'role'  => $request->role,
        ]);

        // Update password jika diisi
        if ($request->filled('password')) {
            $pengguna->update([
                'password' => bcrypt($request->password),
            ]);
        }

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil diperbarui');
    }

    public function deletePengguna($id)
    {
        $pengguna = Pengguna::findOrFail($id);
        $pengguna->delete();

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil dihapus');
    }

    // ====================== PENUGASAN ======================
    public function penugasan()
    {
        $penggunas = Pengguna::all();
        $tongs = Container::all();
        $assignments = Penugasan::with(['pengguna', 'tong'])->get();

        return view('penugasan', compact('penggunas', 'tongs', 'assignments'));
    }

    public function storePenugasan(Request $request)
    {
        $request->validate([
            'pengguna_id' => ['required', Rule::exists('penggunas', 'id')],
            'tong_id'     => ['required', Rule::exists('containers', 'id')],
            'wilayah'     => 'required|string|max:255',
            'kecamatan'   => 'required|string|max:255',
        ]);

        Penugasan::create([
            'pengguna_id' => $request->pengguna_id,
            'tong_id'     => $request->tong_id,
            'wilayah'     => $request->wilayah,
            'kecamatan'   => $request->kecamatan,
        ]);

        return redirect()->route('penugasan')->with('success', 'Penugasan berhasil disimpan');
    }
}
