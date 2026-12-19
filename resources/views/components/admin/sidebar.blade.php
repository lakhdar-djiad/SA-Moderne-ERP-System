@props([
    'currentRoute' => 'dashboard',
])

@php
    $upcomingItems = [
        ['name' => 'Clients', 'icon' => 'users'],
        ['name' => 'Projets & Commandes', 'icon' => 'cube'],
        ['name' => 'Paiements & Acomptes', 'icon' => 'wallet'],
    ];
@endphp

<aside
    id="admin-sidebar"
    class="sidebar-closed fixed inset-y-0 start-0 z-50 flex w-64 flex-col overflow-hidden border-e transition-transform duration-300 ease-in-out"
    style="background-color: var(--sa-sidebar-bg); border-color: var(--sa-border);"
>
    <!-- Marque & Logo SVG 100% Hors-ligne -->
    <div class="sidebar-brand shrink-0 p-6">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-white shadow-md" style="background: linear-gradient(135deg, var(--sa-primary) 0%, var(--sa-primary-dark) 100%);">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="14" rx="2" />
                    <line x1="12" y1="4" x2="12" y2="18" />
                    <line x1="9" y1="10" x2="9" y2="12" />
                    <line x1="15" y1="10" x2="15" y2="12" />
                    <line x1="6" y1="18" x2="5" y2="21" />
                    <line x1="18" y1="18" x2="19" y2="21" />
                </svg>
            </div>
            <div class="sidebar-label flex flex-col">
                <h1 class="font-calibri text-xl font-extrabold leading-tight" style="color: var(--sa-primary-dark);">
                    SA Moderne
                </h1>
                <span class="text-xs font-semibold tracking-tight" style="color: var(--sa-text-muted);">
                    {{ __('Mobilier sur mesure') }}
                </span>
            </div>
        </a>
    </div>

    <!-- Menu principal -->
    <nav class="flex-1 flex flex-col gap-5 overflow-y-auto px-3 pb-4">
        <div>
            <div class="sidebar-group-label px-3 mb-1.5 text-[11px] font-bold uppercase tracking-wider" style="color: var(--sa-text-muted);">
                {{ __('Pilotage') }}
            </div>
            <div class="flex flex-col gap-1">
                @php
                    $isDashboard = request()->routeIs('dashboard*');
                @endphp
                <a
                    href="{{ route('dashboard') }}"
                    title="{{ __('Tableau de bord') }}"
                    class="sidebar-link group flex items-center gap-3.5 rounded-xl px-3.5 py-2.5 text-sm transition-all duration-200 {{ $isDashboard ? 'bg-white font-extrabold shadow-xs' : 'hover:bg-white/50 font-semibold' }}"
                    style="color: var(--sa-primary-dark);"
                >
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    </span>
                    <span class="sidebar-label">{{ __('Tableau de bord') }}</span>
                </a>
            </div>
        </div>

        <div>
            <div class="sidebar-group-label px-3 mb-1.5 text-[11px] font-bold uppercase tracking-wider" style="color: var(--sa-text-muted);">
                {{ __('Modules métier') }}
            </div>
            <div class="flex flex-col gap-1">
                @foreach($upcomingItems as $item)
                    <div
                        title="{{ __($item['name']) }} ({{ __('Bientôt') }})"
                        class="sidebar-link flex items-center justify-between gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium opacity-65 select-none"
                        style="color: var(--sa-text-secondary);"
                    >
                        <div class="flex items-center gap-3.5">
                            <span class="flex h-5 w-5 shrink-0 items-center justify-center">
                                @switch($item['icon'])
                                    @case('users')
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2a3 3 0 00-5-2.83M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2a3 3 0 015-2.83m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        @break
                                    @case('cube')
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                        @break
                                    @case('wallet')
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                                        @break
                                @endswitch
                            </span>
                            <span class="sidebar-label">{{ __($item['name']) }}</span>
                        </div>
                        <span class="sidebar-badge rounded-md bg-stone-300/70 px-1.5 py-0.5 text-[10px] font-bold uppercase text-stone-700">
                            {{ __('Étape 2') }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </nav>

    <!-- Pied de barre latérale : Déconnexion protégée par confirmation tactile -->
    <div class="sidebar-block shrink-0 border-t p-4" style="border-color: var(--sa-border);">
        <button
            type="button"
            onclick="openLogoutConfirmModal()"
            title="{{ __('Déconnexion') }}"
            class="sidebar-btn flex w-full items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-bold text-red-800 transition-colors hover:bg-red-100/70 cursor-pointer"
        >
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1" />
            </svg>
            <span class="sidebar-label">{{ __('Déconnexion') }}</span>
        </button>
    </div>
</aside>
