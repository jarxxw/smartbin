<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    public function create()
    {
        $lastUser = Pengguna::orderBy('id_pengguna', 'desc')->first();
        $newId = $lastUser ? 'DB-' . str_pad((int)substr($lastUser->id_pengguna, 3) + 1, 3, '0', STR_PAD_LEFT) : 'DB-001';

        $kecamatans = Kecamatan::all();

        return view('tambahpengguna_admin', compact('newId', 'kecamatans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|max:50',
            'password' => 'required|min:6',
            'no_hp' => 'required|max:18',
            'id_kecamatan' => 'required|exists:kecamatans,id_kecamatan',
            'id_kelurahan' => 'required|exists:kelurahans,id_kelurahan',
            'alamat' => 'required',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        $lastUser = Pengguna::orderBy('id_pengguna', 'desc')->first();
        $newId = $lastUser ? 'DB-' . str_pad((int)substr($lastUser->id_pengguna, 3) + 1, 3, '0', STR_PAD_LEFT) : 'DB-001';

        Pengguna::create([
            'id_pengguna' => $newId,
            'nama' => $validated['nama'],
            'password' => $validated['password'],
            'no_hp' => $validated['no_hp'],
            'id_kecamatan' => $validated['id_kecamatan'],
            'id_kelurahan' => $validated['id_kelurahan'],
            'alamat' => $validated['alamat'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil ditambahkan!');
    }

    public function index(Request $request)
    {
        $query = Pengguna::with(['kecamatan', 'kelurahan']);

        // Search
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('id_pengguna', 'like', '%' . $request->search . '%')
                  ->orWhere('no_hp', 'like', '%' . $request->search . '%');
            });
        }

        // Filter kecamatan
        if ($request->kecamatan) {
            $query->where('id_kecamatan', $request->kecamatan);
        }

        // Filter kelurahan
        if ($request->kelurahan) {
            $query->where('id_kelurahan', $request->kelurahan);
        }

        // Pagination
        $pengguna = $query->paginate(2)->appends($request->all());

        $kecamatans = Kecamatan::all();
        $kelurahans = Kelurahan::all();

        return view('pengguna_admin', compact('pengguna', 'kecamatans', 'kelurahans'));
    }

    public function edit($id)
    {
        $pengguna = Pengguna::where('id_pengguna', $id)->firstOrFail();
        $kecamatans = Kecamatan::all();
        $kelurahans = Kelurahan::where('id_kecamatan', $pengguna->id_kecamatan)->get();

        return view('edit_pengguna', compact('pengguna', 'kecamatans', 'kelurahans'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama' => 'required|max:50',
            'password' => 'nullable|min:6',
            'no_hp' => 'required|max:18',
            'id_kecamatan' => 'required|exists:kecamatans,id_kecamatan',
            'id_kelurahan' => 'required|exists:kelurahans,id_kelurahan',
            'alamat' => 'required',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        $pengguna = Pengguna::where('id_pengguna', $id)->firstOrFail();

        $updateData = [
            'nama' => $validated['nama'],
            'no_hp' => $validated['no_hp'],
            'id_kecamatan' => $validated['id_kecamatan'],
            'id_kelurahan' => $validated['id_kelurahan'],
            'alamat' => $validated['alamat'],
            'status' => $validated['status'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = $validated['password'];
        }

        $pengguna->update($updateData);

        return redirect()->route('pengguna.index')->with('success', 'Data pengguna berhasil diupdate');
    }

    public function destroy($id)
    {
        $pengguna = Pengguna::where('id_pengguna', $id)->firstOrFail();
        $pengguna->delete();

        return redirect()->route('pengguna.index')->with('success', 'Data pengguna berhasil dihapus');
    }

    public function getKelurahan($id)
    {
        $kelurahans = Kelurahan::where('id_kecamatan', $id)->get();
        return response()->json($kelurahans);
    }
}
