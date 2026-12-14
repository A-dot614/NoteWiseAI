{{-- Site footer: midnight band with product, account and legal links. --}}
<footer class="bg-midnight text-white">
    <div class="container-wide pt-16 pb-8">
        <div class="grid gap-12 md:grid-cols-2 lg:grid-cols-4">
            <div class="lg:col-span-2">
                <x-brand />
                <p class="mt-4 max-w-sm font-sans text-[15px] leading-[1.6] text-white/60">
                    Turning long lecture notes into focused study summaries with a TF-IDF processor that runs
                    entirely in PHP.
                </p>
            </div>

            <div>
                <h3 class="font-display text-[13px] font-semibold uppercase tracking-[0.16em] text-lavender">Product</h3>
                <ul class="mt-4 space-y-2.5">
                    <li><a href="{{ route('home') }}#summarizer" class="util-link">Summarizer</a></li>
                    @auth
                        <li><a href="{{ route('dashboard') }}" class="util-link">Dashboard</a></li>
                        <li><a href="{{ route('history.index') }}" class="util-link">History</a></li>
                    @endauth
                </ul>
            </div>

            <div>
                <h3 class="font-display text-[13px] font-semibold uppercase tracking-[0.16em] text-lavender">Account</h3>
                <ul class="mt-4 space-y-2.5">
                    @auth
                        <li><a href="{{ route('profile.edit') }}" class="util-link">Profile</a></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="util-link">Log out</button>
                            </form>
                        </li>
                    @else
                        <li><a href="{{ route('login') }}" class="util-link">Log in</a></li>
                        <li><a href="{{ route('register') }}" class="util-link">Create account</a></li>
                    @endauth
                </ul>
            </div>
        </div>

        <div class="mt-14 flex flex-col gap-4 border-t border-ink-muted/60 pt-6 sm:flex-row sm:items-center sm:justify-between">
            <p class="font-sans text-[13px] text-white/50">
                &copy; {{ date('Y') }} NoteWise. Built with Laravel + Tailwind.
            </p>
            <p class="font-sans text-[13px] text-white/50">
                Summaries are generated locally — your notes never leave the server.
            </p>
        </div>
    </div>
</footer>
