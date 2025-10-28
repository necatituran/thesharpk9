/**
 * ============================================================================
 * BENTO GRID - Premium Animated Feature Cards
 * ============================================================================
 *
 * Handles all animations and interactions for the Bento Grid section
 * - Staggered card entrance animations (Intersection Observer)
 * - Number counter animation (count-up effect)
 * - Smooth hover state management
 * - Keyboard navigation support
 * - Reduced motion support
 *
 * Dependencies: None (pure vanilla JS with optional GSAP enhancement)
 * ============================================================================
 */

(function() {
    'use strict';

    // =========================================================================
    // CONFIGURATION
    // =========================================================================
    const CONFIG = {
        selectors: {
            section: '.bento-features',
            cards: '.bento-card',
            counter: '.bento-counter',
            counterValue: '.counter-value'
        },
        animation: {
            threshold: 0.15,
            rootMargin: '0px 0px -10% 0px',
            staggerDelay: 150 // milliseconds between each card animation
        },
        counter: {
            duration: 2000, // milliseconds for count-up
            easing: 'easeOutCubic'
        }
    };

    // =========================================================================
    // UTILITY FUNCTIONS
    // =========================================================================

    /**
     * Check if user prefers reduced motion
     */
    function prefersReducedMotion() {
        return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    }

    /**
     * Easing function for smooth animations
     */
    const easings = {
        easeOutCubic: t => 1 - Math.pow(1 - t, 3),
        easeInOutCubic: t => t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2
    };

    /**
     * Animate a number from start to end
     */
    function animateCounter(element, start, end, duration, easingFunc) {
        if (prefersReducedMotion()) {
            element.textContent = end;
            return;
        }

        const startTime = performance.now();
        const range = end - start;

        function update(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const easedProgress = easingFunc(progress);
            const current = Math.round(start + (range * easedProgress));

            element.textContent = current;

            if (progress < 1) {
                requestAnimationFrame(update);
            }
        }

        requestAnimationFrame(update);
    }

    // =========================================================================
    // INTERSECTION OBSERVER - Staggered Card Animations
    // =========================================================================

    /**
     * Initialize card entrance animations using Intersection Observer
     */
    function initCardAnimations() {
        const cards = document.querySelectorAll(CONFIG.selectors.cards);

        if (!cards.length) return;

        // If reduced motion, show all cards immediately
        if (prefersReducedMotion()) {
            cards.forEach(card => {
                card.style.opacity = '1';
                card.style.transform = 'none';
            });
            return;
        }

        // Create intersection observer
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    // Get the delay class or calculate delay
                    const card = entry.target;
                    const delayMatch = card.className.match(/bento-card--delay-(\d+)/);
                    const delayIndex = delayMatch ? parseInt(delayMatch[1]) : index + 1;
                    const delay = delayIndex * CONFIG.animation.staggerDelay;

                    // Animate card in after delay
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                        card.style.transition = 'opacity 0.8s cubic-bezier(0.4, 0, 0.2, 1), transform 0.8s cubic-bezier(0.4, 0, 0.2, 1)';
                    }, delay);

                    // Stop observing once animated
                    observer.unobserve(card);
                }
            });
        }, {
            threshold: CONFIG.animation.threshold,
            rootMargin: CONFIG.animation.rootMargin
        });

        // Observe all cards
        cards.forEach(card => observer.observe(card));
    }

    // =========================================================================
    // COUNTER ANIMATION - Number Count-Up Effect
    // =========================================================================

    /**
     * Initialize counter animations
     */
    function initCounterAnimations() {
        const counters = document.querySelectorAll(CONFIG.selectors.counter);

        if (!counters.length) return;

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    const valueElement = counter.querySelector(CONFIG.selectors.counterValue);

                    if (valueElement) {
                        const targetValue = parseInt(counter.dataset.countUp || valueElement.textContent);

                        animateCounter(
                            valueElement,
                            0,
                            targetValue,
                            CONFIG.counter.duration,
                            easings[CONFIG.counter.easing]
                        );
                    }

                    // Stop observing once animated
                    observer.unobserve(counter);
                }
            });
        }, {
            threshold: 0.5
        });

        counters.forEach(counter => observer.observe(counter));
    }

    // =========================================================================
    // KEYBOARD NAVIGATION - Accessibility Support
    // =========================================================================

    /**
     * Handle keyboard interactions for card navigation
     */
    function initKeyboardNavigation() {
        const cards = document.querySelectorAll(CONFIG.selectors.cards);

        cards.forEach(card => {
            card.addEventListener('keydown', (e) => {
                // Enter or Space key triggers click on card
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();

                    // Find and trigger the CTA link inside the card
                    const cta = card.querySelector('.bento-card__cta');
                    if (cta) {
                        cta.click();
                    }
                }

                // Arrow key navigation between cards
                if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
                    e.preventDefault();
                    const nextCard = card.nextElementSibling;
                    if (nextCard && nextCard.classList.contains('bento-card')) {
                        nextCard.focus();
                    }
                }

                if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
                    e.preventDefault();
                    const prevCard = card.previousElementSibling;
                    if (prevCard && prevCard.classList.contains('bento-card')) {
                        prevCard.focus();
                    }
                }
            });
        });
    }

    // =========================================================================
    // HOVER EFFECTS - Enhanced Interactions
    // =========================================================================

    /**
     * Add smooth hover effect enhancements
     */
    function initHoverEffects() {
        const cards = document.querySelectorAll(CONFIG.selectors.cards);

        if (prefersReducedMotion()) return;

        cards.forEach(card => {
            // Add tilt effect based on mouse position
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                const centerX = rect.width / 2;
                const centerY = rect.height / 2;

                const rotateX = ((y - centerY) / centerY) * -5; // Max 5deg rotation
                const rotateY = ((x - centerX) / centerX) * 5;

                card.style.transform = `
                    translateY(-12px)
                    scale(1.02)
                    perspective(1000px)
                    rotateX(${rotateX}deg)
                    rotateY(${rotateY}deg)
                `;
            });

            // Reset transform on mouse leave
            card.addEventListener('mouseleave', () => {
                card.style.transform = '';
            });
        });
    }

    // =========================================================================
    // PERFORMANCE - Optimize Animations
    // =========================================================================

    /**
     * Pause animations when section is not visible (performance optimization)
     */
    function initPerformanceOptimization() {
        const section = document.querySelector(CONFIG.selectors.section);
        if (!section) return;

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                const cards = section.querySelectorAll(CONFIG.selectors.cards);

                if (entry.isIntersecting) {
                    // Resume animations
                    cards.forEach(card => {
                        card.style.animationPlayState = 'running';
                    });
                } else {
                    // Pause animations when not in view
                    cards.forEach(card => {
                        card.style.animationPlayState = 'paused';
                    });
                }
            });
        }, {
            threshold: 0
        });

        observer.observe(section);
    }

    // =========================================================================
    // ANALYTICS - Track User Interactions (Optional)
    // =========================================================================

    /**
     * Track card interactions for analytics
     */
    function initAnalytics() {
        const cards = document.querySelectorAll(CONFIG.selectors.cards);

        cards.forEach((card, index) => {
            card.addEventListener('click', () => {
                // Send analytics event if analytics library is available
                if (window.gtag) {
                    window.gtag('event', 'bento_card_click', {
                        'card_index': index + 1,
                        'card_title': card.querySelector('.bento-card__title')?.textContent || 'Unknown'
                    });
                }

                // Or use other analytics platforms
                if (window.plausible) {
                    window.plausible('Bento Card Click', {
                        props: {
                            card: card.querySelector('.bento-card__title')?.textContent || 'Unknown'
                        }
                    });
                }
            });
        });
    }

    // =========================================================================
    // INITIALIZATION
    // =========================================================================

    /**
     * Initialize all Bento Grid functionality
     */
    function init() {
        // Wait for DOM to be ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
            return;
        }

        // Check if Bento Grid section exists on page
        const section = document.querySelector(CONFIG.selectors.section);
        if (!section) return;

        console.log('🎨 Initializing Bento Grid animations...');

        // Initialize all features
        initCardAnimations();
        initCounterAnimations();
        initKeyboardNavigation();
        initHoverEffects();
        initPerformanceOptimization();
        initAnalytics();

        console.log('✅ Bento Grid initialized successfully');
    }

    // Start initialization
    init();

    // =========================================================================
    // GSAP ENHANCEMENT (Optional - if GSAP is available)
    // =========================================================================

    /**
     * Enhanced animations using GSAP if available
     */
    function initGSAPAnimations() {
        // Check if GSAP is loaded
        if (typeof gsap === 'undefined') return;

        console.log('🚀 GSAP detected - Using enhanced animations');

        const cards = document.querySelectorAll(CONFIG.selectors.cards);

        // ScrollTrigger for staggered entrance
        if (gsap.utils && gsap.utils.toArray) {
            gsap.from(gsap.utils.toArray(CONFIG.selectors.cards), {
                scrollTrigger: {
                    trigger: CONFIG.selectors.section,
                    start: 'top 80%',
                    toggleActions: 'play none none none'
                },
                y: 60,
                opacity: 0,
                duration: 0.8,
                stagger: 0.15,
                ease: 'power3.out'
            });
        }

        // Animate icons with floating effect
        const icons = document.querySelectorAll('.bento-card__icon');
        icons.forEach(icon => {
            gsap.to(icon, {
                y: -8,
                duration: 3,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut'
            });
        });
    }

    // Try to initialize GSAP enhancements after a short delay
    setTimeout(initGSAPAnimations, 100);

})();
