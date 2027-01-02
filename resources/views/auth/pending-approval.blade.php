<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __("Votre compte est en attente de validation par un administrateur. Vous recevrez un email dès qu'il sera validé.") }}
    </div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <x-primary-button>{{ __('Se déconnecter') }}</x-primary-button>
    </form>
</x-guest-layout>
