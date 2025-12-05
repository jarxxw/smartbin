@extends('layouts.appa')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold">Penugasan Pengguna ke Tong</h2>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Form Penugasan -->
    <div class="mb-6">
        <form action="{{ route('penugasans.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label for="pengguna_id" class="block text-sm font-medium text-gray-700">Pengguna</label>
                    <select id="pengguna_id" name="pengguna_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                        <option value="">Pilih Pengguna</option>
                        @foreach($penggunas as $pengguna)
                            @if($pengguna->status === 'Aktif')
                                <option value="{{ $pengguna->id }}">{{ $pengguna->nama }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Kecamatan</label>
                    <input type="text" id="id_kecamatan" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm bg-gray-100" readonly>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Kelurahan</label>
                    <input type="text" id="id_kelurahan" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm bg-gray-100" readonly>
                </div>

                <div class="col-span-3">
                    <label class="block text-sm font-medium text-gray-700">Tong</label>
                    <div id="tong_list" class="mt-2 grid grid-cols-1 md:grid-cols-5 gap-3"></div>

                </div>
            </div>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                Simpan Penugasan
            </button>

            <button onclick="exportTableToExcel('tabelPenugasan', 'penugasan')" 
                class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600" type="button">
                Export ke Excel
            </button>

            <!-- Filter Dropdown -->
            <div class="mt-4 flex gap-3">
                <div>
                    <select id="filterUser" class="form-select" onchange="filterTable()">
                        <option value="">-- Pilih Pengguna --</option>
                    </select>
                </div>
                <div>
                    <select id="filterKecamatan" class="form-select" onchange="filterTable()">
                        <option value="">-- Pilih Kecamatan --</option>
                    </select>
                </div>
                <div>
                    <select id="filterKelurahan" class="form-select" onchange="filterTable()">
                        <option value="">-- Pilih Kelurahan --</option>
                    </select>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Penugasan -->
    <div class="overflow-x-auto">
        <table id="tabelPenugasan" class="w-full text-left border border-gray-300 border-collapse min-w-max">
            <thead class="bg-blue-500 text-white">
                <tr>
                    <th class="border py-2 px-4">No</th>
                    <th class="border py-2 px-4">Nama Pengguna</th>
                    <th class="border py-2 px-4">Kecamatan</th>
                    <th class="border py-2 px-4">Kelurahan</th>
                    <th class="border py-2 px-4">Kode Tong</th>
                    <th class="border py-2 px-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp
                @foreach($assignments as $assignment)
                <tr 
                    data-kecamatan-id="{{ $assignment->pengguna->id_kecamatan ?? '-' }}" 
                    data-kelurahan-id="{{ $assignment->pengguna->id_kelurahan ?? '-' }}">
                    <td class="border py-2 px-4">{{ $no++ }}</td>
                    <td class="border py-2 px-4">{{ $assignment->pengguna->nama ?? '-' }}</td>
                    <td class="border py-2 px-4">{{ $assignment->pengguna->kecamatan->nama_kecamatan ?? '-' }}</td>
                    <td class="border py-2 px-4">{{ $assignment->pengguna->kelurahan->nama_kelurahan ?? '-' }}</td>
                    <td class="border py-2 px-4">{{ $assignment->tong->kode ?? '-' }}</td>
                    <td class="border py-2 px-4">
                        <form action="{{ route('penugasans.destroy', $assignment->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus penugasan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <!-- PAGINATION -->
    <div class="mt-4">
        {{ $assignments->links() }}
    </div>
</div>

<!-- AJAX + FILTER + EXPORT -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
let usedTongIds = @json($assignments->pluck('tong_id'));

$('#pengguna_id').change(function() {
    let pengguna_id = $(this).val();

    if (pengguna_id) {
        $.get('/get-pengguna/' + pengguna_id, function(data) {

            // 🔥 PERBAIKAN: tampilkan NAMA kecamatan & kelurahan
            $('#id_kecamatan').val(data.nama_kecamatan);
            $('#id_kelurahan').val(data.nama_kelurahan);

            // Ambil daftar tong
            $.get('/get-tong/' + data.id_kecamatan + '/' + data.id_kelurahan, function(tongs) {
                $('#tong_list').empty();
                $.each(tongs, function(i, tong) {
                    let isUsed = usedTongIds.includes(tong.id);
                    $('#tong_list').append(`
                        <label class="flex items-center space-x-2 p-2 rounded ${isUsed ? 'bg-red-100' : ''}">
                            <input type="checkbox" name="tong_id[]" value="${tong.id}" class="form-checkbox">
                            <span class="${isUsed ? 'text-red-600 font-bold' : ''}">
                                ${tong.kode} - ${tong.lokasi}
                            </span>
                        </label>
                    `);
                });
            });
        });
    }
});
</script>

@endsection
