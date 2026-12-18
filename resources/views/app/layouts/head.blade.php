<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ isset($title) ? $title.' | ' : '' }}{{ config('app.name', 'Laravel') }}</title>

{{-- Terapkan tema & state sidebar sebelum render agar tidak terjadi kedipan (FOUC) --}}
<script>
    (function () {
        const theme = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        if (theme === 'dark' || (! theme && prefersDark)) {
            document.documentElement.classList.add('dark');
        }
        if (localStorage.getItem('sidebarCollapsed') === 'true') {
            document.documentElement.classList.add('sidebar-collapsed');
        }
    })();
</script>

@fonts

<!-- Styles / Scripts -->
@vite(['resources/css/app.css', 'resources/js/app.js'])
