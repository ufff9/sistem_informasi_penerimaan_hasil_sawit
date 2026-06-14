<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CV. BINAPUTRA</title>

    @vite(['resources/css/app.css'])

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-gray-100">

<div class="flex">

    <!-- Sidebar -->

    <aside class="w-64 min-h-screen bg-green-800 text-white">

    <div class="p-6 text-center border-b border-green-700">

        <img src="{{ asset('logo/logo.png') }}"
             class="w-20 h-20 mx-auto mb-3"
             onerror="this.style.display='none'">

        <h2 class="font-bold text-xl">
            CV. BINAPUTRA
        </h2>

        <p class="text-sm text-green-200">
            Sistem Informasi Sawit
        </p>

    </div>

    <nav class="mt-4">

        <a href="{{ route('dashboard') }}"
           class="block px-6 py-3 hover:bg-green-700">

            📊 Dashboard

        </a>

        <a href="{{ route('petani.index') }}"
           class="block px-6 py-3 hover:bg-green-700">

            👨‍🌾 Data Petani

        </a>

        <a href="{{ route('panen.index') }}"
           class="block px-6 py-3 hover:bg-green-700">

            🌴 Data Panen

        </a>

        <a href="{{ route('timbangan.index') }}"
           class="block px-6 py-3 hover:bg-green-700">

            ⚖️ Timbangan

        </a>

        <a href="{{ route('laporan.index') }}"
           class="block px-6 py-3 hover:bg-green-700">

            📄 Laporan

        </a>

        <form method="POST"
              action="{{ route('logout') }}">

            @csrf

            <button
                class="w-full text-left px-6 py-3 hover:bg-red-600">

                🚪 Logout

            </button>

        </form>

    </nav>

</aside>

    <!-- Content -->

    <div class="flex-1">

        <header class="bg-white shadow p-4">

            <div class="flex justify-between">

                <h2 class="font-bold">
                    Dashboard Admin
                </h2>

                <div>
                    {{ Auth::user()->name }}
                </div>

            </div>

        </header>

        <main class="p-6">

            @yield('content')

        </main>

    </div>

</div>

</body>
</html>