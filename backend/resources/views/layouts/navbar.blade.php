{{-- The bar at the top. On a phone the links open as a sheet from the menu button; without a script they stay in the bar. --}}
<header class="bar">
    <div class="wrap bar__in">
        <a class="logo" href="{{ route('home') }}">
            <svg viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M3 5h13v5H3zM9 13.5h20v5H9zM15 22h9v5h-9z"/><path class="logo__next" d="M18 5h6v5h-6z"/></svg>
            <span>Employee Directory</span>
        </a>
        @if (config('demo.enabled'))
            <a class="sample" href="#about-data">Sample data</a>
        @endif
        <nav class="links" id="menu" aria-label="Main">
            <a href="{{ route('home') }}" @if (request()->routeIs('home', 'employees.*')) aria-current="page" @endif>People</a>
            <a href="{{ route('departments.index') }}" @if (request()->routeIs('departments.*')) aria-current="page" @endif>Departments</a>
            <a href="https://github.com/dawidolko/Employees-List-Project-Laravel" rel="noopener">Source code</a>
        </nav>
        <button class="tool js-only" type="button" id="theme">
            <span class="on-light">@include('partials.icon', ['name' => 'moon'])<span class="quiet">Switch to the dark theme</span></span>
            <span class="on-dark">@include('partials.icon', ['name' => 'sun'])<span class="quiet">Switch to the light theme</span></span>
        </button>
        <button class="tool bar__menu js-only" type="button" id="menu-button" aria-expanded="false" aria-controls="menu">
            <span class="when-closed">@include('partials.icon', ['name' => 'menu'])<span class="quiet">Open the menu</span></span>
            <span class="when-open">@include('partials.icon', ['name' => 'x'])<span class="quiet">Close the menu</span></span>
        </button>
    </div>
</header>
