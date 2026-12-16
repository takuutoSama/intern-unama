<section id="beranda" class="relative overflow-hidden border-b border-[#FF6A00]/20">
    {{-- Arena Spotlights & Ambient Glow --}}
    <div class="pointer-events-none absolute inset-0">
        <div class="absolute -top-24 left-1/4 h-72 w-72 sm:h-96 sm:w-96 rounded-full bg-[#E50914]/10 blur-[110px]"></div>
        <div class="absolute top-10 right-10 h-80 w-80 rounded-full bg-[#FF6A00]/10 blur-[120px]"></div>
        <div class="absolute inset-0 opacity-[0.03]" style="background-image: linear-gradient(to right, #ffffff 1px, transparent 1px), linear-gradient(to bottom, #ffffff 1px, transparent 1px); background-size: 48px 48px;"></div>
    </div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 sm:py-12 lg:py-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-8 lg:gap-6">
            {{-- Left Column: Event Title & Metadata --}}
            <div class="lg:col-span-6 text-center lg:text-left z-10">
                {{-- INTERN Badge --}}
                <div class="inline-block -skew-x-12 rounded-md bg-gradient-to-r from-[#E50914] to-[#FF6A00] px-5 sm:px-7 py-1 sm:py-1.5 shadow-[0_4px_16px_rgba(229,9,20,0.4)] mb-3 sm:mb-4">
                    <span class="block skew-x-12 text-xs sm:text-sm font-extrabold tracking-[0.28em] text-white uppercase">INTERN</span>
                </div>

                {{-- Main Headline --}}
                <h1 class="font-display italic font-black uppercase tracking-tight leading-[0.88]">
                    <span class="block text-[3.1rem] xs:text-[3.6rem] sm:text-[4.8rem] lg:text-[5.5rem] text-white drop-shadow-[0_6px_24px_rgba(0,0,0,0.85)]">
                        UNAMA
                    </span>
                    <span class="block text-[2.45rem] xs:text-[2.85rem] sm:text-[3.7rem] lg:text-[4.2rem] text-stroke-purple text-glow-purple mt-0.5">
                        TOURNAMENT
                    </span>
                </h1>

                {{-- Tagline --}}
                <p class="mt-4 sm:mt-5 text-sm sm:text-base lg:text-lg italic font-medium text-orange-100/90 max-w-md mx-auto lg:mx-0">
                    “Satu Kampus, Satu Semangat, Raih Kemenangan!”
                </p>

                {{-- Event Metadata --}}
                <div class="mt-6 sm:mt-7 flex flex-col xs:flex-row flex-wrap items-center justify-center lg:justify-start gap-4 sm:gap-7">
                    <div class="flex items-center gap-3 text-left">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#1A1A1A] border border-[#FF6A00]/45 text-[#FFC107] shadow-[0_0_14px_rgba(255,106,0,0.3)]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-[11px] font-medium text-orange-200/75">Tanggal Pelaksanaan</div>
                            <div class="text-sm sm:text-base font-bold text-white">Coming Soon</div>
                        </div>
                    </div>

                    <div class="hidden xs:block h-8 w-px bg-[#FF6A00]/35"></div>

                    <div class="flex items-center gap-3 text-left">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#1A1A1A] border border-[#FF6A00]/45 text-[#FFC107] shadow-[0_0_14px_rgba(255,106,0,0.3)]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-[11px] font-medium text-orange-200/75">Lokasi</div>
                            <div class="text-sm sm:text-base font-bold text-white">Universitas Dinamika Bangsa</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Split Arena Visual (Futsal vs Mobile Legends) --}}
            <div class="lg:col-span-6 relative">
                <div class="relative mx-auto max-w-xl lg:max-w-none h-[240px] sm:h-[310px] lg:h-[340px] rounded-2xl overflow-hidden border border-[#FF6A00]/40 bg-[#1A1A1A] shadow-[0_20px_60px_-15px_rgba(229,9,20,0.45)]">
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_20%,rgba(229,9,20,0.32),transparent_55%),radial-gradient(circle_at_75%_20%,rgba(255,106,0,0.3),transparent_55%)]"></div>

                    {{-- Left Half: Futsal Arena --}}
                    <div class="absolute inset-y-0 left-0 w-[53%] overflow-hidden" style="clip-path: polygon(0 0, 100% 0, 86% 100%, 0 100%);">
                        <div class="absolute inset-0 bg-gradient-to-br from-[#3b0a0a] via-[#1f1010] to-[#120d0d]"></div>
                        <div class="absolute top-3 left-6 flex gap-1.5 opacity-80">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#FFC107] shadow-[0_0_8px_#FFC107]"></span>
                            <span class="h-1.5 w-1.5 rounded-full bg-[#FFC107] shadow-[0_0_8px_#FFC107]"></span>
                            <span class="h-1.5 w-1.5 rounded-full bg-[#FFC107] shadow-[0_0_8px_#FFC107]"></span>
                        </div>
                        {{-- Futsal Player & Ball Vector Artwork --}}
                        <svg class="absolute bottom-0 right-2 sm:right-4 h-[88%] w-auto drop-shadow-[0_0_20px_rgba(255,106,0,0.5)]" viewBox="0 0 260 280" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M132 52C142 52 150 44 150 34C150 24 142 16 132 16C122 16 114 24 114 34C114 44 122 52 132 52Z" fill="url(#jerseyGrad)" stroke="#FFC107" stroke-width="2"/>
                            <path d="M104 72C108 60 120 56 135 58L165 68L192 92L178 106L156 88L148 134L176 184L162 238L142 234L152 186L124 150L92 188L58 214L46 196L84 166L108 118L92 98L64 118L52 102L90 72H104Z" fill="url(#jerseyGrad)" stroke="#FF6A00" stroke-width="2" stroke-linejoin="round"/>
                            <path d="M130 82L134 90L138 82L142 90" stroke="#FFC107" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="198" cy="222" r="28" fill="#1A1A1A" stroke="#FFFFFF" stroke-width="2.5"/>
                            <polygon points="198,205 211,215 206,230 190,230 185,215" fill="#FF6A00" stroke="#FFC107" stroke-width="1.5"/>
                            <path d="M198 194V205M211 215L224 210M206 230L215 244M190 230L180 244M185 215L172 210" stroke="#FFFFFF" stroke-width="1.6"/>
                            <path d="M148 228H166M156 240H170" stroke="#FFC107" stroke-width="2.5" stroke-linecap="round" opacity="0.85"/>
                            <defs>
                                <linearGradient id="jerseyGrad" x1="50" y1="20" x2="190" y2="240" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#E50914"/>
                                    <stop offset="1" stop-color="#450A0A"/>
                                </linearGradient>
                            </defs>
                        </svg>
                        <div class="absolute bottom-3 left-4 rounded-md bg-[#1A1A1A]/90 border border-[#FF6A00]/45 px-2.5 py-1 text-[10px] sm:text-xs font-bold tracking-wider text-white uppercase">
                            Futsal
                        </div>
                    </div>

                    {{-- Right Half: Mobile Legends / Esports Arena --}}
                    <div class="absolute inset-y-0 right-0 w-[53%] overflow-hidden" style="clip-path: polygon(14% 0, 100% 0, 100% 100%, 0 100%);">
                        <div class="absolute inset-0 bg-gradient-to-bl from-[#431407] via-[#1f100a] to-[#120d0d]"></div>
                        <div class="absolute right-6 top-8 h-36 w-36 rounded-full bg-[#FF6A00]/25 blur-2xl animate-pulse-slow"></div>
                        <svg class="absolute bottom-0 left-4 sm:left-6 h-[92%] w-auto drop-shadow-[0_0_24px_rgba(255,193,7,0.45)]" viewBox="0 0 260 290" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M126 24L142 42L166 28L158 54L184 56L164 76L176 96L146 94L130 110L116 92L92 94L104 72L86 52L114 50L126 24Z" fill="#7C2D12" stroke="#FFC107" stroke-width="2" stroke-linejoin="round"/>
                            <circle cx="134" cy="74" r="20" fill="#1A1A1A" stroke="#FF6A00" stroke-width="2"/>
                            <path d="M124 72L131 74L125 76Z" fill="#FFC107"/>
                            <path d="M144 72L137 74L143 76Z" fill="#FFC107"/>
                            <path d="M72 132L108 106L134 118L162 106L202 130L188 182L168 172L164 252H104L100 174L80 184L72 132Z" fill="url(#armorGrad)" stroke="#FF6A00" stroke-width="2" stroke-linejoin="round"/>
                            <polygon points="134,134 146,152 134,170 122,152" fill="#FFC107" stroke="#FFFFFF" stroke-width="1.5"/>
                            <path d="M198 112L232 62L218 134L198 112Z" fill="url(#bladeGrad)" opacity="0.95"/>
                            <path d="M58 148C42 122 52 92 74 78" stroke="#FFC107" stroke-width="3" stroke-linecap="round" opacity="0.8"/>
                            <defs>
                                <linearGradient id="armorGrad" x1="72" y1="106" x2="190" y2="252" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#E50914"/>
                                    <stop offset="1" stop-color="#1A1A1A"/>
                                </linearGradient>
                                <linearGradient id="bladeGrad" x1="198" y1="134" x2="232" y2="62" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#FF6A00"/>
                                    <stop offset="1" stop-color="#FFC107"/>
                                </linearGradient>
                            </defs>
                        </svg>
                        <div class="absolute bottom-3 right-4 rounded-md bg-[#1A1A1A]/90 border border-[#FFC107]/45 px-2.5 py-1 text-[10px] sm:text-xs font-bold tracking-wider text-[#FFC107] uppercase">
                            MLBB
                        </div>
                    </div>

                    {{-- Center Glowing Diagonal Lightning Divider --}}
                    <svg class="pointer-events-none absolute inset-0 h-full w-full lightning-glow" viewBox="0 0 400 300" preserveAspectRatio="none" fill="none">
                        <path d="M224 0L196 104L216 112L184 212L200 218L174 300" stroke="#FFFFFF" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M224 0L196 104L216 112L184 212L200 218L174 300" stroke="#FF6A00" stroke-width="10" stroke-linecap="round" stroke-linejoin="round" opacity="0.55"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>
