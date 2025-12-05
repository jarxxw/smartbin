@extends('layouts.appa')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Edit Data Tong</h2>

    @if($errors->any())
        <div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('update.tong', $container->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Kode Bin --}}
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Kode Bin</label>
            <input type="text" name="kode" class="w-full border px-3 py-2 rounded bg-gray-100" 
                   value="{{ $container->kode }}" readonly>
        </div>

        {{-- Kecamatan --}}
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Kecamatan</label>
            <select name="id_kecamatan" id="kecamatan" class="w-full border px-3 py-2 rounded" required>
                <option value="">-- Pilih Kecamatan --</option>
                @foreach($kecamatans as $kecamatan)
                    <option value="{{ $kecamatan->id_kecamatan }}" 
                        {{ $kecamatan->id_kecamatan == $container->id_kecamatan ? 'selected' : '' }}>
                        {{ $kecamatan->nama_kecamatan }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Kelurahan --}}
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Kelurahan</label>
            <select name="id_kelurahan" id="kelurahan" class="w-full border px-3 py-2 rounded" required>
                <option value="">-- Pilih Kelurahan --</option>
                @foreach($kelurahans as $kelurahan)
                    <option value="{{ $kelurahan->id_kelurahan }}" 
                        {{ $kelurahan->id_kelurahan == $container->id_kelurahan ? 'selected' : '' }}>
                        {{ $kelurahan->nama_kelurahan }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Lokasi --}}
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Lokasi</label>
            <input type="text" name="lokasi" class="w-full border px-3 py-2 rounded" 
                   value="{{ $container->lokasi }}" required>
        </div>

        {{-- Kapasitas --}}
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Kapasitas (liter)</label>
            <input type="number" name="kapasitas" class="w-full border px-3 py-2 rounded" 
                   value="{{ $container->kapasitas }}" required>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('data.tong') }}" class="text-gray-600 hover:underline">← Kembali</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
        </div>
    </form>
</div>

{{-- Script AJAX untuk load kelurahan --}}
<script>
    document.getElementById('kecamatan').addEventListener('change', function() {
        var kecamatanId = this.value;
        var kelurahanSelect = document.getElementById('kelurahan');

        kelurahanSelect.innerHTML = '<option value="">-- Memuat data --</option>';

        if(kecamatanId) {
            fetch('/get-kelurahan/' + kecamatanId)
                .then(response => response.json())
                .then(data => {
                    kelurahanSelect.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
                    data.forEach(kel => {
                        kelurahanSelect.innerHTML += 
                            `<option value="${kel.id_kelurahan}">${kel.nama_kelurahan}</option>`;
                    });
                });
        } else {
            kelurahanSelect.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
        }
    });
</script>
@endsection
