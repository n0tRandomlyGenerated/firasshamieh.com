@push('head')
    @vite('resources/js/home.js')
@endpush

<x-layouts.base
    title="Firas Shamieh"
    description="Firas Shamieh. Software engineer and stand-up comedian in Beirut."
    theme="home"
>
    <a class="home-skip" href="#site">Skip to the quiet site <span aria-hidden="true">↓</span></a>

    <div class="home-experience" id="home-top" data-home-experience>
        <div class="home-sticky">
            <div class="home-fallback-art" aria-hidden="true">
                <span></span><span></span><span></span>
            </div>
            <canvas class="home-canvas" data-home-canvas aria-hidden="true"></canvas>
            <div class="home-vignette" aria-hidden="true"></div>
            <div class="home-grain" aria-hidden="true"></div>

            <header class="home-topline">
                <span>Firas Shamieh</span>
                <span>Est. 1989</span>
                <span class="home-topline-person">(human person)</span>
            </header>

            <section class="home-intro" data-home-intro aria-label="Introduction">
                <p class="home-eyebrow"><span aria-hidden="true"></span> Est. 1989</p>
                <h1 class="home-title">
                    <span>Firas</span>
                    <span>Shamieh</span>
                </h1>
                <div class="home-intro-foot">
                    <p>(human person)</p>
                    <a class="home-enter" href="#site" data-home-enter>
                        <span>Enter</span>
                        <span class="home-enter-icon" aria-hidden="true">↓</span>
                    </a>
                </div>
            </section>

            <div class="home-flight" data-home-flight aria-hidden="true">
                <span>Est. 1989</span>
                <p>Hold on.</p>
                <span>Beirut</span>
            </div>

            <section class="home-world" data-home-world aria-label="Choose a door" inert>
                <div class="home-world-heading">
                    <p>Three doors.</p>
                    <p>Pick one.</p>
                </div>
                <nav class="home-gates" aria-label="Sections">
                    <a class="home-gate home-gate--dev" href="/dev" data-home-gate="dev">
                        <span class="home-gate-no">01</span>
                        <span class="home-gate-name">Dev</span>
                        <span class="home-gate-line">Software solutions, integrations, architecture, consultation.</span>
                        <span class="home-gate-action">Enter <span aria-hidden="true">↗</span></span>
                    </a>
                    <a class="home-gate home-gate--comedy" href="/comedy" data-home-gate="comedy">
                        <span class="home-gate-no">02</span>
                        <span class="home-gate-name">Comedian</span>
                        <span class="home-gate-line">Stand-up sets, clips and dates.</span>
                        <span class="home-gate-action">Enter <span aria-hidden="true">↗</span></span>
                    </a>
                    <button class="home-gate home-gate--batman" type="button" data-home-gate="batman" data-home-batman aria-pressed="false">
                        <span class="home-gate-no">03</span>
                        <span class="home-gate-name">Batman?</span>
                        <span class="home-gate-line">Nooo, surely not. He can't be.</span>
                        <span class="home-gate-action">Check the signal <span aria-hidden="true">+</span></span>
                    </button>
                </nav>
            </section>

            <div class="home-signal" data-home-signal role="status" aria-live="polite"></div>

            <footer class="home-bottomline">
                <span data-home-phase>01 / Ignition</span>
                <span class="home-scroll-hint">Scroll to enter</span>
                <span class="home-progress" aria-hidden="true"><span data-home-progress></span></span>
            </footer>
        </div>
    </div>

    <main class="home-site" id="site" tabindex="-1">
        <header class="home-site-top">
            <span>Est. 1989</span>
            <a href="#home-top" data-home-replay>Replay the entrance <span aria-hidden="true">↑</span></a>
        </header>

        <section class="home-site-hero" aria-labelledby="quiet-title">
            <div>
                <p class="home-site-kicker">Firas Shamieh</p>
                <h2 class="home-site-title" id="quiet-title">Firas<br><em>Shamieh</em></h2>
            </div>
            <p class="home-site-person">(human person)</p>
        </section>

        <nav class="home-doors" aria-label="Sections">
            <a class="home-door" href="/dev">
                <span class="home-door-no">01</span>
                <span class="home-door-name">Dev</span>
                <span class="home-door-line">Software solutions, integrations, architecture, consultation.</span>
                <span class="home-door-arrow" aria-hidden="true">↗</span>
            </a>
            <a class="home-door" href="/comedy">
                <span class="home-door-no">02</span>
                <span class="home-door-name">Comedian</span>
                <span class="home-door-line">Stand-up sets, clips and dates.</span>
                <span class="home-door-arrow" aria-hidden="true">↗</span>
            </a>
            <div class="home-door home-door--batman">
                <span class="home-door-no">03</span>
                <span class="home-door-name">Batman?</span>
                <span class="home-door-line">Nooo, surely not. He can't be.</span>
                <span class="home-door-arrow" aria-hidden="true">?</span>
            </div>
        </nav>

        <footer class="home-site-foot">
            <span>Beirut</span>
            <span>Software / Stand-up</span>
        </footer>
    </main>

    <noscript>
        <style>
            .home-experience { display: none; }
            .home-skip { display: none; }
            .home-site-top a { display: none; }
        </style>
    </noscript>
</x-layouts.base>
