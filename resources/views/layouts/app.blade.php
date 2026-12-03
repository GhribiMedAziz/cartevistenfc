<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Administration') — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <div class="flex min-h-screen flex-col md:flex-row">
        {{-- Barre latérale plateforme (couleurs SaaS distinctes des clients) --}}
        <aside class="w-full shrink-0 border-b border-slate-200 bg-slate-900 text-slate-100 md:w-64 md:border-r md:border-b-0">
            <div class="flex items-center justify-between px-5 py-4 md:block">
                <a href="{{ route('login') }}" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-500 text-sm font-black text-white">
                        CV
                    </span>
                    <div>
                        <span class="block text-sm font-bold tracking-tight text-white">CarteVisiteNFC</span>
                        <span class="block text-[11px] text-slate-400">Plateforme SaaS</span>
                    </div>
                </a>
            </div>

            <nav class="flex flex-wrap gap-1 px-3 pb-4 md:flex-col md:space-y-1">
                @auth
                    @if (auth()->user()->isSuperAdmin())
                        <a href="{{ route('super-admin.companies.index') }}"
                           class="rounded-xl px-3 py-2 text-sm font-medium transition {{ request()->routeIs('super-admin.companies.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Entreprises clientes
                        </a>
                    @elseif (auth()->user()->isCompanyAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="rounded-xl px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Tableau de bord
                        </a>
                        @if (Route::has('admin.employees.index'))
                            <a href="{{ route('admin.employees.index') }}"
                               class="rounded-xl px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.employees.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                Employés & Cartes
                            </a>
                        @endif
                        @if (Route::has('admin.branding.edit'))
                            <a href="{{ route('admin.branding.edit') }}"
                               class="rounded-xl px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.branding.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                Marque & Couleurs
                            </a>
                        @endif
                        @if (Route::has('admin.stats.index'))
                            <a href="{{ route('admin.stats.index') }}"
                               class="rounded-xl px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.stats.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                Statistiques
                            </a>
                        @endif
                    @elseif (auth()->user()->isEmployee())
                        <a href="{{ route('employee.profile.edit') }}"
                           class="rounded-xl px-3 py-2 text-sm font-medium transition {{ request()->routeIs('employee.profile.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Ma carte digitale
                        </a>
                    @endif
                @endauth
            </nav>

            @auth
                <div class="border-t border-slate-800 px-4 py-4">
                    <div class="text-xs font-semibold text-white">{{ auth()->user()->name }}</div>
                    <div class="truncate text-[11px] text-slate-400">{{ auth()->user()->email }}</div>
                    <div class="mt-1 inline-block rounded bg-slate-800 px-2 py-0.5 text-[10px] font-semibold text-indigo-300">
                        {{ auth()->user()->role->label() }}
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="mt-3">
                        @csrf
                        <button type="submit"
                                class="w-full rounded-lg border border-slate-700 px-3 py-1.5 text-xs font-semibold text-slate-200 transition hover:bg-slate-800">
                            Se déconnecter
                        </button>
                    </form>
                </div>
            @endauth
        </aside>

        {{-- Contenu principal --}}
        <div class="flex-1">
            <header class="border-b border-slate-200 bg-white px-6 py-4">
                <h1 class="text-lg font-bold text-slate-900">@yield('heading', 'Tableau de bord')</h1>
            </header>

            <main class="p-6">
                @if (session('status'))
                    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        <ul class="list-disc space-y-1 pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
