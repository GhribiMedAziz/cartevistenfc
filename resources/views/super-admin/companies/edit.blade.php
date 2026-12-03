@extends('layouts.app')

@section('title', 'Modifier '.$company->name)
@section('heading', 'Modifier '.$company->name)

@section('content')
<form method="POST" action="{{ route('super-admin.companies.update', $company) }}" class="max-w-2xl space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
    @csrf
    @method('PUT')

    <div>
        <label for="name" class="block text-sm font-semibold text-slate-700">Nom de l'entreprise *</label>
        <input id="name" name="name" type="text" value="{{ old('name', $company->name) }}" required
               class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
    </div>

    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
        <div>
            <label for="primary_color" class="block text-xs font-semibold text-slate-700">Primaire</label>
            <input id="primary_color" name="primary_color" type="color" value="{{ old('primary_color', $company->primary_color) }}"
                   class="mt-1 h-10 w-full cursor-pointer rounded-lg border border-slate-300 p-1">
        </div>
        <div>
            <label for="accent_color" class="block text-xs font-semibold text-slate-700">Accent</label>
            <input id="accent_color" name="accent_color" type="color" value="{{ old('accent_color', $company->accent_color) }}"
                   class="mt-1 h-10 w-full cursor-pointer rounded-lg border border-slate-300 p-1">
        </div>
        <div>
            <label for="dark_color" class="block text-xs font-semibold text-slate-700">Sombre</label>
            <input id="dark_color" name="dark_color" type="color" value="{{ old('dark_color', $company->dark_color) }}"
                   class="mt-1 h-10 w-full cursor-pointer rounded-lg border border-slate-300 p-1">
        </div>
        <div>
            <label for="light_color" class="block text-xs font-semibold text-slate-700">Clair</label>
            <input id="light_color" name="light_color" type="color" value="{{ old('light_color', $company->light_color) }}"
                   class="mt-1 h-10 w-full cursor-pointer rounded-lg border border-slate-300 p-1">
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $company->email) }}"
                   class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label for="phone" class="block text-sm font-semibold text-slate-700">Téléphone</label>
            <input id="phone" name="phone" type="text" value="{{ old('phone', $company->phone) }}"
                   class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
    </div>

    <div>
        <label for="website" class="block text-sm font-semibold text-slate-700">Site web</label>
        <input id="website" name="website" type="url" value="{{ old('website', $company->website) }}"
               class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
    </div>

    <div>
        <label for="address" class="block text-sm font-semibold text-slate-700">Adresse</label>
        <input id="address" name="address" type="text" value="{{ old('address', $company->address) }}"
               class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
    </div>

    <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $company->is_active)) class="rounded border-slate-300 text-indigo-600">
        <span>Entreprise active</span>
    </label>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">
            Enregistrer
        </button>
        <a href="{{ route('super-admin.companies.index') }}" class="text-sm font-semibold text-slate-600 hover:underline">Retour</a>
    </div>
</form>
@endsection
