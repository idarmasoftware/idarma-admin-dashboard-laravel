@extends('app.layouts.index')

@section('title', 'Tambah Pengguna')

@section('content')
    {{-- Toolbar halaman --}}
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-ink-900 dark:text-white">Tambah Pengguna</h1>
            <nav class="mt-1 flex items-center gap-1.5 text-sm text-ink-400">
                <a href="{{ route('dashboard') }}" class="hover:text-primary-500">Beranda</a>
                <span class="size-1 rounded-full bg-ink-300"></span>
                <a href="{{ route('users.index') }}" class="hover:text-primary-500">Daftar Pengguna</a>
                <span class="size-1 rounded-full bg-ink-300"></span>
                <span class="text-ink-600 dark:text-ink-300">Tambah</span>
            </nav>
        </div>
        <a href="{{ route('users.index') }}" class="btn btn-light">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            Kembali
        </a>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        {{-- Form utama --}}
        <div class="card xl:col-span-2">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Informasi Akun</h2>
                    <p class="text-xs text-ink-400">Lengkapi data di bawah untuk membuat akun pengguna baru.</p>
                </div>
            </div>

            <form
                x-data="{
                    form: {
                        name: '',
                        email: '',
                        password: '',
                        password_confirmation: '',
                        email_verified: true,
                    },
                    errors: {},
                    generalError: '',
                    submitting: false,
                    async submit() {
                        this.submitting = true;
                        this.errors = {};
                        this.generalError = '';
                        try {
                            const res = await axios.post('{{ route('ajax.users.store') }}', this.form);
                            sessionStorage.setItem('flash_notice', JSON.stringify({
                                type: 'success',
                                message: res.data?.message ?? 'Pengguna berhasil ditambahkan.',
                            }));
                            window.location.href = res.data?.redirect ?? '{{ route('users.index') }}';
                        } catch (err) {
                            if (err.response?.status === 422 && err.response?.data?.errors) {
                                this.errors = err.response.data.errors;
                            } else {
                                this.generalError = err.response?.data?.message ?? 'Gagal menyimpan pengguna.';
                            }
                            this.submitting = false;
                        }
                    }
                }"
                @submit.prevent="submit()"
                class="p-6"
                novalidate
            >
                @include('app.users._form', ['isEdit' => false])

                <div class="mt-6 flex items-center justify-end gap-2.5 border-t border-ink-100 pt-5 dark:border-ink-800">
                    <a href="{{ route('users.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary" :disabled="submitting">
                        <svg x-show="submitting" x-cloak class="size-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                        <span x-text="submitting ? 'Menyimpan...' : 'Simpan Pengguna'">Simpan Pengguna</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- Panel panduan --}}
        <div class="flex flex-col gap-5">
            <div class="card p-6">
                <div class="flex items-center gap-3">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-primary-50 text-primary-500 dark:bg-primary-500/10">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/></svg>
                    </span>
                    <h3 class="text-sm font-semibold text-ink-900 dark:text-white">Panduan Keamanan</h3>
                </div>
                <ul class="mt-4 flex flex-col gap-2.5 text-xs leading-relaxed text-ink-500 dark:text-ink-400">
                    <li class="flex items-start gap-2">
                        <span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-primary-500"></span>
                        Gunakan alamat email aktif yang unik untuk setiap pengguna.
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-primary-500"></span>
                        Buat password minimal 8 karakter dengan kombinasi huruf dan angka.
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-primary-500"></span>
                        Password otomatis dienkripsi dengan aman sebelum disimpan ke database.
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection
