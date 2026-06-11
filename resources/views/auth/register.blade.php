<x-guest-layout>

<div class="min-h-screen flex">

    <!-- LEFT -->

    <div class="hidden lg:flex w-1/2 relative">

        <img
            src="https://images.unsplash.com/photo-1517649763962-0c623066013b?q=80&w=2000"
            class="w-full h-screen object-cover">

        <div class="absolute inset-0 bg-black/60"></div>

        <div class="absolute inset-0 flex flex-col justify-center px-12 text-white">

            <h1 class="text-5xl font-bold mb-6">
                Join PhotoFinder
            </h1>

            <p class="text-xl mb-8">
                Kelola foto event lari dengan mudah.
            </p>

            <div class="space-y-4 text-lg">

                <div>✓ Buat Event</div>
                <div>✓ Upload Foto</div>
                <div>✓ OCR Nomor Bib</div>
                <div>✓ Pencarian Cepat</div>
                <div>✓ Download JPG/PDF</div>
                <div>✓ Siap Face Recognition</div>

            </div>

        </div>

    </div>

    <!-- RIGHT -->

    <div class="w-full lg:w-1/2 flex items-center justify-center bg-white">

        <div class="w-full max-w-md">

            <h2 class="text-4xl font-bold mb-2">
                Create Account
            </h2>

            <p class="text-gray-500 mb-8">
                Daftarkan akun admin Anda
            </p>

            <form method="POST" action="{{ route('register') }}">

                @csrf

                <input
                    type="text"
                    name="name"
                    placeholder="Name"
                    class="w-full border rounded-lg px-4 py-3 mb-4"
                    required>

                <input
                    type="email"
                    name="email"
                    placeholder="Email"
                    class="w-full border rounded-lg px-4 py-3 mb-4"
                    required>

                <input
                    type="password"
                    name="password"
                    placeholder="Password"
                    class="w-full border rounded-lg px-4 py-3 mb-4"
                    required>

                <input
                    type="password"
                    name="password_confirmation"
                    placeholder="Confirm Password"
                    class="w-full border rounded-lg px-4 py-3 mb-6"
                    required>

                <button
                    class="w-full bg-orange-500 text-white py-3 rounded-lg">

                    Register

                </button>

            </form>

            <div class="mt-6 text-center">

                Sudah punya akun?

                <a href="{{ route('login') }}"
                   class="text-orange-500">

                    Login

                </a>

            </div>

        </div>

    </div>

</div>

</x-guest-layout>