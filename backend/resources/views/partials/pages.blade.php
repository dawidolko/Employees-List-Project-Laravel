{{-- The pages of the list. The links keep the filters and the order. --}}
@if ($paginator->hasPages())
    <nav class="pages" aria-label="Pages">
        <span class="pages__where">{{ number_format($paginator->firstItem()) }} to {{ number_format($paginator->lastItem()) }} of {{ number_format($paginator->total()) }}</span>
        @if ($paginator->onFirstPage())
            <span class="pages__off" aria-hidden="true">@include('partials.icon', ['name' => 'left'])</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" data-go data-top>@include('partials.icon', ['name' => 'left'])<span class="quiet">Previous page</span></a>
        @endif
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="pages__gap" aria-hidden="true">…</span>
            @else
                @foreach ($element as $page => $url)
                    <a href="{{ $url }}" data-go data-top @if ($page === $paginator->currentPage()) aria-current="page" @endif><span class="quiet">Page </span>{{ $page }}</a>
                @endforeach
            @endif
        @endforeach
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" data-go data-top>@include('partials.icon', ['name' => 'right'])<span class="quiet">Next page</span></a>
        @else
            <span class="pages__off" aria-hidden="true">@include('partials.icon', ['name' => 'right'])</span>
        @endif
    </nav>
@endif
