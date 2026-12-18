<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('app.layouts.head', ['title' => 'Masuk'])
    </head>
    <body class="min-h-screen bg-white font-sans text-ink-700 dark:bg-ink-950 dark:text-ink-300">
        <div class="flex min-h-screen">
            {{-- Kolom kiri: formulir --}}
            <div class="relative flex w-full flex-col px-6 py-8 sm:px-10 lg:w-1/2 xl:w-[46%]">
                <div class="flex items-center justify-between">
                    @include('app.layouts.logo')

                    <button
                        type="button"
                        x-data
                        @click="$store.theme.toggle()"
                        class="btn-icon"
                        aria-label="Ganti tema"
                    >
                        <svg x-show="! $store.theme.dark" class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z"/></svg>
                        <svg x-show="$store.theme.dark" x-cloak class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/></svg>
                    </button>
                </div>

                <div class="flex flex-1 items-center justify-center py-12">
                    <div class="w-full max-w-[400px] animate-fade-up">
                        <div class="mb-8 text-center">
                            <h1 class="text-2xl font-bold tracking-tight text-ink-900 dark:text-white">Selamat datang kembali 👋</h1>
                            <p class="mt-2 text-sm text-ink-500 dark:text-ink-400">Masuk untuk mengelola dashboard Anda.</p>
                        </div>

                        {{-- Tombol sosial (dekoratif) --}}
                        <div class="grid grid-cols-2 gap-3">
                            <button type="button" class="btn btn-light w-full">
                                <svg class="size-4" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.27c0-.79-.07-1.54-.2-2.27H12v4.3h6.46a5.52 5.52 0 0 1-2.4 3.62v3h3.88c2.27-2.09 3.56-5.17 3.56-8.65Z"/><path fill="#34A853" d="M12 24c3.24 0 5.96-1.07 7.94-2.9l-3.88-3c-1.07.72-2.45 1.15-4.06 1.15-3.13 0-5.78-2.11-6.72-4.95H1.27v3.1A12 12 0 0 0 12 24Z"/><path fill="#FBBC05" d="M5.28 14.3a7.2 7.2 0 0 1 0-4.6V6.6H1.27a12 12 0 0 0 0 10.8l4.01-3.1Z"/><path fill="#EA4335" d="M12 4.75c1.76 0 3.34.61 4.59 1.8l3.44-3.44A11.97 11.97 0 0 0 1.27 6.6l4.01 3.1C6.22 6.86 8.87 4.75 12 4.75Z"/></svg>
                                Google
                            </button>
                            <button type="button" class="btn btn-light w-full">
                                <svg class="size-4 text-ink-900 dark:text-white" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.37 1.43c0 1.14-.42 2.2-1.25 3.06-.9.94-1.98 1.48-3.15 1.39a3.4 3.4 0 0 1-.02-.42c0-1.1.48-2.27 1.3-3.13.42-.44.94-.8 1.58-1.08.64-.28 1.24-.43 1.8-.46.02.21.04.43.04.64Zm4.1 15.83c-.33.77-.73 1.48-1.18 2.13-.62.88-1.13 1.5-1.52 1.84-.61.56-1.27.85-1.97.87-.5 0-1.1-.15-1.81-.44-.71-.29-1.36-.43-1.96-.43-.63 0-1.3.14-2.02.43-.72.3-1.3.45-1.74.46-.67.03-1.35-.27-2.02-.89-.43-.37-.96-1.02-1.6-1.93a13.3 13.3 0 0 1-1.7-3.37 12.3 12.3 0 0 1-.71-4.02c0-1.48.32-2.76.96-3.83a5.63 5.63 0 0 1 2-2.03 5.4 5.4 0 0 1 2.72-.77c.53 0 1.23.17 2.1.49.86.32 1.42.49 1.66.49.18 0 .8-.2 1.85-.58.99-.36 1.83-.5 2.52-.45 1.86.15 3.26.89 4.19 2.21-1.67 1.01-2.49 2.43-2.47 4.25.02 1.42.53 2.6 1.54 3.54.46.43.97.77 1.54 1.01-.12.36-.26.7-.4 1.04Z"/></svg>
                                Apple
                            </button>
                        </div>

                        <div class="my-6 flex items-center gap-3 text-xs font-medium text-ink-400">
                            <span class="h-px flex-1 bg-ink-100 dark:bg-ink-800"></span>
                            atau masuk dengan email
                            <span class="h-px flex-1 bg-ink-100 dark:bg-ink-800"></span>
                        </div>

                        <form
                            x-data="{
                                form: {
                                    email: '',
                                    password: '',
                                    remember: false,
                                },
                                errors: {},
                                generalError: '',
                                submitting: false,
                                showPassword: false,
                                async submit() {
                                    this.submitting = true;
                                    this.errors = {};
                                    this.generalError = '';
                                    try {
                                        const res = await axios.post('{{ route('ajax.login') }}', this.form);
                                        const userName = res.data?.user?.name;
                                        const redirectUrl = res.data?.redirect ?? '{{ route('dashboard') }}';
                                        this.$store.toast.success(
                                            'Login Berhasil',
                                            userName
                                                ? `Selamat datang kembali, ${userName}! Mengalihkan ke dashboard...`
                                                : 'Mengalihkan ke dashboard...',
                                            1200
                                        );
                                        setTimeout(() => {
                                            window.location.href = redirectUrl;
                                        }, 1200);
                                    } catch (err) {
                                        if (err.response?.status === 422 && err.response?.data?.errors) {
                                            this.errors = err.response.data.errors;
                                        } else {
                                            this.generalError = err.response?.data?.message ?? 'Terjadi kesalahan saat memproses login.';
                                            this.$store.toast.error('Login Gagal', this.generalError);
                                        }
                                        this.submitting = false;
                                    }
                                }
                            }"
                            @submit.prevent="submit()"
                            class="flex flex-col gap-5"
                            novalidate
                        >
                            <div
                                x-show="generalError"
                                x-cloak
                                role="alert"
                                class="rounded-lg border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs font-medium text-rose-600 dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-300"
                                x-text="generalError"
                            ></div>

                            <div>
                                <label for="email" class="mb-1.5 block text-sm font-medium text-ink-900 dark:text-white">Email</label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-ink-400">
                                        <svg class="size-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
                                    </span>
                                    <input
                                        id="email"
                                        type="email"
                                        name="email"
                                        x-model="form.email"
                                        autocomplete="username"
                                        autofocus
                                        placeholder="nama@perusahaan.com"
                                        class="form-input pl-10"
                                        :class="errors.email && 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/10'"
                                    >
                                </div>
                                <p x-show="errors.email" x-cloak class="mt-1.5 flex items-center gap-1 text-xs font-medium text-rose-500">
                                    <svg class="size-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
                                    <span x-text="errors.email?.[0]"></span>
                                </p>
                            </div>

                            <div>
                                <div class="mb-1.5 flex items-center justify-between">
                                    <label for="password" class="block text-sm font-medium text-ink-900 dark:text-white">Password</label>
                                    <a href="#" class="text-xs font-medium text-primary-500 hover:text-primary-600">Lupa password?</a>
                                </div>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-ink-400">
                                        <svg class="size-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/></svg>
                                    </span>
                                    <input
                                        id="password"
                                        :type="showPassword ? 'text' : 'password'"
                                        type="password"
                                        name="password"
                                        x-model="form.password"
                                        autocomplete="current-password"
                                        placeholder="Masukkan password"
                                        class="form-input px-10"
                                        :class="errors.password && 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/10'"
                                    >
                                    <button
                                        type="button"
                                        @click="showPassword = ! showPassword"
                                        class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-ink-400 hover:text-primary-500"
                                        :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                                    >
                                        <svg x-show="! showPassword" class="size-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                        <svg x-show="showPassword" x-cloak class="size-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                                    </button>
                                </div>
                                <p x-show="errors.password" x-cloak class="mt-1.5 flex items-center gap-1 text-xs font-medium text-rose-500">
                                    <svg class="size-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
                                    <span x-text="errors.password?.[0]"></span>
                                </p>
                            </div>

                            <label class="flex cursor-pointer items-center gap-2.5 text-sm text-ink-600 select-none dark:text-ink-400">
                                <input type="checkbox" name="remember" x-model="form.remember" class="size-4 rounded border-ink-300 accent-primary-500">
                                Ingat saya selama 30 hari
                            </label>

                            <button type="submit" class="btn btn-primary w-full py-3" :disabled="submitting">
                                <svg x-show="submitting" x-cloak class="size-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                                <span x-text="submitting ? 'Memproses...' : 'Masuk'">Masuk</span>
                            </button>
                        </form>

                        <p class="mt-6 text-center text-sm text-ink-500 dark:text-ink-400">
                            Belum punya akun?
                            <a href="#" class="font-semibold text-primary-500 hover:text-primary-600">Hubungi administrator</a>
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-ink-400">
                    <span>&copy; {{ date('Y') }} {{ config('app.name') }}. Hak cipta dilindungi.</span>
                    <div class="flex gap-4">
                        <a href="#" class="hover:text-primary-500">Syarat</a>
                        <a href="#" class="hover:text-primary-500">Privasi</a>
                        <a href="#" class="hover:text-primary-500">Bantuan</a>
                    </div>
                </div>
            </div>

            {{-- Kolom kanan: panel brand --}}
            <div class="relative hidden overflow-hidden bg-gradient-to-br from-primary-600 via-primary-700 to-ink-900 lg:flex lg:w-1/2 xl:w-[54%]">
                {{-- Dekorasi latar --}}
                <div class="absolute inset-0 opacity-[0.07] [background-image:linear-gradient(white_1px,transparent_1px),linear-gradient(90deg,white_1px,transparent_1px)] [background-size:40px_40px]"></div>
                <div class="absolute -top-32 -right-32 size-96 rounded-full bg-primary-400/40 blur-3xl"></div>
                <div class="absolute -bottom-40 -left-20 size-[28rem] rounded-full bg-indigo-500/30 blur-3xl"></div>

                <div class="relative z-10 flex w-full flex-col justify-center px-12 py-16 xl:px-20">
                    {{-- Mockup dashboard --}}
                    <div class="relative mx-auto mb-14 w-full max-w-lg">
                        <div class="rounded-2xl border border-white/15 bg-white/10 p-5 shadow-2xl backdrop-blur-md">
                            <div class="mb-4 flex items-center justify-between">
                                <div>
                                    <p class="text-xs text-white/60">Total Pendapatan</p>
                                    <p class="text-2xl font-bold text-white">Rp 248,6 Jt</p>
                                </div>
                                <span class="badge bg-emerald-400/20 text-emerald-200">▲ 12,4%</span>
                            </div>
                            <svg viewBox="0 0 400 120" class="h-28 w-full" preserveAspectRatio="none">
                                <defs>
                                    <linearGradient id="loginArea" x1="0" x2="0" y1="0" y2="1">
                                        <stop offset="0%" stop-color="#fff" stop-opacity=".35"/>
                                        <stop offset="100%" stop-color="#fff" stop-opacity="0"/>
                                    </linearGradient>
                                </defs>
                                <path d="M0 95 C40 90 60 60 100 65 S160 95 200 70 S260 20 300 35 S360 55 400 15 V120 H0Z" fill="url(#loginArea)"/>
                                <path d="M0 95 C40 90 60 60 100 65 S160 95 200 70 S260 20 300 35 S360 55 400 15" fill="none" stroke="#fff" stroke-width="2.5"/>
                            </svg>
                            <div class="mt-4 grid grid-cols-3 gap-3">
                                @foreach ([['Pesanan', '1.284'], ['Pelanggan', '892'], ['Konversi', '3,8%']] as [$label, $value])
                                    <div class="rounded-xl bg-white/10 p-3">
                                        <p class="text-[11px] text-white/60">{{ $label }}</p>
                                        <p class="text-sm font-semibold text-white">{{ $value }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Kartu melayang --}}
                        <div class="absolute -top-6 -right-6 flex animate-float items-center gap-3 rounded-xl bg-white p-3 pr-5 shadow-soft">
                            <span class="flex size-9 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600">
                                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                            </span>
                            <div>
                                <p class="text-xs font-semibold text-ink-900">Pembayaran diterima</p>
                                <p class="text-[11px] text-ink-500">Baru saja</p>
                            </div>
                        </div>
                        <div class="absolute -bottom-8 -left-8 flex animate-float items-center gap-2 rounded-xl bg-white p-3 shadow-soft [animation-delay:1.5s]">
                            <div class="flex -space-x-2">
                                @foreach (['bg-amber-400', 'bg-rose-400', 'bg-violet-400'] as $color)
                                    <span class="size-7 rounded-full border-2 border-white {{ $color }}"></span>
                                @endforeach
                            </div>
                            <p class="text-xs font-semibold text-ink-900">+24 tim aktif</p>
                        </div>
                    </div>

                    <div class="mx-auto max-w-lg text-center">
                        <h2 class="text-3xl leading-tight font-bold text-white xl:text-4xl">Kelola bisnis Anda lebih cepat &amp; cerdas</h2>
                        <p class="mt-4 text-base leading-relaxed text-white/70">Pantau performa, analisis data secara real-time, dan ambil keputusan tepat dari satu dashboard yang terpadu.</p>
                    </div>
                </div>
            </div>
        </div>
        <x-toast-container />
    </body>
</html>
