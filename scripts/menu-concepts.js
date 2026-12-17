(function () {
    'use strict';

    var demos = Array.prototype.slice.call(document.querySelectorAll('[data-menu-demo]'));
    if (!demos.length) {
        return;
    }

    var statusEl = document.getElementById('menu-demo-status');
    var liveHeader = document.querySelector('.site-header');
    var activeDemo = null;
    var scrollLockActive = false;

    function getTrigger(demo) {
        return demo.querySelector('[data-demo-trigger]');
    }

    function getPanel(demo) {
        return demo.querySelector('[data-demo-panel]');
    }

    function isVeil(demo) {
        return demo.getAttribute('data-menu-slug') === 'veil';
    }

    function setScrollLock(locked) {
        if (locked === scrollLockActive) {
            return;
        }
        scrollLockActive = locked;
        if (locked) {
            var scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
            if (scrollbarWidth > 0) {
                document.body.style.paddingRight = scrollbarWidth + 'px';
            }
            document.body.classList.add('menu-demo-scroll-lock');
        } else {
            document.body.classList.remove('menu-demo-scroll-lock');
            document.body.style.paddingRight = '';
        }
    }

    function syncVeilTop(demo) {
        var header = demo.querySelector('[data-demo-header]');
        if (!header) {
            return;
        }
        var rect = header.getBoundingClientRect();
        var topPx = Math.max(0, Math.round(rect.bottom));
        demo.style.setProperty('--menu-demo-veil-top', topPx + 'px');
    }

    function positionVeilHeaderIfNeeded(demo) {
        var header = demo.querySelector('[data-demo-header]');
        if (!header) {
            return;
        }
        var liveBottom = liveHeader ? Math.max(0, liveHeader.getBoundingClientRect().bottom) : 0;
        var rect = header.getBoundingClientRect();
        if (rect.top < liveBottom - 1 || rect.top > liveBottom + 24) {
            var targetY = Math.max(0, window.scrollY + rect.top - liveBottom);
            try {
                window.scrollTo({ top: targetY, behavior: 'instant' });
            } catch (err) {
                window.scrollTo(0, targetY);
            }
        }
        syncVeilTop(demo);
    }

    function setDemoState(demo, open) {
        var trigger = getTrigger(demo);
        var panel = getPanel(demo);
        if (!trigger || !panel) {
            return;
        }

        if (open) {
            if (isVeil(demo)) {
                positionVeilHeaderIfNeeded(demo);
            }
            demo.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            var closeLabel = trigger.getAttribute('data-close-label');
            if (closeLabel) {
                trigger.setAttribute('aria-label', closeLabel);
            }
            panel.inert = false;
            panel.removeAttribute('inert');
            activeDemo = demo;
            if (isVeil(demo)) {
                setScrollLock(true);
                window.requestAnimationFrame(function () {
                    if (activeDemo === demo) {
                        syncVeilTop(demo);
                    }
                });
            }
        } else {
            demo.classList.remove('is-open');
            trigger.setAttribute('aria-expanded', 'false');
            var openLabel = trigger.getAttribute('data-open-label');
            if (openLabel) {
                trigger.setAttribute('aria-label', openLabel);
            }
            panel.inert = true;
            panel.setAttribute('inert', '');
            if (activeDemo === demo) {
                activeDemo = null;
            }
            if (isVeil(demo)) {
                setScrollLock(false);
            }
        }
    }

    function closeAll(restoreFocus) {
        if (!activeDemo) {
            return;
        }
        var previouslyOpen = activeDemo;
        setDemoState(previouslyOpen, false);
        if (restoreFocus) {
            var trigger = getTrigger(previouslyOpen);
            if (trigger) {
                trigger.focus();
            }
        }
    }

    function openDemo(demo) {
        if (activeDemo && activeDemo !== demo) {
            setDemoState(activeDemo, false);
        }
        setDemoState(demo, true);
    }

    demos.forEach(function (demo) {
        var trigger = getTrigger(demo);
        var panel = getPanel(demo);
        if (!trigger || !panel) {
            return;
        }

        // Ensure inert is synced on initial load
        panel.inert = true;

        trigger.addEventListener('click', function () {
            if (activeDemo === demo) {
                setDemoState(demo, false);
            } else {
                openDemo(demo);
            }
        });

        panel.addEventListener('click', function (event) {
            var link = event.target.closest('[data-demo-link]');
            if (link) {
                event.preventDefault();
                var label = link.getAttribute('data-demo-link') || '';
                var concept = link.getAttribute('data-demo-concept') || '';
                closeAll(true);
                if (statusEl && label) {
                    statusEl.textContent = 'Preview link clicked: ' + label + (concept ? ' (' + concept + ')' : '');
                }
                return;
            }

            // For Full veil, clicking the dimmed scrim outside the link column closes it
            if (isVeil(demo) && !event.target.closest('.menu-demo__veil-nav')) {
                closeAll(true);
            }
        });
    });

    // Click outside active demo closes it (capture phase catches controls calling stopPropagation)
    document.addEventListener('click', function (event) {
        if (!activeDemo) {
            return;
        }
        var trigger = getTrigger(activeDemo);
        var panel = getPanel(activeDemo);
        if ((trigger && trigger.contains(event.target)) || (panel && panel.contains(event.target))) {
            return;
        }
        closeAll(false);
    }, true);

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && activeDemo) {
            event.preventDefault();
            closeAll(true);
        }
    });

    window.addEventListener('resize', function () {
        if (activeDemo && isVeil(activeDemo)) {
            syncVeilTop(activeDemo);
        }
    });
})();
