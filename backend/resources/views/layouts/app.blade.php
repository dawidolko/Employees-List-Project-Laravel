<!DOCTYPE html>
<html lang="en">
@include('layouts.head')
<body class="d-flex flex-column min-vh-100 bg-dark text-light">
    <a class="skip-link" href="#content">Skip to content</a>
    @includeWhen(config('demo.enabled'), 'layouts.demo-notice')
    @include('layouts.navbar')
    <main class="flex-grow-1" id="content">
        @yield('content')
    </main>
    @include('layouts.footer')
    @yield('scripts')
</body>
</html>
