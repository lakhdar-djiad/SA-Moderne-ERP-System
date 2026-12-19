<x-layouts.admin :title="__('Tableau de bord')" :current-route="'dashboard'">
    <div class="mx-auto max-w-6xl space-y-6">
        <!-- Bannière d'accueil -->
        <section class="rounded-2xl border bg-white p-6 md:p-8 shadow-xs" style="border-color: var(--sa-border);">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-xs font-extrabold text-amber-900">
                        {{ __('Socle initialisé — Étape 1') }}
                    </span>
                    <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-stone-900 md:text-3xl">
                        {{ __('Bienvenue sur SA Moderne') }}
                    </h1>
                    <p class="mt-1.5 max-w-2xl text-sm font-medium text-stone-600">
                        {{ __('Plateforme de gestion sur mesure pour la fabrication de cuisines, dressings, armoires, meubles TV et chambres à coucher (MDF, Mélaminé & High Gloss).') }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <span class="rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2 text-xs font-bold text-stone-700">
                        MDF
                    </span>
                    <span class="rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2 text-xs font-bold text-stone-700">
                        {{ __('Mélaminé') }}
                    </span>
                    <span class="rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2 text-xs font-bold text-stone-700">
                        High Gloss
                    </span>
                </div>
            </div>
        </section>

        <!-- Aperçu des modules prévus pour les prochaines étapes -->
        <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-2xl border bg-white p-6 shadow-xs" style="border-color: var(--sa-border);">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-[#7C4D2B]">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2a3 3 0 00-5-2.83M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2a3 3 0 015-2.83m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h2 class="mt-4 text-lg font-extrabold text-stone-900">{{ __('Clients') }}</h2>
                <p class="mt-1 text-sm text-stone-600">
                    {{ __('Fiches clients, coordonnées, adresses de chantier et historique des commandes sur mesure.') }}
                </p>
            </div>

            <div class="rounded-2xl border bg-white p-6 shadow-xs" style="border-color: var(--sa-border);">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-[#7C4D2B]">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <h2 class="mt-4 text-lg font-extrabold text-stone-900">{{ __('Projets & Commandes') }}</h2>
                <p class="mt-1 text-sm text-stone-600">
                    {{ __('Type de meuble, finitions MDF / Mélaminé / High Gloss, photos et plans 3D, matériaux, prix et suivi de statut.') }}
                </p>
            </div>

            <div class="rounded-2xl border bg-white p-6 shadow-xs sm:col-span-2 lg:col-span-1" style="border-color: var(--sa-border);">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-[#7C4D2B]">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                </div>
                <h2 class="mt-4 text-lg font-extrabold text-stone-900">{{ __('Paiements & Acomptes') }}</h2>
                <p class="mt-1 text-sm text-stone-600">
                    {{ __('Suivi des versements, acomptes clients et calcul clair du reste à payer par commande.') }}
                </p>
            </div>
        </section>
    </div>
</x-layouts.admin>
