@extends('layouts.app')

@section('content')
@section('title', 'Familles')

<div class="flex justify-between items-center mb-8 flex-wrap gap-4">

    <div>
        <h2 class="text-3xl font-bold text-slate-800">
            Familles
        </h2>

        <p class="text-gray-500 mt-2">
            Gestion des familles co-parentales
        </p>
    </div>

    <!-- FORM -->
    <form action="/families" method="POST" class="flex gap-3 flex-wrap">

        @csrf

        <input
            type="text"
            name="name"
            placeholder="Nom famille"
            class="border rounded-2xl px-4 py-3"
            required
        >

        <input
            type="number"
            name="children_count"
            placeholder="Nb enfants"
            class="border rounded-2xl px-4 py-3 w-40"
            required
        >

        <input
            type="hidden"
            name="status"
            value="Active"
        >

        <button
            type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-2xl transition shadow-lg"
        >
            + Nouvelle famille
        </button>

    </form>

</div>

<!-- GRID -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

    @foreach($families as $family)

    <!-- CARD -->
    <div class="bg-white rounded-3xl shadow-lg p-6 hover:scale-105 hover:shadow-2xl transition duration-300">

        <!-- HEADER -->
        <div class="flex justify-between items-start">

            <div>

                <h3 class="text-2xl font-bold text-slate-800">
                    {{ $family->name }}
                </h3>

                <p class="text-gray-500 mt-1">
                    {{ $family->children->count() }} enfant(s)
                </p>

            </div>

            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                {{ $family->status }}
            </span>

        </div>

        <!-- CHILDREN -->
        <div class="mt-5 space-y-2">

            @foreach($family->children as $child)

            <div class="bg-gray-100 p-3 rounded-xl flex justify-between items-center">

                <span>
                    {{ $child->name }} — {{ $child->age }} ans
                </span>

                <form action="/children/{{ $child->id }}" method="POST">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="text-red-600 font-bold hover:text-red-800"
                    >
                        ✕
                    </button>

                </form>

            </div>

            @endforeach

        </div>

        <!-- ADD CHILD -->
        <form action="/children" method="POST" class="flex gap-2 mt-4">

            @csrf

            <input
                type="hidden"
                name="family_id"
                value="{{ $family->id }}"
            >

            <input
                type="text"
                name="name"
                placeholder="Enfant"
                class="border rounded-xl px-3 py-2 w-1/2"
                required
            >

            <input
                type="number"
                name="age"
                placeholder="Âge"
                class="border rounded-xl px-3 py-2 w-20"
                required
            >

            <button
                type="submit"
                class="bg-green-600 hover:bg-green-700 text-white px-4 rounded-xl transition"
            >
                +
            </button>

        </form>

        <!-- ACTIONS -->
        <div class="flex gap-3 mt-6">

            <!-- VOIR -->
            <a
                href="/families/{{ $family->id }}"
                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center py-3 rounded-2xl font-semibold transition shadow-lg"
            >
                Voir détails
            </a>

            <!-- SUPPRIMER -->
            <form
                action="/families/{{ $family->id }}"
                method="POST"
                class="flex-1"
            >

                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="w-full bg-red-500 hover:bg-red-600 text-white py-3 rounded-2xl font-semibold transition shadow-lg"
                >
                    Supprimer
                </button>

            </form>

        </div>

    </div>

    @endforeach

</div>

@endsection