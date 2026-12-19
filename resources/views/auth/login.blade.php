<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ __('Connexion') }} - {{ config('app.name', 'SA Moderne') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex font-inter bg-stone-100 antialiased selection:bg-[#7C4D2B] selection:text-white">

    <!-- Colonne de présentation (Desktop) -->
    <div class="hidden lg:flex lg:w-[54%] relative items-center justify-center overflow-hidden p-12" style="background: linear-gradient(135deg, #2C1A0E 0%, #4A2C17 50%, #7C4D2B 100%);">
        <div class="relative z-10 flex flex-col items-center justify-center rounded-3xl border border-white/15 bg-white/10 p-12 text-center shadow-2xl backdrop-blur-md max-w-lg">
            <div class="mb-7 flex h-24 w-24 items-center justify-center rounded-2xl bg-white/95 text-[#4A2C17] shadow-xl">
                <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="14" rx="2" />
                    <line x1="12" y1="4" x2="12" y2="18" />
                    <line x1="9" y1="10" x2="9" y2="12" />
                    <line x1="15" y1="10" x2="15" y2="12" />
                    <line x1="6" y1="18" x2="5" y2="21" />
                    <line x1="18" y1="18" x2="19" y2="21" />
                </svg>
            </div>

            <h1 class="text-4xl font-extrabold tracking-tight text-white mb-4">
                SA Moderne
            </h1>
            <p class="text-amber-50/90 text-base md:text-lg font-medium leading-relaxed">
                {{ __('Gestion sur mesure de fabrication de mobilier : cuisines, dressings, armoires, meubles TV et chambres à coucher.') }}
            </p>
            <div class="mt-6 flex flex-wrap items-center justify-center gap-2 text-xs font-bold text-amber-100">
                <span class="rounded-full border border-white/20 bg-white/10 px-3 py-1">MDF</span>
                <span class="rounded-full border border-white/20 bg-white/10 px-3 py-1">{{ __('Mélaminé') }}</span>
                <span class="rounded-full border border-white/20 bg-white/10 px-3 py-1">High Gloss</span>
            </div>
        </div>
    </div>

    <!-- Colonne formulaire -->
    <div class="w-full lg:w-[46%] flex flex-col items-center justify-center p-6 sm:p-12 md:p-20 bg-white relative">
        <!-- Sélecteur de langue FR / AR -->
        <div class="lang-switch absolute top-6 end-8 flex items-center gap-1.5 rounded-full border border-stone-200 bg-stone-50 px-3 py-1.5 shadow-xs">
            <a href="{{ route('set-locale', 'fr') }}" class="text-xs font-bold transition {{ app()->getLocale() === 'fr' ? 'text-[#7C4D2B]' : 'text-stone-400 hover:text-stone-700' }}">FR</a>
            <span class="text-stone-300 text-xs">|</span>
            <a href="{{ route('set-locale', 'ar') }}" class="text-xs font-bold transition {{ app()->getLocale() === 'ar' ? 'text-[#7C4D2B]' : 'text-stone-400 hover:text-stone-700' }}">AR</a>
        </div>

        <div class="w-full max-w-sm">
            <!-- En-tête mobile -->
            <div class="flex lg:hidden items-center gap-3.5 mb-8">
                <div class="flex h-13 w-13 items-center justify-center rounded-2xl bg-[#7C4D2B] text-white shadow-md">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="14" rx="2" />
                        <line x1="12" y1="4" x2="12" y2="18" />
                        <line x1="9" y1="10" x2="9" y2="12" />
                        <line x1="15" y1="10" x2="15" y2="12" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl font-extrabold text-stone-900 tracking-tight">SA Moderne</h2>
                    <p class="text-xs font-semibold text-stone-500">{{ __('Mobilier sur mesure') }}</p>
                </div>
            </div>

            <div class="mb-8">
                <h2 class="text-3xl font-extrabold text-stone-900 tracking-tight mb-2">{{ __('Bienvenue') }}</h2>
                <p class="text-sm font-medium text-stone-500">{{ __('Connectez-vous pour accéder à l\'espace de gestion SA Moderne.') }}</p>
            </div>

            <form
                method="POST"
                action="{{ route('login.store') }}"
                class="flex flex-col gap-5"
                onsubmit="const btn=document.getElementById('submit-btn');btn.disabled=true;btn.classList.add('opacity-80','cursor-wait');document.getElementById('submit-text').classList.add('hidden');document.getElementById('submit-loader').classList.remove('hidden');"
            >
                @csrf

                @if (session('status'))
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-semibold text-red-800 flex flex-col gap-1.5">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div>
                    <label for="email" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">
                        {{ __('Adresse Email') }}
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="admin@samoderne.dz"
                        class="w-full px-4 py-3.5 rounded-xl border border-stone-200 bg-stone-50 text-stone-900 placeholder:text-stone-400 outline-none focus:ring-4 focus:ring-[#7C4D2B]/15 focus:border-[#7C4D2B] focus:bg-white transition-all text-sm font-semibold"
                    />
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">
                        {{ __('Mot de passe') }}
                    </label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="w-full px-4 py-3.5 rounded-xl border border-stone-200 bg-stone-50 text-stone-900 placeholder:text-stone-400 outline-none focus:ring-4 focus:ring-[#7C4D2B]/15 focus:border-[#7C4D2B] focus:bg-white transition-all text-sm font-semibold"
                    />
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input
                            type="checkbox"
                            name="remember"
                            class="h-5 w-5 rounded border-stone-300 text-[#7C4D2B] focus:ring-[#7C4D2B]/30 cursor-pointer"
                        />
                        <span class="text-sm font-semibold text-stone-600">
                            {{ __('Se souvenir de moi') }}
                        </span>
                    </label>
                </div>

                <button
                    id="submit-btn"
                    type="submit"
                    class="w-full mt-2 py-3.5 rounded-xl text-white font-bold text-[15px] shadow-md hover:opacity-95 active:scale-[0.98] transition-all flex items-center justify-center gap-2 cursor-pointer"
                    style="background-color: #7C4D2B;"
                >
                    <span id="submit-text">{{ __('Se connecter') }}</span>
                    <svg id="submit-loader" class="hidden animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</body>
</html>
