@extends('layouts.public')

@section('title', __('profile.unavailable_title'))

@section('content')
<main class="mx-auto flex min-h-screen w-full max-w-md flex-col items-center justify-center px-6 text-center">
    <div class="brand-surface w-full rounded-3xl border p-8 shadow-md">
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl"
             style="background-color: var(--brand-primary); color: var(--brand-on-primary);">
            <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
            </svg>
        </div>

        <h1 class="brand-heading-accent mt-5 text-xl font-extrabold">
            {{ __('profile.unavailable_title') }}
        </h1>

        <p class="mt-3 text-sm leading-relaxed">
            {{ __('profile.unavailable_message') }}
        </p>

        <p class="brand-muted-text mt-2 text-xs">
            {{ __('profile.unavailable_hint') }}
        </p>
    </div>
</main>
@endsection
