@extends('layouts.public')

@section('title', $profile->full_name.' — '.$company->name)

@section('content')
@php
    $websiteUrl = $profile->website ?: $company->website;
    $directionsUrl = $company->address
        ? 'https://www.google.com/maps/search/?api=1&query='.urlencode($company->address)
        : null;
    $trackUrl = route('public.profile.track', ['slug' => $profile->slug]);
    $vcardUrl = route('public.profile.vcard', ['slug' => $profile->slug, 's' => $source]);

    $socialLinks = array_filter([
        'linkedin' => $profile->linkedin ?: ($company->social_links['linkedin'] ?? null),
        'facebook' => $profile->facebook ?: ($company->social_links['facebook'] ?? null),
        'instagram' => $profile->instagram ?: ($company->social_links['instagram'] ?? null),
    ]);
@endphp

<main class="mx-auto flex min-h-screen w-full max-w-md flex-col pb-8">
    {{-- En-tête de marque (violet profond #3B1B8F pour Mhirsi) --}}
    <header class="relative overflow-hidden px-5 pt-5 pb-14 shadow-md sm:rounded-b-3xl"
            style="background-color: var(--brand-primary); color: var(--brand-on-primary);">
        {{-- Motif géométrique discret --}}
        <div class="pointer-events-none absolute -top-12 -right-12 h-40 w-40 rounded-full opacity-15"
             style="background-color: var(--brand-accent);"></div>
        <div class="pointer-events-none absolute -bottom-16 -left-10 h-32 w-32 rounded-full opacity-10"
             style="background-color: var(--brand-on-primary);"></div>

        {{-- Barre supérieure : Logo entreprise + sélecteur de langue --}}
        <div class="relative z-10 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                @if ($company->logo_url)
                    <img src="{{ $company->logo_url }}"
                         alt="{{ $company->name }}"
                         class="h-10 max-w-[150px] rounded bg-white/95 object-contain px-2 py-1 shadow-sm">
                @else
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg font-extrabold tracking-tight shadow-sm"
                         style="background-color: var(--brand-accent); color: var(--brand-on-accent);">
                        {{ strtoupper(mb_substr($company->name, 0, 2)) }}
                    </div>
                    <span class="text-sm font-bold tracking-wide uppercase">
                        {{ $company->name }}
                    </span>
                @endif
            </div>

            <nav aria-label="Language" class="flex items-center gap-1 rounded-full bg-black/20 p-1 text-xs font-semibold">
                @foreach (['fr' => 'FR', 'ar' => 'AR', 'en' => 'EN'] as $code => $label)
                    <a href="{{ route('public.profile', ['slug' => $profile->slug, 's' => $source, 'lang' => $code]) }}"
                       class="rounded-full px-2 py-0.5 transition"
                       @if ($locale === $code)
                           style="background-color: var(--brand-accent); color: var(--brand-on-accent);"
                       @endif>
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </div>

        {{-- Identité de l'employé --}}
        <div class="relative z-10 mt-6 flex flex-col items-center text-center">
            @if ($profile->photo_url)
                <img src="{{ $profile->photo_url }}"
                     alt="{{ $profile->full_name }}"
                     class="h-24 w-24 rounded-full object-cover shadow-lg ring-4"
                     style="--tw-ring-color: var(--brand-accent);">
            @else
                <div class="flex h-24 w-24 items-center justify-center rounded-full text-2xl font-extrabold shadow-lg ring-4"
                     style="background-color: color-mix(in srgb, var(--brand-on-primary) 14%, transparent); color: var(--brand-on-primary); --tw-ring-color: var(--brand-accent);">
                    {{ strtoupper(mb_substr($profile->first_name, 0, 1).mb_substr($profile->last_name, 0, 1)) }}
                </div>
            @endif

            <h1 class="mt-4 text-2xl font-extrabold tracking-tight">
                {{ $profile->full_name }}
            </h1>

            <p class="mt-1 text-base font-bold" style="color: var(--brand-accent-on-primary);">
                {{ $profile->job_title }}
            </p>

            @if ($profile->department)
                <span class="mt-2 inline-flex items-center rounded-full bg-black/20 px-3 py-0.5 text-xs font-medium">
                    {{ $profile->department }}
                </span>
            @endif
        </div>
    </header>

    {{-- Bouton d'action principal : Ajouter aux contacts (jaune #FFF000 avec texte violet #3B1B8F) --}}
    <div class="relative z-20 -mt-7 px-5">
        <a href="{{ $vcardUrl }}"
           class="flex min-h-[54px] w-full items-center justify-center gap-2.5 rounded-2xl px-6 py-3.5 text-base font-extrabold shadow-lg transition active:scale-[0.98]"
           style="background-color: var(--brand-accent); color: var(--brand-on-accent);">
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z"/>
            </svg>
            <span>{{ __('profile.save_contact') }}</span>
        </a>
    </div>

    {{-- Boutons d'action secondaires --}}
    <section class="mt-5 px-5" aria-label="Actions rapides">
        <div class="grid grid-cols-2 gap-3">
            @if ($profile->mobile || $profile->phone)
                @php $callNumber = $profile->mobile ?: $profile->phone; @endphp
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $callNumber) }}"
                   data-track-action="call"
                   class="brand-secondary-btn flex min-h-[54px] items-center gap-3 rounded-2xl px-3.5 py-3 text-sm font-bold shadow-xs transition active:scale-[0.98]">
                    <span class="brand-secondary-icon flex h-9 w-9 shrink-0 items-center justify-center rounded-xl">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/>
                        </svg>
                    </span>
                    <span class="truncate">{{ __('profile.call') }}</span>
                </a>
            @endif

            @if ($profile->email)
                <a href="mailto:{{ $profile->email }}"
                   data-track-action="email"
                   class="brand-secondary-btn flex min-h-[54px] items-center gap-3 rounded-2xl px-3.5 py-3 text-sm font-bold shadow-xs transition active:scale-[0.98]">
                    <span class="brand-secondary-icon flex h-9 w-9 shrink-0 items-center justify-center rounded-xl">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/>
                        </svg>
                    </span>
                    <span class="truncate">{{ __('profile.email') }}</span>
                </a>
            @endif

            @if ($profile->whatsapp)
                @php $waNumber = preg_replace('/[^0-9]/', '', $profile->whatsapp); @endphp
                <a href="https://wa.me/{{ $waNumber }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   data-track-action="whatsapp"
                   class="brand-secondary-btn flex min-h-[54px] items-center gap-3 rounded-2xl px-3.5 py-3 text-sm font-bold shadow-xs transition active:scale-[0.98]">
                    <span class="brand-secondary-icon flex h-9 w-9 shrink-0 items-center justify-center rounded-xl">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12.03 2a9.97 9.97 0 0 0-8.46 15.27L2 22l4.86-1.53A9.97 9.97 0 1 0 12.03 2Zm5.82 14.08c-.25.7-1.44 1.34-1.98 1.42-.52.08-1.18.11-1.9-.12-.44-.14-1-.33-1.72-.64-3.03-1.31-5-4.38-5.15-4.58-.15-.2-1.23-1.64-1.23-3.13 0-1.49.78-2.22 1.06-2.52.28-.3.61-.38.81-.38h.59c.19 0 .44-.07.69.53.25.6.86 2.09.93 2.24.08.15.13.33.03.53-.1.2-.15.33-.3.5-.15.18-.32.4-.45.54-.15.15-.31.31-.13.61.18.3.8 1.32 1.72 2.14 1.18 1.05 2.18 1.38 2.48 1.53.3.15.48.13.66-.08.18-.2.76-.88.96-1.18.2-.3.4-.25.68-.15.28.1 1.77.84 2.07.99.3.15.5.23.58.35.08.13.08.73-.17 1.43Z"/>
                        </svg>
                    </span>
                    <span class="truncate">{{ __('profile.whatsapp') }}</span>
                </a>
            @endif

            @if ($websiteUrl)
                <a href="{{ $websiteUrl }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   data-track-action="website"
                   class="brand-secondary-btn flex min-h-[54px] items-center gap-3 rounded-2xl px-3.5 py-3 text-sm font-bold shadow-xs transition active:scale-[0.98]">
                    <span class="brand-secondary-icon flex h-9 w-9 shrink-0 items-center justify-center rounded-xl">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418"/>
                        </svg>
                    </span>
                    <span class="truncate">{{ __('profile.website') }}</span>
                </a>
            @endif

            @if ($directionsUrl)
                <a href="{{ $directionsUrl }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   data-track-action="directions"
                   class="brand-secondary-btn col-span-2 flex min-h-[52px] items-center gap-3 rounded-2xl px-3.5 py-3 text-sm font-bold shadow-xs transition active:scale-[0.98]">
                    <span class="brand-secondary-icon flex h-9 w-9 shrink-0 items-center justify-center rounded-xl">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                        </svg>
                    </span>
                    <span class="truncate">{{ __('profile.directions') }} — {{ $company->address }}</span>
                </a>
            @endif
        </div>
    </section>

    {{-- À propos / Bio --}}
    @if ($profile->bio)
        <section class="mt-4 px-5">
            <div class="brand-surface rounded-2xl border p-4 shadow-xs">
                <h2 class="brand-heading-accent text-xs font-extrabold tracking-wider uppercase">
                    {{ __('profile.about') }}
                </h2>
                <p class="mt-2 text-sm leading-relaxed">
                    {{ $profile->bio }}
                </p>
            </div>
        </section>
    @endif

    {{-- Coordonnées détaillées --}}
    <section class="mt-4 px-5">
        <div class="brand-surface divide-y divide-black/10 dark:divide-white/10 rounded-2xl border shadow-xs">
            @if ($profile->mobile)
                <div class="flex items-center justify-between gap-3 px-4 py-3 text-sm">
                    <span class="brand-muted-text font-medium">{{ __('profile.mobile') }}</span>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $profile->mobile) }}"
                       data-track-action="call"
                       class="font-semibold hover:underline" dir="ltr">
                        {{ $profile->mobile }}
                    </a>
                </div>
            @endif
            @if ($profile->phone)
                <div class="flex items-center justify-between gap-3 px-4 py-3 text-sm">
                    <span class="brand-muted-text font-medium">{{ __('profile.call') }}</span>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $profile->phone) }}"
                       data-track-action="call"
                       class="font-semibold hover:underline" dir="ltr">
                        {{ $profile->phone }}
                    </a>
                </div>
            @endif
            @if ($profile->email)
                <div class="flex items-center justify-between gap-3 px-4 py-3 text-sm">
                    <span class="brand-muted-text font-medium">{{ __('profile.email') }}</span>
                    <a href="mailto:{{ $profile->email }}"
                       data-track-action="email"
                       class="truncate font-semibold hover:underline">
                        {{ $profile->email }}
                    </a>
                </div>
            @endif
            <div class="flex items-center justify-between gap-3 px-4 py-3 text-sm">
                <span class="brand-muted-text font-medium">{{ __('profile.company_info') }}</span>
                <span class="font-semibold">{{ $company->name }}</span>
            </div>
        </div>
    </section>

    {{-- Réseaux sociaux --}}
    @if (count($socialLinks) > 0)
        <section class="mt-4 px-5">
            <div class="brand-surface rounded-2xl border p-4 shadow-xs">
                <h2 class="brand-heading-accent text-xs font-extrabold tracking-wider uppercase">
                    {{ __('profile.social_networks') }}
                </h2>
                <div class="mt-3 flex flex-wrap gap-2.5">
                    @foreach ($socialLinks as $network => $url)
                        <a href="{{ $url }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="brand-secondary-btn inline-flex min-h-[44px] items-center gap-2 rounded-xl px-4 py-2 text-xs font-bold uppercase transition">
                            <span>{{ ucfirst($network) }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <footer class="mt-8 px-5 text-center text-xs">
        <p class="brand-muted-text">
            {{ $company->name }} · {{ __('profile.powered_by') }}
        </p>
        <div class="brand-muted-text mt-2 flex items-center justify-center gap-3 text-[11px]">
            <a href="{{ route('legal.mentions') }}" class="hover:underline">Mentions légales</a>
            <span>·</span>
            <a href="{{ route('legal.privacy') }}" class="hover:underline">Confidentialité</a>
        </div>
    </footer>
</main>

<script>
    document.querySelectorAll('[data-track-action]').forEach(function (el) {
        el.addEventListener('click', function () {
            const action = el.getAttribute('data-track-action');
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (!action || !token) return;

            fetch(@json($trackUrl), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    action: action,
                    source: @json($source)
                }),
                keepalive: true
            }).catch(function () {});
        });
    });
</script>
@endsection
