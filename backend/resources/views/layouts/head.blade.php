@php
    $title = $pageTitle ?? 'Employee Management System';
    $description = $pageDescription ?? 'An employee directory in Laravel with filters, salary history and exports to PDF and CSV.';
    $shareAlt = 'The employee list with its filters, above a band with the name and the address of the application';
@endphp
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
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
    <link rel="icon" href="{{ asset('storage/img/logo.webp') }}" type="image/webp">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script defer src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="/a11y/a11y-panel.js" data-accent="#1d4ed8" defer></script>
</head>
