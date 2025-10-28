/**
 * Reading Progress Bar
 *
 * Features:
 * - Tracks scroll progress within article content
 * - Updates progress bar width
 * - Emits analytics event at 90% completion
 */

(function() {
    'use strict';

    let has90EventFired = false;

    function initReadingProgress() {
        const progressBar = document.querySelector('.blog-post__progress-fill');
        const article = document.getElementById('blog-article');

        if (!progressBar || !article) return;

        // Update progress on scroll
        window.addEventListener('scroll', function() {
            updateProgress(progressBar, article);
        }, { passive: true });

        // Initial update
        updateProgress(progressBar, article);
    }

    /**
     * Calculate and update progress
     */
    function updateProgress(progressBar, article) {
        const articleTop = article.offsetTop;
        const articleHeight = article.offsetHeight;
        const viewportHeight = window.innerHeight;
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

        // Start point: when article top enters viewport
        const startPoint = articleTop - viewportHeight;

        // End point: when article bottom exits viewport
        const endPoint = articleTop + articleHeight;

        // Calculate progress (0-100%)
        const totalScrollable = endPoint - startPoint;
        const currentScroll = scrollTop - startPoint;
        let progress = (currentScroll / totalScrollable) * 100;

        // Clamp between 0-100
        progress = Math.max(0, Math.min(100, progress));

        // Update bar width
        progressBar.style.width = progress + '%';

        // Update ARIA attribute
        const progressBarContainer = progressBar.parentElement;
        if (progressBarContainer) {
            progressBarContainer.setAttribute('aria-valuenow', Math.round(progress));
        }

        // Fire 90% event once
        if (progress >= 90 && !has90EventFired) {
            has90EventFired = true;
            emitEvent('reading_progress_90', { progress: Math.round(progress) });
        }
    }

    /**
     * Emit custom event (for analytics)
     */
    function emitEvent(eventName, payload) {
        const event = new CustomEvent(eventName, {
            detail: payload
        });
        document.dispatchEvent(event);

        if (window.dataLayer) {
            window.dataLayer.push({
                event: eventName,
                ...payload
            });
        }
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initReadingProgress);
    } else {
        initReadingProgress();
    }

})();
