@props(['disabled' => false])

@if ($attributes->get('type') === 'password')
    <div x-data="{ show: false }" class="password-field">
        <input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'wb-input']) !!}
            x-bind:type="show ? 'text' : 'password'">

        <button type="button" x-on:click="show = ! show" x-bind:aria-pressed="show.toString()"
            aria-label="{{ __('Show password') }}" title="{{ __('Show password') }}" class="password-toggle">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z" />
                <circle cx="12" cy="12" r="3" />
                <path x-show="show" style="display: none;" d="M4 4l16 16" />
            </svg>
        </button>
    </div>
@else
    <input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'wb-input']) !!}>
@endif
