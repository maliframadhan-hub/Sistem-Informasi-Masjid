@auth
    @php
        $isAdmin = auth()->user()->role === 'admin';
        $dashboardRoute = $isAdmin ? 'admin.dashboard' : 'dashboard';
        $isDashboard = request()->routeIs($dashboardRoute);
        $isProfile = request()->routeIs('profile.*');
    @endphp

    <nav class="mobile-bottom-nav lg:hidden" aria-label="Navigasi akun">
        <div class="mobile-bottom-nav-items">
            <a href="{{ route($dashboardRoute) }}" data-dashboard-link @if($isDashboard) aria-current="page" @endif>
                <svg fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11.5 12 4l9 7.5M5.5 10v9.5h13V10M9.5 19.5v-6h5v6"/></svg>
                <span>Dashboard</span>
            </a>

            @if ($isAdmin)
                <a href="{{ route('donations.index') }}" @if(request()->routeIs('donations.*')) aria-current="page" @endif>
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v14H4zM8 9h8M8 13h5M8 16h3"/></svg>
                    <span>Kelola</span>
                </a>
            @else
                <a href="{{ route('donations.create') }}" @if(request()->routeIs('donations.create')) aria-current="page" @endif>
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/><circle cx="12" cy="12" r="9"/></svg>
                    <span>Infaq</span>
                </a>
                <a href="{{ route('dashboard') }}#riwayat" data-history-link>
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    <span>Riwayat</span>
                </a>
            @endif

            <a href="{{ route('profile.edit') }}" @class(['mobile-bottom-nav-account' => $isProfile]) @if($isProfile) aria-current="page" @endif>
                <svg fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 20a7 7 0 0 1 14 0"/></svg>
                <span>Profil</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </nav>

    @unless ($isAdmin)
        <script>
            const historyNavLink = document.querySelector('[data-history-link]');

            if (historyNavLink) {
                const dashboardNavLink = document.querySelector('[data-dashboard-link]');

                function updateHistoryNavState() {
                    const isHistorySelected = window.location.hash === '#riwayat';

                    if (isHistorySelected) {
                        historyNavLink.setAttribute('aria-current', 'page');
                        dashboardNavLink.removeAttribute('aria-current');
                    } else {
                        historyNavLink.removeAttribute('aria-current');
                    }
                }

                window.addEventListener('hashchange', updateHistoryNavState);
                updateHistoryNavState();
            }
        </script>
    @endunless
@endauth
