<div class="pagination">
    <span>{{ $records->total() ? $records->firstItem().'–'.$records->lastItem() : '0' }} of {{ $records->total() }} records</span>
    <div>
        @if($records->onFirstPage())<span class="disabled">← Previous</span>
        @else<a href="{{ $records->previousPageUrl() }}">← Previous</a>
        @endif<span>Page {{ $records->currentPage() }} of {{ $records->lastPage() }}</span>
        @if($records->hasMorePages())<a href="{{ $records->nextPageUrl() }}">Next →</a>
        @else<span class="disabled">Next →</span>
        @endif</div>
    </div>
