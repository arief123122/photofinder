<!DOCTYPE html>
<html>
<head>
    <title>Find Your Photos - PhotoFinder</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-gray-100">

<!-- NAVBAR -->
<nav class="bg-black text-white">

    <div class="max-w-7xl mx-auto px-8 py-5 flex justify-between items-center">

        <a href="{{ route('home') }}"
           class="text-2xl font-bold text-orange-500">
            PhotoFinder
        </a>

        <div class="flex gap-6 items-center">

            <a href="{{ route('home') }}">
                Home
            </a>

            <a href="{{ route('find.photos') }}"
               class="text-orange-400">
                Find Your Photos
            </a>

            @guest

                <a href="{{ route('login') }}"
                   class="bg-orange-500 px-5 py-2 rounded-lg">
                    Admin Login
                </a>

            @endguest

            @auth

                <a href="{{ route('events.index') }}"
                   class="bg-green-600 px-5 py-2 rounded-lg">
                    Manage Events
                </a>

            @endauth

        </div>

    </div>

</nav>


<!-- HERO -->
<section class="bg-gradient-to-r from-orange-500 to-red-500 text-white py-20">

    <div class="max-w-7xl mx-auto px-8 text-center">

        <h1 class="text-6xl font-bold">
            Find Your Photos
        </h1>

        <p class="text-xl mt-5 max-w-3xl mx-auto">
            Cari nama event lomba Anda, lalu temukan foto berdasarkan nomor bib
            atau pencarian wajah pada tahap berikutnya.
        </p>

        <form method="GET"
              action="{{ route('find.photos') }}"
              class="mt-10 max-w-3xl mx-auto bg-white rounded-full p-2 flex">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nama event, contoh: Bandung Marathon"
                   class="flex-1 px-6 py-4 rounded-full text-gray-800 outline-none">

            <button class="bg-orange-500 text-white px-8 rounded-full">
                Search Event
            </button>

        </form>

    </div>

</section>


<!-- EVENT LIST -->
<section class="py-16">

    <div class="max-w-7xl mx-auto px-8">

        <div class="flex justify-between items-center mb-10">

            <h2 class="text-4xl font-bold">
                Available Events
            </h2>

            @if(request('search'))

                <a href="{{ route('find.photos') }}"
                   class="bg-gray-200 px-5 py-2 rounded">
                    Reset
                </a>

            @endif

        </div>


        @if($events->count() == 0)

            <div class="bg-white p-10 rounded-2xl shadow text-center">

                <h3 class="text-2xl font-bold">
                    Event tidak ditemukan
                </h3>

                <p class="text-gray-500 mt-3">
                    Coba cari dengan nama event yang berbeda.
                </p>

            </div>

        @else

            <div class="grid md:grid-cols-3 gap-8">

                @foreach($events as $event)

                    <div class="bg-white rounded-2xl shadow overflow-hidden hover:shadow-xl transition">

                        @if($event->cover_image)

                            <img src="{{ asset('storage/'.$event->cover_image) }}"
                                 class="w-full h-64 object-cover">

                        @else

                            <div class="h-64 bg-gray-300 flex items-center justify-center text-gray-500">
                                No Cover
                            </div>

                        @endif

                        <div class="p-6">

                            <h3 class="text-2xl font-bold">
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
                               class="inline-block mt-5 bg-orange-500 text-white px-6 py-3 rounded-xl">

                                Open Event

                            </a>

                        </div>

                    </div>

                @endforeach

            </div>

        @endif

    </div>

</section>


<footer class="bg-black text-white text-center py-8">
    © {{ date('Y') }} PhotoFinder
</footer>

</body>
</html>