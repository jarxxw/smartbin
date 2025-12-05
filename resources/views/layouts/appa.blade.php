<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Bin Monitoring - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @yield('head')
    <style>
        @media (max-width: 767px) {
            .sidebar {
                display: none;
                position: absolute;
                top: 0;
                left: 0;
                width: 70%;
                height: 100%;
                z-index: 50;
            }
            .sidebar.active {
                display: block;
                background: #1e3a8a;
            }
        }
    </style>
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen relative">
    <!-- Sidebar -->
    <aside class="sidebar w-64 bg-blue-900 text-white p-6 md:block hidden">
        <h2 class="text-2xl font-bold mb-10 text-center">SmartBin Admin</h2>
        <nav class="space-y-4">
            <a href="/admin" class="block py-2 px-4 rounded hover:bg-blue-700 {{ request()->is('admin') ? 'bg-blue-800' : '' }}">Home</a>
            <a href="/data-tong" class="block py-2 px-4 rounded hover:bg-blue-700 {{ request()->is('data-tong') ? 'bg-blue-800' : '' }}">Data Tong</a>
            <a href="/pengguna" class="block py-2 px-4 rounded hover:bg-blue-700 {{ request()->is('pengguna*') ? 'bg-blue-800' : '' }}">Pengguna</a>
            <a href="/penugasan" class="block py-2 px-4 rounded hover:bg-blue-700 bg-blue-800' : '' }}">Penugasan</a>
            <a href="/wilayah" class="block py-2 px-4 rounded hover:bg-blue-700 bg-blue-800' : '' }}">Wilayah</a>
            <!-- <a href="/penugasan" class="block py-2 px-4 rounded hover:bg-blue-700 {{ request()->is('penugasan*') ? 'bg-blue-800' : '' }}">Penugasan</a> -->
            
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6 w-full">
        <!-- Header -->
        <div class="relative mb-6 flex justify-between items-center">
            <button id="menuBtn" class="md:hidden bg-blue-600 text-white px-3 py-2 rounded">☰ Menu</button>
            <h1 class="text-3xl font-bold text-center md:flex-1">Halaman Admin</h1>
            <!-- <button class="bg-red-700 px-4 py-2 rounded text-white">Admin</button> -->
        </div>

        @yield('content')
    </main>
</div>

@yield('scripts')

<script>
    // Toggle sidebar di layar kecil
    const menuBtn = document.getElementById('menuBtn');
    const sidebar = document.querySelector('.sidebar');

    menuBtn.addEventListener('click', () => {
        sidebar.classList.toggle('active');
    });
</script>

</body>
</html>
