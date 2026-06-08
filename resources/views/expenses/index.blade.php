@extends('layouts.app')

@section('content')
@section('title', 'Dépenses')

<div class="mb-10">

    <h1 class="text-4xl font-bold text-slate-800">
        Dépenses
    </h1>

    <p class="text-gray-500 mt-2">
        Gestion des dépenses co-parentales
    </p>

</div>

<!-- STATS -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    <div class="bg-white p-6 rounded-3xl shadow-lg">

        <p class="text-gray-500">
            Total dépenses
        </p>

        <h2 class="text-5xl font-bold text-red-500 mt-3">
            {{ number_format($totalExpenses, 2) }} €
        </h2>

    </div>

    <div class="bg-white p-6 rounded-3xl shadow-lg">

        <p class="text-gray-500">
            Dépenses enregistrées
        </p>

        <h2 class="text-5xl font-bold text-blue-600 mt-3">
            {{ $expenses->count() }}
        </h2>

    </div>

    <div class="bg-gradient-to-r from-indigo-600 to-blue-700 p-6 rounded-3xl shadow-lg text-white">

        <p class="opacity-80">
            Gestion financière
        </p>

        <h2 class="text-4xl font-bold mt-3">
            Active
        </h2>

    </div>

</div>

<!-- FORMULAIRE -->
<div class="bg-white p-6 rounded-3xl shadow-lg mb-10">

    <form action="/expenses" method="POST" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">

        @csrf

        <!-- TITRE -->
        <input
            type="text"
            name="title"
            placeholder="Titre dépense"
            class="border rounded-2xl px-4 py-3"
            required
        >

        <!-- MONTANT -->
        <input
            type="number"
            step="0.01"
            name="amount"
            placeholder="Montant"
            class="border rounded-2xl px-4 py-3"
            required
        >

        <!-- CATEGORIE -->
        <input
            type="text"
            name="category"
            placeholder="Catégorie"
            class="border rounded-2xl px-4 py-3"
            required
        >

        <!-- PAYE PAR -->
        <input
            type="text"
            name="paid_by"
            placeholder="Payé par"
            class="border rounded-2xl px-4 py-3"
            required
        >

        <!-- FAMILLE -->
        <select
            name="family_id"
            class="border rounded-2xl px-4 py-3"
            required
        >

            <option value="">
                Choisir une famille
            </option>

            @foreach($families as $family)

                <option value="{{ $family->id }}">
                    {{ $family->name }}
                </option>

            @endforeach

        </select>

        <!-- ENFANT -->
        <select
            name="child_id"
            class="border rounded-2xl px-4 py-3"
            required
        >

            <option value="">
                Choisir un enfant
            </option>

            @foreach($families as $family)

                @foreach($family->children as $child)

                    <option value="{{ $child->id }}">

                        {{ $child->name }}
                        ({{ $family->name }})

                    </option>

                @endforeach

            @endforeach

        </select>

        <!-- STATUS -->
        <input
            type="hidden"
            name="status"
            value="Payé"
        >

        <!-- BUTTON -->
        <button
            type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white rounded-2xl px-6 py-3 transition shadow-lg"
        >
            Ajouter une dépense
        </button>

    </form>

</div>

<!-- LISTE DEPENSES -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

    @foreach($expenses as $expense)

    <div class="bg-white p-6 rounded-3xl shadow-lg hover:scale-105 transition duration-300">

        <!-- HEADER -->
        <div class="flex justify-between items-start mb-6">

            <div>

                <h2 class="text-2xl font-bold text-slate-800">
                    {{ $expense->title }}
                </h2>

                <p class="text-gray-500 mt-1">
                    {{ $expense->category }}
                </p>

            </div>

            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                {{ $expense->status }}
            </span>

        </div>

        <!-- INFOS -->
        <div class="space-y-3">

            <div class="bg-gray-100 p-4 rounded-2xl">
                💰 {{ number_format($expense->amount, 2) }} €
            </div>

            <div class="bg-gray-100 p-4 rounded-2xl">
                👤 {{ $expense->paid_by }}
            </div>

            <div class="bg-gray-100 p-4 rounded-2xl">
                👨‍👩‍👧 Famille :
                {{ $expense->family->name ?? '-' }}
            </div>

            <div class="bg-gray-100 p-4 rounded-2xl">
                🧒 Enfant :
                {{ $expense->child->name ?? '-' }}
            </div>

        </div>

        <!-- DELETE -->
        <form
            action="/expenses/{{ $expense->id }}"
            method="POST"
            class="mt-6"
        >

            @csrf
            @method('DELETE')

            <button
                type="submit"
                class="w-full bg-red-500 hover:bg-red-600 text-white py-3 rounded-2xl transition"
            >
                Supprimer
            </button>

        </form>

    </div>

    @endforeach

</div>

@endsection