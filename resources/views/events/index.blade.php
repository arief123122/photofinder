@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto p-10">

    <div class="flex justify-between items-center mb-8">

        <h1 class="text-4xl font-bold">
            Manage Events
        </h1>

        <a href="{{ route('events.create') }}"
           class="bg-orange-500 text-white px-6 py-3 rounded-lg">

            + Create Event

        </a>

    </div>

    <div class="grid md:grid-cols-3 gap-6">

        @foreach($events as $event)

        <div class="bg-white rounded-xl shadow">

            @if($event->cover_image)

            <img
                src="{{ asset('storage/'.$event->cover_image) }}"
                class="w-full h-48 object-cover rounded-t-xl">

            @endif

            <div class="p-6">

                <h3 class="text-2xl font-bold">

                    {{ $event->name }}

                </h3>

                <p class="text-gray-500 mt-2">

                    {{ $event->location }}

                </p>

                <div class="mt-4">

                    <a href="{{ route('events.show',$event) }}"
                       class="text-blue-500">

                        Open Event

                    </a>

                </div>

            </div>

        </div>

        @endforeach

    </div>

</div>

@endsection