@extends('layouts.app')

@section('title', 'Administrateurs — '.$company->name)
@section('heading', 'Administrateurs de '.$company->name)

@section('content')
<div class="grid gap-6 lg:grid-cols-2">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <h2 class="text-base font-bold text-slate-900">Ajouter un administrateur</h2>
        <form method="POST" action="{{ route('super-admin.companies.admins.store', $company) }}" class="mt-4 space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700">Nom complet</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required
                       class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                       class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700">Mot de passe (min. 8 car., lettres + chiffres)</label>
                <input id="password" name="password" type="password" required
                       class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-slate-700">Confirmer le mot de passe</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                       class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <button type="submit" class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">
                Créer l'administrateur
            </button>
        </form>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <h2 class="text-base font-bold text-slate-900">Comptes existants</h2>
        <div class="mt-4 divide-y divide-slate-100">
            @forelse ($admins as $admin)
                <div class="flex items-center justify-between py-3">
                    <div>
                        <div class="text-sm font-bold text-slate-900">{{ $admin->name }}</div>
                        <div class="text-xs text-slate-500">{{ $admin->email }}</div>
                    </div>
                    <form method="POST" action="{{ route('super-admin.companies.admins.toggle-active', [$company, $admin]) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="rounded-lg border border-slate-200 px-3 py-1 text-xs font-semibold {{ $admin->is_active ? 'text-emerald-700 bg-emerald-50' : 'text-rose-700 bg-rose-50' }}">
                            {{ $admin->is_active ? 'Actif (Désactiver)' : 'Inactif (Activer)' }}
                        </button>
                    </form>
                </div>
            @empty
                <p class="py-4 text-sm text-slate-500">Aucun administrateur pour cette entreprise.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="mt-5">
    <a href="{{ route('super-admin.companies.index') }}" class="text-sm font-semibold text-indigo-600 hover:underline">← Retour aux entreprises</a>
</div>
@endsection
