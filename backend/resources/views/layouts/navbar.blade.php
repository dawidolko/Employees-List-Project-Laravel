<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3 px-lg-5" aria-label="Main">
    <a class="navbar-brand me-2 text-wrap" href="{{ route('home') }}">Employee Management System</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('employees.index') }}" @if (request()->routeIs('employees.*')) aria-current="page" @endif>Employees</a>
            </li>
        </ul>
    </div>
</nav>
