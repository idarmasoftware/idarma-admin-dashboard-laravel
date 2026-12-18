@php
    $isEdit = $isEdit ?? false;
@endphp

<div x-data="{ showPassword: false, showConfirm: false }" class="flex flex-col gap-5">
    <div
        x-show="generalError"
        x-cloak
        role="alert"
        class="rounded-lg border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs font-medium text-rose-600 dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-300"
        x-text="generalError"
    ></div>

    <div class="grid gap-5 sm:grid-cols-2">
        {{-- Nama Lengkap --}}
        <div>
            <label for="name" class="mb-1.5 block text-sm font-medium text-ink-900 dark:text-white">
                Nama Lengkap <span class="text-rose-500">*</span>
            </label>
            <input
                id="name"
                type="text"
                name="name"
                x-model="form.name"
                required
                autofocus
                placeholder="Contoh: Rina Kartika"
                class="form-input"
                :class="errors.name && 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/10'"
            >
            <p x-show="errors.name" x-cloak class="mt-1.5 flex items-center gap-1 text-xs font-medium text-rose-500">
                <svg class="size-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
                <span x-text="errors.name?.[0]"></span>
            </p>
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-ink-900 dark:text-white">
                Alamat Email <span class="text-rose-500">*</span>
            </label>
            <input
                id="email"
                type="email"
                name="email"
                x-model="form.email"
                required
                placeholder="nama@perusahaan.com"
                class="form-input"
                :class="errors.email && 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/10'"
            >
            <p x-show="errors.email" x-cloak class="mt-1.5 flex items-center gap-1 text-xs font-medium text-rose-500">
                <svg class="size-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
                <span x-text="errors.email?.[0]"></span>
            </p>
        </div>
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        {{-- Password --}}
        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-ink-900 dark:text-white">
                Password @unless ($isEdit) <span class="text-rose-500">*</span> @endunless
            </label>
            <div class="relative">
                <input
                    id="password"
                    :type="showPassword ? 'text' : 'password'"
                    type="password"
                    name="password"
                    x-model="form.password"
                    autocomplete="new-password"
                    @required(! $isEdit)
                    placeholder="{{ $isEdit ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' }}"
                    class="form-input pr-10"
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
            @if ($isEdit)
                <p x-show="! errors.password" class="mt-1.5 text-xs text-ink-400">Biarkan kosong jika tidak ingin mengganti password.</p>
            @endif
            <p x-show="errors.password" x-cloak class="mt-1.5 flex items-center gap-1 text-xs font-medium text-rose-500">
                <svg class="size-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
                <span x-text="errors.password?.[0]"></span>
            </p>
        </div>

        {{-- Konfirmasi Password --}}
        <div>
            <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-ink-900 dark:text-white">
                Konfirmasi Password @unless ($isEdit) <span class="text-rose-500">*</span> @endunless
            </label>
            <div class="relative">
                <input
                    id="password_confirmation"
                    :type="showConfirm ? 'text' : 'password'"
                    type="password"
                    name="password_confirmation"
                    x-model="form.password_confirmation"
                    autocomplete="new-password"
                    @required(! $isEdit)
                    placeholder="Ulangi password"
                    class="form-input pr-10"
                >
                <button
                    type="button"
                    @click="showConfirm = ! showConfirm"
                    class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-ink-400 hover:text-primary-500"
                    :aria-label="showConfirm ? 'Sembunyikan konfirmasi password' : 'Tampilkan konfirmasi password'"
                >
                    <svg x-show="! showConfirm" class="size-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                    <svg x-show="showConfirm" x-cloak class="size-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Status verifikasi email --}}
    <div class="rounded-xl border border-dashed border-ink-200 bg-ink-50/70 p-4 dark:border-ink-700 dark:bg-ink-800/40">
        <label class="flex cursor-pointer items-start gap-3 select-none">
            <input
                type="checkbox"
                name="email_verified"
                x-model="form.email_verified"
                class="mt-0.5 size-4 rounded border-ink-300 accent-primary-500"
            >
            <span>
                <span class="block text-sm font-medium text-ink-900 dark:text-white">Tandai email terverifikasi</span>
                <span class="block text-xs text-ink-400">Aktifkan opsi ini agar akun langsung berstatus terverifikasi tanpa konfirmasi ulang.</span>
            </span>
        </label>
    </div>
</div>
