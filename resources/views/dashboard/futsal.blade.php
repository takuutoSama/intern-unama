@extends('layouts.app')

@section('title', 'Dasbor Futsal — INTERN UNAMA 2026')

@section('content')
    <x-navbar />

    @php
        $oldMembers = old('members', [
            ['name' => '', 'nim' => '', 'extra' => ''],
            ['name' => '', 'nim' => '', 'extra' => ''],
            ['name' => '', 'nim' => '', 'extra' => ''],
            ['name' => '', 'nim' => '', 'extra' => ''],
            ['name' => '', 'nim' => '', 'extra' => ''],
        ]);
        $nextMemberIndex = empty($oldMembers)
            ? 0
            : (max(array_map('intval', array_keys($oldMembers))) + 1);
        $oldType = old('participant_type', 'mahasiswa');
    @endphp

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

                    <div class="mt-3 flex items-center gap-3.5">
                        @if ($user->photo_url)
                            <img src="{{ $user->photo_url }}" alt="Foto {{ $user->name }}"
                                 class="h-14 w-14 sm:h-16 sm:w-16 shrink-0 rounded-2xl object-cover border-2 border-[#FF6A00]/60 shadow-[0_0_16px_rgba(255,106,0,0.3)]">
                        @else
                            <div class="flex h-14 w-14 sm:h-16 sm:w-16 shrink-0 items-center justify-center rounded-2xl border border-dashed border-[#FF6A00]/45 bg-[#120e0e] text-lg font-black text-[#FFC107]">
                                {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                            </div>
                        @endif

                        <div>
                            <h1 class="font-display text-2xl sm:text-4xl font-black italic uppercase text-white leading-tight">
                                Selamat Datang, {{ $user->name }}!
                            </h1>
                            <p class="mt-1 text-xs sm:text-sm text-zinc-300">
                                Email: <span class="font-semibold text-white">{{ $user->email }}</span> • Tunjukkan skill terbaik tim futsal kamu di lapangan UNAMA.
                            </p>
                        </div>
                    </div>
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

        @if (session('dashboard_success') || session('status'))
            <div class="rounded-2xl border border-emerald-400/40 bg-emerald-950/60 px-4 py-3 text-xs sm:text-sm text-emerald-100 flex items-center justify-between gap-3">
                <span>✅ {{ session('dashboard_success') ?? session('status') }}</span>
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

                <form action="{{ route('dashboard.teams.store', 'futsal') }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="futsal-participant-type" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Kategori Peserta</label>
                        <select id="futsal-participant-type" name="participant_type" onchange="toggleParticipantType(this.value)" class="w-full rounded-xl border border-white/15 bg-[#120e0e] px-3.5 py-2.5 text-sm text-white focus:border-[#FF6A00] focus:outline-none">
                            <option value="mahasiswa" {{ $oldType === 'mahasiswa' ? 'selected' : '' }}>🎓 Mahasiswa UNAMA (Pakai NIM)</option>
                            <option value="alumni" {{ $oldType === 'alumni' ? 'selected' : '' }}>🎓 Alumni UNAMA (Pakai NIM / NIK)</option>
                            <option value="dosen" {{ $oldType === 'dosen' ? 'selected' : '' }}>👨‍🏫 Dosen UNAMA (Pakai NIDN / NIP)</option>
                            <option value="umum" {{ $oldType === 'umum' ? 'selected' : '' }}>🌐 Umum (Pakai NIK)</option>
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

                    {{-- Foto Ketua Tim (Opsional) --}}
                    <div>
                        <label for="futsal-captain-photo" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Foto Ketua Tim (Opsional)</label>
                        <input id="futsal-captain-photo" name="captain_photo" type="file" accept="image/jpeg,image/png,image/webp" data-preview-target="captain-photo-preview"
                               class="w-full rounded-xl border border-white/15 bg-[#120e0e] px-3 py-2 text-xs text-zinc-200 file:mr-3 file:rounded-lg file:border-0 file:bg-white/10 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-white/20 cursor-pointer">
                        <img id="captain-photo-preview" src="" alt="Preview Foto Ketua" class="hidden mt-2 h-20 w-20 rounded-xl object-cover border border-[#FF6A00]/45">
                        <p class="mt-1 text-[11px] text-zinc-400">JPG, PNG, atau WEBP (maks. 2 MB).</p>
                    </div>

                    {{-- Foto Identitas Ketua (Wajib untuk semua kategori) --}}
                    <div class="identity-upload-wrapper">
                        <label id="captain-identity-label" for="futsal-captain-identity-photo" class="block text-xs font-semibold uppercase tracking-wider text-[#FFC107] mb-1.5">
                            Foto Identitas Ketua (KTM / KRS / KTP) *
                        </label>
                        <input id="futsal-captain-identity-photo" name="captain_identity_photo" type="file" accept="image/jpeg,image/png,image/webp" required
                               data-preview-target="captain-identity-preview"
                               class="identity-file-input w-full rounded-xl border border-[#FF6A00]/45 bg-[#120e0e] px-3 py-2 text-xs text-zinc-200 file:mr-3 file:rounded-lg file:border-0 file:bg-[#FF6A00]/25 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-[#FFC107] hover:file:bg-[#FF6A00]/35 cursor-pointer">
                        <img id="captain-identity-preview" src="" alt="Preview Foto Identitas Ketua" class="hidden mt-2 h-24 w-auto max-w-full rounded-xl object-cover border border-[#FFC107]/45">
                        <p class="mt-1 text-[11px] text-zinc-400">Wajib diisi. Disimpan privat & hanya dapat diakses panitia atau pemilik tim (maks. 2 MB).</p>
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
                            @foreach ($oldMembers as $i => $member)
                                <div class="member-row grid grid-cols-1 sm:grid-cols-12 gap-2 rounded-xl border border-white/10 bg-[#120e0e]/80 p-2.5">
                                    <div class="sm:col-span-5">
                                        <input type="text" name="members[{{ $i }}][name]" value="{{ $member['name'] ?? '' }}" required placeholder="Nama Pemain {{ $loop->iteration }}" class="w-full rounded-lg border border-white/10 bg-[#1A1A1A] px-3 py-2 text-xs sm:text-sm text-white placeholder-zinc-500 focus:border-[#FF6A00] focus:outline-none">
                                    </div>
                                    <div class="sm:col-span-3">
                                        <input type="text" name="members[{{ $i }}][nim]" value="{{ $member['nim'] ?? '' }}" required placeholder="NIM" class="member-id-input w-full rounded-lg border border-white/10 bg-[#1A1A1A] px-3 py-2 text-xs sm:text-sm text-white placeholder-zinc-500 focus:border-[#FF6A00] focus:outline-none">
                                    </div>
                                    <div class="sm:col-span-3">
                                        <input type="text" name="members[{{ $i }}][extra]" value="{{ $member['extra'] ?? '' }}" placeholder="No. Punggung" class="w-full rounded-lg border border-white/10 bg-[#1A1A1A] px-3 py-2 text-xs sm:text-sm text-white placeholder-zinc-500 focus:border-[#FF6A00] focus:outline-none">
                                    </div>
                                    <div class="sm:col-span-1 flex items-center justify-end">
                                        @if (!$loop->first)
                                            <button type="button" onclick="this.closest('.member-row').remove()" title="Hapus baris" class="h-8 w-8 rounded-lg border border-rose-500/30 bg-rose-950/40 text-xs text-rose-300 hover:bg-rose-900/60 cursor-pointer">✕</button>
                                        @endif
                                    </div>

                                    {{-- Foto Identitas Anggota (Wajib) --}}
                                    <div class="identity-upload-wrapper sm:col-span-12 pt-1">
                                        <label class="member-identity-label block text-[11px] font-semibold uppercase tracking-wider text-[#FFC107] mb-1">
                                            Foto Identitas Anggota (KTM / KRS / KTP) *
                                        </label>
                                        <input type="file" name="members[{{ $i }}][identity_photo]" accept="image/jpeg,image/png,image/webp" required
                                               data-preview-inline
                                               class="identity-file-input w-full rounded-lg border border-[#FF6A00]/35 bg-[#1A1A1A] px-2.5 py-1.5 text-xs text-zinc-200 file:mr-2.5 file:rounded-md file:border-0 file:bg-[#FF6A00]/25 file:px-2.5 file:py-1 file:text-[11px] file:font-bold file:text-[#FFC107] cursor-pointer">
                                        <img src="" alt="Preview Identitas Anggota" class="inline-preview hidden mt-2 h-20 w-auto max-w-full rounded-lg object-cover border border-[#FFC107]/40">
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

            {{-- Kolom Kanan: Foto Profil Akun + Daftar Tim Terdaftar --}}
            <div class="lg:col-span-5 space-y-6">
                {{-- Kartu Upload / Ganti Foto Profil Akun --}}
                <div class="glass-card rounded-2xl p-5 sm:p-6">
                    <h2 class="font-display text-2xl font-extrabold uppercase text-white">Foto Profil Akun</h2>
                    <p class="mt-1 text-xs text-zinc-400">Perbarui foto profil akun yang tersimpan di database.</p>

                    <form action="{{ route('user.photo.update') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-3">
                        @csrf
                        <div class="flex items-center gap-3.5">
                            @if ($user->photo_url)
                                <img id="user-avatar-preview" src="{{ $user->photo_url }}" data-original-src="{{ $user->photo_url }}" alt="Foto Profil"
                                     class="h-16 w-16 shrink-0 rounded-xl object-cover border border-[#FF6A00]/45">
                            @else
                                <img id="user-avatar-preview" src="" data-original-src="" alt="Preview Foto"
                                     class="hidden h-16 w-16 shrink-0 rounded-xl object-cover border border-[#FF6A00]/45">
                                <div id="user-avatar-placeholder"
                                     class="flex h-16 w-16 shrink-0 items-center justify-center rounded-xl border border-dashed border-[#FF6A00]/40 bg-[#120e0e] text-[10px] font-bold text-[#FFC107]">
                                    FOTO
                                </div>
                            @endif

                            <div class="min-w-0 flex-1">
                                <input id="user-photo-input" name="photo" type="file" accept="image/jpeg,image/png,image/webp" required
                                       class="w-full rounded-xl border border-white/15 bg-[#120e0e] px-2.5 py-2 text-xs text-zinc-200 file:mr-2.5 file:rounded-lg file:border-0 file:bg-[#FF6A00]/25 file:px-2.5 file:py-1 file:text-[11px] file:font-bold file:text-[#FFC107] hover:file:bg-[#FF6A00]/35 cursor-pointer">
                                <p class="mt-1 text-[10px] text-zinc-400">JPG, PNG, atau WEBP (maks. 2 MB).</p>
                            </div>
                        </div>

                        <button type="submit" class="w-full rounded-xl neon-btn py-2.5 text-xs font-bold uppercase tracking-wider text-white cursor-pointer">
                            Simpan Foto Profil
                        </button>
                    </form>

                    @if ($user->photo_path)
                        <form action="{{ route('user.photo.destroy') }}" method="POST" class="mt-2.5">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full rounded-xl border border-rose-500/35 bg-rose-950/40 py-2 text-xs font-semibold text-rose-200 hover:bg-rose-900/55 transition cursor-pointer">
                                Hapus Foto Profil
                            </button>
                        </form>
                    @endif
                </div>

                {{-- Daftar Tim Terdaftar --}}
                <div class="glass-card rounded-2xl p-5 sm:p-6">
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
        </div>
    </main>

    <x-footer />
@endsection

@push('scripts')
<script>
    let memberIndex = {{ $nextMemberIndex }};

    const PARTICIPANT_CONFIG = {
        mahasiswa: {
            deptLabel: 'Program Studi / Fakultas',
            deptPlaceholder: 'Contoh: Fakultas Teknologi Informasi',
            capIdLabel: 'NIM Ketua Tim',
            capIdPlaceholder: '8020220001',
            memberIdPlaceholder: 'NIM',
            captainIdentityLabel: 'Foto Identitas Ketua (KTM / KRS / KTP) *',
            memberIdentityLabel: 'Foto Identitas Anggota (KTM / KRS / KTP) *',
        },
        alumni: {
            deptLabel: 'Program Studi / Tahun Lulus',
            deptPlaceholder: 'Contoh: S1 Teknik Informatika / 2023',
            capIdLabel: 'NIM / NIK Ketua Tim',
            capIdPlaceholder: 'NIM atau 16 digit NIK',
            memberIdPlaceholder: 'NIM / NIK',
            captainIdentityLabel: 'Foto Identitas Ketua (Ijazah / Kartu Alumni / KTP) *',
            memberIdentityLabel: 'Foto Identitas Anggota (Ijazah / Kartu Alumni / KTP) *',
        },
        dosen: {
            deptLabel: 'Program Studi / Fakultas',
            deptPlaceholder: 'Contoh: Fakultas Ilmu Komputer',
            capIdLabel: 'NIDN / NIP Ketua Tim',
            capIdPlaceholder: 'Contoh: 10xxxxxxxx',
            memberIdPlaceholder: 'NIDN / NIP',
            captainIdentityLabel: 'Foto Identitas Ketua (Kartu Dosen / ID Card / KTP) *',
            memberIdentityLabel: 'Foto Identitas Anggota (Kartu Dosen / ID Card / KTP) *',
        },
        umum: {
            deptLabel: 'Asal Instansi / Komunitas',
            deptPlaceholder: 'Contoh: Komunitas Jambi / Umum',
            capIdLabel: 'NIK Ketua Tim',
            capIdPlaceholder: '16 digit NIK KTP',
            memberIdPlaceholder: 'NIK',
            captainIdentityLabel: 'Foto Identitas Ketua (KTP / KTM) *',
            memberIdentityLabel: 'Foto Identitas Anggota (KTP / KTM) *',
        },
    };

    function getCurrentParticipantConfig() {
        const select = document.getElementById('futsal-participant-type');
        const type = select ? select.value : 'mahasiswa';
        return PARTICIPANT_CONFIG[type] || PARTICIPANT_CONFIG.mahasiswa;
    }

    function toggleParticipantType(type) {
        const cfg = PARTICIPANT_CONFIG[type] || PARTICIPANT_CONFIG.mahasiswa;
        const deptLabel = document.getElementById('dept-label');
        const deptInput = document.getElementById('futsal-department');
        const capIdLabel = document.getElementById('captain-id-label');
        const capIdInput = document.getElementById('futsal-captain-nim');
        const capIdentityLabel = document.getElementById('captain-identity-label');

        if (deptLabel) deptLabel.textContent = cfg.deptLabel;
        if (deptInput) deptInput.placeholder = cfg.deptPlaceholder;
        if (capIdLabel) capIdLabel.textContent = cfg.capIdLabel;
        if (capIdInput) capIdInput.placeholder = cfg.capIdPlaceholder;
        if (capIdentityLabel) capIdentityLabel.textContent = cfg.captainIdentityLabel;

        document.querySelectorAll('.member-id-input').forEach((input) => {
            input.placeholder = cfg.memberIdPlaceholder;
        });

        document.querySelectorAll('.member-identity-label').forEach((label) => {
            label.textContent = cfg.memberIdentityLabel;
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const select = document.getElementById('futsal-participant-type');
        if (select) toggleParticipantType(select.value);
    });

    function addMemberRow() {
        const container = document.getElementById('members-container');
        const idx = memberIndex++;
        const cfg = getCurrentParticipantConfig();
        const displayNumber = container.querySelectorAll('.member-row').length + 1;

        const row = document.createElement('div');
        row.className = 'member-row grid grid-cols-1 sm:grid-cols-12 gap-2 rounded-xl border border-white/10 bg-[#120e0e]/80 p-2.5';
        row.innerHTML = `
            <div class="sm:col-span-5">
                <input type="text" name="members[${idx}][name]" required placeholder="Nama Pemain ${displayNumber}" class="w-full rounded-lg border border-white/10 bg-[#1A1A1A] px-3 py-2 text-xs sm:text-sm text-white placeholder-zinc-500 focus:border-[#FF6A00] focus:outline-none">
            </div>
            <div class="sm:col-span-3">
                <input type="text" name="members[${idx}][nim]" required placeholder="${cfg.memberIdPlaceholder}" class="member-id-input w-full rounded-lg border border-white/10 bg-[#1A1A1A] px-3 py-2 text-xs sm:text-sm text-white placeholder-zinc-500 focus:border-[#FF6A00] focus:outline-none">
            </div>
            <div class="sm:col-span-3">
                <input type="text" name="members[${idx}][extra]" placeholder="No. Punggung" class="w-full rounded-lg border border-white/10 bg-[#1A1A1A] px-3 py-2 text-xs sm:text-sm text-white placeholder-zinc-500 focus:border-[#FF6A00] focus:outline-none">
            </div>
            <div class="sm:col-span-1 flex items-center justify-end">
                <button type="button" onclick="this.closest('.member-row').remove()" title="Hapus baris" class="h-8 w-8 rounded-lg border border-rose-500/30 bg-rose-950/40 text-xs text-rose-300 hover:bg-rose-900/60 cursor-pointer">✕</button>
            </div>
            <div class="identity-upload-wrapper sm:col-span-12 pt-1">
                <label class="member-identity-label block text-[11px] font-semibold uppercase tracking-wider text-[#FFC107] mb-1">
                    ${cfg.memberIdentityLabel}
                </label>
                <input type="file" name="members[${idx}][identity_photo]" accept="image/jpeg,image/png,image/webp" required
                       data-preview-inline
                       class="identity-file-input w-full rounded-lg border border-[#FF6A00]/35 bg-[#1A1A1A] px-2.5 py-1.5 text-xs text-zinc-200 file:mr-2.5 file:rounded-md file:border-0 file:bg-[#FF6A00]/25 file:px-2.5 file:py-1 file:text-[11px] file:font-bold file:text-[#FFC107] cursor-pointer">
                <img src="" alt="Preview Identitas Anggota" class="inline-preview hidden mt-2 h-20 w-auto max-w-full rounded-lg object-cover border border-[#FFC107]/40">
            </div>
        `;
        container.appendChild(row);
    }

    document.getElementById('user-photo-input')?.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        const preview = document.getElementById('user-avatar-preview');
        const placeholder = document.getElementById('user-avatar-placeholder');
        if (!preview) return;

        if (!file) {
            const orig = preview.dataset.originalSrc || '';
            if (orig) {
                preview.src = orig;
                preview.classList.remove('hidden');
            } else {
                preview.src = '';
                preview.classList.add('hidden');
                placeholder?.classList.remove('hidden');
            }
            return;
        }

        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
        placeholder?.classList.add('hidden');
    });

    document.addEventListener('change', (e) => {
        const input = e.target;
        if (!input || input.tagName !== 'INPUT' || input.type !== 'file') return;

        if (input.dataset.previewTarget) {
            const target = document.getElementById(input.dataset.previewTarget);
            if (!target) return;
            const file = input.files?.[0];
            if (!file) {
                target.src = '';
                target.classList.add('hidden');
                return;
            }
            target.src = URL.createObjectURL(file);
            target.classList.remove('hidden');
        }

        if (input.hasAttribute('data-preview-inline')) {
            const img = input.parentElement?.querySelector('.inline-preview');
            if (!img) return;
            const file = input.files?.[0];
            if (!file) {
                img.src = '';
                img.classList.add('hidden');
                return;
            }
            img.src = URL.createObjectURL(file);
            img.classList.remove('hidden');
        }
    });
</script>
@endpush