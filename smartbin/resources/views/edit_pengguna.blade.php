@extends('layouts.appa')

@section('content')
<div class="flex justify-center pt-2">
    <div class="bg-white rounded-lg shadow p-6 w-full max-w-2xl">
        <h2 class="text-2xl font-bold mb-4 text-center">Edit Pengguna</h2>

        <form action="{{ route('pengguna.update', $pengguna->id_pengguna) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- ID Pengguna -->
            <div>
                <label class="block font-semibold">ID Pengguna</label>
                <input type="text" value="{{ $pengguna->id_pengguna }}"
                       class="w-full border rounded px-3 py-2 bg-gray-100 cursor-not-allowed" readonly>
            </div>

            <!-- Nama -->
            <div>
                <label class="block font-semibold">Nama</label>
                <input type="text" name="nama" value="{{ old('nama', $pengguna->nama) }}"
                       class="w-full border rounded px-3 py-2" required>
            </div>

            <!-- Password -->
            <div>
                <label class="block font-semibold">Password</label>
                <input type="text" name="password" value="{{ old('password', $pengguna->password) }}"
                       class="w-full border rounded px-3 py-2">
            </div>

            <!-- Nomor HP -->
            <div>
                <label class="block font-semibold">Nomor HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $pengguna->no_hp) }}"
                       class="w-full border rounded px-3 py-2" required>
            </div>

            <!-- Kecamatan -->
            <div>
                <label class="block font-semibold">Kecamatan</label>
                <select name="id_kecamatan" id="id_kecamatan" class="w-full border rounded px-3 py-2" required>
                    <option value="">-- Pilih Kecamatan --</option>
                    @foreach($kecamatans as $k)
                        <option value="{{ $k->id_kecamatan }}" 
                            {{ $pengguna->id_kecamatan == $k->id_kecamatan ? 'selected' : '' }}>
                            {{ $k->nama_kecamatan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Kelurahan -->
            <div>
                <label class="block font-semibold">Kelurahan</label>
                <select name="id_kelurahan" id="id_kelurahan" class="w-full border rounded px-3 py-2" required>
                    <option value="">-- Pilih Kelurahan --</option>
                    @foreach($kelurahans as $kel)
                        <option value="{{ $kel->id_kelurahan }}" 
                            {{ $pengguna->id_kelurahan == $kel->id_kelurahan ? 'selected' : '' }}>
                            {{ $kel->nama_kelurahan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Alamat -->
            <div>
                <label class="block font-semibold">Alamat</label>
                <textarea name="alamat" rows="3" class="w-full border rounded px-3 py-2" required>
                    {{ old('alamat', $pengguna->alamat) }}
                </textarea>
            </div>

            <!-- Status -->
            <div>
                <label class="block font-semibold">Status</label>
                <select name="status" class="w-full border px-3 py-2 rounded" required>
                    <option value="Aktif" {{ $pengguna->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Tidak Aktif" {{ $pengguna->status == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <!-- Tombol -->
            <div class="flex justify-center space-x-2">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
                <a href="{{ route('pengguna.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
    // Ambil kelurahan berdasarkan kecamatan yang dipilih
    document.getElementById('id_kecamatan').addEventListener('change', function () {
        let kecamatanId = this.value;
        fetch('/get-kelurahan/' + kecamatanId)
            .then(response => response.json())
            .then(data => {
                let kelurahanSelect = document.getElementById('id_kelurahan');
                kelurahanSelect.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
                data.forEach(kel => {
                    kelurahanSelect.innerHTML += `<option value="${kel.id_kelurahan}">${kel.nama_kelurahan}</option>`;
                });
            });
    });
</script>
@endsection
