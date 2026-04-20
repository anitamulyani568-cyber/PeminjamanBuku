
{{-- Custom Pagination Component --}}
@php($itemLabel = $itemLabel ?? 'buku')
<div class="custom-pagination-container mt-5">
    <div class="row g-3 align-items-center justify-content-between">
        {{-- Info --}}
        <div class="col-auto">
            <small class="text-muted">
                Menampilkan {{ $paginator->firstItem() }} - {{ $paginator->lastItem() }} 
                dari {{ $paginator->total() }} {{ $itemLabel }}
            </small>
        </div>

        {{-- Page Numbers --}}
        <div class="col-auto">
            <nav aria-label="Book pagination">
                <ul class="pagination pagination-custom mb-0">
                    {{-- Previous --}}
                    @if ($paginator->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link">Sebelumnya</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>
                        </li>
                    @endif

                    {{-- Page Numbers with Ellipsis --}}
                    @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @elseif ($page == 1 || $page == $paginator->lastPage() || abs($page - $paginator->currentPage()) <= 2)
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @elseif ($loop->first || $loop->last)
                            {{-- Skip ellipsis for first/last --}}
                        @else
                            @if (!isset($showingEllipsis) && abs($page - $paginator->currentPage()) > 2)
                                <li class="page-item disabled"><span class="page-link">...</span></li>
                                <?php $showingEllipsis = true; ?>
                            @endif
                        @endif
                    @endforeach

                    {{-- Next --}}
                    @if ($paginator->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">Selanjutnya</a>
                        </li>
                    @else
                        <li class="page-item disabled">
                            <span class="page-link">Selanjutnya</span>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>

        {{-- Page Info & Selectors --}}
        <div class="col-auto">
            <div class="d-flex gap-2 align-items-center flex-wrap">
                <small class="text-muted">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</small>
                <select class="form-select form-select-sm" onchange="window.location.href=this.value">
                    @for ($i = 1; $i <= $paginator->lastPage(); $i++)
                        <option value="{{ $paginator->url($i) }}" 
                                {{ $paginator->currentPage() == $i ? 'selected' : '' }}>
                            Hal. {{ $i }}
                        </option>
                    @endfor
                </select>
            </div>
        </div>
    </div>
</div>



