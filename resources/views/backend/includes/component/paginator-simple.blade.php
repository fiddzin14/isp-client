@if ($paginator->hasPages())

    @if ($paginator->onFirstPage())
        <button class="btn btn-white btn-sm">
            <i class="fa fa-chevron-left f-s-14 t-plus-1"></i>
        </button>
    @else
    <a href="{{ $paginator->previousPageUrl() }}" rel="prev">
        <button class="btn btn-white btn-sm">
            <span><i class="fa fa-chevron-left f-s-14 t-plus-1"></i></span>
        </button>
    </a>
    @endif


    @if ($paginator->hasMorePages())
    <a href="{{ $paginator->nextPageUrl() }}" rel="next">
        <button class="btn btn-white btn-sm">
            <span><i class="fa fa-chevron-right f-s-14 t-plus-1"></i></span>
        </button>
        </a>
    @else
        <button class="btn btn-white btn-sm">
            <i class="fa fa-chevron-right f-s-14 t-plus-1"></i>
        </button>
    @endif

@endif
