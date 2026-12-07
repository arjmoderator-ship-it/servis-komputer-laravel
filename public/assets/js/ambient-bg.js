/* =========================================================
   SERVISPRO — AMBIENT BACKGROUND ENGINE v3
   Aurora ribbons mengalir + particle network twinkling
   + shooting stars + mouse-following light beam
   (Pengganti total grid kotak-kotak & blob statis)
   ========================================================= */
document.addEventListener('DOMContentLoaded', () => {
  const path = window.location.pathname;
  const isInternal = path.includes('/pages/') || path.includes('/developer/');
  if (isInternal) {
    document.body.classList.add('internal-page');
    // Bersihkan sisa elemen 3D toko jika ikut terbawa dari template lama
    document.querySelectorAll('#stage-canvas, #peach-3d-stage, #peach-3d-ambient, #peach-3d-hud, .hud-center').forEach(el => el.remove());
  }

  // 1. Suntikkan Aurora Backdrop (orbs + animated mesh)
  if (!document.querySelector('.aurora-backdrop')) {
    const aurora = document.createElement('div');
    aurora.className = 'aurora-backdrop';
    aurora.innerHTML = `
      <div class="aurora-mesh"></div>
      <div class="aurora-orb cyan"></div>
      <div class="aurora-orb amber"></div>
      <div class="aurora-orb indigo"></div>
      <div class="aurora-orb magenta"></div>
    `;
    document.body.prepend(aurora);
  }

  // 2. Buat Canvas untuk Aurora Ribbons + Particle Network
  let canvas = document.getElementById('ambient-canvas');
  if (!canvas) {
    canvas = document.createElement('canvas');
    canvas.id = 'ambient-canvas';
    document.body.prepend(canvas);
  }

  const ctx = canvas.getContext('2d');
  const dpr = Math.max(1, Math.min(2, window.devicePixelRatio || 1));
  let width = window.innerWidth;
  let height = window.innerHeight;
  let fxEnabled = localStorage.getItem('aurora_fx_enabled') !== 'false';

  function resize() {
    width = window.innerWidth;
    height = window.innerHeight;
    canvas.width = Math.floor(width * dpr);
    canvas.height = Math.floor(height * dpr);
    canvas.style.width = width + 'px';
    canvas.style.height = height + 'px';
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
  }
  resize();

  // 3. Tombol HUD toggle efek (pojok kiri bawah)
  if (isInternal) {
    let pill = document.querySelector('.fx-pill');
    if (!pill) {
      pill = document.createElement('button');
      pill.type = 'button';
      pill.className = 'fx-pill';
      document.body.appendChild(pill);
    }
    pill.innerHTML = `<span class="dot"></span><span id="fx-text">${fxEnabled ? 'Aurora FX: ON' : 'Aurora FX: OFF'}</span>`;
    if (!fxEnabled) {
      pill.classList.add('off');
      canvas.style.opacity = '0';
      const ab = document.querySelector('.aurora-backdrop');
      if (ab) ab.style.opacity = '0.25';
    }

    pill.addEventListener('click', () => {
      fxEnabled = !fxEnabled;
      localStorage.setItem('aurora_fx_enabled', String(fxEnabled));
      pill.classList.toggle('off', !fxEnabled);
      document.getElementById('fx-text').textContent = fxEnabled ? 'Aurora FX: ON' : 'Aurora FX: OFF';
      canvas.style.opacity = fxEnabled ? '1' : '0';
      const ab = document.querySelector('.aurora-backdrop');
      if (ab) ab.style.opacity = fxEnabled ? '1' : '0.25';
    });
  }

  // 4. Particle network — bintang kecil yang berkelip + saling terhubung
  const particleCount = Math.min(130, Math.floor((width * height) / 13000));
  const particles = Array.from({ length: particleCount }, () => ({
    x: Math.random() * width,
    y: Math.random() * height,
    vx: (Math.random() - 0.5) * 0.45,
    vy: (Math.random() - 0.5) * 0.45,
    r: Math.random() * 2.0 + 0.9,
    color: Math.random() > 0.6 ? '34, 211, 238'
         : Math.random() > 0.5 ? '245, 158, 11'
         : Math.random() > 0.5 ? '167, 139, 250'
         : '244, 114, 182',
    twinkle: Math.random() * Math.PI * 2,
    twinkleSpeed: 0.03 + Math.random() * 0.04
  }));

  // 5. Aurora ribbons — pita cahaya mengalir seperti northern lights
  const ribbons = [
    { yRatio: 0.14, amp: 80, freq: 0.0034, speed: 0.012, color: '34, 211, 238',  alpha: 0.62, thickness: 120, phase: 0 },
    { yRatio: 0.36, amp: 110, freq: 0.0028, speed: 0.009, color: '167, 139, 250', alpha: 0.55, thickness: 150, phase: 1.6 },
    { yRatio: 0.60, amp: 95, freq: 0.0040, speed: 0.013, color: '244, 114, 182', alpha: 0.50, thickness: 135, phase: 3.1 },
    { yRatio: 0.84, amp: 70, freq: 0.0032, speed: 0.015, color: '245, 158, 11',  alpha: 0.58, thickness: 110, phase: 4.7 }
  ];

  // 6. Shooting stars — bintang jatuh sesekali
  const shootingStars = [];
  function spawnShootingStar() {
    if (shootingStars.length >= 3) return;
    if (Math.random() > 0.004) return;
    shootingStars.push({
      x: Math.random() * width * 0.7,
      y: Math.random() * height * 0.45,
      vx: 5 + Math.random() * 4,
      vy: 1.4 + Math.random() * 2.2,
      life: 1,
      trail: []
    });
  }

  // 7. Mouse tracking untuk light beam
  const mouse = { x: width * 0.5, y: height * 0.5, glow: 0 };
  window.addEventListener('pointermove', (e) => {
    mouse.x = e.clientX;
    mouse.y = e.clientY;
    mouse.glow = 1;
  }, { passive: true });

  window.addEventListener('resize', resize, { passive: true });

  let tick = 0;

  function drawAuroraRibbon(r) {
    r.phase += r.speed;
    const baseY = height * r.yRatio;

    // Top edge (sine wave) + bottom edge (offset by thickness)
    ctx.beginPath();
    for (let x = -40; x <= width + 40; x += 8) {
      const y =
        baseY +
        Math.sin(x * r.freq + r.phase) * r.amp +
        Math.cos(x * r.freq * 0.55 + r.phase * 0.7) * (r.amp * 0.38);
      if (x === -40) ctx.moveTo(x, y);
      else ctx.lineTo(x, y);
    }
    for (let x = width + 40; x >= -40; x -= 8) {
      const y =
        baseY +
        Math.sin(x * r.freq + r.phase) * r.amp +
        Math.cos(x * r.freq * 0.55 + r.phase * 0.7) * (r.amp * 0.38) +
        r.thickness;
      ctx.lineTo(x, y);
    }
    ctx.closePath();

    // Gradient warna sepanjang x supaya fade in/out mulus
    const grad = ctx.createLinearGradient(0, baseY - r.amp - r.thickness, width, baseY + r.amp + r.thickness);
    grad.addColorStop(0,   `rgba(${r.color}, 0)`);
    grad.addColorStop(0.5, `rgba(${r.color}, ${r.alpha})`);
    grad.addColorStop(1,   `rgba(${r.color}, 0)`);
    ctx.fillStyle = grad;
    ctx.fill();
  }

  function render() {
    requestAnimationFrame(render);
    if (!fxEnabled) return;

    tick += 0.01;
    mouse.glow *= 0.94;

    ctx.clearRect(0, 0, width, height);

    // Gunakan composite 'lighter' supaya semua cahaya numpuk jadi glow
    ctx.globalCompositeOperation = 'lighter';

    // === AURORA RIBBONS ===
    // Blur halus supaya pita terlihat seperti cahaya, bukan garis kotak
    ctx.save();
    ctx.filter = 'blur(14px)';
    for (const r of ribbons) drawAuroraRibbon(r);
    ctx.restore();
    // Second pass — lebih tipis & lebih saturate supaya ribbon kontur kelihatan
    ctx.save();
    ctx.filter = 'blur(4px)';
    ctx.globalAlpha = 0.55;
    for (const r of ribbons) drawAuroraRibbon(r);
    ctx.restore();
    ctx.globalAlpha = 1;

    // === PARTICLE NETWORK ===
    for (let i = 0; i < particles.length; i++) {
      const p = particles[i];
      p.x += p.vx;
      p.y += p.vy;
      p.twinkle += p.twinkleSpeed;

      if (p.x < 0 || p.x > width) p.vx *= -1;
      if (p.y < 0 || p.y > height) p.vy *= -1;

      // Garis ke kursor — interaksi hidup
      const dxm = mouse.x - p.x;
      const dym = mouse.y - p.y;
      const distMouse = Math.hypot(dxm, dym);
      if (distMouse < 200) {
        ctx.beginPath();
        ctx.strokeStyle = `rgba(${p.color}, ${(1 - distMouse / 200) * 0.40})`;
        ctx.lineWidth = 1;
        ctx.moveTo(p.x, p.y);
        ctx.lineTo(mouse.x, mouse.y);
        ctx.stroke();
      }

      // Koneksi antar partikel berdekatan
      for (let j = i + 1; j < particles.length; j++) {
        const p2 = particles[j];
        const dist = Math.hypot(p.x - p2.x, p.y - p2.y);
        if (dist < 140) {
          ctx.beginPath();
          ctx.strokeStyle = `rgba(148, 163, 184, ${(1 - dist / 140) * 0.12})`;
          ctx.lineWidth = 0.7;
          ctx.moveTo(p.x, p.y);
          ctx.lineTo(p2.x, p2.y);
          ctx.stroke();
        }
      }

      // Twinkling intensity
      const tw = 0.5 + Math.sin(p.twinkle) * 0.5;

      // Halo glow lebih besar & lebih bright
      ctx.beginPath();
      ctx.fillStyle = `rgba(${p.color}, ${0.18 * tw})`;
      ctx.arc(p.x, p.y, p.r * 6, 0, Math.PI * 2);
      ctx.fill();

      // Halo tengah
      ctx.beginPath();
      ctx.fillStyle = `rgba(${p.color}, ${0.32 * tw})`;
      ctx.arc(p.x, p.y, p.r * 2.6, 0, Math.PI * 2);
      ctx.fill();

      // Inti partikel putih-terang saat twinkle peak
      ctx.beginPath();
      ctx.fillStyle = `rgba(255, 255, 255, ${0.35 + tw * 0.45})`;
      ctx.arc(p.x, p.y, p.r * 0.8, 0, Math.PI * 2);
      ctx.fill();

      // Ring warna di sekitar inti
      ctx.beginPath();
      ctx.fillStyle = `rgba(${p.color}, ${0.55 + tw * 0.35})`;
      ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
      ctx.fill();
    }

    // === SHOOTING STARS ===
    spawnShootingStar();
    for (let i = shootingStars.length - 1; i >= 0; i--) {
      const s = shootingStars[i];
      s.trail.push({ x: s.x, y: s.y });
      if (s.trail.length > 22) s.trail.shift();
      s.x += s.vx;
      s.y += s.vy;
      s.life -= 0.012;

      for (let t = 0; t < s.trail.length - 1; t++) {
        const a = (t / s.trail.length) * s.life * 0.85;
        ctx.beginPath();
        ctx.strokeStyle = `rgba(255, 255, 255, ${a})`;
        ctx.lineWidth = (t / s.trail.length) * 2.2;
        ctx.moveTo(s.trail[t].x, s.trail[t].y);
        ctx.lineTo(s.trail[t + 1].x, s.trail[t + 1].y);
        ctx.stroke();
      }
      // Head glow
      ctx.beginPath();
      ctx.fillStyle = `rgba(255, 255, 255, ${s.life})`;
      ctx.arc(s.x, s.y, 2, 0, Math.PI * 2);
      ctx.fill();

      if (s.life <= 0 || s.x > width + 120 || s.y > height + 120) {
        shootingStars.splice(i, 1);
      }
    }

    // === MOUSE GLOW HALO ===
    if (mouse.glow > 0.04) {
      const grad = ctx.createRadialGradient(mouse.x, mouse.y, 0, mouse.x, mouse.y, 220);
      grad.addColorStop(0, `rgba(34, 211, 238, ${0.20 * mouse.glow})`);
      grad.addColorStop(0.5, `rgba(167, 139, 250, ${0.08 * mouse.glow})`);
      grad.addColorStop(1, 'rgba(34, 211, 238, 0)');
      ctx.fillStyle = grad;
      ctx.fillRect(mouse.x - 220, mouse.y - 220, 440, 440);
    }

    ctx.globalCompositeOperation = 'source-over';
  }

  render();
});
