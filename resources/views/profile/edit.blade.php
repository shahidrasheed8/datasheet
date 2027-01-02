<x-app-layout>
    <x-slot name="header">
        <h1>{{ __('Profile') }}</h1>
    </x-slot>

    <div class="panel panel-narrow">
        @include('profile.partials.update-profile-information-form')
    </div>

    <div class="panel panel-narrow">
        @include('profile.partials.update-password-form')
    </div>

    <div class="panel panel-narrow">
        @include('profile.partials.delete-user-form')
    </div>
</x-app-layout>
