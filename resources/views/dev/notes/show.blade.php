@php
    $content = require resource_path('content/site.php');
    $slug = request()->route('slug');
    $currentIndex = collect($content['notes'])->search(fn ($item) => $item['slug'] === $slug);
    $next = $content['notes'][($currentIndex + 1) % count($content['notes'])];
@endphp

<x-layouts.base
    :title="($meta['title'] ?? 'Note') . ' | Firas Shamieh'"
    :description="$meta['lede'] ?? ''"
    section="note"
    active="notes"
>
    <main id="main-content">
        <article>
            <header class="article-hero note-hero">
                <div class="article-hero-copy">
                    <nav class="breadcrumb" aria-label="Breadcrumb"><a href="/dev#notes">Engineering notes</a><span>/</span><span>{{ $meta['date'] ?? '2026' }}</span></nav>
                    <p class="section-code">Field note / {{ $meta['date'] ?? 'December 2026' }}</p>
                    <h1>{{ $meta['title'] }}</h1>
                    @if (! empty($meta['lede']))
                        <p class="article-lede">{{ $meta['lede'] }}</p>
                    @endif
                </div>
                <div class="article-scene"><x-signal-scene mode="dev" /></div>
            </header>

            <div class="article-layout note-layout">
                <aside class="article-aside">
                    <a class="text-link" href="/dev#notes">← All notes</a>
                    <nav class="article-toc" data-article-toc aria-label="On this page">
                        <span>On this page</span>
                        <ol></ol>
                    </nav>
                </aside>
                <div class="prose" data-article-body>
                    {!! $html !!}
                </div>
            </div>
        </article>

        <nav class="next-story" aria-label="Next note">
            <span>Next field note</span>
            <a href="/dev/notes/{{ $next['slug'] }}">{{ $next['title'] }} <i aria-hidden="true">↗</i></a>
            <p>{{ $next['line'] }}</p>
        </nav>
    </main>
</x-layouts.base>
