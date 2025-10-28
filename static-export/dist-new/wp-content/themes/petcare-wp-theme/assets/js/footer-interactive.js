/**
 * Footer Interactive Features
 * - Paw print trail on mouse movement
 * - Enhanced animations
 */

(function() {
    'use strict';

    // Configuration
    const config = {
        pawPrintInterval: 150, // ms between paw prints
        maxPawPrints: 15, // maximum paw prints on screen
        pawPrintLifetime: 2000 // ms before paw print fades out
    };

    let lastPawPrintTime = 0;
    const pawPrints = [];

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    function init() {
        const footer = document.querySelector('.site-footer');
        const pawTrailContainer = document.querySelector('.footer-paw-trail');

        if (!footer || !pawTrailContainer) {
            return;
        }

        // Add mouse move listener for paw prints
        footer.addEventListener('mousemove', handleMouseMove);

        // Add touch move listener for mobile
        footer.addEventListener('touchmove', handleTouchMove, { passive: true });

        // Cleanup old paw prints periodically
        setInterval(cleanupPawPrints, 1000);
    }

    function handleMouseMove(e) {
        createPawPrint(e.clientX, e.clientY, e.currentTarget);
    }

    function handleTouchMove(e) {
        if (e.touches.length > 0) {
            const touch = e.touches[0];
            createPawPrint(touch.clientX, touch.clientY, e.currentTarget);
        }
    }

    function createPawPrint(clientX, clientY, footer) {
        const now = Date.now();

        // Throttle paw print creation
        if (now - lastPawPrintTime < config.pawPrintInterval) {
            return;
        }

        lastPawPrintTime = now;

        // Limit number of paw prints
        if (pawPrints.length >= config.maxPawPrints) {
            const oldestPaw = pawPrints.shift();
            if (oldestPaw && oldestPaw.parentNode) {
                oldestPaw.parentNode.removeChild(oldestPaw);
            }
        }

        const pawTrailContainer = document.querySelector('.footer-paw-trail');
        if (!pawTrailContainer) return;

        // Get footer position
        const footerRect = footer.getBoundingClientRect();

        // Calculate position relative to footer
        const x = clientX - footerRect.left;
        const y = clientY - footerRect.top;

        // Create paw print element
        const pawPrint = document.createElement('div');
        pawPrint.className = 'paw-print';
        pawPrint.style.left = x + 'px';
        pawPrint.style.top = y + 'px';

        // Add random rotation for variety
        const rotation = Math.random() * 40 - 20; // -20 to 20 degrees
        pawPrint.style.transform = `rotate(${rotation}deg)`;

        // Append to container
        pawTrailContainer.appendChild(pawPrint);
        pawPrints.push(pawPrint);

        // Remove after lifetime
        setTimeout(() => {
            if (pawPrint && pawPrint.parentNode) {
                pawPrint.parentNode.removeChild(pawPrint);
                const index = pawPrints.indexOf(pawPrint);
                if (index > -1) {
                    pawPrints.splice(index, 1);
                }
            }
        }, config.pawPrintLifetime);
    }

    function cleanupPawPrints() {
        // Remove any orphaned paw prints
        pawPrints.forEach((paw, index) => {
            if (!paw.parentNode) {
                pawPrints.splice(index, 1);
            }
        });
    }

    // Enhanced scroll animations for footer cards
    function initScrollAnimations() {
        const cards = document.querySelectorAll('.footer-col, .footer-nav, .footer-cta-card');

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });

            cards.forEach((card, index) => {
                // Initial state
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                card.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`;

                observer.observe(card);
            });
        } else {
            // Fallback for browsers without IntersectionObserver
            cards.forEach(card => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            });
        }
    }

    // Initialize scroll animations
    initScrollAnimations();

    // Easter egg: Click on the rotating badge 5 times for a surprise
    let badgeClickCount = 0;
    const badge = document.querySelector('.footer-circle-badge');

    if (badge) {
        badge.style.cursor = 'pointer';
        badge.addEventListener('click', () => {
            badgeClickCount++;

            if (badgeClickCount === 5) {
                // Create burst of paw prints
                const footer = document.querySelector('.site-footer');
                const footerRect = footer.getBoundingClientRect();
                const centerX = footerRect.width / 2;
                const centerY = 100;

                for (let i = 0; i < 12; i++) {
                    const angle = (i / 12) * Math.PI * 2;
                    const distance = 100;
                    const x = centerX + Math.cos(angle) * distance;
                    const y = centerY + Math.sin(angle) * distance;

                    setTimeout(() => {
                        createPawPrint(x + footerRect.left, y + footerRect.top, footer);
                    }, i * 50);
                }

                badgeClickCount = 0;
            }
        });
    }

})();
