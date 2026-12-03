@extends('layouts.app')

@section('title', 'Tableau de bord')
@section('heading', 'Tableau de bord — '.$company->name)

@section('content')
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
        <div class="text-xs font-semibold tracking-wider text-slate-500 uppercase">Employés actifs</div>
        <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $activeEmployeesCount }} <span class="text-sm font-medium text-slate-400">/ {{ $employeesCount }}</span></div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
        <div class="text-xs font-semibold tracking-wider text-slate-500 uppercase">Scans (7 jours)</div>
        <div class="mt-2 text-3xl font-extrabold text-indigo-600">{{ $scans7d }}</div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
        <div class="text-xs font-semibold tracking-wider text-slate-500 uppercase">Scans (30 jours)</div>
        <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $scans30d }}</div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
        <div class="text-xs font-semibold tracking-wider text-slate-500 uppercase">Ajouts aux contacts (30j)</div>
        <div class="mt-2 text-3xl font-extrabold text-emerald-600">{{ $saves30d }}</div>
    </div>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-3">
    {{-- Répartition NFC / QR / Lien --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <h2 class="text-base font-bold text-slate-900">Origine des scans (30j)</h2>
        @php
            $totalSources = max(1, $nfcCount + $qrCount + $linkCount);
        @endphp
        <div class="mt-4 space-y-4 text-sm">
            <div>
                <div class="flex justify-between font-semibold">
                    <span>NFC</span>
                    <span>{{ $nfcCount }} ({{ round($nfcCount / $totalSources * 100) }}%)</span>
                </div>
                <div class="mt-1.5 h-2.5 overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full bg-indigo-600" style="width: {{ round($nfcCount / $totalSources * 100) }}%"></div>
                </div>
            </div>
            <div>
                <div class="flex justify-between font-semibold">
                    <span>QR Code</span>
                    <span>{{ $qrCount }} ({{ round($qrCount / $totalSources * 100) }}%)</span>
                </div>
                <div class="mt-1.5 h-2.5 overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full bg-amber-500" style="width: {{ round($qrCount / $totalSources * 100) }}%"></div>
                </div>
            </div>
            <div>
                <div class="flex justify-between font-semibold">
                    <span>Lien direct</span>
                    <span>{{ $linkCount }} ({{ round($linkCount / $totalSources * 100) }}%)</span>
                </div>
                <div class="mt-1.5 h-2.5 overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full bg-slate-500" style="width: {{ round($linkCount / $totalSources * 100) }}%"></div>
                </div>
            </div>
        </div>

        <div class="mt-6 space-y-2 border-t border-slate-100 pt-4">
            <a href="{{ route('admin.qr.zip') }}"
               class="flex w-full items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-xs font-bold text-white hover:bg-indigo-700">
                Télécharger tous les QR codes (ZIP)
            </a>
            <a href="{{ route('admin.nfc.csv') }}"
               class="flex w-full items-center justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50">
                Exporter les URLs NFC (CSV)
            </a>
        </div>
    </div>

    {{-- Top 5 profils les plus consultés --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs lg:col-span-2">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-900">Profils les plus consultés (30 jours)</h2>
            <a href="{{ route('admin.employees.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">
                Voir tous les employés →
            </a>
        </div>

        <div class="mt-4 divide-y divide-slate-100">
            @forelse ($topProfiles as $profile)
                <div class="flex items-center justify-between py-3">
                    <div>
                        <div class="text-sm font-bold text-slate-900">{{ $profile->full_name }}</div>
                        <div class="text-xs text-slate-500">{{ $profile->job_title }}</div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700">
                            {{ $profile->scans_count }} scans
                        </span>
                        <a href="{{ route('public.profile', $profile->slug) }}" target="_blank"
                           class="text-xs font-semibold text-slate-600 hover:text-indigo-600">
                            Ouvrir ↗
                        </a>
                    </div>
                </div>
            @empty
                <p class="py-6 text-center text-sm text-slate-500">Aucun profil enregistré.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
