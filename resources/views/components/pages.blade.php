@if($paginator->hasPages())
<nav class="row" aria-label="صفحات النتائج">
    @if(!$paginator->onFirstPage())
        <a class="clay" href="{{ $paginator->previousPageUrl() }}" rel="prev">→ السابقة</a>
    @endif
    <span class="meta">صفحة {{ \App\Models\Article::digits($paginator->currentPage()) }} من {{ \App\Models\Article::digits($paginator->lastPage()) }}</span>
    @if($paginator->hasMorePages())
        <a class="clay" href="{{ $paginator->nextPageUrl() }}" rel="next">التالية ←</a>
    @endif
</nav>
@endif
