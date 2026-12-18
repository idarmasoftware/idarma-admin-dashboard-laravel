@extends('app.layouts.index')

@section('title', 'Edit Pengguna')

@section('content')
    <div
        x-data="{
            userId: {{ (int) $userId }},
            loading: true,
            loadError: '',
            summary: null,
            form: {
                name: '',
                email: '',
                password: '',
                password_confirmation: '',
                email_verified: false,
            },
            errors: {},
            generalError: '',
            submitting: false,

            async init() {
                await this.fetchUser();
            },

            async fetchUser() {
                this.loading = true;
                this.loadError = '';
                try {
                    const res = await axios.get(`/ajax/users/${this.userId}`);
                    const data = res.data?.data;
                    this.summary = data;
                    this.form.name = data?.name ?? '';
                    this.form.email = data?.email ?? '';
                    this.form.email_verified = Boolean(data?.email_verified);
                } catch (err) {
                    this.loadError = err.response?.status === 404
                        ? 'Data pengguna tidak ditemukan.'
                        : (err.response?.data?.message ?? 'Gagal memuat data pengguna.');
                } finally {
                    this.loading = false;
                }
            },

            async submit() {
                this.submitting = true;
                this.errors = {};
                this.generalError = '';
                try {
                    const res = await axios.put(`/ajax/users/${this.userId}`, this.form);
                    sessionStorage.setItem('flash_notice', JSON.stringify({
                        type: 'success',
                        message: res.data?.message ?? 'Data pengguna berhasil diperbarui.',
                    }));
                    window.location.href = res.data?.redirect ?? '{{ route('users.index') }}';
                } catch (err) {
                    if (err.response?.status === 422 && err.response?.data?.errors) {
                        this.errors = err.response.data.errors;
                    } else {
                        this.generalError = err.response?.data?.message ?? 'Gagal memperbarui pengguna.';
                    }
                    this.submitting = false;
                }
            }
        }"
    >
        {{-- Toolbar halaman --}}
        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-ink-900 dark:text-white">Edit Pengguna</h1>
                <nav class="mt-1 flex items-center gap-1.5 text-sm text-ink-400">
                    <a href="{{ route('dashboard') }}" class="hover:text-primary-500">Beranda</a>
                    <span class="size-1 rounded-full bg-ink-300"></span>
                    <a href="{{ route('users.index') }}" class="hover:text-primary-500">Daftar Pengguna</a>
                    <span class="size-1 rounded-full bg-ink-300"></span>
                    <span class="text-ink-600 dark:text-ink-300">Edit</span>
                </nav>
            </div>
            <a href="{{ route('users.index') }}" class="btn btn-light">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
                Kembali
            </a>
        </div>

        {{-- State error saat memuat --}}
        <div x-show="! loading && loadError" x-cloak class="card p-8 text-center">
            <p class="text-sm font-semibold text-rose-600 dark:text-rose-400" x-text="loadError"></p>
            <div class="mt-4 flex justify-center gap-2">
                <a href="{{ route('users.index') }}" class="btn btn-light">Kembali ke Daftar</a>
                <button type="button" @click="fetchUser()" class="btn btn-primary">Coba Lagi</button>
            </div>
        </div>

        <div x-show="loading || ! loadError" class="grid gap-6 xl:grid-cols-3">
            {{-- Form utama --}}
            <div class="card xl:col-span-2">
                <div class="card-header">
                    <div>
                        <h2 class="card-title">Perbarui Informasi Akun</h2>
                        <p class="text-xs text-ink-400">Ubah nama, email, status verifikasi, atau password pengguna.</p>
                    </div>
                </div>

                {{-- Skeleton form --}}
                <div x-show="loading" class="flex flex-col gap-5 p-6">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="h-10 animate-pulse rounded-lg bg-ink-100 dark:bg-ink-800"></div>
                        <div class="h-10 animate-pulse rounded-lg bg-ink-100 dark:bg-ink-800"></div>
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="h-10 animate-pulse rounded-lg bg-ink-100 dark:bg-ink-800"></div>
                        <div class="h-10 animate-pulse rounded-lg bg-ink-100 dark:bg-ink-800"></div>
                    </div>
                    <div class="h-16 animate-pulse rounded-xl bg-ink-100 dark:bg-ink-800"></div>
                </div>

                <form
                    x-show="! loading"
                    x-cloak
                    @submit.prevent="submit()"
                    class="p-6"
                    novalidate
                >
                    @include('app.users._form', ['isEdit' => true])

                    <div class="mt-6 flex items-center justify-end gap-2.5 border-t border-ink-100 pt-5 dark:border-ink-800">
                        <a href="{{ route('users.index') }}" class="btn btn-light">Batal</a>
                        <button type="submit" class="btn btn-primary" :disabled="submitting">
                            <svg x-show="submitting" x-cloak class="size-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                            <span x-text="submitting ? 'Menyimpan...' : 'Simpan Perubahan'">Simpan Perubahan</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Ringkasan akun --}}
            <div class="flex flex-col gap-5">
                <div class="card p-6">
                    <div x-show="loading" class="flex flex-col gap-4">
                        <div class="flex items-center gap-3.5">
                            <span class="size-12 shrink-0 animate-pulse rounded-xl bg-ink-100 dark:bg-ink-800"></span>
                            <div class="flex flex-1 flex-col gap-2">
                                <span class="h-4 w-28 animate-pulse rounded bg-ink-100 dark:bg-ink-800"></span>
                                <span class="h-3 w-36 animate-pulse rounded bg-ink-100 dark:bg-ink-800"></span>
                            </div>
                        </div>
                        <div class="h-24 animate-pulse rounded-lg bg-ink-100 dark:bg-ink-800"></div>
                    </div>

                    <div x-show="! loading && summary" x-cloak>
                        <div class="flex items-center gap-3.5">
                            <span
                                class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-primary-400 to-primary-600 text-base font-bold text-white"
                                x-text="summary?.initials"
                            ></span>
                            <div class="min-w-0">
                                <p class="truncate font-semibold text-ink-900 dark:text-white" x-text="summary?.name"></p>
                                <p class="truncate text-xs text-ink-400" x-text="summary?.email"></p>
                            </div>
                        </div>

                        <dl class="mt-5 flex flex-col gap-3 border-t border-dashed border-ink-100 pt-4 text-sm dark:border-ink-800">
                            <div class="flex items-center justify-between">
                                <dt class="text-ink-400">Status</dt>
                                <dd>
                                    <span x-show="summary?.email_verified" class="badge bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">Terverifikasi</span>
                                    <span x-show="! summary?.email_verified" class="badge bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400">Belum Verifikasi</span>
                                </dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-ink-400">Bergabung</dt>
                                <dd class="font-medium text-ink-700 dark:text-ink-200" x-text="summary?.created_date"></dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-ink-400">Terakhir diubah</dt>
                                <dd class="font-medium text-ink-700 dark:text-ink-200" x-text="summary?.updated_at_formatted"></dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
