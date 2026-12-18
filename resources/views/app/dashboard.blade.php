@extends('app.layouts.index')

@section('title', 'Dashboard')

@php
    // Data contoh (dummy) untuk keperluan tampilan
    $stats = [
        ['label' => 'Total Pendapatan', 'value' => 'Rp 248,6 Jt', 'change' => 12.4, 'color' => 'primary', 'spark' => [8, 12, 9, 14, 13, 18, 16, 22], 'icon' => 'M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z'],
        ['label' => 'Pesanan Baru', 'value' => '1.284', 'change' => 8.2, 'color' => 'emerald', 'spark' => [10, 9, 13, 11, 15, 14, 17, 19], 'icon' => 'M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z'],
        ['label' => 'Pelanggan Aktif', 'value' => '8.942', 'change' => 4.6, 'color' => 'violet', 'spark' => [12, 14, 13, 15, 14, 16, 18, 17], 'icon' => 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z'],
        ['label' => 'Tingkat Refund', 'value' => '1,8%', 'change' => -2.1, 'color' => 'amber', 'spark' => [18, 16, 17, 14, 15, 12, 13, 10], 'icon' => 'M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3'],
    ];

    $statColors = [
        'primary' => ['icon' => 'bg-primary-50 text-primary-500 dark:bg-primary-500/10', 'stroke' => '#1b84ff'],
        'emerald' => ['icon' => 'bg-emerald-50 text-emerald-500 dark:bg-emerald-500/10', 'stroke' => '#10b981'],
        'violet' => ['icon' => 'bg-violet-50 text-violet-500 dark:bg-violet-500/10', 'stroke' => '#8b5cf6'],
        'amber' => ['icon' => 'bg-amber-50 text-amber-500 dark:bg-amber-500/10', 'stroke' => '#f59e0b'],
    ];

    $revenueDatasets = [
        '7h' => ['labels' => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'], 'values' => [32, 41, 36, 52, 48, 61, 58]],
        '30h' => ['labels' => ['1', '5', '10', '15', '20', '25', '30'], 'values' => [180, 210, 195, 260, 240, 310, 342]],
        '12b' => ['labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'], 'values' => [1200, 1350, 1280, 1520, 1610, 1580, 1790, 1920, 1850, 2140, 2280, 2486]],
    ];

    $trafficSources = [
        ['label' => 'Organik', 'value' => 42, 'color' => '#1b84ff'],
        ['label' => 'Sosial Media', 'value' => 26, 'color' => '#8b5cf6'],
        ['label' => 'Referral', 'value' => 18, 'color' => '#10b981'],
        ['label' => 'Iklan', 'value' => 14, 'color' => '#f59e0b'],
    ];

    $orders = [
        ['id' => 'INV-2041', 'customer' => 'Rina Kartika', 'email' => 'rina@mail.com', 'product' => 'Headset X1 Pro', 'amount' => 'Rp 1.250.000', 'status' => 'Selesai', 'date' => '18 Des 2026'],
        ['id' => 'INV-2040', 'customer' => 'Budi Santoso', 'email' => 'budi@mail.com', 'product' => 'Smartwatch S3', 'amount' => 'Rp 2.890.000', 'status' => 'Diproses', 'date' => '18 Des 2026'],
        ['id' => 'INV-2039', 'customer' => 'Ayu Lestari', 'email' => 'ayu@mail.com', 'product' => 'Keyboard Mekanik', 'amount' => 'Rp 980.000', 'status' => 'Dikirim', 'date' => '17 Des 2026'],
        ['id' => 'INV-2038', 'customer' => 'Dimas Pratama', 'email' => 'dimas@mail.com', 'product' => 'Monitor 27" 4K', 'amount' => 'Rp 5.450.000', 'status' => 'Selesai', 'date' => '17 Des 2026'],
        ['id' => 'INV-2037', 'customer' => 'Sari Wulandari', 'email' => 'sari@mail.com', 'product' => 'Mouse Wireless', 'amount' => 'Rp 320.000', 'status' => 'Dibatalkan', 'date' => '16 Des 2026'],
    ];

    $statusStyles = [
        'Selesai' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400',
        'Diproses' => 'bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400',
        'Dikirim' => 'bg-primary-50 text-primary-600 dark:bg-primary-500/10 dark:text-primary-400',
        'Dibatalkan' => 'bg-rose-50 text-rose-600 dark:bg-rose-500/10 dark:text-rose-400',
    ];

    $avatarColors = ['bg-primary-500', 'bg-violet-500', 'bg-emerald-500', 'bg-amber-500', 'bg-rose-500'];

    $activities = [
        ['time' => '10:42', 'title' => 'Pesanan #INV-2041 diselesaikan', 'desc' => 'oleh Rina Kartika', 'color' => 'bg-emerald-500'],
        ['time' => '09:15', 'title' => 'Produk baru ditambahkan', 'desc' => '"Smartwatch S3 Edisi Hitam"', 'color' => 'bg-primary-500'],
        ['time' => '08:30', 'title' => 'Rapat tim pemasaran', 'desc' => 'Pembahasan kampanye akhir tahun', 'color' => 'bg-violet-500'],
        ['time' => 'Kemarin', 'title' => 'Stok menipis', 'desc' => 'Headset X1 tersisa 4 unit', 'color' => 'bg-amber-500'],
        ['time' => 'Kemarin', 'title' => 'Refund disetujui', 'desc' => 'Pesanan #INV-2031 senilai Rp 320rb', 'color' => 'bg-rose-500'],
    ];

    $topProducts = [
        ['name' => 'Monitor 27" 4K', 'sold' => 412, 'percent' => 86],
        ['name' => 'Smartwatch S3', 'sold' => 356, 'percent' => 72],
        ['name' => 'Headset X1 Pro', 'sold' => 289, 'percent' => 60],
        ['name' => 'Keyboard Mekanik', 'sold' => 198, 'percent' => 41],
    ];

    // Hitung segmen donut
    $donutCircumference = 2 * M_PI * 40;
    $donutOffset = 0;
@endphp

@section('content')
    {{-- Toolbar halaman --}}
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-ink-900 dark:text-white">Dashboard</h1>
            <nav class="mt-1 flex items-center gap-1.5 text-sm text-ink-400">
                <a href="{{ route('dashboard') }}" class="hover:text-primary-500">Beranda</a>
                <span class="size-1 rounded-full bg-ink-300"></span>
                <span class="text-ink-600 dark:text-ink-300">Ringkasan</span>
            </nav>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" class="btn btn-light">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/></svg>
                1 – 18 Des 2026
            </button>
            <button type="button" class="btn btn-primary">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Buat Laporan
            </button>
        </div>
    </div>

    {{-- Banner sambutan --}}
    <div class="relative mb-6 overflow-hidden rounded-xl bg-gradient-to-r from-ink-900 via-ink-800 to-primary-800 p-6 sm:p-8">
        <div class="absolute inset-0 opacity-[0.06] [background-image:radial-gradient(white_1px,transparent_1px)] [background-size:18px_18px]"></div>
        <div class="absolute -right-10 -bottom-20 size-72 rounded-full bg-primary-500/30 blur-3xl"></div>
        <div class="relative flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
            <div class="max-w-xl">
                <span class="badge mb-3 bg-white/10 text-primary-200">✨ Performa minggu ini naik 12%</span>
                <h2 class="text-2xl font-bold text-white">Halo, {{ auth()->user()?->name }}!</h2>
                <p class="mt-2 text-sm leading-relaxed text-white/70">Berikut ringkasan bisnis Anda hari ini. Ada <span class="font-semibold text-white">24 pesanan baru</span> yang menunggu untuk diproses.</p>
            </div>
            <div class="flex gap-3">
                <a href="#" class="btn bg-white text-ink-900 hover:bg-ink-100">Lihat Pesanan</a>
                <a href="#" class="btn border border-white/20 text-white hover:bg-white/10">Analitik</a>
            </div>
        </div>
    </div>

    {{-- Kartu statistik --}}
    <div class="mb-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            @php
                $sparkMax = max($stat['spark']);
                $sparkMin = min($stat['spark']);
                $sparkPoints = collect($stat['spark'])->map(fn ($value, $index) => round($index * (100 / (count($stat['spark']) - 1)), 2).','.round(36 - (($value - $sparkMin) / max($sparkMax - $sparkMin, 1)) * 32, 2))->implode(' ');
                $isPositive = $stat['change'] >= 0;
                $isGood = $stat['label'] === 'Tingkat Refund' ? ! $isPositive : $isPositive;
            @endphp
            <div class="card animate-fade-up p-5" style="animation-delay: {{ $loop->index * 80 }}ms">
                <div class="flex items-start justify-between">
                    <span class="flex size-11 items-center justify-center rounded-xl {{ $statColors[$stat['color']]['icon'] }}">
                        <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat['icon'] }}"/></svg>
                    </span>
                    <span @class([
                        'badge',
                        'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400' => $isGood,
                        'bg-rose-50 text-rose-600 dark:bg-rose-500/10 dark:text-rose-400' => ! $isGood,
                    ])>
                        {{ $isPositive ? '▲' : '▼' }} {{ number_format(abs($stat['change']), 1, ',', '.') }}%
                    </span>
                </div>
                <div class="mt-4 flex items-end justify-between gap-3">
                    <div>
                        <p class="text-2xl font-bold tracking-tight text-ink-900 dark:text-white">{{ $stat['value'] }}</p>
                        <p class="mt-0.5 text-sm text-ink-400">{{ $stat['label'] }}</p>
                    </div>
                    <svg viewBox="0 0 100 40" class="h-10 w-24" preserveAspectRatio="none">
                        <polyline points="{{ $sparkPoints }}" fill="none" stroke="{{ $statColors[$stat['color']]['stroke'] }}" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/>
                    </svg>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Grafik pendapatan & sumber trafik --}}
    <div class="mb-6 grid gap-5 xl:grid-cols-3">
        <div class="card xl:col-span-2" x-data="areaChart({ datasets: {{ Js::from($revenueDatasets) }}, active: '12b' })">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Ringkasan Pendapatan</h3>
                    <p class="text-xs text-ink-400">Dalam juta rupiah</p>
                </div>
                <div class="flex rounded-lg bg-ink-100 p-1 text-xs font-medium dark:bg-ink-800">
                    @foreach (['7h' => '7 Hari', '30h' => '30 Hari', '12b' => '12 Bulan'] as $key => $label)
                        <button
                            type="button"
                            @click="active = '{{ $key }}'; hoverIndex = null"
                            class="rounded-md px-3 py-1.5 transition"
                            :class="active === '{{ $key }}' ? 'bg-white text-ink-900 shadow-sm dark:bg-ink-700 dark:text-white' : 'text-ink-500 hover:text-ink-900 dark:hover:text-white'"
                        >{{ $label }}</button>
                    @endforeach
                </div>
            </div>
            <div class="px-4 pt-4 pb-2 sm:px-6">
                <div class="relative">
                    <svg
                        viewBox="0 0 720 260"
                        class="h-64 w-full overflow-visible"
                        preserveAspectRatio="none"
                        @mousemove="track($event)"
                        @mouseleave="hoverIndex = null"
                    >
                        <defs>
                            <linearGradient id="revenueGradient" x1="0" x2="0" y1="0" y2="1">
                                <stop offset="0%" stop-color="#1b84ff" stop-opacity=".25"/>
                                <stop offset="100%" stop-color="#1b84ff" stop-opacity="0"/>
                            </linearGradient>
                        </defs>
                        @foreach ([24, 77, 130, 183, 236] as $gridY)
                            <line :x1="padding" :x2="width - padding" y1="{{ $gridY }}" y2="{{ $gridY }}" class="stroke-ink-100 dark:stroke-ink-800" stroke-dasharray="4 4" vector-effect="non-scaling-stroke"/>
                        @endforeach
                        <path :d="areaPath" fill="url(#revenueGradient)"/>
                        <path :d="linePath" fill="none" stroke="#1b84ff" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
                        <line x-show="hovered" :x1="hovered?.x ?? 0" :x2="hovered?.x ?? 0" :y1="padding" :y2="height - padding" class="stroke-ink-300 dark:stroke-ink-600" stroke-dasharray="3 3" vector-effect="non-scaling-stroke"/>
                    </svg>

                    {{-- Titik & tooltip (HTML agar tidak terdistorsi) --}}
                    <template x-if="hovered">
                        <div class="pointer-events-none absolute inset-0">
                            <span
                                class="absolute size-3 -translate-x-1/2 -translate-y-1/2 rounded-full border-[3px] border-white bg-primary-500 shadow dark:border-ink-900"
                                :style="`left: ${hovered.x / width * 100}%; top: ${hovered.y / height * 100}%`"
                            ></span>
                            <div
                                class="absolute -translate-x-1/2 -translate-y-[calc(100%+14px)] rounded-lg bg-ink-900 px-3 py-2 text-xs whitespace-nowrap text-white shadow-lg dark:bg-white dark:text-ink-900"
                                :style="`left: ${hovered.x / width * 100}%; top: ${hovered.y / height * 100}%`"
                            >
                                <p class="text-ink-400" x-text="hovered.label"></p>
                                <p class="font-semibold">Rp <span x-text="format(hovered.value)"></span> Jt</p>
                            </div>
                        </div>
                    </template>
                </div>
                <div class="mt-1 flex justify-between px-1 text-[11px] text-ink-400 sm:px-4">
                    <template x-for="label in current.labels" :key="label">
                        <span x-text="label"></span>
                    </template>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Sumber Trafik</h3>
                <button type="button" class="btn-icon" aria-label="Opsi">
                    <svg class="size-5" fill="currentColor" viewBox="0 0 24 24"><circle cx="5" cy="12" r="1.6"/><circle cx="12" cy="12" r="1.6"/><circle cx="19" cy="12" r="1.6"/></svg>
                </button>
            </div>
            <div class="p-6">
                <div class="relative mx-auto size-48">
                    <svg viewBox="0 0 100 100" class="size-full -rotate-90">
                        <circle cx="50" cy="50" r="40" fill="none" stroke-width="12" class="stroke-ink-100 dark:stroke-ink-800"/>
                        @foreach ($trafficSources as $source)
                            @php($segmentLength = $donutCircumference * $source['value'] / 100)
                            <circle
                                cx="50" cy="50" r="40" fill="none"
                                stroke="{{ $source['color'] }}"
                                stroke-width="12"
                                stroke-dasharray="{{ max($segmentLength - 1.5, 0) }} {{ $donutCircumference }}"
                                stroke-dashoffset="{{ -$donutOffset }}"
                            />
                            @php($donutOffset += $segmentLength)
                        @endforeach
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <p class="text-2xl font-bold text-ink-900 dark:text-white">48,2K</p>
                        <p class="text-xs text-ink-400">Kunjungan</p>
                    </div>
                </div>
                <ul class="mt-6 flex flex-col gap-3">
                    @foreach ($trafficSources as $source)
                        <li class="flex items-center justify-between text-sm">
                            <span class="flex items-center gap-2.5 text-ink-600 dark:text-ink-300">
                                <span class="size-2.5 rounded-full" style="background-color: {{ $source['color'] }}"></span>
                                {{ $source['label'] }}
                            </span>
                            <span class="font-semibold text-ink-900 dark:text-white">{{ $source['value'] }}%</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    {{-- Pesanan terbaru & aktivitas --}}
    <div class="mb-6 grid gap-5 xl:grid-cols-3">
        <div class="card overflow-hidden xl:col-span-2">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Pesanan Terbaru</h3>
                    <p class="text-xs text-ink-400">5 transaksi terakhir</p>
                </div>
                <a href="#" class="btn btn-light px-3 py-1.5 text-xs">Lihat semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-sm">
                    <thead>
                        <tr class="border-b border-ink-100 text-left text-xs font-medium tracking-wide text-ink-400 uppercase dark:border-ink-800">
                            <th class="px-6 py-3">Pelanggan</th>
                            <th class="px-6 py-3">Produk</th>
                            <th class="px-6 py-3">Jumlah</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-dashed divide-ink-100 dark:divide-ink-800">
                        @foreach ($orders as $order)
                            <tr class="transition hover:bg-ink-50/70 dark:hover:bg-ink-800/40">
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <span class="flex size-9 items-center justify-center rounded-full text-xs font-semibold text-white {{ $avatarColors[$loop->index % count($avatarColors)] }}">
                                            {{ collect(explode(' ', $order['customer']))->map(fn ($word) => $word[0])->implode('') }}
                                        </span>
                                        <div>
                                            <p class="font-medium text-ink-900 dark:text-white">{{ $order['customer'] }}</p>
                                            <p class="text-xs text-ink-400">{{ $order['id'] }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-3.5 text-ink-600 dark:text-ink-300">{{ $order['product'] }}</td>
                                <td class="px-6 py-3.5 font-semibold text-ink-900 dark:text-white">{{ $order['amount'] }}</td>
                                <td class="px-6 py-3.5"><span class="badge {{ $statusStyles[$order['status']] }}">{{ $order['status'] }}</span></td>
                                <td class="px-6 py-3.5 text-right text-ink-400">{{ $order['date'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Aktivitas Terkini</h3>
                <span class="badge bg-primary-50 text-primary-600 dark:bg-primary-500/10 dark:text-primary-400">Hari ini</span>
            </div>
            <ol class="relative p-6">
                @foreach ($activities as $activity)
                    <li class="relative flex gap-4 pb-6 last:pb-0">
                        @unless ($loop->last)
                            <span class="absolute top-4 left-[63px] h-full w-px bg-ink-100 dark:bg-ink-800"></span>
                        @endunless
                        <span class="w-12 shrink-0 pt-0.5 text-right text-xs font-medium text-ink-400">{{ $activity['time'] }}</span>
                        <span class="relative z-10 mt-1 flex size-3 shrink-0 items-center justify-center rounded-full ring-4 ring-white dark:ring-ink-900 {{ $activity['color'] }}"></span>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-ink-900 dark:text-white">{{ $activity['title'] }}</p>
                            <p class="text-xs text-ink-400">{{ $activity['desc'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>

    {{-- Produk terlaris, target & info gempa --}}
    <div class="grid gap-5 lg:grid-cols-2 xl:grid-cols-3">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Produk Terlaris</h3>
            </div>
            <ul class="flex flex-col gap-5 p-6">
                @foreach ($topProducts as $product)
                    <li>
                        <div class="mb-2 flex items-center justify-between text-sm">
                            <span class="font-medium text-ink-900 dark:text-white">{{ $product['name'] }}</span>
                            <span class="text-ink-400">{{ $product['sold'] }} terjual</span>
                        </div>
                        <div class="h-2 overflow-hidden rounded-full bg-ink-100 dark:bg-ink-800">
                            <div class="h-full rounded-full bg-gradient-to-r from-primary-400 to-primary-600" style="width: {{ $product['percent'] }}%"></div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="card relative overflow-hidden">
            <div class="card-header">
                <h3 class="card-title">Target Bulanan</h3>
                <span class="badge bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">On track</span>
            </div>
            <div class="flex flex-col items-center p-6">
                @php($targetPercent = 78)
                <div class="relative size-40">
                    <svg viewBox="0 0 100 100" class="size-full -rotate-90">
                        <circle cx="50" cy="50" r="42" fill="none" stroke-width="8" class="stroke-ink-100 dark:stroke-ink-800"/>
                        <circle cx="50" cy="50" r="42" fill="none" stroke-width="8" stroke="url(#targetGradient)" stroke-linecap="round" stroke-dasharray="{{ 2 * M_PI * 42 * $targetPercent / 100 }} {{ 2 * M_PI * 42 }}"/>
                        <defs>
                            <linearGradient id="targetGradient"><stop offset="0%" stop-color="#5c9dff"/><stop offset="100%" stop-color="#056ee9"/></linearGradient>
                        </defs>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <p class="text-3xl font-bold text-ink-900 dark:text-white">{{ $targetPercent }}%</p>
                        <p class="text-xs text-ink-400">tercapai</p>
                    </div>
                </div>
                <div class="mt-6 grid w-full grid-cols-2 gap-3 text-center">
                    <div class="rounded-lg border border-dashed border-ink-200 p-3 dark:border-ink-700">
                        <p class="text-xs text-ink-400">Target</p>
                        <p class="font-semibold text-ink-900 dark:text-white">Rp 320 Jt</p>
                    </div>
                    <div class="rounded-lg border border-dashed border-ink-200 p-3 dark:border-ink-700">
                        <p class="text-xs text-ink-400">Tercapai</p>
                        <p class="font-semibold text-ink-900 dark:text-white">Rp 248,6 Jt</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Widget gempa terbaru dari BMKG (via /ajax/gempa) --}}
        <div
            x-data="{
                gempa: null,
                loading: false,
                error: '',
                async getGempa() {
                    this.loading = true;
                    this.error = '';
                    try {
                        const res = await axios.get('/ajax/gempa');
                        this.gempa = res.data?.Infogempa?.gempa ?? res.data?.data ?? null;
                    } catch (err) {
                        this.error = err.response?.data?.message ?? 'Gagal mengambil data gempa.';
                    } finally {
                        this.loading = false;
                    }
                }
            }"
            class="card lg:col-span-2 xl:col-span-1"
        >
            <div class="card-header">
                <div>
                    <h3 class="card-title">Info Gempa Terkini</h3>
                    <p class="text-xs text-ink-400">Sumber: BMKG</p>
                </div>
                <button type="button" @click="getGempa()" :disabled="loading" class="btn btn-primary px-3 py-1.5 text-xs">
                    <svg class="size-3.5" :class="loading && 'animate-spin'" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                    <span x-text="loading ? 'Memuat...' : (gempa ? 'Muat ulang' : 'Ambil data')"></span>
                </button>
            </div>
            <div class="p-6">
                <p x-show="error" x-cloak x-text="error" class="rounded-lg bg-rose-50 px-3 py-2 text-xs font-medium text-rose-600 dark:bg-rose-500/10"></p>

                <div x-show="! gempa && ! error" class="flex flex-col items-center py-6 text-center">
                    <span class="flex size-14 items-center justify-center rounded-2xl bg-amber-50 text-amber-500 dark:bg-amber-500/10">
                        <svg class="size-7" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l3-6 3 9 3-12 3 9 2.25-4.5h2.25"/></svg>
                    </span>
                    <p class="mt-3 text-sm font-medium text-ink-900 dark:text-white">Belum ada data</p>
                    <p class="text-xs text-ink-400">Klik "Ambil data" untuk memuat info gempa terbaru.</p>
                </div>

                <div x-show="gempa" x-cloak class="flex flex-col gap-4">
                    <div class="flex items-center gap-4">
                        <div class="flex size-16 shrink-0 flex-col items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-rose-500 text-white">
                            <span class="text-xl leading-none font-bold" x-text="gempa?.Magnitude ?? '-'"></span>
                            <span class="text-[10px]">SR</span>
                        </div>
                        <p class="text-sm font-medium text-ink-900 dark:text-white" x-text="gempa?.Wilayah ?? '-'"></p>
                    </div>
                    <dl class="grid grid-cols-2 gap-3 text-sm">
                        <div class="rounded-lg bg-ink-50 p-3 dark:bg-ink-800/60">
                            <dt class="text-xs text-ink-400">Kedalaman</dt>
                            <dd class="font-semibold text-ink-900 dark:text-white" x-text="gempa?.Kedalaman ?? '-'"></dd>
                        </div>
                        <div class="rounded-lg bg-ink-50 p-3 dark:bg-ink-800/60">
                            <dt class="text-xs text-ink-400">Waktu</dt>
                            <dd class="font-semibold text-ink-900 dark:text-white" x-text="gempa?.Tanggal ? `${gempa.Tanggal} ${gempa.Jam ?? ''}` : '-'"></dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection
