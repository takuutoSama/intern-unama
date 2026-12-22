@props(['announcements', 'schedules', 'leaderboards'])

<section id="informasi" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        {{-- Column 1: Informasi Penting --}}
        <div class="glass-card rounded-2xl p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 pb-4 border-b border-[#FF6A00]/25">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#E50914]/25 border border-[#FF6A00]/40 text-[#FFC107]">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                        </span>
                        <h2 class="text-base font-bold text-white">Informasi Penting</h2>
                    </div>
                    <button type="button" onclick="openInfoModal(0)" class="text-xs font-semibold text-[#FFC107] hover:text-[#FF6A00] transition cursor-pointer shrink-0">
                        Lihat Semua →
                    </button>
                </div>

                <div class="mt-4 space-y-3">
                    @foreach ($announcements as $index => $item)
                        <button type="button" onclick="openInfoModal({{ $index }})" class="w-full group flex items-center gap-3.5 rounded-xl border border-[#FF6A00]/20 bg-[#1A1A1A] p-3 text-left hover:border-[#FF6A00]/55 hover:bg-[#241616] transition cursor-pointer">
                            <div class="flex h-12 w-12 shrink-0 flex-col items-center justify-center rounded-xl bg-gradient-to-b from-[#E50914] to-[#b91c1c] border border-[#FF6A00]/50 shadow-md">
                                <span class="text-sm font-extrabold leading-none text-white">{{ $item['day'] }}</span>
                                <span class="text-[10px] font-semibold uppercase tracking-wider text-orange-100 mt-0.5">{{ $item['month'] }}</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs sm:text-sm font-semibold text-zinc-100 group-hover:text-white line-clamp-2 leading-snug">
                                    {{ $item['title'] }}
                                </p>
                            </div>
                            <svg class="h-4 w-4 shrink-0 text-[#FF6A00]/80 group-hover:translate-x-0.5 group-hover:text-[#FFC107] transition" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Column 2: Jadwal Turnamen --}}
        <div class="glass-card rounded-2xl p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 pb-4 border-b border-[#FF6A00]/25">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#E50914]/25 border border-[#FF6A00]/40 text-[#FFC107]">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </span>
                        <h2 class="text-base font-bold text-white">Jadwal Turnamen</h2>
                    </div>
                    <button type="button" onclick="openModal('schedule-modal')" class="text-xs font-semibold text-[#FFC107] hover:text-[#FF6A00] transition cursor-pointer shrink-0">
                        Lihat Detail →
                    </button>
                </div>

                <div class="mt-5 relative pl-8 space-y-6">
                    {{-- Vertical Connector Line --}}
                    <div class="absolute left-[13px] top-3 bottom-3 w-0.5 bg-gradient-to-b from-[#E50914] via-[#FF6A00]/75 to-[#FFC107]/25"></div>

                    @foreach ($schedules as $schedule)
                        <div class="relative">
                            @if ($schedule['status'] === 'completed')
                                <span class="absolute -left-8 top-0.5 flex h-7 w-7 items-center justify-center rounded-full bg-gradient-to-br from-[#E50914] to-[#FF6A00] border-2 border-[#FFC107]/70 text-white shadow-[0_0_12px_rgba(255,106,0,0.65)]">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                            @else
                                <span class="absolute -left-8 top-0.5 flex h-7 w-7 items-center justify-center rounded-full bg-[#1A1A1A] border-2 border-[#FF6A00] shadow-[0_0_14px_rgba(255,193,7,0.75)]">
                                    <span class="h-2.5 w-2.5 rounded-full bg-[#FFC107] animate-pulse"></span>
                                </span>
                            @endif

                            <div>
                                <h3 class="text-sm sm:text-base font-bold text-white leading-tight">{{ $schedule['title'] }}</h3>
                                <p class="mt-1 text-xs sm:text-sm font-medium text-orange-200/80">{{ $schedule['date'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Column 3: Leaderboard Sementara --}}
        <div id="leaderboard" class="glass-card rounded-2xl p-5 md:col-span-2 xl:col-span-1 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 pb-4 border-b border-[#FF6A00]/25">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#E50914]/25 border border-[#FF6A00]/40 text-[#FFC107]">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 5h-2V3H7v2H5c-1.1 0-2 .9-2 2v1c0 2.55 1.92 4.63 4.39 4.94.63 1.5 1.98 2.63 3.61 2.96V19H7v2h10v-2h-4v-3.1c1.63-.33 2.98-1.46 3.61-2.96C19.08 12.63 21 10.55 21 8V7c0-1.1-.9-2-2-2z"/></svg>
                        </span>
                        <h2 class="text-base font-bold text-white">Leaderboard Sementara</h2>
                    </div>
                    <button type="button" onclick="openModal('leaderboard-modal')" class="text-xs font-semibold text-[#FFC107] hover:text-[#FF6A00] transition cursor-pointer shrink-0">
                        Lihat Semua →
                    </button>
                </div>

                {{-- Category Switch Tabs --}}
                <div class="mt-4 grid grid-cols-2 gap-2 rounded-xl bg-[#120e0e] p-1 border border-[#FF6A00]/25">
                    <button type="button" id="tab-futsal" onclick="switchLeaderboard('futsal')" class="rounded-lg py-2 px-3 text-xs sm:text-sm font-bold text-white bg-gradient-to-r from-[#E50914] to-[#FF6A00] shadow-[0_0_14px_rgba(229,9,20,0.5)] transition cursor-pointer">
                        Futsal
                    </button>
                    <button type="button" id="tab-mlbb" onclick="switchLeaderboard('mlbb')" class="rounded-lg py-2 px-3 text-xs sm:text-sm font-semibold text-zinc-300 hover:text-white transition cursor-pointer">
                        Mobile Legends
                    </button>
                </div>

                {{-- Leaderboard / Format Content --}}
                <div class="mt-4 overflow-hidden">
                    {{-- Futsal: Sistem Poin & Dibagi Beberapa Grup --}}
                    <div id="lb-futsal" class="space-y-3">
                        <div class="flex items-center justify-between gap-2 text-[11px]">
                            <span class="rounded-md bg-[#FF6A00]/15 border border-[#FF6A00]/30 px-2 py-0.5 font-bold text-[#FFC107]">Sistem Poin • Fase Grup</span>
                        </div>

                        @php
                            $futsalGroups = $leaderboards['futsal'] ?? [];
                            $firstGroup = array_key_first($futsalGroups) ?? 'Grup A';
                        @endphp

                        @if (! empty($futsalGroups))
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($futsalGroups as $groupName => $rows)
                                    <button type="button"
                                            onclick="switchFutsalGroup('{{ \Illuminate\Support\Str::slug($groupName) }}')"
                                            data-group-tab="{{ \Illuminate\Support\Str::slug($groupName) }}"
                                            class="futsal-group-tab rounded-lg px-2.5 py-1 text-[11px] font-bold transition cursor-pointer {{ $groupName === $firstGroup ? 'bg-[#E50914] text-white' : 'bg-[#120e0e] border border-white/10 text-zinc-300 hover:text-white' }}">
                                        {{ $groupName }}
                                    </button>
                                @endforeach
                            </div>

                            @foreach ($futsalGroups as $groupName => $rows)
                                <div id="lb-futsal-group-{{ \Illuminate\Support\Str::slug($groupName) }}"
                                     class="futsal-group-panel {{ $groupName === $firstGroup ? '' : 'hidden' }}">
                                    <div class="grid grid-cols-12 px-2 pb-2 text-[11px] font-semibold uppercase tracking-wider text-orange-200/75 border-b border-[#FF6A00]/20">
                                        <div class="col-span-2">#</div>
                                        <div class="col-span-8">Tim ({{ $groupName }})</div>
                                        <div class="col-span-2 text-right">Poin</div>
                                    </div>

                                    <div class="divide-y divide-[#FF6A00]/15">
                                        @forelse (array_slice($rows, 0, 3) as $row)
                                            <div class="grid grid-cols-12 items-center px-2 py-2.5 text-sm hover:bg-[#FF6A00]/10 rounded-lg transition">
                                                <div class="col-span-2 flex items-center gap-1.5 font-bold text-white">
                                                    <span>{{ $row['rank'] }}</span>
                                                    @if ($row['rank'] === 1)
                                                        <span class="text-[#FFC107]" title="Peringkat 1">👑</span>
                                                    @elseif ($row['rank'] === 2)
                                                        <span class="text-zinc-300" title="Peringkat 2">🥈</span>
                                                    @else
                                                        <span class="text-[#FF6A00]" title="Peringkat 3">🥉</span>
                                                    @endif
                                                </div>
                                                <div class="col-span-8 font-semibold text-white truncate pr-2">{{ $row['team'] }}</div>
                                                <div class="col-span-2 text-right font-extrabold text-[#FFC107]">{{ $row['points'] }}</div>
                                            </div>
                                        @empty
                                            <div class="py-5 text-center text-xs text-zinc-400">
                                                Klasemen {{ $groupName }} akan tampil setelah pengundian grup &amp; laga dimulai.
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="rounded-xl border border-dashed border-[#FF6A00]/30 bg-[#120e0e]/70 p-4 text-center text-xs text-zinc-400">
                                Klasemen grup &amp; poin Futsal akan tampil setelah pengundian grup.
                            </div>
                        @endif
                    </div>

                    {{-- Mobile Legends: Sistem Eliminasi Langsung (Tanpa Sistem Poin) --}}
                    <div id="lb-mlbb" class="hidden">
                        <div class="rounded-xl border border-[#FF6A00]/30 bg-[#120e0e]/85 p-4 text-center space-y-2.5">
                            <div class="inline-flex items-center gap-1.5 rounded-full bg-[#E50914]/20 border border-[#FF6A00]/35 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#FFC107]">
                                ⚔️ Sistem Eliminasi Langsung
                            </div>
                            <p class="text-xs text-zinc-300 leading-relaxed">
                                Mobile Legends <span class="font-semibold text-white">tidak menggunakan sistem poin/klasemen</span>. Seluruh tim langsung bertanding pada bagan eliminasi (sistem gugur).
                            </p>
                            <button type="button" onclick="openModal('bracket-modal'); switchBracket('mlbb');" class="inline-flex items-center justify-center gap-1.5 rounded-xl neon-btn px-4 py-2 text-xs font-bold text-white cursor-pointer">
                                <span>Lihat Bracket Eliminasi ML</span>
                                <span aria-hidden="true">→</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
