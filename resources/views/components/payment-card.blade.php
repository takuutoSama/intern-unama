@props(['team', 'category'])

@php
    $pType = $team->participant_type ?? 'mahasiswa';
    $fee = $category === 'futsal'
        ? config("tournament.fees.futsal.{$pType}", 'Rp 200.000 / tim')
        : 'Rp 100.000 (Single) / Rp 150.000 (Multi)';
    $accounts = config('tournament.payment_accounts', []);
    $typeMeta = \App\Models\Team::participantTypeMeta($team->participant_type);
@endphp

<div class="rounded-xl border border-white/10 bg-[#141416] p-4 space-y-3">
    <div class="flex items-start justify-between gap-2">
        <div>
            <h3 class="text-base font-bold text-white">{{ $team->team_name }}</h3>
            <p class="text-xs text-zinc-300">
                {{ $typeMeta['badge'] }} • {{ $team->department }}
            </p>
            <p class="text-xs text-zinc-400 mt-0.5">
                Ketua: {{ $team->captain_name }} ({{ $typeMeta['id_label'] }}: {{ $team->captain_nim ?? '-' }}) • HP: {{ $team->whatsapp }}
            </p>
        </div>

        @if ($team->status === 'Terverifikasi')
            <span class="shrink-0 rounded-full bg-emerald-500/15 border border-emerald-400/40 px-2.5 py-0.5 text-[11px] font-bold text-emerald-200">✓ Terverifikasi</span>
        @elseif ($team->status === 'Ditolak')
            <span class="shrink-0 rounded-full bg-rose-500/15 border border-rose-400/40 px-2.5 py-0.5 text-[11px] font-bold text-rose-200">✕ Ditolak</span>
        @elseif ($team->status === 'Menunggu Verifikasi')
            <span class="shrink-0 rounded-full bg-amber-500/15 border border-amber-400/35 px-2.5 py-0.5 text-[11px] font-bold text-amber-200">🕒 Menunggu Verifikasi</span>
        @else
            <span class="shrink-0 rounded-full bg-[#E50914]/20 border border-[#FF6A00]/45 px-2.5 py-0.5 text-[11px] font-bold text-[#FFC107]">💳 Menunggu Pembayaran</span>
        @endif
    </div>

    <div class="rounded-lg bg-[#0d0d0f] border border-white/5 p-2.5 text-xs text-zinc-300 whitespace-pre-line">{{ $team->roster }}</div>

    @if ($team->status === 'Ditolak' && $team->rejection_reason)
        <div class="rounded-xl border border-rose-500/40 bg-rose-950/50 p-3 text-xs text-rose-100">
            <div class="font-bold text-rose-300 uppercase tracking-wider text-[11px]">✕ Pendaftaran Ditolak</div>
            <p class="mt-1"><span class="font-semibold">Alasan:</span> {{ $team->rejection_reason }}</p>
            <p class="mt-1 text-rose-200/80">Silakan unggah ulang bukti pembayaran yang benar di bawah ini.</p>
        </div>
    @endif

    {{-- Payment Section --}}
    @if (in_array($team->status, ['Menunggu Pembayaran', 'Ditolak'], true))
        <div class="rounded-xl border border-[#FF6A00]/30 bg-[#1a1210] p-3.5 space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 pb-2">
                <span class="text-xs font-bold uppercase tracking-wider text-[#FFC107]">💳 Pembayaran (SeaBank)</span>
                <span class="text-xs sm:text-sm font-extrabold text-white">{{ $fee }}</span>
            </div>

            <div class="rounded-lg bg-[#120e0e] px-2.5 py-2 border border-white/5 text-[11px] text-zinc-300 space-y-0.5">
                @if ($category === 'futsal')
                    <div><span class="font-semibold text-white">HTM Futsal:</span> Mahasiswa <span class="text-[#FFC107] font-bold">Rp200.000/tim</span> • Dosen &amp; Alumni <span class="text-[#FFC107] font-bold">Rp300.000/tim</span></div>
                    <div class="text-zinc-400">Lokasi: De Centro Futsal (±40 tim)</div>
                @else
                    <div><span class="font-semibold text-white">HTM Mobile Legends:</span> Single Slot <span class="text-[#FFC107] font-bold">Rp100.000</span> • Multi Slot <span class="text-[#FFC107] font-bold">Rp150.000</span></div>
                    <div class="text-zinc-400">Opsi Lokasi: Broyat / Teanol Beringin / Bloom (±32 tim)</div>
                @endif
            </div>

            <div class="space-y-1.5 text-xs text-zinc-300">
                @foreach ($accounts as $acc)
                    <div class="flex flex-wrap items-center justify-between gap-1 rounded-lg bg-[#120e0e] px-2.5 py-1.5 border border-white/5">
                        <span class="font-semibold text-white">{{ $acc['method'] }}</span>
                        <span class="font-mono text-[#FFC107]">{{ $acc['account_number'] }}</span>
                        <span class="text-zinc-400 w-full text-[11px]">a.n. {{ $acc['account_name'] }}</span>
                    </div>
                @endforeach
            </div>

            <form action="{{ route('dashboard.teams.payment', $team) }}" method="POST" enctype="multipart/form-data" class="space-y-2.5 pt-1">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-300 mb-1">Metode Transfer</label>
                        <select name="payment_method" required class="w-full rounded-lg border border-white/15 bg-[#120e0e] px-3 py-2 text-xs text-white focus:border-[#FF6A00] focus:outline-none">
                            <option value="SeaBank">SeaBank</option>
                            <option value="Transfer Bank Lain (ke SeaBank)">Transfer Bank Lain (ke SeaBank)</option>
                            <option value="E-Wallet (ke SeaBank)">E-Wallet (ke SeaBank)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-300 mb-1">Nama Pengirim</label>
                        <input type="text" name="payment_sender" required placeholder="Nama pemilik rekening/akun" class="w-full rounded-lg border border-white/15 bg-[#120e0e] px-3 py-2 text-xs text-white placeholder-zinc-500 focus:border-[#FF6A00] focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-300 mb-1">Upload Bukti Pembayaran (JPG/PNG, maks 2MB)</label>
                    <input type="file" name="payment_proof" accept="image/*" required class="w-full rounded-lg border border-white/15 bg-[#120e0e] px-2.5 py-1.5 text-xs text-zinc-300 file:mr-3 file:rounded-md file:border-0 file:bg-[#E50914] file:px-3 file:py-1 file:text-xs file:font-bold file:text-white hover:file:bg-[#FF6A00] cursor-pointer">
                </div>

                <button type="submit" class="w-full rounded-xl neon-btn py-2.5 text-xs font-bold text-white cursor-pointer">
                    Kirim Bukti Pembayaran →
                </button>
            </form>
        </div>
    @elseif ($team->payment_proof)
        <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-[#120e0e] p-3 text-xs">
            <div>
                <div class="font-semibold text-white">Bukti Pembayaran Terkirim</div>
                <div class="text-zinc-400">{{ $team->payment_method }} • a.n. {{ $team->payment_sender }}</div>
            </div>
            <a href="{{ asset('storage/'.$team->payment_proof) }}" target="_blank" class="shrink-0 rounded-lg border border-[#FF6A00]/40 bg-[#FF6A00]/15 px-3 py-1.5 font-bold text-[#FFC107] hover:bg-[#FF6A00]/25 transition">
                Lihat Bukti ↗
            </a>
        </div>
    @endif
</div>
