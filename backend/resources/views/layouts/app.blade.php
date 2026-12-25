{{-- The frame of every page: head, navigation, content and footer. --}}
<!DOCTYPE html>
<html lang="en">
@include('layouts.head')
<body>
    <a class="skip" href="#content">Skip to content</a>
    @include('layouts.navbar')
    <main id="content" tabindex="-1">
        @yield('content')
    </main>
    @include('layouts.footer')
</body>
</html>
