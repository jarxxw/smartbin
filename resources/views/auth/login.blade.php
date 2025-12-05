<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - SmartBin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-blue-100 p-4">

  <!-- Container Utama -->
  <div class="bg-white shadow-lg rounded-2xl overflow-hidden flex flex-col md:flex-row w-full max-w-5xl">
    
    <!-- Bagian Gambar -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-6 md:p-10 bg-white">
      <img src="https://cdn-icons-png.flaticon.com/512/8835/8835400.png" 
           alt="Recycle Bin Illustration" 
           class="w-60 h-60 md:w-80 md:h-80 object-contain">
    </div>

    <!-- Bagian Form Login -->
    <div class="w-full md:w-1/2 bg-blue-50 p-8 md:p-10 flex flex-col justify-center">
      <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2">W E L C O M E</h1>
      <h2 class="text-3xl md:text-4xl font-extrabold text-blue-600 mb-4">to SmartBin</h2>
      <p class="text-gray-600 mb-6 text-sm md:text-base">
        "Buang sampah tepat waktu bukan hanya menjaga lingkungan, tapi juga masa depan kita"
      </p>

      <!-- Pesan Error -->
      @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4 text-center">
            {{ session('error') }}
        </div>
      @endif

      <!-- Pesan Sukses -->
      @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4 text-center">
            {{ session('success') }}
        </div>
      @endif

      <!-- Form Login -->
      <h3 class="text-lg font-semibold text-gray-700 mb-3">Silahkan Login</h3>
      <form action="{{ url('/login') }}" method="POST">
        @csrf
        <div class="mb-3">
          <label class="block text-sm mb-1">Username</label>
          <input type="text" name="username" 
                 class="w-full p-2 border rounded-lg focus:outline-none focus:ring focus:ring-blue-300" 
                 required>
        </div>
        <div class="mb-3">
          <label class="block text-sm mb-1">Password</label>
          <input type="password" name="password" 
                 class="w-full p-2 border rounded-lg focus:outline-none focus:ring focus:ring-blue-300" 
                 required>
        </div>
        <div class="flex justify-center">
          <button type="submit" 
                  class="bg-blue-400 text-white px-8 py-2 rounded-md hover:bg-blue-500 transition">
            Login
          </button>
        </div>

        <!-- Link WhatsApp -->
        <p class="text-center text-sm text-gray-600 mt-4">
          <a href="https://wa.me/6282287479373?text=Halo%20Saya%20ingin%20bergabung%20dengan%20SmartBin%20sebagai%20Petugas" 
             target="_blank" 
             class="text-blue-600 font-semibold hover:underline">
            Belum punya akun?
          </a>
        </p>
      </form>
    </div>
  </div>

</body>
</html>
