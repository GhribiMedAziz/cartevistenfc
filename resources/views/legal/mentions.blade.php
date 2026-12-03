@extends('layouts.public')

@section('title', 'Mentions légales — '.config('app.name'))

@section('content')
<main class="mx-auto min-h-screen w-full max-w-2xl px-5 py-10">
    <div class="rounded-3xl border border-slate-200 bg-white p-7 text-slate-800 shadow-xs">
        <h1 class="text-2xl font-extrabold text-slate-900">Mentions légales</h1>
        <p class="mt-2 text-xs text-slate-500">Dernière mise à jour : {{ date('d/m/Y') }}</p>

        <div class="mt-6 space-y-5 text-sm leading-relaxed">
            <section>
                <h2 class="font-bold text-slate-900">1. Éditeur de la plateforme</h2>
                <p class="mt-1">
                    La plateforme SaaS <strong>CarteVisiteNFC</strong> est un service de gestion de cartes de visite digitales NFC et QR code destiné aux entreprises et professionnels.
                </p>
            </section>

            <section>
                <h2 class="font-bold text-slate-900">2. Hébergement & Sécurité</h2>
                <p class="mt-1">
                    Les données sont hébergées sur un serveur sécurisé (HTTPS/TLS, mots de passe hachés, isolation logique stricte par entreprise).
                </p>
            </section>

            <section>
                <h2 class="font-bold text-slate-900">3. Propriété intellectuelle</h2>
                <p class="mt-1">
                    Les marques, logos et coordonnées affichés sur chaque carte digitale restent la propriété exclusive de l'entreprise cliente concernée.
                </p>
            </section>
        </div>

        <div class="mt-8 border-t border-slate-100 pt-4 text-xs">
            <a href="{{ route('legal.privacy') }}" class="font-semibold text-indigo-600 hover:underline">Politique de confidentialité</a>
        </div>
    </div>
</main>
@endsection
