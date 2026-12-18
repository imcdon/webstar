(function () {
    var header = document.querySelector('.site-header');
    var toggle = document.querySelector('.site-header__menu-toggle');
    var nav = document.getElementById('site-nav');

    if (!header || !toggle) {
        return;
    }

    if (nav) {
        nav.inert = !header.classList.contains('site-header--nav-open');
    }

    function setMenuOpen(open) {
        header.classList.toggle('site-header--nav-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        if (nav) {
            nav.inert = !open;
            if (open) {
                nav.removeAttribute('inert');
            } else {
                nav.setAttribute('inert', '');
            }
        }
    }

    function closeMenu() {
        setMenuOpen(false);
    }

    toggle.addEventListener('click', function (event) {
        event.stopPropagation();
        setMenuOpen(!header.classList.contains('site-header--nav-open'));
    });

    if (nav) {
        nav.addEventListener('click', function (event) {
            if (event.target.closest('a')) {
                closeMenu();
            }
        });
    }

    document.addEventListener('click', function (event) {
        if (!header.classList.contains('site-header--nav-open')) {
            return;
        }
        if (header.contains(event.target)) {
            return;
        }
        closeMenu();
    });

    window.addEventListener('resize', closeMenu);

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && header.classList.contains('site-header--nav-open')) {
            closeMenu();
            toggle.focus();
        }
    });
})();

(function () {
    var carousel = document.querySelector('.home-carousel');
    if (!carousel) {
        return;
    }

    var slides = carousel.querySelectorAll('.home-carousel__slide');
    var prevButton = carousel.querySelector('.home-carousel__arrow--prev');
    var nextButton = carousel.querySelector('.home-carousel__arrow--next');
    var counter = carousel.querySelector('.home-carousel__counter');

    if (!slides.length || !prevButton || !nextButton || !counter) {
        return;
    }

    var currentIndex = 0;

    function render() {
        slides.forEach(function (slide, index) {
            slide.classList.toggle('is-active', index === currentIndex);
        });
        counter.textContent = (currentIndex + 1) + ' / ' + slides.length;
    }

    function goTo(index) {
        if (index < 0) {
            currentIndex = slides.length - 1;
        } else if (index >= slides.length) {
            currentIndex = 0;
        } else {
            currentIndex = index;
        }
        render();
    }

    prevButton.addEventListener('click', function () {
        goTo(currentIndex - 1);
    });

    nextButton.addEventListener('click', function () {
        goTo(currentIndex + 1);
    });

    carousel.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            goTo(currentIndex - 1);
        } else if (event.key === 'ArrowRight') {
            event.preventDefault();
            goTo(currentIndex + 1);
        }
    });

    render();
})();

(function () {
    var carousel = document.querySelector('[data-read-more-carousel]');
    if (!carousel) {
        return;
    }

    var viewport = carousel.querySelector('[data-read-more-viewport]');
    var track = carousel.querySelector('[data-read-more-track]');
    var prevButton = carousel.querySelector('[data-read-more-prev]');
    var nextButton = carousel.querySelector('[data-read-more-next]');

    if (!viewport || !track || !prevButton || !nextButton) {
        return;
    }

    var panels = track.querySelectorAll('.home-read-more__panel');
    if (!panels.length) {
        return;
    }

    var index = 0;
    var resizeTimer;

    function visibleCount() {
        var styles = getComputedStyle(carousel);
        var n = parseInt(styles.getPropertyValue('--read-more-visible'), 10);
        return Number.isFinite(n) && n > 0 ? n : 1;
    }

    function maxIndex() {
        return Math.max(0, panels.length - visibleCount());
    }

    function stepWidth() {
        var panel = panels[0];
        var gap = parseFloat(getComputedStyle(track).gap) || 0;
        return panel.getBoundingClientRect().width + gap;
    }

    function clampIndex() {
        index = Math.max(0, Math.min(index, maxIndex()));
    }

    function update() {
        clampIndex();
        track.style.transform = 'translate3d(' + (-index * stepWidth()) + 'px, 0, 0)';
        prevButton.disabled = index <= 0;
        nextButton.disabled = index >= maxIndex();
    }

    prevButton.addEventListener('click', function () {
        index -= 1;
        update();
    });

    nextButton.addEventListener('click', function () {
        index += 1;
        update();
    });

    viewport.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            index -= 1;
            update();
        } else if (event.key === 'ArrowRight') {
            event.preventDefault();
            index += 1;
            update();
        }
    });

    window.addEventListener('resize', function () {
        window.clearTimeout(resizeTimer);
        resizeTimer = window.setTimeout(update, 120);
    });

    update();
})();

(function () {
    window.dataLayer = window.dataLayer || [];

    function pushEvent(name, params) {
        window.dataLayer.push(Object.assign({ event: name }, params || {}));
        if (typeof window.gtag === 'function') {
            window.gtag('event', name, params || {});
        }
    }

    document.querySelectorAll('a[href^="tel:"]').forEach(function (link) {
        link.addEventListener('click', function () {
            pushEvent('phone_click', { link_url: link.getAttribute('href') || '' });
        });
    });

    document.querySelectorAll('form').forEach(function (form) {
        form.addEventListener('submit', function () {
            var id = form.getAttribute('id') || '';
            var action = form.getAttribute('action') || '';
            if (id.indexOf('intake') !== -1 || action.indexOf('process-package-intake') !== -1) {
                pushEvent('intake_submit', { form_id: id });
            } else if (action.indexOf('process-contact') !== -1) {
                pushEvent('contact_submit', { form_id: id });
            }
        });
    });

    document.querySelectorAll('a[href*="intake"], a.home-section__btn--primary').forEach(function (link) {
        if (link.getAttribute('href') && link.getAttribute('href').indexOf('intake') !== -1) {
            link.addEventListener('click', function () {
                pushEvent('intake_cta_click', { link_url: link.href });
            });
        }
    });
})();
