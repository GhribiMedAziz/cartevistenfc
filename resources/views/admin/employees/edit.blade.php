@extends('layouts.app')

@section('title', 'Modifier '.$profile->full_name)
@section('heading', 'Modifier '.$profile->full_name)

@section('content')
<form method="POST" action="{{ route('admin.employees.update', $profile) }}" enctype="multipart/form-data"
      class="max-w-3xl space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
    @csrf
    @method('PUT')

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="first_name" class="block text-sm font-semibold text-slate-700">Prénom *</label>
            <input id="first_name" name="first_name" type="text" value="{{ old('first_name', $profile->first_name) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label for="last_name" class="block text-sm font-semibold text-slate-700">Nom *</label>
            <input id="last_name" name="last_name" type="text" value="{{ old('last_name', $profile->last_name) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="job_title" class="block text-sm font-semibold text-slate-700">Poste *</label>
            <input id="job_title" name="job_title" type="text" value="{{ old('job_title', $profile->job_title) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label for="department" class="block text-sm font-semibold text-slate-700">Département</label>
            <input id="department" name="department" type="text" value="{{ old('department', $profile->department) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div>
            <label for="mobile" class="block text-sm font-semibold text-slate-700">Mobile</label>
            <input id="mobile" name="mobile" type="text" value="{{ old('mobile', $profile->mobile) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label for="phone" class="block text-sm font-semibold text-slate-700">Téléphone fixe</label>
            <input id="phone" name="phone" type="text" value="{{ old('phone', $profile->phone) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label for="whatsapp" class="block text-sm font-semibold text-slate-700">WhatsApp (sans +)</label>
            <input id="whatsapp" name="whatsapp" type="text" value="{{ old('whatsapp', $profile->whatsapp) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $profile->email) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label for="language" class="block text-sm font-semibold text-slate-700">Langue</label>
            <select id="language" name="language" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                <option value="fr" @selected(old('language', $profile->language) === 'fr')>Français</option>
                <option value="ar" @selected(old('language', $profile->language) === 'ar')>العربية (RTL)</option>
                <option value="en" @selected(old('language', $profile->language) === 'en')>English</option>
            </select>
        </div>
    </div>

    <div>
        <label for="bio" class="block text-sm font-semibold text-slate-700">Bio</label>
        <textarea id="bio" name="bio" rows="3" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('bio', $profile->bio) }}</textarea>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div>
            <label for="linkedin" class="block text-xs font-semibold text-slate-700">LinkedIn</label>
            <input id="linkedin" name="linkedin" type="url" value="{{ old('linkedin', $profile->linkedin) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label for="facebook" class="block text-xs font-semibold text-slate-700">Facebook</label>
            <input id="facebook" name="facebook" type="url" value="{{ old('facebook', $profile->facebook) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label for="instagram" class="block text-xs font-semibold text-slate-700">Instagram</label>
            <input id="instagram" name="instagram" type="url" value="{{ old('instagram', $profile->instagram) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="photo" class="block text-sm font-semibold text-slate-700">Nouvelle photo</label>
            <input id="photo" name="photo" type="file" accept="image/*" class="mt-1 block w-full text-sm text-slate-600">
        </div>
        <div>
            <label for="uid_nfc" class="block text-sm font-semibold text-slate-700">UID puce NFC</label>
            <input id="uid_nfc" name="uid_nfc" type="text" value="{{ old('uid_nfc', $profile->latestCard?->uid_nfc) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
    </div>

    <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $profile->is_active)) class="rounded border-slate-300 text-indigo-600">
        <span>Profil actif</span>
    </label>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">Enregistrer</button>
        <a href="{{ route('admin.employees.index') }}" class="text-sm font-semibold text-slate-600 hover:underline">Retour</a>
    </div>
</form>
@endsection
