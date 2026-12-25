<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle ?? 'Employee Management System' }}</title>
    <meta name="description" content="{{ $pageDescription ?? 'An employee directory in Laravel with filters, salary history and exports to PDF and CSV.' }}">
    @if (config('demo.enabled') && ! config('demo.index'))
        <meta name="robots" content="noindex, nofollow">
    @endif
    <link rel="icon" href="{{ asset('storage/img/logo.webp') }}" type="image/webp">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script defer src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="/a11y/a11y-panel.js" data-accent="#1d4ed8" defer></script>
</head>
