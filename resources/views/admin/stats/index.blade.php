@extends('layouts.app')

@section('title', 'Statistiques')
@section('heading', 'Statistiques — '.$company->name)

@section('content')
{{-- Barre de filtres + Export CSV --}}
<div class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
    <form method="GET" action="{{ route('admin.stats.index') }}" class="flex flex-wrap items-center gap-2.5">
        <select name="period" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-medium">
            <option value="7" @selected($days === 7)>7 derniers jours</option>
            <option value="30" @selected($days === 30)>30 derniers jours</option>
            <option value="90" @selected($days === 90)>90 derniers jours</option>
        </select>

        <select name="profile_id" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-medium">
            <option value="">Tous les employés</option>
            @foreach ($employees as $emp)
                <option value="{{ $emp->id }}" @selected($profileId === $emp->id)>{{ $emp->full_name }}</option>
            @endforeach
        </select>

        <select name="source" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-medium">
            <option value="">Toutes sources</option>
            <option value="nfc" @selected($source === 'nfc')>NFC</option>
            <option value="qr" @selected($source === 'qr')>QR Code</option>
            <option value="link" @selected($source === 'link')>Lien direct</option>
        </select>

        <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-bold text-white hover:bg-slate-800">
            Appliquer
        </button>
    </form>

    <a href="{{ route('admin.stats.export-csv', request()->query()) }}"
       class="rounded-xl bg-indigo-600 px-4 py-2 text-xs font-bold text-white hover:bg-indigo-700">
        Exporter CSV ({{ $totalScans }} lignes)
    </a>
</div>

{{-- Graphique d'évolution par jour --}}
@php
    $maxDay = max(1, collect($dailySeries)->max('count'));
@endphp
<div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
    <div class="flex items-center justify-between">
        <h2 class="text-base font-bold text-slate-900">Évolution quotidienne ({{ $days }} jours)</h2>
        <span class="text-sm font-extrabold text-indigo-600">{{ $totalScans }} interactions</span>
    </div>

    <div class="mt-5 flex h-44 items-end gap-1 overflow-x-auto pb-2">
        @foreach ($dailySeries as $point)
            @php $pct = round(($point['count'] / $maxDay) * 100); @endphp
            <div class="group flex min-w-[14px] flex-1 flex-col items-center justify-end h-full"
                 title="{{ $point['label'] }} : {{ $point['count'] }} scan(s)">
                <div class="w-full rounded-t bg-indigo-500 transition group-hover:bg-indigo-700"
                     style="height: {{ max($point['count'] > 0 ? 8 : 2, $pct) }}%;"></div>
                @if ($days <= 30 || $loop->index % 5 === 0)
                    <span class="mt-1.5 text-[10px] text-slate-400">{{ $point['label'] }}</span>
                @endif
            </div>
        @endforeach
    </div>
</div>

{{-- Répartitions par Action / Source / Appareil --}}
<div class="mt-6 grid gap-6 lg:grid-cols-3">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <h3 class="text-sm font-bold text-slate-900">Actions effectuées</h3>
        <div class="mt-4 space-y-2.5 text-sm">
            @foreach (\App\Enums\ScanAction::cases() as $act)
                <div class="flex items-center justify-between">
                    <span class="text-slate-600">{{ $act->label() }}</span>
                    <span class="font-bold text-slate-900">{{ $byAction[$act->value] ?? 0 }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <h3 class="text-sm font-bold text-slate-900">Origine (NFC vs QR)</h3>
        <div class="mt-4 space-y-2.5 text-sm">
            @foreach (\App\Enums\ScanSource::cases() as $src)
                <div class="flex items-center justify-between">
                    <span class="text-slate-600">{{ $src->label() }}</span>
                    <span class="font-bold text-slate-900">{{ $bySource[$src->value] ?? 0 }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <h3 class="text-sm font-bold text-slate-900">Appareils</h3>
        <div class="mt-4 space-y-2.5 text-sm">
            @foreach (['mobile' => 'Mobile', 'tablet' => 'Tablette', 'desktop' => 'Ordinateur', 'other' => 'Autre'] as $devKey => $devLabel)
                <div class="flex items-center justify-between">
                    <span class="text-slate-600">{{ $devLabel }}</span>
                    <span class="font-bold text-slate-900">{{ $byDevice[$devKey] ?? 0 }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Dernières interactions --}}
<div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
    <div class="border-b border-slate-100 px-5 py-4">
        <h3 class="text-sm font-bold text-slate-900">Activité récente (anonymisée)</h3>
    </div>
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-500 uppercase">
            <tr>
                <th class="px-5 py-3">Date</th>
                <th class="px-5 py-3">Employé</th>
                <th class="px-5 py-3">Source</th>
                <th class="px-5 py-3">Action</th>
                <th class="px-5 py-3">Appareil</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($recentScans as $scan)
                <tr>
                    <td class="px-5 py-3 text-xs text-slate-500">{{ $scan->created_at?->format('d/m/Y H:i') }}</td>
                    <td class="px-5 py-3 font-semibold text-slate-900">{{ $scan->profile?->full_name }}</td>
                    <td class="px-5 py-3 text-xs font-semibold uppercase">{{ $scan->source?->label() }}</td>
                    <td class="px-5 py-3 text-xs">{{ $scan->action?->label() }}</td>
                    <td class="px-5 py-3 text-xs capitalize text-slate-600">{{ $scan->device_type }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-5 py-6 text-center text-slate-500">Aucune donnée sur cette période.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
