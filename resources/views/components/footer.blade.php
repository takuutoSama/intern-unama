<footer class="mt-auto border-t border-[#FF6A00]/25 bg-[#120e0e]/95 backdrop-blur-lg">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-6">
            {{-- Left: UNAMA Brand --}}
            <div class="flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#E50914]/25 border border-[#FF6A00]/45">
                    <svg class="h-5 w-5 text-[#FFC107]" viewBox="0 0 36 36" fill="none">
                        <path d="M5 27V9L12 19L18 9L24 19L31 9V27" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <div class="font-display text-lg font-extrabold tracking-wider text-white leading-none">UNAMA</div>
                    <div class="text-[10px] font-medium tracking-[0.14em] text-orange-200/75 uppercase mt-0.5">Universitas Dinamika Bangsa</div>
                </div>
            </div>

            {{-- Center: Slogan --}}
            <div class="text-center">
                <div class="flex items-center justify-center gap-3">
                    <span class="hidden sm:block h-px w-10 bg-[#FF6A00]/45"></span>
                    <span class="text-xs sm:text-sm font-extrabold tracking-[0.35em] text-white uppercase">INTERN UNAMA 2026</span>
                    <span class="hidden sm:block h-px w-10 bg-[#FF6A00]/45"></span>
                </div>
                <p class="mt-1.5 text-[10px] sm:text-xs font-semibold tracking-[0.22em] text-orange-200/80 uppercase">
                    Sportivitas <span class="mx-1.5 text-[#FFC107]">•</span> Kebersamaan <span class="mx-1.5 text-[#FFC107]">•</span> Prestasi
                </p>
            </div>

            {{-- Right: Highlighted CTA Banner --}}
            <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="w-full sm:w-auto flex items-center justify-center sm:justify-start gap-3.5 rounded-2xl bg-gradient-to-r from-[#b91c1c] via-[#E50914] to-[#ea580c] border border-[#FF6A00]/40 px-5 py-3 text-left shadow-[0_6px_20px_rgba(229,9,20,0.3)] hover:brightness-110 transition cursor-pointer">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-black/25 text-xl">
                    🏆
                </span>
                <div>
                    <div class="text-xs sm:text-sm font-extrabold text-white leading-tight">Jangan Lewatkan Keseruannya!</div>
                    <div class="text-[11px] sm:text-xs text-zinc-100/90 mt-0.5">Daftarkan Tim Kamu Sekarang Juga!</div>
                </div>
            </a>
        </div>
    </div>
</footer>
