<!DOCTYPE html>
<html>
<head>
    <title>{{ $event->name }} - PhotoFinder</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-gray-100">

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

        </div>

    </div>

</nav>


<section class="bg-gradient-to-r from-orange-500 to-red-500 text-white py-16">

    <div class="max-w-7xl mx-auto px-8">

        <a href="{{ route('find.photos') }}"
           class="inline-block bg-white text-orange-600 px-5 py-2 rounded-lg mb-8 font-semibold">
            ← Back to Events
        </a>

        <h1 class="text-5xl font-bold">
            {{ $event->name }}
        </h1>

        <p class="text-xl mt-3">
            {{ $event->location ?? 'Lokasi belum diisi' }}
        </p>

        @if($event->event_date)

            <p class="mt-2">
                {{ \Carbon\Carbon::parse($event->event_date)->format('d F Y') }}
            </p>

        @endif

    </div>

</section>


<section class="py-12">

    <div class="max-w-7xl mx-auto px-8">

        <div class="text-center mb-10">

            <h2 class="text-4xl font-bold">
                Search Your Race Photos
            </h2>

            <p class="text-gray-500 mt-3">
                Cari foto Anda menggunakan nomor bib atau upload selfie/foto wajah.
            </p>

        </div>

        <div class="grid md:grid-cols-2 gap-8">

            <!-- SEARCH BIB -->
            <div class="bg-white rounded-3xl shadow p-8 border-t-4 border-orange-500">

                <div class="text-5xl mb-4">
                    🔢
                </div>

                <h3 class="text-3xl font-bold mb-3">
                    Cari Berdasarkan No Bib
                </h3>

                <p class="text-gray-500 mb-6">
                    Masukkan nomor bib peserta untuk menemukan foto yang sesuai.
                </p>

                <form method="GET"
                      action="{{ route('public.event.show', $event->id) }}">

                    <input type="text"
                           name="bib"
                           value="{{ request('bib') }}"
                           placeholder="Contoh: 1043"
                           class="w-full border p-4 rounded-xl mb-4 focus:ring-2 focus:ring-orange-400 focus:outline-none">

                    <div class="flex gap-3">

                        <button class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-xl font-semibold">
                            Search No Bib
                        </button>

                        <a href="{{ route('public.event.show', $event->id) }}"
                           class="bg-gray-200 hover:bg-gray-300 px-6 py-3 rounded-xl font-semibold">
                            Reset
                        </a>

                    </div>

                </form>

            </div>


            <!-- FACE SEARCH -->
            <div class="bg-white rounded-3xl shadow p-8 border-t-4 border-green-500">

                <div class="text-5xl mb-4">
                    🙂📷
                </div>

                <h3 class="text-3xl font-bold mb-3">
                    Deteksi Wajah
                </h3>

                <p class="text-gray-500 mb-6">
                    Upload selfie atau foto wajah untuk mencari foto yang cocok di event ini.
                </p>

                <form id="faceSearchForm"
                      method="POST"
                      action="{{ route('face.search', $event->id) }}"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="border-2 border-dashed border-green-300 rounded-2xl p-8 text-center bg-green-50">

                        <div class="text-6xl mb-4">
                            👤
                        </div>

                        <p class="font-semibold text-gray-700 mb-4">
                            Upload Selfie / Foto Wajah
                        </p>

                        <input type="file"
                               id="selfieInput"
                               name="selfie"
                               accept="image/*"
                               required
                               class="w-full border p-3 rounded-xl bg-white">

                    </div>

                    <button type="submit"
                            class="mt-5 bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl font-semibold">
                        Search by Face
                    </button>

                </form>

            </div>

        </div>

    </div>

</section>


<section class="pb-16">

    <div class="max-w-7xl mx-auto px-8">

        <div class="bg-white rounded-3xl shadow p-8">

            <div class="flex justify-between items-center mb-8">

                <div>

                    <h2 class="text-3xl font-bold">
                        Photo Results
                    </h2>

                    @if(isset($faceSearch) && $faceSearch)

                        <p class="text-gray-500 mt-2">
                            Hasil pencarian berdasarkan wajah.
                        </p>

                    @elseif(request('bib'))

                        <p class="text-gray-500 mt-2">
                            Hasil pencarian untuk No Bib:
                            <b>{{ request('bib') }}</b>
                        </p>

                    @else

                        <p class="text-gray-500 mt-2">
                            Masukkan nomor bib atau upload selfie untuk menemukan foto Anda.
                        </p>

                    @endif

                </div>

            </div>


            @if($photos->count() == 0)

                <div class="text-center py-20">

                    <div class="text-6xl mb-4">
                        🔍
                    </div>

                    <h3 class="text-2xl font-bold">
                        Foto tidak ditemukan
                    </h3>

                    <p class="text-gray-500 mt-2">
                        Coba gunakan nomor bib lain atau upload foto wajah yang lebih jelas.
                    </p>

                </div>

            @else

                <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

                    @foreach($photos as $photo)

                        <div class="bg-gray-50 border rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition">

                            <img src="{{ asset('storage/'.$photo->photo_path) }}"
                                 class="w-full h-64 object-cover">

                            <div class="p-5">

                                <p class="text-gray-500 text-sm">
                                    No Bib
                                </p>

                                @if($photo->bib_number)

                                    <div class="flex flex-wrap gap-2 mt-2 mb-3">

                                        @foreach(explode(',', $photo->bib_number) as $bib)

                                            <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-sm font-semibold">
                                                {{ trim($bib) }}
                                            </span>

                                        @endforeach

                                    </div>

                                @else

                                    <p class="text-xl font-bold">
                                        Belum tersedia
                                    </p>

                                @endif

                                <a href="{{ asset('storage/'.$photo->photo_path) }}"
                                   download
                                   class="block text-center mt-4 bg-orange-500 hover:bg-orange-600 text-white px-4 py-3 rounded-xl font-semibold">
                                    Download JPG
                                </a>

                            </div>

                        </div>

                    @endforeach

                </div>

            @endif

        </div>

    </div>

</section>


<div id="faceLoading"
     class="fixed inset-0 bg-black/80 hidden items-center justify-center z-[99999]">

    <div class="bg-white rounded-3xl p-10 max-w-md w-full text-center shadow-2xl">

        <div class="mx-auto mb-6 h-16 w-16 rounded-full border-4 border-green-200 border-t-green-600 animate-spin"></div>

        <h2 class="text-3xl font-bold mb-3">
            Searching Face...
        </h2>

        <p class="text-gray-500">
            Sistem sedang membandingkan selfie dengan foto event.
            Mohon tunggu sampai proses selesai.
        </p>

    </div>

</div>


<footer class="bg-black text-white text-center py-8">
    © {{ date('Y') }} PhotoFinder
</footer>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const faceForm = document.getElementById('faceSearchForm');
        const selfieInput = document.getElementById('selfieInput');
        const faceLoading = document.getElementById('faceLoading');

        if (faceForm) {
            faceForm.addEventListener('submit', function (e) {
                if (!selfieInput || selfieInput.files.length === 0) {
                    e.preventDefault();
                    alert('Pilih foto selfie terlebih dahulu.');
                    return;
                }

                faceLoading.classList.remove('hidden');
                faceLoading.classList.add('flex');
            });
        }
    });
</script>

</body>
</html>