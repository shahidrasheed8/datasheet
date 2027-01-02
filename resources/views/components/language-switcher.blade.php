<div {{ $attributes->merge(['class' => 'flex items-center text-sm']) }} role="group" aria-label="{{ __('Langue') }}">
    @foreach (config('locales') as $code => $label)
        <a href="{{ route('locale', $code) }}" lang="{{ $code }}" title="{{ $label }}" aria-label="{{ $label }}"
            @if (app()->getLocale() === $code) aria-current="true" @endif
            style="padding: 4px 6px; text-decoration: none; {{ app()->getLocale() === $code ? 'color: #111827; font-weight: 600; border-bottom: 2px solid #41869F;' : 'color: #6b7280;' }}">{{ strtoupper($code) }}</a>
    @endforeach
</div>
