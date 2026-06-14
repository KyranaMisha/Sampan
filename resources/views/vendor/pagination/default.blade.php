@if ($paginator->hasPages())
<nav style="display:flex;justify-content:center;align-items:center;gap:4px;margin-top:20px;">

    {{-- Prev --}}
    @if ($paginator->onFirstPage())
        <span style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid var(--border);background:var(--surface);color:var(--text-muted);font-size:.75rem;opacity:.4;cursor:not-allowed;">
            <i class="bi bi-chevron-left"></i>
        </span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}"
           style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid var(--border);background:var(--surface);color:var(--text-secondary);font-size:.75rem;transition:all .2s;text-decoration:none;"
           onmouseover="this.style.borderColor='var(--primary)';this.style.color='var(--primary)';this.style.background='var(--primary-light)'"
           onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text-secondary)';this.style.background='var(--surface)'">
            <i class="bi bi-chevron-left"></i>
        </a>
    @endif

    {{-- Nomor halaman --}}
    @foreach ($elements as $element)
        @if (is_string($element))
            <span style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;font-size:.75rem;color:var(--text-muted);">
                ...
            </span>
        @endif

        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;background:var(--primary);color:white;font-size:.78rem;font-weight:700;border:1px solid var(--primary);">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}"
                       style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid var(--border);background:var(--surface);color:var(--text-secondary);font-size:.78rem;font-weight:500;transition:all .2s;text-decoration:none;"
                       onmouseover="this.style.borderColor='var(--primary)';this.style.color='var(--primary)';this.style.background='var(--primary-light)'"
                       onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text-secondary)';this.style.background='var(--surface)'">
                        {{ $page }}
                    </a>
                @endif
            @endforeach
        @endif
    @endforeach

    {{-- Next --}}
    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}"
           style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid var(--border);background:var(--surface);color:var(--text-secondary);font-size:.75rem;transition:all .2s;text-decoration:none;"
           onmouseover="this.style.borderColor='var(--primary)';this.style.color='var(--primary)';this.style.background='var(--primary-light)'"
           onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text-secondary)';this.style.background='var(--surface)'">
            <i class="bi bi-chevron-right"></i>
        </a>
    @else
        <span style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid var(--border);background:var(--surface);color:var(--text-muted);font-size:.75rem;opacity:.4;cursor:not-allowed;">
            <i class="bi bi-chevron-right"></i>
        </span>
    @endif

</nav>
@endif
