@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto p-10">

    <h1 class="text-4xl font-bold mb-8">

        Create Event

    </h1>

    <form action="{{ route('events.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <input
            type="text"
            name="name"
            placeholder="Event Name"
            class="w-full border p-3 rounded mb-4">

        <input
            type="text"
            name="location"
            placeholder="Location"
            class="w-full border p-3 rounded mb-4">

        <input
            type="date"
            name="event_date"
            class="w-full border p-3 rounded mb-4">

        <textarea
            name="description"
            placeholder="Description"
            class="w-full border p-3 rounded mb-4"></textarea>

        <input
            type="file"
            name="cover_image"
            class="w-full border p-3 rounded mb-4">

        <button
            class="bg-orange-500 text-white px-8 py-3 rounded-lg">

            Save Event

        </button>

    </form>

</div>

@endsection