<x-guest-layout>

<div class="w-full max-w-md mx-auto">

    <div class="bg-white p-8 rounded-2xl shadow-xl">

        <h1 class="text-3xl font-bold text-center text-green-700 mb-2">
            Register
        </h1>

        <p class="text-center text-gray-500 mb-8">
            CV. BINAPUTRA
        </p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-4">

                <label class="block mb-2">
                    Nama
                </label>

                <input
                    type="text"
                    name="name"
                    class="w-full border rounded-lg p-3"
                    required>

            </div>

            <div class="mb-4">

                <label class="block mb-2">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    class="w-full border rounded-lg p-3"
                    required>

            </div>

            <div class="mb-4">

                <label class="block mb-2">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="w-full border rounded-lg p-3"
                    required>

            </div>

            <div class="mb-6">

                <label class="block mb-2">
                    Konfirmasi Password
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    class="w-full border rounded-lg p-3"
                    required>

            </div>

            <button
                type="submit"
                class="w-full bg-green-600 hover:bg-green-700 text-white p-3 rounded-lg">

                Register

            </button>

        </form>

        <div class="text-center mt-5">

            <a href="{{ route('login') }}"
               class="text-green-600">

                Sudah punya akun? Login

            </a>

        </div>

    </div>

</div>

</x-guest-layout>