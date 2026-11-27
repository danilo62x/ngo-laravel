{{-- Shared <head> contents + window.NG bootstrap for all layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' — ' : '' }}ONG — Doações & Campanhas</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Canonical mock data shared with the Alpine stores (mirrors ngo/react src/data + stores).
    window.NG = {
        causes: @json(\App\Support\NgData::CAUSES),
        causeMeta: @json(\App\Support\NgData::causeMeta()),
        campaigns: @json(\App\Support\NgData::campaigns()),
        donations: @json(\App\Support\NgData::donations()),
        donors: @json(\App\Support\NgData::donors()),
        projects: @json(\App\Support\NgData::projects()),
        volunteers: @json(\App\Support\NgData::volunteers()),
        periodSeries: @json(\App\Support\NgData::periodSeries()),
        testimonials: @json(\App\Support\NgData::testimonials()),
        user: @json(session('user')),
    };
</script>
@stack('head')
