# AGENTS.md — Catatan Proyek Idarma Admin Dashboard

## Aturan Arsitektur & UI (Wajib — Berlaku Otomatis untuk Semua Fitur Baru)
- **Standar Desain & Tampilan (Modern, Formal, Profesional, Premium)**:
  - Setiap halaman, komponen, modal, form, dan tabel **WAJIB** dirancang dengan tampilan **modern, formal, profesional, dan premium** bergaya **Metronic** secara default tanpa perlu diminta ulang oleh pengguna.
  - Selalu gunakan sistem desain yang sudah ada di `resources/css/app.css`: palet `primary-*` (#1b84ff) & `ink-*`, font **Inter**, komponen `.card`, `.card-header`, `.card-title`, `.btn`, `.btn-primary`, `.btn-light`, `.btn-icon`, `.form-input`, `.badge`, `.menu-link`, shadow lembut (`shadow-card` / `shadow-soft`), dan animasi halus (`animate-fade-up`).
  - Selalu dukung **Dark Mode** (`dark:`) secara penuh dan responsif di seluruh ukuran layar (mobile, tablet, desktop).
  - Gunakan **Bahasa Indonesia yang formal, rapi, dan jelas** untuk semua teks antarmuka, label, tombol, pesan validasi, dan notifikasi.
- **Konsep Render-First + AJAX**:
  - `routes/web.php` **HANYA** untuk merender halaman (view) dan redirect (mis. `Route::view`, `Route::redirect`). Jangan menaruh query data berat atau action `POST`/`PUT`/`PATCH`/`DELETE` di `routes/web.php`.
  - **Semua action & pengambilan data** (`GET` data, `POST`, `PUT`, `PATCH`, `DELETE`, dan aksi lainnya selain render view) **WAJIB** ditempatkan di `routes/ajax.php` (prefix `/ajax`, nama route `ajax.*`) dengan controller di `app/Http/Controllers/Ajax/*` yang mengembalikan JSON.
  - Halaman dirender terlebih dahulu (tampilkan shell/skeleton loading), lalu data dimuat dari `/ajax/*` menggunakan `axios` + Alpine.js.
  - `bootstrap/app.php` memastikan semua error pada `/ajax/*` selalu dikembalikan sebagai JSON (`shouldRenderJsonWhen`).
- **Kursor Interaktif (`cursor-pointer`)**:
  - Semua tombol (`<button>`), tautan, dropdown, checkbox/radio, tab, maupun elemen kustom apa pun yang bisa diklik (mis. card/row/div dengan `@click`) **WAJIB** menggunakan `cursor-pointer` (dan `disabled:cursor-not-allowed` saat nonaktif).
  - Aturan dasar global sudah diterapkan di `@layer base` pada `resources/css/app.css` untuk elemen interaktif standar (`button`, `[role="button"]`, `a[href]`, `select`, `summary`, `label[for]`, `checkbox`, `radio`) serta pada `.btn`, `.btn-icon`, dan `.menu-link`. Untuk elemen kustom non-standar yang bisa diklik, selalu tambahkan kelas `cursor-pointer` secara eksplisit.
- **Notifikasi Toast & Modal Konfirmasi (Ala SweetAlert2)**:
  - Gunakan komponen global `<x-toast-container />` (`$store.toast`) untuk notifikasi hasil aksi (`success`, `error`, `warning`, `info`) dan `<x-confirm-modal />` (`$store.confirm.ask(...)`) untuk aksi konfirmasi/destruktif (mis. logout, hapus data, dll.).
  - Untuk aksi yang berujung perpindahan halaman (mis. login → dashboard, logout → login), **tampilkan toast terlebih dahulu** di halaman saat ini sebelum redirect ke halaman tujuan.

## Stack
- Laravel 13 (PHP ≥ 8.4, via Herd), SQLite, session driver `database`.
- Tailwind CSS v4 (konfigurasi CSS-first di `resources/css/app.css`), Alpine.js 3, Axios (`Accept: application/json`, `X-Requested-With: XMLHttpRequest`, `X-CSRF-TOKEN`), Vite 8.
- Font: **Inter** (via `bunny()` di `vite.config.js`, butuh internet saat `npm run build`).

## Struktur & Arsitektur
- **Routing**:
  - `routes/web.php` — hanya render view: `/` → `/dashboard`, `GET /maintenance` (`maintenance` → `errors.503`), `guest`: `GET /login` (`login`), `auth`: `GET /dashboard` (`dashboard`), `GET /users` (`users.index`), `GET /users/create` (`users.create`), `GET /users/{id}/edit` (`users.edit`).
  - `routes/ajax.php` — semua data & action (prefix `/ajax`, name `ajax.`):
    - `POST /ajax/login` (`ajax.login`, guest), `POST /ajax/logout` (`ajax.logout`, auth).
    - `GET/POST /ajax/users`, `GET/PUT/DELETE /ajax/users/{user}` (`ajax.users.*`, auth).
    - `GET /ajax/test`, `GET /ajax/gempa` (data BMKG).
- **Autentikasi**:
  - `app/Http/Controllers/Ajax/AuthController.php` — `login` & `logout` berbasis JSON.
  - `app/Http/Requests/Auth/LoginRequest.php` — validasi + rate limit 5 percobaan per email/IP.
- **CRUD Pengguna (Render-First + AJAX)**:
  - `app/Http/Controllers/Ajax/UserController.php` — `index` (search, filter status, sort, paginasi 10/halaman, ringkasan statistik), `show`, `store`, `update`, `destroy` (proteksi hapus akun sendiri).
  - `app/Http/Requests/User/StoreUserRequest.php` & `UpdateUserRequest.php` — validasi berbahasa Indonesia.
  - Views: `resources/views/app/users/{index,create,edit,_form}.blade.php` (skeleton loading saat fetch, live search debounce, filter/sort/paginasi AJAX, modal konfirmasi hapus AJAX, notifikasi toast via Alpine & `sessionStorage`).
- **Views Layout**:
  - `resources/views/app/layouts/index.blade.php` — layout utama (sidebar + header + flash alert + footer), state Alpine `sidebarOpen` / `sidebarCollapsed` / `sidebarHovered` (disinkronkan ke `.sidebar-collapsed` pada `<html>` & `localStorage`).
  - `app/layouts/head.blade.php` — meta, skrip anti-FOUC tema gelap & state sidebar collapsed, `@fonts`, `@vite`.
  - `app/layouts/logo.blade.php` — logo (param `light`).
  - `app/layouts/sidebar.blade.php` — menu di array `$menuSections` (dukung `route`, `badge`, `count`, `children` dengan `route`/`active` & auto-expand); mini sidebar desktop dengan hover-to-expand (`sidebar-mini:`) dan drawer mobile (`data-open`).
  - `app/layouts/header.blade.php` (logout via `POST /ajax/logout`), `footer.blade.php`.
  - `auth/login.blade.php` — halaman login split-screen (submit via `POST /ajax/login`).
  - `errors/503.blade.php` — halaman pemeliharaan sistem (otomatis dipakai saat `php artisan down`, juga dapat dipratinjau di `/maintenance`).
  - `app/dashboard.blade.php` — dashboard (data dummy di blok `@php` atas + widget gempa `/ajax/gempa`).
- **Tema** (`resources/css/app.css`): palet `primary-*` (#1b84ff) & `ink-*`, dark mode berbasis class `.dark` (`@custom-variant dark`), custom variant sidebar (`@custom-variant sidebar-collapsed` & `@custom-variant sidebar-mini`), komponen `.card`, `.btn`, `.btn-primary`, `.btn-light`, `.btn-icon`, `.form-input`, `.badge`, `.menu-link`.
- **Komponen UI Reusable (Toast & SweetAlert Confirm Modal)**:
  - `resources/views/components/toast-container.blade.php` (`<x-toast-container />`) — notifikasi toast melayang di kanan atas dengan ikon status (`success`, `error`, `warning`, `info`), tombol tutup, animasi masuk/keluar, dan progress bar otomatis; terpasang di `app/layouts/index.blade.php` dan `auth/login.blade.php`.
  - `resources/views/components/confirm-modal.blade.php` (`<x-confirm-modal />`) — modal konfirmasi terpusat bergaya SweetAlert2 (backdrop blur, ikon melingkar berlapis, dukungan loading async saat aksi AJAX berjalan); terpasang di `app/layouts/index.blade.php`.
  - `resources/js/ui.js` — Alpine store `$store.toast` (`show`, `success`, `error`, `warning`, `info`, `flash` lintas halaman via `sessionStorage`, `dismiss`) dan `$store.confirm` (`ask`, `cancel`, `proceed`).
- **JS**:
  - `resources/js/app.js` — konfigurasi Axios, Alpine store `theme` (`$store.theme.toggle()`), `toast`, `confirm`, registrasi `Alpine.data('areaChart')`.
  - `resources/js/charts.js` — grafik area SVG ringan tanpa library.
  - `resources/js/ui.js` — store global Toast & Confirm Modal.

## Akun Demo
- Seeder: `admin@idarma.test` / `password` (`php artisan migrate --seed`).

## Testing
- `tests/Feature/Auth/LoginTest.php` (Pest) — render login/dashboard, login & logout via `/ajax/login` & `/ajax/logout`.
- `tests/Feature/UserControllerTest.php` (Pest) — render view shell `/users*` dan seluruh operasi CRUD JSON di `/ajax/users*`.
