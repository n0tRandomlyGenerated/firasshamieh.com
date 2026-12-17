@php
$chapters = [
    [
        'no' => '02', 'anchor' => 'things', 'title' => 'Products', 'layout' => 'live',
        'entries' => [
            [
                'no' => '01', 'size' => 'plate', 'status' => 'live', 'pill' => '● Live', 'years' => '2023 to now',
                'name' => 'Awkword',
                'line' => 'Events, venues and ticketing for the stand-up comedy scene. 740+ events, 108 venues, 65 comedians.',
                'stack' => 'Laravel · Filament · Livewire · Skiptick API',
                'iframe' => 'https://awkword.xyz', 'caption' => 'awkword.xyz',
                'links' => [['label' => 'Case study →', 'href' => '/dev/work/awkword'], ['label' => 'Live ↗', 'href' => 'https://awkword.xyz']],
            ],
            [
                'no' => '02', 'size' => 'plate', 'status' => 'building', 'pill' => '◐ In development', 'years' => '2026 to now',
                'name' => '3annak',
                'line' => 'Quick commerce. Customers order, merchants confirm, drivers accept and deliver, with live tracking and chat.',
                'stack' => 'Laravel 12 · PostgreSQL · Redis · Reverb · Flutter',
                'iframe' => 'https://3annak.com', 'caption' => '3annak.com',
                'links' => [['label' => 'Case study →', 'href' => '/dev/work/3annak']],
            ],
        ],
    ],
    [
        'no' => '03', 'anchor' => 'agents', 'title' => 'AI, agentic workflows and computer vision', 'layout' => 'text',
        'entries' => [
            [
                'no' => '03', 'size' => 'plate', 'status' => 'personal', 'pill' => '◇ Personal', 'years' => '2026 to now',
                'name' => 'Rook',
                'line' => 'An agent harness that turns a language model into a working engineer: permission-gated tools, a private memory vault that survives between sessions, skills loaded on demand, parallel subagents, model routing and scheduled automations. It writes and reviews code, runs maintenance, tracks usage and checks its own claims.',
                'stack' => 'OpenCode · memory vault · skills · permissions',
                'image' => '/media/dev/rook.webp', 'caption' => 'Cover',
                'links' => [['label' => 'Case study →', 'href' => '/dev/work/rook']],
            ],
            [
                'no' => '04', 'size' => 'small', 'status' => 'building', 'pill' => '◐ In development', 'years' => null,
                'name' => 'ChessVision',
                'line' => 'Turns a video of a physical chess game into a PGN: homography warp, 64-square extraction, a constrained search over legal moves, a procedural synthetic board renderer and measured accuracy.',
                'stack' => null,
                'image' => '/media/dev/chessvision.webp', 'caption' => 'Repository',
                'links' => [['label' => 'GitHub ↗', 'href' => 'https://github.com/n0tRandomlyGenerated/chessvision']],
            ],
        ],
    ],
    [
        'no' => '04', 'anchor' => 'sound', 'title' => 'Streaming and OBS', 'layout' => 'feature',
        'entries' => [
            [
                'no' => '05', 'size' => 'plate', 'status' => 'personal', 'pill' => '◇ Personal', 'years' => null,
                'name' => 'SendNoobs',
                'line' => 'A streaming stack built end to end: OBS scenes and scene switching, browser-source overlays, an anonymous Twitch chat overlay over IRC and SSE, alert animations, a background-removal webcam, and an avatar whose mouth tracks the audio. Remotion templates cut clips from the same overlays.',
                'stack' => 'OBS · PipeWire · Remotion · Twitch IRC',
                'image' => '/media/dev/streaming.webp', 'caption' => 'OBS and Twitch',
                'links' => [],
            ],
        ],
    ],
    [
        'no' => '05', 'anchor' => 'machine', 'title' => 'The machine',
        'entries' => [
            [
                'no' => '06', 'size' => 'plate', 'status' => 'personal', 'pill' => '◇ Personal', 'years' => null,
                'name' => 'Omarchy',
                'line' => 'An Arch-based Hyprland desktop tuned for keyboard speed: tiling workspaces, a theme system that recolours every application from one palette, a custom status bar and launcher, and Wayland screen capture feeding OBS over PipeWire. RetroArch and virtual machines run beside it, with disk health, backups and boot handled from the shell.',
                'stack' => 'Arch · Hyprland · Wayland · btrfs · systemd',
                'image' => '/media/dev/machine.webp', 'caption' => 'Omarchy',
                'links' => [],
            ],
        ],
    ],
];
@endphp

<x-layouts.base title="Dev — Catalogue prototype">
    <x-status-bar />

    <header class="site-header">
        <a class="wordmark" href="/">Firas Shamieh</a>
        <nav class="nav">
            <a href="#contents">Contents</a>
            <a href="#notes">Notes</a>
            <a href="#record">Record</a>
            <a href="#contact">Contact</a>
        </nav>
    </header>

    <div class="pg-proto">
        <span>Prototype</span>
        <a href="/dev">← current Dev page</a>
    </div>

    <div class="pg-running" id="runningHead">
        <span class="pg-running-label" id="runningLabel">01 · Dev</span>
        <a href="#contents">Contents</a>
    </div>

    <main class="pg">
        <section class="pg-titlepage" id="top">
            <p class="pg-label">01 · Dev</p>
            <h1 class="pg-headline">
                <span class="line"><span class="w" style="--i:0">Tailor</span> <span class="w" style="--i:1">made</span></span>
                <span class="line"><span class="w" style="--i:2">robust</span> <span class="w" style="--i:3">software</span></span>
                <span class="line"><span class="w" style="--i:4">that</span> <span class="w" style="--i:5">can</span> <span class="w" style="--i:6">stretch,</span></span>
                <span class="line"><span class="w" style="--i:7">flex,</span> <span class="w" style="--i:8">and</span> <span class="w" style="--i:9"><em>grow.</em></span></span>
            </h1>
            <p class="pg-lede">Apps, backends, agents, integrations and the machine underneath.</p>
            <div class="hero-meta pg-meta-row">
                <span>Beirut · UTC+2/+3</span>
                <a href="mailto:firas.shamieh@gmail.com">Email</a>
                <a href="https://github.com/n0tRandomlyGenerated" target="_blank" rel="noopener">GitHub</a>
                <a href="https://linkedin.com/in/firas-shamieh-18153369" target="_blank" rel="noopener">LinkedIn</a>
            </div>

            <div class="pg-contents" id="contents">
                <p class="pg-contents-title">Contents</p>
                <ul>
                    @foreach ($chapters as $chapter)
                        <li>
                            <a href="#{{ $chapter['anchor'] }}">
                                <span class="pg-c-no">{{ $chapter['no'] }}</span>
                                <span class="pg-c-name">{{ $chapter['title'] }}</span>
                                <span class="pg-c-count">{{ count($chapter['entries']) }}</span>
                            </a>
                        </li>
                    @endforeach
                    <li>
                        <a href="#playground">
                            <span class="pg-c-no">06</span>
                            <span class="pg-c-name">Playground</span>
                            <span class="pg-c-count">2</span>
                        </a>
                    </li>
                </ul>
                <p class="pg-backmatter"><a href="#selected">07 Selected work</a> · <a href="#notes">08 Notes</a> · <a href="#record">09 Record</a> · <a href="#contact">10 Contact</a></p>
            </div>
        </section>

        @foreach ($chapters as $chapter)
            <section class="pg-chapter" id="{{ $chapter['anchor'] }}" data-chapter="{{ $chapter['no'] }} · {{ $chapter['title'] }}">
                <div class="pg-chapter-head">
                    <span class="pg-label">Chapter {{ $chapter['no'] }}</span>
                    <span class="pg-count">{{ count($chapter['entries']) }} {{ count($chapter['entries']) === 1 ? 'entry' : 'entries' }}</span>
                </div>
                <h2 class="pg-chapter-title{{ mb_strlen($chapter['title']) > 28 ? ' pg-chapter-title--long' : '' }}">{{ $chapter['title'] }}</h2>

                @if (($chapter['layout'] ?? '') === 'live')
                    <div class="pg-lives">
                        @foreach ($chapter['entries'] as $entry)
                            <article class="pg-liveentry">
                                <div class="pg-livehead">
                                    <div class="pg-livecopy">
                                        <div class="pg-meta">
                                            <span class="pg-pill pg-pill--{{ $entry['status'] }}">{{ $entry['pill'] }}</span>
                                            @if ($entry['years'])<span class="pg-years">{{ $entry['years'] }}</span>@endif
                                            <span class="pg-entry-no">No. {{ $entry['no'] }}</span>
                                        </div>
                                        <h3 class="pg-name">{{ $entry['name'] }}</h3>
                                        <p class="pg-line">{{ $entry['line'] }}</p>
                                        @if ($entry['stack'])<p class="pg-stack">{{ $entry['stack'] }}</p>@endif
                                    </div>
                                    <div class="pg-livelinks">
                                        <p class="pg-links">
                                            @foreach ($entry['links'] as $link)
                                                <a href="{{ $link['href'] }}" @if (str_starts_with($link['href'], 'http')) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
                                            @endforeach
                                        </p>
                                    </div>
                                </div>
                                <div class="pg-liveframe">
                                    @if (!empty($entry['iframe']))
                                        <iframe src="{{ $entry['iframe'] }}" title="{{ $entry['name'] }}" loading="lazy"></iframe>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @elseif (($chapter['layout'] ?? '') === 'text')
                    <div class="pg-textrows">
                        @foreach ($chapter['entries'] as $entry)
                            <article class="pg-textrow">
                                <div class="pg-meta">
                                    <span class="pg-pill pg-pill--{{ $entry['status'] }}">{{ $entry['pill'] }}</span>
                                    <span class="pg-entry-no">No. {{ $entry['no'] }}</span>
                                    @if ($entry['years'])<span class="pg-years">{{ $entry['years'] }}</span>@endif
                                </div>
                                <h3 class="pg-name pg-name--text">{{ $entry['name'] }}</h3>
                                <p class="pg-line pg-line--text">{{ $entry['line'] }}</p>
                                @if ($entry['stack'])<p class="pg-stack">{{ $entry['stack'] }}</p>@endif
                                @if (!empty($entry['links']))
                                    <p class="pg-links">
                                        @foreach ($entry['links'] as $link)
                                            <a href="{{ $link['href'] }}" @if (str_starts_with($link['href'], 'http')) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
                                        @endforeach
                                    </p>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @elseif (($chapter['layout'] ?? '') === 'feature')
                    @foreach ($chapter['entries'] as $entry)
                        <article class="pg-feature">
                            <figure class="pg-feature-figure">
                                <img src="{{ $entry['image'] }}" alt="{{ $entry['name'] }}" loading="lazy" />
                            </figure>
                            <div class="pg-feature-caption">
                                <div>
                                    <div class="pg-meta">
                                        <span class="pg-pill pg-pill--{{ $entry['status'] }}">{{ $entry['pill'] }}</span>
                                        <span class="pg-entry-no">No. {{ $entry['no'] }}</span>
                                    </div>
                                    <h3 class="pg-name">{{ $entry['name'] }}</h3>
                                </div>
                                <p class="pg-line">{{ $entry['line'] }}</p>
                                <div class="pg-feature-aside">
                                    @if ($entry['stack'])<p class="pg-stack">{{ $entry['stack'] }}</p>@endif
                                    @if (!empty($entry['links']))
                                        <p class="pg-links">
                                            @foreach ($entry['links'] as $link)
                                                <a href="{{ $link['href'] }}" @if (str_starts_with($link['href'], 'http')) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
                                            @endforeach
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                @else
                    @php $plates = array_values(array_filter($chapter['entries'], fn ($e) => $e['size'] === 'plate')); @endphp
                    @php $smalls = array_values(array_filter($chapter['entries'], fn ($e) => $e['size'] === 'small')); @endphp

                    @foreach ($plates as $entry)
                        <article class="pg-plate">
                            <figure class="pg-figure">
                                <img src="{{ $entry['image'] }}" alt="{{ $entry['name'] }}" loading="lazy" />
                            </figure>
                            <div class="pg-caption">
                                <div class="pg-meta">
                                    <span class="pg-pill pg-pill--{{ $entry['status'] }}">{{ $entry['pill'] }}</span>
                                    @if ($entry['years'])<span class="pg-years">{{ $entry['years'] }}</span>@endif
                                </div>
                                <p class="pg-entry-no">No. {{ $entry['no'] }}</p>
                                <h3 class="pg-name">{{ $entry['name'] }}</h3>
                                <p class="pg-line">{{ $entry['line'] }}</p>
                                @if ($entry['stack'])<p class="pg-stack">{{ $entry['stack'] }}</p>@endif
                                <p class="pg-links">
                                    @foreach ($entry['links'] as $link)
                                        <a href="{{ $link['href'] }}" @if (str_starts_with($link['href'], 'http')) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
                                    @endforeach
                                </p>
                            </div>
                        </article>
                    @endforeach

                    @if ($smalls)
                        <div class="pg-smallgrid">
                            @foreach ($smalls as $entry)
                                <article class="pg-small">
                                    <figure class="pg-figure pg-figure--small">
                                        <img src="{{ $entry['image'] }}" alt="{{ $entry['name'] }}" loading="lazy" />
                                    </figure>
                                    <div class="pg-meta">
                                        <span class="pg-pill pg-pill--{{ $entry['status'] }}">{{ $entry['pill'] }}</span>
                                        <span class="pg-entry-no">No. {{ $entry['no'] }}</span>
                                    </div>
                                    <h3 class="pg-name pg-name--small">{{ $entry['name'] }}</h3>
                                    <p class="pg-line">{{ $entry['line'] }}</p>
                                    @if (!empty($entry['links']))
                                        <p class="pg-links">
                                            @foreach ($entry['links'] as $link)
                                                <a href="{{ $link['href'] }}" @if (str_starts_with($link['href'], 'http')) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
                                            @endforeach
                                        </p>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    @endif
                @endif
            </section>
        @endforeach

        <section class="pg-chapter" id="playground" data-chapter="06 · Playground">
            <div class="pg-chapter-head">
                <span class="pg-label">Chapter 06</span>
                <span class="pg-count">2 entries</span>
            </div>
            <h2 class="pg-chapter-title">Playground</h2>
            <p class="pg-line pg-line--wide">Small games and experiments. Each entry shows a playable frame or a screenshot, its name, one line on how to play, and links to the build and the repo.</p>
            <ul class="pg-playlist">
                <li class="pg-playitem">
                    <div class="pg-meta">
                        <span class="pg-pill pg-pill--live">● Live</span>
                    </div>
                    <h3 class="pg-name pg-name--small">GIA Practice</h3>
                    <p class="pg-line">A free practice tool for the psychometric GIA test.</p>
                    <p class="pg-links"><a href="https://gia.firasshamieh.com" target="_blank" rel="noopener">gia.firasshamieh.com ↗</a></p>
                </li>
                <li class="pg-playitem">
                    <div class="pg-meta">
                        <span class="pg-pill pg-pill--personal">◇ Personal</span>
                    </div>
                    <h3 class="pg-name pg-name--small">Laughter analysis</h3>
                    <p class="pg-line">Laughter timelines and ranked jokes from recordings of live sets, with Arabic speech transcription.</p>
                </li>
            </ul>
        </section>

        <section class="pg-chapter" id="selected" data-chapter="07 · Selected work">
            <div class="pg-chapter-head">
                <span class="pg-label">Chapter 07</span>
                <span class="pg-count">4 entries</span>
            </div>
            <h2 class="pg-chapter-title">Selected work</h2>
            <ol class="work-list">
                <x-work-row
                    status="live"
                    label="● Live"
                    title="Awkword"
                    line="Events platform for the stand-up comedy scene. 740+ events, 108 venues, 21 countries."
                    years="2023 –"
                    href="/dev/work/awkword"
                    arrow="→"
                />
                <x-work-row
                    status="building"
                    label="◐ In development"
                    title="3annak"
                    line="Quick-commerce platform built from the ground up: Laravel 12, Redis, Reverb, two Flutter clients."
                    years="2026 –"
                    href="/dev/work/3annak"
                    arrow="→"
                />
                <x-work-row
                    status="personal"
                    label="◇ Personal"
                    title="Rook"
                    line="Agent harness built around context engineering: permission-gated tools, persistent memory, skills."
                    years="2026 –"
                    href="/dev/work/rook"
                    arrow="→"
                />
                <x-work-row
                    status="archived"
                    label="○ Archived"
                    title="WhiteBeard"
                    line="Nine years of newsroom CMS, video and live sports data: An-Nahar, An-Nahar TV, Eurosport Arabia."
                    years="2014 – 2023"
                    href="/dev/work/whitebeard"
                    arrow="→"
                />
            </ol>
        </section>

        <section class="pg-chapter" id="notes" data-chapter="08 · Notes">
            <div class="pg-chapter-head">
                <span class="pg-label">Chapter 08</span>
            </div>
            <h2 class="pg-chapter-title">Notes</h2>
            <ol class="pg-list">
                <li><a href="/dev/notes/turning-arabic-speech-into-a-cart"><span class="pg-list-no">01</span><span class="pg-list-name">Turning Arabic speech into a cart</span><span class="pg-list-year">2026</span></a></li>
                <li><a href="/dev/notes/what-a-working-agent-harness-looks-like"><span class="pg-list-no">02</span><span class="pg-list-name">What a working agent harness looks like</span><span class="pg-list-year">2026</span></a></li>
                <li><a href="/dev/notes/realtime-dispatch-with-laravel-reverb"><span class="pg-list-no">03</span><span class="pg-list-name">Realtime dispatch with Laravel Reverb</span><span class="pg-list-year">2026</span></a></li>
            </ol>
        </section>

        <section class="pg-chapter" id="record" data-chapter="09 · Record">
            <div class="pg-chapter-head">
                <span class="pg-label">Chapter 09</span>
            </div>
            <h2 class="pg-chapter-title">Record</h2>
            <div class="pg-record">
                <div>
                    <p class="pg-record-head">Experience</p>
                    <dl>
                        <dt>2023 to now</dt><dd>Independent developer. Awkword, 3annak and client work.</dd>
                        <dt>2019 to 2023</dt><dd>Senior Software Engineer, WhiteBeard.</dd>
                        <dt>2014 to 2019</dt><dd>Senior Software Developer, WhiteBeard.</dd>
                    </dl>
                </div>
                <div>
                    <p class="pg-record-head">Projects</p>
                    <dl>
                        <dt>Awkword</dt><dd>Live</dd>
                        <dt>3annak</dt><dd>In development</dd>
                        <dt>GIA Practice</dt><dd>Live</dd>
                        <dt>Rook</dt><dd>Personal</dd>
                    </dl>
                </div>
                <div>
                    <p class="pg-record-head">Skills</p>
                    <p class="pg-skills">PHP · Laravel · PostgreSQL · MySQL · Redis · Reverb · Docker · Pest · PHPStan · Livewire · Filament · Tailwind · Flutter · Dart · Python · Whisper · Git · Linux · btrfs · OBS · PipeWire</p>
                </div>
            </div>
        </section>

        <section class="pg-chapter" id="contact" data-chapter="10 · Contact">
            <div class="pg-chapter-head">
                <span class="pg-label">Chapter 10</span>
            </div>
            <h2 class="pg-chapter-title">Contact</h2>
            <ul class="pg-contact">
                <li><span class="pg-k">Email</span><a href="mailto:firas.shamieh@gmail.com">firas.shamieh@gmail.com</a></li>
                <li><span class="pg-k">GitHub</span><a href="https://github.com/n0tRandomlyGenerated" target="_blank" rel="noopener">github.com/n0tRandomlyGenerated</a></li>
                <li><span class="pg-k">LinkedIn</span><a href="https://linkedin.com/in/firas-shamieh-18153369" target="_blank" rel="noopener">linkedin.com/in/firas-shamieh-18153369</a></li>
            </ul>
        </section>
    </main>

    <script>
        (function () {
            document.documentElement.classList.add('pg-js');
            const head = document.getElementById('runningHead');
            const label = document.getElementById('runningLabel');
            const titlePage = document.getElementById('top');
            const chapters = Array.from(document.querySelectorAll('[data-chapter]'));

            const titleObserver = new IntersectionObserver(function (entries) {
                head.classList.toggle('is-visible', !entries[0].isIntersecting);
            }, { rootMargin: '-80px 0px 0px 0px' });
            titleObserver.observe(titlePage);

            const chapterObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) label.textContent = entry.target.dataset.chapter;
                });
            }, { rootMargin: '-30% 0px -60% 0px' });
            chapters.forEach(function (c) { chapterObserver.observe(c); });

            const reveal = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-in');
                        reveal.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.15 });
            document.querySelectorAll('.pg-plate, .pg-small, .pg-chapter-title, .pg-textrow, .pg-feature, .pg-liveentry').forEach(function (el) { reveal.observe(el); });
        })();
    </script>
</x-layouts.base>
