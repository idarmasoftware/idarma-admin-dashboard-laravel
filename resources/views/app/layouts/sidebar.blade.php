@php
    $menuSections = [
        'Utama' => [
            ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'M2.25 12l8.954-8.955a1.126 1.126 0 0 1 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25'],
            ['label' => 'Analitik', 'icon' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z', 'badge' => 'Baru'],
        ],
        'Aplikasi' => [
            ['label' => 'E-Commerce', 'icon' => 'M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z', 'children' => ['Produk', 'Kategori', 'Pesanan', 'Pelanggan']],
            ['label' => 'Pengguna', 'icon' => 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z', 'children' => [
                ['label' => 'Daftar Pengguna', 'route' => 'users.index', 'active' => 'users.*'],
                ['label' => 'Peran & Izin'],
            ]],
            ['label' => 'Kalender', 'icon' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5'],
            ['label' => 'Pesan', 'icon' => 'M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z', 'count' => 5],
        ],
        'Sistem' => [
            ['label' => 'Laporan', 'icon' => 'M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z'],
            ['label' => 'Pengaturan', 'icon' => 'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z'],
        ],
    ];
@endphp

{{-- Overlay mobile --}}
<div
    x-show="sidebarOpen"
    x-cloak
    x-transition.opacity
    @click="sidebarOpen = false"
    class="fixed inset-0 z-40 bg-ink-950/60 backdrop-blur-sm lg:hidden"
></div>

<aside
    class="fixed inset-y-0 left-0 z-50 flex w-[265px] -translate-x-full flex-col bg-ink-900 transition-[width,translate,box-shadow] duration-300 data-open:translate-x-0 lg:translate-x-0 lg:sidebar-mini:w-[80px] dark:border-r dark:border-ink-800 dark:bg-ink-950"
    :data-open="sidebarOpen"
    :class="sidebarHovered && 'sidebar-hovered shadow-2xl shadow-ink-950/40'"
    @mouseenter="sidebarHovered = sidebarCollapsed && window.innerWidth >= 1024"
    @mouseleave="sidebarHovered = false"
>
    {{-- Brand --}}
    <div class="flex h-[70px] shrink-0 items-center justify-between border-b border-dashed border-white/10 px-6 lg:sidebar-mini:justify-center lg:sidebar-mini:px-0">
        @include('app.layouts.logo', ['light' => true])

        <button type="button" @click="sidebarOpen = false" class="text-ink-400 hover:text-white lg:hidden" aria-label="Tutup menu">
            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- Menu --}}
    <nav class="flex-1 overflow-x-hidden overflow-y-auto px-4 pb-6 [scrollbar-width:thin] [scrollbar-color:var(--color-ink-700)_transparent]">
        @foreach ($menuSections as $section => $items)
            <p class="menu-heading sidebar-label">{{ $section }}</p>
            <div class="mx-auto my-4 hidden h-px w-6 bg-white/10 lg:sidebar-mini:block"></div>

            <ul class="flex flex-col gap-0.5">
                @foreach ($items as $item)
                    @php
                        $isActive = isset($item['route']) && request()->routeIs($item['route']);
                    @endphp

                    @if (isset($item['children']))
                        @php
                            $hasActiveChild = collect($item['children'])->contains(function ($child) {
                                if (! is_array($child)) {
                                    return false;
                                }

                                $pattern = $child['active'] ?? $child['route'] ?? null;

                                return $pattern && request()->routeIs($pattern);
                            });
                        @endphp
                        <li x-data="{ open: @js($hasActiveChild) }">
                            <button
                                type="button"
                                @click="open = ! open"
                                @class(['menu-link w-full lg:sidebar-mini:justify-center', 'menu-link-active' => $hasActiveChild])
                                title="{{ $item['label'] }}"
                            >
                                <svg @class(['size-5 shrink-0', 'text-primary-500' => $hasActiveChild]) fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/></svg>
                                <span class="sidebar-label flex-1 text-left">{{ $item['label'] }}</span>
                                <svg class="sidebar-label size-4 transition-transform" :class="open && 'rotate-90'" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                            </button>
                            <ul x-show="open" x-transition.origin.top x-cloak class="mt-0.5 flex flex-col gap-0.5 pl-8 lg:sidebar-mini:hidden">
                                @foreach ($item['children'] as $child)
                                    @php
                                        $childLabel = is_array($child) ? $child['label'] : $child;
                                        $childHref = is_array($child) && isset($child['route']) ? route($child['route']) : '#';
                                        $childPattern = is_array($child) ? ($child['active'] ?? $child['route'] ?? null) : null;
                                        $childActive = $childPattern && request()->routeIs($childPattern);
                                    @endphp
                                    <li>
                                        <a href="{{ $childHref }}" @class([
                                            'group flex items-center gap-3 rounded-lg px-3 py-1.5 text-sm transition hover:text-white',
                                            'font-medium text-white' => $childActive,
                                            'text-ink-400' => ! $childActive,
                                        ])>
                                            <span @class([
                                                'size-1.5 rounded-full transition group-hover:bg-primary-500',
                                                'bg-primary-500' => $childActive,
                                                'bg-ink-600' => ! $childActive,
                                            ])></span>
                                            {{ $childLabel }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @else
                        <li>
                            <a
                                href="{{ isset($item['route']) ? route($item['route']) : '#' }}"
                                @class(['menu-link lg:sidebar-mini:justify-center', 'menu-link-active' => $isActive])
                                title="{{ $item['label'] }}"
                            >
                                <svg @class(['size-5 shrink-0', 'text-primary-500' => $isActive]) fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/></svg>
                                <span class="sidebar-label flex-1">{{ $item['label'] }}</span>
                                @isset($item['badge'])
                                    <span class="sidebar-label badge bg-primary-500/15 text-primary-400">{{ $item['badge'] }}</span>
                                @endisset
                                @isset($item['count'])
                                    <span class="sidebar-label flex size-5 items-center justify-center rounded-full bg-rose-500 text-[10px] font-semibold text-white">{{ $item['count'] }}</span>
                                @endisset
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        @endforeach
    </nav>

    {{-- Kartu promo bawah --}}
    <div class="sidebar-label shrink-0 p-4">
        <div class="relative overflow-hidden rounded-xl bg-gradient-to-br from-primary-500 to-primary-700 p-4">
            <div class="absolute -top-6 -right-6 size-20 rounded-full bg-white/10"></div>
            <p class="relative text-sm font-semibold text-white">Upgrade ke Pro</p>
            <p class="relative mt-1 text-xs text-white/70">Buka semua fitur premium &amp; laporan lanjutan.</p>
            <a href="#" class="relative mt-3 inline-flex rounded-lg bg-white px-3 py-1.5 text-xs font-semibold text-primary-600 hover:bg-primary-50">Upgrade sekarang</a>
        </div>
    </div>
</aside>
