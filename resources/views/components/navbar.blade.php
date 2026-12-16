<header class="sticky top-0 z-40 w-full border-b border-[#FF6A00]/25 bg-[#120e0e]/90 backdrop-blur-xl">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 sm:h-[72px] items-center justify-between gap-3">
            {{-- Brand Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 shrink-0 group">
                <div class="flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-xl bg-gradient-to-br from-[#E50914]/30 to-[#FF6A00]/20 border border-[#FF6A00]/45 shadow-[0_0_15px_rgba(229,9,20,0.4)] group-hover:border-[#FFC107]/70 transition">
                    <svg class="h-6 w-6 text-[#FF6A00]" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5 27V9L12 19L18 9L24 19L31 9V27" stroke="url(#unamaNavGrad)" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M9 27L18 14L27 27" stroke="#FFC107" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" opacity="0.75"/>
                        <defs>
                            <linearGradient id="unamaNavGrad" x1="5" y1="9" x2="31" y2="27" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#FFC107"/>
                                <stop offset="0.5" stop-color="#FF6A00"/>
                                <stop offset="1" stop-color="#E50914"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
                <div class="leading-tight">
                    <div class="font-display text-lg sm:text-xl font-extrabold tracking-wider text-white">UNAMA</div>
                    <div class="text-[9px] sm:text-[10px] font-medium tracking-[0.14em] text-orange-200/75 uppercase">Universitas Dinamika Bangsa</div>
                </div>
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden lg:flex items-center gap-1.5" aria-label="Navigasi Utama">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-xl {{ request()->routeIs('home') ? 'bg-gradient-to-r from-[#E50914] to-[#FF6A00] text-white shadow-[0_0_18px_rgba(229,9,20,0.55)] font-semibold' : 'text-zinc-300 hover:text-white hover:bg-[#FF6A00]/15 font-medium' }} px-4 py-2 text-sm transition">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
                    Beranda
                </a>

                {{-- Turnamen Dropdown --}}
                <div class="relative group">
                    <button type="button" class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-sm font-medium text-zinc-300 hover:text-white hover:bg-[#FF6A00]/15 transition">
                        <svg class="h-4 w-4 text-[#FFC107]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4m-5-9a5 5 0 0010 0V5H7v7zm10-5h2a2 2 0 012 2v1a3 3 0 01-3 3h-1M7 7H5a2 2 0 00-2 2v1a3 3 0 003 3h1"/></svg>
                        Turnamen
                        <svg class="h-3.5 w-3.5 text-[#FF6A00] transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="invisible opacity-0 translate-y-1 group-hover:visible group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-200 absolute left-0 mt-1.5 w-56 rounded-2xl glass-card p-2 shadow-2xl">
                        <a href="{{ auth()->check() ? route('dashboard') : route('register', ['category' => 'futsal']) }}" class="w-full flex items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm text-zinc-200 hover:bg-[#E50914]/25 hover:text-white transition">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#FF6A00]/25 text-[#FFC107] text-xs font-bold">⚽</span>
                            <div>
                                <div class="font-semibold">Futsal</div>
                                <div class="text-[11px] text-orange-200/75">Daftar Tim Futsal</div>
                            </div>
                        </a>
                        <a href="{{ auth()->check() ? route('dashboard') : route('register', ['category' => 'ml']) }}" class="w-full flex items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm text-zinc-200 hover:bg-[#E50914]/25 hover:text-white transition">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#FFC107]/20 text-[#FFC107] text-xs font-bold">⚔️</span>
                            <div>
                                <div class="font-semibold">Mobile Legends</div>
                                <div class="text-[11px] text-orange-200/75">Daftar Squad MLBB</div>
                            </div>
                        </a>
                    </div>
                </div>

                <a href="{{ route('home') }}#informasi" class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-sm font-medium text-zinc-300 hover:text-white hover:bg-[#FF6A00]/15 transition">
                    <svg class="h-4 w-4 text-[#FF6A00]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Informasi
                </a>

                @if (request()->routeIs('home'))
                    <button type="button" onclick="openModal('bracket-modal')" class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-sm font-medium text-zinc-300 hover:text-white hover:bg-[#FF6A00]/15 transition cursor-pointer">
                        <svg class="h-4 w-4 text-[#FF6A00]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h5v4H4V6zm0 8h5v4H4v-4zm11-4h5v4h-5v-4zM9 8h3v8H9m3-4h3"/></svg>
                        Bracket
                    </button>
                @endif

                <a href="{{ route('home') }}#leaderboard" class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-sm font-medium text-zinc-300 hover:text-white hover:bg-[#FF6A00]/15 transition">
                    <svg class="h-4 w-4 text-[#FFC107]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    Leaderboard
                </a>
            </nav>

            {{-- Right Actions --}}
            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="inline-flex items-center gap-2 rounded-xl neon-btn px-3 sm:px-4 py-2 text-xs sm:text-sm font-semibold text-white">
                        @if (auth()->user()->isAdmin())
                            <span>🛡️ Dasbor Admin</span>
                        @else
                            <span>{{ auth()->user()->tournament_category === 'ml' ? '⚔️ Dasbor ML' : '⚽ Dasbor Futsal' }}</span>
                        @endif
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="hidden sm:block">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border border-rose-500/40 bg-rose-950/50 hover:bg-rose-900/60 px-3.5 py-2 text-xs sm:text-sm font-semibold text-rose-200 transition cursor-pointer">
                            <span>Keluar</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center gap-2 rounded-xl neon-btn px-4 py-2 text-sm font-semibold text-white">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                        <span>Masuk / Daftar</span>
                    </a>

                    <a href="{{ route('login') }}" aria-label="Masuk atau Daftar" class="sm:hidden inline-flex h-10 items-center gap-1.5 rounded-xl neon-btn px-3 text-xs font-semibold text-white">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                        <span>Masuk</span>
                    </a>
                @endauth

                {{-- Mobile Hamburger --}}
                <button type="button" id="mobile-menu-toggle" aria-expanded="false" aria-controls="mobile-menu" aria-label="Buka menu navigasi" class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[#FF6A00]/35 bg-[#1A1A1A] text-orange-200 hover:bg-[#E50914]/25 transition">
                    <svg id="hamburger-icon" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg id="close-icon" class="hidden h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Slide-Down Drawer --}}
    <div id="mobile-menu" class="hidden lg:hidden border-t border-[#FF6A00]/25 bg-[#141010]/95 backdrop-blur-xl">
        <div class="mx-auto max-w-7xl px-4 py-3 space-y-1.5">
            <a href="{{ route('home') }}" class="mobile-nav-link flex items-center gap-3 rounded-xl bg-gradient-to-r from-[#E50914] to-[#FF6A00] px-4 py-3 text-sm font-semibold text-white">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
                Beranda
            </a>
            <div class="rounded-xl border border-[#FF6A00]/25 bg-[#1A1A1A] p-2 space-y-1">
                <div class="px-2 py-1 text-[11px] font-bold uppercase tracking-wider text-[#FFC107]">Kategori Turnamen</div>
                <a href="{{ auth()->check() ? route('dashboard') : route('register', ['category' => 'futsal']) }}" class="w-full flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-medium text-zinc-200 hover:bg-[#E50914]/25">
                    <span>⚽ Turnamen Futsal</span>
                    <span class="text-xs text-[#FF6A00]">Daftar →</span>
                </a>
                <a href="{{ auth()->check() ? route('dashboard') : route('register', ['category' => 'ml']) }}" class="w-full flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-medium text-zinc-200 hover:bg-[#E50914]/25">
                    <span>⚔️ Mobile Legends</span>
                    <span class="text-xs text-[#FFC107]">Daftar →</span>
                </a>
            </div>
            <a href="{{ route('home') }}#informasi" class="mobile-nav-link flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-zinc-200 hover:bg-[#FF6A00]/15">
                <svg class="h-4 w-4 text-[#FF6A00]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Informasi & Jadwal
            </a>
            @if (request()->routeIs('home'))
                <button type="button" onclick="closeMobileMenu(); openModal('bracket-modal')" class="w-full flex items-center gap-3 rounded-xl px-4 py-3 text-left text-sm font-medium text-zinc-200 hover:bg-[#FF6A00]/15">
                    <svg class="h-4 w-4 text-[#FF6A00]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h5v4H4V6zm0 8h5v4H4v-4zm11-4h5v4h-5v-4zM9 8h3v8H9m3-4h3"/></svg>
                    Bracket Pertandingan
                </button>
            @endif
            <a href="{{ route('home') }}#leaderboard" class="mobile-nav-link flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-zinc-200 hover:bg-[#FF6A00]/15">
                <svg class="h-4 w-4 text-[#FFC107]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Leaderboard Sementara
            </a>
            @auth
                <form action="{{ route('logout') }}" method="POST" class="pt-1">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 rounded-xl border border-rose-500/40 bg-rose-950/60 hover:bg-rose-900/70 px-4 py-3 text-sm font-bold text-rose-200 transition cursor-pointer">
                        Keluar (Logout)
                    </button>
                </form>
            @endauth
        </div>
    </div>
</header>
