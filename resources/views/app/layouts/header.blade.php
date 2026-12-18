@php
    $currentUser = auth()->user();
    $initials = collect(explode(' ', $currentUser?->name ?? 'Guest'))->map(fn ($word) => mb_substr($word, 0, 1))->take(2)->implode('');
    $notifications = [
        ['title' => 'Pesanan baru #INV-2041', 'time' => '2 menit lalu', 'color' => 'bg-primary-100 text-primary-600 dark:bg-primary-500/15'],
        ['title' => 'Pembayaran Rp 4,2 Jt diterima', 'time' => '1 jam lalu', 'color' => 'bg-emerald-100 text-emerald-600 dark:bg-emerald-500/15'],
        ['title' => 'Stok produk "Headset X1" menipis', 'time' => '3 jam lalu', 'color' => 'bg-amber-100 text-amber-600 dark:bg-amber-500/15'],
        ['title' => 'Server backup selesai', 'time' => 'Kemarin', 'color' => 'bg-violet-100 text-violet-600 dark:bg-violet-500/15'],
    ];
@endphp

<header class="sticky top-0 z-30 flex h-[70px] shrink-0 items-center gap-3 border-b border-ink-100 bg-white/80 px-4 backdrop-blur-md sm:px-6 lg:px-8 dark:border-ink-800 dark:bg-ink-900/80">
    {{-- Toggle mobile --}}
    <button type="button" @click="sidebarOpen = true" class="btn-icon lg:hidden" aria-label="Buka menu">
        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12"/></svg>
    </button>

    {{-- Toggle collapse desktop --}}
    <button type="button" @click="toggleCollapse()" class="btn-icon hidden lg:inline-flex" aria-label="Ciutkan sidebar">
        <svg class="size-5 transition-transform" :class="sidebarCollapsed && 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m18.75 4.5-7.5 7.5 7.5 7.5m-6-15L5.25 12l7.5 7.5"/></svg>
    </button>

    {{-- Pencarian --}}
    <div class="relative hidden max-w-sm flex-1 md:block">
        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-ink-400">
            <svg class="size-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
        </span>
        <input type="search" placeholder="Cari apa saja..." class="form-input border-transparent bg-ink-50 py-2 pr-14 pl-10 dark:border-transparent dark:bg-ink-800">
        <kbd class="absolute inset-y-0 right-2 my-auto flex h-6 items-center rounded-md border border-ink-200 bg-white px-1.5 text-[11px] font-medium text-ink-400 dark:border-ink-700 dark:bg-ink-900">Ctrl K</kbd>
    </div>

    <div class="ml-auto flex items-center gap-1.5">
        {{-- Tema --}}
        <button type="button" @click="$store.theme.toggle()" class="btn-icon" aria-label="Ganti tema">
            <svg x-show="! $store.theme.dark" class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z"/></svg>
            <svg x-show="$store.theme.dark" x-cloak class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/></svg>
        </button>

        {{-- Notifikasi --}}
        <div x-data="{ open: false }" @click.outside="open = false" class="relative">
            <button type="button" @click="open = ! open" class="btn-icon relative" aria-label="Notifikasi">
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/></svg>
                <span class="absolute top-1.5 right-1.5 flex size-2">
                    <span class="absolute inline-flex size-full animate-ping rounded-full bg-rose-400 opacity-75"></span>
                    <span class="relative inline-flex size-2 rounded-full bg-rose-500"></span>
                </span>
            </button>

            <div
                x-show="open"
                x-cloak
                x-transition.origin.top.right
                class="absolute right-0 mt-2 w-80 overflow-hidden rounded-xl border border-ink-100 bg-white shadow-soft dark:border-ink-800 dark:bg-ink-900"
            >
                <div class="flex items-center justify-between bg-gradient-to-r from-primary-500 to-primary-700 px-5 py-4">
                    <p class="text-sm font-semibold text-white">Notifikasi</p>
                    <span class="badge bg-white/20 text-white">{{ count($notifications) }} baru</span>
                </div>
                <ul class="max-h-80 divide-y divide-ink-100 overflow-y-auto dark:divide-ink-800">
                    @foreach ($notifications as $notification)
                        <li>
                            <a href="#" class="flex items-start gap-3 px-5 py-3.5 transition hover:bg-ink-50 dark:hover:bg-ink-800/60">
                                <span class="flex size-9 shrink-0 items-center justify-center rounded-lg {{ $notification['color'] }}">
                                    <svg class="size-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/></svg>
                                </span>
                                <span>
                                    <span class="block text-sm font-medium text-ink-900 dark:text-white">{{ $notification['title'] }}</span>
                                    <span class="block text-xs text-ink-400">{{ $notification['time'] }}</span>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
                <a href="#" class="block border-t border-ink-100 py-3 text-center text-sm font-medium text-primary-500 hover:bg-ink-50 dark:border-ink-800 dark:hover:bg-ink-800/60">Lihat semua</a>
            </div>
        </div>

        <span class="mx-1.5 hidden h-6 w-px bg-ink-200 sm:block dark:bg-ink-700"></span>

        {{-- Menu pengguna --}}
        <div x-data="{ open: false }" @click.outside="open = false" class="relative">
            <button type="button" @click="open = ! open" class="flex items-center gap-2.5 rounded-lg p-1 pr-2 transition hover:bg-ink-100 dark:hover:bg-ink-800">
                <span class="flex size-9 items-center justify-center rounded-lg bg-gradient-to-br from-primary-400 to-primary-600 text-sm font-semibold text-white uppercase">{{ $initials }}</span>
                <span class="hidden text-left sm:block">
                    <span class="block text-sm leading-tight font-semibold text-ink-900 dark:text-white">{{ $currentUser?->name }}</span>
                    <span class="block text-xs text-ink-400">Administrator</span>
                </span>
                <svg class="hidden size-4 text-ink-400 sm:block" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
            </button>

            <div
                x-show="open"
                x-cloak
                x-transition.origin.top.right
                class="absolute right-0 mt-2 w-64 rounded-xl border border-ink-100 bg-white p-2 shadow-soft dark:border-ink-800 dark:bg-ink-900"
            >
                <div class="flex items-center gap-3 px-3 py-3">
                    <span class="flex size-10 items-center justify-center rounded-lg bg-gradient-to-br from-primary-400 to-primary-600 text-sm font-semibold text-white uppercase">{{ $initials }}</span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-ink-900 dark:text-white">{{ $currentUser?->name }}</p>
                        <p class="truncate text-xs text-ink-400">{{ $currentUser?->email }}</p>
                    </div>
                </div>
                <div class="my-1 h-px bg-ink-100 dark:bg-ink-800"></div>
                @foreach (['Profil Saya', 'Pengaturan Akun', 'Tagihan'] as $menuLabel)
                    <a href="#" class="block rounded-lg px-3 py-2 text-sm text-ink-600 transition hover:bg-ink-50 hover:text-primary-500 dark:text-ink-300 dark:hover:bg-ink-800">{{ $menuLabel }}</a>
                @endforeach
                <div class="my-1 h-px bg-ink-100 dark:bg-ink-800"></div>
                <button
                    type="button"
                    @click="
                        open = false;
                        $store.confirm.ask({
                            type: 'danger',
                            title: 'Keluar dari Akun?',
                            message: 'Sesi Anda saat ini akan diakhiri. Anda perlu masuk kembali untuk mengakses dashboard.',
                            confirmText: 'Ya, Keluar',
                            cancelText: 'Batal',
                            onConfirm: async () => {
                                try {
                                    const res = await axios.post('{{ route('ajax.logout') }}');
                                    const redirectUrl = res.data?.redirect ?? '{{ route('login') }}';
                                    $store.toast.success(
                                        'Berhasil Keluar',
                                        'Sesi Anda telah diakhiri. Mengalihkan ke halaman login...',
                                        1200
                                    );
                                    setTimeout(() => {
                                        window.location.href = redirectUrl;
                                    }, 1200);
                                } catch (err) {
                                    $store.toast.error(
                                        'Gagal Keluar',
                                        err.response?.data?.message ?? 'Terjadi kesalahan saat mengakhiri sesi.'
                                    );
                                    throw err;
                                }
                            },
                        });
                    "
                    class="flex w-full cursor-pointer items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-rose-500 transition hover:bg-rose-50 dark:hover:bg-rose-500/10"
                >
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/></svg>
                    <span>Keluar</span>
                </button>
            </div>
        </div>
    </div>
</header>
