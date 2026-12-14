<x-guest-layout>
    <h1 class="font-display text-[26px] font-bold tracking-[-0.5px] text-ink-heading">Reset your password</h1>
    <p class="mt-1.5 mb-6 font-sans text-[14px] leading-[1.6] text-ink-muted">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </p>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-7">
            <x-primary-button>
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>

    <p class="mt-7 border-t border-hairline pt-5 font-sans text-[14px] text-ink-muted">
        <a href="{{ route('login') }}" class="font-semibold text-primary hover:text-primary-deep">Back to log in</a>
    </p>
</x-guest-layout>
