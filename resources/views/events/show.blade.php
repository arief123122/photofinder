@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-100">

    <!-- Header Event -->
    <div class="bg-gradient-to-r from-orange-500 to-red-500 text-white">

        <div class="max-w-7xl mx-auto px-8 py-10">

            <div class="flex justify-between items-center">

                <div>

                    <p class="text-sm uppercase tracking-widest opacity-80">
                        Event Management
                    </p>

                    <h1 class="text-5xl font-bold mt-2">
                        {{ $event->name }}
                    </h1>

                    <p class="mt-3 text-orange-100">
                        {{ $event->location ?? 'Lokasi belum diisi' }}
                    </p>

                    @if($event->event_date)

                        <p class="mt-1 text-orange-100">
                            {{ \Carbon\Carbon::parse($event->event_date)->format('d F Y') }}
                        </p>

                    @endif

                </div>

                <a href="{{ route('events.index') }}"
                   class="bg-white text-orange-600 px-6 py-3 rounded-xl font-semibold shadow">

                    Back to Events

                </a>

            </div>

        </div>

    </div>


    <div class="max-w-7xl mx-auto px-8 py-10">

        <!-- Success Message -->
        @if(session('success'))

            <div class="bg-green-100 border border-green-300 text-green-700 p-4 rounded-xl mb-8">

                {{ session('success') }}

            </div>

        @endif


        <!-- Stats -->
        <div class="grid md:grid-cols-3 gap-6 mb-8">

            <div class="bg-white p-6 rounded-2xl shadow">

                <p class="text-gray-500">
                    Total Photos
                </p>

                <h2 class="text-4xl font-bold mt-2">
                    {{ $photos->count() }}
                </h2>

            </div>

            <div class="bg-white p-6 rounded-2xl shadow">

                <p class="text-gray-500">
                    Bib Detected
                </p>

                <h2 class="text-4xl font-bold mt-2">
                    {{ $photos->whereNotNull('bib_number')->count() }}
                </h2>

            </div>

            <div class="bg-white p-6 rounded-2xl shadow">

                <p class="text-gray-500">
                    Not Detected
                </p>

                <h2 class="text-4xl font-bold mt-2">
                    {{ $photos->whereNull('bib_number')->count() }}
                </h2>

            </div>

        </div>


        <!-- Upload Photos -->
        <div class="bg-white rounded-2xl shadow p-8 mb-8">

            <div class="flex justify-between items-center mb-6">

                <div>

                    <h2 class="text-3xl font-bold">
                        Upload Race Photos
                    </h2>

                    <p class="text-gray-500 mt-1">
                        Upload banyak foto sekaligus. Setelah upload, sistem akan langsung melakukan scanning nomor bib.
                    </p>

                </div>

            </div>

            <form id="uploadForm"
                  action="{{ route('photos.upload', $event->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="border-2 border-dashed border-orange-300 bg-orange-50 rounded-2xl p-10 text-center">

                    <div class="text-6xl mb-4">
                        📸
                    </div>

                    <h3 class="text-xl font-bold mb-2">
                        Choose Photos
                    </h3>

                    <p class="text-gray-500 mb-5">
                        Pilih banyak foto peserta event sekaligus.
                    </p>

                    <input
                        id="photoInput"
                        type="file"
                        name="photos[]"
                        multiple
                        accept="image/*"
                        class="mx-auto bg-white border p-4 rounded-xl w-full max-w-2xl">

                </div>

                <button
                    type="submit"
                    class="mt-6 bg-orange-500 hover:bg-orange-600 text-white px-8 py-4 rounded-xl font-bold shadow">

                    Upload & Scan Bib

                </button>

            </form>

        </div>


        <!-- Search Area -->
        <div class="grid md:grid-cols-2 gap-6 mb-8">

            <!-- Search Bib -->
            <div class="bg-white rounded-2xl shadow p-8">

                <h2 class="text-2xl font-bold mb-2">
                    Search by Bib Number
                </h2>

                <p class="text-gray-500 mb-5">
                    Cari foto peserta berdasarkan nomor bib.
                </p>

                <form method="GET"
                      action="{{ route('events.show', $event->id) }}">

                    <input type="text"
                           name="bib"
                           value="{{ request('bib') }}"
                           placeholder="Masukkan nomor bib, contoh: 1043"
                           class="w-full border p-4 rounded-xl mb-4">

                    <div class="flex gap-3">

                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-semibold">

                            Search Bib

                        </button>

                        <a href="{{ route('events.show', $event->id) }}"
                           class="bg-gray-200 px-6 py-3 rounded-xl font-semibold">

                            Reset

                        </a>

                    </div>

                </form>

            </div>


            <!-- Face Search Placeholder -->
            <div class="bg-white rounded-2xl shadow p-8">

                <h2 class="text-2xl font-bold mb-2">
                    Search by Face
                </h2>

                <p class="text-gray-500 mb-5">
                    Upload selfie peserta untuk pencarian wajah. Fitur ini disiapkan untuk tahap berikutnya.
                </p>

                <div class="border-2 border-dashed border-gray-300 rounded-2xl p-8 text-center bg-gray-50">

                    <div class="text-6xl mb-4">
                        👤
                    </div>

                    <p class="font-semibold text-gray-700">
                        Upload Selfie
                    </p>

                    <p class="text-sm text-gray-500 mt-2">
                        Coming Soon
                    </p>

                </div>

                <button type="button"
                        disabled
                        class="mt-5 bg-gray-400 text-white px-6 py-3 rounded-xl font-semibold cursor-not-allowed">

                    Face Search Coming Soon

                </button>

            </div>

        </div>


        <!-- Gallery -->
        <div class="bg-white rounded-2xl shadow p-8">

            <div class="flex justify-between items-center mb-8">

                <div>

                    <h2 class="text-3xl font-bold">
                        Uploaded Photos
                    </h2>

                    <p class="text-gray-500 mt-1">
                        Kelola foto peserta, ubah nomor bib, download, atau hapus foto.
                    </p>

                </div>

                @if(request('bib'))

                    <div class="bg-blue-100 text-blue-700 px-5 py-3 rounded-xl">

                        Result for Bib:
                        <b>{{ request('bib') }}</b>

                    </div>

                @endif

            </div>


            @if($photos->count() == 0)

                <div class="text-center py-20">

                    <div class="text-6xl mb-4">
                        🖼️
                    </div>

                    <h3 class="text-2xl font-bold">
                        Belum ada foto
                    </h3>

                    <p class="text-gray-500 mt-2">
                        Upload foto peserta terlebih dahulu.
                    </p>

                </div>

            @else

                <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

                    @foreach($photos as $photo)

                        <div class="bg-gray-50 border rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition">

                            <img src="{{ asset('storage/'.$photo->photo_path) }}"
                                 class="w-full h-60 object-cover">

                            <div class="p-5">

                                <form action="{{ route('photos.update', $photo->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('PATCH')

                                    <label class="text-sm text-gray-500">
                                        Bib Number
                                    </label>

                                    @if($photo->bib_number)

                                        <div class="flex flex-wrap gap-2 mt-2 mb-3">

                                            @foreach(explode(',', $photo->bib_number) as $bib)

                                                <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-sm font-semibold">
                                                    {{ trim($bib) }}
                                                </span>

                                            @endforeach

                                        </div>

                                    @else

                                        <p class="text-gray-400 mt-2 mb-3">
                                            Belum terdeteksi
                                        </p>

                                    @endif

                                    <input type="text"
                                           name="bib_number"
                                           value="{{ $photo->bib_number }}"
                                           placeholder="Contoh: 103,241,1043"
                                           class="w-full border p-3 rounded-xl mt-1 mb-3">

                                    <button
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl w-full font-semibold">

                                        Update Bib

                                    </button>

                                </form>

                                <a href="{{ asset('storage/'.$photo->photo_path) }}"
                                   download
                                   class="block text-center bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl mt-3 font-semibold">

                                    Download JPG

                                </a>

                                <form action="{{ route('photos.destroy', $photo->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus foto ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-xl w-full mt-3 font-semibold">

                                        Delete Photo

                                    </button>

                                </form>

                            </div>

                        </div>

                    @endforeach

                </div>

            @endif

        </div>

    </div>

</div>


<!-- OCR Loading Overlay -->
<div id="ocrLoading"
     class="fixed inset-0 bg-black/80 hidden items-center justify-center z-[99999]">

    <div class="bg-white rounded-3xl p-10 max-w-md w-full text-center shadow-2xl">

        <div class="mx-auto mb-6 h-16 w-16 rounded-full border-4 border-orange-200 border-t-orange-500 animate-spin"></div>

        <h2 class="text-3xl font-bold mb-3">
            Scanning Bib Number...
        </h2>

        <p class="text-gray-500 mb-6">
            Foto sedang diupload dan nomor bib sedang dideteksi otomatis.
            Mohon tunggu sampai proses selesai.
        </p>

        <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">

            <div id="progressBar"
                 class="bg-orange-500 h-3 rounded-full transition-all duration-500"
                 style="width: 10%">
            </div>

        </div>

        <p id="progressText"
           class="text-sm text-gray-500 mt-4">
            Menyiapkan file...
        </p>

        <p id="fileCountText"
           class="text-xs text-gray-400 mt-2">
        </p>

    </div>

</div>


<script>
    document.addEventListener('DOMContentLoaded', function () {

        const uploadForm = document.getElementById('uploadForm');
        const photoInput = document.getElementById('photoInput');
        const ocrLoading = document.getElementById('ocrLoading');
        const progressBar = document.getElementById('progressBar');
        const progressText = document.getElementById('progressText');
        const fileCountText = document.getElementById('fileCountText');

        if (!uploadForm) {
            return;
        }

        uploadForm.addEventListener('submit', function (e) {

            if (!photoInput || photoInput.files.length === 0) {
                e.preventDefault();
                alert('Pilih foto terlebih dahulu.');
                return;
            }

            ocrLoading.classList.remove('hidden');
            ocrLoading.classList.add('flex');

            fileCountText.innerText =
                photoInput.files.length + ' foto sedang diproses';

            let progress = 10;

            const messages = [
                'Mengupload foto peserta...',
                'Menyimpan foto ke storage...',
                'Memulai proses deteksi nomor bib...',
                'Membaca angka pada gambar...',
                'Menyimpan hasil nomor bib...',
                'Hampir selesai...'
            ];

            let index = 0;

            progressText.innerText = messages[index];

            setInterval(function () {

                if (progress < 90) {
                    progress += 8;
                    progressBar.style.width = progress + '%';

                    if (index < messages.length - 1) {
                        index++;
                    }

                    progressText.innerText = messages[index];
                }

            }, 800);

        });

    });
</script>

@endsection