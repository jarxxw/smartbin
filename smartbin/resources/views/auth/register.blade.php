<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrasi - SmartBin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-green-100 to-green-200 p-4">

  <!-- Container Utama -->
  <div class="bg-white shadow-xl rounded-3xl overflow-hidden flex flex-col lg:flex-row w-full max-w-6xl">

    <!-- Bagian Form Registrasi -->
    <div class="w-full lg:w-1/2 bg-gradient-to-br from-green-50 to-green-100 p-6 sm:p-8 lg:p-12 flex flex-col justify-center">
      <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-800 mb-2">Daftar Akun</h1>
      <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-green-600 mb-4">SmartBin</h2>
      <p class="text-gray-600 mb-6 text-sm sm:text-base lg:text-lg leading-relaxed">
        "Bergabunglah untuk membantu menjaga lingkungan dengan memantau tong sampah secara cerdas"
      </p>

      <!-- Pesan Error -->
      @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm">
          <ul>
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- Pesan Sukses -->
      @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 text-sm">
          {{ session('success') }}
        </div>
      @endif

      <!-- Form Registrasi -->
      <form action="{{ url('/register') }}" method="POST" class="space-y-4">
        @csrf
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
          <input type="text" name="nama"
                 class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                 placeholder="Masukkan nama lengkap"
                 value="{{ old('nama') }}"
                 required>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Nomor HP</label>
          <input type="text" name="no_hp"
                 class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                 placeholder="Masukkan nomor HP"
                 value="{{ old('no_hp') }}"
                 required>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
          <textarea name="alamat"
                    class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                    placeholder="Masukkan alamat"
                    rows="3"
                    required>{{ old('alamat') }}</textarea>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
          <input type="password" name="password"
                 class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                 placeholder="Masukkan password"
                 required>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
          <input type="password" name="password_confirmation"
                 class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                 placeholder="Konfirmasi password"
                 required>
        </div>
        <div class="flex justify-center pt-2">
          <button type="submit"
                  class="bg-green-500 hover:bg-green-600 text-white font-medium px-8 py-3 rounded-lg transition duration-200 transform hover:scale-105 shadow-md">
            Daftar
          </button>
        </div>

        <!-- Link ke Login -->
        <p class="text-center text-sm text-gray-600 mt-6">
          Sudah punya akun?
          <a href="{{ url('/login') }}" class="font-semibold text-green-600 hover:text-green-800 transition">
            Login di sini
          </a>
        </p>
      </form>
    </div>

    <!-- Bagian Gambar -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-8 lg:p-12 bg-white">
      <img src="https://cdn-icons-png.flaticon.com/512/8835/8835400.png"
           alt="Recycle Bin Illustration"
           class="w-48 h-48 sm:w-60 sm:h-60 lg:w-80 lg:h-80 object-contain animate-pulse">
    </div>

  </div>

</body>
</html>
