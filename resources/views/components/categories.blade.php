<section id="kategori" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-6 sm:pt-8">
    <div class="glass-card rounded-2xl p-4 sm:p-6">
        {{-- Section Header --}}
        <div class="flex items-center gap-2.5 mb-4 sm:mb-5">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#E50914]/25 border border-[#FF6A00]/40 text-[#FFC107] shadow-[0_0_12px_rgba(255,106,0,0.3)]">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 5h-2V3H7v2H5c-1.1 0-2 .9-2 2v1c0 2.55 1.92 4.63 4.39 4.94.63 1.5 1.98 2.63 3.61 2.96V19H7v2h10v-2h-4v-3.1c1.63-.33 2.98-1.46 3.61-2.96C19.08 12.63 21 10.55 21 8V7c0-1.1-.9-2-2-2zM5 8V7h2v3.82C5.84 10.4 5 9.3 5 8zm14 0c0 1.3-.84 2.4-2 2.82V7h2v1z"/></svg>
            </span>
            <h2 class="text-base sm:text-lg font-bold tracking-wide text-white">Kategori Turnamen</h2>
        </div>

        {{-- 2 Category Cards --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-5">
            {{-- Card 1: FUTSAL --}}
            <div class="group relative overflow-hidden rounded-2xl border border-white/10 bg-[#141416] p-5 sm:p-6 glass-card-hover min-h-[195px] sm:min-h-[215px] flex items-center">
                <div class="pointer-events-none absolute inset-0">
                    <div class="absolute -top-12 left-6 h-56 w-36 rotate-[22deg] bg-gradient-to-b from-[#FF6A00]/15 via-[#E50914]/10 to-transparent blur-xl"></div>
                    <div class="absolute -top-12 left-28 h-52 w-24 rotate-[12deg] bg-gradient-to-b from-[#FFC107]/10 via-[#FF6A00]/5 to-transparent blur-xl"></div>
                    <svg class="absolute inset-0 h-full w-full" viewBox="0 0 600 220" preserveAspectRatio="none" fill="none">
                        <polygon points="0,0 285,0 245,220 0,220" fill="url(#futsalLeftPanel)" opacity="0.55"/>
                        <path d="M285 0L245 220" stroke="url(#futsalEdge)" stroke-width="1.8" opacity="0.65"/>
                        <path d="M18 190V45L148 18V172" stroke="#FF6A00" stroke-width="2" opacity="0.45"/>
                        <path d="M18 72L148 45M18 102L148 75M18 132L148 105M18 162L148 135M48 39V184M80 32V179M114 25V175" stroke="#FFC107" stroke-width="1" opacity="0.22"/>
                        <polygon points="210,24 234,12 222,42" fill="#FFC107" opacity="0.4"/>
                        <polygon points="236,178 265,162 248,195" fill="#E50914" opacity="0.55"/>
                        <defs>
                            <linearGradient id="futsalLeftPanel" x1="0" y1="0" x2="285" y2="220" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#7F1D1D" stop-opacity="0.75"/>
                                <stop offset="1" stop-color="#1A1A1A" stop-opacity="0.35"/>
                            </linearGradient>
                            <linearGradient id="futsalEdge" x1="285" y1="0" x2="245" y2="220" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#FFC107" stop-opacity="0.9"/>
                                <stop offset="1" stop-color="#E50914" stop-opacity="0.25"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>

                <div class="relative z-10 flex w-full items-center justify-between gap-4 sm:gap-6">
                    <div class="shrink-0 w-28 sm:w-36 md:w-40 flex items-center justify-center">
                        <svg class="h-32 sm:h-40 w-auto drop-shadow-[0_0_22px_rgba(255,106,0,0.6)] group-hover:scale-105 transition-transform duration-300" viewBox="0 0 180 180" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M22 146C46 154 78 152 104 138" stroke="url(#kickArc)" stroke-width="4" stroke-linecap="round"/>
                            <path d="M16 132C34 138 56 138 76 130" stroke="#FFC107" stroke-width="2" stroke-linecap="round" opacity="0.6"/>
                            <path d="M90 16C98 14 106 20 105 29C104 36 97 41 90 40C83 39 79 33 80 26C81 20 85 17 90 16Z" fill="#FFFFFF"/>
                            <path d="M84 18C90 12 101 13 105 21C99 19 92 20 84 18Z" fill="#FDE68A"/>
                            <path d="M72 44C76 38 88 37 98 41L128 56L146 74L137 83L118 68L106 62L98 94L70 86L72 44Z" fill="url(#playerWhiteGrad)" stroke="#FFC107" stroke-width="1.5" stroke-linejoin="round"/>
                            <path d="M74 46L44 64L30 78L39 87L54 73L72 60Z" fill="#F1F5F9"/>
                            <path d="M70 86L98 94L118 128L108 158L94 154L101 128L82 106L60 132L34 148L26 136L52 118L70 86Z" fill="url(#playerWhiteGrad)" stroke="#FF6A00" stroke-width="1.5" stroke-linejoin="round"/>
                            <circle cx="136" cy="144" r="18" fill="#1A1A1A" stroke="#FFFFFF" stroke-width="2.5"/>
                            <polygon points="136,133 144,139 141,149 131,149 128,139" fill="#FF6A00" stroke="#FFC107" stroke-width="1.2"/>
                            <path d="M136 126V133M144 139L153 136M141 149L147 158M131 149L125 158M128 139L119 136" stroke="#FFFFFF" stroke-width="1.4"/>
                            <defs>
                                <linearGradient id="playerWhiteGrad" x1="30" y1="35" x2="145" y2="155" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#FFFFFF"/>
                                    <stop offset="1" stop-color="#E2E8F0"/>
                                </linearGradient>
                                <linearGradient id="kickArc" x1="22" y1="146" x2="104" y2="138" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#E50914" stop-opacity="0"/>
                                    <stop offset="1" stop-color="#FFC107"/>
                                </linearGradient>
                            </defs>
                        </svg>
                    </div>

                    <div class="flex-1 text-center sm:text-left">
                        <h3 class="font-display italic font-black text-3xl sm:text-4xl lg:text-[2.65rem] tracking-wide text-white uppercase leading-none drop-shadow-[0_4px_14px_rgba(229,9,20,0.6)]">
                            FUTSAL
                        </h3>
                        <p class="mt-2 text-xs sm:text-sm text-zinc-200/90 leading-relaxed">
                            Tunjukkan Skill Terbaikmu di Lapangan!
                        </p>
                        <div class="mt-4">
                            <a href="{{ auth()->check() ? route('dashboard') : route('register', ['category' => 'futsal']) }}" class="inline-flex items-center justify-center gap-2 rounded-xl neon-btn px-4 sm:px-5 py-2.5 text-xs sm:text-sm font-bold text-white cursor-pointer w-full sm:w-auto min-h-[42px]">
                                <span>Daftar Sekarang</span>
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card 2: MOBILE LEGENDS --}}
            <div class="group relative overflow-hidden rounded-2xl border border-white/10 bg-[#141416] p-5 sm:p-6 glass-card-hover min-h-[195px] sm:min-h-[215px] flex items-center">
                <div class="pointer-events-none absolute inset-0">
                    <div class="absolute -left-6 top-1/2 -translate-y-1/2 h-52 w-52 rounded-full bg-[#FF6A00]/12 blur-2xl"></div>
                    <svg class="absolute inset-0 h-full w-full" viewBox="0 0 600 220" preserveAspectRatio="none" fill="none">
                        <polygon points="0,0 285,0 245,220 0,220" fill="url(#mlLeftPanel)" opacity="0.55"/>
                        <path d="M285 0L245 220" stroke="url(#mlEdge)" stroke-width="1.8" opacity="0.65"/>
                        <path d="M34 32L66 78L52 84L86 132" stroke="#FF6A00" stroke-width="2" opacity="0.5"/>
                        <path d="M225 22L196 64L210 70L184 114" stroke="#FFC107" stroke-width="1.8" opacity="0.45"/>
                        <polygon points="18,176 52,152 38,196" fill="#E50914" opacity="0.5"/>
                        <polygon points="222,184 252,168 238,202" fill="#FFC107" opacity="0.4"/>
                        <defs>
                            <linearGradient id="mlLeftPanel" x1="0" y1="0" x2="285" y2="220" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#9A3412" stop-opacity="0.7"/>
                                <stop offset="1" stop-color="#1A1A1A" stop-opacity="0.35"/>
                            </linearGradient>
                            <linearGradient id="mlEdge" x1="285" y1="0" x2="245" y2="220" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#FFC107" stop-opacity="0.9"/>
                                <stop offset="0.5" stop-color="#FF6A00" stop-opacity="0.85"/>
                                <stop offset="1" stop-color="#E50914" stop-opacity="0.25"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>

                <div class="relative z-10 flex w-full items-center justify-between gap-4 sm:gap-6">
                    <div class="shrink-0 w-28 sm:w-36 md:w-40 flex flex-col items-center justify-center">
                        <svg class="h-28 sm:h-32 w-auto drop-shadow-[0_0_24px_rgba(255,193,7,0.55)] group-hover:scale-105 transition-transform duration-300" viewBox="0 0 180 150" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M48 48L14 34L26 56L10 58L28 74L18 82L46 84Z" fill="url(#goldWingGrad)" stroke="#FFFFFF" stroke-width="1.2" stroke-linejoin="round"/>
                            <path d="M132 48L166 34L154 56L170 58L152 74L162 82L134 84Z" fill="url(#goldWingGrad)" stroke="#FFFFFF" stroke-width="1.2" stroke-linejoin="round"/>
                            <path d="M68 24L78 10L90 22L102 10L112 24Z" fill="url(#goldWingGrad)"/>
                            <path d="M90 20L138 38V78C138 108 116 129 90 138C64 129 42 108 42 78V38L90 20Z" fill="url(#mlShieldBg)" stroke="url(#goldWingGrad)" stroke-width="4"/>
                            <path d="M90 30L128 45V77C128 101 110 118 90 126C70 118 52 101 52 77V45L90 30Z" fill="#1A1A1A" stroke="#FF6A00" stroke-width="1.5" opacity="0.95"/>
                            <path d="M62 52L76 72L90 46L104 72L118 52V94H106V74L90 96L74 74V94H62V52Z" fill="url(#goldWingGrad)"/>
                            <polygon points="90,99 98,109 90,119 82,109" fill="#E50914" stroke="#FFFFFF" stroke-width="1.2"/>
                            <defs>
                                <linearGradient id="mlShieldBg" x1="42" y1="20" x2="138" y2="138" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#991B1B"/>
                                    <stop offset="1" stop-color="#1A1A1A"/>
                                </linearGradient>
                                <linearGradient id="goldWingGrad" x1="15" y1="15" x2="165" y2="125" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#FFC107"/>
                                    <stop offset="0.55" stop-color="#FF6A00"/>
                                    <stop offset="1" stop-color="#E50914"/>
                                </linearGradient>
                            </defs>
                        </svg>
                        <span class="mt-0.5 text-[10px] sm:text-[11px] font-extrabold tracking-[0.24em] text-[#FFC107] uppercase drop-shadow-[0_0_8px_rgba(255,193,7,0.6)]">Bang Bang</span>
                    </div>

                    <div class="flex-1 text-center sm:text-left">
                        <h3 class="font-display italic font-black text-[1.65rem] xs:text-3xl sm:text-4xl lg:text-[2.35rem] tracking-wide text-white uppercase leading-none drop-shadow-[0_4px_14px_rgba(255,106,0,0.55)]">
                            MOBILE LEGENDS
                        </h3>
                        <p class="mt-2 text-xs sm:text-sm text-zinc-200/90 leading-relaxed">
                            Buktikan Strategi Terbaikmu di Land of Dawn!
                        </p>
                        <div class="mt-4">
                            <a href="{{ auth()->check() ? route('dashboard') : route('register', ['category' => 'ml']) }}" class="inline-flex items-center justify-center gap-2 rounded-xl neon-btn px-4 sm:px-5 py-2.5 text-xs sm:text-sm font-bold text-white cursor-pointer w-full sm:w-auto min-h-[42px]">
                                <span>Daftar Sekarang</span>
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
