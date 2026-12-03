@extends('layouts.app')

@section('title', 'Marque & Couleurs')
@section('heading', 'Personnalisation de la marque')

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    {{-- Formulaire --}}
    <form method="POST" action="{{ route('admin.branding.update') }}" enctype="multipart/form-data"
          class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs lg:col-span-7">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700">Nom affiché de l'entreprise *</label>
            <input id="name" name="name" type="text" value="{{ old('name', $company->name) }}" required
                   data-preview-input="name"
                   class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div>
            <label for="logo" class="block text-sm font-semibold text-slate-700">Logo (PNG transparent recommandé, max 2 Mo)</label>
            @if ($company->logo_url)
                <img src="{{ $company->logo_url }}" alt="{{ $company->name }}" class="my-2 h-12 rounded border border-slate-200 bg-slate-50 p-1.5 object-contain">
            @endif
            <input id="logo" name="logo" type="file" accept="image/*" class="mt-1 block w-full text-sm text-slate-600">
        </div>

        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div>
                <label for="primary_color" class="block text-xs font-semibold text-slate-700">Principale</label>
                <input id="primary_color" name="primary_color" type="color" value="{{ old('primary_color', $company->primary_color) }}"
                       data-preview-color="primary"
                       class="mt-1 h-11 w-full cursor-pointer rounded-xl border border-slate-300 p-1">
            </div>
            <div>
                <label for="accent_color" class="block text-xs font-semibold text-slate-700">Accent (Bouton)</label>
                <input id="accent_color" name="accent_color" type="color" value="{{ old('accent_color', $company->accent_color) }}"
                       data-preview-color="accent"
                       class="mt-1 h-11 w-full cursor-pointer rounded-xl border border-slate-300 p-1">
            </div>
            <div>
                <label for="dark_color" class="block text-xs font-semibold text-slate-700">Sombre</label>
                <input id="dark_color" name="dark_color" type="color" value="{{ old('dark_color', $company->dark_color) }}"
                       data-preview-color="dark"
                       class="mt-1 h-11 w-full cursor-pointer rounded-xl border border-slate-300 p-1">
            </div>
            <div>
                <label for="light_color" class="block text-xs font-semibold text-slate-700">Clair</label>
                <input id="light_color" name="light_color" type="color" value="{{ old('light_color', $company->light_color) }}"
                       data-preview-color="light"
                       class="mt-1 h-11 w-full cursor-pointer rounded-xl border border-slate-300 p-1">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="website" class="block text-sm font-semibold text-slate-700">Site web</label>
                <input id="website" name="website" type="url" value="{{ old('website', $company->website) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700">Email général</label>
                <input id="email" name="email" type="email" value="{{ old('email', $company->email) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="phone" class="block text-sm font-semibold text-slate-700">Téléphone</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $company->phone) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label for="address" class="block text-sm font-semibold text-slate-700">Adresse (Itinéraire)</label>
                <input id="address" name="address" type="text" value="{{ old('address', $company->address) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        {{-- Audit contraste WCAG AA --}}
        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
            <h3 class="text-xs font-bold tracking-wider text-slate-600 uppercase">Audit automatique de contraste (WCAG AA)</h3>
            <div class="mt-3 space-y-2 text-xs">
                @foreach ($audit as $item)
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-slate-700">{{ $item['label'] }}</span>
                        <span class="inline-flex items-center gap-1.5 font-bold {{ $item['passes'] ? 'text-emerald-700' : 'text-amber-700' }}">
                            {{ number_format($item['ratio'], 2) }}:1
                            <span class="rounded px-1.5 py-0.5 text-[10px] {{ $item['passes'] ? 'bg-emerald-100' : 'bg-amber-100' }}">
                                {{ $item['passes'] ? 'OK' : 'AJUSTÉ' }}
                            </span>
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">
            Enregistrer l'identité visuelle
        </button>
    </form>

    {{-- Aperçu mobile en direct --}}
    <div class="lg:col-span-5">
        <div class="sticky top-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="mb-3 flex items-center justify-between">
                <span class="text-xs font-bold tracking-wider text-slate-500 uppercase">Aperçu mobile en direct</span>
                <span id="preview-contrast-badge" class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-800">WCAG AA</span>
            </div>

            <div class="mx-auto max-w-[300px] overflow-hidden rounded-[2rem] border-4 border-slate-800 shadow-lg" id="preview-frame" style="background: {{ $company->light_color }};">
                <div id="preview-header" class="px-5 pt-5 pb-10 text-center" style="background: {{ $company->primary_color }}; color: #FFFFFF;">
                    <div id="preview-company-name" class="text-xs font-bold tracking-wider uppercase opacity-90">{{ $company->name }}</div>
                    <div class="mx-auto mt-4 flex h-16 w-16 items-center justify-center rounded-full bg-white/15 text-lg font-extrabold ring-2" id="preview-avatar" style="--tw-ring-color: {{ $company->accent_color }};">
                        KB
                    </div>
                    <div class="mt-3 text-base font-extrabold">Karim Ben Ali</div>
                    <div id="preview-job" class="text-xs font-bold" style="color: {{ $company->accent_color }};">Directeur commercial</div>
                </div>

                <div class="-mt-5 px-4 pb-5">
                    <div id="preview-cta" class="rounded-xl py-2.5 text-center text-xs font-extrabold shadow-md"
                         style="background: {{ $company->accent_color }}; color: {{ $company->primary_color }};">
                        Ajouter aux contacts
                    </div>
                    <div class="mt-3 grid grid-cols-2 gap-2 text-[11px] font-bold">
                        <div class="rounded-lg border border-slate-200 bg-white py-2 text-center text-slate-800">Appeler</div>
                        <div class="rounded-lg border border-slate-200 bg-white py-2 text-center text-slate-800">Email</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        function lum(hex) {
            const c = hex.replace('#', '');
            const r = parseInt(c.substr(0, 2), 16) / 255;
            const g = parseInt(c.substr(2, 2), 16) / 255;
            const b = parseInt(c.substr(4, 2), 16) / 255;
            const f = v => v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
            return 0.2126 * f(r) + 0.7152 * f(g) + 0.0722 * f(b);
        }
        function ratio(h1, h2) {
            const l1 = lum(h1), l2 = lum(h2);
            return (Math.max(l1, l2) + 0.05) / (Math.min(l1, l2) + 0.05);
        }
        function bestText(bg, candidates) {
            for (const c of candidates) {
                if (ratio(bg, c) >= 4.5) return c;
            }
            return ratio(bg, '#FFFFFF') >= ratio(bg, '#000000') ? '#FFFFFF' : '#000000';
        }

        const inputs = {
            primary: document.getElementById('primary_color'),
            accent: document.getElementById('accent_color'),
            dark: document.getElementById('dark_color'),
            light: document.getElementById('light_color'),
            name: document.getElementById('name')
        };

        function updatePreview() {
            const p = inputs.primary.value;
            const a = inputs.accent.value;
            const l = inputs.light.value;
            const onP = bestText(p, [l, '#FFFFFF', '#000000']);
            const onA = bestText(a, [p, '#000000', '#FFFFFF']);
            const accOnP = ratio(p, a) >= 3.0 ? a : onP;

            document.getElementById('preview-frame').style.background = l;
            const header = document.getElementById('preview-header');
            header.style.background = p;
            header.style.color = onP;
            document.getElementById('preview-company-name').textContent = inputs.name.value;
            document.getElementById('preview-job').style.color = accOnP;
            const cta = document.getElementById('preview-cta');
            cta.style.background = a;
            cta.style.color = onA;
        }

        Object.values(inputs).forEach(el => el?.addEventListener('input', updatePreview));
    })();
</script>
@endsection
