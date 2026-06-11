<!DOCTYPE html>
<html>

<head>

<title>{{$name}}</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-100 p-10">


@if(session('success'))

<div
class="bg-green-500 text-white p-4 rounded mb-5">

{{session('success')}}

</div>

@endif


<div class="flex gap-3 flex-wrap">

<a
href="/"

class="bg-blue-600 px-5 py-3 rounded text-white">

Kembali

</a>



<form
action="/detect-bib/{{$name}}"
method="POST">

@csrf

<button
class="bg-purple-600 px-5 py-3 rounded text-white">

Deteksi No Bib

</button>

</form>



<button
class="bg-green-600 px-5 py-3 rounded text-white">

Deteksi Wajah

</button>



<a
href="/download/pdf/{{$name}}"

class="bg-red-600 px-5 py-3 rounded text-white">

Download PDF

</a>


</div>



<h1
class="text-5xl font-bold mt-8">

{{$name}}

</h1>



<form
method="GET"
class="mt-8">

<input
name="bib"

placeholder="Cari No Bib"

class="border p-3 rounded">


<button
class="bg-blue-600 px-5 py-3 text-white rounded">

Cari

</button>

</form>



<div
class="grid md:grid-cols-4 gap-6 mt-10">


@foreach($photos as $photo)

<div
class="bg-white rounded-xl overflow-hidden shadow">

<img
src="{{asset('storage/photos/'.$photo->image)}}"

class="w-full h-64 object-cover">


<div class="p-4">

<p>

OCR Number:

<b class="text-blue-600">

{{$photo->detected_number ?? 'Tidak terdeteksi'}}

</b>

</p>


<p class="text-gray-500">

Bib Manual:

{{$photo->bib_number}}

</p>



<a
href="/download/image/{{$photo->id}}"

class="bg-green-600 mt-4 inline-block text-white px-4 py-2 rounded">

Download JPG

</a>


</div>

</div>

@endforeach


</div>


</body>

</html>