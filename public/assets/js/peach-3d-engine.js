/**
 * PeachWeb-Style Scroll-Driven 3D Engine for ServisKomputer Pro
 * Non-destructive: berjalan berdampingan dengan main.js, scroll-craft.js, frontend-craft.js, & jQuery.
 */
(function () {
  'use strict';
  const p = window.location.pathname;
  if (p.includes('/pages/') || p.includes('/developer/')) {
    document.querySelectorAll('#stage-canvas, #peach-3d-stage, #peach-3d-ambient, #peach-3d-hud, .hud-center').forEach(el => el.remove());
    return;
  }


  const CONFIG = {
    threeCdn: 'https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js',
    enableHudToggle: true,
    maxTiltDeg: 6.5,
    lerpSpeed: 0.065
  };

  const isLanding = !!document.getElementById('sc');
  if (isLanding && document.body) {
    document.body.classList.add('peach-landing-page');
  }

  const state = {
    enabled: localStorage.getItem('peach_3d_enabled') !== 'false',
    scrollProgress: 0,
    targetScroll: 0,
    mouseX: 0,
    mouseY: 0,
    targetMouseX: 0,
    targetMouseY: 0,
    rafId: null
  };

  /* --------------------------------------------------------------------------
     1. INJECT STAGE & HUD ELEMENTS
     -------------------------------------------------------------------------- */
  function createStageDOM() {
    if (document.getElementById('peach-3d-stage')) return;

    if (document.getElementById('sc')) {
      document.body.classList.add('peach-landing-page');
    }

    const ambient = document.createElement('div');
    ambient.id = 'peach-3d-ambient';
    ambient.style.left = '74%';
    ambient.style.top = '45%';

    const stage = document.createElement('div');
    stage.id = 'peach-3d-stage';

    document.body.prepend(stage);
    document.body.prepend(ambient);

    if (CONFIG.enableHudToggle) {
      const hud = document.createElement('button');
      hud.type = 'button';
      hud.id = 'peach-3d-hud';
      hud.title = 'Aktifkan / Nonaktifkan Latar 3D Interaktif';
      hud.innerHTML = `<span class="peach-dot"></span><span>3D Stage: <strong>${state.enabled ? 'ON' : 'OFF'}</strong></span>`;
      if (!state.enabled) hud.classList.add('is-off');

      hud.addEventListener('click', () => {
        state.enabled = !state.enabled;
        localStorage.setItem('peach_3d_enabled', String(state.enabled));
        hud.classList.toggle('is-off', !state.enabled);
        hud.querySelector('strong').textContent = state.enabled ? 'ON' : 'OFF';
        stage.style.display = state.enabled ? 'block' : 'none';
        ambient.style.display = state.enabled ? 'block' : 'none';
      });

      document.body.appendChild(hud);
    }

    if (!state.enabled) {
      stage.style.display = 'none';
      ambient.style.display = 'none';
    }
  }

  /* --------------------------------------------------------------------------
     2. SCROLL & POINTER TRACKERS
     -------------------------------------------------------------------------- */
  function updateScrollTarget() {
    const doc = document.documentElement;
    const maxScroll = Math.max(1, doc.scrollHeight - window.innerHeight);
    state.targetScroll = Math.min(1, Math.max(0, window.scrollY / maxScroll));
  }

  function bindGlobalEvents() {
    window.addEventListener('scroll', updateScrollTarget, { passive: true });
    window.addEventListener('resize', updateScrollTarget, { passive: true });

    window.addEventListener('pointermove', (e) => {
      state.targetMouseX = (e.clientX / window.innerWidth) * 2 - 1;
      state.targetMouseY = -(e.clientY / window.innerHeight) * 2 + 1;
    }, { passive: true });

    updateScrollTarget();
  }

  /* --------------------------------------------------------------------------
     3. AUTO-ENHANCE EXISTING CARDS & SECTIONS (3D TILT + SAFE DEPTH REVEAL)
     -------------------------------------------------------------------------- */
  function enhanceDOMElements() {
    const cardSelectors = '.card, .service-card, .feature-card, .stat-card, .after-craft .border.rounded-4, [data-peach-tilt]';
    document.querySelectorAll(cardSelectors).forEach((card) => {
      if (card.closest('.modal')) return;

      card.classList.add('peach-tilt-card');

      card.addEventListener('pointermove', (e) => {
        if (!state.enabled) return;
        const rect = card.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        const centerX = rect.width / 2;
        const centerY = rect.height / 2;

        const rotateX = ((y - centerY) / centerY) * -CONFIG.maxTiltDeg;
        const rotateY = ((x - centerX) / centerX) * CONFIG.maxTiltDeg;

        card.style.setProperty('--glare-x', `${x}px`);
        card.style.setProperty('--glare-y', `${y}px`);
        card.style.transform = `perspective(1000px) rotateX(${rotateX.toFixed(2)}deg) rotateY(${rotateY.toFixed(2)}deg) translateZ(5px)`;
      });

      card.addEventListener('pointerleave', () => {
        card.style.transform = '';
      });
    });

    const revealTargets = document.querySelectorAll('main .row > [class*="col-"], .after-craft .row > [class*="col-"], [data-peach-reveal]');
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
        }
      });
    }, { threshold: 0.08 });

    revealTargets.forEach((el, idx) => {
      if (el.closest('.modal') || el.closest('nav')) return;
      el.classList.add('peach-reveal');
      el.style.transitionDelay = `${Math.min((idx % 4) * 60, 240)}ms`;
      observer.observe(el);
    });
  }

  /* --------------------------------------------------------------------------
     4. THREE.JS PROCEDURAL 3D LAPTOP & HARDWARE ASSEMBLY SCENE
     -------------------------------------------------------------------------- */
  function initThreeScene() {
    const THREE = window.THREE;
    const stage = document.getElementById('peach-3d-stage');
    const ambient = document.getElementById('peach-3d-ambient');
    if (!THREE || !stage) return;

    const scene = new THREE.Scene();

    const camera = new THREE.PerspectiveCamera(42, window.innerWidth / window.innerHeight, 0.1, 100);
    camera.position.set(0, 0.55, 7.4);

    const renderer = new THREE.WebGLRenderer({
      antialias: true,
      alpha: true,
      powerPreference: 'high-performance'
    });
    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.outputEncoding = THREE.sRGBEncoding;
    stage.appendChild(renderer.domElement);

    // Pencahayaan Studio (Harmonis dengan tema Amber + Sky Cyan + Emerald ServisPro)
    const ambientLight = new THREE.AmbientLight(0x94a3b8, 0.9);
    scene.add(ambientLight);

    const keyLight = new THREE.DirectionalLight(0x38bdf8, 2.0);
    keyLight.position.set(5, 6, 6);
    scene.add(keyLight);

    const amberRim = new THREE.PointLight(0xf59e0b, 2.2, 18);
    amberRim.position.set(-4.5, 2.5, 4);
    scene.add(amberRim);

    const emeraldFill = new THREE.PointLight(0x10b981, 1.6, 15);
    emeraldFill.position.set(3.5, -3.5, 3);
    scene.add(emeraldFill);

    // Root Group rakitan 3D
    const rig = new THREE.Group();
    const landingMode = document.body.classList.contains('peach-landing-page');
    rig.position.set(landingMode ? 2.05 : 2.2, -0.1, 0);
    rig.scale.setScalar(landingMode ? 0.92 : 0.78);
    scene.add(rig);

    // Material PBR
    const chassisMat = new THREE.MeshStandardMaterial({
      color: 0x0f172a,
      metalness: 0.8,
      roughness: 0.24
    });

    const cyanMat = new THREE.MeshStandardMaterial({
      color: 0x38bdf8,
      emissive: 0x0284c7,
      emissiveIntensity: 0.65,
      metalness: 0.5,
      roughness: 0.2
    });

    const amberMat = new THREE.MeshStandardMaterial({
      color: 0xf59e0b,
      emissive: 0xd97706,
      emissiveIntensity: 0.6,
      metalness: 0.6,
      roughness: 0.22
    });

    const emeraldMat = new THREE.MeshStandardMaterial({
      color: 0x10b981,
      emissive: 0x059669,
      emissiveIntensity: 0.55,
      metalness: 0.65,
      roughness: 0.22
    });

    const glassMat = new THREE.MeshPhysicalMaterial({
      color: 0x38bdf8,
      transparent: true,
      opacity: 0.22,
      roughness: 0.1,
      metalness: 0.1
    });

    // A. Base Laptop / Workstation Chassis
    const baseGroup = new THREE.Group();
    const baseMesh = new THREE.Mesh(new THREE.BoxGeometry(2.8, 0.14, 1.9), chassisMat);
    baseGroup.add(baseMesh);

    const kbPlate = new THREE.Mesh(new THREE.BoxGeometry(2.45, 0.03, 1.05), cyanMat);
    kbPlate.position.set(0, 0.08, -0.12);
    baseGroup.add(kbPlate);
    rig.add(baseGroup);

    // B. Komponen Internal (Exploded View: CPU Core Amber, RAM Sticks Emerald)
    const cpuCore = new THREE.Mesh(new THREE.BoxGeometry(0.65, 0.12, 0.65), amberMat);
    cpuCore.position.set(0, 0.12, -0.1);
    rig.add(cpuCore);

    const ramStick1 = new THREE.Mesh(new THREE.BoxGeometry(1.05, 0.08, 0.22), emeraldMat);
    ramStick1.position.set(-0.55, 0.12, 0.45);
    rig.add(ramStick1);

    const ramStick2 = new THREE.Mesh(new THREE.BoxGeometry(1.05, 0.08, 0.22), emeraldMat);
    ramStick2.position.set(0.55, 0.12, 0.45);
    rig.add(ramStick2);

    // C. Layar Laptop Berengsel (Hinged Lid)
    const lidPivot = new THREE.Group();
    lidPivot.position.set(0, 0.07, -0.92);

    const lidBack = new THREE.Mesh(new THREE.BoxGeometry(2.8, 1.75, 0.08), chassisMat);
    lidBack.position.set(0, 0.87, 0);
    lidPivot.add(lidBack);

    const screenGlow = new THREE.Mesh(new THREE.PlaneGeometry(2.58, 1.54), glassMat);
    screenGlow.position.set(0, 0.87, 0.045);
    lidPivot.add(screenGlow);

    const hudBar1 = new THREE.Mesh(new THREE.BoxGeometry(1.35, 0.11, 0.02), amberMat);
    hudBar1.position.set(-0.42, 1.22, 0.05);
    lidPivot.add(hudBar1);

    const hudBar2 = new THREE.Mesh(new THREE.BoxGeometry(1.95, 0.08, 0.02), cyanMat);
    hudBar2.position.set(-0.1, 0.95, 0.05);
    lidPivot.add(hudBar2);

    lidPivot.rotation.x = -0.25;
    rig.add(lidPivot);

    // D. Holographic Orbit Rings
    const ring1 = new THREE.Mesh(new THREE.TorusGeometry(2.12, 0.015, 16, 100), cyanMat);
    ring1.rotation.x = Math.PI / 2.3;
    rig.add(ring1);

    const ring2 = new THREE.Mesh(new THREE.TorusGeometry(2.42, 0.012, 16, 100), amberMat);
    ring2.rotation.x = Math.PI / 1.8;
    ring2.rotation.y = 0.4;
    rig.add(ring2);

    // E. Diagnostic Micro-Particles
    const particleCount = 80;
    const posArray = new Float32Array(particleCount * 3);
    for (let i = 0; i < particleCount * 3; i += 3) {
      posArray[i] = (Math.random() - 0.5) * 14;
      posArray[i + 1] = (Math.random() - 0.5) * 9;
      posArray[i + 2] = (Math.random() - 0.5) * 6;
    }
    const particleGeo = new THREE.BufferGeometry();
    particleGeo.setAttribute('position', new THREE.BufferAttribute(posArray, 3));
    const particleMat = new THREE.PointsMaterial({
      color: 0x38bdf8,
      size: 0.042,
      transparent: true,
      opacity: 0.65
    });
    const particles = new THREE.Points(particleGeo, particleMat);
    scene.add(particles);

    requestAnimationFrame(() => stage.classList.add('is-ready'));

    window.addEventListener('resize', () => {
      camera.aspect = window.innerWidth / window.innerHeight;
      camera.updateProjectionMatrix();
      renderer.setSize(window.innerWidth, window.innerHeight);
    });

    const clock = new THREE.Clock();

    function animate() {
      state.rafId = requestAnimationFrame(animate);
      if (!state.enabled) return;

      const t = clock.getElapsedTime();

      state.scrollProgress += (state.targetScroll - state.scrollProgress) * CONFIG.lerpSpeed;
      state.mouseX += (state.targetMouseX - state.mouseX) * 0.08;
      state.mouseY += (state.targetMouseY - state.mouseY) * 0.08;

      const p = state.scrollProgress;
      const isMobile = window.innerWidth < 768;

      // Pergerakan posisi mengikuti scroll tanpa menutupi teks utama di tengah/kiri
      const xOffset = isMobile ? 0 : (landingMode ? Math.cos(p * Math.PI) * 2.15 : 2.15 - Math.sin(p * Math.PI) * 0.65);
      const yFloat = Math.sin(t * 1.4) * 0.11 - p * 0.25;
      const zZoom = Math.sin(p * Math.PI) * 0.65;

      rig.position.x = xOffset;
      rig.position.y = yFloat;
      rig.position.z = zZoom;

      if (ambient) {
        const screenX = 50 + (xOffset / 4.2) * 38;
        const screenY = 48 - yFloat * 12;
        ambient.style.left = `${screenX.toFixed(1)}%`;
        ambient.style.top = `${screenY.toFixed(1)}%`;
      }

      // Rotasi mengikuti scroll + pointer
      rig.rotation.y = -0.48 + p * Math.PI * 1.65 + state.mouseX * 0.3;
      rig.rotation.x = 0.22 + Math.sin(p * Math.PI) * 0.22 - state.mouseY * 0.18;

      // Exploded-View Hardware saat di pertengahan scroll
      const explodeFactor = Math.sin(p * Math.PI);
      cpuCore.position.y = 0.12 + explodeFactor * 0.72;
      cpuCore.rotation.y = t * 1.25;

      ramStick1.position.y = 0.12 + explodeFactor * 0.46;
      ramStick1.position.x = -0.55 - explodeFactor * 0.34;

      ramStick2.position.y = 0.12 + explodeFactor * 0.46;
      ramStick2.position.x = 0.55 + explodeFactor * 0.34;

      lidPivot.rotation.x = -0.25 - explodeFactor * 0.34;

      ring1.rotation.z = t * 0.35 + p * 3;
      ring2.rotation.z = -t * 0.25 - p * 2;
      particles.rotation.y = t * 0.04 + p * 0.45;
      particles.position.y = p * 1.1;

      renderer.render(scene, camera);
    }

    animate();
  }

  /* --------------------------------------------------------------------------
     5. BOOTSTRAP LOADER (ONLINE THREE.JS + OFFLINE FALLBACK)
     -------------------------------------------------------------------------- */
  function loadThreeAndBoot() {
    createStageDOM();
    bindGlobalEvents();
    enhanceDOMElements();

    if (window.THREE) {
      initThreeScene();
      return;
    }

    const script = document.createElement('script');
    script.src = CONFIG.threeCdn;
    script.async = true;
    script.onload = () => initThreeScene();
    script.onerror = () => {
      console.info('[Peach3D] Mode offline aktif: menggunakan CSS 3D depth & tilt.');
    };
    document.head.appendChild(script);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', loadThreeAndBoot);
  } else {
    loadThreeAndBoot();
  }
})();
