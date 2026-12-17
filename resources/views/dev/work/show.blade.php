@php
    $content = require resource_path('content/site.php');
    $slug = request()->route('slug');
    $project = collect($content['work'])->firstWhere('slug', $slug);
    $currentIndex = collect($content['work'])->search(fn ($item) => $item['slug'] === $slug);
    $next = $content['work'][($currentIndex + 1) % count($content['work'])];
@endphp

<x-layouts.base
    :title="($project['name'] ?? 'Work') . ' | Firas Shamieh'"
    :description="$meta['lede'] ?? ''"
    section="case"
    active="work"
>
    <main id="main-content">
        <article>
            <header class="article-hero">
                <div class="article-hero-copy">
                    <nav class="breadcrumb" aria-label="Breadcrumb"><a href="/dev">Development</a><span>/</span><span>{{ $project['name'] ?? 'Case study' }}</span></nav>
                    <p class="section-code">{{ $meta['kicker'] ?? 'Case study' }}</p>
                    <h1>{{ $meta['title'] }}</h1>
                    @if (! empty($meta['lede']))
                        <p class="article-lede">{{ $meta['lede'] }}</p>
                    @endif
                </div>
                <div class="article-scene"><x-signal-scene mode="dev" /></div>
            </header>

            <dl class="article-facts">
                @foreach (['role' => 'Role', 'stack' => 'Stack', 'status' => 'Status', 'period' => 'When'] as $key => $name)
                    @if (! empty($meta[$key]))
                        <div>
                            <dt>{{ $name }}</dt>
                            <dd @class(['fact-status', 'status-' . ($meta['status_key'] ?? 'personal') => $key === 'status'])>{{ $meta[$key] }}</dd>
                        </div>
                    @endif
                @endforeach
            </dl>

            @if ($project)
                <figure class="article-cover" data-reveal>
                    <img src="{{ $project['image'] }}" alt="{{ $project['alt'] }}" width="1600" height="1000">
                    <figcaption><span>{{ $project['name'] }}</span><span>{{ $project['stack'] }}</span></figcaption>
                </figure>
            @endif

            <div class="article-layout">
                <aside class="article-aside">
                    <a class="text-link" href="/dev#work">← All case studies</a>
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

        <nav class="next-story" aria-label="Next case study">
            <span>Next case study</span>
            <a href="/dev/work/{{ $next['slug'] }}">{{ $next['name'] }} <i aria-hidden="true">↗</i></a>
            <p>{{ $next['line'] }}</p>
        </nav>
    </main>
</x-layouts.base>
