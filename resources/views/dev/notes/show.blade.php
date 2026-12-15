<x-layouts.base :title="($meta['title'] ?? 'Note') . ' — Firas Shamieh'" :description="$meta['lede'] ?? ''">
    <x-status-bar />

    <header class="site-header">
        <a class="wordmark" href="/">Firas Shamieh</a>
        <nav class="nav">
            <a href="/dev">← Work</a>
            <a href="/dev#contact">Contact</a>
        </nav>
    </header>

    <main>
        <article class="case">
            <p class="label">{{ $meta['kicker'] ?? 'Note' }}@if (! empty($meta['date'])) — {{ $meta['date'] }}@endif</p>
            <h1 class="case-title">{{ $meta['title'] }}</h1>
            @if (! empty($meta['lede']))
                <p class="case-lede">{{ $meta['lede'] }}</p>
            @endif

            <div class="prose">
                {!! $html !!}
            </div>

            <p class="case-back"><a href="/dev">← Back to all work</a></p>
        </article>
    </main>

    <footer class="site-footer">
        <span>© 2026 Firas Shamieh</span>
        <span>Built with Laravel</span>
    </footer>
</x-layouts.base>
