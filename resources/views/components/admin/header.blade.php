@props([
    'user' => null,
    'title' => null,
])

@php
    $user = $user ?? auth()->user();
@endphp

<header class="sticky top-0 z-30 flex items-center justify-between gap-4 border-b px-4 py-3 md:px-8" style="background: rgba(255, 255, 255, 0.9); border-color: var(--sa-border); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);">
    <div class="flex flex-1 items-center gap-3">
        <!-- Bouton menu mobile -->
        <button
            type="button"
            onclick="toggleAdminSidebar()"
            class="inline-flex h-10 w-10 items-center justify-center rounded-xl transition-colors hover:bg-stone-100 lg:hidden cursor-pointer"
            aria-label="{{ __('Ouvrir le menu') }}"
        >
            <svg class="h-5 w-5 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>

        <!-- Bouton replier / déplier desktop -->
        <button
            type="button"
            onclick="toggleAdminSidebarCollapse()"
            class="hidden h-10 w-10 shrink-0 items-center justify-center rounded-xl transition-colors hover:bg-stone-100 lg:inline-flex cursor-pointer"
            title="{{ __('Réduire / agrandir le menu') }}"
            aria-label="{{ __('Réduire / agrandir le menu') }}"
        >
            <svg class="h-5 w-5 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h10M4 18h16"/></svg>
        </button>

        <div class="flex flex-col">
            <span class="text-sm font-extrabold tracking-tight text-stone-900 md:text-base">
                {{ $title ?? __('Tableau de bord') }}
            </span>
            <span class="hidden text-xs font-medium text-stone-500 sm:inline">
                {{ __('Atelier de fabrication de meubles sur mesure') }}
            </span>
        </div>
    </div>

    <div class="flex items-center gap-3 md:gap-4">
        <!-- Sélecteur de langue FR / AR -->
        <div class="lang-switch flex items-center gap-1 rounded-xl border border-stone-200 bg-stone-50 p-1">
            <a
                href="{{ route('set-locale', 'fr') }}"
                class="rounded-lg px-2.5 py-1 text-xs font-bold transition-all {{ app()->getLocale() === 'fr' ? 'text-white shadow-xs' : 'text-stone-600 hover:bg-stone-200/70' }}"
                style="{{ app()->getLocale() === 'fr' ? 'background-color: var(--sa-primary);' : '' }}"
            >
                Français
            </a>
            <a
                href="{{ route('set-locale', 'ar') }}"
                class="rounded-lg px-2.5 py-1 text-xs font-bold transition-all {{ app()->getLocale() === 'ar' ? 'text-white shadow-xs' : 'text-stone-600 hover:bg-stone-200/70' }}"
                style="{{ app()->getLocale() === 'ar' ? 'background-color: var(--sa-primary);' : '' }}"
            >
                العربية
            </a>
        </div>

        <div class="hidden h-7 w-px bg-stone-200 md:block"></div>

        <!-- Profil utilisateur connecté -->
        <div class="flex items-center gap-3">
            <div class="hidden text-end md:flex md:flex-col">
                <span class="text-xs font-bold text-stone-900">{{ $user->name ?? __('Administrateur') }}</span>
                <span class="text-[11px] font-medium text-stone-500">{{ __('Administration') }}</span>
            </div>
            <div
                class="flex h-10 w-10 items-center justify-center rounded-full border text-sm font-extrabold text-white shadow-xs"
                style="border-color: var(--sa-border); background-color: var(--sa-primary);"
            >
                {{ $user ? strtoupper($user->initials()) : 'SA' }}
            </div>
        </div>
    </div>
</header>
