<x-guest-layout>
    <h1 class="font-display text-[26px] font-bold tracking-[-0.5px] text-ink-heading">Verify your email</h1>
    <p class="mt-1.5 mb-6 font-sans text-[14px] leading-[1.6] text-ink-muted">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-5 rounded-[4px] border border-hairline bg-frost px-3 py-2 font-sans text-[14px] font-medium text-ink">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Resend Verification Email') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="font-sans text-[14px] text-ink-muted underline underline-offset-2 hover:text-ink">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
