(function () {
  const navToggle = document.querySelector('[data-nav-toggle]');
  const nav = document.querySelector('[data-nav]');
  if (navToggle && nav) {
    navToggle.addEventListener('click', function () {
      const open = nav.hasAttribute('hidden');
      if (open) {
        nav.removeAttribute('hidden');
        navToggle.setAttribute('aria-expanded', 'true');
        navToggle.setAttribute('aria-label', 'Close menu');
      } else {
        nav.setAttribute('hidden', '');
        navToggle.setAttribute('aria-expanded', 'false');
        navToggle.setAttribute('aria-label', 'Open menu');
      }
    });
  }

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
