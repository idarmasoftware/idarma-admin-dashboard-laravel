@extends('app.layouts.index')

@section('title', 'Daftar Pengguna')

@php
    $summaryMeta = [
        [
            'key' => 'total',
            'label' => 'Total Pengguna',
            'color' => 'bg-primary-50 text-primary-500 dark:bg-primary-500/10',
            'icon' => 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z',
        ],
        [
            'key' => 'verified',
            'label' => 'Terverifikasi',
            'color' => 'bg-emerald-50 text-emerald-500 dark:bg-emerald-500/10',
            'icon' => 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
        ],
        [
            'key' => 'unverified',
            'label' => 'Belum Verifikasi',
            'color' => 'bg-amber-50 text-amber-500 dark:bg-amber-500/10',
            'icon' => 'M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z',
        ],
        [
            'key' => 'recent',
            'label' => 'Baru Bulan Ini',
            'color' => 'bg-violet-50 text-violet-500 dark:bg-violet-500/10',
            'icon' => 'M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z',
        ],
    ];
@endphp

@section('content')
    <div
        x-data="{
            users: [],
            stats: { total: 0, verified: 0, unverified: 0, recent: 0 },
            meta: { current_page: 1, last_page: 1, per_page: 10, total: 0, from: 0, to: 0 },
            filters: { search: '', status: '', sort: 'latest', page: 1 },
            loading: true,
            loaded: false,
            error: '',
            notice: null,
            deleteTarget: null,
            deleting: false,
            avatarColors: ['bg-primary-500', 'bg-violet-500', 'bg-emerald-500', 'bg-amber-500', 'bg-rose-500'],

            init() {
                const rawNotice = sessionStorage.getItem('flash_notice');
                if (rawNotice) {
                    try {
                        this.notice = JSON.parse(rawNotice);
                    } catch (_) {}
                    sessionStorage.removeItem('flash_notice');
                }
                this.fetchUsers();
            },

            get hasActiveFilters() {
                return this.filters.search.trim() !== '' || this.filters.status !== '' || this.filters.sort !== 'latest';
            },

            get pages() {
                const start = Math.max(1, this.meta.current_page - 2);
                const end = Math.min(this.meta.last_page, this.meta.current_page + 2);
                const list = [];
                for (let p = start; p <= end; p++) list.push(p);
                return list;
            },

            formatNumber(value) {
                return new Intl.NumberFormat('id-ID').format(value ?? 0);
            },

            avatarColor(id) {
                return this.avatarColors[id % this.avatarColors.length];
            },

            async fetchUsers() {
                this.loading = true;
                this.error = '';
                try {
                    const res = await axios.get('{{ route('ajax.users.index') }}', {
                        params: {
                            search: this.filters.search,
                            status: this.filters.status,
                            sort: this.filters.sort,
                            page: this.filters.page,
                        },
                    });
                    this.users = res.data.data ?? [];
                    this.meta = res.data.meta ?? this.meta;
                    this.stats = res.data.stats ?? this.stats;
                    this.loaded = true;
                } catch (err) {
                    this.error = err.response?.data?.message ?? 'Gagal memuat data pengguna.';
                } finally {
                    this.loading = false;
                }
            },

            applyFilters() {
                this.filters.page = 1;
                this.fetchUsers();
            },

            resetFilters() {
                this.filters = { search: '', status: '', sort: 'latest', page: 1 };
                this.fetchUsers();
            },

            goToPage(page) {
                if (page < 1 || page > this.meta.last_page || page === this.meta.current_page) return;
                this.filters.page = page;
                this.fetchUsers();
            },

            openDeleteModal(user) {
                this.deleteTarget = user;
            },

            closeDeleteModal() {
                if (this.deleting) return;
                this.deleteTarget = null;
            },

            async confirmDelete() {
                if (! this.deleteTarget) return;
                this.deleting = true;
                try {
                    const res = await axios.delete(this.deleteTarget.delete_url);
                    this.notice = { type: 'success', message: res.data?.message ?? 'Pengguna berhasil dihapus.' };
                    this.deleteTarget = null;
                    if (this.users.length === 1 && this.filters.page > 1) {
                        this.filters.page -= 1;
                    }
                    await this.fetchUsers();
                } catch (err) {
                    this.notice = {
                        type: 'error',
                        message: err.response?.data?.message ?? 'Gagal menghapus pengguna.',
                    };
                    this.deleteTarget = null;
                } finally {
                    this.deleting = false;
                }
            }
        }"
        @keydown.escape.window="closeDeleteModal()"
    >
        {{-- Alert notifikasi AJAX --}}
        <div
            x-show="notice !== null"
            x-cloak
            x-transition.opacity.duration.200ms
            role="alert"
            class="mb-6 flex items-center justify-between gap-3 rounded-xl border px-4 py-3 text-sm font-medium"
            :class="notice?.type === 'error'
                ? 'border-rose-200 bg-rose-50 text-rose-700 dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-300'
                : 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-300'"
        >
            <div class="flex items-center gap-2.5">
                <svg x-show="notice?.type === 'error'" class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
                <svg x-show="notice?.type !== 'error'" class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                <span x-text="notice?.message"></span>
            </div>
            <button type="button" @click="notice = null" class="rounded-lg p-1 opacity-70 transition hover:opacity-100" aria-label="Tutup notifikasi">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Toolbar halaman --}}
        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-ink-900 dark:text-white">Daftar Pengguna</h1>
                <nav class="mt-1 flex items-center gap-1.5 text-sm text-ink-400">
                    <a href="{{ route('dashboard') }}" class="hover:text-primary-500">Beranda</a>
                    <span class="size-1 rounded-full bg-ink-300"></span>
                    <span>Pengguna</span>
                    <span class="size-1 rounded-full bg-ink-300"></span>
                    <span class="text-ink-600 dark:text-ink-300">Daftar Pengguna</span>
                </nav>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" @click="fetchUsers()" :disabled="loading" class="btn btn-light" title="Muat ulang data">
                    <svg class="size-4" :class="loading && 'animate-spin'" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                    Muat Ulang
                </button>
                <a href="{{ route('users.create') }}" class="btn btn-primary">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    Tambah Pengguna
                </a>
            </div>
        </div>

        {{-- Ringkasan statistik --}}
        <div class="mb-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($summaryMeta as $card)
                <div class="card flex items-center gap-4 p-5">
                    <span class="flex size-12 shrink-0 items-center justify-center rounded-xl {{ $card['color'] }}">
                        <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}"/></svg>
                    </span>
                    <div>
                        <div x-show="! loaded" class="h-7 w-14 animate-pulse rounded-md bg-ink-100 dark:bg-ink-800"></div>
                        <p x-show="loaded" x-cloak class="text-2xl font-bold tracking-tight text-ink-900 dark:text-white" x-text="formatNumber(stats.{{ $card['key'] }})"></p>
                        <p class="mt-0.5 text-sm text-ink-400">{{ $card['label'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Kartu tabel pengguna --}}
        <div class="card overflow-hidden">
            {{-- Toolbar pencarian & filter --}}
            <form @submit.prevent="applyFilters()" class="flex flex-col gap-3 border-b border-ink-100 p-5 lg:flex-row lg:items-center lg:justify-between dark:border-ink-800">
                <div class="relative w-full lg:max-w-xs">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-ink-400">
                        <svg class="size-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                    </span>
                    <input
                        type="search"
                        x-model="filters.search"
                        @input.debounce.350ms="applyFilters()"
                        placeholder="Cari nama atau email..."
                        class="form-input py-2 pl-10"
                    >
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <select x-model="filters.status" @change="applyFilters()" class="form-input w-auto py-2 pr-8">
                        <option value="">Semua Status</option>
                        <option value="verified">Terverifikasi</option>
                        <option value="unverified">Belum Verifikasi</option>
                    </select>

                    <select x-model="filters.sort" @change="applyFilters()" class="form-input w-auto py-2 pr-8">
                        <option value="latest">Terbaru</option>
                        <option value="oldest">Terlama</option>
                        <option value="name">Nama A–Z</option>
                    </select>

                    <button x-show="hasActiveFilters" x-cloak type="button" @click="resetFilters()" class="btn btn-light py-2 text-ink-500">
                        Reset
                    </button>
                </div>
            </form>

            {{-- Error state --}}
            <div x-show="error" x-cloak class="border-b border-ink-100 px-6 py-4 dark:border-ink-800">
                <div class="flex items-center justify-between gap-3 rounded-lg bg-rose-50 px-4 py-3 text-sm text-rose-600 dark:bg-rose-500/10 dark:text-rose-300">
                    <span x-text="error"></span>
                    <button type="button" @click="fetchUsers()" class="font-semibold underline">Coba lagi</button>
                </div>
            </div>

            {{-- Tabel --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-sm">
                    <thead>
                        <tr class="border-b border-ink-100 text-left text-xs font-medium tracking-wide text-ink-400 uppercase dark:border-ink-800">
                            <th class="px-6 py-3.5">Pengguna</th>
                            <th class="px-6 py-3.5">Status Email</th>
                            <th class="px-6 py-3.5">Bergabung</th>
                            <th class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>

                    {{-- Skeleton loading --}}
                    <tbody x-show="loading && ! loaded" class="divide-y divide-dashed divide-ink-100 dark:divide-ink-800">
                        @for ($i = 0; $i < 5; $i++)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3.5">
                                        <span class="size-10 shrink-0 animate-pulse rounded-xl bg-ink-100 dark:bg-ink-800"></span>
                                        <div class="flex flex-col gap-2">
                                            <span class="h-3.5 w-32 animate-pulse rounded bg-ink-100 dark:bg-ink-800"></span>
                                            <span class="h-3 w-44 animate-pulse rounded bg-ink-100 dark:bg-ink-800"></span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4"><span class="inline-block h-5 w-24 animate-pulse rounded-md bg-ink-100 dark:bg-ink-800"></span></td>
                                <td class="px-6 py-4"><span class="inline-block h-4 w-24 animate-pulse rounded bg-ink-100 dark:bg-ink-800"></span></td>
                                <td class="px-6 py-4 text-right"><span class="inline-block h-8 w-16 animate-pulse rounded-lg bg-ink-100 dark:bg-ink-800"></span></td>
                            </tr>
                        @endfor
                    </tbody>

                    {{-- Data rows --}}
                    <tbody x-show="loaded" x-cloak class="divide-y divide-dashed divide-ink-100 transition-opacity dark:divide-ink-800" :class="loading && 'opacity-50'">
                        <template x-for="user in users" :key="user.id">
                            <tr class="transition hover:bg-ink-50/70 dark:hover:bg-ink-800/40">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3.5">
                                        <span
                                            class="flex size-10 shrink-0 items-center justify-center rounded-xl text-xs font-semibold text-white"
                                            :class="avatarColor(user.id)"
                                            x-text="user.initials"
                                        ></span>
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2">
                                                <p class="truncate font-semibold text-ink-900 dark:text-white" x-text="user.name"></p>
                                                <span x-show="user.is_current_user" class="badge bg-primary-50 text-primary-600 dark:bg-primary-500/15 dark:text-primary-400">Anda</span>
                                            </div>
                                            <p class="truncate text-xs text-ink-400" x-text="user.email"></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        x-show="user.email_verified"
                                        class="badge bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400"
                                    >
                                        <span class="size-1.5 rounded-full bg-emerald-500"></span>
                                        Terverifikasi
                                    </span>
                                    <span
                                        x-show="! user.email_verified"
                                        class="badge bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400"
                                    >
                                        <span class="size-1.5 rounded-full bg-amber-500"></span>
                                        Belum Verifikasi
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-ink-500 dark:text-ink-400">
                                    <span class="block text-ink-700 dark:text-ink-200" x-text="user.created_date"></span>
                                    <span class="text-xs text-ink-400" x-text="user.created_time"></span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a
                                            :href="user.edit_url"
                                            class="btn-icon"
                                            title="Edit pengguna"
                                            :aria-label="`Edit ${user.name}`"
                                        >
                                            <svg class="size-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10"/></svg>
                                        </a>

                                        <button
                                            type="button"
                                            :disabled="user.is_current_user"
                                            @click="openDeleteModal(user)"
                                            class="btn-icon hover:bg-rose-50 hover:text-rose-500 disabled:cursor-not-allowed disabled:opacity-40 dark:hover:bg-rose-500/10"
                                            :title="user.is_current_user ? 'Tidak dapat menghapus akun sendiri' : 'Hapus pengguna'"
                                            :aria-label="`Hapus ${user.name}`"
                                        >
                                            <svg class="size-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>

                        {{-- Empty state --}}
                        <tr x-show="users.length === 0 && ! loading">
                            <td colspan="4" class="px-6 py-14 text-center">
                                <div class="mx-auto flex max-w-sm flex-col items-center">
                                    <span class="flex size-14 items-center justify-center rounded-2xl bg-ink-100 text-ink-400 dark:bg-ink-800">
                                        <svg class="size-7" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/></svg>
                                    </span>
                                    <p class="mt-3 text-sm font-semibold text-ink-900 dark:text-white">Pengguna tidak ditemukan</p>
                                    <p class="mt-1 text-xs text-ink-400" x-text="hasActiveFilters ? 'Coba ubah kata kunci pencarian atau reset filter yang aktif.' : 'Belum ada data pengguna. Mulai dengan menambahkan pengguna baru.'"></p>
                                    <div class="mt-4 flex gap-2">
                                        <button x-show="hasActiveFilters" type="button" @click="resetFilters()" class="btn btn-light px-3.5 py-2 text-xs">Reset Filter</button>
                                        <a href="{{ route('users.create') }}" class="btn btn-primary px-3.5 py-2 text-xs">Tambah Pengguna</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Footer paginasi --}}
            <div x-show="loaded && meta.total > 0" x-cloak class="flex flex-col items-center justify-between gap-3 border-t border-ink-100 px-6 py-4 text-sm sm:flex-row dark:border-ink-800">
                <p class="text-xs text-ink-400">
                    Menampilkan
                    <span class="font-semibold text-ink-700 dark:text-ink-200" x-text="meta.from"></span>–<span class="font-semibold text-ink-700 dark:text-ink-200" x-text="meta.to"></span>
                    dari
                    <span class="font-semibold text-ink-700 dark:text-ink-200" x-text="meta.total"></span>
                    pengguna
                </p>

                <nav x-show="meta.last_page > 1" class="flex items-center gap-1" aria-label="Navigasi halaman">
                    <button
                        type="button"
                        @click="goToPage(meta.current_page - 1)"
                        :disabled="meta.current_page <= 1"
                        class="btn btn-light h-8 px-2.5 py-0 text-xs"
                    >Sebelumnya</button>

                    <template x-for="page in pages" :key="page">
                        <button
                            type="button"
                            @click="goToPage(page)"
                            class="inline-flex size-8 items-center justify-center rounded-lg text-xs font-medium transition"
                            :class="page === meta.current_page
                                ? 'bg-primary-500 font-semibold text-white'
                                : 'border border-ink-200 bg-white text-ink-600 hover:bg-ink-50 dark:border-ink-700 dark:bg-ink-800 dark:text-ink-300 dark:hover:bg-ink-700'"
                            x-text="page"
                        ></button>
                    </template>

                    <button
                        type="button"
                        @click="goToPage(meta.current_page + 1)"
                        :disabled="meta.current_page >= meta.last_page"
                        class="btn btn-light h-8 px-2.5 py-0 text-xs"
                    >Berikutnya</button>
                </nav>
            </div>
        </div>

        {{-- Modal konfirmasi hapus --}}
        <div
            x-show="deleteTarget !== null"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="delete-modal-title"
        >
            <div
                x-show="deleteTarget !== null"
                x-transition.opacity
                @click="closeDeleteModal()"
                class="fixed inset-0 bg-ink-950/60 backdrop-blur-sm"
            ></div>

            <div
                x-show="deleteTarget !== null"
                x-transition
                class="relative z-10 w-full max-w-md rounded-2xl border border-ink-100 bg-white p-6 shadow-soft dark:border-ink-800 dark:bg-ink-900"
            >
                <div class="flex items-start gap-4">
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-500 dark:bg-rose-500/10">
                        <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <h2 id="delete-modal-title" class="text-base font-semibold text-ink-900 dark:text-white">Hapus Pengguna?</h2>
                        <p class="mt-1.5 text-sm leading-relaxed text-ink-500 dark:text-ink-400">
                            Anda yakin ingin menghapus akun
                            <span class="font-semibold text-ink-900 dark:text-white" x-text="deleteTarget?.name"></span>
                            (<span x-text="deleteTarget?.email"></span>)? Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-2.5">
                    <button type="button" @click="closeDeleteModal()" :disabled="deleting" class="btn btn-light">Batal</button>
                    <button
                        type="button"
                        @click="confirmDelete()"
                        :disabled="deleting"
                        class="btn bg-rose-500 text-white shadow-sm shadow-rose-500/25 hover:bg-rose-600 focus-visible:ring-rose-500/25"
                    >
                        <svg x-show="deleting" x-cloak class="size-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                        <span x-text="deleting ? 'Menghapus...' : 'Ya, Hapus'">Ya, Hapus</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
