@if ($paginator->hasPages())
<div class="pagination">
    {{-- Previous --}}
    @if ($paginator->onFirstPage())
        <span style="padding:7px 12px;border-radius:8px;font-size:13px;border:1px solid var(--gray-200);color:var(--gray-300)">‹</span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" style="padding:7px 12px;border-radius:8px;font-size:13px;border:1px solid var(--gray-200);color:var(--gray-600);text-decoration:none">‹</a>
    @endif

    {{-- Pages --}}
    @foreach ($elements as $element)
        @if (is_string($element))
            <span style="padding:7px 12px;border-radius:8px;font-size:13px;color:var(--gray-400)">{{ $element }}</span>
        @endif
        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span style="padding:7px 12px;border-radius:8px;font-size:13px;background:var(--navy);color:white;border:1px solid var(--navy)">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" style="padding:7px 12px;border-radius:8px;font-size:13px;border:1px solid var(--gray-200);color:var(--gray-600);text-decoration:none">{{ $page }}</a>
                @endif
            @endforeach
        @endif
    @endforeach

    {{-- Next --}}
    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" style="padding:7px 12px;border-radius:8px;font-size:13px;border:1px solid var(--gray-200);color:var(--gray-600);text-decoration:none">›</a>
    @else
        <span style="padding:7px 12px;border-radius:8px;font-size:13px;border:1px solid var(--gray-200);color:var(--gray-300)">›</span>
    @endif
</div>
@endif
