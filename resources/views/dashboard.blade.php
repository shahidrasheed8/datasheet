<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Fiches Techniques - Hydro Diffuseur') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("Bonjour, vous êtes connecté au serveur Orcival!") }}
                </div>
                <div class="p-6 text-gray-900">


                </div>
                <div class="p-6 text-gray-900">
                    <a href="{{url('/datasheet')}}" class="btn-sm btn-dark bg-dark">{{ __('Créer une fiche technique') }}</a>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
