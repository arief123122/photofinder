<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>PhotoFinder - AI Powered Event Photo Platform</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .hero-bg {
            background-image:
                linear-gradient(to right, rgba(5, 10, 20, .95), rgba(5, 10, 20, .65), rgba(5, 10, 20, .35)),
                url('https://images.unsplash.com/photo-1552674605-db6ffd4facb5?q=80&w=2000');
            background-size: cover;
            background-position: center;
        }

        .photo-card-bg {
            background-size: cover;
            background-position: center;
        }

        .fade-white {
            background: linear-gradient(to top, white 25%, rgba(255,255,255,.85) 55%, rgba(255,255,255,0));
        }
    </style>
</head>

<body class="bg-white text-gray-900">

<!-- NAVBAR -->
<nav class="fixed top-0 left-0 right-0 z-50 bg-[#0d111a]/95 backdrop-blur border-b border-white/10">

    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <a href="{{ route('home') }}"
           class="flex items-center gap-3">

            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                <span class="text-xl">📸</span>
            </div>

            <div class="text-2xl font-bold">
                <span class="text-white">Photo</span><span class="text-orange-500">Finder</span>
            </div>

        </a>

        <div class="hidden md:flex items-center gap-8 text-white">

            <a href="{{ route('home') }}"
               class="bg-white/10 px-5 py-2 rounded-xl">
                Home
            </a>

            <a href="{{ route('find.photos') }}"
               class="hover:text-orange-400">
                Find Your Photos
            </a>

            <a href="#features"
               class="hover:text-orange-400">
                Features
            </a>

            <a href="#how"
               class="hover:text-orange-400">
                How It Works
            </a>

        </div>

        <div class="flex items-center gap-3">

            @guest

                <a href="{{ route('login') }}"
                   class="hidden md:inline-block border border-white/30 text-white px-5 py-2 rounded-xl hover:bg-white/10">
                    Log In
                </a>

                <a href="{{ route('register') }}"
                   class="bg-gradient-to-r from-orange-500 to-yellow-400 text-white px-5 py-2 rounded-xl font-semibold">
                    Sign Up Free
                </a>

            @endguest

            @auth

                <a href="{{ route('events.index') }}"
                   class="bg-orange-500 text-white px-5 py-2 rounded-xl font-semibold">
                    Manage Events
                </a>

            @endauth

        </div>

    </div>

</nav>


<!-- HERO -->
<section class="hero-bg min-h-screen flex items-center pt-24">

    <div class="max-w-7xl mx-auto px-6 w-full">

        <div class="max-w-3xl">

            <p class="text-orange-400 font-bold uppercase tracking-widest mb-5">
                AI-Powered Event Photo Platform
            </p>

            <h1 class="text-6xl md:text-8xl font-black text-white leading-tight">
                Find Your <br>
                Race <span class="text-orange-500">Photos</span>
            </h1>

            <p class="text-gray-200 text-xl mt-7 leading-relaxed max-w-2xl">
                Platform pencarian foto event berbasis teknologi pintar untuk membantu fotografer
                mengelola ribuan foto dan membantu peserta menemukan foto mereka dengan cepat.
            </p>

            <div class="flex flex-wrap gap-4 mt-10">

                <a href="{{ route('register') }}"
                   class="bg-gradient-to-r from-orange-500 to-yellow-400 text-white px-8 py-4 rounded-xl font-bold text-lg shadow-lg">
                    Get Started Free →
                </a>

                <a href="{{ route('find.photos') }}"
                   class="border border-white/40 text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-white/10">
                    Find Your Photos 🔍
                </a>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12 text-white">

                <div class="flex items-center gap-4">

                    <div class="w-12 h-12 rounded-xl bg-orange-500/20 flex items-center justify-center text-2xl">
                        🤖
                    </div>

                    <div>
                        <h4 class="font-bold">AI Detection</h4>
                        <p class="text-sm text-gray-300">Smart & Accurate</p>
                    </div>

                </div>

                <div class="flex items-center gap-4">

                    <div class="w-12 h-12 rounded-xl bg-orange-500/20 flex items-center justify-center text-2xl">
                        ⚡
                    </div>

                    <div>
                        <h4 class="font-bold">Instant Search</h4>
                        <p class="text-sm text-gray-300">Get photos fast</p>
                    </div>

                </div>

                <div class="flex items-center gap-4">

                    <div class="w-12 h-12 rounded-xl bg-orange-500/20 flex items-center justify-center text-2xl">
                        🔒
                    </div>

                    <div>
                        <h4 class="font-bold">Secure & Safe</h4>
                        <p class="text-sm text-gray-300">Privacy first</p>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- FOR PHOTOGRAPHERS / PARTICIPANTS -->
<section class="py-24 bg-white">

    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-14">

            <h2 class="text-5xl font-black">
                Built for Organizers and Participants
            </h2>

            <p class="text-gray-500 text-lg mt-4 max-w-3xl mx-auto">
                PhotoFinder memudahkan pembuat acara mengelola foto dan membantu peserta menemukan foto lomba mereka.
            </p>

        </div>

        <div class="grid md:grid-cols-2 gap-10">

            <!-- Photographer -->
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden border">

                <div class="h-72 relative photo-card-bg"
                     style="background-image:url('https://images.unsplash.com/photo-1516035069371-29a1b244cc32?q=80&w=1600');">

                    <div class="absolute inset-0 fade-white"></div>

                    <div class="absolute bottom-8 left-8 w-16 h-16 rounded-2xl bg-orange-500 flex items-center justify-center text-white text-3xl shadow-lg">
                        📷
                    </div>

                </div>

                <div class="p-8">

                    <h3 class="text-3xl font-black mb-4">
                        For Photographers
                    </h3>

                    <p class="text-gray-600 leading-relaxed mb-6">
                        Upload ribuan foto event, kelola galeri, dan biarkan sistem membantu proses pencarian
                        foto berdasarkan nomor bib dan wajah peserta.
                    </p>

                    <div class="space-y-4">

                        <p class="flex gap-3">
                            <span class="text-orange-500">●</span>
                            Automated bib number detection
                        </p>

                        <p class="flex gap-3">
                            <span class="text-orange-500">●</span>
                            Bulk upload & processing
                        </p>

                        <p class="flex gap-3">
                            <span class="text-orange-500">●</span>
                            Event gallery management
                        </p>

                        <p class="flex gap-3">
                            <span class="text-orange-500">●</span>
                            Photo download for participants
                        </p>

                    </div>

                </div>

            </div>


            <!-- Participants -->
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden border">

                <div class="h-72 relative photo-card-bg"
                     style="background-image:url('https://images.unsplash.com/photo-1594737625785-c6683fcf2f9d?q=80&w=1600');">

                    <div class="absolute inset-0 fade-white"></div>

                    <div class="absolute bottom-8 left-8 w-16 h-16 rounded-2xl bg-sky-500 flex items-center justify-center text-white text-3xl shadow-lg">
                        👥
                    </div>

                </div>

                <div class="p-8">

                    <h3 class="text-3xl font-black mb-4">
                        For Participants
                    </h3>

                    <p class="text-gray-600 leading-relaxed mb-6">
                        Peserta tidak perlu login. Cukup pilih event, cari berdasarkan nomor bib,
                        atau upload selfie untuk menemukan foto yang sesuai.
                    </p>

                    <div class="space-y-4">

                        <p class="flex gap-3">
                            <span class="text-sky-500">●</span>
                            Search by bib number
                        </p>

                        <p class="flex gap-3">
                            <span class="text-sky-500">●</span>
                            Search by selfie recognition
                        </p>

                        <p class="flex gap-3">
                            <span class="text-sky-500">●</span>
                            Download JPG instantly
                        </p>

                        <p class="flex gap-3">
                            <span class="text-sky-500">●</span>
                            No participant login required
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- FEATURES -->
<section id="features" class="py-24 bg-gray-50">

    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-16">

            <span class="bg-orange-100 text-orange-600 px-5 py-2 rounded-full font-bold text-sm">
                Powerful Features
            </span>

            <h2 class="text-5xl font-black mt-5">
                AI-Powered Photo Management
            </h2>

            <p class="text-gray-500 text-lg mt-4 max-w-3xl mx-auto">
                Teknologi pintar membantu membaca nomor bib, mencari wajah, dan memproses galeri foto event.
            </p>

        </div>

        <div class="grid md:grid-cols-3 gap-8">

            <!-- Bib Detection -->
            <div class="bg-white rounded-2xl shadow border overflow-hidden hover:shadow-xl transition">

                <div class="h-40 bg-cover bg-center relative"
                     style="background-image:url('https://images.unsplash.com/photo-1544717297-fa95b6ee9643?q=80&w=1400');">

                    <div class="absolute inset-0 bg-gradient-to-t from-white to-transparent"></div>

                    <div class="absolute bottom-[-24px] left-6 w-14 h-14 rounded-2xl bg-orange-500 text-white flex items-center justify-center text-2xl shadow-lg">
                        #
                    </div>

                </div>

                <div class="p-6 pt-10">

                    <h3 class="text-xl font-black">
                        Bib Detection
                    </h3>

                    <p class="text-gray-500 mt-3">
                        Membaca nomor bib dari foto event agar peserta mudah menemukan foto mereka.
                    </p>

                </div>

            </div>


            <!-- Facial Recognition -->
            <div class="bg-white rounded-2xl shadow border overflow-hidden hover:shadow-xl transition">

                <div class="h-40 bg-cover bg-center relative"
                     style="background-image:url('https://images.unsplash.com/photo-1535223289827-42f1e9919769?q=80&w=1400');">

                    <div class="absolute inset-0 bg-gradient-to-t from-white to-transparent"></div>

                    <div class="absolute bottom-[-24px] left-6 w-14 h-14 rounded-2xl bg-blue-500 text-white flex items-center justify-center text-2xl shadow-lg">
                        🙂
                    </div>

                </div>

                <div class="p-6 pt-10">

                    <h3 class="text-xl font-black">
                        Facial Recognition
                    </h3>

                    <p class="text-gray-500 mt-3">
                        Peserta bisa upload selfie untuk mencari foto yang cocok di galeri event.
                    </p>

                </div>

            </div>


            <!-- Fast Processing -->
            <div class="bg-white rounded-2xl shadow border overflow-hidden hover:shadow-xl transition">

                <div class="h-40 bg-cover bg-center relative"
                     style="background-image:url('https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=1400');">

                    <div class="absolute inset-0 bg-gradient-to-t from-white to-transparent"></div>

                    <div class="absolute bottom-[-24px] left-6 w-14 h-14 rounded-2xl bg-yellow-500 text-white flex items-center justify-center text-2xl shadow-lg">
                        ⚡
                    </div>

                </div>

                <div class="p-6 pt-10">

                    <h3 class="text-xl font-black">
                        Lightning Fast
                    </h3>

                    <p class="text-gray-500 mt-3">
                        Upload banyak foto sekaligus dan sistem langsung memproses galeri event.
                    </p>

                </div>

            </div>


            <!-- Secure -->
            <div class="bg-white rounded-2xl shadow border overflow-hidden hover:shadow-xl transition">

                <div class="h-40 bg-cover bg-center relative"
                     style="background-image:url('https://images.unsplash.com/photo-1563013544-824ae1b704d3?q=80&w=1400');">

                    <div class="absolute inset-0 bg-gradient-to-t from-white to-transparent"></div>

                    <div class="absolute bottom-[-24px] left-6 w-14 h-14 rounded-2xl bg-purple-500 text-white flex items-center justify-center text-2xl shadow-lg">
                        🔒
                    </div>

                </div>

                <div class="p-6 pt-10">

                    <h3 class="text-xl font-black">
                        Secure Access
                    </h3>

                    <p class="text-gray-500 mt-3">
                        Admin memiliki akses login, sedangkan peserta cukup menggunakan link event.
                    </p>

                </div>

            </div>


            <!-- Gallery -->
            <div class="bg-white rounded-2xl shadow border overflow-hidden hover:shadow-xl transition">

                <div class="h-40 bg-cover bg-center relative"
                     style="background-image:url('https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=1400');">

                    <div class="absolute inset-0 bg-gradient-to-t from-white to-transparent"></div>

                    <div class="absolute bottom-[-24px] left-6 w-14 h-14 rounded-2xl bg-green-500 text-white flex items-center justify-center text-2xl shadow-lg">
                        🖼️
                    </div>

                </div>

                <div class="p-6 pt-10">

                    <h3 class="text-xl font-black">
                        Event Gallery
                    </h3>

                    <p class="text-gray-500 mt-3">
                        Setiap event memiliki galeri foto sendiri yang mudah diakses peserta.
                    </p>

                </div>

            </div>


            <!-- Custom Branding -->
            <div class="bg-white rounded-2xl shadow border overflow-hidden hover:shadow-xl transition">

                <div class="h-40 bg-cover bg-center relative"
                     style="background-image:url('https://images.unsplash.com/photo-1559028006-448665bd7c7f?q=80&w=1400');">

                    <div class="absolute inset-0 bg-gradient-to-t from-white to-transparent"></div>

                    <div class="absolute bottom-[-24px] left-6 w-14 h-14 rounded-2xl bg-pink-500 text-white flex items-center justify-center text-2xl shadow-lg">
                        🌐
                    </div>

                </div>

                <div class="p-6 pt-10">

                    <h3 class="text-xl font-black">
                        Custom Branding
                    </h3>

                    <p class="text-gray-500 mt-3">
                        Tampilan platform dapat dikembangkan menjadi galeri event profesional.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- HOW IT WORKS -->
<section id="how" class="py-24 bg-[#11131b] text-white">

    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-20">

            <span class="bg-orange-500/20 text-orange-400 px-5 py-2 rounded-full font-bold text-sm">
                Simple Process
            </span>

            <h2 class="text-5xl font-black mt-5">
                How It Works
            </h2>

            <p class="text-gray-400 text-lg mt-4">
                Dari upload hingga peserta menemukan foto dalam beberapa langkah sederhana.
            </p>

        </div>

        <div class="grid md:grid-cols-4 gap-10">

            <div class="text-center">

                <div class="text-orange-500 text-5xl font-black opacity-40 mb-4">
                    01
                </div>

                <div class="mx-auto w-20 h-20 bg-gradient-to-r from-orange-500 to-yellow-400 rounded-2xl flex items-center justify-center text-4xl shadow-lg shadow-orange-500/30">
                    ⬆️
                </div>

                <h3 class="text-xl font-bold mt-6">
                    Upload Your Photos
                </h3>

                <p class="text-gray-400 mt-3">
                    Admin upload banyak foto ke dalam event.
                </p>

            </div>

            <div class="text-center">

                <div class="text-orange-500 text-5xl font-black opacity-40 mb-4">
                    02
                </div>

                <div class="mx-auto w-20 h-20 bg-gradient-to-r from-orange-500 to-yellow-400 rounded-2xl flex items-center justify-center text-4xl shadow-lg shadow-orange-500/30">
                    🤖
                </div>

                <h3 class="text-xl font-bold mt-6">
                    Process Detection
                </h3>

                <p class="text-gray-400 mt-3">
                    Sistem memproses nomor bib dan pencarian wajah.
                </p>

            </div>

            <div class="text-center">

                <div class="text-orange-500 text-5xl font-black opacity-40 mb-4">
                    03
                </div>

                <div class="mx-auto w-20 h-20 bg-gradient-to-r from-orange-500 to-yellow-400 rounded-2xl flex items-center justify-center text-4xl shadow-lg shadow-orange-500/30">
                    🔗
                </div>

                <h3 class="text-xl font-bold mt-6">
                    Share Event Link
                </h3>

                <p class="text-gray-400 mt-3">
                    Peserta cukup membuka link event tanpa login.
                </p>

            </div>

            <div class="text-center">

                <div class="text-orange-500 text-5xl font-black opacity-40 mb-4">
                    04
                </div>

                <div class="mx-auto w-20 h-20 bg-gradient-to-r from-orange-500 to-yellow-400 rounded-2xl flex items-center justify-center text-4xl shadow-lg shadow-orange-500/30">
                    📥
                </div>

                <h3 class="text-xl font-bold mt-6">
                    Download Photos
                </h3>

                <p class="text-gray-400 mt-3">
                    Peserta menemukan foto dan download JPG.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- LATEST EVENTS -->
<section class="py-24 bg-white">

    <div class="max-w-7xl mx-auto px-6">

        <div class="flex justify-between items-center mb-12">

            <div>

                <h2 class="text-5xl font-black">
                    Latest Events
                </h2>

                <p class="text-gray-500 mt-3">
                    Event terbaru yang tersedia untuk pencarian foto peserta.
                </p>

            </div>

            <a href="{{ route('find.photos') }}"
               class="bg-orange-500 text-white px-6 py-3 rounded-xl font-bold">
                View All Events
            </a>

        </div>

        @if($events->count() == 0)

            <div class="bg-gray-100 rounded-3xl p-12 text-center">

                <div class="text-6xl mb-4">
                    🏃
                </div>

                <h3 class="text-2xl font-bold">
                    Belum ada event
                </h3>

                <p class="text-gray-500 mt-2">
                    Admin dapat menambahkan event setelah login.
                </p>

            </div>

        @else

            <div class="grid md:grid-cols-3 gap-8">

                @foreach($events as $event)

                    <div class="bg-white rounded-3xl shadow-lg border overflow-hidden hover:shadow-2xl transition">

                        @if($event->cover_image)

                            <img src="{{ asset('storage/'.$event->cover_image) }}"
                                 class="w-full h-64 object-cover">

                        @else

                            <div class="w-full h-64 bg-gray-200 flex items-center justify-center text-gray-500">
                                No Cover
                            </div>

                        @endif

                        <div class="p-6">

                            <h3 class="text-2xl font-black">
                                {{ $event->name }}
                            </h3>

                            <p class="text-gray-500 mt-2">
                                {{ $event->location ?? 'Lokasi belum diisi' }}
                            </p>

                            @if($event->event_date)

                                <p class="text-gray-500 mt-1">
                                    {{ \Carbon\Carbon::parse($event->event_date)->format('d F Y') }}
                                </p>

                            @endif

                            <a href="{{ route('public.event.show', $event->id) }}"
                               class="inline-block mt-5 bg-orange-500 text-white px-6 py-3 rounded-xl font-bold">

                                Find Photos

                            </a>

                        </div>

                    </div>

                @endforeach

            </div>

        @endif

    </div>

</section>


<!-- FOOTER -->
<footer class="bg-[#0d111a] text-white py-14">

    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-10">

        <div>

            <div class="text-3xl font-black">
                <span>Photo</span><span class="text-orange-500">Finder</span>
            </div>

            <p class="text-gray-400 mt-4">
                Platform pencarian foto event berbasis nomor bib dan wajah.
            </p>

        </div>

        <div>

            <h4 class="font-bold mb-4">
                Platform
            </h4>

            <div class="space-y-2 text-gray-400">

                <p>Find Your Photos</p>
                <p>For Photographers</p>
                <p>For Participants</p>

            </div>

        </div>

        <div>

            <h4 class="font-bold mb-4">
                Features
            </h4>

            <div class="space-y-2 text-gray-400">

                <p>Bib Detection</p>
                <p>Face Search</p>
                <p>Event Gallery</p>

            </div>

        </div>

        <div>

            <h4 class="font-bold mb-4">
                Admin
            </h4>

            <div class="space-y-3">

                <a href="{{ route('login') }}"
                   class="inline-block bg-orange-500 text-white px-5 py-3 rounded-xl font-bold">
                    Admin Login
                </a>

            </div>

        </div>

    </div>

    <div class="max-w-7xl mx-auto px-6 mt-10 pt-6 border-t border-white/10 text-gray-400 text-sm flex justify-between">

        <p>
            © {{ date('Y') }} PhotoFinder. All rights reserved.
        </p>

        <p>
            Built with Laravel
        </p>

    </div>

</footer>

</body>
</html>