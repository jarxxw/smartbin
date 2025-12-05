@extends('layouts.appa')

@section('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<style>
    #map { height: 400px; width: 100%; }
</style>
@endsection

@section('content')
<?php $tab = $tab ?? request('tab'); ?>

@if($tab == 'data-tong')
    <h2 class="text-2xl font-bold mb-4">Data Tong Sampah</h2>
    <a href="/admin?tab=tambah-tong" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 mb-4 inline-block">Tambah Data Tong</a>

    <!-- Table scroll di layar kecil -->
    <div class="overflow-x-auto">
        <table class="table-auto w-full border border-gray-300 text-sm md:text-base">
            <thead class="bg-blue-200">
                <tr>
                    <th class="p-2">No</th>
                    <th class="p-2">Kode</th>
                    <th class="p-2">Lokasi</th>
                    <th class="p-2">Kapasitas</th>
                    <th class="p-2">Persen</th>
                    <th class="p-2">Status</th>
                    <th class="p-2">Update Waktu</th>
                    <th class="p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($containers as $index => $container)
                    <tr class="border-t">
                        <td class="p-2">{{ $index + 1 }}</td>
                        <td class="p-2">{{ $container->kode }}</td>
                        <td class="p-2">{{ $container->lokasi }}</td>
                        <td class="p-2">{{ $container->kapasitas }}</td>
                        <td class="p-2">{{ $container->persen }}%</td>
                        <td class="p-2">{{ $container->status }}</td>
                        <td class="p-2">{{ $container->update_waktu }}</td>
                        <td class="p-2 flex gap-2">
                            <a href="{{ route('edit.tong', $container->id) }}" class="bg-yellow-500 text-white px-2 py-1 rounded text-xs">Edit</a>
                            <form action="{{ route('delete.tong', $container->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white px-2 py-1 rounded text-xs">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@elseif($tab == 'tambah-tong')
    <h2 class="text-2xl font-bold mb-4">Tambah Data Tong</h2>
    <div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
        <form action="{{ route('tambah.tong.post') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block mb-1 font-semibold">Kode Bin (Auto-generated)</label>
                <input type="text" name="kode" class="w-full border px-3 py-2 rounded bg-gray-100" value="{{ 'BIN-' . str_pad((App\Models\Container::count() + 1), 3, '0', STR_PAD_LEFT) }}" readonly>
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-semibold">Lokasi</label>
                <input type="text" name="lokasi" class="w-full border px-3 py-2 rounded" placeholder="Masukkan lokasi tong sampah" required>
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-semibold">Kapasitas (liter)</label>
                <input type="number" name="kapasitas" class="w-full border px-3 py-2 rounded" placeholder="Masukkan kapasitas dalam liter" required>
            </div>
            <div class="flex justify-between">
                <a href="/admin?tab=data-tong" class="text-gray-600 hover:underline">← Kembali</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            </div>
        </form>
    </div>
@else
    <!-- Statistik Cards tetap sama -->
     
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 mb-6">
         <a href="{{ route('admin.total') }}" class="bg-grey-600 p-3 text-center text-white rounded shadow">
            <h2 class="font-bold">Total Container</h2>
            <p class="text-xl font-bold">{{ $total }}</p>
        </a>

        <a href="{{ route('infokosong') }}" class="bg-green-600 p-3 text-center text-white rounded shadow">
            <h2 class="font-bold">Container Kosong (0%)</h2>
            <p class="text-xl font-bold">{{ $kosong }}</p>
        </a>
        
        <a href="{{ route('infoberisi') }}" class="bg-yellow-500 p-3 text-center text-white rounded shadow">
            <h2 class="font-bold">Container Berisi (1%-75%)</h2>
            <p class="text-xl font-bold">{{ $berisi }}</p>
        </a>
         
        <a href="{{ route('infopenuh') }}" class="bg-red-500 p-3 text-center text-white rounded shadow">
            <h2 class="font-bold">Container Penuh (76%-100%)</h2>
            <p class="text-xl font-bold">{{ $penuh }}</p>
        </a>
       
    </div>

    <!-- Grid Chart & Map jadi 1 kolom di mobile -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white p-4 rounded shadow">
            <h2 class="text-lg font-bold mb-3">Statistik Tong Sampah</h2>
            <canvas id="pieChart"></canvas>
        </div>

        <div class="bg-white p-4 rounded shadow">
            <h2 class="text-lg font-bold mb-3">Peta Lokasi</h2>
            <div id="map"></div>
        </div>
    </div>
@endif

<!-- ChartJS -->
<script>
    var ctx = document.getElementById('pieChart').getContext('2d');
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Container Kosong (0%)', 'Container Berisi (1%-75%)','Container Penuh (76%-100%)'],
            datasets: [{
                data: [{{ $kosong }}, {{ $berisi }}, {{ $penuh }}],
                backgroundColor: ['#198754', '#ffc107', '#d32f2f']
            }]
        }
    });
</script>

<!-- Leaflet -->
<script>
    var map = L.map('map').setView([-0.2289, 100.6324], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    var greenIcon = L.icon({ iconUrl: 'https://cdn-icons-png.flaticon.com/512/4470/4470310.png', iconSize: [32, 32] });
    var yellowIcon = L.icon({ iconUrl: 'https://cdn-icons-png.flaticon.com/512/4470/4470315.png', iconSize: [32, 32] });
    var redIcon   = L.icon({ iconUrl: 'https://cdn-icons-png.flaticon.com/512/4470/4470311.png', iconSize: [32, 32] });

    @foreach($containers as $c)
        var icon = ( "{{ $c->status }}" === "kosong" ) ? greenIcon :
                   ( "{{ $c->status }}" === "berisi" ) ? yellowIcon : redIcon;

        L.marker([{{ $c->latitude }}, {{ $c->longitude }}], {icon: icon})
            .bindPopup("<b>{{ $c->kode }}</b><br>{{ $c->lokasi }}<br>Status: {{ $c->status }}")
            .addTo(map);
    @endforeach
</script>
@endsection
