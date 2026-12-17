<x-layouts.base
    title="Firas Shamieh | Software and stand-up"
    description="Firas Shamieh. Software engineer and stand-up comedian in Beirut. Enter development, comedy, or check the signal."
    section="home"
>
    <main class="home-main" id="main-content">
        <section class="home-hero" aria-labelledby="home-title">
            <div class="home-scene-wrap">
                <x-signal-scene mode="home" />
            </div>

            <div class="home-coordinate" aria-hidden="true">33.8938° N<br>35.5018° E</div>

            <div class="home-heading">
                <p class="home-kicker">Beirut, Lebanon <span>/</span> Est. 1989</p>
                <h1 id="home-title"><span>Firas</span><span>Shamieh</span></h1>
            </div>

            <div class="home-intro">
                <p>Software engineer.<br>Stand-up comedian.<br><span>Human person.</span></p>
                <p class="home-summary">Twelve years writing production software. Jokes told on stages from Beirut to Dubai.</p>
            </div>

            <nav class="home-doors" aria-label="Choose a channel">
                <a class="home-door door-dev" href="/dev" data-channel="dev">
                    <span class="door-number">01 / CHANNEL</span>
                    <strong>Dev</strong>
                    <span class="door-description">Products, backends, agents and notes from inside the systems.</span>
                    <span class="door-action">Enter <i aria-hidden="true">↗</i></span>
                </a>
                <a class="home-door door-comedy" href="/comedy" data-channel="comedy">
                    <span class="door-number">02 / CHANNEL</span>
                    <strong>Comedian</strong>
                    <span class="door-description">Stand-up clips, photographs, show posters and bookings.</span>
                    <span class="door-action">Enter <i aria-hidden="true">↗</i></span>
                </a>
                <button class="home-door door-batman" type="button" data-channel="batman" data-batman-open>
                    <span class="door-number">03 / UNKNOWN</span>
                    <strong>Batman?</strong>
                    <span class="door-description">Nooo, surely not. He can't be.</span>
                    <span class="door-action">Check the signal <i aria-hidden="true">+</i></span>
                </button>
            </nav>

            <div class="home-scroll-note" aria-hidden="true"><span></span> Choose a frequency</div>
        </section>
    </main>

    <dialog class="signal-dialog" data-batman-dialog aria-labelledby="signal-title">
        <button class="dialog-close" type="button" data-batman-close aria-label="Close the signal">×</button>
        <p class="signal-dialog-label">03 / Signal received</p>
        <div class="bat-signal" aria-hidden="true"><span>?</span></div>
        <h2 id="signal-title">Nooo, surely not.<br>He can't be.</h2>
        <p>The signal is inconclusive. The software and the jokes remain suspiciously well timed.</p>
        <button class="text-link" type="button" data-batman-close>Return to the channels <span aria-hidden="true">↗</span></button>
    </dialog>
    <noscript><p class="noscript-note">Batman? Nooo, surely not. He can't be.</p></noscript>
</x-layouts.base>
