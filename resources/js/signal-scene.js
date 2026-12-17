import * as THREE from 'three';

const PALETTES = {
    home: [0xd8f36a, 0xff623d],
    dev: [0x3549e9, 0xff623d],
    comedy: [0xff623d, 0xd8f36a],
    batman: [0xd9eaff, 0x789bd4],
};

function ribbonGeometry(channel = 0) {
    const segments = 180;
    const positions = new Float32Array((segments + 1) * 2 * 3);
    const uvs = new Float32Array((segments + 1) * 2 * 2);
    const indices = [];
    const phase = channel * Math.PI;

    for (let i = 0; i <= segments; i += 1) {
        const t = (i / segments) * Math.PI * 2;
        const center = new THREE.Vector3(
            1.92 * Math.cos(t + phase * 0.12),
            1.16 * Math.sin(2 * t + phase),
            0.92 * Math.sin(t + phase),
        );
        const side = new THREE.Vector3(
            Math.cos(2 * t + phase) * 0.17,
            Math.sin(3 * t + phase) * 0.28,
            Math.cos(3 * t + phase) * 0.28,
        );

        for (let edge = 0; edge < 2; edge += 1) {
            const point = center.clone().addScaledVector(side, edge === 0 ? -1 : 1);
            const vertex = (i * 2 + edge) * 3;
            positions[vertex] = point.x;
            positions[vertex + 1] = point.y;
            positions[vertex + 2] = point.z;
            const uv = (i * 2 + edge) * 2;
            uvs[uv] = i / segments;
            uvs[uv + 1] = edge;
        }

        if (i < segments) {
            const a = i * 2;
            const b = a + 1;
            const c = a + 2;
            const d = a + 3;
            indices.push(a, b, c, b, d, c);
        }
    }

    const geometry = new THREE.BufferGeometry();
    geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    geometry.setAttribute('uv', new THREE.BufferAttribute(uvs, 2));
    geometry.setIndex(indices);
    geometry.computeVertexNormals();
    return geometry;
}

function createEqualizer() {
    const count = 72;
    const geometry = new THREE.BoxGeometry(0.025, 1, 0.025);
    const material = new THREE.MeshBasicMaterial({ color: 0x777b70, transparent: true, opacity: 0.2 });
    const bars = new THREE.InstancedMesh(geometry, material, count);
    const dummy = new THREE.Object3D();

    for (let i = 0; i < count; i += 1) {
        const t = (i / count) * Math.PI * 2;
        const height = 0.35 + (Math.sin(t * 5) * 0.5 + 0.5) * 1.15;
        dummy.position.set(Math.cos(t) * 2.72, Math.sin(t) * 2.08, -1.35);
        dummy.scale.set(1, height, 1);
        dummy.rotation.z = -t;
        dummy.updateMatrix();
        bars.setMatrixAt(i, dummy.matrix);
    }
    return bars;
}

export function createSignalScene(element) {
    const canvas = element.querySelector('[data-signal-canvas]');
    if (!canvas) throw new Error('Signal canvas is missing');

    const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true, powerPreference: 'high-performance' });
    renderer.setClearColor(0x000000, 0);
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.08;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(36, 1, 0.1, 50);
    camera.position.set(0, 0, 8.2);

    const ambient = new THREE.HemisphereLight(0xffffff, 0x33362c, 2.4);
    scene.add(ambient);
    const key = new THREE.DirectionalLight(0xffffff, 4.2);
    key.position.set(4, 6, 7);
    scene.add(key);
    const rim = new THREE.DirectionalLight(0xb9c8ff, 2.2);
    rim.position.set(-5, -2, 3);
    scene.add(rim);

    const group = new THREE.Group();
    group.rotation.set(0.38, -0.38, -0.12);
    scene.add(group);

    const initialMode = element.dataset.mode in PALETTES ? element.dataset.mode : 'dev';
    const colors = PALETTES[initialMode].map((color) => new THREE.Color(color));
    const targetColors = colors.map((color) => color.clone());
    const materials = colors.map((color) => new THREE.MeshPhysicalMaterial({
        color,
        roughness: 0.32,
        metalness: 0.08,
        clearcoat: 0.3,
        clearcoatRoughness: 0.45,
        side: THREE.DoubleSide,
    }));

    materials.forEach((material, index) => {
        const ribbon = new THREE.Mesh(ribbonGeometry(index), material);
        group.add(ribbon);
    });
    group.add(createEqualizer());

    let disposed = false;
    let visible = true;
    let frame = 0;
    let lastTime = performance.now();
    let elapsed = 0;
    const pointer = { x: 0, y: 0 };
    const controller = new AbortController();
    const listenerOptions = { passive: true, signal: controller.signal };

    function resize() {
        if (disposed) return;
        const width = Math.max(1, element.clientWidth);
        const height = Math.max(1, element.clientHeight);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, width < 600 ? 1.25 : 1.6));
        renderer.setSize(width, height, false);
        camera.aspect = width / height;
        camera.updateProjectionMatrix();
        const scale = Math.min(1.15, Math.max(0.68, camera.aspect * 0.78));
        group.scale.setScalar(scale);
    }

    function onPointerMove(event) {
        const bounds = element.getBoundingClientRect();
        pointer.x = ((event.clientX - bounds.left) / Math.max(1, bounds.width) - 0.5) * 2;
        pointer.y = ((event.clientY - bounds.top) / Math.max(1, bounds.height) - 0.5) * 2;
    }

    function onAccent(event) {
        const palette = PALETTES[event.detail] || PALETTES[initialMode];
        targetColors.forEach((color, index) => color.set(palette[index]));
    }

    function render(now) {
        if (disposed) return;
        frame = requestAnimationFrame(render);
        const delta = Math.min((now - lastTime) / 1000, 0.05);
        lastTime = now;
        if (!visible || document.hidden) return;
        elapsed += delta;

        group.rotation.y += (pointer.x * 0.24 + elapsed * 0.055 - group.rotation.y) * Math.min(1, delta * 2.2);
        group.rotation.x += (-pointer.y * 0.15 + 0.38 - group.rotation.x) * Math.min(1, delta * 3);
        group.rotation.z = -0.12 + Math.sin(elapsed * 0.28) * 0.06;
        group.position.y = Math.sin(elapsed * 0.55) * 0.07;
        materials.forEach((material, index) => material.color.lerp(targetColors[index], Math.min(1, delta * 4)));
        renderer.render(scene, camera);
    }

    const observer = new IntersectionObserver((entries) => {
        visible = entries[0]?.isIntersecting ?? true;
    }, { rootMargin: '150px' });
    observer.observe(element);

    window.addEventListener('resize', resize, listenerOptions);
    window.addEventListener('pointermove', onPointerMove, listenerOptions);
    window.addEventListener('signal:accent', onAccent, listenerOptions);
    resize();
    frame = requestAnimationFrame(render);

    return {
        dispose() {
            if (disposed) return;
            disposed = true;
            cancelAnimationFrame(frame);
            observer.disconnect();
            controller.abort();
            const geometries = new Set();
            const disposableMaterials = new Set();
            scene.traverse((object) => {
                if (object.geometry) geometries.add(object.geometry);
                if (object.material) {
                    (Array.isArray(object.material) ? object.material : [object.material]).forEach((material) => disposableMaterials.add(material));
                }
            });
            geometries.forEach((geometry) => geometry.dispose());
            disposableMaterials.forEach((material) => material.dispose());
            renderer.dispose();
        },
    };
}
