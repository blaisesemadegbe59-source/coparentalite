@extends('layouts.app')

@section('content')

<!-- HEADER -->
<div class="mb-10">

    <h1 class="text-4xl font-bold text-slate-800">
        Dashboard Analytics
    </h1>

    <p class="text-gray-500 mt-2">
        Vue globale de la plateforme co-parentale
    </p>

</div>

<!-- STATS -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-10">

    <!-- CARD -->
    <div class="bg-white p-6 rounded-3xl shadow-lg">

        <p class="text-gray-500">
            Familles
        </p>
        <div class="mt-4 text-sm text-green-500 font-semibold">
    + {{ $activeFamilies }} familles actives
</div>

        <h2 class="text-5xl font-bold text-blue-600 mt-3">
            {{ $totalFamilies }}
        </h2>

    </div>

    <!-- CARD -->
    <div class="bg-white p-6 rounded-3xl shadow-lg">

        <p class="text-gray-500">
            Enfants
        </p>

        <h2 class="text-5xl font-bold text-green-600 mt-3">
            {{ $totalChildren }}
        </h2>

    </div>

    <!-- CARD -->
    <div class="bg-white p-6 rounded-3xl shadow-lg">

        <p class="text-gray-500">
            Dépenses
        </p>
        <div class="mt-4 text-sm text-red-500 font-semibold">
    Suivi financier actif
</div>

        <h2 class="text-4xl font-bold text-red-500 mt-3">
            {{ number_format($totalExpenses, 2) }} €
        </h2>

    </div>

    <!-- CARD -->
    <div class="bg-gradient-to-r from-indigo-600 to-blue-700 p-6 rounded-3xl shadow-lg text-white">

        <p class="opacity-80">
            Événements
        </p>
        <div class="mt-4 text-sm text-blue-200 font-semibold">
    Planning synchronisé
</div>

        <h2 class="text-5xl font-bold mt-3">
            {{ $totalEvents }}
        </h2>

    </div>

</div>

<!-- CONTENT -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    <!-- LEFT -->
    <div class="xl:col-span-2 bg-white p-6 rounded-3xl shadow-lg">

        <div class="flex justify-between items-center mb-8">

            <h2 class="text-2xl font-bold">
                Répartition des familles
            </h2>

            <span class="text-sm text-gray-500">
                Analytics
            </span>

        </div>

        <div class="space-y-6">
            <div class="mb-10">

    <canvas id="expensesChart"></canvas>

</div>

            @foreach($families as $family)

            <div>

                <div class="flex justify-between mb-2">

                    <span class="font-semibold">
                        {{ $family->name }}
                    </span>

                    <span class="text-sm text-gray-500">
                        {{ $family->children->count() }} enfant(s)
                    </span>

                </div>

                <div class="w-full bg-gray-200 rounded-full h-4">

                    <div
                        class="bg-blue-600 h-4 rounded-full"
                        style="width: {{ $family->children->count() * 20 }}%"
                    ></div>

                </div>

            </div>

            @endforeach

        </div>

    </div>

    <!-- RIGHT -->
    <div class="bg-white p-6 rounded-3xl shadow-lg">

        <h2 class="text-2xl font-bold mb-6">
            Activités récentes
        </h2>

        <div class="space-y-4">

            @foreach($recentExpenses as $expense)

            <div class="bg-gray-100 p-4 rounded-2xl">

                <div class="flex justify-between">

                    <div>

                        <h3 class="font-bold">
                            {{ $expense->title }}
                        </h3>

                        <p class="text-sm text-gray-500">
                            {{ $expense->category }}
                        </p>

                    </div>

                    <span class="text-red-500 font-bold">
                        {{ number_format($expense->amount, 2) }} €
                    </span>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</div>
<script>

document.addEventListener('DOMContentLoaded', () => {

    const ctx = document.getElementById('expensesChart');

    if (!ctx) return;

    new Chart(ctx, {

        type: 'bar',

        data: {

            labels: [
                'Jan',
                'Fév',
                'Mars',
                'Avril',
                'Mai'
            ],

            datasets: [{

                label: 'Dépenses',

                data: [120, 190, 300, 250, 400],

                borderWidth: 2

            }]

        },

        options: {

            responsive: true

        }

    });

});

</script>
<!-- ACTIVITÉS -->
<div class="mt-10 grid grid-cols-1 xl:grid-cols-2 gap-6">

    <!-- TIMELINE -->
    <div class="bg-white rounded-3xl shadow-lg p-6">

        <h2 class="text-2xl font-bold mb-6">
            Activités récentes
        </h2>

        <div class="space-y-6">

            <div class="flex gap-4">

                <div class="w-4 h-4 rounded-full bg-blue-600 mt-2"></div>

                <div>

                    <h3 class="font-bold">
                        Nouvelle famille ajoutée
                    </h3>

                    <p class="text-gray-500 text-sm">
                        Une famille a été enregistrée dans le système
                    </p>

                </div>

            </div>

            <div class="flex gap-4">

                <div class="w-4 h-4 rounded-full bg-green-500 mt-2"></div>

                <div>

                    <h3 class="font-bold">
                        Événement programmé
                    </h3>

                    <p class="text-gray-500 text-sm">
                        Rendez-vous médical ajouté au calendrier
                    </p>

                </div>

            </div>

            <div class="flex gap-4">

                <div class="w-4 h-4 rounded-full bg-red-500 mt-2"></div>

                <div>

                    <h3 class="font-bold">
                        Dépense enregistrée
                    </h3>

                    <p class="text-gray-500 text-sm">
                        Nouvelle dépense scolaire enregistrée
                    </p>

                </div>

            </div>

        </div>

    </div>

   <!-- NOTIFICATIONS -->
<div class="bg-white dark:bg-slate-900 rounded-3xl shadow-lg p-6">

    <div class="flex justify-between items-center mb-6">

        <h2 class="text-2xl font-bold dark:text-white">
            Notifications
        </h2>

        <span class="bg-red-500 text-white text-xs px-3 py-1 rounded-full">

            {{ $recentExpenses->count()
             + $recentEvents->count()
             + $recentFamilies->count() }}

            nouvelles

        </span>

    </div>

    <div class="space-y-4">

        <!-- DÉPENSES -->
        @foreach($recentExpenses as $expense)

        <div class="bg-red-50 dark:bg-slate-800 border border-red-100 p-4 rounded-2xl">

            <h3 class="font-bold text-red-600">
                Nouvelle dépense
            </h3>

            <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">

                {{ $expense->title }}
                —
                {{ number_format($expense->amount, 2) }} €
                • {{ $expense->created_at->diffForHumans() }}

            </p>

        </div>

        @endforeach

        <!-- EVENTS -->
        @foreach($recentEvents as $event)

        <div class="bg-blue-50 dark:bg-slate-800 border border-blue-100 p-4 rounded-2xl">

            <h3 class="font-bold text-blue-600">
                Nouvel événement
            </h3>

            <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">

                {{ $event->title }}
                —
               {{ \Carbon\Carbon::parse($event->date)->diffForHumans() }}

            </p>

        </div>

        @endforeach

        <!-- FAMILIES -->
        @foreach($recentFamilies as $family)

        <div class="bg-green-50 dark:bg-slate-800 border border-green-100 p-4 rounded-2xl">

            <h3 class="font-bold text-green-600">
                Nouvelle famille
            </h3>

            <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">

                {{ $family->name }}

            </p>

        </div>

        @endforeach

    </div>

</div>

</div>
<div class="mt-10 bg-gradient-to-r from-blue-600 to-indigo-700 text-white rounded-3xl p-8 shadow-xl">

    <div class="flex justify-between items-center flex-wrap gap-6">

        <div>

            <h2 class="text-3xl font-bold">
                Plateforme active
            </h2>

            <p class="mt-2 opacity-80">
                Toutes les fonctionnalités fonctionnent correctement
            </p>

        </div>

        <div class="text-right">

            <div class="text-5xl font-bold">
                {{ $totalFamilies + $totalChildren + $totalEvents }}
            </div>

            <p class="opacity-80">
                interactions enregistrées
            </p>

        </div>

    </div>

</div>
@endsection
