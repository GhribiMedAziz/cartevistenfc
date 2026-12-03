@extends('layouts.app')

@section('title', 'Employés & Cartes')
@section('heading', 'Employés & Cartes NFC/QR')

@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" action="{{ route('admin.employees.index') }}" class="flex flex-wrap items-center gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Rechercher nom, poste, email..."
               class="w-60 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
        <select name="status" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
            <option value="">Tous les statuts</option>
            <option value="active" @selected($cardStatus === 'active')>Carte active</option>
            <option value="inactive" @selected($cardStatus === 'inactive')>Carte inactive</option>
            <option value="lost" @selected($cardStatus === 'lost')>Carte perdue</option>
        </select>
        <button type="submit" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            Filtrer
        </button>
    </form>

    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.qr.zip') }}" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">
            ZIP QR Codes
        </a>
        <a href="{{ route('admin.nfc.csv') }}" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">
            CSV URLs NFC
        </a>
        <a href="{{ route('admin.employees.import.form') }}" class="rounded-xl border border-indigo-200 bg-indigo-50 px-3.5 py-2 text-xs font-bold text-indigo-700 hover:bg-indigo-100">
            Importer CSV
        </a>
        <a href="{{ route('admin.employees.create') }}" class="rounded-xl bg-indigo-600 px-4 py-2 text-xs font-bold text-white hover:bg-indigo-700">
            + Nouvel employé
        </a>
    </div>
</div>

<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs font-semibold tracking-wider text-slate-500 uppercase">
            <tr>
                <th class="px-4 py-3">Employé</th>
                <th class="px-4 py-3">Statut carte</th>
                <th class="px-4 py-3">QR & NFC</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($profiles as $profile)
                @php
                    $nfcUrl = route('public.profile', ['slug' => $profile->slug, 's' => 'nfc']);
                    $currentCardStatus = $profile->latestCard?->status?->value ?? 'inactive';
                @endphp
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3.5">
                        <div class="flex items-center gap-3">
                            @if ($profile->photo_url)
                                <img src="{{ $profile->photo_url }}" alt="{{ $profile->full_name }}" class="h-10 w-10 rounded-full object-cover">
                            @else
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-700">
                                    {{ strtoupper(mb_substr($profile->first_name, 0, 1).mb_substr($profile->last_name, 0, 1)) }}
                                </div>
                            @endif
                            <div>
                                <div class="font-bold text-slate-900">
                                    {{ $profile->full_name }}
                                    @if (! $profile->is_active)
                                        <span class="ml-1 rounded bg-slate-200 px-1.5 py-0.5 text-[10px] text-slate-600">Profil inactif</span>
                                    @endif
                                </div>
                                <div class="text-xs text-slate-500">{{ $profile->job_title }}</div>
                            </div>
                        </div>
                    </td>

                    <td class="px-4 py-3.5">
                        <form method="POST" action="{{ route('admin.employees.card-status', $profile) }}">
                            @csrf
                            @method('PATCH')
                            <select name="status" onchange="this.form.submit()"
                                    class="rounded-lg border px-2.5 py-1 text-xs font-semibold
                                    {{ $currentCardStatus === 'active' ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : ($currentCardStatus === 'lost' ? 'border-rose-200 bg-rose-50 text-rose-800' : 'border-slate-200 bg-slate-100 text-slate-700') }}">
                                <option value="active" @selected($currentCardStatus === 'active')>Active</option>
                                <option value="inactive" @selected($currentCardStatus === 'inactive')>Inactive</option>
                                <option value="lost" @selected($currentCardStatus === 'lost')>Perdue</option>
                            </select>
                        </form>
                    </td>

                    <td class="px-4 py-3.5">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <a href="{{ route('admin.qr.svg', $profile) }}" class="rounded-lg border border-slate-200 px-2 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-100">SVG</a>
                            <a href="{{ route('admin.qr.png', $profile) }}" class="rounded-lg border border-slate-200 px-2 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-100">PNG</a>
                            <button type="button"
                                    onclick="navigator.clipboard.writeText(@js($nfcUrl)); this.textContent='Copié !'; setTimeout(() => this.textContent='Copier NFC', 1500);"
                                    class="rounded-lg border border-indigo-200 bg-indigo-50 px-2 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">
                                Copier NFC
                            </button>
                        </div>
                    </td>

                    <td class="px-4 py-3.5 text-right">
                        <div class="inline-flex items-center gap-2">
                            <a href="{{ route('public.profile', $profile->slug) }}" target="_blank" class="text-xs font-semibold text-slate-600 hover:text-indigo-600">Voir ↗</a>
                            <a href="{{ route('admin.employees.edit', $profile) }}" class="text-xs font-semibold text-indigo-600 hover:underline">Modifier</a>
                            <form method="POST" action="{{ route('admin.employees.destroy', $profile) }}" onsubmit="return confirm('Supprimer ce profil ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-8 text-center text-slate-500">Aucun employé trouvé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $profiles->links() }}
</div>
@endsection
