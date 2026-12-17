@extends('layouts.app')

@section('title', 'Masuk & Buat Akun — INTERN UNAMA TOURNAMENT 2026')

@section('content')
    <x-navbar />

    <main class="flex-1 flex items-center justify-center px-4 py-8 sm:py-12">
        <div class="w-full max-w-lg">
            @php
                $activeTab = session('auth_tab') ?? ($errors->has('name')
                    || $errors->has('nim')
                    || $errors->has('email')
                    || $errors->has('tournament_category')
                    || $errors->has('photo')
                    || ($errors->has('password') && old('name'))
                        ? 'register'
                        : $defaultTab
                );
                $selectedCat = old('tournament_category',$preselectedCategory);
            @endphp

            <div class="glass-card rounded-2xl p-5 sm:p-7 shadow-[0_20px_60px_-15px_rgba(229,9,20,0.45)]">
                {{-- Header --}}
                <div class="text-center">
                    <span class="inline-block -skew-x-12 rounded-md bg-gradient-to-r from-[#E50914] to-[#FF6A00] px-4 py-0.5 text-[11px] font-extrabold tracking-[0.2em] text-white uppercase">
                        <span class="block skew-x-12">Portal Peserta</span>
                    </span>
                    <h1 class="mt-3 font-display text-3xl sm:text-4xl font-black italic uppercase tracking-wide text-white">
                        INTERN UNAMA 2026
                    </h1>
                    <p class="mt-1 text-xs sm:text-sm text-orange-100/80">
                        Satu portal masuk untuk peserta Futsal & Mobile Legends.
                    </p>
                </div>

                {{-- Tab Switcher --}}
                <div class="mt-6 grid grid-cols-2 gap-2 rounded-xl bg-[#1A1A1A] p-1.5 border border-[#FF6A00]/25">
                    <button type="button" id="auth-tab-login" onclick="switchAuthTab('login')" class="rounded-lg py-2.5 px-3 text-xs sm:text-sm font-bold transition cursor-pointer {{ $activeTab === 'login' ? 'bg-gradient-to-r from-[#E50914] to-[#FF6A00] text-white shadow-[0_0_16px_rgba(229,9,20,0.5)]' : 'text-zinc-300 hover:text-white' }}">
                        Masuk
                    </button>
                    <button type="button" id="auth-tab-register" onclick="switchAuthTab('register')" class="rounded-lg py-2.5 px-3 text-xs sm:text-sm font-bold transition cursor-pointer {{ $activeTab === 'register' ? 'bg-gradient-to-r from-[#E50914] to-[#FF6A00] text-white shadow-[0_0_16px_rgba(229,9,20,0.5)]' : 'text-zinc-300 hover:text-white' }}">
                        Buat Akun
                    </button>
                </div>

                @if ($errors->any())
                    <div class="mt-4 rounded-xl border border-rose-400/40 bg-rose-950/60 px-3.5 py-2.5 text-xs text-rose-100">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- 1. UNIFIED LOGIN FORM --}}
                <form id="form-login" action="{{ route('login.submit') }}" method="POST" class="mt-5 space-y-4 {{ $activeTab === 'login' ? '' : 'hidden' }}">
                    @csrf
                    <div>
                        <label for="login-identifier" class="block text-xs font-semibold uppercase tracking-wider text-orange-100 mb-1.5">Email</label>
                        <input id="login-identifier" name="login" type="text" required value="{{ old('login') }}" placeholder="nama@unama.ac.id" class="w-full rounded-xl border border-[#FF6A00]/35 bg-[#1A1A1A] px-3.5 py-2.5 text-sm text-white placeholder-purple-300/40 focus:border-[#FF6A00] focus:outline-none">
                    </div>

                    <div>
                        <label for="login-password" class="block text-xs font-semibold uppercase tracking-wider text-orange-100 mb-1.5">Kata Sandi</label>
                        <input id="login-password" name="password" type="password" required placeholder="••••••••" class="w-full rounded-xl border border-[#FF6A00]/35 bg-[#1A1A1A] px-3.5 py-2.5 text-sm text-white placeholder-purple-300/40 focus:border-[#FF6A00] focus:outline-none">
                    </div>

                    <div class="flex items-center justify-between text-xs text-orange-100/80">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-purple-500/40 bg-[#1A1A1A] text-purple-600 focus:ring-purple-500">
                            <span>Ingat saya</span>
                        </label>
                        <span>Otomatis masuk ke dasbor cabangmu</span>
                    </div>

                    <button type="submit" class="w-full rounded-xl neon-btn py-3 text-sm font-bold text-white cursor-pointer min-h-[44px]">
                        Masuk Sekarang →
                    </button>
                </form>

                {{-- 2. REGISTER FORM WITH 2 CHOICES (ML OR FUTSAL) --}}
                <form id="form-register" action="{{ route('register.submit') }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4 {{ $activeTab === 'register' ? '' : 'hidden' }}">
                    @csrf

                    {{-- 2 Choices: ML or Futsal --}}
                    <div>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-orange-100 mb-2">Pilih Cabang Turnamen</span>
                        <div class="grid grid-cols-1 xs:grid-cols-2 gap-3">
                            <label class="relative cursor-pointer">
                                <input type="radio" name="tournament_category" value="ml" class="peer sr-only" {{ $selectedCat === 'ml' ? 'checked' : '' }} required>
                                <div class="rounded-xl border border-[#FF6A00]/30 bg-[#1A1A1A] p-3.5 transition peer-checked:border-[#FFC107] peer-checked:bg-[#2b1512] peer-checked:shadow-[0_0_18px_rgba(255,193,7,0.4)]">
                                    <div class="flex items-center gap-2.5">
                                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-500/20 text-base">⚔️</span>
                                        <div>
                                            <div class="text-sm font-extrabold text-white">Mobile Legends</div>
                                            <div class="text-[11px] text-zinc-300">Ke Dasbor & Daftar Tim ML</div>
                                        </div>
                                    </div>
                                </div>
                            </label>

                            <label class="relative cursor-pointer">
                                <input type="radio" name="tournament_category" value="futsal" class="peer sr-only" {{ $selectedCat === 'futsal' ? 'checked' : '' }} required>
                                <div class="rounded-xl border border-[#FF6A00]/30 bg-[#1A1A1A] p-3.5 transition peer-checked:border-[#FF6A00] peer-checked:bg-[#2b1512] peer-checked:shadow-[0_0_18px_rgba(255,106,0,0.4)]">
                                    <div class="flex items-center gap-2.5">
                                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#E50914]/25 text-base">⚽</span>
                                        <div>
                                            <div class="text-sm font-extrabold text-white">Futsal</div>
                                            <div class="text-[11px] text-zinc-300">Ke Dasbor & Daftar Tim Futsal</div>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label for="reg-name" class="block text-xs font-semibold uppercase tracking-wider text-orange-100 mb-1.5">Nama</label>
                        <input id="reg-name" name="name" type="text" required value="{{ old('name') }}" placeholder="Nama lengkap" class="w-full rounded-xl border border-[#FF6A00]/35 bg-[#1A1A1A] px-3.5 py-2.5 text-sm text-white placeholder-purple-300/40 focus:border-[#FF6A00] focus:outline-none">
                    </div>

                    <div>
                        <label for="reg-email" class="block text-xs font-semibold uppercase tracking-wider text-orange-100 mb-1.5">Email</label>
                        <input id="reg-email" name="email" type="email" required value="{{ old('email') }}" placeholder="nama@unama.ac.id" class="w-full rounded-xl border border-[#FF6A00]/35 bg-[#1A1A1A] px-3.5 py-2.5 text-sm text-white placeholder-purple-300/40 focus:border-[#FF6A00] focus:outline-none">
                    </div>

                    {{-- Upload Foto Profil (Opsional) --}}
                    <div>
                        <label for="reg-photo" class="block text-xs font-semibold uppercase tracking-wider text-orange-100 mb-1.5">Foto Profil</label>
                        <div class="flex items-center gap-3 rounded-xl border border-[#FF6A00]/35 bg-[#1A1A1A] p-2.5">
                            <img id="reg-photo-preview" src="" alt="Preview Foto Profil" class="hidden h-12 w-12 shrink-0 rounded-xl object-cover border border-[#FF6A00]/45">
                            <div id="reg-photo-placeholder" class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-dashed border-[#FF6A00]/40 bg-[#120e0e] text-[10px] font-bold text-[#FFC107]">
                                FOTO
                            </div>
                            <div class="min-w-0 flex-1">
                                <input id="reg-photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" class="w-full text-xs text-zinc-200 file:mr-3 file:rounded-lg file:border-0 file:bg-[#FF6A00]/25 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-[#FFC107] hover:file:bg-[#FF6A00]/35 cursor-pointer">
                                <p class="mt-1 text-[10px] text-zinc-400">JPG, PNG, atau WEBP (maks. 2 MB). Bisa diubah nanti di dasbor.</p>
                            </div>
                        </div>
                        @error('photo')
                            <p class="mt-1 text-xs text-rose-300">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="reg-password" class="block text-xs font-semibold uppercase tracking-wider text-orange-100 mb-1.5">Kata Sandi</label>
                            <input id="reg-password" name="password" type="password" required minlength="6" placeholder="Min. 6 karakter" class="w-full rounded-xl border border-[#FF6A00]/35 bg-[#1A1A1A] px-3.5 py-2.5 text-sm text-white placeholder-purple-300/40 focus:border-[#FF6A00] focus:outline-none">
                        </div>
                        <div>
                            <label for="reg-password-confirm" class="block text-xs font-semibold uppercase tracking-wider text-orange-100 mb-1.5">Ulangi Kata Sandi</label>
                            <input id="reg-password-confirm" name="password_confirmation" type="password" required minlength="6" placeholder="Ulangi kata sandi" class="w-full rounded-xl border border-[#FF6A00]/35 bg-[#1A1A1A] px-3.5 py-2.5 text-sm text-white placeholder-purple-300/40 focus:border-[#FF6A00] focus:outline-none">
                        </div>
                    </div>

                    <button type="submit" class="w-full rounded-xl neon-btn py-3 text-sm font-bold text-white cursor-pointer min-h-[44px]">
                        Buat Akun & Lanjut ke Dasbor →
                    </button>
                </form>
            </div>
        </div>
    </main>

    <x-footer />
@endsection

@push('scripts')
<script>
    function switchAuthTab(tab) {
        const loginForm = document.getElementById('form-login');
        const registerForm = document.getElementById('form-register');
        const loginTab = document.getElementById('auth-tab-login');
        const registerTab = document.getElementById('auth-tab-register');

        const active = ['bg-gradient-to-r', 'from-[#E50914]', 'to-[#FF6A00]', 'text-white', 'shadow-[0_0_16px_rgba(229,9,20,0.5)]'];
        const inactive = ['text-zinc-300', 'hover:text-white'];

        if (tab === 'login') {
            loginForm.classList.remove('hidden');
            registerForm.classList.add('hidden');
            loginTab.classList.add(...active);
            loginTab.classList.remove(...inactive);
            registerTab.classList.remove(...active);
            registerTab.classList.add(...inactive);
        } else {
            registerForm.classList.remove('hidden');
            loginForm.classList.add('hidden');
            registerTab.classList.add(...active);
            registerTab.classList.remove(...inactive);
            loginTab.classList.remove(...active);
            loginTab.classList.add(...inactive);
        }
    }

    document.getElementById('reg-photo')?.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        const preview = document.getElementById('reg-photo-preview');
        const placeholder = document.getElementById('reg-photo-placeholder');

        if (!preview || !placeholder) return;

        if (!file) {
            preview.src = '';
            preview.classList.add('hidden');
            placeholder.classList.remove('hidden');
            return;
        }

        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
        placeholder.classList.add('hidden');
    });
</script>
@endpush