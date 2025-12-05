
<head>
  <meta charset="UTF-8">
  <title>Dashboard IoT Sampah</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>

  <!-- Bootstrap & Chart.js -->
  

  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: #f5f7fa;
    }

    /* Navbar */
    .navbar {
      background: linear-gradient(90deg, #0D47A1, #1976D2);
      padding: 15px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: white;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    .navbar .logo {
      font-size: 24px;
      font-weight: bold;
      letter-spacing: 1px;
    }

    .navbar .nav-links a {
      color: #fff;
      text-decoration: none;
      font-size: 16px;
      font-weight: 700;
      margin: 0 15px;
      transition: all 0.3s ease;
      padding: 6px 12px;
      border-radius: 5px;
    }

    

    .navbar .nav-links a:hover {
      background: rgba(255,255,255,0.2);
    }

    .navbar .btn-logout {
      background: #f44336;
      color: white;
      border: none;
      padding: 8px 16px;
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
    }

    .navbar .btn-logout:hover {
      background: #d32f2f;
    }

    .card-custom { padding: 12px !important; min-height: 90px; transition: 0.3s; cursor: pointer; }
    .card-custom:hover { transform: translateY(-5px); box-shadow: 0 4px 12px rgba(0,0,0,0.2); }
    .bg-orange-bpbd { background-color: #FF6600; color: white; }
    .chart-container { width: 100%; max-width: 600px; margin: auto; padding: 10px; }
    #map { height: 400px; border-radius: 12px; }
    a.card-link { text-decoration: none; color: inherit; }
  </style>
</head>

<body>
  <!-- Navbar -->
  <div class="navbar">
    <div class="logo">SmartBin Payakumbuh</div>
    <div class="nav-links">
      <a href="/dashboard" class="active">Dashboard</a>
      <a href="/info" class="active">Info</a>
    </div>
    <!-- Tombol Logout -->
    <button class="btn-logout" onclick="window.location.href='{{ route('logout') }}'">Logout</button>
  </div>


<div class="container mx-auto mt-6">

  {{-- Container Kosong --}}
  <div class="bg-white shadow-md rounded-lg mb-6">
    <h3 class="bg-blue-600 text-white px-4 py-2 rounded-t-lg text-xl font-bold">Container Kosong</h3>
    <div class="overflow-x-auto">
      <table class="min-w-full border border-gray-300">
        <thead class="bg-blue-100">
          <tr>
            <th class="px-3 py-2 border">No</th>
            <th class="px-3 py-2 border">Kode</th>
            <th class="px-3 py-2 border">Lokasi</th>
            <th class="px-3 py-2 border">Latitude</th>
            <th class="px-3 py-2 border">Longitude</th>
            <th class="px-3 py-2 border">Kapasitas</th>
            <th class="px-3 py-2 border">Persen</th>
            <th class="px-3 py-2 border">Status</th>
            <th class="px-3 py-2 border">Update Waktu</th>
            <th class="px-3 py-2 border">Maps</th>
          </tr>
        </thead>
        <tbody>
          @forelse($kosong as $index => $tong)
            <tr class="text-center hover:bg-gray-50">
              <td class="px-3 py-2 border">{{ $index+1 }}</td>
              <td class="px-3 py-2 border">{{ $tong->kode }}</td>
              <td class="px-3 py-2 border">{{ $tong->lokasi }}</td>
              <td class="px-3 py-2 border">{{ $tong->latitude ?? 'N/A' }}</td>
              <td class="px-3 py-2 border">{{ $tong->longitude ?? 'N/A' }}</td>
              <td class="px-3 py-2 border">{{ $tong->kapasitas }}</td>
              <td class="px-3 py-2 border">{{ $tong->persen }}%</td>
              <td class="px-3 py-2 border"><span class="bg-green-500 text-white px-2 py-1 rounded">Kosong</span></td>
              <td class="px-3 py-2 border">{{ $tong->update_waktu }}</td>
              <td class="px-3 py-2 border">
                @if($tong->latitude && $tong->longitude)
                  <a href="https://www.google.com/maps?q={{ $tong->latitude }},{{ $tong->longitude }}" target="_blank" class="text-blue-600 underline">Lihat Maps</a>
                @else
                  N/A
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="10" class="px-3 py-3 text-center text-gray-500">Belum ada data</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- Container Berisi --}}
  <div class="bg-white shadow-md rounded-lg mb-6">
    <h3 class="bg-yellow-500 text-white px-4 py-2 rounded-t-lg text-xl font-bold">Container Berisi</h3>
    <div class="overflow-x-auto">
      <table class="min-w-full border border-gray-300">
        <thead class="bg-yellow-100">
          <tr>
            <th class="px-3 py-2 border">No</th>
            <th class="px-3 py-2 border">Kode</th>
            <th class="px-3 py-2 border">Lokasi</th>
            <th class="px-3 py-2 border">Latitude</th>
            <th class="px-3 py-2 border">Longitude</th>
            <th class="px-3 py-2 border">Kapasitas</th>
            <th class="px-3 py-2 border">Persen</th>
            <th class="px-3 py-2 border">Status</th>
            <th class="px-3 py-2 border">Update Waktu</th>
            <th class="px-3 py-2 border">Maps</th>
          </tr>
        </thead>
        <tbody>
          @forelse($berisi as $index => $tong)
            <tr class="text-center hover:bg-gray-50">
              <td class="px-3 py-2 border">{{ $index+1 }}</td>
              <td class="px-3 py-2 border">{{ $tong->kode }}</td>
              <td class="px-3 py-2 border">{{ $tong->lokasi }}</td>
              <td class="px-3 py-2 border">{{ $tong->latitude ?? 'N/A' }}</td>
              <td class="px-3 py-2 border">{{ $tong->longitude ?? 'N/A' }}</td>
              <td class="px-3 py-2 border">{{ $tong->kapasitas }}</td>
              <td class="px-3 py-2 border">{{ $tong->persen }}%</td>
              <td class="px-3 py-2 border"><span class="bg-yellow-500 text-white px-2 py-1 rounded">Berisi</span></td>
              <td class="px-3 py-2 border">{{ $tong->update_waktu }}</td>
              <td class="px-3 py-2 border">
                @if($tong->latitude && $tong->longitude)
                  <a href="https://www.google.com/maps?q={{ $tong->latitude }},{{ $tong->longitude }}" target="_blank" class="text-blue-600 underline">Lihat Maps</a>
                @else
                  N/A
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="10" class="px-3 py-3 text-center text-gray-500">Belum ada data</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- Container Hampir Penuh --}}
  <div class="bg-white shadow-md rounded-lg mb-6">
    <h3 class="bg-orange-500 text-white px-4 py-2 rounded-t-lg text-xl font-bold">Container Hampir Penuh</h3>
    <div class="overflow-x-auto">
      <table class="min-w-full border border-gray-300">
        <thead class="bg-orange-100">
          <tr>
            <th class="px-3 py-2 border">No</th>
            <th class="px-3 py-2 border">Kode</th>
            <th class="px-3 py-2 border">Lokasi</th>
            <th class="px-3 py-2 border">Latitude</th>
            <th class="px-3 py-2 border">Longitude</th>
            <th class="px-3 py-2 border">Kapasitas</th>
            <th class="px-3 py-2 border">Persen</th>
            <th class="px-3 py-2 border">Status</th>
            <th class="px-3 py-2 border">Update Waktu</th>
            <th class="px-3 py-2 border">Maps</th>
          </tr>
        </thead>
        <tbody>
          @forelse($hampir_penuh as $index => $tong)
            <tr class="text-center hover:bg-gray-50">
              <td class="px-3 py-2 border">{{ $index+1 }}</td>
              <td class="px-3 py-2 border">{{ $tong->kode }}</td>
              <td class="px-3 py-2 border">{{ $tong->lokasi }}</td>
              <td class="px-3 py-2 border">{{ $tong->latitude ?? 'N/A' }}</td>
              <td class="px-3 py-2 border">{{ $tong->longitude ?? 'N/A' }}</td>
              <td class="px-3 py-2 border">{{ $tong->kapasitas }}</td>
              <td class="px-3 py-2 border">{{ $tong->persen }}%</td>
              <td class="px-3 py-2 border"><span class="bg-orange-500 text-white px-2 py-1 rounded">Hampir Penuh</span></td>
              <td class="px-3 py-2 border">{{ $tong->update_waktu }}</td>
              <td class="px-3 py-2 border">
                @if($tong->latitude && $tong->longitude)
                  <a href="https://www.google.com/maps?q={{ $tong->latitude }},{{ $tong->longitude }}" target="_blank" class="text-blue-600 underline">Lihat Maps</a>
                @else
                  N/A
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="10" class="px-3 py-3 text-center text-gray-500">Belum ada data</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- Container Penuh --}}
  <div class="bg-white shadow-md rounded-lg mb-6">
    <h3 class="bg-red-600 text-white px-4 py-2 rounded-t-lg text-xl font-bold">Container Penuh</h3>
    <div class="overflow-x-auto">
      <table class="min-w-full border border-gray-300">
        <thead class="bg-red-100">
          <tr>
            <th class="px-3 py-2 border">No</th>
            <th class="px-3 py-2 border">Kode</th>
            <th class="px-3 py-2 border">Lokasi</th>
            <th class="px-3 py-2 border">Latitude</th>
            <th class="px-3 py-2 border">Longitude</th>
            <th class="px-3 py-2 border">Kapasitas</th>
            <th class="px-3 py-2 border">Persen</th>
            <th class="px-3 py-2 border">Status</th>
            <th class="px-3 py-2 border">Update Waktu</th>
            <th class="px-3 py-2 border">Maps</th>
          </tr>
        </thead>
        <tbody>
          @forelse($penuh as $index => $tong)
            <tr class="text-center hover:bg-gray-50">
              <td class="px-3 py-2 border">{{ $index+1 }}</td>
              <td class="px-3 py-2 border">{{ $tong->kode }}</td>
              <td class="px-3 py-2 border">{{ $tong->lokasi }}</td>
              <td class="px-3 py-2 border">{{ $tong->latitude ?? 'N/A' }}</td>
              <td class="px-3 py-2 border">{{ $tong->longitude ?? 'N/A' }}</td>
              <td class="px-3 py-2 border">{{ $tong->kapasitas }}</td>
              <td class="px-3 py-2 border">{{ $tong->persen }}%</td>
              <td class="px-3 py-2 border"><span class="bg-red-600 text-white px-2 py-1 rounded">Penuh</span></td>
              <td class="px-3 py-2 border">{{ $tong->update_waktu }}</td>
              <td class="px-3 py-2 border">
                @if($tong->latitude && $tong->longitude)
                  <a href="https://www.google.com/maps?q={{ $tong->latitude }},{{ $tong->longitude }}" target="_blank" class="text-blue-600 underline">Lihat Maps</a>
                @else
                  N/A
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="10" class="px-3 py-3 text-center text-gray-500">Belum ada data</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</div>

