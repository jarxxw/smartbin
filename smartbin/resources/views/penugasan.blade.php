@extends('layouts.appa')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold mb-4">Penugasan Pengguna ke Tong</h2>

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
                <!-- Pilih Pengguna -->
                <div>
                    <label for="pengguna_id" class="block text-sm font-medium text-gray-700">Pengguna</label>
                    <select id="pengguna_id" name="pengguna_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
    <option value="">Pilih Pengguna</option>
    @foreach($penggunas as $pengguna)
        @if($pengguna->status === 'Aktif') {{-- ✅ hanya tampilkan pengguna aktif --}}
            <option value="{{ $pengguna->id }}">{{ $pengguna->nama }}</option>
        @endif
    @endforeach
</select>

                </div>

                <!-- Kecamatan (readonly) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kecamatan</label>
                    <input type="text" id="kecamatan" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm bg-gray-100" readonly>
                </div>

                <!-- Kelurahan (readonly) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kelurahan</label>
                    <input type="text" id="kelurahan" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm bg-gray-100" readonly>
                </div>

                <!-- Pilih Tong -->
                <!-- Pilih Tong -->
<div class="col-span-3">
    <label class="block text-sm font-medium text-gray-700">Tong</label>
    <div id="tong_list" class="mt-2 flex flex-col space-y-2">
        <!-- Checkbox tong akan di-append via Ajax -->
    </div>
</div>

            </div>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Simpan Penugasan</button>
        </form>
    </div>

    <!-- Tabel Penugasan -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border border-gray-300 border-collapse min-w-max">
            <thead class="bg-blue-500 text-white">
                <tr>
                    <th class="border py-2 px-4">No</th>
                    <th class="border py-2 px-4">Nama Pengguna</th>
                    <th class="border py-2 px-4">Kecamatan</th>
                    <th class="border py-2 px-4">Kelurahan</th>
                    <th class="border py-2 px-4">Kode Tong</th>
                    <th class="border py-2 px-4">Aksi</th> {{-- ✅ Tambahan --}}
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp
                @foreach($assignments as $assignment)
                <tr>
                    <td class="border py-2 px-4">{{ $no++ }}</td>
                    <td class="border py-2 px-4">{{ $assignment->pengguna->nama ?? '-' }}</td>
                    <td class="border py-2 px-4">{{ $assignment->pengguna->kecamatan->nama_kecamatan  ?? '-' }}</td>
                    <td class="border py-2 px-4">{{ $assignment->pengguna->kelurahan->nama_kelurahan  ?? '-' }}</td>
                    <td class="border py-2 px-4">{{ $assignment->tong->kode ?? '-' }}</td>
                    <td class="border py-2 px-4">
                        <form action="{{ route('penugasans.destroy', $assignment->id) }}" 
                            method="POST" 
                            onsubmit="return confirm('Yakin ingin menghapus penugasan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm">
                                Hapus
                            </button>
                        </form>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Ajax Script -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Ambil semua tong yang sudah dipakai dari server (laravel)
    let usedTongIds = @json($assignments->pluck('tong_id'));

    $('#pengguna_id').change(function() {
        let pengguna_id = $(this).val();
        if(pengguna_id){
            $.get('/get-pengguna/' + pengguna_id, function(data){
                $('#kecamatan').val(data.kecamatan.nama_kecamatan);
                $('#kelurahan').val(data.kelurahan.nama_kelurahan);

                // ambil tong berdasarkan kecamatan & kelurahan
                $.get('/get-tong/' + data.id_kecamatan + '/' + data.id_kelurahan, function(tongs){
                    $('#tong_list').empty();
                    $.each(tongs, function(i, tong){
                        let isUsed = usedTongIds.includes(tong.id); // cek apakah tong sudah ada di tabel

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
