<x-layouts.base title="Firas Shamieh — Software engineer">
    <x-status-bar />

    <header class="site-header">
        <a class="wordmark" href="/">Firas Shamieh</a>
        <nav class="nav">
            <a href="#work">Work</a>
            <a href="#notes">Notes</a>
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
        </nav>
    </header>

    <main>
        <section class="hero">
            <p class="label">01 — Developer reference</p>
            <h1 class="hero-title">
                <span class="line"><span class="w" style="--i:0">Backend</span> <span class="w" style="--i:1">systems</span></span>
                <span class="line"><span class="w" style="--i:2">that</span> <span class="w" style="--i:3">have</span> <span class="w" style="--i:4">to</span></span>
                <span class="line"><span class="w" style="--i:5">stay</span> <span class="w" style="--i:6"><em>up.</em></span></span>
            </h1>
            <p class="lede">
                Twelve years writing production PHP. Nine of them on the newsroom platform behind
                An-Nahar, L'Orient-Le Jour and Raseef22. Since 2023 I have worked independently:
                <strong>Awkword</strong> is live, <strong>3annak</strong> is in development, and both are
                mine from schema to deployment.
            </p>
            <div class="hero-meta">
                <span>Beirut · UTC+2/+3</span>
                <a href="mailto:firas.shamieh@gmail.com">Email</a>
                <a href="https://github.com/n0tRandomlyGenerated" target="_blank" rel="noopener">GitHub</a>
                <a href="https://linkedin.com/in/firas-shamieh-18153369" target="_blank" rel="noopener">LinkedIn</a>
            </div>
        </section>

        <section class="section" id="work">
            <p class="label">02 — Selected work</p>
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
                    status="building"
                    label="◐ In development"
                    title="Voice ordering"
                    line="Arabic, English and Arabizi speech turned into a confirmed cart."
                    years="2026 –"
                    href="/dev/work/voice-ordering"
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

        <section class="section notes" id="notes">
            <p class="label">03 — Notes</p>
            <ol class="work-list">
                <x-note-row title="Turning Arabic speech into a cart" year="2026" href="/dev/notes/turning-arabic-speech-into-a-cart" />
                <x-note-row title="What a working agent harness looks like" year="2026" href="/dev/notes/what-a-working-agent-harness-looks-like" />
                <x-note-row title="Realtime dispatch with Laravel Reverb" year="2026" href="/dev/notes/realtime-dispatch-with-laravel-reverb" />
            </ol>
        </section>

        <section class="section" id="about">
            <p class="label">04 — About</p>
            <p class="about-lead">I care about systems that stay correct as they grow.</p>
            <p class="about-copy">
                Software engineer in Beirut. Most of what I know about production I learned in newsrooms,
                where the site cannot go down because people are reading it right now. I work in PHP and
                Laravel, with PostgreSQL, Redis and Docker, and I care about tests and CI the way other
                people care about features.
            </p>
            <p class="tools">PHP 8.5 · Laravel · PostgreSQL · Redis · Docker · Pest · PHPStan · Linux</p>
        </section>

        <section class="section" id="contact">
            <p class="label">05 — Contact</p>
            <p>Open to remote backend roles and interesting problems.</p>
            <ul class="contact-list">
                <li><span class="k">Email</span><a href="mailto:firas.shamieh@gmail.com">firas.shamieh@gmail.com</a></li>
                <li><span class="k">LinkedIn</span><a href="https://linkedin.com/in/firas-shamieh-18153369" target="_blank" rel="noopener">linkedin.com/in/firas-shamieh-18153369</a></li>
                <li><span class="k">GitHub</span><a href="https://github.com/n0tRandomlyGenerated" target="_blank" rel="noopener">github.com/n0tRandomlyGenerated</a></li>
                <li><span class="k">CV</span><a href="/Firas-Shamieh-Senior-Backend-Engineer.pdf">Firas-Shamieh-Senior-Backend-Engineer.pdf</a></li>
            </ul>
        </section>
    </main>

    <footer class="site-footer">
        <span>© 2026 Firas Shamieh</span>
        <span>Built with Laravel</span>
    </footer>

    <script>
        const el = document.getElementById('uptime');
        if (el) {
            const start = new Date(Date.UTC(2014, 3, 1));
            const now = new Date();
            let months = (now.getUTCFullYear() - start.getUTCFullYear()) * 12 + (now.getUTCMonth() - start.getUTCMonth());
            if (now.getUTCDate() < start.getUTCDate()) months--;
            const y = Math.floor(months / 12);
            const m = months % 12;
            el.textContent = `${y}y ${m}m`;
        }
    </script>
</x-layouts.base>
