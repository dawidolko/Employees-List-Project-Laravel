{{-- What browsers, search engines and shared links read. The small script sets the chosen theme before anything is drawn. --}}
@php
    $title = isset($pageTitle) ? $pageTitle.' | Employee Directory' : 'Employee Directory: people, pay and careers';
    $description = $pageDescription ?? 'Search a company of thousands by name, filter it by department, status and pay, and see the pay and positions of every person over the years.';
    $canonical ??= url()->current();
    $shareAlt = 'The employee list with its filters, above a band with the name and the address of the application';
    $script = \App\Support\Asset::url(...);
@endphp
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <script>try{document.querySelector('meta[name="color-scheme"]').content=localStorage.getItem("color-scheme")||"light dark"}catch(e){}document.documentElement.classList.add("js")</script>
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $canonical }}">
    @if (config('demo.enabled') && ! config('demo.index'))
        <meta name="robots" content="noindex, nofollow">
    @endif
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Employee Directory">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:image" content="{{ asset('og-image.jpg') }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $shareAlt }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ asset('og-image.jpg') }}">
    <meta name="twitter:image:alt" content="{{ $shareAlt }}">
    <link rel="icon" href="{{ $script('favicon.svg') }}" type="image/svg+xml">
    <link rel="preload" href="{{ asset('fonts/sofiasans-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/sofiasans-xcond-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ $script('css/app.css') }}">
    <script src="{{ $script('js/app.js') }}" defer></script>
    @stack('scripts')
    <script src="/a11y/a11y-panel.js" data-accent="#0f6b4c" defer></script>
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'WebApplication',
        'name' => 'Employee Directory',
        'url' => url('/'),
        'description' => 'An employee directory in Laravel with search, filters, careers over time and exports to PDF and CSV.',
        'applicationCategory' => 'BusinessApplication',
        'operatingSystem' => 'Any',
        'author' => ['@type' => 'Person', 'name' => 'Dawid Olko', 'url' => 'https://dawidolko.pl'],
    ], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
</head>
