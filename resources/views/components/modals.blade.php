@props(['announcements', 'schedules', 'leaderboards', 'brackets'])

{{-- 1. Team Registration Modal --}}
<div id="register-modal" class="app-modal hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="register-modal-title">
    <div class="glass-card w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl p-5 sm:p-6 relative">
        <button type="button" onclick="closeModal('register-modal')" aria-label="Tutup modal" class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-xl bg-[#1A1A1A] border border-[#FF6A00]/30 text-orange-100 hover:bg-purple-800/70 transition cursor-pointer">
            ✕
        </button>

        <div class="pr-10">
            <span class="inline-block rounded-md bg-[#E50914]/25 border border-[#FFC107]/40 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-orange-100">Pendaftaran Resmi</span>
            <h3 id="register-modal-title" class="mt-2 font-display text-2xl sm:text-3xl font-extrabold uppercase tracking-wide text-white">Daftar Tim Turnamen</h3>
            <p class="mt-1 text-xs sm:text-sm text-orange-100/80">Khusus mahasiswa aktif Universitas Dinamika Bangsa (UNAMA).</p>
        </div>

        <form action="{{ route('tournaments.register') }}" method="POST" class="mt-5 space-y-4">
            @csrf
            <div>
                <label for="reg-category" class="block text-xs font-semibold uppercase tracking-wider text-orange-100 mb-1.5">Kategori Turnamen</label>
                <select id="reg-category" name="category" class="w-full rounded-xl border border-[#FF6A00]/35 bg-[#1A1A1A] px-3.5 py-2.5 text-sm text-white focus:border-[#FF6A00] focus:outline-none">
                    <option value="futsal">⚽ Futsal (Putra / Antar Prodi)</option>
                    <option value="mlbb">⚔️ Mobile Legends: Bang Bang (5v5)</option>
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="reg-team" class="block text-xs font-semibold uppercase tracking-wider text-orange-100 mb-1.5">Nama Tim</label>
                    <input id="reg-team" name="team_name" type="text" required value="{{ old('team_name') }}" placeholder="Contoh: FTI FC" class="w-full rounded-xl border border-[#FF6A00]/35 bg-[#1A1A1A] px-3.5 py-2.5 text-sm text-white placeholder-purple-300/40 focus:border-[#FF6A00] focus:outline-none">
                </div>
                <div>
                    <label for="reg-dept" class="block text-xs font-semibold uppercase tracking-wider text-orange-100 mb-1.5">Program Studi / Fakultas</label>
                    <input id="reg-dept" name="department" type="text" required value="{{ old('department') }}" placeholder="Contoh: Teknik Informatika" class="w-full rounded-xl border border-[#FF6A00]/35 bg-[#1A1A1A] px-3.5 py-2.5 text-sm text-white placeholder-purple-300/40 focus:border-[#FF6A00] focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="reg-captain" class="block text-xs font-semibold uppercase tracking-wider text-orange-100 mb-1.5">Nama Kapten</label>
                    <input id="reg-captain" name="captain_name" type="text" required value="{{ old('captain_name') }}" placeholder="Nama lengkap kapten" class="w-full rounded-xl border border-[#FF6A00]/35 bg-[#1A1A1A] px-3.5 py-2.5 text-sm text-white placeholder-purple-300/40 focus:border-[#FF6A00] focus:outline-none">
                </div>
                <div>
                    <label for="reg-wa" class="block text-xs font-semibold uppercase tracking-wider text-orange-100 mb-1.5">No. WhatsApp Aktif</label>
                    <input id="reg-wa" name="whatsapp" type="tel" required value="{{ old('whatsapp') }}" placeholder="08xxxxxxxxxx" class="w-full rounded-xl border border-[#FF6A00]/35 bg-[#1A1A1A] px-3.5 py-2.5 text-sm text-white placeholder-purple-300/40 focus:border-[#FF6A00] focus:outline-none">
                </div>
            </div>

            <div>
                <label for="reg-roster" class="block text-xs font-semibold uppercase tracking-wider text-orange-100 mb-1.5">Daftar Anggota Tim & NIM</label>
                <textarea id="reg-roster" name="roster" rows="3" required placeholder="Tuliskan nama anggota & NIM (pisahkan dengan baris baru)" class="w-full rounded-xl border border-[#FF6A00]/35 bg-[#1A1A1A] px-3.5 py-2.5 text-sm text-white placeholder-purple-300/40 focus:border-[#FF6A00] focus:outline-none">{{ old('roster') }}</textarea>
            </div>

            <button type="submit" class="w-full rounded-xl neon-btn py-3 text-sm font-bold text-white cursor-pointer">
                Kirim Pendaftaran Tim →
            </button>
        </form>
    </div>
</div>

{{-- 2. Bracket Modal --}}
<div id="bracket-modal" class="app-modal hidden fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/80 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="bracket-modal-title">
    <div class="glass-card w-full max-w-5xl max-h-[92vh] overflow-y-auto rounded-2xl p-4 sm:p-6 relative">
        <button type="button" onclick="closeModal('bracket-modal')" aria-label="Tutup modal" class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-xl bg-[#1A1A1A] border border-white/15 text-zinc-300 hover:bg-[#E50914]/30 hover:text-white transition cursor-pointer">
            ✕
        </button>

        <div class="pr-10">
            <span class="inline-block rounded-md bg-[#E50914]/20 border border-[#FF6A00]/35 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#FFC107]">Tournament Tree</span>
            <h3 id="bracket-modal-title" class="mt-1.5 font-display text-2xl sm:text-3xl font-extrabold uppercase text-white">Bracket Turnamen</h3>
            <p class="text-xs sm:text-sm text-zinc-400 mt-0.5">Bagan 8 Besar menuju Grand Final INTERN UNAMA.</p>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-2 rounded-xl bg-[#120e0e] p-1 border border-white/10 max-w-md">
            <button type="button" id="br-tab-futsal" onclick="switchBracket('futsal')" class="rounded-lg py-2 px-3 text-xs sm:text-sm font-bold text-white bg-gradient-to-r from-[#E50914] to-[#FF6A00] shadow-[0_0_12px_rgba(229,9,20,0.4)] cursor-pointer transition">⚽ Futsal</button>
            <button type="button" id="br-tab-mlbb" onclick="switchBracket('mlbb')" class="rounded-lg py-2 px-3 text-xs sm:text-sm font-semibold text-zinc-300 hover:text-white cursor-pointer transition">⚔️ Mobile Legends</button>
        </div>

        @foreach (['futsal', 'mlbb'] as $cat)
            <div id="br-{{ $cat }}" class="{{ $cat === 'mlbb' ? 'hidden' : '' }} mt-6">
                @if (empty($brackets[$cat]['quarterfinals']) && empty($brackets[$cat]['semifinals']) && empty($brackets[$cat]['final']))
                    <div class="rounded-2xl border border-dashed border-[#FF6A00]/35 bg-[#1A1A1A]/70 px-6 py-12 text-center">
                        <div class="mx-auto mb-2 flex h-11 w-11 items-center justify-center rounded-xl bg-[#E50914]/15 border border-[#FF6A00]/30 text-lg">
                            🏆
                        </div>
                        <p class="text-sm font-bold text-white">Bagan Pertandingan Belum Tersedia</p>
                        <p class="mt-1 text-xs text-zinc-400">
                            {{ $cat === 'mlbb'
                                ? 'Mobile Legends menggunakan sistem eliminasi langsung. Bagan pertandingan akan ditampilkan setelah Technical Meeting.'
                                : 'Babak gugur Futsal (setelah fase grup sistem poin) akan ditampilkan setelah Technical Meeting & pengundian grup selesai.' }}
                        </p>
                    </div>
                @else
                    {{-- 3-Column Tournament Tree on lg+, Clean Stacked Rounds on Mobile/Tablet --}}
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-4 items-stretch">
                        {{-- Round 1: Quarterfinals (8 Besar) --}}
                        <div class="lg:col-span-4 flex flex-col justify-between space-y-3">
                            <div class="flex items-center justify-between border-b border-white/10 pb-2">
                                <span class="text-xs font-extrabold uppercase tracking-wider text-[#FFC107]">8 Besar (Quarterfinal)</span>
                                <span class="text-[11px] text-zinc-400">4 Match</span>
                            </div>

                            <div class="space-y-3">
                                @forelse ($brackets[$cat]['quarterfinals'] ?? [] as $match)
                                    <div class="rounded-xl border border-white/10 bg-[#141416] p-3 space-y-1.5 relative">
                                        <div class="flex items-center justify-between text-[10px] font-semibold uppercase tracking-wider text-zinc-400">
                                            <span class="text-[#FF6A00]">{{ $match['code'] }}</span>
                                            <span>{{ $match['time'] }}</span>
                                        </div>
                                        <div class="flex items-center justify-between rounded-lg px-2.5 py-1.5 text-xs sm:text-sm {{ $match['winner'] === 'A' ? 'bg-[#E50914]/15 border border-[#FF6A00]/30 text-white font-bold' : 'bg-[#0d0d0f] text-zinc-400' }}">
                                            <div class="flex items-center gap-2 min-w-0">
                                                <span class="text-[10px] font-bold text-[#FFC107] shrink-0">{{ $match['seedA'] }}</span>
                                                <span class="truncate">{{ $match['teamA'] }}</span>
                                            </div>
                                            <span class="ml-2 shrink-0 rounded px-1.5 py-0.5 text-xs font-extrabold {{ $match['winner'] === 'A' ? 'bg-[#E50914] text-white' : 'bg-white/5 text-zinc-400' }}">{{ $match['scoreA'] }}</span>
                                        </div>
                                        <div class="flex items-center justify-between rounded-lg px-2.5 py-1.5 text-xs sm:text-sm {{ $match['winner'] === 'B' ? 'bg-[#E50914]/15 border border-[#FF6A00]/30 text-white font-bold' : 'bg-[#0d0d0f] text-zinc-400' }}">
                                            <div class="flex items-center gap-2 min-w-0">
                                                <span class="text-[10px] font-bold text-zinc-500 shrink-0">{{ $match['seedB'] }}</span>
                                                <span class="truncate">{{ $match['teamB'] }}</span>
                                            </div>
                                            <span class="ml-2 shrink-0 rounded px-1.5 py-0.5 text-xs font-extrabold {{ $match['winner'] === 'B' ? 'bg-[#E50914] text-white' : 'bg-white/5 text-zinc-400' }}">{{ $match['scoreB'] }}</span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="rounded-xl border border-dashed border-white/10 bg-[#141416]/70 p-4 text-center text-xs text-zinc-400">
                                        Jadwal 8 Besar belum tersedia.
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        {{-- Connector Arrows (Desktop) --}}
                        <div class="hidden lg:flex lg:col-span-1 flex-col justify-around py-10 items-center text-[#FF6A00]/50">
                            <div class="h-24 w-full border-y-2 border-r-2 border-[#FF6A00]/30 rounded-r-xl"></div>
                            <div class="h-24 w-full border-y-2 border-r-2 border-[#FF6A00]/30 rounded-r-xl"></div>
                        </div>

                        {{-- Round 2: Semifinals (4 Besar) --}}
                        <div class="lg:col-span-3 flex flex-col justify-between">
                            <div class="flex items-center justify-between border-b border-white/10 pb-2 mb-3 lg:mb-0">
                                <span class="text-xs font-extrabold uppercase tracking-wider text-[#FFC107]">Semifinal</span>
                                <span class="text-[11px] text-zinc-400">2 Match</span>
                            </div>

                            <div class="flex-1 flex flex-col justify-around gap-4">
                                @forelse ($brackets[$cat]['semifinals'] ?? [] as $match)
                                    <div class="rounded-xl border border-[#FF6A00]/30 bg-[#161414] p-3.5 space-y-2 shadow-[0_6px_20px_rgba(0,0,0,0.4)]">
                                        <div class="flex items-center justify-between text-[10px] font-semibold uppercase tracking-wider text-zinc-400">
                                            <span class="text-[#FFC107]">{{ $match['code'] }}</span>
                                            <span>{{ $match['time'] }}</span>
                                        </div>
                                        <div class="flex items-center justify-between rounded-lg px-2.5 py-2 text-xs sm:text-sm {{ $match['winner'] === 'A' ? 'bg-[#E50914]/20 border border-[#FF6A00]/40 text-white font-bold' : 'bg-[#0d0d0f] text-zinc-400' }}">
                                            <div class="flex items-center gap-2 min-w-0">
                                                <span class="text-[10px] font-bold text-[#FFC107] shrink-0">{{ $match['seedA'] }}</span>
                                                <span class="truncate">{{ $match['teamA'] }}</span>
                                            </div>
                                            <span class="ml-2 shrink-0 rounded px-2 py-0.5 text-xs font-extrabold {{ $match['winner'] === 'A' ? 'bg-[#E50914] text-white' : 'bg-white/5 text-zinc-400' }}">{{ $match['scoreA'] }}</span>
                                        </div>
                                        <div class="flex items-center justify-between rounded-lg px-2.5 py-2 text-xs sm:text-sm {{ $match['winner'] === 'B' ? 'bg-[#E50914]/20 border border-[#FF6A00]/40 text-white font-bold' : 'bg-[#0d0d0f] text-zinc-400' }}">
                                            <div class="flex items-center gap-2 min-w-0">
                                                <span class="text-[10px] font-bold text-zinc-500 shrink-0">{{ $match['seedB'] }}</span>
                                                <span class="truncate">{{ $match['teamB'] }}</span>
                                            </div>
                                            <span class="ml-2 shrink-0 rounded px-2 py-0.5 text-xs font-extrabold {{ $match['winner'] === 'B' ? 'bg-[#E50914] text-white' : 'bg-white/5 text-zinc-400' }}">{{ $match['scoreB'] }}</span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="rounded-xl border border-dashed border-white/10 bg-[#161414]/70 p-4 text-center text-xs text-zinc-400">
                                        Jadwal Semifinal belum tersedia.
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        {{-- Connector to Grand Final (Desktop) --}}
                        <div class="hidden lg:flex lg:col-span-1 items-center justify-center py-16">
                            <div class="h-44 w-full border-y-2 border-r-2 border-[#FFC107]/40 rounded-r-xl relative">
                                <span class="absolute -right-2 top-1/2 -translate-y-1/2 h-3 w-3 rounded-full bg-[#FFC107] shadow-[0_0_10px_#FFC107]"></span>
                            </div>
                        </div>

                        {{-- Round 3: Grand Final --}}
                        <div class="lg:col-span-3 flex flex-col justify-between">
                            @if (!empty($brackets[$cat]['final']))
                                <div class="flex items-center justify-between border-b border-white/10 pb-2 mb-3 lg:mb-0">
                                    <span class="text-xs font-extrabold uppercase tracking-wider text-[#FFC107]">🏆 Grand Final</span>
                                    <span class="rounded bg-[#E50914]/25 px-2 py-0.5 text-[10px] font-bold text-[#FFC107]">{{ $brackets[$cat]['final']['format'] ?? 'TBD' }}</span>
                                </div>

                                <div class="flex-1 flex flex-col justify-center">
                                    <div class="rounded-2xl border border-[#FFC107]/45 bg-gradient-to-br from-[#2a1212] via-[#1a1212] to-[#120e0e] p-4 space-y-3 shadow-[0_12px_32px_rgba(229,9,20,0.28)]">
                                        <div class="flex items-center justify-between text-[11px] font-bold text-[#FFC107]">
                                            <span>{{ $brackets[$cat]['final']['code'] ?? 'GRAND FINAL' }}</span>
                                            <span class="text-zinc-300">{{ $brackets[$cat]['final']['time'] ?? 'Coming Soon' }}</span>
                                        </div>

                                        <div class="rounded-xl border border-white/10 bg-[#120e0e] px-3 py-2.5 flex items-center justify-between text-sm font-bold text-white">
                                            <div class="flex items-center gap-2 min-w-0">
                                                <span class="text-[11px] text-[#FFC107]">{{ $brackets[$cat]['final']['seedA'] ?? '-' }}</span>
                                                <span class="truncate">{{ $brackets[$cat]['final']['teamA'] ?? 'TBD' }}</span>
                                            </div>
                                            <span class="rounded bg-[#E50914]/30 border border-[#FF6A00]/40 px-2 py-0.5 text-[11px] text-[#FFC107]">{{ $brackets[$cat]['final']['scoreA'] ?? 'VS' }}</span>
                                        </div>

                                        <div class="flex items-center justify-center gap-2 text-[10px] font-black tracking-widest text-[#FF6A00] uppercase">
                                            <span class="h-px flex-1 bg-white/10"></span>
                                            <span>VS</span>
                                            <span class="h-px flex-1 bg-white/10"></span>
                                        </div>

                                        <div class="rounded-xl border border-white/10 bg-[#120e0e] px-3 py-2.5 flex items-center justify-between text-sm font-bold text-white">
                                            <div class="flex items-center gap-2 min-w-0">
                                                <span class="text-[11px] text-[#FFC107]">{{ $brackets[$cat]['final']['seedB'] ?? '-' }}</span>
                                                <span class="truncate">{{ $brackets[$cat]['final']['teamB'] ?? 'TBD' }}</span>
                                            </div>
                                            <span class="rounded bg-white/10 px-2 py-0.5 text-[11px] text-zinc-200">{{ $brackets[$cat]['final']['scoreB'] ?? 'TBD' }}</span>
                                        </div>

                                        <div class="rounded-xl border border-dashed border-[#FFC107]/35 bg-[#FFC107]/5 p-2.5 text-center">
                                            <div class="text-[10px] font-bold uppercase tracking-widest text-[#FFC107]">🏆 Juara INTERN UNAMA 2026</div>
                                            <div class="mt-0.5 text-xs font-semibold text-zinc-400">Menunggu Pemenang Final</div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="flex h-full items-center justify-center rounded-xl border border-dashed border-[#FF6A00]/30 bg-[#1A1A1A]/60 p-6 text-center text-xs text-orange-200/70">
                                    Bagan pertandingan akan ditampilkan setelah Technical Meeting.
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>

{{-- 3. Informasi Penting Modal --}}
<div id="info-modal" class="app-modal hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="info-modal-title">
    <div class="glass-card w-full max-w-xl max-h-[90vh] overflow-y-auto rounded-2xl p-5 sm:p-6 relative">
        <button type="button" onclick="closeModal('info-modal')" aria-label="Tutup modal" class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-xl bg-[#1A1A1A] border border-[#FF6A00]/30 text-orange-100 hover:bg-purple-800/70 transition cursor-pointer">
            ✕
        </button>

        <h3 id="info-modal-title" class="font-display text-2xl sm:text-3xl font-extrabold uppercase text-white pr-10">Informasi Penting</h3>
        <div class="mt-4 space-y-3.5">
            @foreach ($announcements as $index => $item)
                <div id="info-item-{{ $index }}" class="info-detail-card rounded-xl border border-[#FF6A00]/25 bg-[#1A1A1A]/90 p-4">
                    <div class="flex items-center gap-3">
                        <span class="rounded-lg bg-[#E50914] px-2.5 py-1 text-xs font-extrabold text-white">{{ $item['day'] }} {{ $item['month'] }}</span>
                        <h4 class="text-sm sm:text-base font-bold text-white">{{ $item['title'] }}</h4>
                    </div>
                    <p class="mt-2.5 text-xs sm:text-sm text-purple-100/85 leading-relaxed">{{ $item['summary'] }}</p>
                    <p class="mt-1.5 text-xs text-orange-200/80 leading-relaxed">{{ $item['details'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- 4. Detail Jadwal Modal --}}
<div id="schedule-modal" class="app-modal hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="schedule-modal-title">
    <div class="glass-card w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl p-5 sm:p-6 relative">
        <button type="button" onclick="closeModal('schedule-modal')" aria-label="Tutup modal" class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-xl bg-[#1A1A1A] border border-[#FF6A00]/30 text-orange-100 hover:bg-purple-800/70 transition cursor-pointer">
            ✕
        </button>

        <h3 id="schedule-modal-title" class="font-display text-2xl sm:text-3xl font-extrabold uppercase text-white pr-10">Detail Jadwal Turnamen</h3>
        <div class="mt-4 space-y-3.5">
            @foreach ($schedules as $schedule)
                <div class="rounded-xl border border-[#FF6A00]/25 bg-[#1A1A1A]/90 p-4">
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="text-sm sm:text-base font-bold text-white">{{ $schedule['title'] }}</h4>
                        <span class="rounded-full bg-[#E50914]/40 border border-[#FFC107]/40 px-2.5 py-0.5 text-[11px] font-semibold text-orange-100">{{ $schedule['date'] }}</span>
                    </div>
                    <p class="mt-2 text-xs sm:text-sm text-orange-100/80 leading-relaxed">{{ $schedule['note'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- 5. Full Leaderboard Modal --}}
<div id="leaderboard-modal" class="app-modal hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="lb-modal-title">
    <div class="glass-card w-full max-w-xl max-h-[90vh] overflow-y-auto rounded-2xl p-5 sm:p-6 relative">
        <button type="button" onclick="closeModal('leaderboard-modal')" aria-label="Tutup modal" class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-xl bg-[#1A1A1A] border border-[#FF6A00]/30 text-orange-100 hover:bg-purple-800/70 transition cursor-pointer">
            ✕
        </button>

        <h3 id="lb-modal-title" class="font-display text-2xl sm:text-3xl font-extrabold uppercase text-white pr-10">Klasemen Grup &amp; Format</h3>
        <div class="mt-4 space-y-5">
            {{-- Futsal: Sistem Poin per Grup --}}
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <h4 class="text-sm font-bold text-orange-100">⚽ Futsal — Klasemen Grup (Sistem Poin)</h4>
                    <span class="rounded-md bg-[#FF6A00]/15 border border-[#FF6A00]/30 px-2 py-0.5 text-[10px] font-bold uppercase text-[#FFC107]">Dibagi Beberapa Grup</span>
                </div>

                <div class="grid grid-cols-1 gap-3.5">
                    @forelse ($leaderboards['futsal'] ?? [] as $groupName => $rows)
                        <div class="overflow-x-auto rounded-xl border border-[#FF6A00]/25 bg-[#1A1A1A]/80">
                            <div class="flex items-center justify-between border-b border-[#FF6A00]/20 bg-[#120e0e]/80 px-3 py-2">
                                <span class="text-xs font-extrabold uppercase tracking-wider text-[#FFC107]">{{ $groupName }}</span>
                                <span class="text-[11px] text-zinc-400">Sistem Poin</span>
                            </div>
                            <table class="w-full text-left text-xs sm:text-sm">
                                <thead class="border-b border-[#FF6A00]/20 text-[11px] uppercase text-orange-200/80">
                                    <tr>
                                        <th class="px-3 py-2">#</th>
                                        <th class="px-3 py-2">Tim</th>
                                        <th class="px-3 py-2 hidden sm:table-cell">Prodi</th>
                                        <th class="px-3 py-2 text-center">Main</th>
                                        <th class="px-3 py-2 text-right">Poin</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#FF6A00]/15">
                                    @forelse ($rows as $row)
                                        <tr>
                                            <td class="px-3 py-2 font-bold text-white">{{ $row['rank'] }}</td>
                                            <td class="px-3 py-2 font-semibold text-slate-100">{{ $row['team'] }}</td>
                                            <td class="px-3 py-2 text-zinc-300 hidden sm:table-cell">{{ $row['prodi'] }}</td>
                                            <td class="px-3 py-2 text-center text-slate-300">{{ $row['played'] }}</td>
                                            <td class="px-3 py-2 text-right font-extrabold text-[#FFC107]">{{ $row['points'] }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-3 py-4 text-center text-xs text-orange-200/60">
                                                Belum ada data klasemen {{ $groupName }}.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @empty
                        <div class="rounded-xl border border-dashed border-[#FF6A00]/25 bg-[#1A1A1A]/60 px-4 py-6 text-center text-xs text-orange-200/60">
                            Pembagian grup dan klasemen poin Futsal akan ditampilkan setelah Technical Meeting.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Mobile Legends: Langsung Sistem Eliminasi --}}
            <div class="rounded-xl border border-[#FF6A00]/30 bg-[#141416] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h4 class="text-sm font-bold text-white">⚔️ Mobile Legends — Sistem Eliminasi Langsung</h4>
                    <p class="mt-1 text-xs text-zinc-300">
                        Kategori Mobile Legends tidak memakai sistem poin atau fase grup, melainkan langsung menggunakan sistem gugur (knockout).
                    </p>
                </div>
                <button type="button" onclick="closeModal('leaderboard-modal'); openModal('bracket-modal'); switchBracket('mlbb');" class="shrink-0 rounded-xl neon-btn px-4 py-2 text-xs font-bold text-white cursor-pointer">
                    Lihat Bracket ML →
                </button>
            </div>
        </div>
    </div>
</div>

{{-- 6. Auth Modal (Masuk / Daftar Akun) --}}
<div id="auth-modal" class="app-modal hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="auth-modal-title">
    <div class="glass-card w-full max-w-md max-h-[90vh] overflow-y-auto rounded-2xl p-5 sm:p-6 relative">
        <button type="button" onclick="closeModal('auth-modal')" aria-label="Tutup modal" class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-xl bg-[#1A1A1A] border border-[#FF6A00]/30 text-orange-100 hover:bg-purple-800/70 transition cursor-pointer">
            ✕
        </button>

        <h3 id="auth-modal-title" class="font-display text-2xl sm:text-3xl font-extrabold uppercase text-white pr-10">Portal Peserta</h3>
        <p class="mt-1 text-xs sm:text-sm text-orange-100/80">Masuk menggunakan NIM UNAMA untuk mengelola tim kamu.</p>

        <form onsubmit="event.preventDefault(); closeModal('auth-modal'); alert('Fitur login peserta akan aktif saat pendaftaran dibuka!');" class="mt-5 space-y-4">
            <div>
                <label for="auth-nim" class="block text-xs font-semibold uppercase tracking-wider text-orange-100 mb-1.5">NIM / Email Kampus</label>
                <input id="auth-nim" type="text" required placeholder="Contoh: 8020220001" class="w-full rounded-xl border border-[#FF6A00]/35 bg-[#1A1A1A] px-3.5 py-2.5 text-sm text-white placeholder-purple-300/40 focus:border-[#FF6A00] focus:outline-none">
            </div>
            <div>
                <label for="auth-pass" class="block text-xs font-semibold uppercase tracking-wider text-orange-100 mb-1.5">Kata Sandi</label>
                <input id="auth-pass" type="password" required placeholder="••••••••" class="w-full rounded-xl border border-[#FF6A00]/35 bg-[#1A1A1A] px-3.5 py-2.5 text-sm text-white placeholder-purple-300/40 focus:border-[#FF6A00] focus:outline-none">
            </div>
            <button type="submit" class="w-full rounded-xl neon-btn py-3 text-sm font-bold text-white cursor-pointer">
                Masuk ke Portal →
            </button>
            <p class="text-center text-xs text-zinc-300">
                Belum punya tim terdaftar?
                <button type="button" onclick="closeModal('auth-modal'); openRegisterModal('futsal')" class="font-bold text-[#FFC107] underline hover:text-white cursor-pointer">Daftarkan Tim Sekarang</button>
            </p>
        </form>
    </div>
</div>