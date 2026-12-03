@if ($paginator->hasPages())
    <div class="paginasi-links">
        @if ($paginator->onFirstPage())<span class="paginasi-nonaktif" aria-disabled="true">← Sebelumnya</span>@else<a href="{{ $paginator->previousPageUrl() }}" rel="prev">← Sebelumnya</a>@endif
        <span class="paginasi-halaman">Halaman {{ $paginator->currentPage() }}</span>
        @if ($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya →</a>@else<span class="paginasi-nonaktif" aria-disabled="true">Berikutnya →</span>@endif
    </div>
@endif
