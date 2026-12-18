<div
    x-data
    class="pointer-events-none fixed top-5 right-5 z-[100] flex w-[calc(100%-2.5rem)] max-w-sm flex-col gap-3"
    aria-live="polite"
    aria-atomic="true"
>
    <template x-for="item in $store.toast.items" :key="item.id">
        <div
            x-show="item.visible"
            x-transition:enter="transition duration-300 ease-out"
            x-transition:enter-start="translate-x-6 scale-95 opacity-0"
            x-transition:enter-end="translate-x-0 scale-100 opacity-100"
            x-transition:leave="transition duration-200 ease-in"
            x-transition:leave-start="translate-x-0 scale-100 opacity-100"
            x-transition:leave-end="translate-x-6 scale-95 opacity-0"
            role="status"
            class="pointer-events-auto relative overflow-hidden rounded-2xl border border-ink-100 bg-white/95 p-4 shadow-soft backdrop-blur-md dark:border-ink-800 dark:bg-ink-900/95"
        >
            <div class="flex items-start gap-3.5">
                {{-- Ikon status --}}
                <span
                    class="flex size-10 shrink-0 items-center justify-center rounded-xl"
                    :class="{
                        'bg-emerald-50 text-emerald-500 ring-1 ring-emerald-500/20 dark:bg-emerald-500/15 dark:text-emerald-400': item.type === 'success',
                        'bg-rose-50 text-rose-500 ring-1 ring-rose-500/20 dark:bg-rose-500/15 dark:text-rose-400': item.type === 'error',
                        'bg-amber-50 text-amber-500 ring-1 ring-amber-500/20 dark:bg-amber-500/15 dark:text-amber-400': item.type === 'warning',
                        'bg-primary-50 text-primary-500 ring-1 ring-primary-500/20 dark:bg-primary-500/15 dark:text-primary-400': item.type === 'info',
                    }"
                >
                    <svg x-show="item.type === 'success'" class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    <svg x-show="item.type === 'error'" class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    <svg x-show="item.type === 'warning'" class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>
                    <svg x-show="item.type === 'info'" class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/></svg>
                </span>

                {{-- Teks --}}
                <div class="min-w-0 flex-1 pt-0.5">
                    <p x-show="item.title" class="text-sm leading-snug font-semibold text-ink-900 dark:text-white" x-text="item.title"></p>
                    <p x-show="item.message" class="mt-0.5 text-xs leading-relaxed text-ink-500 dark:text-ink-400" x-text="item.message"></p>
                </div>

                {{-- Tombol tutup --}}
                <button
                    type="button"
                    @click="$store.toast.dismiss(item.id)"
                    class="-mt-1 -mr-1 inline-flex size-7 shrink-0 cursor-pointer items-center justify-center rounded-lg text-ink-400 transition hover:bg-ink-100 hover:text-ink-700 dark:hover:bg-ink-800 dark:hover:text-ink-200"
                    aria-label="Tutup notifikasi"
                >
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Bar progres otomatis --}}
            <div x-show="item.duration > 0" class="absolute inset-x-0 bottom-0 h-[3px] bg-ink-100/80 dark:bg-ink-800">
                <div
                    class="h-full origin-left animate-toast-progress"
                    :class="{
                        'bg-emerald-500': item.type === 'success',
                        'bg-rose-500': item.type === 'error',
                        'bg-amber-500': item.type === 'warning',
                        'bg-primary-500': item.type === 'info',
                    }"
                    :style="`animation-duration: ${item.duration}ms`"
                ></div>
            </div>
        </div>
    </template>
</div>
