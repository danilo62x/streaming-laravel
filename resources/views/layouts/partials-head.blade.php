{{-- Shared <head> contents + window.ST bootstrap for all layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' — ' : '' }}Streaming — Filmes & Séries</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Canonical mock data shared with Alpine stores (mirrors streaming/react src/data + stores).
    window.ST = {
        titles: @json(\App\Support\StData::titles()),
        genres: @json(\App\Support\StData::genres()),
        plans: @json(\App\Support\StData::plans()),
        subscribers: @json(\App\Support\StData::subscribers()),
        progressSeeds: @json(\App\Support\StData::progressSeeds()),
        watchlistSeed: @json(\App\Support\StData::watchlistSeed()),
        metrics: @json(\App\Support\StData::metrics()),
        viewsSeries: @json(\App\Support\StData::viewsSeries()),
        genreShare: @json(\App\Support\StData::genreShare()),
        topTitles: @json(\App\Support\StData::topTitles()),
        retentionSeries: @json(\App\Support\StData::retentionSeries()),
        deviceShare: @json(\App\Support\StData::deviceShare()),
        user: @json(session('user')),
    };
</script>
@stack('head')
