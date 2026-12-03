@extends('layouts.app')

@section('title', 'Ma carte digitale')
@section('heading', 'Ma carte digitale — '.$profile->full_name)

@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-indigo-200 bg-indigo-50 p-4">
    <div>
        <div class="text-sm font-bold text-indigo-950">{{ $profile->job_title }} — {{ $profile->company->name }}</div>
        <div class="text-xs text-indigo-700">Les champs de poste et d'entreprise sont gérés par votre administrateur.</div>
    </div>
    <a href="{{ route('public.profile', $profile->slug) }}" target="_blank"
       class="rounded-xl bg-indigo-600 px-4 py-2 text-xs font-bold text-white hover:bg-indigo-700">
        Voir ma carte publique ↗
    </a>
</div>

<form method="POST" action="{{ route('employee.profile.update') }}" enctype="multipart/form-data"
      class="max-w-2xl space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
    @csrf
    @method('PUT')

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
            <label for="email" class="block text-sm font-semibold text-slate-700">Email professionnel</label>
            <input id="email" name="email" type="email" value="{{ old('email', $profile->email) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label for="language" class="block text-sm font-semibold text-slate-700">Langue par défaut</label>
            <select id="language" name="language" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                <option value="fr" @selected(old('language', $profile->language) === 'fr')>Français</option>
                <option value="ar" @selected(old('language', $profile->language) === 'ar')>العربية (RTL)</option>
                <option value="en" @selected(old('language', $profile->language) === 'en')>English</option>
            </select>
        </div>
    </div>

    <div>
        <label for="bio" class="block text-sm font-semibold text-slate-700">Présentation / Bio</label>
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

    <div>
        <label for="photo" class="block text-sm font-semibold text-slate-700">Photo de profil</label>
        <input id="photo" name="photo" type="file" accept="image/*" class="mt-1 block w-full text-sm text-slate-600">
    </div>

    <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">
        Mettre à jour ma carte
    </button>
</form>
@endsection
