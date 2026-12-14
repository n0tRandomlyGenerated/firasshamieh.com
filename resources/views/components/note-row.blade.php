@props([
    'status' => 'building',
    'label' => 'Drafting',
    'title',
    'year' => null,
])

<li class="work-item">
    <div class="work-row">
        <span class="status {{ $status }}">{{ $label }}</span>
        <span>
            <h3 class="work-title">{{ $title }}</h3>
        </span>
        <span class="work-years">{{ $year }}</span>
    </div>
</li>
