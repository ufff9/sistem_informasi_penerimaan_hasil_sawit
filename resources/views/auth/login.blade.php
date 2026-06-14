<x-guest-layout>

<div class="w-full max-w-md mx-auto">

    <div class="bg-white p-8 rounded-2xl shadow-xl">

        <h1 class="text-3xl font-bold text-center text-green-700 mb-2">
            Login
        </h1>

        <p class="text-center text-gray-500 mb-8">
            CV. BINAPUTRA
        </p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-4">

                <label class="block mb-2 font-medium">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    class="w-full border rounded-lg p-3"
                    required>

            </div>

            <div class="mb-6">

                <label class="block mb-2 font-medium">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="w-full border rounded-lg p-3"
                    required>

            </div>

            <button
                type="submit"
                class="w-full bg-green-600 hover:bg-green-700 text-white p-3 rounded-lg">

                Login

            </button>

        </form>

        <div class="text-center mt-5">

            <a href="{{ route('register') }}"
               class="text-green-600">

                Belum punya akun? Register

            </a>

        </div>

    </div>

</div>

</x-guest-layout>