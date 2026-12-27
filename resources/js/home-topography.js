const INK = '238 234 224';
const ACCENT = '215 249 157';

// Exact Euclidean distance transform, applied to both sides of the glyph mask.
function distanceTransform(features, width, height) {
    const size = width * height;
    const infinity = 1e12;
    const values = new Float64Array(size);
    const scratch = new Float64Array(Math.max(width, height));
    const sites = new Int32Array(Math.max(width, height));
    const boundaries = new Float64Array(Math.max(width, height) + 1);

    for (let index = 0; index < size; index += 1) {
        values[index] = features[index] ? 0 : infinity;
    }

    function transformColumn(offset, stride, length) {
        for (let index = 0; index < length; index += 1) {
            scratch[index] = values[offset + index * stride];
        }

        let k = 0;
        sites[0] = 0;
        boundaries[0] = -infinity;
        boundaries[1] = infinity;

        for (let q = 1; q < length; q += 1) {
            let site = sites[k];
            let intersection = ((scratch[q] + q * q) - (scratch[site] + site * site)) / (2 * q - 2 * site);
            while (intersection <= boundaries[k]) {
                k -= 1;
                site = sites[k];
                intersection = ((scratch[q] + q * q) - (scratch[site] + site * site)) / (2 * q - 2 * site);
            }
            k += 1;
            sites[k] = q;
            boundaries[k] = intersection;
            boundaries[k + 1] = infinity;
        }

        k = 0;
        for (let q = 0; q < length; q += 1) {
            while (boundaries[k + 1] < q) k += 1;
            const delta = q - sites[k];
            values[offset + q * stride] = delta * delta + scratch[sites[k]];
        }
    }

    for (let y = 0; y < height; y += 1) transformColumn(y * width, 1, width);
    for (let x = 0; x < width; x += 1) transformColumn(x, width, height);

    const distances = new Float32Array(size);
    for (let index = 0; index < size; index += 1) distances[index] = Math.sqrt(values[index]);
    return distances;
}

function smoothField(source, width, height) {
    const smoothed = new Float32Array(source.length);
    for (let y = 0; y < height; y += 1) {
        for (let x = 0; x < width; x += 1) {
            const index = y * width + x;
            if (x === 0 || y === 0 || x === width - 1 || y === height - 1) {
                smoothed[index] = source[index];
                continue;
            }
            smoothed[index] = (
                source[index] * 4
                + (source[index - 1] + source[index + 1] + source[index - width] + source[index + width]) * 2
                + source[index - width - 1] + source[index - width + 1]
                + source[index + width - 1] + source[index + width + 1]
            ) / 16;
        }
    }
    return smoothed;
}

function crossing(x1, y1, value1, x2, y2, value2, level) {
    const range = value2 - value1;
    const amount = Math.abs(range) < 0.00001 ? 0.5 : Math.max(0, Math.min(1, (level - value1) / range));
    return [x1 + (x2 - x1) * amount, y1 + (y2 - y1) * amount];
}

// Marching squares turns each elevation into one Path2D containing every iso-line.
function contourPath(field, width, height, level) {
    const path = new Path2D();

    function segment(from, to) {
        path.moveTo(from[0], from[1]);
        path.lineTo(to[0], to[1]);
    }

    for (let y = 0; y < height - 1; y += 1) {
        for (let x = 0; x < width - 1; x += 1) {
            const index = y * width + x;
            const a = field[index];
            const b = field[index + 1];
            const c = field[index + width + 1];
            const d = field[index + width];
            const corners = (a >= level ? 1 : 0) | (b >= level ? 2 : 0) | (c >= level ? 4 : 0) | (d >= level ? 8 : 0);
            if (corners === 0 || corners === 15) continue;

            const top = crossing(x, y, a, x + 1, y, b, level);
            const right = crossing(x + 1, y, b, x + 1, y + 1, c, level);
            const bottom = crossing(x, y + 1, d, x + 1, y + 1, c, level);
            const left = crossing(x, y, a, x, y + 1, d, level);

            switch (corners) {
                case 1: case 14: segment(left, top); break;
                case 2: case 13: segment(top, right); break;
                case 3: case 12: segment(left, right); break;
                case 4: case 11: segment(right, bottom); break;
                case 5: segment(left, top); segment(right, bottom); break;
                case 6: case 9: segment(top, bottom); break;
                case 7: case 8: segment(bottom, left); break;
                case 10: segment(top, right); segment(bottom, left); break;
            }
        }
    }
    return path;
}

export function createTypeTerrain(canvas, { reducedMotion }) {
    const context = canvas.getContext('2d', { alpha: true });
    if (!context) return null;

    let width = 0;
    let height = 0;
    let gridWidth = 0;
    let gridHeight = 0;
    let fontSize = 0;
    let unit = 1;
    let baseField = new Float32Array();
    let workingField = new Float32Array();
    let maskCanvas = document.createElement('canvas');
    let levels = [];
    let restingPaths = [];
    let frame = 0;
    let resizeTimer = 0;
    let destroyed = false;
    let introStart = 0;

    const point = { x: 0, y: 0, targetX: 0, targetY: 0, strength: 0, targetStrength: 0 };
    const colors = [
        `rgb(${ACCENT} / 5%)`,
        `rgb(${ACCENT} / 8%)`,
        `rgb(${ACCENT} / 13%)`,
        `rgb(${INK} / 94%)`,
        `rgb(${INK} / 72%)`,
        `rgb(${ACCENT} / 58%)`,
        `rgb(${INK} / 56%)`,
        `rgb(${ACCENT} / 45%)`,
        `rgb(${INK} / 36%)`,
        `rgb(${ACCENT} / 28%)`,
    ];

    function buildLetterforms() {
        maskCanvas.width = gridWidth;
        maskCanvas.height = gridHeight;
        const mask = maskCanvas.getContext('2d', { willReadFrequently: true });
        const portrait = gridHeight > gridWidth * 1.15;
        fontSize = portrait ? gridWidth / 3.55 : Math.min(gridWidth / 4.6, gridHeight / 2.15);
        unit = fontSize / 100;

        mask.clearRect(0, 0, gridWidth, gridHeight);
        mask.fillStyle = '#ffffff';
        mask.textBaseline = 'alphabetic';
        mask.font = `italic 400 ${fontSize}px "Newsreader Variable", Georgia, serif`;
        mask.letterSpacing = `${-fontSize * 0.055}px`;
        const lastWidth = mask.measureText('Shamieh').width;
        if (lastWidth > gridWidth * 0.82) fontSize *= (gridWidth * 0.82) / lastWidth;
        unit = fontSize / 100;

        const firstBaseline = gridHeight * (portrait ? 0.44 : 0.43);
        const secondBaseline = firstBaseline + fontSize * 0.94;
        mask.font = `580 ${fontSize}px "Figtree Variable", Arial, sans-serif`;
        mask.letterSpacing = `${-fontSize * 0.065}px`;
        mask.fillText('Firas', gridWidth * 0.01, firstBaseline);
        mask.font = `italic 400 ${fontSize}px "Newsreader Variable", Georgia, serif`;
        mask.letterSpacing = `${-fontSize * 0.055}px`;
        mask.fillText('Shamieh', gridWidth * (portrait ? 0.06 : 0.075), secondBaseline);

        const pixels = mask.getImageData(0, 0, gridWidth, gridHeight).data;
        const inside = new Uint8Array(gridWidth * gridHeight);
        const outside = new Uint8Array(gridWidth * gridHeight);
        for (let index = 0; index < inside.length; index += 1) {
            inside[index] = pixels[index * 4 + 3] > 140 ? 1 : 0;
            outside[index] = inside[index] ? 0 : 1;
        }

        const toOutside = distanceTransform(outside, gridWidth, gridHeight);
        const toInside = distanceTransform(inside, gridWidth, gridHeight);
        const signed = new Float32Array(inside.length);
        for (let index = 0; index < signed.length; index += 1) {
            signed[index] = inside[index] ? toOutside[index] : -toInside[index];
        }
        baseField = smoothField(smoothField(signed, gridWidth, gridHeight), gridWidth, gridHeight);
        workingField = new Float32Array(baseField.length);
        levels = [-12, -7, -3, 0, 1.5, 3.5, 6, 9, 12.5, 17].map((level) => level * unit);
        restingPaths = levels.map((level) => contourPath(baseField, gridWidth, gridHeight, level));
        point.x = point.targetX = gridWidth * 0.5;
        point.y = point.targetY = gridHeight * 0.5;
        point.strength = point.targetStrength = 0;
    }

    function resize() {
        const bounds = canvas.getBoundingClientRect();
        width = Math.max(1, Math.round(bounds.width));
        height = Math.max(1, Math.round(bounds.height));
        const pixelRatio = Math.min(window.devicePixelRatio || 1, 1.5);
        canvas.width = Math.round(width * pixelRatio);
        canvas.height = Math.round(height * pixelRatio);
        context.setTransform(pixelRatio, 0, 0, pixelRatio, 0, 0);

        const gridScale = Math.sqrt(190000 / (width * height));
        gridWidth = Math.max(160, Math.round(width * gridScale));
        gridHeight = Math.max(160, Math.round(height * gridScale));
        buildLetterforms();
        draw();
    }

    function elevateField() {
        workingField.set(baseField);
        if (point.strength < 0.005) return restingPaths;

        const radius = fontSize * 0.33;
        const reach = radius * 2.25;
        const minX = Math.max(0, Math.floor(point.x - reach));
        const maxX = Math.min(gridWidth - 1, Math.ceil(point.x + reach));
        const minY = Math.max(0, Math.floor(point.y - reach));
        const maxY = Math.min(gridHeight - 1, Math.ceil(point.y + reach));

        for (let y = minY; y <= maxY; y += 1) {
            for (let x = minX; x <= maxX; x += 1) {
                const index = y * gridWidth + x;
                const surface = Math.max(0, Math.min(1, (baseField[index] + 7 * unit) / (11 * unit)));
                if (surface === 0) continue;
                const dx = x - point.x;
                const dy = y - point.y;
                const lift = Math.exp(-(dx * dx + dy * dy) / (2 * radius * radius));
                workingField[index] += point.strength * lift * surface;
            }
        }
        return levels.map((level) => contourPath(workingField, gridWidth, gridHeight, level));
    }

    function draw() {
        if (destroyed || !width || !height) return;
        context.clearRect(0, 0, width, height);
        context.save();
        context.globalAlpha = 0.05;
        context.drawImage(maskCanvas, 0, 0, width, height);
        context.restore();

        const paths = elevateField();
        const scaleX = width / Math.max(1, gridWidth - 1);
        const scaleY = height / Math.max(1, gridHeight - 1);
        context.save();
        context.scale(scaleX, scaleY);
        context.lineCap = 'round';
        context.lineJoin = 'round';
        paths.forEach((path, index) => {
            context.strokeStyle = colors[index];
            context.lineWidth = (index === 3 ? 1 : 0.72) / Math.max(scaleX, scaleY);
            context.stroke(path);
        });
        context.restore();
    }

    function render(now = performance.now()) {
        frame = 0;
        if (destroyed || reducedMotion.matches) return;
        if (introStart) {
            const progress = Math.min(1, (now - introStart) / 1900);
            const eased = progress * progress * (3 - 2 * progress);
            point.targetX = gridWidth * (0.16 + eased * 0.7);
            point.targetY = gridHeight * (0.47 + Math.sin(progress * Math.PI) * 0.08);
            point.targetStrength = fontSize * 0.25 * Math.sin(progress * Math.PI);
            if (progress === 1) {
                introStart = 0;
                point.targetStrength = 0;
            }
        }
        point.x += (point.targetX - point.x) * 0.19;
        point.y += (point.targetY - point.y) * 0.19;
        point.strength += (point.targetStrength - point.strength) * 0.16;
        draw();
        const unsettled = introStart
            || Math.abs(point.targetX - point.x) > 0.02
            || Math.abs(point.targetY - point.y) > 0.02
            || Math.abs(point.targetStrength - point.strength) > 0.005;
        if (unsettled) frame = requestAnimationFrame(render);
    }

    function queueRender() {
        if (reducedMotion.matches) {
            draw();
            return;
        }
        if (!frame) frame = requestAnimationFrame(render);
    }

    function locate(event) {
        const bounds = canvas.getBoundingClientRect();
        point.targetX = ((event.clientX - bounds.left) / bounds.width) * gridWidth;
        point.targetY = ((event.clientY - bounds.top) / bounds.height) * gridHeight;
        if (point.targetStrength === 0 && point.strength < 0.01) {
            point.x = point.targetX;
            point.y = point.targetY;
        }
    }

    function onPointerMove(event) {
        if (reducedMotion.matches) return;
        introStart = 0;
        locate(event);
        point.targetStrength = fontSize * 0.16;
        queueRender();
    }

    function onPointerLeave() {
        if (!reducedMotion.matches) {
            point.targetStrength = 0;
            queueRender();
        }
    }

    function onResize() {
        window.clearTimeout(resizeTimer);
        resizeTimer = window.setTimeout(resize, 120);
    }

    function onMotionChange() {
        if (reducedMotion.matches) {
            cancelAnimationFrame(frame);
            frame = 0;
            introStart = 0;
            point.strength = point.targetStrength = 0;
            draw();
        }
    }

    canvas.addEventListener('pointermove', onPointerMove);
    canvas.addEventListener('pointerleave', onPointerLeave);
    canvas.addEventListener('pointercancel', onPointerLeave);
    window.addEventListener('resize', onResize);
    reducedMotion.addEventListener('change', onMotionChange);
    resize();
    if (!reducedMotion.matches) {
        point.x = point.targetX = gridWidth * 0.16;
        point.y = point.targetY = gridHeight * 0.47;
        introStart = performance.now();
        frame = requestAnimationFrame(render);
    }

    return {
        destroy() {
            destroyed = true;
            cancelAnimationFrame(frame);
            window.clearTimeout(resizeTimer);
            canvas.removeEventListener('pointermove', onPointerMove);
            canvas.removeEventListener('pointerleave', onPointerLeave);
            canvas.removeEventListener('pointercancel', onPointerLeave);
            window.removeEventListener('resize', onResize);
            reducedMotion.removeEventListener('change', onMotionChange);
        },
    };
}
