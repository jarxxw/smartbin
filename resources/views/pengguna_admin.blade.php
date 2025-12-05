@extends('layouts.appa')

@section('content')
<div class="bg-white rounded-lg shadow p-6">

    <a href="/tambah-pengguna" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 mb-4 inline-block">
        Tambah Pengguna
    </a>

    <!-- FILTER & SEARCH -->
    <form method="GET" class="mb-4 flex flex-wrap gap-4">

        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Cari nama / ID / HP" 
            class="border px-3 py-2 rounded">

        <select name="kecamatan" class="border px-3 py-2 rounded">
            <option value="">Semua Kecamatan</option>
            @foreach($kecamatans as $kec)
                <option value="{{ $kec->id_kecamatan }}"
                    {{ request('kecamatan') == $kec->id_kecamatan ? 'selected' : '' }}>
                    {{ $kec->nama_kecamatan }}
                </option>
            @endforeach
        </select>

        <select name="kelurahan" class="border px-3 py-2 rounded">
            <option value="">Semua Kelurahan</option>
            @foreach($kelurahans as $kel)
                <option value="{{ $kel->id_kelurahan }}"
                    {{ request('kelurahan') == $kel->id_kelurahan ? 'selected' : '' }}>
                    {{ $kel->nama_kelurahan }}
                </option>
            @endforeach
        </select>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">Filter</button>

    </form>

    <!-- TABEL -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border border-gray-300 border-collapse min-w-max">
            <thead class="bg-blue-500 text-white">
                <tr>
                    <th class="border py-2 px-4">No</th>
                    <th class="border py-2 px-4">ID Pengguna</th>
                    <th class="border py-2 px-4">Nama</th>
                    <th class="border py-2 px-4">Password</th>
                    <th class="border py-2 px-4">Nomor HP</th>
                    <th class="border py-2 px-4">Kecamatan</th>
                    <th class="border py-2 px-4">Kelurahan</th>
                    <th class="border py-2 px-4">Alamat</th>
                    <th class="border py-2 px-4">Status</th>
                    <th class="border py-2 px-4">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($pengguna as $p)
                <tr>
                    <td class="border py-2 px-4">
                        {{ $pengguna->firstItem() + $loop->index }}
                    </td>
                    <td class="border py-2 px-4">{{ $p->id_pengguna }}</td>
                    <td class="border py-2 px-4">{{ $p->nama }}</td>
                    <td class="border py-2 px-4">{{ $p->password }}</td>
                    <td class="border py-2 px-4">{{ $p->no_hp }}</td>
                    <td class="border py-2 px-4">{{ $p->kecamatan->nama_kecamatan ?? '-' }}</td>
                    <td class="border py-2 px-4">{{ $p->kelurahan->nama_kelurahan ?? '-' }}</td>
                    <td class="border py-2 px-4">{{ $p->alamat }}</td>
                    <td class="border py-2 px-4">{{ $p->status }}</td>

                    <td class="border py-2 px-4 space-x-2">
                        <a href="{{ route('pengguna.edit', $p->id_pengguna) }}" 
                           class="bg-yellow-400 px-3 py-1 rounded">Edit</a>

                        <form action="{{ route('pengguna.destroy', $p->id_pengguna) }}" 
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin hapus?')" 
                                class="bg-red-500 px-3 py-1 rounded">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <div class="mt-4">
        {{ $pengguna->links() }}
    </div>

</div>
@endsection
