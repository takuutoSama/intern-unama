@extends('layouts.app')

@section('title', 'Dasbor Admin Panitia — INTERN UNAMA 2026')

@section('content')
    <x-navbar />

    <main class="flex-1 mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8 py-6 sm:py-10 space-y-6">
        {{-- Top Banner --}}
        <div class="glass-card rounded-2xl p-5 sm:p-7 relative overflow-hidden">
            <div class="pointer-events-none absolute -right-10 -top-10 h-48 w-48 rounded-full bg-[#E50914]/15 blur-3xl"></div>

            <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full bg-[#E50914]/15 border border-[#FF6A00]/35 px-3 py-1 text-xs font-bold text-[#FFC107]">
                        <span>🛡️</span>
                        <span>PANEL ADMIN PANITIA</span>
                    </div>
                    <h1 class="mt-3 font-display text-3xl sm:text-4xl font-black italic uppercase text-white">
                        Dasbor Admin Turnamen
                    </h1>
                    <p class="mt-1 text-xs sm:text-sm text-zinc-300">
                        Login sebagai <span class="font-semibold text-white">{{ $user->email }}</span> • Kelola dan verifikasi pendaftaran tim Mobile Legends & Futsal.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('home') }}" class="rounded-xl border border-white/10 bg-[#1A1A1A] px-4 py-2.5 text-xs sm:text-sm font-semibold text-zinc-200 hover:bg-white/10 transition">
                        ← Beranda
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-xl border border-rose-500/40 bg-rose-950/50 px-4 py-2.5 text-xs sm:text-sm font-semibold text-rose-200 hover:bg-rose-900/60 transition cursor-pointer">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>

        @if (session('dashboard_success'))
            <div class="rounded-2xl border border-emerald-400/40 bg-emerald-950/60 px-4 py-3 text-xs sm:text-sm text-emerald-100 flex flex-wrap items-center justify-between gap-3">
                <span>✅ {{ session('dashboard_success') }}</span>
                <div class="flex items-center gap-2">
                    @if (session('wa_notify_url'))
                        <a href="{{ session('wa_notify_url') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 px-3 py-1.5 text-xs font-bold text-white transition">
                            📲 Kirim Notifikasi ke WA Ketua ({{ session('wa_notify_team') }})
                        </a>
                    @endif
                    <button type="button" onclick="this.closest('.rounded-2xl').remove()" class="font-bold text-emerald-200 hover:text-white cursor-pointer">✕</button>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-2xl border border-rose-400/40 bg-rose-950/60 px-4 py-3 text-xs sm:text-sm text-rose-100">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Stats Cards --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-5">
            <div class="glass-card rounded-2xl p-4 sm:p-5">
                <div class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Total Tim</div>
                <div class="mt-1 font-display text-3xl sm:text-4xl font-black text-white">{{ $stats['total'] }}</div>
            </div>
            <div class="glass-card rounded-2xl p-4 sm:p-5">
                <div class="text-xs font-semibold uppercase tracking-wider text-amber-300/85">⚔️ Mobile Legends</div>
                <div class="mt-1 font-display text-3xl sm:text-4xl font-black text-white">{{ $stats['ml'] }}</div>
            </div>
            <div class="glass-card rounded-2xl p-4 sm:p-5">
                <div class="text-xs font-semibold uppercase tracking-wider text-[#FFC107]">⚽ Futsal</div>
                <div class="mt-1 font-display text-3xl sm:text-4xl font-black text-white">{{ $stats['futsal'] }}</div>
            </div>
            <div class="glass-card rounded-2xl p-4 sm:p-5">
                <div class="text-xs font-semibold uppercase tracking-wider text-[#FF6A00]">Perlu Verifikasi</div>
                <div class="mt-1 font-display text-3xl sm:text-4xl font-black text-white">{{ $stats['pending'] }}</div>
            </div>
        </div>

        {{-- Filter & Team List --}}
        <div class="glass-card rounded-2xl p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-white/10">
                <h2 class="font-display text-2xl sm:text-3xl font-extrabold uppercase text-white">Daftar Tim Terdaftar</h2>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('dashboard.admin') }}" class="rounded-xl px-3.5 py-2 text-xs font-bold transition {{ $filter === 'all' ? 'neon-btn text-white' : 'border border-white/10 bg-[#141416] text-zinc-300 hover:text-white' }}">
                        Semua ({{ $stats['total'] }})
                    </a>
                    <a href="{{ route('dashboard.admin', ['category' => 'ml']) }}" class="rounded-xl px-3.5 py-2 text-xs font-bold transition {{ $filter === 'ml' ? 'neon-btn text-white' : 'border border-white/10 bg-[#141416] text-zinc-300 hover:text-white' }}">
                        ⚔️ Mobile Legends ({{ $stats['ml'] }})
                    </a>
                    <a href="{{ route('dashboard.admin', ['category' => 'futsal']) }}" class="rounded-xl px-3.5 py-2 text-xs font-bold transition {{ $filter === 'futsal' ? 'neon-btn text-white' : 'border border-white/10 bg-[#141416] text-zinc-300 hover:text-white' }}">
                        ⚽ Futsal ({{ $stats['futsal'] }})
                    </a>
                </div>
            </div>

            <div class="mt-5 space-y-4">
                @forelse ($teams as $team)
                    @php
                        $isUmum = ($team->participant_type ?? 'mahasiswa') === 'umum';
                        $hasMemberIdentity = collect($team->members ?? [])->contains(
                            fn ($m) => is_array($m) && ! empty($m['identity_photo'])
                        );
                        $hasIdentityDocs = ! empty($team->captain_identity_photo) || $hasMemberIdentity;
                    @endphp

                    <div class="rounded-2xl border border-white/10 bg-[#141416] p-4 sm:p-5">
                        <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4">
                            <div class="space-y-2 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-lg px-2.5 py-0.5 text-[11px] font-extrabold uppercase {{ $team->category === 'ml' ? 'bg-amber-500/15 border border-amber-400/35 text-amber-300' : 'bg-[#E50914]/20 border border-[#FF6A00]/35 text-orange-200' }}">
                                        {{ $team->category === 'ml' ? '⚔️ Mobile Legends' : '⚽ Futsal' }}
                                    </span>

                                    <span class="rounded-lg px-2.5 py-0.5 text-[11px] font-bold uppercase {{ $isUmum ? 'bg-sky-500/15 border border-sky-400/35 text-sky-300' : 'bg-white/10 border border-white/15 text-zinc-200' }}">
                                        {{ $isUmum ? '🌐 Umum' : '🎓 Mahasiswa' }}
                                    </span>

                                    @if ($team->status === 'Terverifikasi')
                                        <span class="rounded-full bg-emerald-500/15 border border-emerald-400/40 px-2.5 py-0.5 text-[11px] font-bold text-emerald-200">✓ Terverifikasi</span>
                                    @elseif ($team->status === 'Ditolak')
                                        <span class="rounded-full bg-rose-500/15 border border-rose-400/40 px-2.5 py-0.5 text-[11px] font-bold text-rose-200">✕ Ditolak</span>
                                    @elseif ($team->status === 'Menunggu Verifikasi')
                                        <span class="rounded-full bg-amber-500/15 border border-amber-400/35 px-2.5 py-0.5 text-[11px] font-bold text-amber-200">⏳ Menunggu Verifikasi</span>
                                    @else
                                        <span class="rounded-full bg-[#E50914]/20 border border-[#FF6A00]/45 px-2.5 py-0.5 text-[11px] font-bold text-[#FFC107]">💳 Menunggu Pembayaran</span>
                                    @endif

                                    @if ($team->payment_proof)
                                        <span class="rounded-full bg-sky-500/15 border border-sky-400/35 px-2.5 py-0.5 text-[11px] font-semibold text-sky-200">🧾 Bukti Bayar Ada</span>
                                    @endif

                                    @if ($hasIdentityDocs)
                                        <span class="rounded-full bg-[#FFC107]/15 border border-[#FFC107]/35 px-2.5 py-0.5 text-[11px] font-semibold text-[#FFC107]">🪪 Identitas Ada</span>
                                    @endif
                                </div>

                                <h3 class="text-lg sm:text-xl font-extrabold text-white">{{ $team->team_name }}</h3>
                                <p class="text-xs sm:text-sm text-zinc-300">
                                    {{ $isUmum ? 'Instansi/Komunitas' : 'Prodi/Fakultas' }}: <span class="text-white font-medium">{{ $team->department }}</span> •
                                    Ketua: <span class="text-white font-medium">{{ $team->captain_name }}</span> ({{$isUmum ? 'NIK' : 'NIM' }}: <span class="text-white font-medium">{{ $team->captain_nim ?? '-' }}</span>) •
                                    HP: <span class="text-white font-medium">{{ $team->whatsapp }}</span>
                                </p>
                                <div class="flex items-center gap-2 text-[11px] text-zinc-400">
                                    @if ($team->user?->photo_url)
                                        <img src="{{ $team->user->photo_url }}" alt="Avatar {{ $team->user->name }}"
                                             class="h-5 w-5 rounded-full object-cover border border-[#FF6A00]/50">
                                    @endif
                                    <span>Akun pendaftar: {{ $team->user->name ?? '-' }} ({{ $team->user->email ?? '-' }})</span>
                                </div>

                                @if ($team->status === 'Ditolak' &&$team->rejection_reason)
                                    <div class="rounded-xl border border-rose-500/35 bg-rose-950/40 px-3 py-2 text-xs text-rose-200">
                                        <span class="font-bold">Alasan Penolakan:</span> {{ $team->rejection_reason }}
                                    </div>
                                @endif
                            </div>

                            {{-- Admin Actions --}}
                            <div class="flex flex-wrap lg:flex-col gap-2 shrink-0">
                                <button type="button" onclick="openTeamDetailModal({{ $team->id }})" class="rounded-xl border border-[#FF6A00]/40 bg-[#FF6A00]/15 hover:bg-[#FF6A00]/25 px-3.5 py-2 text-xs font-bold text-[#FFC107] transition cursor-pointer">
                                    👁️ Cek Detail Anggota
                                </button>

                                @if ($team->status === 'Ditolak')
                                    <a href="{{ $team->whatsappRejectionUrl() }}" target="_blank" rel="noopener noreferrer" class="rounded-xl bg-emerald-600/85 hover:bg-emerald-500 px-3.5 py-2 text-xs font-bold text-white text-center transition">
                                        📲 Kirim WA Ketua
                                    </a>
                                @endif

                                @if ($team->status === 'Menunggu Verifikasi')
                                    <form action="{{ route('dashboard.admin.teams.status', $team) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="Terverifikasi">
                                        <button type="submit" class="w-full rounded-xl bg-emerald-600/80 hover:bg-emerald-500 px-3.5 py-2 text-xs font-bold text-white transition cursor-pointer">
                                            ✓ Verifikasi
                                        </button>
                                    </form>
                                @endif

                                @if ($team->status !== 'Ditolak')
                                    <button type="button" onclick="openRejectModal({{ $team->id }})" class="w-full rounded-xl bg-amber-600/75 hover:bg-amber-500 px-3.5 py-2 text-xs font-bold text-white transition cursor-pointer">
                                        ✕ Tolak
                                    </button>
                                @endif

                                <form action="{{ route('dashboard.admin.teams.destroy', $team) }}" method="POST" onsubmit="return confirm('Hapus tim {{ $team->team_name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full rounded-xl border border-rose-500/40 bg-rose-950/60 hover:bg-rose-800/70 px-3.5 py-2 text-xs font-bold text-rose-200 transition cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- Reject Reason Modal --}}
                    <div id="reject-modal-{{ $team->id }}" class="admin-detail-modal hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm" role="dialog" aria-modal="true">
                        <div class="glass-card w-full max-w-md rounded-2xl p-5 sm:p-6 relative">
                            <button type="button" onclick="closeRejectModal({{ $team->id }})" aria-label="Tutup modal tolak" class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-xl bg-[#1A1A1A] border border-white/15 text-zinc-300 hover:text-white cursor-pointer">
                                ✕
                            </button>

                            <h3 class="font-display text-2xl font-extrabold uppercase text-white pr-10">Tolak Pendaftaran Tim</h3>
                            <p class="mt-1 text-xs text-zinc-400">Berikan alasan penolakan untuk tim <span class="font-bold text-white">{{ $team->team_name }}</span>. Alasan akan dikirim ke email ketua dan siap diteruskan ke WhatsApp.</p>

                            <form action="{{ route('dashboard.admin.teams.status', $team) }}" method="POST" class="mt-4 space-y-4">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="Ditolak">
                                <div>
                                    <label for="reason-{{ $team->id }}" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Alasan Penolakan</label>
                                    <textarea id="reason-{{ $team->id }}" name="rejection_reason" rows="3" required placeholder="Contoh: Bukti transfer buram / nominal transfer tidak sesuai / NIM anggota belum valid" class="w-full rounded-xl border border-white/15 bg-[#120e0e] px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-[#E50914] focus:outline-none"></textarea>
                                </div>
                                <div class="flex justify-end gap-2">
                                    <button type="button" onclick="closeRejectModal({{ $team->id }})" class="rounded-xl border border-white/15 bg-[#1A1A1A] px-4 py-2 text-xs font-semibold text-zinc-300 hover:text-white cursor-pointer">Batal</button>
                                    <button type="submit" class="rounded-xl bg-[#E50914] hover:bg-rose-600 px-4 py-2 text-xs font-bold text-white cursor-pointer">Kirim Penolakan →</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- Team Detail Modal --}}
                    <div id="team-detail-modal-{{ $team->id }}" class="admin-detail-modal hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm" role="dialog" aria-modal="true">
                        <div class="glass-card w-full max-w-3xl max-h-[90vh] overflow-y-auto rounded-2xl p-5 sm:p-6 relative">
                            <button type="button" onclick="closeTeamDetailModal({{ $team->id }})" aria-label="Tutup detail" class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-xl bg-[#1A1A1A] border border-white/15 text-zinc-300 hover:text-white cursor-pointer">
                                ✕
                            </button>

                            <div class="pr-10">
                                <span class="inline-block rounded-md px-2.5 py-0.5 text-[11px] font-bold uppercase {{ $team->category === 'ml' ? 'bg-amber-500/15 text-amber-300' : 'bg-[#E50914]/20 text-orange-200' }}">
                                    {{ $team->category === 'ml' ? '⚔️ Mobile Legends' : '⚽ Futsal' }}
                                </span>
                                <h3 class="mt-2 font-display text-2xl sm:text-3xl font-extrabold uppercase text-white">{{ $team->team_name }}</h3>
                                <p class="text-xs sm:text-sm text-zinc-400">{{ $team->department }}</p>
                            </div>

                            <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3 rounded-xl border border-white/10 bg-[#120e0e] p-3.5 text-xs">
                                <div>
                                    <div class="text-zinc-400">Nama Ketua Tim</div>
                                    <div class="mt-0.5 font-bold text-white">{{ $team->captain_name }}</div>
                                </div>
                                <div>
                                    <div class="text-zinc-400">{{ $isUmum ? 'NIK Ketua Tim' : 'NIM Ketua Tim' }}</div>
                                    <div class="mt-0.5 font-bold text-white">{{ $team->captain_nim ?? '-' }}</div>
                                </div>
                                <div>
                                    <div class="text-zinc-400">Nomor HP / WA</div>
                                    <div class="mt-0.5 font-bold text-[#FFC107]">{{ $team->whatsapp }}</div>
                                </div>
                            </div>

                            {{-- Foto Akun Pendaftar, Ketua Tim, & KTM/KTP Ketua --}}
                            <div class="mt-5">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-zinc-300 mb-2.5">Foto Akun & Ketua Tim</h4>
                                <div class="grid grid-cols-1 {{ $isUmum ||$team->captain_identity_photo ? 'sm:grid-cols-3' : 'sm:grid-cols-2' }} gap-3">
                                    {{-- Foto Profil Akun User --}}
                                    <div class="rounded-xl border border-white/10 bg-[#120e0e] p-3 space-y-2">
                                        <div class="text-[11px] font-semibold uppercase tracking-wider text-zinc-400">Foto Akun Pendaftar</div>
                                        @if ($team->user?->photo_url)
                                            <a href="{{ $team->user->photo_url }}" target="_blank" rel="noopener noreferrer" class="block overflow-hidden rounded-lg border border-white/10">
                                                <img src="{{ $team->user->photo_url }}" alt="Foto akun {{ $team->user->name }}" loading="lazy" class="h-28 w-full object-cover bg-black/40">
                                            </a>
                                        @else
                                            <div class="flex h-28 items-center justify-center rounded-lg border border-dashed border-white/15 text-[11px] text-zinc-500">
                                                Belum ada foto akun
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Foto Ketua Tim --}}
                                    <div class="rounded-xl border border-white/10 bg-[#120e0e] p-3 space-y-2">
                                        <div class="text-[11px] font-semibold uppercase tracking-wider text-zinc-400">Foto Ketua Tim</div>
                                        @if ($team->captain_photo_url)
                                            <a href="{{ $team->captain_photo_url }}" target="_blank" rel="noopener noreferrer" class="block overflow-hidden rounded-lg border border-white/10">
                                                <img src="{{ $team->captain_photo_url }}" alt="Foto ketua {{ $team->captain_name }}" loading="lazy" class="h-28 w-full object-cover bg-black/40">
                                            </a>
                                        @else
                                            <div class="flex h-28 items-center justify-center rounded-lg border border-dashed border-white/15 text-[11px] text-zinc-500">
                                                Tidak diunggah
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Foto Tanda KTM/KTP Ketua (Privat, khusus Umum / jika tersedia) --}}
                                    @if ($isUmum ||$team->captain_identity_photo)
                                        <div class="rounded-xl border border-[#FF6A00]/35 bg-[#120e0e] p-3 space-y-2">
                                            <div class="text-[11px] font-semibold uppercase tracking-wider text-[#FFC107]">Foto KTM / KTP Ketua</div>
                                            @if ($team->captain_identity_photo)
                                                <a href="{{ route('teams.captain-identity-photo', $team) }}" target="_blank" rel="noopener noreferrer" class="block overflow-hidden rounded-lg border border-[#FFC107]/35">
                                                    <img src="{{ route('teams.captain-identity-photo', $team) }}" alt="Identitas ketua {{ $team->captain_name }}" loading="lazy" class="h-28 w-full object-contain bg-black/50">
                                                </a>
                                            @else
                                                <div class="flex h-28 items-center justify-center rounded-lg border border-dashed border-[#FF6A00]/30 text-[11px] text-zinc-500">
                                                    Belum diunggah
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-5">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-zinc-300 mb-2.5">Detail Nama Anggota Tim</h4>
                                @if (! empty($team->members))
                                    <div class="overflow-x-auto rounded-xl border border-white/10 bg-[#120e0e]">
                                        <table class="w-full text-left text-xs sm:text-sm">
                                            <thead class="border-b border-white/10 text-[11px] uppercase text-zinc-400">
                                                <tr>
                                                    <th class="px-3 py-2.5">No</th>
                                                    <th class="px-3 py-2.5">Nama Anggota</th>
                                                    <th class="px-3 py-2.5">{{ $isUmum ? 'NIK' : 'NIM' }}</th>
                                                    <th class="px-3 py-2.5">{{ $team->category === 'ml' ? 'Nickname / ID' : 'No. Punggung' }}</th>
                                                    @if ($isUmum ||$hasMemberIdentity)
                                                        <th class="px-3 py-2.5 text-center">KTM / KTP</th>
                                                    @endif
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-white/10">
                                                @foreach ($team->members as $idx => $member)
                                                    <tr>
                                                        <td class="px-3 py-2.5 text-zinc-400">{{ $idx + 1 }}</td>
                                                        <td class="px-3 py-2.5 font-semibold text-white">{{ $member['name'] ?? '-' }}</td>
                                                        <td class="px-3 py-2.5 text-zinc-300">{{ $member['nim'] ?? '-' }}</td>
                                                        <td class="px-3 py-2.5 text-zinc-300">{{ ($member['extra'] ?? '') !== '' ?$member['extra'] : '-' }}</td>
                                                        @if ($isUmum ||$hasMemberIdentity)
                                                            <td class="px-3 py-2.5 text-center">
                                                                @if (! empty($member['identity_photo']))
                                                                    <a href="{{ route('teams.members.identity-photo', ['team' => $team, 'index' =>$idx]) }}"
                                                                       target="_blank" rel="noopener noreferrer"
                                                                       class="inline-flex flex-col items-center gap-1 group">
                                                                        <img src="{{ route('teams.members.identity-photo', ['team' => $team, 'index' =>$idx]) }}"
                                                                             alt="KTM/KTP {{ $member['name'] ?? 'Anggota' }}"
                                                                             loading="lazy"
                                                                             class="h-10 w-16 rounded-md object-cover border border-[#FFC107]/40 bg-black/40 group-hover:border-[#FFC107]">
                                                                        <span class="text-[10px] font-bold text-[#FFC107] underline">Lihat</span>
                                                                    </a>
                                                                @else
                                                                    <span class="text-[11px] text-zinc-500">Belum ada</span>
                                                                @endif
                                                            </td>
                                                        @endif
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="rounded-xl border border-white/10 bg-[#120e0e] p-3.5 text-xs sm:text-sm text-zinc-300 whitespace-pre-line">
                                        {{ $team->roster }}
                                    </div>
                                @endif
                            </div>

                            {{-- Bukti Pembayaran --}}
                            <div class="mt-5">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-zinc-300 mb-2.5">Bukti Pembayaran</h4>
                                @if ($team->payment_proof)
                                    <div class="rounded-xl border border-white/10 bg-[#120e0e] p-3.5 space-y-3">
                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs">
                                            <div>
                                                <span class="text-zinc-400">Metode:</span>
                                                <span class="font-semibold text-white">{{ $team->payment_method }}</span>
                                            </div>
                                            <div>
                                                <span class="text-zinc-400">Pengirim:</span>
                                                <span class="font-semibold text-white">{{ $team->payment_sender }}</span>
                                            </div>
                                            <div>
                                                <span class="text-zinc-400">Waktu:</span>
                                                <span class="font-semibold text-white">{{ $team->paid_at?->format('d M Y H:i') ?? '-' }}</span>
                                            </div>
                                        </div>
                                        <a href="{{ asset('storage/'.$team->payment_proof) }}" target="_blank" rel="noopener noreferrer" class="block overflow-hidden rounded-xl border border-white/10">
                                            <img src="{{ asset('storage/'.$team->payment_proof) }}" alt="Bukti Pembayaran {{ $team->team_name }}" loading="lazy" class="max-h-72 w-full object-contain bg-black/50">
                                        </a>
                                    </div>
                                @else
                                    <div class="rounded-xl border border-dashed border-white/15 bg-[#120e0e]/70 p-4 text-xs text-zinc-400">
                                        Peserta belum mengunggah bukti pembayaran.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-xl border border-dashed border-white/15 bg-[#141416]/60 p-8 text-center text-sm text-zinc-400">
                        Belum ada tim yang mendaftar pada kategori ini.
                    </div>
                @endforelse
            </div>
        </div>
    </main>

    <x-footer />
@endsection

@push('scripts')
<script>
    function openTeamDetailModal(teamId) {
        const modal = document.getElementById(`team-detail-modal-${teamId}`);
        if (!modal) return;
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeTeamDetailModal(teamId) {
        const modal = document.getElementById(`team-detail-modal-${teamId}`);
        if (!modal) return;
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    function openRejectModal(teamId) {
        const modal = document.getElementById(`reject-modal-${teamId}`);
        if (!modal) return;
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeRejectModal(teamId) {
        const modal = document.getElementById(`reject-modal-${teamId}`);
        if (!modal) return;
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    document.querySelectorAll('.admin-detail-modal').forEach((modal) => {
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            document.querySelectorAll('.admin-detail-modal:not(.hidden)').forEach((modal) => {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            });
        }
    });
</script>
@endpush