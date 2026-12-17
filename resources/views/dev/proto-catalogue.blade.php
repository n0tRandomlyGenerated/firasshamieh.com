@php
    $content = require resource_path('content/site.php');
    $work = collect($content['work']);
    $experiments = collect($content['experiments']);
    $awkword = $work->firstWhere('slug', 'awkword');
    $threeannak = $work->firstWhere('slug', '3annak');
    $rook = $work->firstWhere('slug', 'rook');
    $voice = $work->firstWhere('slug', 'voice-ordering');
    $whitebeard = $work->firstWhere('slug', 'whitebeard');
@endphp

<x-layouts.base
    title="Full catalogue | Firas Shamieh"
    description="The complete catalogue of products, agents, computer vision, streaming tools, infrastructure and experiments by Firas Shamieh."
    section="catalogue"
    active="work"
>
    <main id="main-content">
        <section class="catalogue-hero" aria-labelledby="catalogue-title">
            <div class="hero-copy">
                <p class="section-code">01 / Full catalogue</p>
                <h1 id="catalogue-title">Everything<br><span>under the hood.</span></h1>
                <p class="hero-lede">Apps, backends, agents, integrations, computer vision and the machine underneath.</p>
            </div>
            <div class="hero-scene"><x-signal-scene mode="dev" /></div>
        </section>

        <nav class="catalogue-nav" aria-label="Catalogue contents">
            <a href="#products"><span>01</span> Products</a>
            <a href="#agents"><span>02</span> AI and agents</a>
            <a href="#machine"><span>03</span> Stream and machine</a>
            <a href="#playground"><span>04</span> Playground</a>
            <a href="#archive"><span>05</span> Archive</a>
            <a href="#notes"><span>06</span> Notes</a>
        </nav>

        <section class="catalogue-section" id="products" aria-labelledby="products-title">
            <div class="section-heading" data-reveal>
                <p class="section-code">C.01 / Products</p>
                <h2 id="products-title">Two products.<br>Different states.</h2>
                <p>Awkword is live. 3annak is pre-launch and in development.</p>
            </div>
            <div class="catalogue-feature-grid">
                <x-catalogue-card featured :name="$awkword['name']" category="● Live since February 2025" :line="$awkword['line']" :image="$awkword['image']" :alt="$awkword['alt']" :stack="$awkword['stack']" href="/dev/work/awkword" link-label="Read the case study" />
                <x-catalogue-card featured :name="$threeannak['name']" category="◐ In development" :line="$threeannak['line']" :image="$threeannak['image']" :alt="$threeannak['alt']" :stack="$threeannak['stack']" href="/dev/work/3annak" link-label="Read the case study" />
            </div>
            <a class="external-product-link" href="https://awkword.xyz" target="_blank" rel="noopener"><span>Visit the live product</span>awkword.xyz <i aria-hidden="true">↗</i></a>
        </section>

        <section class="catalogue-section" id="agents" aria-labelledby="agents-title">
            <div class="section-heading" data-reveal>
                <p class="section-code">C.02 / AI, agents and vision</p>
                <h2 id="agents-title">Models with<br>a job to do.</h2>
            </div>
            <div class="catalogue-grid catalogue-grid-three">
                <x-catalogue-card :name="$rook['name']" category="Agent harness" :line="$rook['line']" :image="$rook['image']" :alt="$rook['alt']" :stack="$rook['stack']" href="/dev/work/rook" link-label="Case study" />
                <x-catalogue-card :name="$voice['name']" category="Speech and language" :line="$voice['line']" :image="$voice['image']" :alt="$voice['alt']" :stack="$voice['stack']" href="/dev/work/voice-ordering" link-label="Case study" />
                @php($chess = $experiments->firstWhere('name', 'ChessVision'))
                <x-catalogue-card :name="$chess['name']" :category="$chess['category']" :line="$chess['line']" :image="$chess['image']" :alt="$chess['alt']" :stack="$chess['stack']" :href="$chess['href']" :link-label="$chess['link']" />
            </div>
        </section>

        <section class="catalogue-section" id="machine" aria-labelledby="machine-title">
            <div class="section-heading" data-reveal>
                <p class="section-code">C.03 / Streaming and the machine</p>
                <h2 id="machine-title">The whole<br>signal chain.</h2>
            </div>
            <div class="catalogue-grid">
                @foreach (['SendNoobs', 'Omarchy'] as $name)
                    @php($item = $experiments->firstWhere('name', $name))
                    <x-catalogue-card :name="$item['name']" :category="$item['category']" :line="$item['line']" :image="$item['image']" :alt="$item['alt']" :stack="$item['stack']" />
                @endforeach
            </div>
        </section>

        <section class="catalogue-section" id="playground" aria-labelledby="playground-title">
            <div class="section-heading" data-reveal>
                <p class="section-code">C.04 / Playground</p>
                <h2 id="playground-title">Small tools.<br>Real interactions.</h2>
            </div>
            <div class="catalogue-grid">
                @foreach (['GIA Practice', 'Laughter analysis'] as $name)
                    @php($item = $experiments->firstWhere('name', $name))
                    <x-catalogue-card :name="$item['name']" :category="$item['category']" :line="$item['line']" :image="$item['image']" :alt="$item['alt']" :stack="$item['stack']" :href="$item['href'] ?? null" :link-label="$item['link'] ?? null" />
                @endforeach
            </div>
        </section>

        <section class="catalogue-section archive-section" id="archive" aria-labelledby="archive-title">
            <div class="section-heading" data-reveal>
                <p class="section-code">C.05 / Archive</p>
                <h2 id="archive-title">Nine years<br>in the newsroom.</h2>
            </div>
            <x-catalogue-card featured :name="$whitebeard['name']" category="2014 to 2023" :line="$whitebeard['line']" :image="$whitebeard['image']" :alt="$whitebeard['alt']" :stack="$whitebeard['stack']" href="/dev/work/whitebeard" link-label="Read the case study" />
        </section>

        <section class="notes-section catalogue-notes" id="notes" aria-labelledby="catalogue-notes-title">
            <div class="section-heading section-heading-dark" data-reveal>
                <p class="section-code">C.06 / Notes</p>
                <h2 id="catalogue-notes-title">Read the<br>working notes.</h2>
            </div>
            <x-notes-index :items="$content['notes']" />
        </section>
    </main>
</x-layouts.base>
