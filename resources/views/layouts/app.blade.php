 <!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SmartBin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <style>
    body {
      background: #f4f6f9;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
    }
    .navbar {
      background: linear-gradient(90deg, #0D47A1, #1976D2);
      padding: 15px 40px;
      display: flex;
      
      justify-content: space-between;
      align-items: center;
      color: white;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }
    .navbar .logo { display: flex; align-items: center; }
    .navbar .logo-img { width: 30px; height: 30px; margin-right: 10px; }
    .navbar .nav-links a {
      color: #fff; text-decoration: none; font-size: 16px; font-weight: 700;
      margin: 0 15px; transition: all 0.3s ease; padding: 6px 12px; border-radius: 5px;
    }
    .navbar .nav-links a.active { background: #0D47A1; color: #fff; }
    .navbar .nav-links a:hover { background: rgba(255, 255, 255, 0.2); }
    .navbar .btn-logout {
      background: #f44336; color: white; border: none; padding: 8px 16px;
      border-radius: 5px; cursor: pointer; transition: 0.3s;
    }
    .navbar .btn-logout:hover { background: #d32f2f; }
    .judul-info {
      font-family: 'Lato', sans-serif; /* Ganti dengan font yang diinginkan */
      font-size: 24px;                  /* Ukuran font */
      font-weight: bold;               /* Ketebalan font */
      color: #ffffffff;                     /* Warna font */
    }
  </style>
</head>
<body>
  <div class="navbar">
    <div class="logo">SmartBin</div>
    <div class="nav-links">
      <!-- <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>
      <a href="/info" class="{{ request()->is('info') ? 'active' : '' }}">Info</a>
      <a href="/admin" class="{{ request()->is('dashboard') ? 'active' : '' }}">Admin</a> -->
      <h3 class="judul-info">Info Tempat Sampah</h3>

    </div>
    <a href="{{ url()->previous() }}" 
   class="block py-2 px-4 rounded bg-white text-blue-1500 hover:bg-gray-100" 
   style="text-decoration: none;">
  Kembali
</a>
 




  </div>

  <div class="container my-4">
    @yield('content')
  </div>
  
</body>
</html>
