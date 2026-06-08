<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CoParent</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

<div class="flex h-screen overflow-hidden">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-slate-900 text-white flex flex-col shadow-2xl">

        <div class="p-6 text-3xl font-extrabold border-b border-slate-700">
            CoParent
        </div>

        <nav class="flex-1 p-4 space-y-3">

            <a href="/dashboard" class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                Dashboard
            </a>

            <a href="/calendar" class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                Calendrier
            </a>

            <a href="/families" class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                Familles
            </a>

            <a href="/expenses" class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                Dépenses
            </a>

            <a href="/messages" class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                Messages
            </a>

        </nav>

        <div class="p-4 border-t border-slate-700 text-sm text-gray-400">
            SaaS Co-parentalité © 2026
        </div>

    </aside>

    <!-- MAIN -->
    <main class="flex-1 overflow-y-auto">

        <!-- HEADER -->
        <header class="bg-white shadow-sm px-8 py-5 flex justify-between items-center">

            <div>
                <h1 class="text-2xl font-bold text-slate-800">
                    @yield('title', 'Dashboard')
                </h1>

                <p class="text-gray-500 mt-1">
                    Gestion intelligente de la co-parentalité
                </p>
            </div>

            <!-- USER -->
            <div class="flex items-center gap-4">

                <div class="text-right hidden md:block">
                    <p class="font-semibold text-slate-700">
                        Blaise
                    </p>

                    <p class="text-sm text-gray-500">
                        Administrateur
                    </p>
                </div>

                <img
                    src="https://i.pravatar.cc/100"
                    class="w-12 h-12 rounded-full border-2 border-blue-500 shadow"
                >

            </div>

        </header>

        <!-- CONTENT -->
        <section class="p-8">

            @yield('content')

        </section>

    </main>

</div>

</body>
</html>