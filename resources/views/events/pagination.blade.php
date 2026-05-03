@if ($paginator->hasPages())
    <nav aria-label="Page navigation" class="d-flex justify-content-center">
        <ul class="pagination" style="gap: 8px;">
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link"
                        style="background: transparent; border: 1.5px solid var(--border); color: var(--muted); cursor: not-allowed; border-radius: 8px; padding: 8px 12px;">
                        <i class="bi bi-chevron-left"></i>
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev"
                        style="background: transparent; border: 1.5px solid var(--border); color: var(--primary); border-radius: 8px; padding: 8px 12px; transition: all 0.2s;"
                        onmouseover="this.style.background='var(--primary)'; this.style.color='white'"
                        onmouseout="this.style.background='transparent'; this.style.color='var(--primary)'">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                </li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link"
                            style="background: transparent; border: none; color: var(--muted); padding: 8px 4px;">
                            {{ $element }}
                        </span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page">
                                <span class="page-link"
                                    style="background: var(--primary); border: 1.5px solid var(--primary); color: white; border-radius: 8px; padding: 8px 12px;">
                                    {{ $page }}
                                </span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}"
                                    style="background: transparent; border: 1.5px solid var(--border); color: var(--primary); border-radius: 8px; padding: 8px 12px; transition: all 0.2s;"
                                    onmouseover="this.style.background='var(--surface)'; this.style.borderColor='var(--primary)'"
                                    onmouseout="this.style.background='transparent'; this.style.borderColor='var(--border)'">
                                    {{ $page }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next"
                        style="background: transparent; border: 1.5px solid var(--border); color: var(--primary); border-radius: 8px; padding: 8px 12px; transition: all 0.2s;"
                        onmouseover="this.style.background='var(--primary)'; this.style.color='white'"
                        onmouseout="this.style.background='transparent'; this.style.color='var(--primary)'">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link"
                        style="background: transparent; border: 1.5px solid var(--border); color: var(--muted); cursor: not-allowed; border-radius: 8px; padding: 8px 12px;">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif