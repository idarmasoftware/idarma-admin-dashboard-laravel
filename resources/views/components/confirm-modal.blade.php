<div
    x-data
    x-show="$store.confirm.open"
    x-cloak
    @keydown.escape.window="$store.confirm.cancel()"
    class="fixed inset-0 z-[110] flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="confirm-modal-title"
>
    {{-- Backdrop blur --}}
    <div
        x-show="$store.confirm.open"
        x-transition:enter="transition duration-200 ease-out"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition duration-150 ease-in"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="$store.confirm.cancel()"
        class="fixed inset-0 cursor-pointer bg-ink-950/60 backdrop-blur-sm"
    ></div>

    {{-- Kartu modal bergaya SweetAlert2 --}}
    <div
        x-show="$store.confirm.open"
        x-transition:enter="transition duration-250 ease-out"
        x-transition:enter-start="scale-90 opacity-0"
        x-transition:enter-end="scale-100 opacity-100"
        x-transition:leave="transition duration-150 ease-in"
        x-transition:leave-start="scale-100 opacity-100"
        x-transition:leave-end="scale-95 opacity-0"
        class="relative z-10 w-full max-w-[420px] overflow-hidden rounded-2xl border border-ink-100 bg-white p-7 text-center shadow-2xl dark:border-ink-800 dark:bg-ink-900"
    >
        {{-- Dekorasi cahaya lembut di atas --}}
        <div
            class="pointer-events-none absolute -top-24 left-1/2 size-48 -translate-x-1/2 rounded-full opacity-20 blur-3xl"
            :class="{
                'bg-rose-500': $store.confirm.type === 'danger',
                'bg-amber-500': $store.confirm.type === 'warning',
                'bg-primary-500': $store.confirm.type === 'info',
                'bg-emerald-500': $store.confirm.type === 'success',
            }"
        ></div>

        {{-- Tombol tutup pojok kanan atas --}}
        <button
            type="button"
            @click="$store.confirm.cancel()"
            :disabled="$store.confirm.loading"
            class="absolute top-4 right-4 inline-flex size-8 cursor-pointer items-center justify-center rounded-lg text-ink-400 transition hover:bg-ink-100 hover:text-ink-700 disabled:cursor-not-allowed disabled:opacity-40 dark:hover:bg-ink-800 dark:hover:text-ink-200"
            aria-label="Tutup dialog"
        >
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
        </button>

        {{-- Ikon melingkar berlapis --}}
        <div class="relative mx-auto mb-5 flex size-20 items-center justify-center">
            <span
                class="absolute inset-0 rounded-full opacity-20"
                :class="{
                    'bg-rose-500': $store.confirm.type === 'danger',
                    'bg-amber-500': $store.confirm.type === 'warning',
                    'bg-primary-500': $store.confirm.type === 'info',
                    'bg-emerald-500': $store.confirm.type === 'success',
                }"
            ></span>
            <span
                class="relative flex size-14 items-center justify-center rounded-full shadow-sm"
                :class="{
                    'bg-rose-50 text-rose-500 ring-1 ring-rose-500/20 dark:bg-rose-500/15 dark:text-rose-400': $store.confirm.type === 'danger',
                    'bg-amber-50 text-amber-500 ring-1 ring-amber-500/20 dark:bg-amber-500/15 dark:text-amber-400': $store.confirm.type === 'warning',
                    'bg-primary-50 text-primary-500 ring-1 ring-primary-500/20 dark:bg-primary-500/15 dark:text-primary-400': $store.confirm.type === 'info',
                    'bg-emerald-50 text-emerald-500 ring-1 ring-emerald-500/20 dark:bg-emerald-500/15 dark:text-emerald-400': $store.confirm.type === 'success',
                }"
            >
                <svg x-show="$store.confirm.type === 'danger'" class="size-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/></svg>
                <svg x-show="$store.confirm.type === 'warning'" class="size-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>
                <svg x-show="$store.confirm.type === 'info'" class="size-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/></svg>
                <svg x-show="$store.confirm.type === 'success'" class="size-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
            </span>
        </div>

        {{-- Judul & pesan --}}
        <h2 id="confirm-modal-title" class="text-lg font-bold tracking-tight text-ink-900 dark:text-white" x-text="$store.confirm.title"></h2>
        <p class="mt-2 text-sm leading-relaxed text-ink-500 dark:text-ink-400" x-text="$store.confirm.message"></p>

        {{-- Tombol aksi --}}
        <div class="mt-7 grid grid-cols-2 gap-3">
            <button
                type="button"
                @click="$store.confirm.cancel()"
                :disabled="$store.confirm.loading"
                class="btn btn-light w-full py-2.5"
                x-text="$store.confirm.cancelText"
            ></button>

            <button
                type="button"
                @click="$store.confirm.proceed()"
                :disabled="$store.confirm.loading"
                class="btn w-full py-2.5 text-white shadow-sm"
                :class="{
                    'bg-rose-500 shadow-rose-500/30 hover:bg-rose-600 focus-visible:ring-rose-500/25': $store.confirm.type === 'danger',
                    'bg-amber-500 shadow-amber-500/30 hover:bg-amber-600 focus-visible:ring-amber-500/25': $store.confirm.type === 'warning',
                    'bg-primary-500 shadow-primary-500/30 hover:bg-primary-600 focus-visible:ring-primary-500/25': $store.confirm.type === 'info',
                    'bg-emerald-500 shadow-emerald-500/30 hover:bg-emerald-600 focus-visible:ring-emerald-500/25': $store.confirm.type === 'success',
                }"
            >
                <svg x-show="$store.confirm.loading" x-cloak class="size-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                <span x-text="$store.confirm.loading ? 'Memproses...' : $store.confirm.confirmText"></span>
            </button>
        </div>
    </div>
</div>
