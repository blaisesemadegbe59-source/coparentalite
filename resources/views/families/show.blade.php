@extends('layouts.app')

@section('content')

<div class="mb-10">

    <h1 class="text-4xl font-bold text-slate-800">
        {{ $family->name }}
    </h1>

    <p class="text-gray-500 mt-2">
        Détails de la famille
    </p>

</div>

<!-- STATS -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

    <div class="bg-white p-6 rounded-3xl shadow-lg">

        <p class="text-gray-500">
            Enfants
        </p>

        <h2 class="text-5xl font-bold text-blue-600 mt-3">
            {{ $family->children->count() }}
        </h2>

    </div>

    <div class="bg-white p-6 rounded-3xl shadow-lg">

        <p class="text-gray-500">
            Dépenses
        </p>

        <h2 class="text-5xl font-bold text-red-500 mt-3">
            {{ number_format($totalExpenses, 2) }} €
        </h2>

    </div>

    <div class="bg-gradient-to-r from-indigo-600 to-blue-700 p-6 rounded-3xl shadow-lg text-white">

        <p class="opacity-80">
            Statut
        </p>

        <h2 class="text-4xl font-bold mt-3">
            {{ $family->status }}
        </h2>

    </div>

</div>

<!-- ENFANTS -->
<div class="bg-white p-6 rounded-3xl shadow-lg mb-10">

    <h2 class="text-2xl font-bold mb-6">
        Enfants
    </h2>

    <div class="space-y-4">

        @foreach($family->children as $child)

        <div class="bg-gray-100 p-4 rounded-2xl">

            <div class="flex justify-between items-center">

                <div>

                    <h3 class="text-xl font-bold">
                        {{ $child->name }}
                    </h3>

                    <p class="text-gray-500">
                        {{ $child->age }} ans
                    </p>

                </div>

                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">

                    {{ $child->expenses->count() }} dépense(s)

                </span>

            </div>

        </div>

        @endforeach

    </div>

</div>

<!-- DEPENSES -->
<div class="bg-white p-6 rounded-3xl shadow-lg">

    <h2 class="text-2xl font-bold mb-6">
        Dépenses de la famille
    </h2>

    <div class="space-y-4">

        @foreach($family->expenses as $expense)

        <div class="bg-gray-100 p-4 rounded-2xl flex justify-between items-center">

            <div>

                <h3 class="font-bold">
                    {{ $expense->title }}
                </h3>

                <p class="text-gray-500 text-sm">

                    {{ $expense->child->name ?? '-' }}

                </p>

            </div>

            <div class="text-red-500 font-bold">

                {{ number_format($expense->amount, 2) }} €

            </div>

        </div>

        @endforeach

    </div>

</div>

@endsection