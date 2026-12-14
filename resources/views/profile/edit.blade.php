@extends('layouts.notewise')

@section('title', 'Profile — NoteWise')

@section('content')
    <section class="border-b border-hairline bg-surface py-14 md:py-20">
        <div class="container-wide">
            <p class="eyebrow text-primary-deep">Account</p>
            <h1 class="heading-md mt-3 text-ink-heading">Profile</h1>
            <p class="mt-2 max-w-xl font-sans text-[15px] leading-[1.6] text-ink-muted">
                Update your account details, change your password, or delete your account.
            </p>
        </div>
    </section>

    <section class="band-tight bg-canvas">
        <div class="container-wide">
            <div class="mx-auto max-w-3xl space-y-6">
                @include('profile.partials.update-profile-information-form')
                @include('profile.partials.update-password-form')
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </section>
@endsection
