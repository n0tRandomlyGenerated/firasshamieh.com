import * as THREE from 'three';
import { EffectComposer } from 'three/addons/postprocessing/EffectComposer.js';
import { RenderPass } from 'three/addons/postprocessing/RenderPass.js';
import { UnrealBloomPass } from 'three/addons/postprocessing/UnrealBloomPass.js';
import { OutputPass } from 'three/addons/postprocessing/OutputPass.js';

const clamp = (value, min = 0, max = 1) => Math.min(max, Math.max(min, value));
const smoothstep = (from, to, value) => {
    const x = clamp((value - from) / (to - from));
    return x * x * (3 - 2 * x);
};

const noiseGLSL = /* glsl */ `
vec3 mod289(vec3 x) { return x - floor(x * (1.0 / 289.0)) * 289.0; }
vec4 mod289(vec4 x) { return x - floor(x * (1.0 / 289.0)) * 289.0; }
vec4 permute(vec4 x) { return mod289(((x * 34.0) + 10.0) * x); }
vec4 taylorInvSqrt(vec4 r) { return 1.79284291400159 - 0.85373472095314 * r; }
float snoise(vec3 v) {
    const vec2 C = vec2(1.0 / 6.0, 1.0 / 3.0);
    const vec4 D = vec4(0.0, 0.5, 1.0, 2.0);
    vec3 i = floor(v + dot(v, C.yyy));
    vec3 x0 = v - i + dot(i, C.xxx);
    vec3 g = step(x0.yzx, x0.xyz);
    vec3 l = 1.0 - g;
    vec3 i1 = min(g.xyz, l.zxy);
    vec3 i2 = max(g.xyz, l.zxy);
    vec3 x1 = x0 - i1 + C.xxx;
    vec3 x2 = x0 - i2 + C.yyy;
    vec3 x3 = x0 - D.yyy;
    i = mod289(i);
    vec4 p = permute(permute(permute(
        i.z + vec4(0.0, i1.z, i2.z, 1.0))
        + i.y + vec4(0.0, i1.y, i2.y, 1.0))
        + i.x + vec4(0.0, i1.x, i2.x, 1.0));
    float n_ = 0.142857142857;
    vec3 ns = n_ * D.wyz - D.xzx;
    vec4 j = p - 49.0 * floor(p * ns.z * ns.z);
    vec4 x_ = floor(j * ns.z);
    vec4 y_ = floor(j - 7.0 * x_);
    vec4 x = x_ * ns.x + ns.yyyy;
    vec4 y = y_ * ns.x + ns.yyyy;
    vec4 h = 1.0 - abs(x) - abs(y);
    vec4 b0 = vec4(x.xy, y.xy);
    vec4 b1 = vec4(x.zw, y.zw);
    vec4 s0 = floor(b0) * 2.0 + 1.0;
    vec4 s1 = floor(b1) * 2.0 + 1.0;
    vec4 sh = -step(h, vec4(0.0));
    vec4 a0 = b0.xzyw + s0.xzyw * sh.xxyy;
    vec4 a1 = b1.xzyw + s1.xzyw * sh.zzww;
    vec3 p0 = vec3(a0.xy, h.x);
    vec3 p1 = vec3(a0.zw, h.y);
    vec3 p2 = vec3(a1.xy, h.z);
    vec3 p3 = vec3(a1.zw, h.w);
    vec4 norm = taylorInvSqrt(vec4(dot(p0,p0), dot(p1,p1), dot(p2,p2), dot(p3,p3)));
    p0 *= norm.x; p1 *= norm.y; p2 *= norm.z; p3 *= norm.w;
    vec4 m = max(0.6 - vec4(dot(x0,x0), dot(x1,x1), dot(x2,x2), dot(x3,x3)), 0.0);
    m *= m;
    return 42.0 * dot(m * m, vec4(dot(p0,x0), dot(p1,x1), dot(p2,x2), dot(p3,x3)));
}
`;

function glowTexture() {
    const canvas = document.createElement('canvas');
    canvas.width = canvas.height = 256;
    const context = canvas.getContext('2d');
    const gradient = context.createRadialGradient(128, 128, 0, 128, 128, 128);
    gradient.addColorStop(0, 'rgba(255,244,200,1)');
    gradient.addColorStop(0.12, 'rgba(255,142,45,.9)');
    gradient.addColorStop(0.4, 'rgba(255,66,8,.22)');
    gradient.addColorStop(1, 'rgba(255,30,0,0)');
    context.fillStyle = gradient;
    context.fillRect(0, 0, 256, 256);
    return new THREE.CanvasTexture(canvas);
}

function particleMaterial({ burst = false } = {}) {
    return new THREE.ShaderMaterial({
        uniforms: { uTime: { value: 0 }, uBurst: { value: 0 } },
        vertexShader: /* glsl */ `
            attribute float aSize;
            attribute vec3 aColor;
            ${burst ? 'attribute vec3 aDirection; attribute float aSpeed;' : ''}
            uniform float uTime;
            uniform float uBurst;
            varying vec3 vColor;
            varying float vAlpha;
            void main() {
                vec3 transformed = position;
                ${burst ? `
                    float expansion = 1.0 - pow(1.0 - uBurst, 3.0);
                    transformed += aDirection * aSpeed * expansion * 24.0;
                    transformed.y -= uBurst * uBurst * 2.0;
                ` : `
                    transformed.x += sin(uTime * 0.18 + position.z * 0.09) * 0.25;
                    transformed.y += cos(uTime * 0.14 + position.x * 0.2) * 0.2;
                `}
                vec4 mvPosition = modelViewMatrix * vec4(transformed, 1.0);
                gl_Position = projectionMatrix * mvPosition;
                gl_PointSize = clamp(aSize * (${burst ? '190.0' : '105.0'} / max(1.0, -mvPosition.z)), 1.0, ${burst ? '18.0' : '7.0'});
                vColor = aColor;
                vAlpha = ${burst ? '(1.0 - uBurst) * 0.9 + 0.1' : '0.48'};
            }
        `,
        fragmentShader: /* glsl */ `
            varying vec3 vColor;
            varying float vAlpha;
            void main() {
                float d = length(gl_PointCoord - 0.5);
                float alpha = smoothstep(0.5, 0.05, d) * vAlpha;
                if (alpha < 0.02) discard;
                gl_FragColor = vec4(vColor, alpha);
            }
        `,
        transparent: true,
        depthWrite: false,
        blending: THREE.AdditiveBlending,
    });
}

function makeParticles(count, burst = false) {
    const positions = new Float32Array(count * 3);
    const sizes = new Float32Array(count);
    const colors = new Float32Array(count * 3);
    const directions = burst ? new Float32Array(count * 3) : null;
    const speeds = burst ? new Float32Array(count) : null;
    const hot = new THREE.Color(0xff5a18);
    const pale = new THREE.Color(0xffe5b0);

    for (let i = 0; i < count; i++) {
        const i3 = i * 3;
        const theta = Math.random() * Math.PI * 2;
        if (burst) {
            const direction = new THREE.Vector3(Math.random() - 0.5, Math.random() - 0.5, Math.random() - 0.5).normalize();
            positions[i3] = positions[i3 + 1] = positions[i3 + 2] = 0;
            directions[i3] = direction.x;
            directions[i3 + 1] = direction.y;
            directions[i3 + 2] = direction.z;
            speeds[i] = 0.2 + Math.random() * 0.8;
            sizes[i] = 1.2 + Math.random() * 3.5;
        } else {
            const radius = 5 + Math.pow(Math.random(), 0.65) * 30;
            positions[i3] = Math.cos(theta) * radius;
            positions[i3 + 1] = Math.sin(theta) * radius;
            positions[i3 + 2] = 18 - Math.random() * 235;
            sizes[i] = 0.5 + Math.random() * 1.6;
        }
        const color = hot.clone().lerp(pale, Math.random());
        colors[i3] = color.r;
        colors[i3 + 1] = color.g;
        colors[i3 + 2] = color.b;
    }

    const geometry = new THREE.BufferGeometry();
    geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    geometry.setAttribute('aSize', new THREE.BufferAttribute(sizes, 1));
    geometry.setAttribute('aColor', new THREE.BufferAttribute(colors, 3));
    if (burst) {
        geometry.setAttribute('aDirection', new THREE.BufferAttribute(directions, 3));
        geometry.setAttribute('aSpeed', new THREE.BufferAttribute(speeds, 1));
    }
    return new THREE.Points(geometry, particleMaterial({ burst }));
}

function portalMaterial(color) {
    return new THREE.ShaderMaterial({
        uniforms: {
            uTime: { value: 0 },
            uColor: { value: new THREE.Color(color) },
            uActive: { value: 0.15 },
            uReveal: { value: 0 },
        },
        vertexShader: /* glsl */ `
            varying vec2 vUv;
            void main() {
                vUv = uv;
                gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
            }
        `,
        fragmentShader: /* glsl */ `
            uniform float uTime;
            uniform vec3 uColor;
            uniform float uActive;
            uniform float uReveal;
            varying vec2 vUv;
            void main() {
                float edge = smoothstep(0.0, 0.08, vUv.x) * smoothstep(0.0, 0.08, 1.0 - vUv.x);
                edge *= smoothstep(0.0, 0.05, vUv.y) * smoothstep(0.0, 0.08, 1.0 - vUv.y);
                float rays = pow(0.5 + 0.5 * sin(vUv.x * 48.0 + sin(vUv.y * 8.0 + uTime) * 2.0), 5.0);
                float scan = pow(0.5 + 0.5 * sin(vUv.y * 110.0 - uTime * 2.2), 12.0);
                float mist = 0.18 + rays * 0.3 + scan * 0.12;
                float center = 1.0 - abs(vUv.x - 0.5) * 1.4;
                vec3 color = uColor * (0.65 + uActive * 1.5 + center * 0.25);
                gl_FragColor = vec4(color, mist * edge * uReveal * (0.5 + uActive * 0.5));
            }
        `,
        transparent: true,
        depthWrite: false,
        side: THREE.DoubleSide,
        blending: THREE.AdditiveBlending,
    });
}

export function createHomeScene(canvas) {
    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, powerPreference: 'high-performance' });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, window.innerWidth < 700 ? 1.2 : 1.5));
    renderer.setSize(window.innerWidth, window.innerHeight, false);
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.0;

    const scene = new THREE.Scene();
    scene.background = new THREE.Color(0x030303);
    scene.fog = new THREE.FogExp2(0x030303, 0.014);
    const camera = new THREE.PerspectiveCamera(52, window.innerWidth / window.innerHeight, 0.1, 400);
    camera.position.set(0, 0, 10);

    const composer = new EffectComposer(renderer);
    composer.addPass(new RenderPass(scene, camera));
    const bloom = new UnrealBloomPass(new THREE.Vector2(window.innerWidth, window.innerHeight), 0.65, 0.55, 0.55);
    composer.addPass(bloom);
    composer.addPass(new OutputPass());

    const glow = glowTexture();
    const reactor = new THREE.Group();
    scene.add(reactor);

    const reactorMaterial = new THREE.ShaderMaterial({
        uniforms: { uTime: { value: 0 }, uEnergy: { value: 1 } },
        vertexShader: /* glsl */ `
            uniform float uTime;
            uniform float uEnergy;
            varying float vNoise;
            varying vec3 vNormal;
            varying vec3 vView;
            ${noiseGLSL}
            void main() {
                float slow = snoise(position * 1.8 + vec3(uTime * 0.22));
                float detail = snoise(position * 4.2 - vec3(uTime * 0.38));
                float displacement = (slow * 0.28 + detail * 0.08) * uEnergy;
                vec3 transformed = position + normal * displacement;
                vec4 mvPosition = modelViewMatrix * vec4(transformed, 1.0);
                vNoise = slow * 0.65 + detail * 0.35;
                vNormal = normalize(normalMatrix * normal);
                vView = normalize(-mvPosition.xyz);
                gl_Position = projectionMatrix * mvPosition;
            }
        `,
        fragmentShader: /* glsl */ `
            varying float vNoise;
            varying vec3 vNormal;
            varying vec3 vView;
            void main() {
                float fresnel = pow(1.0 - abs(dot(normalize(vNormal), normalize(vView))), 2.0);
                float heat = smoothstep(-0.55, 0.7, vNoise + fresnel * 0.65);
                vec3 deep = vec3(0.32, 0.012, 0.001);
                vec3 orange = vec3(1.0, 0.16, 0.008);
                vec3 whiteHot = vec3(1.0, 0.88, 0.48);
                vec3 color = mix(deep, orange, heat);
                color = mix(color, whiteHot, pow(heat, 3.2) + fresnel * 0.25);
                gl_FragColor = vec4(color * 1.3, 1.0);
            }
        `,
    });
    const core = new THREE.Mesh(new THREE.IcosahedronGeometry(1.75, 12), reactorMaterial);
    reactor.add(core);

    const coreWire = new THREE.Mesh(
        new THREE.IcosahedronGeometry(2.05, 3),
        new THREE.MeshBasicMaterial({ color: 0xff6b20, wireframe: true, transparent: true, opacity: 0.13, blending: THREE.AdditiveBlending }),
    );
    reactor.add(coreWire);

    const coreGlow = new THREE.Sprite(new THREE.SpriteMaterial({ map: glow, color: 0xff5a18, transparent: true, blending: THREE.AdditiveBlending, depthWrite: false }));
    coreGlow.scale.set(7, 7, 1);
    reactor.add(coreGlow);

    const orbitMaterial = new THREE.MeshBasicMaterial({ color: 0xffb060, transparent: true, opacity: 0.55, blending: THREE.AdditiveBlending });
    for (let i = 0; i < 3; i++) {
        const ring = new THREE.Mesh(new THREE.TorusGeometry(2.8 + i * 0.48, 0.012, 4, 180), orbitMaterial);
        ring.rotation.set(0.65 + i * 0.55, i * 0.8, i * 0.45);
        reactor.add(ring);
    }

    const burstParticles = makeParticles(1500, true);
    scene.add(burstParticles);
    const stars = makeParticles(window.innerWidth < 700 ? 3500 : 6000);
    scene.add(stars);

    const tunnel = new THREE.Group();
    scene.add(tunnel);
    const tunnelMaterial = new THREE.MeshBasicMaterial({ color: 0xff6a24, transparent: true, opacity: 0, blending: THREE.AdditiveBlending, depthWrite: false });
    const tunnelRings = new THREE.InstancedMesh(new THREE.TorusGeometry(7, 0.022, 4, 120), tunnelMaterial, 48);
    const dummy = new THREE.Object3D();
    for (let i = 0; i < 48; i++) {
        dummy.position.set(Math.sin(i * 0.32) * 2.1, Math.cos(i * 0.27) * 1.3, -14 - i * 3.35);
        dummy.rotation.set(Math.sin(i) * 0.08, Math.cos(i * 0.7) * 0.08, i * 0.17);
        const scale = 0.86 + Math.sin(i * 0.51) * 0.16;
        dummy.scale.setScalar(scale);
        dummy.updateMatrix();
        tunnelRings.setMatrixAt(i, dummy.matrix);
    }
    tunnel.add(tunnelRings);

    const world = new THREE.Group();
    world.position.z = -155;
    scene.add(world);
    world.add(new THREE.AmbientLight(0xffe5cf, 0.45));
    const keyLight = new THREE.DirectionalLight(0xffe7cc, 2.2);
    keyLight.position.set(0, 10, 8);
    world.add(keyLight);

    const grid = new THREE.GridHelper(140, 70, 0x683921, 0x241710);
    grid.position.set(0, -4, -15);
    grid.material.transparent = true;
    grid.material.opacity = 0.35;
    world.add(grid);

    const worldSun = new THREE.Mesh(new THREE.SphereGeometry(3.2, 32, 32), new THREE.MeshBasicMaterial({ color: 0xff4b12 }));
    worldSun.position.set(0, 7, -22);
    world.add(worldSun);
    const worldGlow = new THREE.Sprite(new THREE.SpriteMaterial({ map: glow, color: 0xff5a18, transparent: true, blending: THREE.AdditiveBlending, depthWrite: false }));
    worldGlow.position.copy(worldSun.position);
    worldGlow.scale.set(24, 24, 1);
    worldGlow.material.opacity = 0.45;
    world.add(worldGlow);
    const halo = new THREE.Mesh(new THREE.TorusGeometry(8, 0.025, 5, 160), new THREE.MeshBasicMaterial({ color: 0xff8a3d, transparent: true, opacity: 0.5 }));
    halo.position.set(0, 5, -19);
    world.add(halo);

    const gates = {};
    const gateData = [
        ['dev', -10, 0xb8ff52],
        ['comedy', 0, 0xff5522],
        ['batman', 10, 0xb9d8ff],
    ];
    const sideGeometry = new THREE.BoxGeometry(0.42, 10, 0.8);
    const topGeometry = new THREE.BoxGeometry(6.3, 0.42, 0.8);
    const edgeVertical = new THREE.BoxGeometry(0.055, 9.5, 0.06);
    const edgeHorizontal = new THREE.BoxGeometry(5.6, 0.055, 0.06);

    gateData.forEach(([name, x, color]) => {
        const compact = window.innerWidth < 700;
        const group = new THREE.Group();
        group.position.set(x * (compact ? 0.32 : 1), 1, 0);
        group.scale.setScalar(compact ? 0.42 : 1);
        group.userData.baseX = x;
        const material = new THREE.MeshStandardMaterial({ color: 0x090908, metalness: 0.85, roughness: 0.3, emissive: color, emissiveIntensity: 0.08 });
        const lightMaterial = new THREE.MeshBasicMaterial({ color });
        [-2.9, 2.9].forEach((side) => {
            const pillar = new THREE.Mesh(sideGeometry, material);
            pillar.position.x = side;
            group.add(pillar);
            const edge = new THREE.Mesh(edgeVertical, lightMaterial);
            edge.position.set(side * 0.93, 0, 0.44);
            group.add(edge);
        });
        const top = new THREE.Mesh(topGeometry, material);
        top.position.y = 5;
        group.add(top);
        const topEdge = new THREE.Mesh(edgeHorizontal, lightMaterial);
        topEdge.position.set(0, 4.76, 0.44);
        group.add(topEdge);

        const portal = new THREE.Mesh(new THREE.PlaneGeometry(5.4, 9.4), portalMaterial(color));
        portal.position.z = 0.08;
        group.add(portal);

        const light = new THREE.PointLight(color, 65, 23, 1.5);
        light.position.set(0, 1, 3);
        group.add(light);
        world.add(group);
        gates[name] = { group, material, portal, light, active: 0.15, targetActive: 0.15 };
    });

    const batmanLight = new THREE.SpotLight(0xc5dcff, 0, 70, Math.PI / 8, 0.5, 1.2);
    batmanLight.position.set(10, 18, 14);
    batmanLight.target.position.set(10, 0, 0);
    world.add(batmanLight, batmanLight.target);

    let hover = null;
    let batmanStarted = -100;
    let currentTime = 0;

    function resize() {
        const width = window.innerWidth;
        const height = window.innerHeight;
        camera.aspect = width / height;
        camera.updateProjectionMatrix();
        Object.values(gates).forEach((gate) => {
            const baseX = gate.group.userData.baseX;
            gate.group.position.x = baseX * (width < 700 ? 0.32 : 1);
            gate.group.scale.setScalar(width < 700 ? 0.42 : 1);
        });
        batmanLight.position.x = width < 700 ? 3.2 : 10;
        batmanLight.target.position.x = width < 700 ? 3.2 : 10;
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, width < 700 ? 1.2 : 1.5));
        renderer.setSize(width, height, false);
        composer.setSize(width, height);
    }

    function update(progress, time, delta, pointer) {
        currentTime = time;
        const travel = smoothstep(0.1, 0.61, progress);
        const arrival = smoothstep(0.57, 0.78, progress);
        const reveal = smoothstep(0.34, 0.58, progress);
        const initialBurst = smoothstep(0.3, 2.1, time);
        const introEnergy = 1 + Math.sin(time * 1.8) * 0.05;

        reactor.visible = progress < 0.31;
        const compactScale = window.innerWidth < 700 ? 0.62 : 1;
        const reactorScale = Math.max(0.001, (1 - smoothstep(0.12, 0.3, progress)) * (0.45 + initialBurst * 0.55) * compactScale);
        reactor.scale.setScalar(reactorScale);
        reactor.rotation.y = time * 0.09;
        reactor.rotation.z = Math.sin(time * 0.17) * 0.15;
        coreWire.rotation.x = time * 0.16;
        coreWire.rotation.y = -time * 0.12;
        reactorMaterial.uniforms.uTime.value = time;
        reactorMaterial.uniforms.uEnergy.value = introEnergy + Math.exp(-time * 0.8) * 0.9;
        coreGlow.material.opacity = 0.28 + Math.sin(time * 2.3) * 0.04;

        burstParticles.material.uniforms.uTime.value = time;
        burstParticles.material.uniforms.uBurst.value = initialBurst;
        burstParticles.visible = progress < 0.36 && time < 2.5;
        stars.material.uniforms.uTime.value = time;

        tunnel.visible = progress > 0.07 && progress < 0.7;
        tunnelMaterial.opacity = smoothstep(0.08, 0.2, progress) * (1 - smoothstep(0.52, 0.69, progress)) * 0.68;
        tunnel.rotation.z = Math.sin(time * 0.12) * 0.08;

        world.visible = progress > 0.29;
        world.position.y = -1.5 + reveal * 1.5;
        grid.material.opacity = reveal * 0.32;
        worldSun.scale.setScalar(0.85 + reveal * 0.15);
        halo.rotation.z = time * 0.025;

        const finalDolly = smoothstep(0.62, 0.82, progress);
        camera.position.z = 10 - 138 * travel - finalDolly * 8;
        camera.position.x = Math.sin(travel * Math.PI * 2) * 1.3 * (1 - arrival) + pointer.x * (0.25 + arrival * 0.65);
        camera.position.y = Math.cos(travel * Math.PI * 2) * 0.7 * (1 - arrival) + 0.7 * arrival - pointer.y * (0.18 + arrival * 0.35);
        const lookZ = THREE.MathUtils.lerp(0, -155, smoothstep(0.07, 0.57, progress));
        camera.lookAt(pointer.x * 0.35, -pointer.y * 0.2 + arrival * 0.6, lookZ);
        scene.fog.density = THREE.MathUtils.lerp(0.014, 0.0075, reveal);

        Object.entries(gates).forEach(([name, gate]) => {
            gate.targetActive = hover === name ? 1 : 0.15;
            gate.active += (gate.targetActive - gate.active) * (1 - Math.exp(-delta * 8));
            gate.material.emissiveIntensity = 0.08 + gate.active * 0.5;
            gate.portal.material.uniforms.uTime.value = time;
            gate.portal.material.uniforms.uActive.value = gate.active;
            gate.portal.material.uniforms.uReveal.value = reveal;
            gate.light.intensity = 45 + gate.active * 85;
        });

        batmanLight.intensity = Math.max(0, 700 * (1 - (time - batmanStarted) / 3.2));
        bloom.strength = 0.5 + Math.exp(-time * 0.7) * 0.45 + tunnelMaterial.opacity * 0.3;
        composer.render();
    }

    return {
        resize,
        update,
        setHover(name) { hover = name; },
        triggerBatman() { batmanStarted = currentTime; },
        dispose() {
            const geometries = new Set();
            const materials = new Set();
            scene.traverse((object) => {
                if (object.geometry) geometries.add(object.geometry);
                if (object.material) {
                    (Array.isArray(object.material) ? object.material : [object.material]).forEach((material) => materials.add(material));
                }
            });
            geometries.forEach((geometry) => geometry.dispose());
            materials.forEach((material) => material.dispose());
            glow.dispose();
            composer.dispose();
            renderer.dispose();
        },
    };
}
