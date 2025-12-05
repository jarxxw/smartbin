<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard IoT Sampah</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap & Chart.js -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <style>
    body { margin: 0; font-family: 'Segoe UI', sans-serif; background: #f5f7fa; }
    .navbar {
      background: linear-gradient(90deg, #0D47A1, #1976D2);
      padding: 15px 40px; display: flex; justify-content: space-between;
      align-items: center; color: white; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }
    .navbar .logo { font-size: 24px; font-weight: bold; }
    .navbar .nav-links a {
      color: #fff; text-decoration: none; font-size: 16px; font-weight: 700;
      margin: 0 15px; transition: all 0.3s ease; padding: 6px 12px; border-radius: 5px;
    }
    .navbar .nav-links a:hover { background: rgba(255,255,255,0.2); }
    .btn-logout { background: #f44336; color: white; border: none; padding: 8px 16px; border-radius: 5px; }
    .btn-logout:hover { background: #d32f2f; }

    .card-custom { padding: 12px !important; min-height: 90px; transition: 0.3s; cursor: pointer; border-radius: 12px; }
    .card-custom:hover { transform: translateY(-5px); box-shadow: 0 0 15px rgba(0,0,0,0.2); }

    .bg-success:hover { box-shadow: 0 0 20px rgba(25, 135, 84, 0.6); }
    .bg-warning:hover { box-shadow: 0 0 20px rgba(255, 193, 7, 0.7); }
    .bg-danger:hover { box-shadow: 0 0 20px rgba(220, 53, 69, 0.6); }
    .bg-primary:hover { box-shadow: 0 0 20px rgba(13, 110, 253, 0.6); }

    #map { height: 400px; border-radius: 12px; }

    .chart-fixed-height { height: 300px; }
    .fade-in { animation: fadeIn 0.8s ease-in-out; }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>

<body>
  <!-- 🔹 Navbar -->
  <div class="navbar">
    <div class="logo">SmartBin Payakumbuh</div>
    <div class="nav-links">
      <a href="{{ route('dashboard') }}" class="active">Dashboard</a>
      <a href="{{ route('info') }}">Info</a>
    </div>
    <button class="btn-logout" onclick="window.location.href='{{ route('logout') }}'">Logout</button>
  </div>

  <div class="container-fluid my-4">

    {{-- 🔹 Filter Kecamatan & Kelurahan --}}
    <div class="container-fluid mb-4">
      <form action="{{ route('dashboard') }}" method="GET" class="row g-3 align-items-end justify-content-center">

        {{-- Kecamatan --}}
        <div class="col-12 col-md-4">
          <label class="form-label fw-bold" style="font-size: 18px;">Kecamatan</label>
          <select name="kecamatan_id" id="kecamatan" class="form-control form-control-lg" style="height: 50px; font-size: 16px;">
            <option value="">-- Pilih Kecamatan --</option>
            <option value="">Semua</option>
            @foreach($kecamatans as $kec)
              <option value="{{ $kec->id_kecamatan ?? $kec->id }}" 
                {{ request('kecamatan_id') == ($kec->id_kecamatan ?? $kec->id) ? 'selected' : '' }}>
                {{ $kec->nama_kecamatan ?? $kec->nama }}
              </option>
            @endforeach
          </select>
        </div>

        {{-- Kelurahan --}}
        <div class="col-12 col-md-4">
          <label class="form-label fw-bold" style="font-size: 18px;">Kelurahan</label>
          <select name="kelurahan_id" id="kelurahan" class="form-control form-control-lg" style="height: 50px; font-size: 16px;">
            <option value="">Semua</option>
            @foreach($kelurahans as $kel)
              @if(!request('kecamatan_id') || $kel->id_kecamatan == request('kecamatan_id'))
                <option value="{{ $kel->id_kelurahan ?? $kel->id }}" 
                  {{ request('kelurahan_id') == ($kel->id_kelurahan ?? $kel->id) ? 'selected' : '' }}>
                  {{ $kel->nama_kelurahan ?? $kel->nama }}
                </option>
              @endif
            @endforeach
          </select>
        </div>

        {{-- Tombol --}}
        <div class="col-12 col-md-2">
          <button type="submit" class="btn btn-primary w-100" style="height: 50px; font-size: 16px;">Tampilkan</button>
        </div>
      </form>
    </div>


 
    <div class="container-fluid bg-white p-4 rounded shadow mb-4 fade-in">
      <h4 class="fw-bold mb-3 text-center">Statistik Container</h4>

      <div class="row g-3">
        <div class="col-6 col-md-3">
          <a href="{{ route('infototal', ['kecamatan_id' => request('kecamatan_id'), 'kelurahan_id' => request('kelurahan_id')]) }}" class="text-decoration-none text-white">
            <div class="card bg-primary text-center card-custom text-white">
              <h5>Total Container</h5>
              <h3 id="valTotal">{{ $total }}</h3>
            </div>
          </a>
        </div>

        <div class="col-6 col-md-3">
          <a href="{{ route('infokosong', ['kecamatan_id' => request('kecamatan_id'), 'kelurahan_id' => request('kelurahan_id')]) }}" class="text-decoration-none text-white">
            <div class="card bg-success text-center card-custom text-white">
              <h5>Container Kosong (0%)</h5>
              <h3 id="valKosong">{{ $kosong }}</h3>
            </div>
          </a>
        </div>

        <div class="col-6 col-md-3">
          <a href="{{ route('infoberisi', ['kecamatan_id' => request('kecamatan_id'), 'kelurahan_id' => request('kelurahan_id')]) }}" class="text-decoration-none text-dark">
            <div class="card bg-warning text-center card-custom text-white">
              <h5>Container Berisi (1% - 75%)</h5>
              <h3 id="valBerisi">{{ $berisi }}</h3>
            </div>
          </a>
        </div>

        <div class="col-6 col-md-3">
          <a href="{{ route('infopenuh', ['kecamatan_id' => request('kecamatan_id'), 'kelurahan_id' => request('kelurahan_id')]) }}" class="text-decoration-none text-white">
            <div class="card bg-danger text-center card-custom text-white">
              <h5>Container Penuh (76% - 100%)</h5>
              <h3 id="valPenuh">{{ $penuh }}</h3>
            </div>
          </a>
        </div>


      </div>
    </div>


 
    <div class="row mb-4">
      <div class="col-12">
        <div id="map"></div>
        <p class="text-center text-muted mt-2">🗑️ Klik marker untuk melihat detail & rute</p>
      </div>
    </div>


     
    <div class="container-fluid bg-white p-4 rounded shadow fade-in">
      <h4 class="fw-bold mb-3 text-center">Diagram Statistik</h4>

      <div class="row">
        <div class="col-md-6 mb-3">
          <canvas id="myChart1" class="chart-fixed-height"></canvas>
        </div>
        <div class="col-md-6 mb-3">
          <canvas id="myChart2" class="chart-fixed-height"></canvas>
        </div>
      </div>
    </div>
  </div>


  {{-- 🔹 Chart Script --}}
  <script>
    // Pie Chart
    const ctx1 = document.getElementById('myChart1');
    new Chart(ctx1, {
      type: 'pie',
      data: {
        labels: ['Container Kosong (0%)', 'Container Berisi (1% - 75%)', 'Container Penuh (76% - 100%)'],
        datasets: [{
          label: 'Jumlah Container',
          data: [{{ $kosong }}, {{ $berisi }}, {{ $penuh }}],
          backgroundColor: ['#198754', '#ffc107', '#dc3545']
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
      }
    });

    // Bar Chart
    const ctx2 = document.getElementById('myChart2');
    new Chart(ctx2, {
      type: 'bar',
      data: {
        labels: ['Container Kosong (0%)', 'Container Berisi (1% - 75%)', 'Container Penuh (76% - 100%)'],
        datasets: [{
          label: 'Jumlah Container',
          data: [{{ $kosong }}, {{ $berisi }}, {{ $penuh }}],
          backgroundColor: ['#198754', '#ffc107', '#dc3545']
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
      }
    });
  </script>


  {{-- 🔹 Map --}}
    {{-- 🔹 Map --}}
  <script>
    var map = L.map('map').setView([-0.2289, 100.6320], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    var greenIcon = L.icon({ iconUrl: 'https://cdn-icons-png.flaticon.com/512/5028/5028064.png', iconSize: [25, 25] });
    var yellowIcon = L.icon({ iconUrl: 'https://cdn-icons-png.flaticon.com/512/5028/5028066.png', iconSize: [25, 25] });
    var redIcon = L.icon({ iconUrl: 'https://cdn-icons-png.flaticon.com/512/5028/5028068.png', iconSize: [25, 25] });

    @foreach($containers as $c)
      @if($c->latitude && $c->longitude)
        var icon;
        if ("{{ $c->status }}" === "Kosong") icon = greenIcon;
        else if ("{{ $c->status }}" === "Berisi") icon = yellowIcon;
        else icon = redIcon;

        var marker = L.marker([{{ $c->latitude }}, {{ $c->longitude }}], { icon }).addTo(map);

        // ✅ Tambahan tombol Get Destination di popup
        marker.bindPopup(`
          <b>{{ $c->kode }}</b><br>
          Status: {{ $c->status }}<br>
          Kapasitas: {{ $c->persen ?? 'N/A' }}%<br>
          📍 {{ $c->lokasi }}<br><br>
          <button class="btn btn-success btn-sm w-100" onclick="openGMaps({{ $c->latitude }}, {{ $c->longitude }})">
            Get Destination
          </button>
        `);
      @endif
    @endforeach

    // ✅ Fungsi untuk membuka arah di Google Maps
    function openGMaps(lat, lng) {
      const url = `https://www.google.com/maps/dir/?api=1&destination=${lat},${lng}`;
      window.open(url, '_blank');
    }
  </script>



  {{-- 🔹 AJAX Filter Kelurahan --}}
  <script>
    $('#kecamatan').on('change', function() {
      let kecamatanID = $(this).val();
      let kelurahanSelect = $('#kelurahan');
      kelurahanSelect.html('<option value="">Memuat...</option>');

      if (kecamatanID) {
        $.ajax({
         url: '/get-kelurahan/' + kecamatanID,
          type: 'GET',
          data: { kecamatan_id: kecamatanID },
          success: function(data) {
            kelurahanSelect.empty();
            kelurahanSelect.append('<option value="">-- Pilih Kelurahan --</option>');
            $.each(data, function(key, value) {
              kelurahanSelect.append('<option value="' + value.id_kelurahan + '">' + value.nama_kelurahan + '</option>');
            });
          },
          error: function() {
            kelurahanSelect.html('<option value="">Gagal memuat</option> ');
          }
        });
      } else {
        kelurahanSelect.html('<option value="">-- Pilih Kelurahan --</option>');
      }
    });
  </script>

</body>
</html>
