/**
 * Table of Contents (TOC) Generator
 *
 * Features:
 * - Auto-generate from H2/H3 headings
 * - Add anchor IDs to headings
 * - IntersectionObserver for active highlighting
 * - Smooth scroll (respects prefers-reduced-motion)
 * - Mobile accordion behavior
 */

(function() {
    'use strict';

    function initTOC() {
        const tocContainer = document.getElementById('blog-toc');
        const articleContent = document.querySelector('.blog-post__content');

        if (!tocContainer || !articleContent) return;

        // Find all H2 and H3 headings
        const headings = articleContent.querySelectorAll('h2, h3');

        if (headings.length === 0) {
            // No headings found, hide TOC
            tocContainer.closest('.blog-post__toc-wrapper').style.display = 'none';
            return;
        }

        // Generate TOC
        const tocHTML = generateTOCHTML(headings);
        tocContainer.innerHTML = tocHTML;

        // Add IDs to headings if missing
        addHeadingIDs(headings);

        // Attach click handlers
        attachClickHandlers(tocContainer);

        // Setup IntersectionObserver for active highlighting
        setupActiveObserver(headings);

        // Setup mobile accordion
        setupMobileAccordion(tocContainer);
    }

    /**
     * Generate TOC HTML from headings
     */
    function generateTOCHTML(headings) {
        let html = '<div class="blog-post__toc-title">';
        html += '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">';
        html += '<line x1="8" y1="6" x2="21" y2="6"></line>';
        html += '<line x1="8" y1="12" x2="21" y2="12"></line>';
        html += '<line x1="8" y1="18" x2="21" y2="18"></line>';
        html += '<line x1="3" y1="6" x2="3.01" y2="6"></line>';
        html += '<line x1="3" y1="12" x2="3.01" y2="12"></line>';
        html += '<line x1="3" y1="18" x2="3.01" y2="18"></line>';
        html += '</svg>';
        html += 'Table of Contents';
        html += '</div>';

        html += '<ul class="blog-post__toc-list">';

        headings.forEach(function(heading, index) {
            const level = heading.tagName.toLowerCase();
            const text = heading.textContent;
            const id = heading.id || generateSlug(text);

            const itemClass = 'blog-post__toc-item' + (level === 'h3' ? ' blog-post__toc-item--h3' : '');

            html += '<li class="' + itemClass + '">';
            html += '<a href="#' + id + '" class="blog-post__toc-link" data-heading-id="' + id + '">';
            html += text;
            html += '</a>';
            html += '</li>';
        });

        html += '</ul>';

        return html;
    }

    /**
     * Add IDs to headings if missing
     */
    function addHeadingIDs(headings) {
        headings.forEach(function(heading) {
            if (!heading.id) {
                heading.id = generateSlug(heading.textContent);
            }
        });
    }

    /**
     * Generate URL-friendly slug from text
     */
    function generateSlug(text) {
        return text
            .toLowerCase()
            .trim()
            .replace(/[^\w\s-]/g, '')
            .replace(/[\s_-]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    /**
     * Attach click handlers for smooth scroll
     */
    function attachClickHandlers(tocContainer) {
        const links = tocContainer.querySelectorAll('.blog-post__toc-link');
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        links.forEach(function(link) {
            link.addEventListener('click', function(e) {
                e.preventDefault();

                const targetId = this.getAttribute('href').substring(1);
                const targetElement = document.getElementById(targetId);

                if (targetElement) {
                    const headerOffset = 120; // Header height + padding
                    const elementPosition = targetElement.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                    if (prefersReducedMotion) {
                        window.scrollTo(0, offsetPosition);
                    } else {
                        window.scrollTo({
                            top: offsetPosition,
                            behavior: 'smooth'
                        });
                    }

                    // Emit analytics event
                    emitEvent('toc_jump', { heading: targetId });
                }
            });
        });
    }

    /**
     * Setup IntersectionObserver for active highlighting
     */
    function setupActiveObserver(headings) {
        const tocLinks = document.querySelectorAll('.blog-post__toc-link');

        const observerOptions = {
            root: null,
            rootMargin: '-40% 0px -40% 0px', // 40% from top/bottom = middle highlight
            threshold: 0
        };

        const observerCallback = function(entries) {
            entries.forEach(function(entry) {
                const id = entry.target.id;
                const link = document.querySelector('.blog-post__toc-link[data-heading-id="' + id + '"]');

                if (entry.isIntersecting) {
                    // Remove active from all links
                    tocLinks.forEach(function(l) {
                        l.classList.remove('is-active');
                    });

                    // Add active to current link
                    if (link) {
                        link.classList.add('is-active');
                    }
                }
            });
        };

        const observer = new IntersectionObserver(observerCallback, observerOptions);

        headings.forEach(function(heading) {
            observer.observe(heading);
        });
    }

    /**
     * Setup mobile accordion behavior
     */
    function setupMobileAccordion(tocContainer) {
        const title = tocContainer.querySelector('.blog-post__toc-title');

        if (!title) return;

        // Check if mobile
        const isMobile = window.innerWidth < 1024;

        if (isMobile) {
            title.addEventListener('click', function() {
                const parent = this.closest('.blog-post__toc');
                const isOpen = parent.classList.contains('is-open');

                if (isOpen) {
                    parent.classList.remove('is-open');
                    this.classList.remove('is-open');
                } else {
                    parent.classList.add('is-open');
                    this.classList.add('is-open');
                }
            });
        }

        // Re-check on resize
        window.addEventListener('resize', function() {
            const nowMobile = window.innerWidth < 1024;

            if (nowMobile && !isMobile) {
                // Just became mobile
                tocContainer.classList.remove('is-open');
                title.classList.remove('is-open');
            }
        });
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
        document.addEventListener('DOMContentLoaded', initTOC);
    } else {
        initTOC();
    }

})();
