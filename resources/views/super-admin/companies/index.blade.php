@extends('layouts.app')

@section('title', 'Entreprises clientes')
@section('heading', 'Entreprises clientes')

@section('content')
<div class="mb-5 flex items-center justify-between gap-4">
    <p class="text-sm text-slate-600">Gérez les entreprises abonnées, leur statut et leurs administrateurs.</p>
    <a href="{{ route('super-admin.companies.create') }}"
       class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-indigo-700">
        + Nouvelle entreprise
    </a>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs font-semibold tracking-wider text-slate-500 uppercase">
            <tr>
                <th class="px-5 py-3">Entreprise</th>
                <th class="px-5 py-3">Palette</th>
                <th class="px-5 py-3">Profils</th>
                <th class="px-5 py-3">Statut</th>
                <th class="px-5 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($companies as $company)
                <tr class="hover:bg-slate-50">
                    <td class="px-5 py-3.5">
                        <div class="font-bold text-slate-900">{{ $company->name }}</div>
                        <div class="text-xs text-slate-500">{{ $company->email ?: $company->website }}</div>
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-1.5">
                            <span class="h-5 w-5 rounded border border-slate-200" style="background: {{ $company->primary_color }};" title="Primaire {{ $company->primary_color }}"></span>
                            <span class="h-5 w-5 rounded border border-slate-200" style="background: {{ $company->accent_color }};" title="Accent {{ $company->accent_color }}"></span>
                        </div>
                    </td>
                    <td class="px-5 py-3.5 font-semibold text-slate-700">
                        {{ $company->profiles_count }}
                    </td>
                    <td class="px-5 py-3.5">
                        @if ($company->is_active)
                            <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">Active</span>
                        @else
                            <span class="inline-flex rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-800">Désactivée</span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 text-right">
                        <div class="inline-flex items-center gap-2">
                            <a href="{{ route('super-admin.companies.admins.index', $company) }}"
                               class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                Admins
                            </a>
                            <a href="{{ route('super-admin.companies.edit', $company) }}"
                               class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-semibold text-indigo-600 hover:bg-indigo-50">
                                Modifier
                            </a>
                            <form method="POST" action="{{ route('super-admin.companies.toggle-active', $company) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-semibold {{ $company->is_active ? 'text-rose-600 hover:bg-rose-50' : 'text-emerald-600 hover:bg-emerald-50' }}">
                                    {{ $company->is_active ? 'Désactiver' : 'Activer' }}
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-5 py-8 text-center text-slate-500">Aucune entreprise enregistrée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $companies->links() }}
</div>
@endsection
