/**
 * Hero Interactive - 3D Video Card Tilt & Scroll Effects
 */

(function () {
  'use strict';

  class HeroInteractive {
    constructor(heroElement) {
      this.hero = heroElement;
      this.videoCard = this.hero.querySelector('.c-hero-interactive__video-card');

      console.log('HeroInteractive (3D Video Card) initialized');
      console.log('Video card:', this.videoCard ? 'found' : 'not found');

      if (!this.videoCard) {
        console.warn('Video card not found');
        return;
      }

      this.init();
    }

    init() {
      // Check for reduced motion preference
      const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (prefersReducedMotion) {
        console.log('Reduced motion enabled - using simplified effects');
        return;
      }

      this.setup3DTilt();
      this.setupScrollTilt();
    }

    // 3D tilt effect based on mouse position
    setup3DTilt() {
      let isHovering = false;

      this.videoCard.addEventListener('mouseenter', () => {
        isHovering = true;
      });

      this.videoCard.addEventListener('mouseleave', () => {
        isHovering = false;
        // Reset tilt smoothly
        this.videoCard.style.transform = 'rotateX(0deg) rotateY(0deg) scale(1)';
      });

      this.videoCard.addEventListener('mousemove', (e) => {
        if (!isHovering) return;

        const rect = this.videoCard.getBoundingClientRect();
        const centerX = rect.left + rect.width / 2;
        const centerY = rect.top + rect.height / 2;

        // Calculate rotation based on distance from center
        const deltaX = (e.clientX - centerX) / (rect.width / 2);
        const deltaY = (e.clientY - centerY) / (rect.height / 2);

        // Moderate tilt angles (max ±12 degrees)
        const rotateY = deltaX * 12;
        const rotateX = deltaY * -12;

        // Apply 3D transform
        this.videoCard.style.transform = `
          rotateX(${rotateX}deg)
          rotateY(${rotateY}deg)
          scale(1.02)
        `;
      });
    }

    // Scroll-based tilt animation
    setupScrollTilt() {
      let ticking = false;

      const handleScroll = () => {
        if (!ticking) {
          window.requestAnimationFrame(() => {
            const scrollY = window.scrollY;
            const heroHeight = this.hero.offsetHeight;
            const scrollPercent = Math.min(scrollY / heroHeight, 1);

            // Tilt card slightly on scroll (rotates right and down)
            const rotateY = scrollPercent * 8; // Max 8deg rotate right
            const rotateX = scrollPercent * 4; // Max 4deg tilt down

            // Only apply if not hovering
            if (!this.videoCard.matches(':hover')) {
              this.videoCard.style.transform = `
                rotateX(${rotateX}deg)
                rotateY(${rotateY}deg)
                scale(${1 - scrollPercent * 0.05})
              `;
            }

            ticking = false;
          });
          ticking = true;
        }
      };

      window.addEventListener('scroll', handleScroll, { passive: true });
      handleScroll(); // Run once on load
    }
  }

  // Initialize on DOM ready
  function init() {
    const heroElement = document.querySelector('.c-hero-interactive');
    if (!heroElement) {
      console.warn('Hero interactive element not found');
      return;
    }

    new HeroInteractive(heroElement);
  }

  // Run on DOM ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
