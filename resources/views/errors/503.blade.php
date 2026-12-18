<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('app.layouts.head', ['title' => 'Pemeliharaan Sistem'])
    </head>
    <body class="relative flex min-h-screen flex-col overflow-x-hidden bg-ink-50 font-sans text-ink-700 dark:bg-ink-950 dark:text-ink-300">
        {{-- Latar geometris halus --}}
        <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
            <div class="absolute inset-0 opacity-[0.45] [background-image:linear-gradient(var(--color-ink-200)_1px,transparent_1px),linear-gradient(90deg,var(--color-ink-200)_1px,transparent_1px)] [background-size:48px_48px] [mask-image:radial-gradient(ellipse_at_center,black_30%,transparent_75%)] dark:opacity-[0.12]"></div>
            <div class="absolute -top-32 left-1/2 size-[32rem] -translate-x-1/2 rounded-full bg-primary-500/12 blur-3xl dark:bg-primary-500/15"></div>
            <div class="absolute -right-24 -bottom-32 size-96 rounded-full bg-indigo-500/10 blur-3xl dark:bg-indigo-500/10"></div>
        </div>

        {{-- Header ringkas --}}
        <header class="mx-auto flex w-full max-w-5xl items-center justify-between px-6 py-6 sm:px-8">
            <div class="flex items-center gap-2.5">
                <span class="relative flex size-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-primary-400 to-primary-600 shadow-lg shadow-primary-500/30">
                    <svg viewBox="0 0 24 24" fill="none" class="size-5 text-white" aria-hidden="true">
                        <path d="M5 4h4v16H5z" fill="currentColor" opacity=".55"/>
                        <path d="M11 4h3.5a5.5 5.5 0 0 1 0 11H11z" fill="currentColor"/>
                        <circle cx="16.5" cy="18.5" r="1.8" fill="currentColor"/>
                    </svg>
                </span>
                <span class="text-lg font-bold tracking-tight text-ink-900 dark:text-white">Idarma<span class="text-primary-500">.</span></span>
            </div>

            <div class="flex items-center gap-3">
                <span class="hidden items-center gap-2 rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700 sm:inline-flex dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-300">
                    <span class="relative flex size-2">
                        <span class="absolute inline-flex size-full animate-ping rounded-full bg-amber-400 opacity-75"></span>
                        <span class="relative inline-flex size-2 rounded-full bg-amber-500"></span>
                    </span>
                    Pemeliharaan Terjadwal
                </span>

                <button
                    type="button"
                    x-data
                    @click="$store.theme.toggle()"
                    class="btn-icon border border-ink-200/80 bg-white dark:border-ink-800 dark:bg-ink-900"
                    aria-label="Ganti tema"
                >
                    <svg x-show="! $store.theme.dark" class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z"/></svg>
                    <svg x-show="$store.theme.dark" x-cloak class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/></svg>
                </button>
            </div>
        </header>

        {{-- Konten utama --}}
        <main class="flex flex-1 items-center justify-center px-4 py-8 sm:px-6">
            <section
                x-data="{
                    reloading: false,
                    reload() {
                        this.reloading = true;
                        window.location.reload();
                    }
                }"
                class="w-full max-w-2xl animate-fade-up overflow-hidden rounded-2xl border border-ink-100 bg-white shadow-soft dark:border-ink-800 dark:bg-ink-900"
            >
                {{-- Aksen bar atas --}}
                <div class="h-1.5 w-full bg-gradient-to-r from-primary-600 via-primary-400 to-indigo-500"></div>

                <div class="px-6 py-10 text-center sm:px-12 sm:py-12">
                    {{-- Ikon status berlapis --}}
                    <div class="relative mx-auto mb-7 flex size-20 items-center justify-center">
                        <span class="absolute inset-0 rounded-2xl bg-primary-500/10 ring-1 ring-primary-500/20"></span>
                        <span class="relative flex size-14 items-center justify-center rounded-xl bg-gradient-to-br from-primary-500 to-primary-700 text-white shadow-lg shadow-primary-500/30">
                            <svg class="size-7" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z"/>
                            </svg>
                        </span>
                    </div>

                    <p class="text-xs font-semibold tracking-[0.18em] text-primary-500 uppercase">
                        Pemberitahuan Layanan &bull; HTTP 503
                    </p>

                    <h1 class="mt-2.5 text-2xl font-bold tracking-tight text-ink-900 sm:text-3xl dark:text-white">
                        Pemeliharaan Sistem Terjadwal
                    </h1>

                    <p class="mx-auto mt-4 max-w-lg text-sm leading-relaxed text-ink-500 sm:text-[15px] dark:text-ink-400">
                        Saat ini kami sedang melakukan pemeliharaan dan peningkatan infrastruktur guna menjaga keandalan, keamanan, serta performa layanan. Seluruh data Anda tetap aman dan layanan akan segera kembali beroperasi secara normal.
                    </p>

                    {{-- Ringkasan informasi formal --}}
                    <div class="mt-8 grid gap-3 text-left sm:grid-cols-3">
                        <div class="rounded-xl border border-ink-100 bg-ink-50/70 p-4 dark:border-ink-800 dark:bg-ink-800/40">
                            <p class="text-[11px] font-semibold tracking-wider text-ink-400 uppercase">Status Layanan</p>
                            <p class="mt-1.5 flex items-center gap-2 text-sm font-semibold text-ink-900 dark:text-white">
                                <span class="size-2 rounded-full bg-amber-500"></span>
                                Dalam Pemeliharaan
                            </p>
                        </div>

                        <div class="rounded-xl border border-ink-100 bg-ink-50/70 p-4 dark:border-ink-800 dark:bg-ink-800/40">
                            <p class="text-[11px] font-semibold tracking-wider text-ink-400 uppercase">Estimasi Selesai</p>
                            <p class="mt-1.5 text-sm font-semibold text-ink-900 dark:text-white">
                                Segera Kembali Online
                            </p>
                        </div>

                        <div class="rounded-xl border border-ink-100 bg-ink-50/70 p-4 dark:border-ink-800 dark:bg-ink-800/40">
                            <p class="text-[11px] font-semibold tracking-wider text-ink-400 uppercase">Integritas Data</p>
                            <p class="mt-1.5 flex items-center gap-1.5 text-sm font-semibold text-emerald-600 dark:text-emerald-400">
                                <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/></svg>
                                Terjaga &amp; Aman
                            </p>
                        </div>
                    </div>

                    {{-- Aksi --}}
                    <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                        <button
                            type="button"
                            @click="reload()"
                            :disabled="reloading"
                            class="btn btn-primary w-full px-6 py-2.5 sm:w-auto"
                        >
                            <svg class="size-4" :class="reloading && 'animate-spin'" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                            <span x-text="reloading ? 'Memeriksa status...' : 'Muat Ulang Halaman'">Muat Ulang Halaman</span>
                        </button>

                        <a
                            href="mailto:support@idarma.test?subject=Bantuan%20Pemeliharaan%20Sistem"
                            class="btn btn-light w-full px-6 py-2.5 sm:w-auto"
                        >
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
                            Hubungi Tim Dukungan
                        </a>
                    </div>
                </div>

                {{-- Footer dalam kartu --}}
                <div class="border-t border-ink-100 bg-ink-50/60 px-6 py-4 text-center text-xs text-ink-400 dark:border-ink-800 dark:bg-ink-950/40">
                    Terima kasih atas kesabaran dan pengertian Anda. Untuk informasi mendesak, silakan hubungi
                    <a href="mailto:support@idarma.test" class="font-medium text-primary-500 hover:text-primary-600">support@idarma.test</a>.
                </div>
            </section>
        </main>

        {{-- Footer halaman --}}
        <footer class="mx-auto flex w-full max-w-5xl flex-col items-center justify-between gap-2 px-6 py-6 text-xs text-ink-400 sm:flex-row sm:px-8">
            <p>&copy; {{ date('Y') }} <span class="font-medium text-ink-600 dark:text-ink-300">{{ config('app.name') }}</span>. Hak cipta dilindungi.</p>
            <p>Sistem Informasi &amp; Layanan Operasional</p>
        </footer>
    </body>
</html>
