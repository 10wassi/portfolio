/* ==========================================================================
   Portfolio — Wassilatou TONGUI
   Three.js particle universe that morphs between shapes as you scroll,
   GSAP + ScrollTrigger animations, Lenis smooth scroll.
   ========================================================================== */
import * as THREE from 'three';

const { gsap, ScrollTrigger, Lenis } = window;
gsap.registerPlugin(ScrollTrigger);

const $ = (s, c = document) => c.querySelector(s);
const $$ = (s, c = document) => [...c.querySelectorAll(s)];
const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
const isTouch = matchMedia('(hover: none), (pointer: coarse)').matches;
const isMobile = () => innerWidth < 900;
const lerp = (a, b, t) => a + (b - a) * t;

/* ------------------------------------------------------------------ */
/* Smooth scroll                                                       */
/* ------------------------------------------------------------------ */
let lenis = null;
if (!reduced && Lenis) {
  lenis = new Lenis({ lerp: 0.085, smoothWheel: true });
  lenis.on('scroll', ScrollTrigger.update);
  gsap.ticker.add((t) => lenis.raf(t * 1000));
  gsap.ticker.lagSmoothing(0);
  lenis.stop();
}
const scrollTo = (target) => {
  if (lenis) lenis.scrollTo(target, { offset: target === '#top' ? 0 : -40, duration: 1.6 });
  else document.querySelector(target)?.scrollIntoView({ behavior: 'smooth' });
};
$$('a[href^="#"]').forEach((a) =>
  a.addEventListener('click', (e) => {
    const id = a.getAttribute('href');
    if (id.length < 2 || !document.querySelector(id)) return;
    e.preventDefault();
    closeMenu();
    scrollTo(id);
  })
);

/* ------------------------------------------------------------------ */
/* Text splitting                                                      */
/* ------------------------------------------------------------------ */
function splitChars(el) {
  const text = el.textContent;
  el.textContent = '';
  [...text].forEach((c) => {
    const s = document.createElement('span');
    s.className = 'ch';
    s.textContent = c === ' ' ? ' ' : c;
    el.appendChild(s);
  });
  return $$('.ch', el);
}
function splitWords(el) {
  const words = el.textContent.trim().split(/\s+/);
  el.textContent = '';
  words.forEach((w, i) => {
    const s = document.createElement('span');
    s.className = 'w';
    s.textContent = w;
    el.appendChild(s);
    if (i < words.length - 1) el.appendChild(document.createTextNode(' '));
  });
  return $$('.w', el);
}
$$('[data-split]').forEach(splitChars);

/* ------------------------------------------------------------------ */
/* WebGL — particle universe                                            */
/* ------------------------------------------------------------------ */
const webgl = (() => {
  const canvas = $('#webgl');
  let renderer;
  try {
    renderer = new THREE.WebGLRenderer({ canvas, antialias: false, alpha: true, powerPreference: 'high-performance' });
  } catch (e) {
    canvas.remove();
    return null;
  }
  renderer.setPixelRatio(Math.min(devicePixelRatio, 1.75));
  renderer.setSize(innerWidth, innerHeight);
  renderer.setClearColor(0x000000, 0);

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(45, innerWidth / innerHeight, 0.1, 100);
  camera.position.set(0, 0, 8);

  const N = isMobile() ? 7000 : 16000;
  const rnd = (a = 1) => (Math.random() * 2 - 1) * a;
  const shapes = [new Float32Array(N * 3), new Float32Array(N * 3), new Float32Array(N * 3), new Float32Array(N * 3), new Float32Array(N * 3)];
  const rand = new Float32Array(N);
  const v = new THREE.Vector3();

  for (let i = 0; i < N; i++) {
    const i3 = i * 3;
    rand[i] = Math.random();

    // 0 — sphere (shell + inner dust)
    {
      const u = Math.random(), w = Math.random();
      const th = 2 * Math.PI * u, ph = Math.acos(2 * w - 1);
      const r = Math.random() < 0.85 ? 2.1 + rnd(0.04) : Math.cbrt(Math.random()) * 1.9;
      v.set(r * Math.sin(ph) * Math.cos(th), r * Math.sin(ph) * Math.sin(th), r * Math.cos(ph));
      v.toArray(shapes[0], i3);
    }
    // 1 — torus knot (p=2, q=3)
    {
      const t = Math.random() * Math.PI * 2;
      const p = 2, q = 3, R = 1.45, rr = 0.6;
      const cr = R + rr * Math.cos(q * t);
      v.set(cr * Math.cos(p * t), cr * Math.sin(p * t), rr * Math.sin(q * t) * 1.2);
      const tube = 0.28 * Math.pow(Math.random(), 0.6);
      const a = Math.random() * Math.PI * 2, b = Math.random() * Math.PI * 2;
      v.x += tube * Math.cos(a) * Math.sin(b); v.y += tube * Math.sin(a) * Math.sin(b); v.z += tube * Math.cos(b);
      v.toArray(shapes[1], i3);
    }
    // 2 — spiral galaxy (3 arms), tilted
    {
      const r = Math.pow(Math.random(), 1.4) * 3.6;
      const branch = ((i % 3) / 3) * Math.PI * 2;
      const spin = r * 1.15;
      const spread = (k) => Math.pow(Math.random(), 3) * (Math.random() < 0.5 ? 1 : -1) * 0.45 * (r + 0.3) * k;
      v.set(Math.cos(branch + spin) * r + spread(1), spread(0.5), Math.sin(branch + spin) * r + spread(1));
      v.applyAxisAngle(new THREE.Vector3(1, 0, 0), 1.05);
      v.toArray(shapes[2], i3);
    }
    // 3 — double helix
    {
      const y = rnd(3.2);
      const a = y * 1.6;
      if (Math.random() < 0.78) {
        const strand = i % 2 ? Math.PI : 0;
        v.set(Math.cos(a + strand) * 1.1 + rnd(0.07), y + rnd(0.05), Math.sin(a + strand) * 1.1 + rnd(0.07));
      } else {
        const yy = Math.round(y * 2.4) / 2.4, aa = yy * 1.6, k = rnd(1);
        v.set(Math.cos(aa) * 1.1 * k, yy, Math.sin(aa) * 1.1 * k);
      }
      v.applyAxisAngle(new THREE.Vector3(0, 0, 1), 0.35);
      v.toArray(shapes[3], i3);
    }
    // 4 — wave field
    {
      const gx = Math.ceil(Math.sqrt(N * 1.8)), gz = Math.ceil(N / gx);
      const ix = i % gx, iz = Math.floor(i / gx);
      v.set((ix / gx - 0.5) * 12, -1.2, (iz / gz - 0.5) * 7);
      v.toArray(shapes[4], i3);
    }
  }

  const geo = new THREE.BufferGeometry();
  geo.setAttribute('position', new THREE.BufferAttribute(shapes[0], 3));
  geo.setAttribute('aP1', new THREE.BufferAttribute(shapes[1], 3));
  geo.setAttribute('aP2', new THREE.BufferAttribute(shapes[2], 3));
  geo.setAttribute('aP3', new THREE.BufferAttribute(shapes[3], 3));
  geo.setAttribute('aP4', new THREE.BufferAttribute(shapes[4], 3));
  geo.setAttribute('aRand', new THREE.BufferAttribute(rand, 1));

  const uniforms = {
    uTime: { value: 0 },
    uMorph: { value: 0 },
    uSize: { value: isMobile() ? 34 : 30 },
    uPR: { value: renderer.getPixelRatio() },
    uMouse: { value: new THREE.Vector3(99, 99, 0) },
    uScatter: { value: 0 },
    uOpacity: { value: 0 },
    uIntro: { value: 0 },
    uColA: { value: new THREE.Color('#3b6cff') },
    uColB: { value: new THREE.Color('#8b5cf6') },
    uColC: { value: new THREE.Color('#ff7a3d') },
  };

  const material = new THREE.ShaderMaterial({
    uniforms,
    transparent: true,
    depthWrite: false,
    blending: THREE.AdditiveBlending,
    vertexShader: /* glsl */ `
      uniform float uTime, uMorph, uSize, uPR, uScatter, uIntro;
      uniform vec3 uMouse;
      attribute vec3 aP1, aP2, aP3, aP4;
      attribute float aRand;
      varying float vRand;
      varying float vDepth;
      varying float vGlow;

      // Ashima 3D simplex noise
      vec3 mod289(vec3 x){return x-floor(x*(1.0/289.0))*289.0;}
      vec4 mod289(vec4 x){return x-floor(x*(1.0/289.0))*289.0;}
      vec4 permute(vec4 x){return mod289(((x*34.0)+1.0)*x);}
      vec4 taylorInvSqrt(vec4 r){return 1.79284291400159-0.85373472095314*r;}
      float snoise(vec3 v){
        const vec2 C=vec2(1.0/6.0,1.0/3.0); const vec4 D=vec4(0.0,0.5,1.0,2.0);
        vec3 i=floor(v+dot(v,C.yyy)); vec3 x0=v-i+dot(i,C.xxx);
        vec3 g=step(x0.yzx,x0.xyz); vec3 l=1.0-g; vec3 i1=min(g.xyz,l.zxy); vec3 i2=max(g.xyz,l.zxy);
        vec3 x1=x0-i1+C.xxx; vec3 x2=x0-i2+C.yyy; vec3 x3=x0-D.yyy;
        i=mod289(i);
        vec4 p=permute(permute(permute(i.z+vec4(0.0,i1.z,i2.z,1.0))+i.y+vec4(0.0,i1.y,i2.y,1.0))+i.x+vec4(0.0,i1.x,i2.x,1.0));
        float n_=0.142857142857; vec3 ns=n_*D.wyz-D.xzx;
        vec4 j=p-49.0*floor(p*ns.z*ns.z); vec4 x_=floor(j*ns.z); vec4 y_=floor(j-7.0*x_);
        vec4 x=x_*ns.x+ns.yyyy; vec4 y=y_*ns.x+ns.yyyy; vec4 h=1.0-abs(x)-abs(y);
        vec4 b0=vec4(x.xy,y.xy); vec4 b1=vec4(x.zw,y.zw);
        vec4 s0=floor(b0)*2.0+1.0; vec4 s1=floor(b1)*2.0+1.0; vec4 sh=-step(h,vec4(0.0));
        vec4 a0=b0.xzyw+s0.xzyw*sh.xxyy; vec4 a1=b1.xzyw+s1.xzyw*sh.zzww;
        vec3 p0=vec3(a0.xy,h.x); vec3 p1=vec3(a0.zw,h.y); vec3 p2=vec3(a1.xy,h.z); vec3 p3=vec3(a1.zw,h.w);
        vec4 norm=taylorInvSqrt(vec4(dot(p0,p0),dot(p1,p1),dot(p2,p2),dot(p3,p3)));
        p0*=norm.x; p1*=norm.y; p2*=norm.z; p3*=norm.w;
        vec4 m=max(0.6-vec4(dot(x0,x0),dot(x1,x1),dot(x2,x2),dot(x3,x3)),0.0); m=m*m;
        return 42.0*dot(m*m,vec4(dot(p0,x0),dot(p1,x1),dot(p2,x2),dot(p3,x3)));
      }

      void main(){
        float w0 = max(0.0, 1.0 - abs(uMorph - 0.0));
        float w1 = max(0.0, 1.0 - abs(uMorph - 1.0));
        float w2 = max(0.0, 1.0 - abs(uMorph - 2.0));
        float w3 = max(0.0, 1.0 - abs(uMorph - 3.0));
        float w4 = max(0.0, 1.0 - abs(uMorph - 4.0));
        vec3 p = position * w0 + aP1 * w1 + aP2 * w2 + aP3 * w3 + aP4 * w4;

        // living wave on the field shape
        p.y += w4 * (sin(p.x * 0.9 + uTime * 0.9) * 0.35 + cos(p.z * 1.3 + uTime * 0.7) * 0.25);

        // turbulence: calm on a pure shape, wild in between + on fast scroll
        float pure = max(max(max(w0, w1), max(w2, w3)), w4);
        float between = 1.0 - pure;
        vec3 q = p * 0.55 + vec3(uTime * 0.12, uTime * 0.08, aRand * 4.0);
        vec3 flow = vec3(snoise(q), snoise(q + 31.4), snoise(q + 71.7));
        p += flow * (0.07 + between * 1.6 + uScatter * 0.9);

        // intro: particles collapse in from far away
        p *= mix(6.0 + aRand * 6.0, 1.0, uIntro);

        vec4 world = modelMatrix * vec4(p, 1.0);

        // mouse repulsion (screen-plane)
        vec2 d = world.xy - uMouse.xy;
        float dist = length(d);
        float force = smoothstep(1.6, 0.0, dist);
        world.xy += normalize(d + 0.0001) * force * 0.75;
        world.z += force * 0.6;
        vGlow = force;

        vec4 mv = viewMatrix * world;
        gl_Position = projectionMatrix * mv;
        gl_PointSize = uSize * (0.35 + aRand * aRand * 1.4) * uPR / -mv.z * (1.0 + force * 1.2);
        vRand = aRand;
        vDepth = smoothstep(14.0, 4.0, -mv.z);
      }
    `,
    fragmentShader: /* glsl */ `
      uniform vec3 uColA, uColB, uColC;
      uniform float uOpacity, uTime;
      varying float vRand;
      varying float vDepth;
      varying float vGlow;
      void main(){
        vec2 c = gl_PointCoord - 0.5;
        float d = length(c);
        float a = smoothstep(0.5, 0.0, d);
        a *= a;
        float t = fract(vRand * 1.7 + uTime * 0.02);
        vec3 col = t < 0.5 ? mix(uColA, uColB, t * 2.0) : mix(uColB, uColC, (t - 0.5) * 2.0);
        col = mix(col, vec3(1.0, 0.96, 0.9), smoothstep(0.92, 1.0, vRand) * 0.8 + vGlow * 0.5);
        float twinkle = 0.75 + 0.25 * sin(uTime * 2.0 + vRand * 60.0);
        gl_FragColor = vec4(col, a * uOpacity * (0.35 + vDepth * 0.65) * twinkle);
      }
    `,
  });

  const points = new THREE.Points(geo, material);
  const group = new THREE.Group();
  group.add(points);
  scene.add(group);

  // per-scene layout: [x, y, scale, opacity]
  const layouts = () => {
    const m = isMobile();
    return [
      m ? [0.6, 1.2, 0.8, 0.85] : [-1.6, 0.35, 1.05, 1],
      m ? [0, 0.3, 0.75, 0.5] : [2.6, 0, 1, 0.65],
      m ? [0, 0, 0.75, 0.55] : [0, 0, 1.15, 0.6],
      m ? [0, 0, 0.8, 0.45] : [3.2, 0, 1, 0.55],
      m ? [0, -0.6, 0.9, 0.9] : [0, -0.4, 1.1, 1],
    ];
  };

  const state = { target: 0, mx: 0, my: 0, smx: 0, smy: 0, scatter: 0, visible: true };
  const ndc = new THREE.Vector2(9, 9);
  const mouseWorld = new THREE.Vector3(99, 99, 0);
  const tmp = new THREE.Vector3();

  addEventListener('pointermove', (e) => {
    state.mx = (e.clientX / innerWidth) * 2 - 1;
    state.my = -(e.clientY / innerHeight) * 2 + 1;
    ndc.set(state.mx, state.my);
  });
  addEventListener('pointerleave', () => ndc.set(9, 9));

  addEventListener('resize', () => {
    camera.aspect = innerWidth / innerHeight;
    camera.updateProjectionMatrix();
    renderer.setSize(innerWidth, innerHeight);
  });

  document.addEventListener('visibilitychange', () => (state.visible = !document.hidden));

  const clock = new THREE.Clock();
  function tick() {
    const dt = Math.min(clock.getDelta(), 0.05);
    const t = clock.elapsedTime;
    uniforms.uTime.value = t;

    // morph toward target scene
    uniforms.uMorph.value = lerp(uniforms.uMorph.value, state.target, 1 - Math.pow(0.0009, dt));
    const L = layouts();
    const i0 = Math.floor(uniforms.uMorph.value), i1 = Math.min(i0 + 1, 4), f = uniforms.uMorph.value - i0;
    const lay = L[i0].map((x, k) => lerp(x, L[i1][k], f));
    group.position.x = lerp(group.position.x, lay[0], 0.06);
    group.position.y = lerp(group.position.y, lay[1], 0.06);
    group.scale.setScalar(lerp(group.scale.x, lay[2], 0.06));
    uniforms.uOpacity.value = lerp(uniforms.uOpacity.value, lay[3], 0.05);

    // scroll velocity → scatter
    const vel = lenis ? Math.abs(lenis.velocity) : 0;
    state.scatter = lerp(state.scatter, Math.min(vel / 60, 1), 0.08);
    uniforms.uScatter.value = state.scatter;

    // rotation + mouse parallax
    state.smx = lerp(state.smx, state.mx, 0.05);
    state.smy = lerp(state.smy, state.my, 0.05);
    points.rotation.y = t * 0.06 + state.smx * 0.35;
    points.rotation.x = -state.smy * 0.2 + (uniforms.uMorph.value > 3.5 ? 0 : Math.sin(t * 0.1) * 0.08);
    camera.position.x = state.smx * 0.25;
    camera.position.y = state.smy * 0.15;
    camera.lookAt(0, 0, 0);

    // mouse in world (plane z = 0)
    if (Math.abs(ndc.x) < 2) {
      tmp.set(ndc.x, ndc.y, 0.5).unproject(camera).sub(camera.position).normalize();
      const dist = -camera.position.z / tmp.z;
      tmp.multiplyScalar(dist).add(camera.position);
      mouseWorld.lerp(tmp, 0.15);
    } else mouseWorld.lerp(new THREE.Vector3(99, 99, 0), 0.05);
    uniforms.uMouse.value.copy(mouseWorld);

    if (state.visible) renderer.render(scene, camera);
  }

  return {
    start() { gsap.ticker.add(tick); },
    intro() { gsap.to(uniforms.uIntro, { value: 1, duration: 3, ease: 'expo.out' }); },
    setScene(i) { state.target = i; },
  };
})();

/* ------------------------------------------------------------------ */
/* Loader → intro                                                      */
/* ------------------------------------------------------------------ */
function runLoader() {
  const count = $('#loaderCount'), bar = $('#loaderBar');
  const o = { v: 0 };
  return new Promise((resolve) => {
    gsap.to(o, {
      v: 100, duration: reduced ? 0.2 : 1.8, ease: 'power2.inOut',
      onUpdate: () => { count.textContent = Math.round(o.v); bar.style.width = o.v + '%'; },
      onComplete: resolve,
    });
  });
}

async function boot() {
  webgl?.start();
  await Promise.all([runLoader(), document.fonts?.ready]);
  window.__ready = true;

  const tl = gsap.timeline();
  tl.to('#loader', { yPercent: -100, duration: 1.1, ease: 'expo.inOut' })
    .add(() => { document.body.classList.remove('is-loading'); webgl?.intro(); lenis?.start(); }, '-=0.6')
    .from('.hero__title .ch', { yPercent: 115, rotate: 6, duration: 1.3, ease: 'expo.out', stagger: 0.035 }, '-=0.55')
    .from('.hero__star', { scale: 0, duration: 1, ease: 'back.out(2)' }, '-=0.9')
    .to('.hero [data-reveal]', { opacity: 1, y: 0, duration: 1.1, ease: 'expo.out', stagger: 0.1 }, '-=1.1')
    .from('.hero__photo img', { opacity: 0, scale: 1.08, duration: 2.2, ease: 'power2.out' }, '-=1.6')
    // opacity only: .nav has a CSS transform transition (hide on scroll) that would fight a GSAP transform
    .from('.nav', { opacity: 0, duration: 1, ease: 'power2.out', clearProps: 'opacity' }, '-=1.8')
    .from('.hero__meta', { opacity: 0, duration: 1 }, '-=1');
  tl.add(() => $('#loader')?.remove());

  initScroll();
}

/* ------------------------------------------------------------------ */
/* Scroll-driven animations                                            */
/* ------------------------------------------------------------------ */
function initScroll() {
  // generic reveals (outside hero)
  ScrollTrigger.batch($$('[data-reveal]').filter((el) => !el.closest('.hero')), {
    start: 'top 88%',
    once: true,
    onEnter: (els) => {
      gsap.to(els, { opacity: 1, y: 0, duration: 1.2, ease: 'expo.out', stagger: 0.08 });
      els.forEach((el) => el.classList.add('is-in'));
    },
  });

  // statement words light up while scrolling
  const statement = $('[data-words-reveal]');
  if (statement) {
    const words = splitWords(statement);
    gsap.to(words, {
      opacity: 1, ease: 'none', stagger: 0.1,
      scrollTrigger: { trigger: statement, start: 'top 80%', end: 'bottom 50%', scrub: true },
    });
  }

  // contact title chars
  gsap.from('.contact__big .ch', {
    yPercent: 115, duration: 1.2, ease: 'expo.out', stagger: 0.03,
    scrollTrigger: { trigger: '.contact__big', start: 'top 80%' },
  });
  gsap.from('.contact__circle', {
    scale: 0, rotate: -90, duration: 1.2, ease: 'back.out(1.6)',
    scrollTrigger: { trigger: '.contact__big', start: 'top 70%' },
  });

  // counters
  $$('[data-count]').forEach((el) => {
    const end = +el.dataset.count, o = { v: 0 };
    ScrollTrigger.create({
      trigger: el, start: 'top 90%', once: true,
      onEnter: () => gsap.to(o, { v: end, duration: 2, ease: 'power3.out', onUpdate: () => (el.textContent = Math.round(o.v)) }),
    });
  });

  // timeline progress
  $$('.timeline-wrap').forEach((wrap) => {
    gsap.to($('.timeline__progress', wrap), {
      scaleY: 1, ease: 'none',
      scrollTrigger: { trigger: wrap, start: 'top 70%', end: 'bottom 60%', scrub: true },
    });
  });

  // project cards entrance
  ScrollTrigger.batch('.project', {
    start: 'top 92%', once: true,
    onEnter: (els) => gsap.from(els, { y: 50, opacity: 0, duration: 1.1, ease: 'expo.out', stagger: 0.08, clearProps: 'transform,opacity' }),
  });

  // hero parallax out
  gsap.to('.hero__content', { yPercent: -18, opacity: 0.2, ease: 'none', scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true } });
  gsap.to('.hero__photo', { yPercent: 12, ease: 'none', scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true } });

  // footer name
  gsap.from('.footer__name', { yPercent: 40, opacity: 0, ease: 'none', scrollTrigger: { trigger: '.footer', start: 'top bottom', end: 'bottom bottom', scrub: true } });

  // WebGL scene per section
  $$('[data-scene]').forEach((sec) => {
    ScrollTrigger.create({
      trigger: sec, start: 'top 55%', end: 'bottom 55%',
      onToggle: (self) => self.isActive && webgl?.setScene(+sec.dataset.scene),
    });
  });

  // active nav link
  $$('.nav__links a').forEach((a) => {
    const sec = $(a.getAttribute('href'));
    if (!sec) return;
    ScrollTrigger.create({ trigger: sec, start: 'top 50%', end: 'bottom 50%', onToggle: (s) => a.classList.toggle('is-active', s.isActive) });
  });
}

/* ------------------------------------------------------------------ */
/* Nav behaviour                                                       */
/* ------------------------------------------------------------------ */
const nav = $('#nav');
let lastY = 0;
const onScroll = (y) => {
  nav.classList.toggle('is-scrolled', y > 40);
  nav.classList.toggle('is-hidden', y > lastY && y > 300 && !menuOpen);
  lastY = y;
};
if (lenis) lenis.on('scroll', ({ scroll }) => onScroll(scroll));
else addEventListener('scroll', () => onScroll(scrollY), { passive: true });

let menuOpen = false;
const burger = $('#burger'), menu = $('#menu');
function closeMenu() {
  if (!menuOpen) return;
  menuOpen = false;
  menu.classList.remove('is-open');
  menu.setAttribute('aria-hidden', 'true');
  burger.setAttribute('aria-expanded', 'false');
  lenis?.start();
}
burger.addEventListener('click', () => {
  if (menuOpen) return closeMenu();
  menuOpen = true;
  menu.classList.add('is-open');
  menu.setAttribute('aria-hidden', 'false');
  burger.setAttribute('aria-expanded', 'true');
  lenis?.stop();
  gsap.fromTo('.menu nav a', { yPercent: 60, opacity: 0 }, { yPercent: 0, opacity: 1, stagger: 0.06, duration: 0.9, ease: 'expo.out', delay: 0.2 });
});

/* ------------------------------------------------------------------ */
/* Marquee — speed reacts to scroll velocity                           */
/* ------------------------------------------------------------------ */
(() => {
  const track = $('#marquee');
  if (!track || reduced) return;
  let x = 0, dir = -1;
  gsap.ticker.add((_, dt) => {
    const groupW = track.firstElementChild.offsetWidth;
    const v = lenis ? lenis.velocity : 0;
    if (v > 0.5) dir = -1; else if (v < -0.5) dir = 1;
    x += dir * (0.05 + Math.min(Math.abs(v) * 0.02, 0.6)) * dt;
    if (x <= -groupW) x += groupW;
    if (x > 0) x -= groupW;
    track.style.transform = `translate3d(${x}px,0,0)`;
  });
})();

/* ------------------------------------------------------------------ */
/* Rotating role words + local time                                    */
/* ------------------------------------------------------------------ */
(() => {
  const el = $('#rotator');
  if (!el) return;
  const words = JSON.parse(el.dataset.words || '[]');
  if (words.length < 2) return;
  let i = 0;
  // driven by GSAP's ticker so it pauses together with the tweens
  const cycle = () => {
    const spans = $$('span', el);
    spans.slice(0, -1).forEach((sp) => { gsap.killTweensOf(sp); sp.remove(); });
    const cur = spans[spans.length - 1];
    i = (i + 1) % words.length;
    const next = document.createElement('span');
    next.textContent = words[i];
    el.appendChild(next);
    gsap.to(cur, { yPercent: -110, duration: 0.7, ease: 'expo.inOut', overwrite: true, onComplete: () => cur.remove() });
    gsap.fromTo(next, { yPercent: 110 }, { yPercent: 0, duration: 0.9, ease: 'expo.inOut', overwrite: true });
    gsap.delayedCall(2.8, cycle);
  };
  gsap.delayedCall(2.8, cycle);
})();

(() => {
  const el = $('#localTime');
  const f = new Intl.DateTimeFormat('fr-FR', { hour: '2-digit', minute: '2-digit', timeZone: 'Africa/Porto-Novo' });
  const up = () => (el.textContent = f.format(new Date()));
  up();
  setInterval(up, 15000);
})();

/* ------------------------------------------------------------------ */
/* Cursor, magnetic buttons, tilt                                      */
/* ------------------------------------------------------------------ */
if (!isTouch) {
  const cur = $('#cursor'), dot = $('#cursorDot'), label = $('#cursorLabel');
  const xTo = gsap.quickTo(cur, 'x', { duration: 0.5, ease: 'power3' });
  const yTo = gsap.quickTo(cur, 'y', { duration: 0.5, ease: 'power3' });
  const dxTo = gsap.quickTo(dot, 'x', { duration: 0.1 });
  const dyTo = gsap.quickTo(dot, 'y', { duration: 0.1 });
  addEventListener('pointermove', (e) => { xTo(e.clientX); yTo(e.clientY); dxTo(e.clientX); dyTo(e.clientY); });

  document.addEventListener('pointerover', (e) => {
    const lab = e.target.closest('[data-cursor]');
    const hov = e.target.closest('a, button, [data-hover], input, textarea');
    cur.classList.toggle('has-label', !!lab);
    label.textContent = lab ? lab.dataset.cursor : '';
    cur.classList.toggle('is-hover', !lab && !!hov);
    dot.style.opacity = lab ? 0 : 1;
  });

  $$('[data-magnetic]').forEach((el) => {
    const xm = gsap.quickTo(el, 'x', { duration: 0.6, ease: 'elastic.out(1, 0.4)' });
    const ym = gsap.quickTo(el, 'y', { duration: 0.6, ease: 'elastic.out(1, 0.4)' });
    el.addEventListener('pointermove', (e) => {
      const r = el.getBoundingClientRect();
      xm((e.clientX - r.left - r.width / 2) * 0.35);
      ym((e.clientY - r.top - r.height / 2) * 0.35);
    });
    el.addEventListener('pointerleave', () => { xm(0); ym(0); });
  });

  $$('[data-tilt]').forEach((el) => {
    const inner = el.firstElementChild;
    el.addEventListener('pointermove', (e) => {
      const r = el.getBoundingClientRect();
      const px = (e.clientX - r.left) / r.width - 0.5, py = (e.clientY - r.top) / r.height - 0.5;
      inner.style.transform = `rotateY(${px * 12}deg) rotateX(${-py * 12}deg) scale(1.02)`;
    });
    el.addEventListener('pointerleave', () => (inner.style.transform = ''));
  });
}

/* ------------------------------------------------------------------ */
/* Project filters                                                     */
/* ------------------------------------------------------------------ */
const PAGE = 6; // projects shown before "Voir plus de projets"
let filter = '*', expanded = false;
const moreBtn = $('#moreProjects');
function layoutProjects() {
  const cards = $$('.project');
  const match = cards.filter((c) => filter === '*' || c.dataset.cat === filter);
  cards.forEach((c) => c.classList.toggle('is-hidden', !match.includes(c)));
  // only the "Tous" view is paginated; a category shows all of its projects
  const limit = filter === '*' && !expanded ? PAGE : Infinity;
  match.forEach((c, i) => c.classList.toggle('is-collapsed', i >= limit));
  if (moreBtn) moreBtn.hidden = !(filter === '*' && !expanded && match.length > PAGE);
  return match.filter((c) => !c.classList.contains('is-collapsed'));
}
layoutProjects();

moreBtn?.addEventListener('click', () => {
  const before = $$('.project:not(.is-hidden):not(.is-collapsed)');
  expanded = true;
  const added = layoutProjects().filter((c) => !before.includes(c));
  gsap.fromTo(added, { opacity: 0, y: 40 }, { opacity: 1, y: 0, duration: 0.9, ease: 'expo.out', stagger: 0.06, clearProps: 'transform,opacity' });
  ScrollTrigger.refresh();
});

$$('.filter').forEach((btn) =>
  btn.addEventListener('click', () => {
    $$('.filter').forEach((b) => b.classList.toggle('is-active', b === btn));
    filter = btn.dataset.filter;
    const visible = $$('.project:not(.is-hidden):not(.is-collapsed)');
    gsap.to(visible, {
      opacity: 0, y: 20, duration: 0.3, ease: 'power2.in', stagger: 0.02,
      onComplete: () => {
        const shown = layoutProjects();
        gsap.fromTo(shown, { opacity: 0, y: 40 }, { opacity: 1, y: 0, duration: 0.8, ease: 'expo.out', stagger: 0.06, clearProps: 'transform,opacity' });
        ScrollTrigger.refresh();
      },
    });
  })
);

/* ------------------------------------------------------------------ */
/* Awards: polaroid entrance + lightbox                                */
/* ------------------------------------------------------------------ */
(() => {
  $$('.award__photos').forEach((wrap) => {
    gsap.from($$('.award__photo', wrap), {
      y: 80, opacity: 0, rotation: (i) => (i ? -8 : 8), duration: 1.4, ease: 'expo.out', stagger: 0.15,
      clearProps: 'transform,opacity',
      scrollTrigger: { trigger: wrap, start: 'top 85%' },
    });
  });

  const lb = $('#lightbox');
  if (!lb) return;
  const img = $('#lightboxImg'), cap = $('#lightboxCaption');
  let lastFocus = null;
  const open = (fig) => {
    lastFocus = fig;
    img.src = fig.dataset.lightbox;
    img.alt = fig.dataset.caption || '';
    cap.textContent = fig.dataset.caption || '';
    lb.classList.add('is-open');
    lb.setAttribute('aria-hidden', 'false');
    lenis?.stop();
    $('[data-lb-close]', lb).focus();
  };
  const close = () => {
    if (!lb.classList.contains('is-open')) return;
    lb.classList.remove('is-open');
    lb.setAttribute('aria-hidden', 'true');
    lenis?.start();
    lastFocus?.focus?.({ preventScroll: true });
  };
  $$('[data-lightbox]').forEach((fig) => {
    fig.addEventListener('click', () => open(fig));
    fig.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(fig); } });
  });
  // click anywhere outside the photo closes it
  lb.addEventListener('click', (e) => { if (e.target !== img) close(); });
  addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
})();

/* ------------------------------------------------------------------ */
/* Project modal                                                       */
/* ------------------------------------------------------------------ */
(() => {
  const P = window.PROJECTS || [];
  const modal = $('#modal');
  let current = 0, lastFocus = null;

  const el = (tag, cls, text) => {
    const n = document.createElement(tag);
    if (cls) n.className = cls;
    if (text != null) n.textContent = text;
    return n;
  };
  const linkBtn = (href, text, icon, primary) => {
    const a = el('a', `btn ${primary ? 'btn--primary' : 'btn--ghost'}`);
    a.href = href; a.target = '_blank'; a.rel = 'noopener';
    a.append(el('span', null, text));
    a.append(el('i', `bi ${icon}`));
    return a;
  };

  function fill(i) {
    const p = P[i];
    current = i;
    modal.style.setProperty('--c', p.color);
    const media = $('#modalMedia');
    media.innerHTML = '';
    if (p.image) {
      const img = el('img'); img.src = p.image; img.alt = p.title; media.append(img);
    } else {
      const cover = el('div', 'project__cover');
      cover.style.setProperty('--c', p.color);
      cover.append(el('span', 'project__cover-title', p.title), el('span', 'project__cover-grid'), el('span', 'project__cover-orb'));
      media.append(cover);
    }
    const meta = $('#modalMeta'); meta.innerHTML = '';
    [String(i + 1).padStart(2, '0'), p.category, p.year].filter(Boolean).forEach((t) => meta.append(el('span', null, t)));
    $('#modalTitle').textContent = p.title;
    $('#modalDesc').textContent = p.description || p.summary || '';
    $('#modalRole').textContent = p.role || '—';
    $('#modalClient').textContent = p.client || '—';
    const stack = $('#modalStack'); stack.innerHTML = '';
    (p.stack || []).forEach((s) => stack.append(el('span', null, s)));
    const hl = $('#modalHighlights'); hl.innerHTML = '';
    (p.highlights || []).forEach((h) => hl.append(el('li', null, h)));
    const gal = $('#modalGallery'); gal.innerHTML = '';
    (p.gallery || []).forEach((src) => { const im = el('img'); im.src = src; im.alt = p.title; im.loading = 'lazy'; gal.append(im); });
    const links = $('#modalLinks'); links.innerHTML = '';
    if (p.url) links.append(linkBtn(p.url, 'Voir le site', 'bi-arrow-up-right', true));
    if (p.github) links.append(linkBtn(p.github, 'Code source', 'bi-github', false));
    $('.modal__panel').scrollTop = 0;
    gsap.fromTo('.modal__body > *', { opacity: 0, y: 30 }, { opacity: 1, y: 0, duration: 0.9, ease: 'expo.out', stagger: 0.05, delay: 0.15 });
  }

  function open(i) {
    lastFocus = document.activeElement;
    fill(i);
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    lenis?.stop();
    document.documentElement.style.overflow = 'hidden';
    setTimeout(() => $('.modal__close').focus(), 50);
  }
  function close() {
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    lenis?.start();
    document.documentElement.style.overflow = '';
    lastFocus?.focus?.({ preventScroll: true });
  }
  const visibleIdx = () => $$('.project:not(.is-hidden)').map((c) => +c.dataset.project);
  const step = (d) => {
    const v = visibleIdx();
    const k = v.indexOf(current);
    fill(v[(k + d + v.length) % v.length]);
  };

  $$('.project').forEach((card) => {
    // the whole card opens the details, except the external "Visiter le site" link
    card.addEventListener('click', (e) => { if (!e.target.closest('a[href]')) open(+card.dataset.project); });
  });
  $$('[data-close]', modal).forEach((b) => b.addEventListener('click', close));
  $('#modalPrev').addEventListener('click', () => step(-1));
  $('#modalNext').addEventListener('click', () => step(1));
  addEventListener('keydown', (e) => {
    if (!modal.classList.contains('is-open')) { if (e.key === 'Escape') closeMenu(); return; }
    if (e.key === 'Escape') close();
    if (e.key === 'ArrowRight') step(1);
    if (e.key === 'ArrowLeft') step(-1);
  });
})();

/* ------------------------------------------------------------------ */
/* Contact: jump to form after a submit redirect                       */
/* ------------------------------------------------------------------ */
if ($('.form__alert')) {
  window.__afterBoot = () => scrollTo('#contact');
}

/* Static version (GitHub Pages): no server to send the mail, so the form
   opens the visitor's mail app with the message already filled in. */
(() => {
  const form = $('#contactForm');
  const mail = document.querySelector('a[href^="mailto:"]')?.getAttribute('href').slice(7).split('?')[0];
  if (!form || !mail || !document.documentElement.hasAttribute('data-static')) return;
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const d = new FormData(form);
    const body = `${d.get('message')}\n\n— ${d.get('name')} (${d.get('email')})`;
    location.href = `mailto:${mail}?subject=${encodeURIComponent(d.get('subject'))}&body=${encodeURIComponent(body)}`;
  });
})();

boot().then(() => setTimeout(() => window.__afterBoot?.(), 1800));
