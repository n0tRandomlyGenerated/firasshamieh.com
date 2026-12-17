import '@fontsource-variable/bricolage-grotesque';
import '@fontsource-variable/figtree';
import '@fontsource-variable/jetbrains-mono';

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
const header = document.querySelector('[data-site-header]');
const menuToggle = document.querySelector('[data-menu-toggle]');
const siteNav = document.querySelector('[data-site-nav]');

function setMenu(open) {
    if (!header || !menuToggle) return;
    header.classList.toggle('is-open', open);
    menuToggle.setAttribute('aria-expanded', String(open));
    menuToggle.querySelector('.menu-toggle-label').textContent = open ? 'Close' : 'Menu';
    document.body.classList.toggle('menu-open', open);
}

menuToggle?.addEventListener('click', () => {
    setMenu(menuToggle.getAttribute('aria-expanded') !== 'true');
});
siteNav?.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setMenu(false)));
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') setMenu(false);
});
window.matchMedia('(min-width: 901px)').addEventListener('change', (event) => {
    if (event.matches) setMenu(false);
});

const progressBar = document.querySelector('[data-scroll-progress]');
let scrollTicking = false;
function updateScrollState() {
    const scrollTop = window.scrollY;
    const distance = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
    header?.classList.toggle('is-scrolled', scrollTop > 16);
    if (progressBar) progressBar.style.transform = `scaleX(${Math.min(1, scrollTop / distance)})`;
    scrollTicking = false;
}
window.addEventListener('scroll', () => {
    if (!scrollTicking) {
        scrollTicking = true;
        requestAnimationFrame(updateScrollState);
    }
}, { passive: true });
window.addEventListener('resize', updateScrollState, { passive: true });
updateScrollState();

const revealItems = document.querySelectorAll('[data-reveal]');
if (reducedMotion.matches || !('IntersectionObserver' in window)) {
    revealItems.forEach((item) => item.classList.add('is-visible'));
} else {
    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.08, rootMargin: '0px 0px -5% 0px' });
    revealItems.forEach((item) => revealObserver.observe(item));
}

function slugify(value) {
    return value.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
}

document.querySelectorAll('[data-article-body]').forEach((article) => {
    const toc = article.closest('.article-layout')?.querySelector('[data-article-toc]');
    const list = toc?.querySelector('ol');
    if (!toc || !list) return;

    const headings = [...article.querySelectorAll('h2')];
    headings.forEach((heading, index) => {
        heading.id = `${slugify(heading.textContent) || 'section'}-${index + 1}`;
        const item = document.createElement('li');
        const link = document.createElement('a');
        link.href = `#${heading.id}`;
        link.textContent = heading.textContent;
        item.append(link);
        list.append(item);
    });

    if ('IntersectionObserver' in window) {
        const headingObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                list.querySelectorAll('a').forEach((link) => {
                    link.classList.toggle('is-active', link.hash === `#${entry.target.id}`);
                });
            });
        }, { rootMargin: '-18% 0px -68% 0px' });
        headings.forEach((heading) => headingObserver.observe(heading));
    }
});

const batmanDialog = document.querySelector('[data-batman-dialog]');
document.querySelector('[data-batman-open]')?.addEventListener('click', () => {
    if (!batmanDialog) return;
    if (typeof batmanDialog.showModal === 'function') batmanDialog.showModal();
    else batmanDialog.setAttribute('open', '');
    window.dispatchEvent(new CustomEvent('signal:accent', { detail: 'batman' }));
});
batmanDialog?.querySelectorAll('[data-batman-close]').forEach((button) => {
    button.addEventListener('click', () => batmanDialog.close());
});
batmanDialog?.addEventListener('click', (event) => {
    if (event.target !== batmanDialog) return;
    const bounds = batmanDialog.getBoundingClientRect();
    if (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom) {
        batmanDialog.close();
    }
});
batmanDialog?.addEventListener('close', () => {
    window.dispatchEvent(new CustomEvent('signal:accent', { detail: 'home' }));
});

document.querySelectorAll('[data-channel]').forEach((channel) => {
    const activate = () => window.dispatchEvent(new CustomEvent('signal:accent', { detail: channel.dataset.channel }));
    const reset = () => window.dispatchEvent(new CustomEvent('signal:accent', { detail: 'home' }));
    channel.addEventListener('pointerenter', activate);
    channel.addEventListener('focus', activate);
    channel.addEventListener('pointerleave', reset);
    channel.addEventListener('blur', reset);
});

const sceneElement = document.querySelector('[data-signal-scene]');
if (sceneElement) {
    if (reducedMotion.matches) {
        sceneElement.dataset.webgl = 'reduced-motion';
    } else {
        sceneElement.dataset.webgl = 'loading';
        import('./signal-scene.js')
            .then(({ createSignalScene }) => {
                const scene = createSignalScene(sceneElement);
                sceneElement.dataset.webgl = 'ready';
                sceneElement.classList.add('is-webgl');

                sceneElement.querySelector('canvas')?.addEventListener('webglcontextlost', (event) => {
                    event.preventDefault();
                    scene.dispose();
                    sceneElement.classList.remove('is-webgl');
                    sceneElement.dataset.webgl = 'context-lost';
                });

                reducedMotion.addEventListener('change', (event) => {
                    if (!event.matches) return;
                    scene.dispose();
                    sceneElement.classList.remove('is-webgl');
                    sceneElement.dataset.webgl = 'reduced-motion';
                }, { once: true });
            })
            .catch(() => {
                sceneElement.dataset.webgl = 'unavailable';
                sceneElement.classList.remove('is-webgl');
            });
    }
}
