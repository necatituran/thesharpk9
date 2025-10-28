/**
 * Share Rail - Social engagement actions
 *
 * Features:
 * - Like/Save/Share functionality
 * - Copy link with tooltip
 * - Web Share API with fallback
 * - Analytics events
 * - Debounced actions
 */

(function() {
    'use strict';

    let debounceTimer = null;

    function initShareRail() {
        // Get post data from main element
        const mainEl = document.querySelector('.blog-post');
        if (!mainEl) return;

        const slug = mainEl.dataset.slug;
        const title = mainEl.dataset.title;
        const url = mainEl.dataset.url;

        if (!slug || !window.SeededMetrics) return;

        // Initialize metrics and display
        const metrics = window.SeededMetrics.getMetrics(slug);
        updateAllCounts(metrics);

        // Set initial states
        if (metrics.userLiked) {
            toggleButtonState('like', true);
        }
        if (metrics.userSaved) {
            toggleButtonState('save', true);
        }

        // Attach event listeners
        attachDesktopListeners(slug, title, url);
        attachMobileListeners(slug, title, url);
    }

    /**
     * Update all metric displays
     */
    function updateAllCounts(metrics) {
        // Views
        updateCount('views', metrics.views);

        // Likes
        updateCount('likes', metrics.likes);
        updateCount('likes-mobile', metrics.likes);

        // Shares
        updateCount('shares', metrics.shares);
    }

    /**
     * Update specific counter display
     */
    function updateCount(type, value) {
        const elements = document.querySelectorAll('[data-count="' + type + '"]');
        const formatted = window.SeededMetrics.formatCount(value);

        elements.forEach(function(el) {
            el.textContent = formatted;
        });
    }

    /**
     * Toggle button active state
     */
    function toggleButtonState(action, isActive) {
        const buttons = document.querySelectorAll('[data-action="' + action + '"], [data-action="' + action + '-mobile"]');

        buttons.forEach(function(btn) {
            if (isActive) {
                btn.classList.add('is-active');
            } else {
                btn.classList.remove('is-active');
            }
        });
    }

    /**
     * Attach desktop rail listeners
     */
    function attachDesktopListeners(slug, title, url) {
        // Like button
        const likeBtn = document.querySelector('[data-action="like"]');
        if (likeBtn) {
            likeBtn.addEventListener('click', function() {
                handleLike(slug);
            });
        }

        // Save button
        const saveBtn = document.querySelector('[data-action="save"]');
        if (saveBtn) {
            saveBtn.addEventListener('click', function() {
                handleSave(slug);
            });
        }

        // Share button
        const shareBtn = document.querySelector('[data-action="share"]');
        if (shareBtn) {
            shareBtn.addEventListener('click', function() {
                handleShare(slug, title, url);
            });
        }

        // Copy link button
        const copyBtn = document.querySelector('[data-action="copy"]');
        if (copyBtn) {
            copyBtn.addEventListener('click', function() {
                handleCopyLink(url);
            });
        }
    }

    /**
     * Attach mobile dock listeners
     */
    function attachMobileListeners(slug, title, url) {
        // Like button (mobile)
        const likeBtnMobile = document.querySelector('[data-action="like-mobile"]');
        if (likeBtnMobile) {
            likeBtnMobile.addEventListener('click', function() {
                handleLike(slug);
            });
        }

        // Save button (mobile)
        const saveBtnMobile = document.querySelector('[data-action="save-mobile"]');
        if (saveBtnMobile) {
            saveBtnMobile.addEventListener('click', function() {
                handleSave(slug);
            });
        }

        // Share button (mobile)
        const shareBtnMobile = document.querySelector('[data-action="share-mobile"]');
        if (shareBtnMobile) {
            shareBtnMobile.addEventListener('click', function() {
                handleShare(slug, title, url);
            });
        }
    }

    /**
     * Handle like action
     */
    function handleLike(slug) {
        // Debounce to prevent rapid clicks
        if (debounceTimer) return;

        const metrics = window.SeededMetrics.increment(slug, 'likes');
        updateCount('likes', metrics.likes);
        updateCount('likes-mobile', metrics.likes);
        toggleButtonState('like', metrics.userLiked);

        // Emit analytics event
        emitEvent('like_click', { liked: metrics.userLiked });

        debounceTimer = setTimeout(function() {
            debounceTimer = null;
        }, 500);
    }

    /**
     * Handle save action
     */
    function handleSave(slug) {
        const metrics = window.SeededMetrics.toggleSaved(slug);
        toggleButtonState('save', metrics.userSaved);

        // Emit analytics event
        emitEvent('save_click', { saved: metrics.userSaved });
    }

    /**
     * Handle share action
     */
    function handleShare(slug, title, url) {
        // Increment share count
        const metrics = window.SeededMetrics.increment(slug, 'shares');
        updateCount('shares', metrics.shares);

        // Try Web Share API first
        if (navigator.share) {
            navigator.share({
                title: title,
                url: url
            }).then(function() {
                emitEvent('share_click', { method: 'native' });
            }).catch(function(err) {
                console.log('Share canceled:', err);
            });
        } else {
            // Fallback: copy link
            handleCopyLink(url);
            emitEvent('share_click', { method: 'fallback' });
        }
    }

    /**
     * Handle copy link action
     */
    function handleCopyLink(url) {
        if (!navigator.clipboard) {
            // Fallback for older browsers
            copyToClipboardFallback(url);
        } else {
            navigator.clipboard.writeText(url).then(function() {
                showCopyTooltip();
            }).catch(function(err) {
                console.error('Failed to copy:', err);
            });
        }

        emitEvent('copy_link_click', { url: url });
    }

    /**
     * Fallback copy method
     */
    function copyToClipboardFallback(text) {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
        showCopyTooltip();
    }

    /**
     * Show copy success tooltip
     */
    function showCopyTooltip() {
        const tooltip = document.querySelector('.social-rail__tooltip');
        if (!tooltip) return;

        tooltip.hidden = false;
        tooltip.classList.add('is-visible');

        setTimeout(function() {
            tooltip.classList.remove('is-visible');
            setTimeout(function() {
                tooltip.hidden = true;
            }, 200);
        }, 2000);
    }

    /**
     * Emit custom event (for analytics)
     */
    function emitEvent(eventName, payload) {
        // Custom event
        const event = new CustomEvent(eventName, {
            detail: payload
        });
        document.dispatchEvent(event);

        // Google Analytics / GTM
        if (window.dataLayer) {
            window.dataLayer.push({
                event: eventName,
                ...payload
            });
        }
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initShareRail);
    } else {
        initShareRail();
    }

})();
