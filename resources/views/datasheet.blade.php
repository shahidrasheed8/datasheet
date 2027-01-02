<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Générateur de fiches techniques') }}
        </h2>
    </x-slot>

<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <?php $modals = App\Models\ProductModel::get(); ?>
                @if (session('created_id'))
                    <div class="alert alert-success" role="status">
                        {{ __('La fiche technique a été créée.') }}
                        <a href="{{ route('pdf', ['id' => session('created_id')]) }}" target="_blank" class="alert-link">{{ __('Ouvrir le PDF') }}</a>
                    </div>
                @endif
                @if (session('status'))
                    <div class="alert alert-success" role="status">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">{{ __("La fiche technique n'a pas été créée. Veuillez corriger les champs indiqués ci-dessous.") }}</div>
                @endif
                @if ($modals->isEmpty())
                    <div class="alert alert-warning" role="alert">{{ __("Aucun modèle n'est enregistré dans la base de données : il est impossible de créer une fiche technique.") }}</div>
                @endif
                <div class="row">
                    <div class="col-12 col-lg-6">
                        <form action="{{ route('storeDatasheet') }}" method="POST" class="form-control">
                            @csrf
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label for="client_name" class="form-label">{{ __('Client') }}:</label>
                                </div>
                                <div class="col-6">
                                    <input name="client_name" type="text" class="form-control" placeholder="" value="{{ old('client_name') }}">
                                    @error('client_name')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label for="project_name" class="form-label">{{ __('Projet') }}:</label>
                                </div>
                                <div class="col-6">
                                    <input name="project_name" type="text" class="form-control" placeholder="" value="{{ old('project_name') }}">
                                    @error('project_name')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label for="date" class="form-label">{{ __('Date') }}:</label>
                                </div>
                                <div class="col-6">
                                    <input name="date" type="date" class="form-control" placeholder="" value="{{ old('date') }}">
                                    @error('date')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label for="fluid_value" class="form-label">{{ __('Fluide') }}:</label>
                                </div>
                                <div class="col-6">
                                    <select name="fluid_value" id="fluid_value" class="form-control">
                                        <option value="">{{ __('Sélection') }}</option>
                                        <option value="998.23" {{ old('fluid_value') == '998.23' ? 'selected' : '' }}>{{ __('Eau') }}</option>
                                        <option value="1014" {{ old('fluid_value') == '1014' ? 'selected' : '' }}>Glycol 10%</option>
                                        <option value="1116" {{ old('fluid_value') == '1116' ? 'selected' : '' }}>Glycol 20%</option>
                                        <option value="1101" {{ old('fluid_value') == '1101' ? 'selected' : '' }}>Glycol 30%</option>
                                        <option value="1063" {{ old('fluid_value') == '1063' ? 'selected' : '' }}>Glycol 40%</option>
                                        <option value="1079" {{ old('fluid_value') == '1079' ? 'selected' : '' }}>Glycol 50%</option>
                                    </select>
                                    @error('fluid_value')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label for="flow_rate" class="form-label">{{ __('Débit (m3/h)') }}:</label>
                                </div>
                                <div class="col-6">
                                    <input name="flow_rate" type="text" class="form-control" id="flow_rate" placeholder="" value="{{ old('flow_rate') }}">
                                    @error('flow_rate')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label for="temperature" class="form-label">{{ __('Température') }}:</label>
                                </div>
                                <div class="col-6">
                                    <select name="temperature" id="temperature" class="form-control">
                                        <option value="">{{ __('Sélection') }}</option>
                                        <option value="+80°C" {{ old('temperature') == '+80°C' ? 'selected' : '' }}>+80°C</option>
                                        <option value="+109°C" {{ old('temperature') == '+109°C' ? 'selected' : '' }}>+109°C</option>
                                    </select>
                                    @error('temperature')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label for="model_id" class="form-label">{{ __('Modèle') }}:</label>
                                </div>
                                <div class="col-6">
                                    <select name="model_id" id="model_id" class="form-control">
                                        <option value="">{{ __('Sélection') }}</option>
                                        @foreach ($modals as $modal)
                                            <option value="{{ $modal->id }}" {{ old('model_id') == $modal->id ? 'selected' : '' }}>
                                                {{ $modal->modal_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('model_id')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label for="position" class="form-label">Tag#:</label>
                                </div>
                                <div class="col-6">
                                    <input name="position" type="text" class="form-control" id="position" placeholder="" value="{{ old('position') }}">
                                    @error('position')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label for="quantity" class="form-label">{{ __('Quantité') }}:</label>
                                </div>
                                <div class="col-6">
                                    <input name="quantity" type="text" class="form-control" id="quantity" placeholder="" value="{{ old('quantity') }}">
                                    @error('quantity')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <button class="form-control btn btn-dark bg-dark" type="submit">{{ __('Créer la fiche technique') }}</button>
                                </div>
                            <div class="col-6">
                                <a class="form-control btn btn-dark bg-dark" href="{{ route('deleteDatasheet') }}" onclick="return confirm({{ Js::from(__('Supprimer toutes vos fiches techniques ? Cette action est irréversible.')) }})">{{ __('Supprimer les fiches techniques') }}</a>
                            </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-12 col-lg-6 mt-4 mt-lg-0">
                        @php
                            $datasheets = App\Models\Datasheet::where('user_id', Auth::user()->id)->get();
                        @endphp
                        @if ($datasheets->isEmpty())
                            <p class="text-muted">{{ __('Vos fiches techniques et leurs PDF apparaîtront ici après leur création.') }}</p>
                        @else
                        <form method="GET" action="{{ route('pdf') }}" target="_blank">
                            <div class="row">
                                <div class="col-6">
                                    <label for="pdf_lang" class="form-label">{{ __('Langue du PDF') }}:</label>
                                </div>
                                <div class="col-6">
                                    <select name="lang" id="pdf_lang" class="form-control">
                                        @foreach (config('locales') as $code => $label)
                                            <option value="{{ $code }}" @selected(app()->getLocale() === $code)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @foreach ($datasheets as $datasheet)
                            <div class="row mt-3">
                                <div class="col-6">
                                    <h3>{{ $datasheet->client_name }} - {{ $datasheet->project_name }}-{{$datasheet->position}}-{{$datasheet->date}}</h3>
                                </div>
                                <div class="col-6 d-flex justify-content-end">
                                    <button type="submit" name="id" value="{{ $datasheet->id }}" class="btn btn-sm btn-dark bg-dark">{{ __('Télécharger le PDF') }}</button>
                                </div>
                            </div>
                        @endforeach
                        <div class="row mt-3">
                            <div class="col-12 d-flex justify-content-end">
                                @if (count($datasheets) > 1)
                                    <button type="submit" formaction="{{ route('allpdf') }}" class="btn btn-sm btn-dark bg-dark">{{ __('Télécharger tous les PDF') }}</button>
                                @endif
                            </div>
                        </div>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</x-app-layout>
