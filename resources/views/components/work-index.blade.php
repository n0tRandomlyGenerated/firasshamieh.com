@props(['items'])

<ol class="work-index">
    @foreach ($items as $index => $item)
        <li class="work-entry" data-reveal>
            <a class="work-entry-link" href="/dev/work/{{ $item['slug'] }}" aria-label="Read the {{ $item['name'] }} case study">
                <span class="work-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                <span class="work-copy">
                    <span class="work-status status-{{ $item['status_key'] }}"><i aria-hidden="true"></i>{{ $item['status'] }}</span>
                    <strong class="work-name">{{ $item['name'] }}</strong>
                    <span class="work-line">{{ $item['line'] }}</span>
                    <span class="work-stack">{{ $item['stack'] }}</span>
                </span>
                <span class="work-period">{{ $item['period'] }}</span>
                <figure class="work-image">
                    <img src="{{ $item['image'] }}" alt="{{ $item['alt'] }}" width="800" height="600" loading="lazy">
                    <span class="image-arrow" aria-hidden="true">↗</span>
                </figure>
            </a>
        </li>
    @endforeach
</ol>
