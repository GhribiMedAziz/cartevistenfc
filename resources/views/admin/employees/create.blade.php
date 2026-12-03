@extends('layouts.app')

@section('title', 'Nouvel employé')
@section('heading', 'Ajouter un employé')

@section('content')
<form method="POST" action="{{ route('admin.employees.store') }}" enctype="multipart/form-data"
      class="max-w-3xl space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
    @csrf

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="first_name" class="block text-sm font-semibold text-slate-700">Prénom *</label>
            <input id="first_name" name="first_name" type="text" value="{{ old('first_name') }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label for="last_name" class="block text-sm font-semibold text-slate-700">Nom *</label>
            <input id="last_name" name="last_name" type="text" value="{{ old('last_name') }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="job_title" class="block text-sm font-semibold text-slate-700">Poste *</label>
            <input id="job_title" name="job_title" type="text" value="{{ old('job_title') }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label for="department" class="block text-sm font-semibold text-slate-700">Département</label>
            <input id="department" name="department" type="text" value="{{ old('department') }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div>
            <label for="mobile" class="block text-sm font-semibold text-slate-700">Mobile</label>
            <input id="mobile" name="mobile" type="text" value="{{ old('mobile') }}" placeholder="+216 ..." class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label for="phone" class="block text-sm font-semibold text-slate-700">Téléphone fixe</label>
            <input id="phone" name="phone" type="text" value="{{ old('phone') }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label for="whatsapp" class="block text-sm font-semibold text-slate-700">WhatsApp (sans +)</label>
            <input id="whatsapp" name="whatsapp" type="text" value="{{ old('whatsapp') }}" placeholder="21698100100" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700">Email professionnel</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label for="language" class="block text-sm font-semibold text-slate-700">Langue par défaut</label>
            <select id="language" name="language" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                <option value="fr" @selected(old('language', 'fr') === 'fr')>Français</option>
                <option value="ar" @selected(old('language') === 'ar')>العربية (RTL)</option>
                <option value="en" @selected(old('language') === 'en')>English</option>
            </select>
        </div>
    </div>

    <div>
        <label for="bio" class="block text-sm font-semibold text-slate-700">Bio / Présentation</label>
        <textarea id="bio" name="bio" rows="3" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('bio') }}</textarea>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="photo" class="block text-sm font-semibold text-slate-700">Photo (JPG/PNG/WebP, max 2 Mo)</label>
            <input id="photo" name="photo" type="file" accept="image/*" class="mt-1 block w-full text-sm text-slate-600">
        </div>
        <div>
            <label for="uid_nfc" class="block text-sm font-semibold text-slate-700">UID puce NFC (optionnel)</label>
            <input id="uid_nfc" name="uid_nfc" type="text" value="{{ old('uid_nfc') }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
    </div>

    <label class="flex items-center gap-2 text-sm text-slate-700">
        <input type="checkbox" name="create_account" value="1" @checked(old('create_account')) class="rounded border-slate-300 text-indigo-600">
        <span>Créer aussi un compte de connexion employé (si l'email est renseigné)</span>
    </label>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">
            Créer l'employé
        </button>
        <a href="{{ route('admin.employees.index') }}" class="text-sm font-semibold text-slate-600 hover:underline">Annuler</a>
    </div>
</form>
@endsection
