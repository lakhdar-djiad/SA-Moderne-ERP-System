<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, interactive-widget=resizes-content" />
    <script>
        try {
            if (localStorage.getItem('sa-moderne-sidebar-collapsed') === '1') {
                document.documentElement.classList.add('sidebar-collapsed');
            }
        } catch (e) {}
    </script>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? __('Tableau de bord') }} - {{ config('app.name', 'SA Moderne') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --sa-primary: #7C4D2B;
            --sa-primary-dark: #4A2C17;
            --sa-primary-light: #A46B41;
            --sa-bg-main: #F7F5F2;
            --sa-sidebar-bg: #EAE4DC;
            --sa-card-bg: #FFFFFF;
            --sa-border: #E5E0D8;
            --sa-text-primary: #1C1917;
            --sa-text-secondary: #44403C;
            --sa-text-muted: #78716C;
            --sa-danger: #B91C1C;
        }

        .btn-press:active {
            transform: scale(0.98);
        }
    </style>
</head>
<body class="min-h-screen font-inter antialiased" style="background-color: var(--sa-bg-main); color: var(--sa-text-primary);">
    <div class="flex min-h-screen">
        @if(!($hideSidebar ?? false))
            <x-admin.sidebar :current-route="$currentRoute ?? 'dashboard'" />
        @endif

        <div class="admin-main-col flex min-h-screen flex-1 flex-col {{ !($hideSidebar ?? false) ? 'with-sidebar' : '' }}">
            @if(!($hideHeader ?? false))
                <x-admin.header :user="$user ?? auth()->user()" :title="$title ?? __('Tableau de bord')" />
            @endif

            <main class="admin-main flex-1 p-4 md:p-8" style="background-color: var(--sa-bg-main);">
                {{ $slot }}
            </main>
        </div>
    </div>

    @if(!($hideSidebar ?? false))
        <div id="admin-sidebar-overlay" class="fixed inset-0 z-40 hidden bg-black/45 lg:hidden" onclick="toggleAdminSidebar()"></div>
    @endif

    <!-- Modale tactile de confirmation de déconnexion -->
    <div id="logoutConfirmModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/55 p-4" onclick="if(event.target===this){closeLogoutConfirmModal()}">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl border border-stone-200" onclick="event.stopPropagation()">
            <h3 class="text-xl font-black text-stone-900">{{ __('Confirmer la déconnexion ?') }}</h3>
            <p class="mt-2 text-sm font-medium text-stone-600">{{ __('Vous devrez vous reconnecter pour accéder à l\'espace de gestion SA Moderne.') }}</p>
            <div class="mt-6 flex justify-end gap-2.5">
                <button type="button" onclick="closeLogoutConfirmModal()" class="min-h-[44px] rounded-xl border border-stone-300 px-5 text-sm font-bold text-stone-700 hover:bg-stone-100 cursor-pointer">
                    {{ __('Annuler') }}
                </button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="min-h-[44px] rounded-xl bg-red-700 px-5 text-sm font-bold text-white hover:bg-red-800 cursor-pointer">
                        {{ __('Se déconnecter') }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('admin-sidebar-overlay');

            if (!sidebar || !overlay) {
                return;
            }

            sidebar.classList.toggle('sidebar-closed');
            overlay.classList.toggle('hidden');
        }

        function toggleAdminSidebarCollapse() {
            const collapsed = document.documentElement.classList.toggle('sidebar-collapsed');

            try {
                localStorage.setItem('sa-moderne-sidebar-collapsed', collapsed ? '1' : '0');
            } catch (e) {}
        }

        function openLogoutConfirmModal() {
            const modal = document.getElementById('logoutConfirmModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeLogoutConfirmModal() {
            const modal = document.getElementById('logoutConfirmModal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        // Protection anti-fermeture accidentelle des modales au glissement du doigt
        let modalBackdropDownTarget = null;
        document.addEventListener('pointerdown', function (event) {
            modalBackdropDownTarget = event.target;
        }, true);

        document.addEventListener('click', function (event) {
            const target = event.target;
            if (
                target &&
                target.classList &&
                target.classList.contains('fixed') &&
                target.classList.contains('inset-0') &&
                modalBackdropDownTarget !== target
            ) {
                event.stopImmediatePropagation();
                event.preventDefault();
            }
            modalBackdropDownTarget = null;
        }, true);

        // Écran tactile : défilement doux uniquement si le champ est masqué par le clavier virtuel
        if (window.matchMedia('(any-pointer: coarse)').matches) {
            document.addEventListener('focusin', function (event) {
                const field = event.target;

                if (!field.matches || !field.matches('input:not([type=checkbox]):not([type=radio]):not([type=hidden]), textarea, select')) {
                    return;
                }

                setTimeout(function () {
                    const rect = field.getBoundingClientRect();
                    const visibleHeight = window.visualViewport ? window.visualViewport.height : window.innerHeight;
                    if (rect.top < 64 || rect.bottom > visibleHeight - 16) {
                        field.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                    }
                }, 350);
            });
        }

        // Toast global discret et non bloquant (succès / avertissement / erreur)
        let globalToastTimer = null;
        window.showToast = function (message, type) {
            const kind = type || 'success';
            let container = document.getElementById('sa-global-toast');
            if (!container) {
                container = document.createElement('div');
                container.id = 'sa-global-toast';
                container.setAttribute('role', 'status');
                container.setAttribute('aria-live', 'polite');
                container.style.cssText = 'position:fixed;top:18px;inset-inline-end:18px;z-index:9999;max-width:min(28rem,calc(100vw - 2rem));transition:opacity .18s ease,transform .18s ease;';
                document.body.appendChild(container);
            }

            const styles = {
                success: 'background:#14532D;color:#FFFFFF;border:2px solid #4ADE80;',
                warning: 'background:#7C2D12;color:#FFFFFF;border:2px solid #FBBF24;',
                error:   'background:#991B1B;color:#FFFFFF;border:2px solid #F87171;',
            };

            container.innerHTML = '';
            const pill = document.createElement('div');
            pill.style.cssText = (styles[kind] || styles.success) + 'padding:12px 16px;border-radius:14px;font-weight:800;font-size:14px;line-height:1.35;box-shadow:0 16px 32px -8px rgba(0,0,0,0.28);display:flex;align-items:center;gap:10px;';
            pill.textContent = String(message || '');
            container.appendChild(pill);

            container.style.opacity = '1';
            container.style.transform = 'translateY(0)';
            container.style.pointerEvents = 'auto';

            if (globalToastTimer) {
                clearTimeout(globalToastTimer);
            }
            globalToastTimer = setTimeout(function () {
                container.style.opacity = '0';
                container.style.transform = 'translateY(-8px)';
                container.style.pointerEvents = 'none';
            }, kind === 'warning' || kind === 'error' ? 4200 : 2800);
        };

        document.addEventListener('keydown', function (event) {
            if (event.key !== 'Escape') {
                return;
            }

            closeLogoutConfirmModal();

            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('admin-sidebar-overlay');

            if (sidebar && overlay && !sidebar.classList.contains('sidebar-closed')) {
                sidebar.classList.add('sidebar-closed');
                overlay.classList.add('hidden');
            }
        });
    </script>
</body>
</html>
