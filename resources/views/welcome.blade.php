@extends('layouts.app')

@section('content')
    <x-navbar />

    <main class="flex-1">
        {{-- Flash Feedback Alert --}}
        @if (session('registration_success'))
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-4">
                <div class="rounded-2xl border border-emerald-400/40 bg-emerald-950/60 px-4 py-3 text-xs sm:text-sm text-emerald-100 flex items-center justify-between gap-3 shadow-lg">
                    <span>✅ {{ session('registration_success') }}</span>
                    <button type="button" onclick="this.parentElement.parentElement.remove()" class="text-emerald-200 hover:text-white font-bold cursor-pointer">✕</button>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-4">
                <div class="rounded-2xl border border-rose-400/40 bg-rose-950/60 px-4 py-3 text-xs sm:text-sm text-rose-100">
                    <div class="font-bold mb-1">Periksa kembali data pendaftaran tim:</div>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <x-hero />

        <x-categories />

        <x-info-grid
            :announcements="$announcements"
            :schedules="$schedules"
            :leaderboards="$leaderboards"
        />
    </main>

    <x-footer />

    <x-modals
        :announcements="$announcements"
        :schedules="$schedules"
        :leaderboards="$leaderboards"
        :brackets="$brackets"
    />
@endsection

@push('scripts')
<script>
    // Mobile Menu Toggle
    const menuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const hamburgerIcon = document.getElementById('hamburger-icon');
    const closeIcon = document.getElementById('close-icon');

    function closeMobileMenu() {
        if (!mobileMenu) return;
        mobileMenu.classList.add('hidden');
        hamburgerIcon.classList.remove('hidden');
        closeIcon.classList.add('hidden');
        menuToggle?.setAttribute('aria-expanded', 'false');
    }

    menuToggle?.addEventListener('click', () => {
        const isHidden = mobileMenu.classList.contains('hidden');
        mobileMenu.classList.toggle('hidden', !isHidden);
        hamburgerIcon.classList.toggle('hidden', isHidden);
        closeIcon.classList.toggle('hidden', !isHidden);
        menuToggle.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
    });

    document.querySelectorAll('.mobile-nav-link').forEach((link) => {
        link.addEventListener('click', closeMobileMenu);
    });

    // Leaderboard Tab Switcher
    function switchLeaderboard(category) {
        const futsalList = document.getElementById('lb-futsal');
        const mlbbList = document.getElementById('lb-mlbb');
        const futsalTab = document.getElementById('tab-futsal');
        const mlbbTab = document.getElementById('tab-mlbb');

        const activeClasses = ['bg-gradient-to-r', 'from-[#E50914]', 'to-[#FF6A00]', 'text-white', 'font-bold', 'shadow-[0_0_14px_rgba(229,9,20,0.5)]'];
        const inactiveClasses = ['text-zinc-300', 'font-semibold'];

        if (category === 'futsal') {
            futsalList.classList.remove('hidden');
            mlbbList.classList.add('hidden');
            futsalTab.classList.add(...activeClasses);
            futsalTab.classList.remove(...inactiveClasses);
            mlbbTab.classList.remove(...activeClasses);
            mlbbTab.classList.add(...inactiveClasses);
        } else {
            mlbbList.classList.remove('hidden');
            futsalList.classList.add('hidden');
            mlbbTab.classList.add(...activeClasses);
            mlbbTab.classList.remove(...inactiveClasses);
            futsalTab.classList.remove(...activeClasses);
            futsalTab.classList.add(...inactiveClasses);
        }
    }

    // Futsal Group Tab Switcher
    function switchFutsalGroup(groupSlug) {
        document.querySelectorAll('.futsal-group-panel').forEach((panel) => {
            panel.classList.toggle('hidden', panel.id !== `lb-futsal-group-${groupSlug}`);
        });

        document.querySelectorAll('.futsal-group-tab').forEach((tab) => {
            const isActive = tab.dataset.groupTab === groupSlug;
            tab.classList.toggle('bg-[#E50914]', isActive);
            tab.classList.toggle('text-white', isActive);
            tab.classList.toggle('bg-[#120e0e]', !isActive);
            tab.classList.toggle('border', !isActive);
            tab.classList.toggle('border-white/10', !isActive);
            tab.classList.toggle('text-zinc-300', !isActive);
        });
    }

    // Bracket Tab Switcher
    function switchBracket(category) {
        const futsalEl = document.getElementById('br-futsal');
        const mlbbEl = document.getElementById('br-mlbb');
        const futsalTab = document.getElementById('br-tab-futsal');
        const mlbbTab = document.getElementById('br-tab-mlbb');

        const activeClasses = ['bg-gradient-to-r', 'from-[#E50914]', 'to-[#FF6A00]', 'text-white', 'font-bold'];
        const inactiveClasses = ['text-zinc-300', 'font-semibold'];

        if (category === 'futsal') {
            futsalEl.classList.remove('hidden');
            mlbbEl.classList.add('hidden');
            futsalTab.classList.add(...activeClasses);
            futsalTab.classList.remove(...inactiveClasses);
            mlbbTab.classList.remove(...activeClasses);
            mlbbTab.classList.add(...inactiveClasses);
        } else {
            mlbbEl.classList.remove('hidden');
            futsalEl.classList.add('hidden');
            mlbbTab.classList.add(...activeClasses);
            mlbbTab.classList.remove(...inactiveClasses);
            futsalTab.classList.remove(...activeClasses);
            futsalTab.classList.add(...inactiveClasses);
        }
    }

    // Modal Helpers
    function openModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    function openRegisterModal(category) {
        const select = document.getElementById('reg-category');
        if (select && category) {
            select.value = category;
        }
        openModal('register-modal');
    }

    function openInfoModal(highlightIndex) {
        document.querySelectorAll('.info-detail-card').forEach((card) => {
            card.classList.remove('ring-2', 'ring-[#FF6A00]');
        });
        const target = document.getElementById(`info-item-${highlightIndex}`);
        if (target) {
            target.classList.add('ring-2', 'ring-[#FF6A00]');
        }
        openModal('info-modal');
    }

    // Close modal on backdrop click or Escape
    document.querySelectorAll('.app-modal').forEach((modal) => {
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal(modal.id);
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            document.querySelectorAll('.app-modal:not(.hidden)').forEach((modal) => {
                closeModal(modal.id);
            });
        }
    });
</script>
@endpush
