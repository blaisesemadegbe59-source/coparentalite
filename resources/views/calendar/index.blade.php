@extends('layouts.app')

@section('content')
@section('title', 'Calendrier')

<div class="mb-8">

    <h2 class="text-3xl font-bold text-slate-800">
        Calendrier
    </h2>

    <p class="text-gray-500 mt-2">
        Gestion des événements co-parentaux
    </p>

</div>

<!-- FORM -->
<div class="bg-white rounded-3xl shadow-lg p-6 mb-8">

    <form action="/calendar" method="POST" class="flex gap-4 flex-wrap">

        @csrf

        <!-- TITRE -->
        <input
            type="text"
            name="title"
            placeholder="Titre événement"
            class="flex-1 min-w-[250px] border rounded-2xl px-4 py-3"
            required
        >

        <!-- DATE -->
        <input
            type="date"
            name="event_date"
            class="border rounded-2xl px-4 py-3"
            required
        >

        <!-- COULEUR -->
        <input
            type="color"
            name="color"
            value="#2563eb"
            class="w-16 h-14 border rounded-2xl"
        >

        <!-- BUTTON -->
        <button
            type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-2xl transition"
        >
            Ajouter
        </button>

    </form>

</div>

<!-- EVENTS -->
<div class="space-y-4">

    @forelse($events as $event)

    <div
        class="bg-white rounded-3xl shadow-lg p-6 flex justify-between items-center hover:scale-[1.01] transition"
    >

        <div class="flex items-center gap-4">

            <!-- COLOR -->
            <div
                class="w-5 h-5 rounded-full"
                style="background: {{ $event->color }}"
            ></div>

            <!-- INFOS -->
            <div>

                <h3 class="text-xl font-bold text-slate-800">
                    {{ $event->title }}
                </h3>

                <p class="text-gray-500 mt-1">
                    {{ \Carbon\Carbon::parse($event->event_date)->format('d/m/Y') }}
                </p>

            </div>

        </div>

        <!-- DELETE -->
        <form
            action="/calendar/{{ $event->id }}"
            method="POST"
        >

            @csrf
            @method('DELETE')

            <button
                type="submit"
                class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-2xl transition"
            >
                Supprimer
            </button>

        </form>

    </div>

    @empty

    <!-- EMPTY -->
    <div class="bg-white rounded-3xl shadow-lg p-16 text-center">

        <div class="text-6xl mb-4">
            📅
        </div>

        <h3 class="text-2xl font-bold text-slate-700">
            Aucun événement
        </h3>

        <p class="text-gray-500 mt-2">
            Ajoutez votre premier événement
        </p>

    </div>

    @endforelse

</div>

@endsection