<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Perpustakaan Sekolah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        .sidebar-active { background: linear-gradient(135deg, #667eea, #764ba2); }
    </style>
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-lg hidden md:block">
        <div class="p-6 text-center border-b">
            <div class="w-12 h-12 mx-auto bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center text-white">
                <i class="fas fa-book-open text-xl"></i>
            </div>
            <h2 class="mt-2 font-bold">Perpustakaan</h2>
            <p class="text-sm text-gray-500">Sekolah Digital</p>
        </div>

        <nav class="mt-6 px-4 space-y-2">
            <a href="{{ route('siswa.dashboard') }}"
               class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-100 
               {{ request()->routeIs('siswa.dashboard') ? 'sidebar-active text-white' : 'text-gray-700' }}">
                <i class="fas fa-home mr-3"></i> Dashboard
            </a>

            <a href="{{ route('siswa.pinjam') }}"
               class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-100
               {{ request()->routeIs('siswa.pinjam') ? 'sidebar-active text-white' : 'text-gray-700' }}">
                <i class="fas fa-book mr-3"></i> Pinjam Buku
            </a>

            <a href="{{ route('siswa.kembali') }}"
               class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-100
               {{ request()->routeIs('siswa.kembali') ? 'sidebar-active text-white' : 'text-gray-700' }}">
                <i class="fas fa-undo mr-3"></i> Pengembalian
            </a>

            <a href="{{ route('siswa.riwayat') }}"
               class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-100
               {{ request()->routeIs('siswa.riwayat') ? 'sidebar-active text-white' : 'text-gray-700' }}">
                <i class="fas fa-history mr-3"></i> Riwayat
            </a>

            <a href="{{ route('siswa.profile') }}"
               class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-100
               {{ request()->routeIs('siswa.profile') ? 'sidebar-active text-white' : 'text-gray-700' }}">
                <i class="fas fa-user mr-3"></i> Profil Saya
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">

        <!-- Topbar -->
        <header class="bg-white shadow-sm px-6 py-4 flex justify-between items-center">
            <h1 class="font-semibold text-lg">@yield('title')</h1>

            <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-600">{{ Auth::user()->name }}</span>

                <a href="{{ route('logout') }}" class="text-red-500 hover:text-red-700">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-6">
            @yield('content')
        </main>

    </div>
</div>

</body>
</html>
