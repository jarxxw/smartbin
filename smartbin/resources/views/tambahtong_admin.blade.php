@extends('layouts.appa')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Tambah Data Tong</h2>

    <form action="{{ route('tambah.tong.post') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Kode Bin (Auto-generated)</label>
            <input type="text" class="w-full border px-3 py-2 rounded bg-gray-100"
                   value="{{ 'BIN-' . str_pad((App\Models\Container::count() + 1), 3, '0', STR_PAD_LEFT) }}" readonly>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Kecamatan</label>
            <select name="id_kecamatan" id="id_kecamatan" class="w-full border px-3 py-2 rounded" required>
                <option value="">-- Pilih Kecamatan --</option>
                @foreach($kecamatans as $kec)
                    <option value="{{ $kec->id_kecamatan }}">{{ $kec->nama_kecamatan }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Kelurahan</label>
            <select name="id_kelurahan" id="id_kelurahan" class="w-full border px-3 py-2 rounded" required>
                <option value="">-- Pilih Kelurahan --</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Lokasi</label>
            <input type="text" name="lokasi" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Kapasitas (liter)</label>
            <input type="number" name="kapasitas" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="flex justify-between">
            <a href="/data-tong" class="text-gray-600 hover:underline">← Kembali</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        </div>
    </form>
</div>

<script>
document.getElementById('id_kecamatan').addEventListener('change', function() {
    let kecamatanId = this.value;
    let kelurahanSelect = document.getElementById('id_kelurahan');
    kelurahanSelect.innerHTML = '<option>Loading...</option>';

    fetch('/get-kelurahan/' + kecamatanId)
        .then(response => response.json())
        .then(data => {
            kelurahanSelect.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
            data.forEach(kel => {
                kelurahanSelect.innerHTML += `<option value="${kel.id_kelurahan}">${kel.nama_kelurahan}</option>`;
            });
        });
});
</script>
@endsection
