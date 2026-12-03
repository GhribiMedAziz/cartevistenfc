@extends('layouts.app')

@section('title', 'Import CSV employés')
@section('heading', 'Importer des employés (CSV)')

@section('content')
<div class="grid gap-6 lg:grid-cols-2">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <h2 class="text-base font-bold text-slate-900">1. Télécharger le modèle</h2>
        <p class="mt-1 text-sm text-slate-600">
            Colonnes attendues : <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs">first_name, last_name, job_title, department, phone, mobile, whatsapp, email, bio, language, uid_nfc</code>.
        </p>
        <a href="{{ route('admin.employees.import.template') }}"
           class="mt-4 inline-flex items-center rounded-xl border border-slate-300 px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">
            Télécharger le modèle CSV
        </a>

        <h2 class="mt-6 text-base font-bold text-slate-900">2. Importer votre fichier</h2>
        <form method="POST" action="{{ route('admin.employees.import.store') }}" enctype="multipart/form-data" class="mt-3 space-y-4">
            @csrf
            <div>
                <input type="file" name="csv_file" accept=".csv,.txt" required
                       class="block w-full rounded-xl border border-slate-300 p-2 text-sm text-slate-600">
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="create_accounts" value="1" class="rounded border-slate-300 text-indigo-600">
                <span>Créer automatiquement un compte employé (si email valide fourni)</span>
            </label>

            <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">
                Lancer l'importation
            </button>
        </form>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <h2 class="text-base font-bold text-slate-900">Rapport d'importation</h2>

        @if (session('import_report'))
            @php $report = session('import_report'); @endphp
            <div class="mt-4 grid grid-cols-2 gap-3">
                <div class="rounded-xl bg-emerald-50 p-4 text-emerald-800">
                    <div class="text-xs font-semibold uppercase">Créés</div>
                    <div class="mt-1 text-2xl font-extrabold">{{ $report['created'] }}</div>
                </div>
                <div class="rounded-xl bg-amber-50 p-4 text-amber-800">
                    <div class="text-xs font-semibold uppercase">Ignorés</div>
                    <div class="mt-1 text-2xl font-extrabold">{{ $report['skipped'] }}</div>
                </div>
            </div>

            @if (! empty($report['errors']))
                <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-800">
                    <div class="font-bold">Détail des erreurs :</div>
                    <ul class="mt-2 list-disc space-y-1 pl-4">
                        @foreach ($report['errors'] as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @elseif ($report['created'] > 0)
                <p class="mt-4 text-sm font-medium text-emerald-700">
                    Tous les employés ont été importés sans erreur. Vous pouvez maintenant télécharger le ZIP des QR codes !
                </p>
            @endif
        @else
            <p class="mt-3 text-sm text-slate-500">Aucun import effectué pour le moment.</p>
        @endif
    </div>
</div>
@endsection
