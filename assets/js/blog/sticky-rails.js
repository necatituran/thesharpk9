/**
 * Sticky Rails - Manages sticky behavior for left/right sidebars
 *
 * Features:
 * - Sticky positioning with header offset
 * - Bottom sentinel detection to pause sticky
 * - Smooth transitions
 */

(function() {
    'use strict';

    function initStickyRails() {
        const leftRail = document.querySelector('.blog-post__rail--left');
        const rightRail = document.querySelector('.blog-post__rail--right');
        const sentinel = document.querySelector('[data-sentinel]');

        if (!leftRail && !rightRail) return;
        if (!sentinel) return;

        // IntersectionObserver for bottom sentinel
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0
        };

        const observerCallback = function(entries) {
            entries.forEach(function(entry) {
                const isIntersecting = entry.isIntersecting;

                if (leftRail) {
                    if (isIntersecting) {
                        leftRail.classList.add('sticky--paused');
                    } else {
                        leftRail.classList.remove('sticky--paused');
                    }
                }

                if (rightRail) {
                    if (isIntersecting) {
                        rightRail.classList.add('sticky--paused');
                    } else {
                        rightRail.classList.remove('sticky--paused');
                    }
                }
            });
        };

        const observer = new IntersectionObserver(observerCallback, observerOptions);
        observer.observe(sentinel);

        // Cleanup on page unload
        window.addEventListener('beforeunload', function() {
            observer.disconnect();
        });
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initStickyRails);
    } else {
        initStickyRails();
    }

})();
