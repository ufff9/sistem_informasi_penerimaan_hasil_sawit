<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV. BINAPUTRA</title>

    @vite(['resources/css/app.css'])
</head>

<body class="bg-gradient-to-br from-green-700 via-green-600 to-emerald-500">

<div class="min-h-screen flex items-center justify-center p-6">

    <div class="bg-white rounded-[32px] shadow-2xl max-w-5xl w-full p-10 md:p-16">

        <!-- Logo -->
        <div class="flex justify-center mb-6">

            <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center">

                <span class="text-5xl">🌴</span>

            </div>

        </div>

        <!-- Nama Perusahaan -->
        <h1 class="text-center text-5xl md:text-7xl font-extrabold text-slate-800">

            CV. BINAPUTRA

        </h1>

        <div class="w-40 h-1 bg-green-600 mx-auto rounded-full mt-5"></div>

        <!-- Judul -->
        <h2 class="text-center mt-8 text-2xl md:text-4xl font-bold text-slate-700 leading-relaxed">

            Sistem Informasi Penerimaan
            Hasil Panen Kelapa Sawit

        </h2>

        <!-- Deskripsi -->
        <p class="text-center text-slate-500 mt-6 text-lg md:text-xl leading-relaxed max-w-3xl mx-auto">

            Aplikasi berbasis web untuk mengelola data petani,
            penerimaan hasil panen, proses penimbangan,
            transaksi pembayaran, dan laporan hasil panen
            secara cepat, akurat, dan terintegrasi.

        </p>

        <!-- Tombol -->
        <div class="flex flex-col md:flex-row justify-center items-center gap-5 mt-12">

            <a href="{{ route('login') }}"
               class="w-56 text-center bg-green-600 hover:bg-green-700
                      text-white py-4 rounded-xl
                      font-semibold text-lg
                      shadow-lg transition duration-300">

                Login

            </a>

            <a href="{{ route('register') }}"
               class="w-56 text-center border-2 border-green-600
                      text-green-600 hover:bg-green-600
                      hover:text-white py-4 rounded-xl
                      font-semibold text-lg
                      transition duration-300">

                Register

            </a>

        </div>

        <!-- Footer -->
        <div class="text-center mt-12 text-slate-400">

            © {{ date('Y') }} CV. BINAPUTRA

        </div>

    </div>

</div>

</body>
</html>