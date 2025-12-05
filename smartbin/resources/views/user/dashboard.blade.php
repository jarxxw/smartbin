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
      <a href="/info">Info</a>
    </div>
    <!-- Tombol Logout -->
    <button class="btn-logout" onclick="window.location.href='{{ route('logout') }}'">Logout</button>
  </div>

  <!-- Konten -->
  <div class="container-fluid my-4">

    <div class="row g-3 mb-4">
      <!-- Kosong -->
      <div class="col-6 col-md-3">
        <a href="{{ route('infokosong') }}" class="card-link">
          <div class="card bg-success text-white text-center card-custom">
            <h5>Kosong</h5>
            <h3 id="valKosong">{{ $kosong }}</h3>
          </div>
        </a>
      </div>

      <!-- Berisi -->
      <div class="col-6 col-md-3">
        <a href="{{ route('infoberisi') }}" class="card-link">
          <div class="card bg-warning text-dark text-center card-custom">
            <h5>Berisi</h5>
            <h3 id="valBerisi">{{ $berisi }}</h3>
          </div>
        </a>
      </div>

      

      <!-- Penuh -->
      <div class="col-6 col-md-3">
        <a href="{{ route('infopenuh') }}" class="card-link">
          <div class="card bg-danger text-white text-center card-custom">
            <h5>Penuh</h5>
            <h3 id="valPenuh">{{ $penuh }}</h3>
          </div>
        </a>
      </div>

      <!-- Total -->
      <div class="col-6 col-md-3">
        <a href="{{ route('infototal') }}" class="card-link">
          <div class="card bg-primary text-white text-center card-custom">
            <h5>Total</h5>
            <h3 id="valTotal">{{ $total }}</h3>
          </div>
        </a>
      </div>
    </div>

    <!-- Chart & Map -->
    <div class="row g-3">
      <div class="col-md-6 d-flex justify-content-center align-items-center">
        <div class="chart-container">
          <canvas id="myChart"></canvas>
        </div>
      </div>
      <div class="col-md-6">
        <div id="map"></div>
        <div style="text-align: center; margin-top: 10px; font-size: 12px; color: #666;">
          <p>🗑️ Klik pada marker tong sampah untuk melihat detail dan mendapatkan rute</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Script Chart.js -->
  <script>
    const ctx = document.getElementById('myChart').getContext('2d');
    const myChart = new Chart(ctx, {
      type: 'pie',
      data: {
        labels: ['Kosong', 'Berisi', 'Penuh'],
        datasets: [{
          data: [{{ $kosong }}, {{ $berisi }}, {{ $penuh }}],
          backgroundColor: ['#198754', '#ffc107', '#d32f2f'],
        }]
      },
      options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });

    // Auto update tiap 5 detik
    setInterval(() => {
      fetch('/api/dashboard')
        .then(res => res.json())
        .then(data => {
          // Update card
          document.getElementById("valKosong").innerText = data.kosong;
          document.getElementById("valBerisi").innerText = data.berisi;
          document.getElementById("valPenuh").innerText = data.penuh;
          document.getElementById("valTotal").innerText = data.total;

          // Update Chart
          myChart.data.datasets[0].data = [
            data.kosong, data.berisi, data.penuh
          ];
          myChart.update();
        })
        .catch(err => console.error(err));
    }, 5000);
  </script>

  <!-- Leaflet Map -->
  <script>
    var map = L.map('map').setView([-0.2289, 100.6320], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    var greenIcon = L.icon({ iconUrl: 'https://cdn-icons-png.flaticon.com/512/5028/5028066.png', iconSize: [25, 25] });
    var yellowIcon = L.icon({ iconUrl: 'https://cdn-icons-png.flaticon.com/512/5028/5028066.png', iconSize: [25, 25] });
    var orangeIcon = L.icon({ iconUrl: 'https://cdn-icons-png.flaticon.com/512/5028/5028066.png', iconSize: [25, 25] });
    var redIcon   = L.icon({ iconUrl: 'https://cdn-icons-png.flaticon.com/512/5028/5028066.png', iconSize: [25, 25] });

    @foreach($containers as $c)
      @if($c->latitude && $c->longitude)
        var icon;
        if ("{{ $c->status }}" === "Kosong") icon = greenIcon;
        else if ("{{ $c->status }}" === "Berisi") icon = yellowIcon;
        else icon = redIcon;

        var marker = L.marker([{{ $c->latitude }}, {{ $c->longitude }}], {icon: icon}).addTo(map);

        var popupContent = "<div style='text-align: center;'>" +
                          "<b>{{ $c->kode }}</b><br>" +
                          "Status: {{ ucfirst($c->status) }}<br>" +
                          "Kapasitas: {{ $c->persen }}%<br>" +
                          "📍 {{ $c->lokasi }}<br>" +
                          "<button onclick='getDirections({{ $c->latitude }}, {{ $c->longitude }}, \"{{ $c->lokasi }}\")' " +
                          "style='background: #4285f4; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; margin-top: 10px;'>" +
                          "🗺️ Get Directions</button>" +
                          "</div>";

        marker.bindPopup(popupContent);
      @endif
    @endforeach

    function getDirections(lat, lng, locationName) {
      if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
          function(position) {
            var userLat = position.coords.latitude;
            var userLng = position.coords.longitude;
            var url = "https://www.google.com/maps/dir/" +
                     userLat + "," + userLng + "/" +
                     lat + "," + lng;
            window.open(url, '_blank');
          },
          function(error) {
            var url = "https://www.google.com/maps/search/?api=1&query=" +
                     lat + "," + lng;
            window.open(url, '_blank');
          }
        );
      } else {
        var url = "https://www.google.com/maps/search/?api=1&query=" +
                 lat + "," + lng;
        window.open(url, '_blank');
      }
    }
  </script>
</body>
</html>
