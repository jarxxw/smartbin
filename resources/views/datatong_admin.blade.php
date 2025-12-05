@extends('layouts.appa')

@section('content')
<div class="d-flex flex-column items-center">
    <h3 class="text-2xl font-bold mb-4 text-center">Data Tong</h3>

    @if(session('success'))
    <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-3">
        {{ session('success') }}
    </div>
    @endif

    <!-- Tombol -->
    <div class="mb-4 flex flex-wrap gap-2">
        <a href="/tambah-tong" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
            Tambah Data Tong
        </a>
        <button onclick="exportToExcel()" class="inline-block bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
            Export ke Excel
        </button>
    </div>

    <!-- Filter Dropdown -->
    <div class="mb-4 flex flex-wrap gap-4">
        <div>
            <label for="kecamatan" class="block text-sm font-medium text-gray-700">Kecamatan:</label>
            <select id="kecamatan" class="border rounded px-3 py-2">
                <option value="">-- Pilih Kecamatan --</option>
                @foreach($kecamatans as $kecamatan)
                    <option value="{{ $kecamatan->id_kecamatan }}">{{ $kecamatan->nama_kecamatan }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="kelurahan" class="block text-sm font-medium text-gray-700">Kelurahan:</label>
            <select id="kelurahan" class="border rounded px-3 py-2">
                <option value="">-- Pilih Kelurahan --</option>
            </select>
        </div>
    </div>

    <!-- Tabel -->
    <div class="overflow-x-auto max-w-full w-full">
        <table id="tabelTong" class="min-w-full border border-black shadow-md rounded-lg overflow-hidden text-sm sm:text-base">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="px-4 py-2 text-center border border-black">No</th>
                    <th class="px-4 py-2 text-center border border-black">Kode</th>
                    <th class="px-4 py-2 text-center border border-black">Kecamatan</th>
                    <th class="px-4 py-2 text-center border border-black">Kelurahan</th>
                    <th class="px-4 py-2 text-center border border-black">Lokasi</th>
                    <th class="px-4 py-2 text-center border border-black">Status</th>
                    <th class="px-4 py-2 text-center border border-black">Latitude</th>
                    <th class="px-4 py-2 text-center border border-black">Longitude</th>
                    <th class="px-4 py-2 text-center border border-black">Maps</th>
                    <th class="px-4 py-2 text-center border border-black">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white text-center">
                @foreach($containers as $i => $tong)
                <tr>
                    <td class="border px-4 py-2">{{ $i+1 }}</td>
                    <td class="border px-4 py-2">{{ $tong->kode }}</td>
                    <td class="border px-4 py-2">{{ $tong->kecamatan->nama_kecamatan ?? '-' }}</td>
                    <td class="border px-4 py-2">{{ $tong->kelurahan->nama_kelurahan ?? '-' }}</td>
                    <td class="border px-4 py-2">{{ $tong->lokasi ?? '-' }}</td>
                    <td class="border px-4 py-2">
                        <span class="px-2 py-1 rounded text-sm font-semibold
                            @if($tong->status == 'Kosong') bg-green-100 text-green-800
                            @elseif($tong->status == 'Berisi') bg-yellow-100 text-yellow-800
                            @elseif($tong->status == 'Penuh') bg-red-100 text-red-800
                            @endif">
                            {{ $tong->status }}
                        </span>
                    </td>
                    <td class="border px-4 py-2">{{ $tong->latitude ?? '-' }}</td>
                    <td class="border px-4 py-2">{{ $tong->longitude ?? '-' }}</td>
                    <td class="border px-4 py-2">
                        @if($tong->latitude && $tong->longitude)
                            <a href="https://maps.google.com?q={{ $tong->latitude }},{{ $tong->longitude }}" target="_blank" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 text-sm rounded">Lihat</a>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="border px-4 py-2">
                        <a href="{{ route('edit.tong', $tong->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 text-sm rounded mr-2">Edit</a>
                        <form action="{{ route('delete.tong', $tong->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 text-sm rounded">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- SCRIPT -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- ✅ Tambahkan library SheetJS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
$(document).ready(function() {
    $('#kecamatan').on('change', function() {
        let kecamatanId = $(this).val();
        $('#kelurahan').html('<option value="">-- Pilih Kelurahan --</option>');

        if (kecamatanId) {
            $.ajax({
                url: '/get-kelurahan/' + kecamatanId,
                type: 'GET',
                success: function(data) {
                    data.forEach(function(kel) {
                        $('#kelurahan').append(`<option value="${kel.id_kelurahan}">${kel.nama_kelurahan}</option>`);
                    });
                }
            });
        }
        filterTong();
    });

    $('#kelurahan').on('change', function() {
        filterTong();
    });

    function filterTong() {
        let kecamatanId = $('#kecamatan').val();
        let kelurahanId = $('#kelurahan').val();

        $.ajax({
            url: '{{ route("filter.tong") }}',
            type: 'GET',
            data: { kecamatan_id: kecamatanId, kelurahan_id: kelurahanId },
            success: function(data) {
                let rows = '';
                if (data.length > 0) {
                    data.forEach((tong, index) => {
                        rows += `
                        <tr>
                            <td class="border px-4 py-2">${index + 1}</td>
                            <td class="border px-4 py-2">${tong.kode ?? '-'}</td>
                            <td class="border px-4 py-2">${tong.kecamatan?.nama_kecamatan ?? '-'}</td>
                            <td class="border px-4 py-2">${tong.kelurahan?.nama_kelurahan ?? '-'}</td>
                            <td class="border px-4 py-2">${tong.lokasi ?? '-'}</td>
                            <td class="border px-4 py-2">
                                <span class="px-2 py-1 rounded text-sm font-semibold 
                                    ${tong.status === 'Kosong' ? 'bg-green-100 text-green-800' :
                                    tong.status === 'Berisi' ? 'bg-yellow-100 text-yellow-800' :
                                    'bg-red-100 text-red-800'}">
                                    ${tong.status}
                                </span>
                            </td>
                            <td class="border px-4 py-2">${tong.latitude ?? '-'}</td>
                            <td class="border px-4 py-2">${tong.longitude ?? '-'}</td>
                            <td class="border px-4 py-2">
                                ${tong.latitude && tong.longitude
                                    ? `<a href="https://maps.google.com?q=${tong.latitude},${tong.longitude}" target="_blank" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 text-sm rounded">Lihat</a>`
                                    : '<span class="text-gray-400">-</span>'}
                            </td>
                            <td class="border px-4 py-2">
                                <a href="/edit-tong/${tong.id}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 text-sm rounded mr-2">Edit</a>
                                <form action="/delete-tong/${tong.id}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 text-sm rounded">Hapus</button>
                                </form>
                            </td>
                        </tr>`;
                    });
                } else {
                    rows = `<tr><td colspan="10" class="text-center text-muted border py-3">Tidak ada data</td></tr>`;
                }
                $('#tabelTong tbody').html(rows);
            }
        });
    }
});

// ✅ Fungsi export Excel asli
function exportToExcel() {
    const table = document.getElementById('tabelTong');
    const wb = XLSX.utils.book_new();
    const ws_data = [];

    // Ambil header (kecuali kolom aksi)
    const headers = [];
    table.querySelectorAll('thead th').forEach((th, i) => {
        if (i !== table.querySelectorAll('thead th').length - 1) {
            headers.push(th.innerText.trim());
        }
    });
    ws_data.push(headers);

    // Ambil isi tabel (kecuali kolom aksi)
    table.querySelectorAll('tbody tr').forEach(tr => {
        const row = [];
        const tds = tr.querySelectorAll('td');
        for (let i = 0; i < tds.length - 1; i++) {
            row.push(tds[i].innerText.trim());
        }
        ws_data.push(row);
    });

    const ws = XLSX.utils.aoa_to_sheet(ws_data);
    XLSX.utils.book_append_sheet(wb, ws, 'Data Tong');

    // Buat file excel
    XLSX.writeFile(wb, 'data_tong.xlsx');
}
</script>

@endsection
