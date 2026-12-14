<header class="bg-midnight border-b border-midnight-line">
    <div class="container-wide">
        <div class="flex h-20 items-center justify-between gap-6">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg font-display text-lg font-bold text-white"
                          style="background-image: linear-gradient(220deg, #457aff 0%, #1e59ff 60%);">N</span>
                    <span class="font-display text-xl font-bold tracking-tight text-white">NoteWise</span>
                </a>

                <nav class="hidden items-center gap-8 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('history.index')" :active="request()->routeIs('history.*')">
                        {{ __('History') }}
                    </x-nav-link>
                </nav>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('profile.edit') }}" class="hidden font-display text-[15px] font-semibold text-white/80 transition hover:text-white sm:inline-flex">
                    {{ Auth::user()->name }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-band btn-sm">{{ __('Log out') }}</button>
                </form>
            </div>
        </div>
    </div>
</header>
