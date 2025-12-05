@extends('layouts.appa')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4 text-center">Tambah Pengguna</h1>

    <!-- Pesan Error Global -->
    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pengguna.store') }}" method="POST">
        @csrf

        <!-- ID Pengguna otomatis -->
        <div class="mb-4">
            <label class="block mb-1 font-semibold">ID Pengguna</label>
            <input type="text" name="id_pengguna" value="{{ $newId }}" 
                   class="w-full border px-3 py-2 rounded bg-gray-100" readonly>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Nama</label>
            <input type="text" name="nama" value="{{ old('nama') }}" 
                   class="w-full border px-3 py-2 rounded @error('nama') border-red-500 @enderror" required>
            @error('nama')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>  

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Password</label>
            <input type="password" id="password" name="password"
                   class="w-full border px-3 py-2 rounded @error('password') border-red-500 @enderror" required>
            @error('password')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            <div class="mt-2">
                <input type="checkbox" id="showPassword" class="mr-2">
                <label for="showPassword" class="text-sm text-gray-600">Tampilkan Password</label>
            </div>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Nomor HP</label>
            <input type="text" name="no_hp" value="{{ old('no_hp') }}" 
                   class="w-full border px-3 py-2 rounded @error('no_hp') border-red-500 @enderror" required>
            @error('no_hp')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
    <label class="block mb-1 font-semibold">Kecamatan</label>
    <select id="kecamatan" name="id_kecamatan"
        class="w-full border px-3 py-2 rounded @error('id_kecamatan') border-red-500 @enderror" required>
        <option value="">-- Pilih Kecamatan --</option>
        @foreach($kecamatans as $kecamatan)
            <option value="{{ $kecamatan->id_kecamatan }}" {{ old('id_kecamatan') == $kecamatan->id_kecamatan ? 'selected' : '' }}>
                {{ $kecamatan->nama_kecamatan }}
            </option>
        @endforeach
    </select>
    @error('id_kecamatan') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block mb-1 font-semibold">Kelurahan</label>
    <select id="kelurahan" name="id_kelurahan"
        class="w-full border px-3 py-2 rounded @error('id_kelurahan') border-red-500 @enderror" required>
        <option value="">-- Pilih Kelurahan --</option>
    </select>
    @error('id_kelurahan') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
</div>


        <div class="mb-4">
            <label class="block mb-1 font-semibold">Alamat</label>
            <textarea name="alamat" rows="3"
                      class="w-full border px-3 py-2 rounded @error('alamat') border-red-500 @enderror" required>{{ old('alamat') }}</textarea>
            @error('alamat')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Status Pengguna -->
         <div class="mb-4">
    <label class="block mb-1 font-semibold">Status</label>
    <select name="status" class="w-full border px-3 py-2 rounded @error('status') border-red-500 @enderror" required>
        <option value="">-- Pilih Status --</option>
        <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
        <option value="Tidak Aktif" {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
    </select>
    @error('status')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>


        <!-- Tombol -->
        <div class="flex justify-between items-center">
            <a href="{{ route('pengguna.index') }}" class="text-blue-600 hover:underline">← Kembali</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        </div>
    </form>
</div>

<script>
document.getElementById('kecamatan').addEventListener('change', function() {
    let kecamatanId = this.value;
    let kelurahanSelect = document.getElementById('kelurahan');
    kelurahanSelect.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';

    if (kecamatanId) {
        fetch('/get-kelurahan/' + kecamatanId)
            .then(response => response.json())
            .then(data => {
                data.forEach(function(kel) {
                    let option = document.createElement('option');
                    option.value = kel.id_kelurahan;
                    option.text = kel.nama_kelurahan;
                    kelurahanSelect.appendChild(option);
                });
            });
    }
});
</script>

<script>
    // Tampilkan / sembunyikan password
    document.getElementById('showPassword').addEventListener('change', function() {
        const passwordField = document.getElementById('password');
        passwordField.type = this.checked ? 'text' : 'password';
    });
</script>
@endsection
