<style>
    .cine-pagination {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .cine-pagination .cine-pg-btn {
        min-width: 30px;
        height: 30px;
        padding: 0 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--border, rgba(255, 255, 255, .12));
        border-radius: 6px;
        background: transparent;
        color: #666;
        font-family: 'Inter', 'Cairo', sans-serif;
        font-size: 9px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: .2s;
    }
    .cine-pagination .cine-pg-btn:hover {
        color: #fff;
        background: rgba(255, 255, 255, .06);
    }
    .cine-pagination .cine-pg-btn.active {
        color: #fff;
        border-color: var(--red, #e50914);
        background: var(--red, #e50914);
    }
    .cine-pagination .cine-pg-btn.disabled {
        opacity: .35;
        cursor: not-allowed;
        pointer-events: none;
    }
</style>

@if ($paginator->hasPages())
    <div class="cine-pagination">

        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="cine-pg-btn disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                <i class="fa-solid fa-chevron-left"></i>
            </span>
        @else
            <a class="cine-pg-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">
                <i class="fa-solid fa-chevron-left"></i>
            </a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)

            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span class="cine-pg-btn disabled" aria-disabled="true">{{ $element }}</span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="cine-pg-btn active" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="cine-pg-btn" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif

        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a class="cine-pg-btn" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">
                <i class="fa-solid fa-chevron-right"></i>
            </a>
        @else
            <span class="cine-pg-btn disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                <i class="fa-solid fa-chevron-right"></i>
            </span>
        @endif

    </div>
@endif
