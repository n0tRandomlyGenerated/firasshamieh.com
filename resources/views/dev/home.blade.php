@php
    $content = require resource_path('content/site.php');
@endphp

<x-layouts.base
    title="Development | Firas Shamieh"
    description="Products, backends, agents and technical notes by Firas Shamieh, a software engineer in Beirut."
    section="dev"
    active="work"
>
    <main id="main-content">
        <section class="page-hero dev-hero" aria-labelledby="dev-title">
            <div class="hero-copy">
                <p class="section-code">01 / Development</p>
                <h1 id="dev-title">Systems that<br><span>stay up.</span></h1>
                <p class="hero-lede">Twelve years writing production PHP. Nine on the newsroom platform behind An-Nahar, L'Orient-Le Jour and Raseef22. Now building products from schema to deployment.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="#work">Explore the work <span aria-hidden="true">↓</span></a>
                    <a class="text-link" href="mailto:firas.shamieh@gmail.com">firas.shamieh@gmail.com <span aria-hidden="true">↗</span></a>
                </div>
            </div>
            <div class="hero-scene">
                <x-signal-scene mode="dev" />
                <p class="scene-note"><span>INPUT</span> PHP / PostgreSQL / Redis <span>OUTPUT</span> Working software</p>
            </div>
            <div class="hero-side-note">BEIRUT<br>UTC+2/+3</div>
        </section>

        <div class="channel-strip" aria-label="Current work">
            <span><i class="status-dot live-dot"></i> Awkword is live</span>
            <span><i class="status-dot building-dot"></i> 3annak is in development</span>
            <span>One engineer, end to end</span>
        </div>

        <section class="content-section work-section" id="work" aria-labelledby="work-title">
            <div class="section-heading" data-reveal>
                <p class="section-code">01.1 / Case studies</p>
                <h2 id="work-title">Selected work</h2>
                <a class="text-link" href="/dev/proto/catalogue">Open the full catalogue <span aria-hidden="true">↗</span></a>
            </div>
            <x-work-index :items="$content['work']" />
        </section>

        <section class="notes-section" id="notes" aria-labelledby="notes-title">
            <div class="section-heading section-heading-dark" data-reveal>
                <p class="section-code">01.2 / Engineering notes</p>
                <h2 id="notes-title">From inside<br>the machine.</h2>
                <p>Implementation details, failure modes and the decisions that make the next change possible.</p>
            </div>
            <x-notes-index :items="$content['notes']" />
        </section>

        <section class="about-section content-section" id="about" aria-labelledby="about-title">
            <div class="about-title-wrap" data-reveal>
                <p class="section-code">01.3 / About</p>
                <h2 id="about-title">Correct as it<br><span>grows.</span></h2>
            </div>
            <div class="about-copy" data-reveal>
                <p class="about-lead">I care about systems that stay correct as they grow.</p>
                <p>Most of what I know about production I learned in newsrooms, where the site cannot go down because people are reading it right now. I work in PHP and Laravel, with PostgreSQL, Redis and Docker. Tests and CI are part of the feature, not an afterthought.</p>
                <ul class="tool-line" aria-label="Tools">
                    <li>PHP 8.5</li><li>Laravel</li><li>PostgreSQL</li><li>Redis</li><li>Docker</li><li>Pest</li><li>PHPStan</li><li>Linux</li>
                </ul>
            </div>
        </section>

        <section class="contact-section" id="contact" aria-labelledby="contact-title">
            <p class="section-code">01.4 / Contact</p>
            <h2 id="contact-title">Bring the<br>interesting problem.</h2>
            <div class="contact-links">
                <a href="mailto:firas.shamieh@gmail.com"><span>Email</span>firas.shamieh@gmail.com<i aria-hidden="true">↗</i></a>
                <a href="https://github.com/n0tRandomlyGenerated" target="_blank" rel="noopener"><span>GitHub</span>@n0tRandomlyGenerated<i aria-hidden="true">↗</i></a>
                <a href="https://linkedin.com/in/firas-shamieh-18153369" target="_blank" rel="noopener"><span>LinkedIn</span>Firas Shamieh<i aria-hidden="true">↗</i></a>
            </div>
        </section>
    </main>
</x-layouts.base>
