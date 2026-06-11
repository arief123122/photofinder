<x-app-layout>

<div class="p-6">

    <h1 class="text-4xl font-bold mb-8">
        PhotoFinder Dashboard
    </h1>

    <div class="grid grid-cols-4 gap-6">

        <div class="bg-blue-500 text-white p-6 rounded-lg">
            <h2 class="text-xl font-bold">Total Event</h2>
            <p class="text-3xl mt-3">
                {{ \App\Models\Event::count() ?? 0 }}
            </p>
        </div>

        <div class="bg-green-500 text-white p-6 rounded-lg">
            <h2 class="text-xl font-bold">Total Foto</h2>
            <p class="text-3xl mt-3">
                {{ \App\Models\Photo::count() }}
            </p>
        </div>

        <div class="bg-orange-500 text-white p-6 rounded-lg">
            <h2 class="text-xl font-bold">OCR Bib</h2>
            <p class="text-3xl mt-3">
                Siap
            </p>
        </div>

        <div class="bg-purple-500 text-white p-6 rounded-lg">
            <h2 class="text-xl font-bold">Download</h2>
            <p class="text-3xl mt-3">
                JPG / PDF
            </p>
        </div>

    </div>

    <div class="mt-10 bg-white rounded-lg shadow p-6">

        <h2 class="text-2xl font-bold mb-4">
            Menu Cepat
        </h2>

        <div class="flex gap-4">

            <a href="/"
               class="bg-blue-600 text-white px-6 py-3 rounded">
                Homepage
            </a>

            <a href="/event"
               class="bg-green-600 text-white px-6 py-3 rounded">
                Event
            </a>

            <a href="/upload"
               class="bg-orange-600 text-white px-6 py-3 rounded">
                Upload Foto
            </a>

        </div>

    </div>

</div>

</x-app-layout>