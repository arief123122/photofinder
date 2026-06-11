<x-guest-layout>

<div class="min-h-screen flex">

    <!-- LEFT -->

    <div class="hidden lg:flex w-1/2 relative">

        <img
            src="https://images.unsplash.com/photo-1552674605-db6ffd4facb5?q=80&w=2000"
            class="w-full h-screen object-cover">

        <div class="absolute inset-0 bg-black/60"></div>

        <div class="absolute inset-0 flex flex-col justify-center px-12 text-white">

            <h1 class="text-5xl font-bold mb-6">
                PhotoFinder
            </h1>

            <p class="text-xl mb-8">
                Temukan foto terbaik dari event lari Anda.
            </p>

            <div class="space-y-4 text-lg">

                <div>✓ OCR Nomor Bib Otomatis</div>
                <div>✓ Pencarian Foto Cepat</div>
                <div>✓ Download JPG</div>
                <div>✓ Download PDF</div>
                <div>✓ Manajemen Event</div>
                <div>✓ Upload Ribuan Foto</div>

            </div>

        </div>

    </div>

    <!-- RIGHT -->

    <div class="w-full lg:w-1/2 flex items-center justify-center bg-white">

        <div class="w-full max-w-md">

            <h2 class="text-4xl font-bold mb-2">
                Welcome Back
            </h2>

            <p class="text-gray-500 mb-8">
                Login sebagai admin event
            </p>

            <form method="POST" action="{{ route('login') }}">

                @csrf

                <div class="mb-4">

                    <label class="block mb-2">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="w-full border rounded-lg px-4 py-3"
                        required>

                </div>

                <div class="mb-6">

                    <label class="block mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="w-full border rounded-lg px-4 py-3"
                        required>

                </div>

                <button
                    class="w-full bg-orange-500 text-white py-3 rounded-lg">

                    Login

                </button>

            </form>

            <div class="mt-6 text-center">

                Belum punya akun?

                <a href="{{ route('register') }}"
                   class="text-orange-500">

                    Register

                </a>

            </div>

        </div>

    </div>

</div>

</x-guest-layout>