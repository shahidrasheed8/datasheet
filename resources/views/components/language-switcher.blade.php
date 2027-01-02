<div {{ $attributes->merge(['class' => 'lang-switch']) }} role="group" aria-label="{{ __('Langue') }}">
    @foreach (config('locales') as $code => $label)
        <a href="{{ route('locale', $code) }}" lang="{{ $code }}" title="{{ $label }}" aria-label="{{ $label }}"
            @if (app()->getLocale() === $code) aria-current="true" @endif>{{ strtoupper($code) }}</a>
    @endforeach
</div>
