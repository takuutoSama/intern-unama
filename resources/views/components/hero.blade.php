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
                <div class="mt-6 sm:mt-7 flex flex-col sm:flex-row flex-wrap items-center sm:items-start justify-center lg:justify-start gap-4 sm:gap-6">
                    <div class="flex items-start gap-3 text-left">
                        <div class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#1A1A1A] border border-[#FF6A00]/45 text-[#FFC107] shadow-[0_0_14px_rgba(255,106,0,0.3)]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-[11px] font-medium text-orange-200/75">Tanggal Pelaksanaan</div>
                            <div class="mt-0.5 space-y-0.5 text-xs sm:text-sm font-bold text-white leading-snug">
                                <div>Futsal 8-9 Januari 2027</div>
                                <div class="text-[#FFC107]">Mobile Legend 15-16 Januari 2027</div>
                            </div>
                        </div>
                    </div>

                    <div class="hidden sm:block h-11 w-px bg-[#FF6A00]/35"></div>

                    <div class="flex items-start gap-3 text-left">
                        <div class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#1A1A1A] border border-[#FF6A00]/45 text-[#FFC107] shadow-[0_0_14px_rgba(255,106,0,0.3)]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-[11px] font-medium text-orange-200/75">Lokasi</div>
                            <div class="mt-0.5 space-y-0.5 text-xs sm:text-sm font-bold text-white leading-snug">
                                <div>Futsal: De Centro Futsal</div>
                                <div class="text-[#FFC107]">ML: Broyat / Teanol Beringin / Bloom</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Hero Image --}}
            <div class="lg:col-span-6 relative flex justify-center lg:justify-end">
                <div class="relative mx-auto lg:mx-0 w-full max-w-[360px] aspect-[1132/1600] rounded-2xl overflow-hidden border border-[#FF6A00]/40 bg-[#1A1A1A] shadow-[0_20px_60px_-15px_rgba(229,9,20,0.45)]"
                     style="max-width: 360px; aspect-ratio: 1132 / 1600;">
                    <img src="{{ asset('images/poster.jpg') }}"
                         alt="Poster UNAMA Intern League - Campus Hype Clash"
                         class="h-full w-full object-cover object-center">
                    <div class="pointer-events-none absolute inset-0 rounded-2xl ring-1 ring-inset ring-[#FF6A00]/25 bg-gradient-to-t from-[#120d0d]/25 via-transparent to-transparent"></div>
                </div>
            </div>
        </div>
    </div>
</section>