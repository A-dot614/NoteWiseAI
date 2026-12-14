<x-guest-layout>
    <h1 class="font-display text-[26px] font-bold tracking-[-0.5px] text-ink-heading">Welcome back</h1>
    <p class="mt-1.5 mb-6 font-sans text-[14px] leading-[1.5] text-ink-muted">
        Log in to save summaries and revisit your history.
    </p>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-5">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="h-4 w-4 rounded-[3px] border-input-border text-primary-deep focus:ring-primary" name="remember">
                <span class="ms-2 font-sans text-[14px] text-ink-muted">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-7">
            @if (Route::has('password.request'))
                <a class="font-sans text-[14px] text-primary underline underline-offset-2 hover:text-primary-deep" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>

    <p class="mt-7 border-t border-hairline pt-5 font-sans text-[14px] text-ink-muted">
        New to NoteWise?
        <a href="{{ route('register') }}" class="font-semibold text-primary hover:text-primary-deep">Create an account</a>
    </p>
</x-guest-layout>
