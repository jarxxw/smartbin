@extends('layouts.appa')

@section('content')
<div class="container mx-auto mt-6">
  <h3 class="text-2xl font-bold mb-4">Data Tong</h3>

  @if(session('success'))
    <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-3">
      {{ session('success') }}
    </div>
  @endif

  <a href="/tambah-tong" 
     class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded mb-4">
     Tambah Data Tong
  </a>

  <!-- Tambah responsive wrapper -->
  <div class="overflow-x-auto max-w-full">
    <table class="min-w-full border border-black shadow-md rounded-lg overflow-hidden text-sm sm:text-base">
      <thead class="bg-blue-600 text-white">
        <tr>
          <th class="px-4 py-2 text-center border border-black">No</th>
          <th class="px-4 py-2 text-center border border-black">Kode</th>
          <th class="px-4 py-2 text-center border border-black">Kecamatan</th>
          <th class="px-4 py-2 text-center border border-black">Kelurahan</th>
          <th class="px-4 py-2 text-center border border-black">Lokasi</th>
          <th class="px-4 py-2 text-center border border-black">Latitude</th>
          <th class="px-4 py-2 text-center border border-black">Longitude</th>
          <th class="px-4 py-2 text-center border border-black">Kapasitas</th>
          <th class="px-4 py-2 text-center border border-black">Persen</th>
          <th class="px-4 py-2 text-center border border-black">Status</th>
          <th class="px-4 py-2 text-center border border-black">Update Waktu</th>
          <th class="px-4 py-2 text-center border border-black">Maps</th> <!-- Tambahan -->
          <th class="px-4 py-2 text-center border border-black">Aksi</th>
        </tr>
      </thead>
      <tbody class="bg-white text-center">
        @php
            $items = $tongs ?? $containers ?? collect();
        @endphp

        @forelse($items as $index => $tong)
          <tr class="hover:bg-gray-100">
            <td class="px-4 py-2 border border-black">
              @if(isset($tongs) && method_exists($tongs, 'firstItem'))
                {{ $tongs->firstItem() + $index }}
              @else
                {{ $index + 1 }}
              @endif
            </td>
            <td class="px-4 py-2 border border-black">{{ $tong->kode }}</td>
            <td class="px-4 py-2 border border-black">{{ $tong->kecamatan->nama_kecamatan ?? '-' }}</td>
            <td class="px-4 py-2 border border-black">{{ $tong->kelurahan->nama_kelurahan ?? '-' }}</td>
            <td class="px-4 py-2 border border-black">{{ $tong->lokasi }}</td>
            <td class="px-4 py-2 border border-black">{{ $tong->latitude ?? '-' }}</td>
            <td class="px-4 py-2 border border-black">{{ $tong->longitude ?? '-' }}</td>
            <td class="px-4 py-2 border border-black">{{ $tong->kapasitas }}</td>
            <td class="px-4 py-2 border border-black">{{ $tong->persen }}%</td>
            <td class="px-4 py-2 border border-black">
              <span class="
                px-2 py-1 rounded text-sm font-semibold
                {{ $tong->status == 'kosong' ? 'bg-green-100 text-green-800' : '' }}
                {{ $tong->status == 'berisi' ? 'bg-yellow-100 text-yellow-800' : '' }}
                {{ $tong->status == 'hampir_penuh' ? 'bg-orange-100 text-orange-800' : '' }}
                {{ $tong->status == 'penuh' ? 'bg-red-100 text-red-800' : '' }}
              ">
                {{ ucfirst($tong->status) }}
              </span>
            </td>
            <td class="px-4 py-2 border border-black">{{ $tong->update_waktu ?? '-' }}</td>
            <td class="px-4 py-2 border border-black">
              @if($tong->latitude && $tong->longitude)
                <a href="https://www.google.com/maps?q={{ $tong->latitude }},{{ $tong->longitude }}" 
                   target="_blank" 
                   class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 text-sm rounded">
                  Lihat Maps
                </a>
              @else
                <span class="text-gray-400">-</span>
              @endif
            </td>
            <td class="px-4 py-2 border border-black">
              <a href="{{ route('edit.tong', $tong->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 text-sm">Edit</a>
              <form action="{{ route('delete.tong', $tong->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 text-sm ml-1" onclick="return confirm('Apakah Anda yakin ingin menghapus?')">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="13" class="px-4 py-4 text-gray-500 text-center border border-black">
              Belum ada data
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- pagination --}}
  @if(isset($tongs) && method_exists($tongs, 'links'))
    <div class="mt-4">
      {{ $tongs->links() }}
    </div>
  @endif
</div>
@endsection
