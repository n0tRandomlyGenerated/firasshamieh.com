import '../css/home.css';

const body = document.body;
const experience = document.querySelector('[data-home-experience]');
const canvas = document.querySelector('[data-home-canvas]');
const intro = document.querySelector('[data-home-intro]');
const flight = document.querySelector('[data-home-flight]');
const world = document.querySelector('[data-home-world]');
const phaseLabel = document.querySelector('[data-home-phase]');
const meter = document.querySelector('[data-home-progress]');
const signal = document.querySelector('[data-home-signal]');
const experienceChrome = document.querySelectorAll('.home-topline, .home-bottomline');
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

const clamp = (value, min = 0, max = 1) => Math.min(max, Math.max(min, value));
const smoothstep = (from, to, value) => {
    const x = clamp((value - from) / (to - from));
    return x * x * (3 - 2 * x);
};

let scene;
let frame;
let signalTimer;

function showSignal() {
    if (!signal) return;

    clearTimeout(signalTimer);
    signal.textContent = "Signal received. Nooo, surely not. He can't be.";
    signal.classList.add('is-visible');
    document.querySelector('[data-home-batman]')?.setAttribute('aria-pressed', 'true');
    scene?.triggerBatman();

    signalTimer = window.setTimeout(() => {
        signal.classList.remove('is-visible');
        document.querySelector('[data-home-batman]')?.setAttribute('aria-pressed', 'false');
    }, 3600);
}

function useFallback(reason) {
    body.classList.remove('home--webgl');
    body.classList.add('home--static');
    body.dataset.webgl = reason;
    world?.setAttribute('inert', '');
    intro?.removeAttribute('inert');
    if (frame) cancelAnimationFrame(frame);
    scene?.dispose();
    scene = undefined;
}

if (reducedMotion.matches) {
    body.classList.add('home--static');
    body.dataset.webgl = 'reduced-motion';
} else {
    body.dataset.webgl = 'loading';

    import('./home-scene.js')
        .then(({ createHomeScene }) => {
            scene = createHomeScene(canvas);
            body.classList.add('home--webgl');
            body.classList.remove('home--static');
            body.dataset.webgl = 'ready';

            let target = 0;
            let progress = 0;
            let previousTime = performance.now();
            const startTime = previousTime;
            const pointer = { x: 0, y: 0 };

            function measure() {
                const distance = Math.max(1, experience.offsetHeight - window.innerHeight);
                target = clamp(window.scrollY / distance);
                scene.resize();
            }

            function onPointerMove(event) {
                pointer.x = (event.clientX / window.innerWidth - 0.5) * 2;
                pointer.y = (event.clientY / window.innerHeight - 0.5) * 2;
            }

            function render(now) {
                frame = requestAnimationFrame(render);
                if (document.hidden) {
                    previousTime = now;
                    return;
                }

                const delta = Math.min((now - previousTime) / 1000, 0.05);
                previousTime = now;
                progress += (target - progress) * (1 - Math.exp(-delta * 9));
                if (Math.abs(target - progress) < 0.0001) progress = target;

                const introOpacity = 1 - smoothstep(0.08, 0.2, progress);
                const flightOpacity = smoothstep(0.19, 0.27, progress) * (1 - smoothstep(0.43, 0.52, progress));
                const worldOpacity = smoothstep(0.52, 0.62, progress) * (1 - smoothstep(0.8, 0.9, progress));
                const worldActive = worldOpacity > 0.7;

                intro.style.opacity = introOpacity.toFixed(3);
                intro.style.transform = `translate3d(0, ${(-progress * 120).toFixed(1)}px, 0)`;
                intro.style.visibility = introOpacity < 0.01 ? 'hidden' : 'visible';
                intro.toggleAttribute('inert', introOpacity < 0.5);

                flight.style.opacity = flightOpacity.toFixed(3);
                world.style.opacity = worldOpacity.toFixed(3);
                world.style.transform = `translate3d(0, ${((1 - worldOpacity) * 34).toFixed(1)}px, 0)`;
                world.style.visibility = worldOpacity < 0.01 ? 'hidden' : 'visible';
                world.style.pointerEvents = worldActive ? 'auto' : 'none';
                world.toggleAttribute('inert', !worldActive);
                const quietFade = smoothstep(0.84, 0.99, progress);
                canvas.style.opacity = (1 - quietFade).toFixed(3);
                experience.style.backgroundColor = `rgb(${Math.round(3 + quietFade * 240)}, ${Math.round(3 + quietFade * 237)}, ${Math.round(3 + quietFade * 229)})`;
                experienceChrome.forEach((element) => { element.style.opacity = (1 - quietFade).toFixed(3); });
                meter.style.transform = `scaleX(${progress.toFixed(4)})`;

                let phase = '01 / Ignition';
                if (progress >= 0.2 && progress < 0.52) phase = '02 / Transit';
                if (progress >= 0.52 && progress < 0.84) phase = '03 / Three doors';
                if (progress >= 0.84) phase = '04 / Quiet';
                if (phaseLabel.textContent !== phase) phaseLabel.textContent = phase;
                body.dataset.phase = phase.slice(0, 2);
                body.classList.toggle('home--at-site', progress > 0.96);

                if (progress < 0.995 || target < 0.995) {
                    scene.update(progress, (now - startTime) / 1000, delta, pointer);
                }
            }

            window.addEventListener('scroll', measure, { passive: true });
            window.addEventListener('resize', measure, { passive: true });
            window.addEventListener('pointermove', onPointerMove, { passive: true });
            canvas.addEventListener('webglcontextlost', (event) => {
                event.preventDefault();
                useFallback('context-lost');
            });
            reducedMotion.addEventListener('change', (event) => {
                if (event.matches) useFallback('reduced-motion');
            }, { once: true });

            document.querySelector('[data-home-enter]')?.addEventListener('click', (event) => {
                event.preventDefault();
                const distance = experience.offsetHeight - window.innerHeight;
                window.scrollTo({ top: distance * 0.66, behavior: 'smooth' });
            });

            document.querySelectorAll('[data-home-gate]').forEach((gate) => {
                const name = gate.dataset.homeGate;
                gate.addEventListener('pointerenter', () => scene?.setHover(name));
                gate.addEventListener('pointerleave', () => scene?.setHover(null));
                gate.addEventListener('focus', () => scene?.setHover(name));
                gate.addEventListener('blur', () => scene?.setHover(null));
            });

            measure();
            frame = requestAnimationFrame(render);
        })
        .catch((error) => {
            console.warn('The 3D entrance is unavailable. Showing the quiet site instead.', error);
            useFallback('unavailable');
        });
}

document.querySelector('[data-home-batman]')?.addEventListener('click', showSignal);
document.querySelector('[data-home-replay]')?.addEventListener('click', (event) => {
    event.preventDefault();
    window.scrollTo({ top: 0, behavior: reducedMotion.matches ? 'instant' : 'smooth' });
});
