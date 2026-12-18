<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('app.layouts.head', ['title' => $title ?? View::getSection('title')])
        @stack('style-css')
    </head>
    <body
        x-data="{
            sidebarOpen: false,
            sidebarHovered: false,
            sidebarCollapsed: document.documentElement.classList.contains('sidebar-collapsed'),
            toggleCollapse() {
                this.sidebarCollapsed = ! this.sidebarCollapsed;
                this.sidebarHovered = false;
                document.documentElement.classList.toggle('sidebar-collapsed', this.sidebarCollapsed);
                localStorage.setItem('sidebarCollapsed', this.sidebarCollapsed);
            }
        }"
        :class="sidebarOpen && 'max-lg:overflow-hidden'"
        @keydown.escape.window="sidebarOpen = false"
        @resize.window="if (window.innerWidth >= 1024) sidebarOpen = false"
        class="min-h-screen bg-ink-50 font-sans text-ink-700 dark:bg-ink-950 dark:text-ink-300"
    >
        @include('app.layouts.sidebar')

        <div class="flex min-h-screen flex-col transition-[padding] duration-300 lg:pl-[265px] lg:sidebar-collapsed:pl-[80px]">
            @include('app.layouts.header')

            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                @if (session('success') || session('error'))
                    @php
                        $isError = session()->has('error');
                        $flashMessage = $isError ? session('error') : session('success');
                    @endphp
                    <div
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition.opacity.duration.200ms
                        role="alert"
                        @class([
                            'mb-6 flex items-center justify-between gap-3 rounded-xl border px-4 py-3 text-sm font-medium',
                            'border-rose-200 bg-rose-50 text-rose-700 dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-300' => $isError,
                            'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-300' => ! $isError,
                        ])
                    >
                        <div class="flex items-center gap-2.5">
                            @if ($isError)
                                <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
                            @else
                                <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                            @endif
                            <span>{{ $flashMessage }}</span>
                        </div>
                        <button type="button" @click="show = false" class="rounded-lg p-1 opacity-70 transition hover:opacity-100" aria-label="Tutup notifikasi">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                @endif

                @yield('content')
            </main>

            @include('app.layouts.footer')
        </div>

        <x-toast-container />
        <x-confirm-modal />

        @stack('script-js')
    </body>
</html>
