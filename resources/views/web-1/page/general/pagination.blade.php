@if ($paginator->lastPage() > 1)
<div class="box-pagination">
    <nav>
        <ul class="pagination justify-content-center">
            @if($paginator->currentPage() == 1)
                <li class="page-item disabled" aria-disabled="true" aria-label="« Previous">
                    <span class="page-link" aria-hidden="true">‹</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->url(1) }}" rel="next" aria-label="« Previous">‹</a>
                </li>
            @endif
            
            @for ($i = 1; $i <= $paginator->lastPage(); $i++)
                @if($paginator->currentPage() == $i)
                    <li class="page-item active" aria-current="page"><span class="page-link">{{ $i }}</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $paginator->url($i) }}">{{ $i }}</a></li>
                @endif
            @endfor

            @if($paginator->currentPage() == $paginator->lastPage())
                <li class="page-item disabled" aria-disabled="true" aria-label="Next »">
                    <span class="page-link" aria-hidden="true">›</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->url($paginator->currentPage()+1) }}" rel="next" aria-label="Next »">›</a>
                </li>
            @endif
        </ul>
    </nav>
</div>
@endif