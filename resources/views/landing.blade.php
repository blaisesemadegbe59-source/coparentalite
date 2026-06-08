<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CoParent SaaS</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-slate-950 text-white overflow-x-hidden">

    <!-- NAVBAR -->
    <header class="fixed top-0 left-0 w-full z-50 bg-slate-950/80 backdrop-blur-lg border-b border-slate-800">

        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">

            <h1 class="text-3xl font-extrabold">
                CoParent
            </h1>

            <nav class="hidden md:flex gap-8 text-gray-300">

                <a href="#" class="hover:text-white transition">
                    Fonctionnalités
                </a>

                <a href="#" class="hover:text-white transition">
                    Sécurité
                </a>

                <a href="#" class="hover:text-white transition">
                    Tarifs
                </a>

            </nav>

            <a href="/dashboard"
               class="bg-blue-600 hover:bg-blue-700 px-5 py-3 rounded-2xl transition">
                Dashboard
            </a>

        </div>

    </header>

    <!-- HERO -->
    <section class="min-h-screen flex items-center relative overflow-hidden">

        <div class="absolute inset-0 bg-gradient-to-br from-blue-600/20 to-purple-600/20 blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-12 items-center relative z-10">

            <!-- TEXT -->
            <div>

                <span class="bg-blue-500/20 text-blue-300 px-4 py-2 rounded-full text-sm">
                    SaaS de gestion co-parentale
                </span>

                <h1 class="text-6xl font-extrabold leading-tight mt-8">

                    Organisez la
                    <span class="text-blue-500">
                        co-parentalité
                    </span>
                    intelligemment

                </h1>

                <p class="text-gray-400 text-xl mt-8 leading-relaxed">

                    Une plateforme moderne pour gérer les gardes,
                    les dépenses et la communication après divorce.

                </p>

                <div class="flex gap-5 mt-10">

                    <a href="/dashboard"
                       class="bg-blue-600 hover:bg-blue-700 px-8 py-4 rounded-2xl text-lg font-semibold transition">
                        Accéder au dashboard
                    </a>

                    <button
                        class="border border-slate-700 hover:border-slate-500 px-8 py-4 rounded-2xl transition">
                        Voir la démo
                    </button>

                </div>

            </div>

            <!-- IMAGE -->
            <div class="relative">

                <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-[40px] shadow-2xl p-6">

                    <img
                        src="https://images.unsplash.com/photo-1556740749-887f6717d7e4?q=80&w=1200"
                        class="rounded-3xl"
                    >

                </div>

            </div>

        </div>

    </section>

    <!-- FEATURES -->
    <section class="py-32">

        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center mb-20">

                <h2 class="text-5xl font-bold">
                    Fonctionnalités principales
                </h2>

                <p class="text-gray-400 mt-6 text-xl">
                    Tout ce dont les parents ont besoin.
                </p>

            </div>

            <div class="grid md:grid-cols-3 gap-8">

                <div class="bg-white/5 border border-white/10 rounded-3xl p-8 hover:scale-105 transition duration-300">

                    <h3 class="text-2xl font-bold mb-4">
                        Calendrier intelligent
                    </h3>

                    <p class="text-gray-400 leading-relaxed">
                        Gestion moderne des gardes et événements familiaux.
                    </p>

                </div>

                <div class="bg-white/5 border border-white/10 rounded-3xl p-8 hover:scale-105 transition duration-300">

                    <h3 class="text-2xl font-bold mb-4">
                        Messagerie sécurisée
                    </h3>

                    <p class="text-gray-400 leading-relaxed">
                        Communication fluide et centralisée entre parents.
                    </p>

                </div>

                <div class="bg-white/5 border border-white/10 rounded-3xl p-8 hover:scale-105 transition duration-300">

                    <h3 class="text-2xl font-bold mb-4">
                        Gestion dépenses
                    </h3>

                    <p class="text-gray-400 leading-relaxed">
                        Suivi des frais et remboursements simplifiés.
                    </p>

                </div>

            </div>

        </div>

    </section>

</body>
</html>
