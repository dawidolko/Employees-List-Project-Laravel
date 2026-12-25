<footer class="container-fluid bg-dark text-light py-3">
    <div class="row text-center align-items-center">
        <div class="col-md mb-2">
            <p class="mb-0">&copy; Employee Management System &ndash; 2024</p>
        </div>
        @if (config('demo.enabled'))
            <div class="col-md mb-2">
                <a href="https://github.com/dawidolko/Employees-List-Project-Laravel" class="text-light">Source code on GitHub</a>
            </div>
        @else
            <div class="col-md mb-2 d-flex justify-content-center gap-3">
                @foreach (['facebook' => 'Facebook', 'twitter' => 'Twitter', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn'] as $icon => $name)
                    <a href="https://{{ $icon }}.com" target="_blank" rel="noopener" class="text-light" aria-label="{{ $name }}">
                        <svg width="24" height="24" fill="currentColor" aria-hidden="true"><use href="{{ asset('icons.svg') }}#{{ $icon }}"></use></svg>
                    </a>
                @endforeach
            </div>
            <div class="col-md mb-2">
                <a href="mailto:contact@example.com" class="text-decoration-none text-light">
                    <svg width="20" height="20" fill="currentColor" aria-hidden="true"><use href="{{ asset('icons.svg') }}#envelope-fill"></use></svg> contact@example.com
                </a>
            </div>
        @endif
    </div>
</footer>
