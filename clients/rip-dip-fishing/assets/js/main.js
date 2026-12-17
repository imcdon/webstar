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

  // Smart back link: return to previous Rip Dip page when available, else follow Home href.
  const backLink = document.querySelector('[data-back-link]');
  if (backLink) {
    backLink.addEventListener('click', function (e) {
      if (!document.referrer || window.history.length <= 1) return;
      try {
        const ref = new URL(document.referrer);
        const cur = new URL(window.location.href);
        const baseAttr = backLink.getAttribute('data-site-base') || '/';
        const baseUrl = new URL(baseAttr, window.location.origin);
        const basePath = baseUrl.pathname.endsWith('/') ? baseUrl.pathname : baseUrl.pathname + '/';
        const refPath = ref.pathname.endsWith('/') ? ref.pathname : ref.pathname + '/';
        const sameOrigin = ref.origin === cur.origin;
        const withinRipDip = refPath === basePath || ref.pathname.startsWith(basePath);
        const differentPage = (ref.pathname + ref.search) !== (cur.pathname + cur.search);
        if (sameOrigin && withinRipDip && differentPage) {
          e.preventDefault();
          window.history.back();
        }
      } catch (_) {}
    });
  }

  // Product color charts: keep one chart open at a time and reflect active color on its chart summary.
  const colorChartsRoot = document.querySelector('[data-color-charts]');
  if (colorChartsRoot) {
    const charts = Array.from(colorChartsRoot.querySelectorAll('details[data-color-chart]'));

    function syncChartSummaries(selectedValue) {
      charts.forEach(function (chart) {
        const hit = selectedValue
          ? Array.from(chart.querySelectorAll('[data-option-name]')).find(function (b) {
              return b.getAttribute('data-option-value') === selectedValue;
            })
          : null;
        chart.classList.toggle('has-selected', !!hit);
        const activeEl = chart.querySelector('[data-chart-active]');
        if (activeEl) activeEl.textContent = hit ? selectedValue : '';
      });
    }

    charts.forEach(function (chart) {
      chart.addEventListener('toggle', function () {
        if (!chart.open) return;
        charts.forEach(function (other) {
          if (other !== chart && other.open) other.open = false;
        });
      });
    });

    colorChartsRoot.addEventListener('click', function (e) {
      const btn = e.target.closest('[data-option-name]');
      if (!btn || !colorChartsRoot.contains(btn)) return;
      const val = btn.getAttribute('data-option-value') || '';
      syncChartSummaries(val);
    });
  }

  // Product share button: Web Share API with clipboard fallback.
  const shareBtn = document.querySelector('[data-share-product]');
  if (shareBtn) {
    let shareTimer = null;
    const labelEl = shareBtn.querySelector('[data-share-label]');
    const defaultLabel = labelEl ? labelEl.textContent : 'Share';

    function flashLabel(msg) {
      if (!labelEl) return;
      labelEl.textContent = msg;
      if (shareTimer) window.clearTimeout(shareTimer);
      shareTimer = window.setTimeout(function () {
        labelEl.textContent = defaultLabel;
      }, 2200);
    }

    shareBtn.addEventListener('click', async function () {
      const shareUrl = window.location.href || shareBtn.getAttribute('data-share-url') || '';
      const shareTitle = shareBtn.getAttribute('data-share-title') || document.title;

      if (navigator.share) {
        try {
          await navigator.share({ title: shareTitle, url: shareUrl });
          return;
        } catch (err) {
          if (err && err.name === 'AbortError') return;
        }
      }

      try {
        if (navigator.clipboard && navigator.clipboard.writeText) {
          await navigator.clipboard.writeText(shareUrl);
          flashLabel('Link copied');
          return;
        }
      } catch (_) {}

      try {
        const tmp = document.createElement('textarea');
        tmp.value = shareUrl;
        tmp.setAttribute('readonly', '');
        tmp.style.position = 'fixed';
        tmp.style.opacity = '0';
        document.body.appendChild(tmp);
        tmp.select();
        document.execCommand('copy');
        document.body.removeChild(tmp);
        flashLabel('Link copied');
      } catch (_) {
        flashLabel('Copy URL');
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
