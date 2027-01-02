@php
    $modals = App\Models\ProductModel::get();
    $datasheets = App\Models\Datasheet::with('product_model')->where('user_id', Auth::id())->latest('id')->get();
    $fluids = ['998.23' => __('Eau'), '1014' => 'Glycol 10%', '1116' => 'Glycol 20%', '1101' => 'Glycol 30%', '1063' => 'Glycol 40%', '1079' => 'Glycol 50%'];
@endphp
<x-app-layout>
    <x-slot name="header">
        <h1>{{ __('Générateur de fiches techniques') }}</h1>
    </x-slot>

    @if (session('created_id'))
        <div class="alert-banner success" role="status">
            {{ __('La fiche technique a été créée.') }}
            <a href="{{ route('pdf', ['id' => session('created_id')]) }}" target="_blank">{{ __('Ouvrir le PDF') }}</a>
        </div>
    @endif
    @if (session('status'))
        <div class="alert-banner success" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert-banner error" role="alert">{{ __("La fiche technique n'a pas été créée. Veuillez corriger les champs indiqués ci-dessous.") }}</div>
    @endif
    @if ($modals->isEmpty())
        <div class="alert-banner warn" role="alert">{{ __("Aucun modèle n'est enregistré dans la base de données : il est impossible de créer une fiche technique.") }}</div>
    @endif

    <div class="split">
        <section class="panel">
            <div class="panel-head"><h2>{{ __('Créer une fiche technique') }}</h2></div>

            <form action="{{ route('storeDatasheet') }}" method="POST">
                @csrf
                <div class="grid-2">
                    <x-sheet-field name="client_name" :label="__('Client')" />
                    <x-sheet-field name="project_name" :label="__('Projet')" />
                    <x-sheet-field name="date" type="date" :label="__('Date')" />
                    <x-sheet-field name="position" label="Tag#" />
                    <x-sheet-field name="model_id" :label="__('Modèle')" :options="$modals->pluck('modal_name', 'id')" class="wide" />
                    <x-sheet-field name="fluid_value" :label="__('Fluide')" :options="$fluids" />
                    <x-sheet-field name="temperature" :label="__('Température')" :options="['+80°C' => '+80°C', '+109°C' => '+109°C']" />
                    <x-sheet-field name="flow_rate" :label="__('Débit (m3/h)')" inputmode="decimal" />
                    <x-sheet-field name="quantity" :label="__('Quantité')" inputmode="numeric" />
                </div>
                <button class="btn-amber" type="submit">{{ __('Créer la fiche technique') }}</button>
            </form>
        </section>

        <section class="panel">
            @if ($datasheets->isEmpty())
                <div class="panel-head"><h2>{{ __('Vos fiches techniques') }}</h2></div>
                <p class="empty-state">{{ __('Vos fiches techniques et leurs PDF apparaîtront ici après leur création.') }}</p>
            @else
                <form method="GET" action="{{ route('pdf') }}" target="_blank">
                    <div class="panel-head">
                        <h2>{{ __('Vos fiches techniques') }}</h2>
                        <div class="pdf-lang">
                            <label for="pdf_lang">{{ __('Langue du PDF') }}</label>
                            <select name="lang" id="pdf_lang" class="wb-input">
                                @foreach (config('locales') as $code => $label)
                                    <option value="{{ $code }}" @selected(app()->getLocale() === $code)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    @foreach ($datasheets as $datasheet)
                        <x-sheet-row :datasheet="$datasheet">
                            <button type="submit" name="id" value="{{ $datasheet->id }}" class="btn-plain btn-small">{{ __('Télécharger le PDF') }}</button>
                        </x-sheet-row>
                    @endforeach

                    <div class="panel-foot">
                        <a class="btn-plain btn-small danger" href="{{ route('deleteDatasheet') }}" onclick="return confirm({{ Js::from(__('Supprimer toutes vos fiches techniques ? Cette action est irréversible.')) }})">{{ __('Supprimer les fiches techniques') }}</a>
                        @if (count($datasheets) > 1)
                            <button type="submit" formaction="{{ route('allpdf') }}" class="btn-plain btn-small">{{ __('Télécharger tous les PDF') }}</button>
                        @endif
                    </div>
                </form>
            @endif
        </section>
    </div>
</x-app-layout>
