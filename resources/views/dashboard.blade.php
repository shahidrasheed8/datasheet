@php
    $sheets = App\Models\Datasheet::with('product_model')->where('user_id', Auth::id());
    $sheetCount = $sheets->count();
    $latest = $sheets->latest('id')->take(5)->get();
@endphp
<x-app-layout>
    <x-slot name="header">
        <div>
            <h1>{{ __('Fiches Techniques - Hydro Diffuseur') }}</h1>
            <div class="meta">{{ __("Bonjour, vous êtes connecté au serveur Orcival!") }}</div>
        </div>
        <a href="{{ route('datasheet') }}" class="btn-amber">{{ __('Créer une fiche technique') }}</a>
    </x-slot>

    <div class="stats">
        <div class="stat">
            <div class="label">{{ __('Vos fiches techniques') }}</div>
            <div class="val">{{ $sheetCount }}</div>
        </div>
        <div class="stat">
            <div class="label">{{ __('Modèles disponibles') }}</div>
            <div class="val">{{ App\Models\ProductModel::count() }}</div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <h2>{{ __('Dernières fiches techniques') }}</h2>
            @if ($sheetCount > $latest->count())
                <a href="{{ route('datasheet') }}" class="text-link">{{ __('Tout voir') }}</a>
            @endif
        </div>
        @forelse ($latest as $datasheet)
            <x-sheet-row :datasheet="$datasheet">
                <a href="{{ route('pdf', ['id' => $datasheet->id]) }}" target="_blank" class="btn-plain btn-small">{{ __('Ouvrir le PDF') }}</a>
            </x-sheet-row>
        @empty
            <p class="empty-state">{{ __('Vos fiches techniques et leurs PDF apparaîtront ici après leur création.') }}</p>
        @endforelse
    </div>
</x-app-layout>
