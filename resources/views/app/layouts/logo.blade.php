{{-- Logo aplikasi. Gunakan: @include('app.layouts.logo', ['dark' => false]) --}}
<a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
    <span class="relative flex size-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-primary-400 to-primary-600 shadow-lg shadow-primary-500/30">
        <svg viewBox="0 0 24 24" fill="none" class="size-5 text-white" aria-hidden="true">
            <path d="M5 4h4v16H5z" fill="currentColor" opacity=".55"/>
            <path d="M11 4h3.5a5.5 5.5 0 0 1 0 11H11z" fill="currentColor"/>
            <circle cx="16.5" cy="18.5" r="1.8" fill="currentColor"/>
        </svg>
    </span>
    <span @class([
        'sidebar-label text-lg font-bold tracking-tight',
        'text-white' => $light ?? false,
        'text-ink-900 dark:text-white' => ! ($light ?? false),
    ])>Idarma<span class="text-primary-500">.</span></span>
</a>
