import '@fontsource-variable/figtree';
import '@fontsource-variable/jetbrains-mono';
import '@fontsource-variable/newsreader';
import '@fontsource-variable/newsreader/wght-italic.css';

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
const nameCanvas = document.querySelector('[data-name-canvas]');
const nameFallback = document.querySelector('[data-name-fallback]');
let typeModulePromise;

function loadTypeTerrain() {
    if (!typeModulePromise) {
        typeModulePromise = import('./home-topography.js').catch(() => {
            typeModulePromise = null;
            return null;
        });
    }
    return typeModulePromise;
}

async function initialiseNameTerrain() {
    if (!nameCanvas) return;
    const module = await loadTypeTerrain();
    if (!module) return;

    await document.fonts.ready;
    const terrain = module.createTypeTerrain(nameCanvas, { reducedMotion });
    if (!terrain) return;
    nameFallback.hidden = true;
    nameCanvas.classList.add('is-ready');
}

initialiseNameTerrain();
