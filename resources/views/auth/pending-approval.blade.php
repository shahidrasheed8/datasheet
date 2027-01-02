<x-guest-layout>
    <x-slot name="title">{{ __('En attente de validation') }}</x-slot>

    <p class="sub">
        {{ __("Votre compte est en attente de validation par un administrateur. Vous recevrez un email dès qu'il sera validé.") }}
    </p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <x-primary-button>{{ __('Se déconnecter') }}</x-primary-button>
    </form>
</x-guest-layout>
