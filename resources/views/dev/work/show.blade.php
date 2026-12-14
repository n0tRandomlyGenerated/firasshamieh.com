<x-layouts.base :title="($meta['title'] ?? 'Work') . ' — Firas Shamieh'" :description="$meta['lede'] ?? ''">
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
            <p class="label">{{ $meta['kicker'] ?? 'Work' }}</p>
            <h1 class="case-title">{{ $meta['title'] }}</h1>
            @if (! empty($meta['lede']))
                <p class="case-lede">{{ $meta['lede'] }}</p>
            @endif

            <dl class="facts">
                @foreach (['role' => 'Role', 'stack' => 'Stack', 'status' => 'Status', 'period' => 'When'] as $key => $name)
                    @if (! empty($meta[$key]))
                        <div>
                            <dt>{{ $name }}</dt>
                            <dd @class(['status ' . ($meta['status_key'] ?? 'personal') => $key === 'status'])>{{ $meta[$key] }}</dd>
                        </div>
                    @endif
                @endforeach
            </dl>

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
