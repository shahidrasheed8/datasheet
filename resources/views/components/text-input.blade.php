@props(['disabled' => false])

@php($inputClass = 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm')

@if ($attributes->get('type') === 'password')
    @once
        {{-- Edge draws its own eye icon; hide it so there is only one. --}}
        <style>input::-ms-reveal { display: none; }</style>
    @endonce

    <div x-data="{ show: false }" class="relative {{ $attributes->get('class') }}">
        <input {{ $disabled ? 'disabled' : '' }} {!! $attributes->except('class')->merge(['class' => $inputClass.' block w-full']) !!}
            x-bind:type="show ? 'text' : 'password'" style="padding-right: 2.75rem;">

        <button type="button" x-on:click="show = ! show" x-bind:aria-pressed="show.toString()"
            aria-label="{{ __('Show password') }}" title="{{ __('Show password') }}"
            class="absolute flex items-center px-3 text-gray-500 hover:text-gray-700"
            style="top: 0; bottom: 0; right: 0;">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z" />
                <circle cx="12" cy="12" r="3" />
                <path x-show="show" style="display: none;" d="M4 4l16 16" />
            </svg>
        </button>
    </div>
@else
    <input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => $inputClass]) !!}>
@endif
