<x-guest-layout>
    <x-slot name="title">{{ __('Verify Email Address') }}</x-slot>

    <p class="sub">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert-banner success" role="status">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div>
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Resend Verification Email') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="login-foot">
            @csrf

            <button type="submit" class="text-link">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
