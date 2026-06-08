@extends('layouts.app')

@section('content')

<div class="h-[80vh] bg-white rounded-3xl shadow overflow-hidden flex">

    <!-- SIDEBAR CHAT -->
    <div class="w-80 border-r bg-slate-50">

        <div class="p-6 border-b">

            <h2 class="text-2xl font-bold text-slate-800">
                Messages
            </h2>

        </div>

        <div class="p-4 space-y-4">

            <!-- CONVERSATION -->
            <div class="flex items-center gap-4 p-4 rounded-2xl bg-blue-50 cursor-pointer hover:bg-blue-100 transition">

                <img
                    src="https://i.pravatar.cc/60?img=32"
                    class="w-12 h-12 rounded-full"
                >

                <div>

                    <h3 class="font-bold text-slate-800">
                        Sophie Martin
                    </h3>

                    <p class="text-sm text-gray-500">
                        Merci pour les informations.
                    </p>

                </div>

            </div>

            <!-- CONVERSATION -->
            <div class="flex items-center gap-4 p-4 rounded-2xl hover:bg-gray-100 cursor-pointer transition">

                <img
                    src="https://i.pravatar.cc/60?img=15"
                    class="w-12 h-12 rounded-full"
                >

                <div>

                    <h3 class="font-bold text-slate-800">
                        Julien Dupont
                    </h3>

                    <p class="text-sm text-gray-500">
                        Rendez-vous confirmé.
                    </p>

                </div>

            </div>

        </div>

    </div>

    <!-- CHAT -->
    <div class="flex-1 flex flex-col">

        <!-- HEADER -->
        <div class="p-6 border-b flex items-center gap-4">

            <img
                src="https://i.pravatar.cc/60?img=32"
                class="w-12 h-12 rounded-full"
            >

            <div>

                <h3 class="font-bold text-xl text-slate-800">
                    Sophie Martin
                </h3>

                <p class="text-green-500 text-sm">
                    En ligne
                </p>

            </div>

        </div>

        <!-- MESSAGES -->
        <div class="flex-1 overflow-y-auto p-6 space-y-6 bg-gray-50">

            <!-- MESSAGE RECEIVED -->
            <div class="flex">

                <div class="bg-white p-4 rounded-2xl shadow max-w-md">

                    Bonjour, Emma sera prête à 18h.

                </div>

            </div>

            <!-- MESSAGE SENT -->
            <div class="flex justify-end">

                <div class="bg-blue-600 text-white p-4 rounded-2xl shadow max-w-md">

                    Parfait merci 👍

                </div>

            </div>

            <!-- MESSAGE RECEIVED -->
            <div class="flex">

                <div class="bg-white p-4 rounded-2xl shadow max-w-md">

                    N'oublie pas le carnet scolaire.

                </div>

            </div>

        </div>

        <!-- INPUT -->
        <div class="p-6 border-t bg-white">

            <div class="flex gap-4">

                <input
                    type="text"
                    placeholder="Écrire un message..."
                    class="flex-1 border rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >

                <button
                    class="bg-blue-600 hover:bg-blue-700 text-white px-8 rounded-2xl transition"
                >
                    Envoyer
                </button>

            </div>

        </div>

    </div>

</div>

@endsection
