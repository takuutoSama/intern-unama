@extends('layouts.app')

@section('title', 'Dasbor Futsal — INTERN UNAMA 2026')

@section('content')
    <x-navbar />

    <main class="flex-1 mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8 py-6 sm:py-10 space-y-6">
        {{-- Top Banner --}}
        <div class="glass-card rounded-2xl p-5 sm:p-7 relative overflow-hidden">
            <div class="pointer-events-none absolute -right-10 -top-10 h-48 w-48 rounded-full bg-[#E50914]/15 blur-3xl"></div>

            <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full bg-[#E50914]/15 border border-[#FF6A00]/35 px-3 py-1 text-xs font-bold text-[#FFC107]">
                        <span>⚽</span>
                        <span>DASBOR TURNAMEN FUTSAL</span>
                    </div>
                    <h1 class="mt-3 font-display text-3xl sm:text-4xl font-black italic uppercase text-white">
                        Selamat Datang, {{ $user->name }}!
                    </h1>
                    <p class="mt-1 text-xs sm:text-sm text-zinc-300">
                        Email: <span class="font-semibold text-white">{{ $user->email }}</span> • Tunjukkan skill terbaik tim futsal kamu di lapangan UNAMA.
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
            <div class="rounded-2xl border border-emerald-400/40 bg-emerald-950/60 px-4 py-3 text-xs sm:text-sm text-emerald-100 flex items-center justify-between gap-3">
                <span>✅ {{ session('dashboard_success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="font-bold text-emerald-200 hover:text-white cursor-pointer">✕</button>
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

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            {{-- Form Daftar Tim Futsal --}}
            <div class="lg:col-span-7 glass-card rounded-2xl p-5 sm:p-6">
                <h2 class="font-display text-2xl sm:text-3xl font-extrabold uppercase text-white">Daftar Tim Futsal</h2>
                <p class="mt-1 text-xs sm:text-sm text-zinc-400">Lengkapi data ketua tim, nomor HP aktif, dan daftar pemain tim futsal.</p>

                <form action="{{ route('dashboard.teams.store', 'futsal') }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="futsal-participant-type" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Kategori Peserta</label>
                        <select id="futsal-participant-type" name="participant_type" onchange="toggleParticipantType(this.value)" class="w-full rounded-xl border border-white/15 bg-[#120e0e] px-3.5 py-2.5 text-sm text-white focus:border-[#FF6A00] focus:outline-none">
                            <option value="mahasiswa" {{ old('participant_type', 'mahasiswa') === 'mahasiswa' ? 'selected' : '' }}>🎓 Mahasiswa UNAMA (Pakai NIM)</option>
                            <option value="umum" {{ old('participant_type') === 'umum' ? 'selected' : '' }}>🌐 Umum (Pakai NIK)</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="futsal-team-name" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Nama Tim Futsal</label>
                            <input id="futsal-team-name" name="team_name" type="text" required value="{{ old('team_name') }}" placeholder="Contoh: FTI FC" class="w-full rounded-xl border border-white/15 bg-[#120e0e] px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-[#FF6A00] focus:outline-none">
                        </div>
                        <div>
                            <label id="dept-label" for="futsal-department" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Program Studi / Fakultas</label>
                            <input id="futsal-department" name="department" type="text" required value="{{ old('department') }}" placeholder="Contoh: Fakultas Teknologi Informasi" class="w-full rounded-xl border border-white/15 bg-[#120e0e] px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-[#FF6A00] focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                        <div>
                            <label for="futsal-captain" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Nama Ketua Tim</label>
                            <input id="futsal-captain" name="captain_name" type="text" required value="{{ old('captain_name', $user->name) }}" placeholder="Nama ketua" class="w-full rounded-xl border border-white/15 bg-[#120e0e] px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-[#FF6A00] focus:outline-none">
                        </div>
                        <div>
                            <label id="captain-id-label" for="futsal-captain-nim" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">NIM Ketua Tim</label>
                            <input id="futsal-captain-nim" name="captain_nim" type="text" required value="{{ old('captain_nim') }}" placeholder="8020220001" class="w-full rounded-xl border border-white/15 bg-[#120e0e] px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-[#FF6A00] focus:outline-none">
                        </div>
                        <div>
                            <label for="futsal-wa" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Nomor HP / WhatsApp</label>
                            <input id="futsal-wa" name="whatsapp" type="tel" required value="{{ old('whatsapp') }}" placeholder="08xxxxxxxxxx" class="w-full rounded-xl border border-white/15 bg-[#120e0e] px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-[#FF6A00] focus:outline-none">
                        </div>
                    </div>

                    {{-- Dynamic Members List --}}
                    <div class="space-y-2.5 pt-1">
                        <div class="flex items-center justify-between gap-2">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-300">Daftar Pemain / Anggota Tim</label>
                            <button type="button" onclick="addMemberRow()" class="rounded-lg border border-[#FF6A00]/40 bg-[#FF6A00]/15 px-3 py-1.5 text-xs font-bold text-[#FFC107] hover:bg-[#FF6A00]/25 transition cursor-pointer">
                                + Tambah Anggota
                            </button>
                        </div>

                        <div id="members-container" class="space-y-2.5">
                            @php
                                $oldMembers = old('members', [
                                    ['name' => '', 'nim' => '', 'extra' => ''],
                                    ['name' => '', 'nim' => '', 'extra' => ''],
                                    ['name' => '', 'nim' => '', 'extra' => ''],
                                    ['name' => '', 'nim' => '', 'extra' => ''],
                                    ['name' => '', 'nim' => '', 'extra' => ''],
                                ]);
                            @endphp
                            @foreach ($oldMembers as $i => $member)
                                <div class="member-row grid grid-cols-1 sm:grid-cols-12 gap-2 rounded-xl border border-white/10 bg-[#120e0e]/80 p-2.5">
                                    <div class="sm:col-span-5">
                                        <input type="text" name="members[{{ $i }}][name]" value="{{ $member['name'] ?? '' }}" required placeholder="Nama Pemain {{ $i + 1 }}" class="w-full rounded-lg border border-white/10 bg-[#1A1A1A] px-3 py-2 text-xs sm:text-sm text-white placeholder-zinc-500 focus:border-[#FF6A00] focus:outline-none">
                                    </div>
                                    <div class="sm:col-span-3">
                                        <input type="text" name="members[{{ $i }}][nim]" value="{{ $member['nim'] ?? '' }}" required placeholder="NIM" class="member-id-input w-full rounded-lg border border-white/10 bg-[#1A1A1A] px-3 py-2 text-xs sm:text-sm text-white placeholder-zinc-500 focus:border-[#FF6A00] focus:outline-none">
                                    </div>
                                    <div class="sm:col-span-3">
                                        <input type="text" name="members[{{ $i }}][extra]" value="{{ $member['extra'] ?? '' }}" placeholder="No. Punggung" class="w-full rounded-lg border border-white/10 bg-[#1A1A1A] px-3 py-2 text-xs sm:text-sm text-white placeholder-zinc-500 focus:border-[#FF6A00] focus:outline-none">
                                    </div>
                                    <div class="sm:col-span-1 flex items-center justify-end">
                                        @if ($i > 0)
                                            <button type="button" onclick="this.closest('.member-row').remove()" title="Hapus baris" class="h-8 w-8 rounded-lg border border-rose-500/30 bg-rose-950/40 text-xs text-rose-300 hover:bg-rose-900/60 cursor-pointer">✕</button>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="w-full rounded-xl neon-btn py-3 text-sm font-bold text-white cursor-pointer min-h-[44px]">
                        Daftarkan Tim Futsal →
                    </button>
                </form>
            </div>

            {{-- Daftar Tim Terdaftar --}}
            <div class="lg:col-span-5 glass-card rounded-2xl p-5 sm:p-6">
                <h2 class="font-display text-2xl font-extrabold uppercase text-white">Tim Futsal Terdaftar</h2>
                <p class="mt-1 text-xs text-zinc-400">Daftar tim futsal yang kamu daftarkan.</p>

                <div class="mt-4 space-y-3">
                    @forelse ($teams as $team)
                        <x-payment-card :team="$team" category="futsal" />
                    @empty
                        <div class="rounded-xl border border-dashed border-white/15 bg-[#141416]/60 p-6 text-center text-xs sm:text-sm text-zinc-400">
                            Belum ada tim futsal yang didaftarkan. Isi formulir di samping untuk mendaftar!
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

    <x-footer />
@endsection

@push('scripts')
<script>
    let memberIndex = {{ count($oldMembers) }};

    function getCurrentIdLabel() {
        const select = document.getElementById('futsal-participant-type');
        return select && select.value === 'umum' ? 'NIK' : 'NIM';
    }

    function toggleParticipantType(type) {
        const isUmum = type === 'umum';
        const deptLabel = document.getElementById('dept-label');
        const deptInput = document.getElementById('futsal-department');
        const capIdLabel = document.getElementById('captain-id-label');
        const capIdInput = document.getElementById('futsal-captain-nim');

        if (deptLabel) deptLabel.textContent = isUmum ? 'Asal Instansi / Komunitas' : 'Program Studi / Fakultas';
        if (deptInput) deptInput.placeholder = isUmum ? 'Contoh: Komunitas Jambi / Umum' : 'Contoh: Fakultas Teknologi Informasi';
        if (capIdLabel) capIdLabel.textContent = isUmum ? 'NIK Ketua Tim' : 'NIM Ketua Tim';
        if (capIdInput) capIdInput.placeholder = isUmum ? '16 digit NIK KTP' : '8020220001';

        document.querySelectorAll('.member-id-input').forEach((input) => {
            input.placeholder = isUmum ? 'NIK' : 'NIM';
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const select = document.getElementById('futsal-participant-type');
        if (select) toggleParticipantType(select.value);
    });

    function addMemberRow() {
        const container = document.getElementById('members-container');
        const idx = memberIndex++;
        const idLabel = getCurrentIdLabel();
        const row = document.createElement('div');
        row.className = 'member-row grid grid-cols-1 sm:grid-cols-12 gap-2 rounded-xl border border-white/10 bg-[#120e0e]/80 p-2.5';
        row.innerHTML = `
            <div class="sm:col-span-5">
                <input type="text" name="members[${idx}][name]" required placeholder="Nama Pemain ${idx + 1}" class="w-full rounded-lg border border-white/10 bg-[#1A1A1A] px-3 py-2 text-xs sm:text-sm text-white placeholder-zinc-500 focus:border-[#FF6A00] focus:outline-none">
            </div>
            <div class="sm:col-span-3">
                <input type="text" name="members[${idx}][nim]" required placeholder="${idLabel}" class="member-id-input w-full rounded-lg border border-white/10 bg-[#1A1A1A] px-3 py-2 text-xs sm:text-sm text-white placeholder-zinc-500 focus:border-[#FF6A00] focus:outline-none">
            </div>
            <div class="sm:col-span-3">
                <input type="text" name="members[${idx}][extra]" placeholder="No. Punggung" class="w-full rounded-lg border border-white/10 bg-[#1A1A1A] px-3 py-2 text-xs sm:text-sm text-white placeholder-zinc-500 focus:border-[#FF6A00] focus:outline-none">
            </div>
            <div class="sm:col-span-1 flex items-center justify-end">
                <button type="button" onclick="this.closest('.member-row').remove()" title="Hapus baris" class="h-8 w-8 rounded-lg border border-rose-500/30 bg-rose-950/40 text-xs text-rose-300 hover:bg-rose-900/60 cursor-pointer">✕</button>
            </div>
        `;
        container.appendChild(row);
    }
</script>
@endpush
