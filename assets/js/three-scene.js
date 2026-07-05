/**
 * Animasi latar "kelopak bunga jatuh" untuk sampul & hero.
 * Canvas 2D murni (tanpa dependensi Three.js) — ringan, proporsional
 * di semua ukuran layar, dan warnanya otomatis menyesuaikan tema
 * (emas/warna utama) yang dipilih di Admin.
 *
 * Nama file dipertahankan (three-scene.js) supaya index.php
 * tidak perlu diubah.
 */
(function () {
  const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function themeColors() {
    const cs = getComputedStyle(document.body);
    const gold = cs.getPropertyValue('--c-gold').trim() || '#c8a13a';
    const goldSoft = cs.getPropertyValue('--c-gold-soft').trim() || gold;
    return { gold, goldSoft, cream: '#f6ecd6', blush: '#e9d3c0' };
  }

  function hexToRgb(hex) {
    hex = hex.replace('#', '');
    if (hex.length === 3) hex = hex.split('').map((c) => c + c).join('');
    const num = parseInt(hex, 16);
    if (isNaN(num)) return { r: 200, g: 161, b: 58 };
    return { r: (num >> 16) & 255, g: (num >> 8) & 255, b: num & 255 };
  }

  // Menggambar satu kelopak bunga: bentuk almond lembut dengan gradasi halus.
  // `radiusPx` adalah setengah-lebar kelopak dalam pixel (bukan skala kecil!).
  function drawPetal(ctx, radiusPx, rgb, alpha) {
    ctx.save();
    ctx.scale(radiusPx, radiusPx);
    const grad = ctx.createLinearGradient(-1, -1, 1, 1);
    grad.addColorStop(0, `rgba(${rgb.r},${rgb.g},${rgb.b},${alpha})`);
    grad.addColorStop(1, `rgba(${rgb.r},${rgb.g},${rgb.b},${alpha * 0.35})`);
    ctx.fillStyle = grad;
    ctx.beginPath();
    ctx.moveTo(0, -1);
    ctx.bezierCurveTo(0.62, -0.7, 0.62, 0.55, 0, 1);
    ctx.bezierCurveTo(-0.62, 0.55, -0.62, -0.7, 0, -1);
    ctx.closePath();
    ctx.fill();
    // rona tengah kelopak, memberi kesan volume lembut
    ctx.strokeStyle = `rgba(255,255,255,${alpha * 0.25})`;
    ctx.lineWidth = 0.03;
    ctx.beginPath();
    ctx.moveTo(0, -0.85);
    ctx.lineTo(0, 0.85);
    ctx.stroke();
    ctx.restore();
  }

  function buildPetalScene(canvas, opts) {
    opts = opts || {};
    const ctx = canvas.getContext('2d');
    let w = 0, h = 0, dpr = Math.min(window.devicePixelRatio || 1, 2);
    let petals = [];
    let rafId = null;
    let running = true;

    const density = opts.density || 0.9; // jumlah kelopak relatif terhadap luas kanvas
    const palette = themeColors();
    const colorSet = [hexToRgb(palette.gold), hexToRgb(palette.goldSoft), hexToRgb(palette.cream), hexToRgb(palette.blush)];

    function makePetal(randomY) {
      const size = 14 + Math.random() * 20; // diameter kira-kira dalam pixel
      return {
        x: Math.random() * w,
        y: randomY ? Math.random() * h : -20 - Math.random() * 80,
        size: size * (opts.scale || 1),
        speedY: (10 + Math.random() * 16) * (opts.speed || 1),
        swayAmp: 18 + Math.random() * 34,
        swayFreq: 0.4 + Math.random() * 0.6,
        swaySeed: Math.random() * Math.PI * 2,
        rotation: Math.random() * Math.PI * 2,
        rotSpeed: (Math.random() - 0.5) * 0.6,
        opacity: 0.4 + Math.random() * 0.45,
        color: colorSet[Math.floor(Math.random() * colorSet.length)],
      };
    }

    function resize() {
      w = canvas.clientWidth;
      h = canvas.clientHeight;
      canvas.width = w * dpr;
      canvas.height = h * dpr;
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

      const target = Math.max(14, Math.round((w * h) / 26000 * density));
      if (petals.length < target) {
        while (petals.length < target) petals.push(makePetal(true));
      } else {
        petals.length = target;
      }
    }

    function drawFrame(now) {
      ctx.clearRect(0, 0, w, h);
      for (const p of petals) {
        ctx.save();
        ctx.translate(p.x, p.y);
        ctx.rotate(p.rotation);
        drawPetal(ctx, p.size / 2, p.color, p.opacity);
        ctx.restore();
      }
    }

    let last = performance.now();
    function tick(now) {
      if (!running) return;
      const dt = Math.min((now - last) / 1000, 0.05);
      last = now;
      const t = now / 1000;

      for (const p of petals) {
        p.y += p.speedY * dt;
        p.rotation += p.rotSpeed * dt;
        const sway = Math.sin(t * p.swayFreq + p.swaySeed) * p.swayAmp * dt * 0.6;
        p.x += sway;

        if (p.y - p.size > h) {
          Object.assign(p, makePetal(false));
        }
        if (p.x < -40) p.x = w + 40;
        if (p.x > w + 40) p.x = -40;
      }

      drawFrame(now);
      rafId = requestAnimationFrame(tick);
    }

    resize();
    window.addEventListener('resize', resize);

    if (prefersReducedMotion) {
      // Tetap tampilkan kelopak secara statis, tanpa animasi bergerak
      drawFrame(performance.now());
    } else {
      rafId = requestAnimationFrame(tick);
    }

    document.addEventListener('visibilitychange', () => {
      running = !document.hidden && !prefersReducedMotion;
      if (running) {
        last = performance.now();
        rafId = requestAnimationFrame(tick);
      } else if (rafId) {
        cancelAnimationFrame(rafId);
      }
    });

    return {
      dispose() {
        running = false;
        if (rafId) cancelAnimationFrame(rafId);
        window.removeEventListener('resize', resize);
      }
    };
  }

  // Nama fungsi lama dipertahankan agar kompatibel bila dipanggil dari tempat lain.
  window.WeddingScenes = { buildRingScene: buildPetalScene, buildPetalScene: buildPetalScene };

  document.addEventListener('DOMContentLoaded', () => {
    const coverCanvas = document.getElementById('cover-canvas');
    const heroCanvas = document.getElementById('hero-canvas');
    if (coverCanvas) buildPetalScene(coverCanvas, { density: 0.8, speed: 0.9, scale: 1 });
    if (heroCanvas) buildPetalScene(heroCanvas, { density: 1, speed: 1, scale: 1.1 });
  });
})();