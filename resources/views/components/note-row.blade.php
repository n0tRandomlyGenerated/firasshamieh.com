@props([
    'status' => 'personal',
    'label' => 'Note',
    'title',
    'year' => null,
    'href' => null,
])

<li class="work-item">
    @if ($href)
        <a class="work-row" href="{{ $href }}">
    @else
        <div class="work-row">
    @endif
        <span class="status {{ $status }}">{{ $label }}</span>
        <span>
            <h3 class="work-title">{{ $title }}</h3>
        </span>
        <span class="work-years">{{ $year }}</span>
    @if ($href)
        </a>
    @else
        </div>
    @endif
</li>
