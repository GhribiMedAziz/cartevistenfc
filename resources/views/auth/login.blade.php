<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-100 px-4 py-10 text-slate-900 antialiased">
    <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
        <div class="mb-6 text-center">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-600 text-lg font-black text-white">
                CV
            </div>
            <h1 class="mt-4 text-xl font-extrabold text-slate-900">CarteVisiteNFC</h1>
            <p class="mt-1 text-sm text-slate-500">Connectez-vous à votre espace</p>
        </div>

        @if (session('status'))
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700">Adresse email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                       class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <label for="password" class="block text-sm font-semibold text-slate-700">Mot de passe</label>
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-indigo-600 hover:underline">
                        Mot de passe oublié ?
                    </a>
                </div>
                <input id="password" name="password" type="password" required
                       class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-600">
                <span>Rester connecté</span>
            </label>

            <button type="submit"
                    class="w-full rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white transition hover:bg-indigo-700">
                Se connecter
            </button>
        </form>

        <div class="mt-6 flex items-center justify-center gap-3 border-t border-slate-100 pt-4 text-[11px] text-slate-400">
            <a href="{{ route('legal.mentions') }}" class="hover:text-slate-600 hover:underline">Mentions légales</a>
            <span>·</span>
            <a href="{{ route('legal.privacy') }}" class="hover:text-slate-600 hover:underline">Confidentialité</a>
        </div>
    </div>
</body>
</html>
