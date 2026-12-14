@props([
    'status' => 'live',
    'label' => 'Live',
    'title',
    'line' => null,
    'years' => null,
    'href' => null,
    'arrow' => null,
])

<li class="work-item">
    @if ($href)
        <a class="work-row" href="{{ $href }}" @if (str_starts_with($href, 'http')) target="_blank" rel="noopener" @endif>
    @else
        <div class="work-row">
    @endif
        <span class="status {{ $status }}">{{ $label }}</span>
        <span>
            <h3 class="work-title">{{ $title }}</h3>
            @if ($line)
                <p class="work-line">{{ $line }}</p>
            @endif
        </span>
        <span class="work-years">{{ $years }}</span>
        <span class="arrow">{{ $arrow }}</span>
    @if ($href)
        </a>
    @else
        </div>
    @endif
</li>
