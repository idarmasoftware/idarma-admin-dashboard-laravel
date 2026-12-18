# PROGRESS

## 2026-12-18 — Login & Dashboard Premium
**Selesai**
- Halaman login split-screen ala Metronic (form + panel brand gradien, toggle password, loading state, dark mode).
- Autentikasi berfungsi: LoginController + LoginRequest (rate limit), middleware guest/auth, logout.
- Layout dashboard: sidebar gelap (collapsible desktop dengan hover-to-expand, anti-FOUC state sidebar, drawer mobile via `data-open`, submenu), header (pencarian, notifikasi, toggle tema, menu user).
- Perbaikan toggle & styling sidebar (custom variant Tailwind v4 `sidebar-collapsed` & `sidebar-mini`, spesifisitas `.sidebar-label`, dan auto-close drawer saat resize ke desktop).
- Dashboard: banner sambutan, 4 kartu statistik + sparkline, grafik pendapatan interaktif (7H/30H/12B), donut sumber trafik, tabel pesanan, timeline aktivitas, produk terlaris, target bulanan, widget gempa BMKG.
- CRUD Pengguna lengkap (`Ajax\UserController`, `StoreUserRequest`, `UpdateUserRequest`) dengan pola **Render-First + AJAX** (`routes/web.php` khusus render view, seluruh GET data/POST/PUT/DELETE di `routes/ajax.php` termasuk `/ajax/login` & `/ajax/logout`, skeleton loading, live search, filter/sort/paginasi AJAX, modal hapus AJAX, dan aturan arsitektur dicatat permanen di `.agents/AGENTS.md`).
- Aturan global `cursor-pointer` untuk semua elemen interaktif di `resources/css/app.css` & `.agents/AGENTS.md`.
- Komponen global reusable `<x-toast-container />` & `<x-confirm-modal />` (bergaya SweetAlert2) + Alpine store `$store.toast` & `$store.confirm` di `resources/js/ui.js`, terintegrasi pada alur login (toast tampil dulu lalu redirect ke dashboard) dan logout (modal konfirmasi premium → toast → redirect ke login).
- Halaman maintenance modern, formal & profesional di `resources/views/errors/503.blade.php` (otomatis aktif saat `php artisan down`, pratinjau di `/maintenance`).
- Tes Pest: 18 lulus (86 assertions).

**Berikutnya**
- Halaman lupa password / reset password.
- Ganti data dummy dashboard dengan data nyata (controller + model).
- Halaman CRUD lain (Produk, Pesanan) serta Peran & Izin.
- Halaman profil & pengaturan akun.
- Command palette (Ctrl K) untuk pencarian header.
