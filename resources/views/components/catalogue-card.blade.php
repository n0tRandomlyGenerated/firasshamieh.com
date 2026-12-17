@props([
    'name', 'category', 'line', 'image', 'alt', 'stack' => null,
    'href' => null, 'linkLabel' => null, 'featured' => false,
])

<article @class(['catalogue-card', 'catalogue-card-featured' => $featured]) data-reveal>
    <figure>
        <img src="{{ $image }}" alt="{{ $alt }}" width="1000" height="700" loading="lazy">
        <span>{{ $category }}</span>
    </figure>
    <div class="catalogue-card-copy">
        <h3>{{ $name }}</h3>
        <p>{{ $line }}</p>
        @if ($stack)<p class="catalogue-stack">{{ $stack }}</p>@endif
        @if ($href)
            <a class="text-link" href="{{ $href }}" @if (str_starts_with($href, 'http')) target="_blank" rel="noopener" @endif>{{ $linkLabel ?? 'Open' }} <span aria-hidden="true">↗</span></a>
        @endif
    </div>
</article>
