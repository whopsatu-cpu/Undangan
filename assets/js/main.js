document.addEventListener('DOMContentLoaded', function () {
  /* ---------- Buka Undangan (cover) ---------- */
  const cover = document.getElementById('cover');
  const openBtn = document.getElementById('btn-open-invitation');
  const bgMusic = document.getElementById('bg-music');

  if (openBtn && cover) {
    openBtn.addEventListener('click', function () {
      cover.classList.add('opened');
      document.body.style.overflow = 'auto';
      if (bgMusic && bgMusic.getAttribute('src')) {
        bgMusic.play().then(() => {
          document.getElementById('music-toggle')?.classList.add('spinning');
        }).catch(() => {});
      }
      setTimeout(() => { cover.style.display = 'none'; }, 1100);
    });
  } else if (cover) {
    // Tidak ada tombol/konten -> jangan mengunci scroll
    document.body.style.overflow = 'auto';
  }

  /* ---------- Countdown ---------- */
  const countdownEl = document.getElementById('countdown');
  if (countdownEl) {
    const target = new Date(countdownEl.dataset.target).getTime();
    const dEl = countdownEl.querySelector('.d-day');
    const hEl = countdownEl.querySelector('.d-hour');
    const mEl = countdownEl.querySelector('.d-min');
    const sEl = countdownEl.querySelector('.d-sec');

    function tick() {
      const now = Date.now();
      let diff = Math.max(0, target - now);
      const day = Math.floor(diff / 86400000); diff -= day * 86400000;
      const hour = Math.floor(diff / 3600000); diff -= hour * 3600000;
      const min = Math.floor(diff / 60000); diff -= min * 60000;
      const sec = Math.floor(diff / 1000);
      if (dEl) dEl.textContent = day;
      if (hEl) hEl.textContent = String(hour).padStart(2, '0');
      if (mEl) mEl.textContent = String(min).padStart(2, '0');
      if (sEl) sEl.textContent = String(sec).padStart(2, '0');
    }
    tick();
    setInterval(tick, 1000);
  }

  /* ---------- Scroll reveal ---------- */
  const revealEls = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && revealEls.length) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('in-view');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });
    revealEls.forEach((el) => io.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add('in-view'));
  }

  /* ---------- Gallery Lightbox ---------- */
  const lightbox = document.getElementById('lightbox');
  const lbImg = lightbox ? lightbox.querySelector('img') : null;
  const galleryLinks = Array.from(document.querySelectorAll('.gallery-grid a'));
  let lbIndex = 0;

  function openLightbox(i) {
    lbIndex = i;
    lbImg.setAttribute('src', galleryLinks[i].getAttribute('href'));
    lightbox.classList.add('active');
  }
  galleryLinks.forEach((a, i) => {
    a.addEventListener('click', (e) => { e.preventDefault(); openLightbox(i); });
  });
  document.querySelector('.lb-close')?.addEventListener('click', () => lightbox.classList.remove('active'));
  document.querySelector('.lb-prev')?.addEventListener('click', () => openLightbox((lbIndex - 1 + galleryLinks.length) % galleryLinks.length));
  document.querySelector('.lb-next')?.addEventListener('click', () => openLightbox((lbIndex + 1) % galleryLinks.length));
  lightbox?.addEventListener('click', (e) => { if (e.target === lightbox) lightbox.classList.remove('active'); });
  document.addEventListener('keydown', (e) => {
    if (!lightbox || !lightbox.classList.contains('active')) return;
    if (e.key === 'Escape') lightbox.classList.remove('active');
    if (e.key === 'ArrowRight') openLightbox((lbIndex + 1) % galleryLinks.length);
    if (e.key === 'ArrowLeft') openLightbox((lbIndex - 1 + galleryLinks.length) % galleryLinks.length);
  });

  /* ---------- Musik toggle ---------- */
  const musicBtn = document.getElementById('music-toggle');
  if (musicBtn && bgMusic) {
    musicBtn.addEventListener('click', () => {
      if (bgMusic.paused) {
        bgMusic.play().then(() => musicBtn.classList.add('spinning')).catch(() => {});
      } else {
        bgMusic.pause();
        musicBtn.classList.remove('spinning');
      }
    });
  }

  /* ---------- Copy nomor rekening ---------- */
  document.querySelectorAll('.btn-copy').forEach((btn) => {
    btn.addEventListener('click', () => {
      const text = btn.dataset.copy || '';
      navigator.clipboard.writeText(text).then(() => {
        const original = btn.textContent;
        btn.textContent = 'Tersalin!';
        setTimeout(() => { btn.textContent = original; }, 1800);
      });
    });
  });

  /* ---------- RSVP form (AJAX) ---------- */
  const rsvpForm = document.getElementById('rsvp-form');
  if (rsvpForm) {
    rsvpForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const msgEl = document.getElementById('rsvp-msg');
      const formData = new FormData(rsvpForm);
      const submitBtn = rsvpForm.querySelector('.btn-submit');
      submitBtn.disabled = true;
      submitBtn.textContent = 'Mengirim...';

      fetch('rsvp_submit.php', { method: 'POST', body: formData })
        .then((r) => r.json())
        .then((data) => {
          msgEl.textContent = data.message;
          msgEl.className = 'form-msg ' + (data.success ? 'ok' : 'err');
          if (data.success) {
            rsvpForm.reset();
            if (data.wish_html) {
              const list = document.getElementById('wishes-list');
              if (list) list.insertAdjacentHTML('afterbegin', data.wish_html);
            }
          }
        })
        .catch(() => {
          msgEl.textContent = 'Terjadi kesalahan jaringan. Silakan coba lagi.';
          msgEl.className = 'form-msg err';
        })
        .finally(() => {
          submitBtn.disabled = false;
          submitBtn.textContent = 'Kirim';
        });
    });
  }

  /* ---------- Isi nama tamu dari parameter ?to= ---------- */
  const params = new URLSearchParams(window.location.search);
  const to = params.get('to');
  if (to) {
    document.querySelectorAll('.guest-name').forEach((el) => { el.textContent = decodeURIComponent(to.replace(/\+/g, ' ')); });
    const nameInput = document.getElementById('rsvp-name');
    if (nameInput && !nameInput.value) nameInput.value = decodeURIComponent(to.replace(/\+/g, ' '));
  }
});
