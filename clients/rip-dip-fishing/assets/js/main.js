(function () {
  const header = document.querySelector('[data-site-header]');
  const navToggle = document.querySelector('[data-nav-toggle]');
  const nav = document.querySelector('[data-nav]');
  const backdrop = document.querySelector('[data-nav-backdrop]');
  const navClose = document.querySelector('[data-nav-close]');
  let closing = false;

  function setOpen(open) {
    if (!navToggle || !nav) return;

    if (open) {
      closing = false;
      nav.hidden = false;
      if (backdrop) backdrop.hidden = false;
      // Next frame so the closed transform paints before sliding in
      requestAnimationFrame(function () {
        requestAnimationFrame(function () {
          nav.classList.add('is-open');
          if (backdrop) backdrop.classList.add('is-open');
        });
      });
      if (header) header.classList.add('is-nav-open');
      navToggle.setAttribute('aria-expanded', 'true');
      navToggle.setAttribute('aria-label', 'Close menu');
      document.documentElement.style.overflow = 'hidden';
    } else {
      closing = true;
      nav.classList.remove('is-open');
      if (backdrop) backdrop.classList.remove('is-open');
      if (header) header.classList.remove('is-nav-open');
      navToggle.setAttribute('aria-expanded', 'false');
      navToggle.setAttribute('aria-label', 'Open menu');
      document.documentElement.style.overflow = '';

      function finishClose() {
        if (!closing) return;
        closing = false;
        nav.hidden = true;
        if (backdrop) backdrop.hidden = true;
        nav.removeEventListener('transitionend', onEnd);
      }
      function onEnd(e) {
        if (e.target !== nav || e.propertyName !== 'transform') return;
        finishClose();
      }
      nav.addEventListener('transitionend', onEnd);
      window.setTimeout(finishClose, 350);
    }
  }

  if (navToggle && nav) {
    navToggle.addEventListener('click', function () {
      setOpen(nav.hidden || !nav.classList.contains('is-open'));
    });
  }
  if (navClose) {
    navClose.addEventListener('click', function () {
      setOpen(false);
    });
  }
  if (backdrop) {
    backdrop.addEventListener('click', function () {
      setOpen(false);
    });
  }
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && nav && !nav.hidden) {
      setOpen(false);
    }
  });

  const gallery = document.querySelector('[data-product-gallery]');
  if (gallery) {
    const stage = gallery.querySelector('[data-gallery-stage]');
    const thumbs = gallery.querySelectorAll('[data-gallery-thumb]');
    if (stage && thumbs.length) {
      thumbs.forEach(function (thumb) {
        thumb.addEventListener('click', function () {
          thumbs.forEach(function (t) {
            t.setAttribute('aria-current', 'false');
          });
          thumb.setAttribute('aria-current', 'true');

          const ready = thumb.getAttribute('data-ready') === '1';
          const type = thumb.getAttribute('data-type') || 'image';
          const src = thumb.getAttribute('data-src') || '';
          const label = thumb.getAttribute('data-label') || '';

          stage.innerHTML = '';
          if (ready && type === 'video' && src) {
            const video = document.createElement('video');
            video.src = src;
            video.controls = true;
            video.playsInline = true;
            video.setAttribute('data-gallery-media', '');
            stage.appendChild(video);
          } else if (ready && src) {
            const img = document.createElement('img');
            img.src = src;
            img.alt = label;
            img.width = 800;
            img.height = 800;
            img.setAttribute('data-gallery-media', '');
            stage.appendChild(img);
          } else {
            const ph = document.createElement('div');
            ph.className = 'gallery-placeholder';
            ph.setAttribute('data-gallery-media', '');
            ph.setAttribute('aria-label', label);
            stage.appendChild(ph);
          }
        });
      });
    }
  }
})();
