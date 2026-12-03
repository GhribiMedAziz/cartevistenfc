@extends('layouts.public')

@section('title', 'Politique de confidentialité — '.config('app.name'))

@section('content')
<main class="mx-auto min-h-screen w-full max-w-2xl px-5 py-10">
    <div class="rounded-3xl border border-slate-200 bg-white p-7 text-slate-800 shadow-xs">
        <h1 class="text-2xl font-extrabold text-slate-900">Politique de confidentialité</h1>
        <p class="mt-2 text-xs text-slate-500">Conformité à la loi organique tunisienne n° 2004-63 du 27 juillet 2004</p>

        <div class="mt-6 space-y-5 text-sm leading-relaxed">
            <section>
                <h2 class="font-bold text-slate-900">1. Cadre légal</h2>
                <p class="mt-1">
                    Le traitement des données personnelles effectué via <strong>CarteVisiteNFC</strong> respecte les dispositions de la <strong>Loi organique n° 2004-63 du 27 juillet 2004</strong> portant sur la protection des données à caractère personnel en Tunisie.
                </p>
            </section>

            <section>
                <h2 class="font-bold text-slate-900">2. Données collectées</h2>
                <p class="mt-1">
                    <strong>Profils professionnels :</strong> nom, prénom, poste, coordonnées professionnelles et photo fournis par l'entreprise cliente pour être partagés volontairement via la carte NFC/QR.
                </p>
                <p class="mt-1">
                    <strong>Statistiques de scan :</strong> lors de la consultation d'une carte, seule l'origine (NFC/QR/Lien), l'action effectuée et le type d'appareil (mobile/tablette/ordinateur) sont enregistrés. <strong>Aucune adresse IP personnelle n'est conservée</strong> dans les statistiques.
                </p>
            </section>

            <section>
                <h2 class="font-bold text-slate-900">3. Référencement</h2>
                <p class="mt-1">
                    Les pages profil publiques intègrent la directive <code class="rounded bg-slate-100 px-1 py-0.5 text-xs">noindex, nofollow</code> afin d'empêcher leur indexation par les moteurs de recherche.
                </p>
            </section>

            <section>
                <h2 class="font-bold text-slate-900">4. Droits des personnes concernées</h2>
                <p class="mt-1">
                    Conformément à la loi n° 2004-63, chaque employé ou utilisateur dispose d'un droit d'accès, de rectification et de suppression de ses données auprès de l'administrateur de son entreprise.
                </p>
            </section>
        </div>

        <div class="mt-8 border-t border-slate-100 pt-4 text-xs">
            <a href="{{ route('legal.mentions') }}" class="font-semibold text-indigo-600 hover:underline">Mentions légales</a>
        </div>
    </div>
</main>
@endsection
