/**
 * CTA Final Section - GSAP Animations
 * Floating 3D pet items and button wiggle/pulse effects
 */

(function() {
  'use strict';

  // Check if GSAP is available
  if (typeof gsap === 'undefined') {
    console.warn('GSAP not loaded - using CSS fallback animations');
    return;
  }

  // Wait for DOM to be ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCTAAnimations);
  } else {
    initCTAAnimations();
  }

  function initCTAAnimations() {
    // Floating 3D Pet Items Animation
    animateFloatingItems();

    // CTA Button Wiggle/Pulse Animations
    animateCTAButtons();
  }

  /**
   * Animate floating pet items (bones, balls, paw prints)
   * with 3D transforms and parallax effect
   */
  function animateFloatingItems() {
    const items = document.querySelectorAll('[data-float-item]');

    if (!items.length) return;

    items.forEach((item, index) => {
      // Initial fade in
      gsap.to(item, {
        opacity: 1,
        duration: 1,
        delay: index * 0.15,
        ease: 'power2.out'
      });

      // Continuous 3D floating animation
      const duration = 8 + (index * 1.5); // Varied durations
      const yOffset = 30 + (index * 10);
      const rotation = 360;

      gsap.to(item, {
        y: `-=${yOffset}`,
        rotationY: rotation,
        rotationZ: index % 2 === 0 ? 15 : -15,
        duration: duration,
        repeat: -1,
        yoyo: true,
        ease: 'sine.inOut',
        transformOrigin: 'center center',
        transformPerspective: 1000
      });

      // Add subtle horizontal sway
      gsap.to(item, {
        x: `+=${20 + (index * 5)}`,
        duration: duration * 0.6,
        repeat: -1,
        yoyo: true,
        ease: 'sine.inOut'
      });
    });

    // Parallax effect on mouse move (single event listener for all items)
    if (window.matchMedia('(min-width: 768px)').matches) {
      document.addEventListener('mousemove', (e) => {
        items.forEach((item, idx) => {
          const moveX = (e.clientX - window.innerWidth / 2) * (0.01 + idx * 0.005);
          const moveY = (e.clientY - window.innerHeight / 2) * (0.01 + idx * 0.005);

          gsap.to(item, {
            x: moveX,
            y: moveY,
            duration: 1.5,
            ease: 'power2.out',
            overwrite: 'auto'
          });
        });
      });
    }
  }

  /**
   * Animate CTA buttons with wiggle and pulse effects
   */
  function animateCTAButtons() {
    const primaryBtn = document.querySelector('.cta-final__btn--primary');
    const secondaryBtn = document.querySelector('.cta-final__btn--secondary');

    if (!primaryBtn && !secondaryBtn) return;

    // Primary button: Wiggle animation
    if (primaryBtn) {
      // Continuous subtle wiggle
      gsap.to(primaryBtn, {
        rotation: 2,
        duration: 0.3,
        repeat: -1,
        yoyo: true,
        ease: 'sine.inOut',
        repeatDelay: 2
      });

      // Pulse scale every few seconds
      gsap.to(primaryBtn, {
        scale: 1.05,
        duration: 0.6,
        repeat: -1,
        yoyo: true,
        ease: 'power1.inOut',
        repeatDelay: 3
      });

      // Enhanced hover wiggle
      primaryBtn.addEventListener('mouseenter', () => {
        gsap.to(primaryBtn, {
          rotation: 0,
          scale: 1.08,
          duration: 0.3,
          ease: 'back.out(1.7)',
          overwrite: true
        });

        // Wiggle the icon
        const icon = primaryBtn.querySelector('.cta-final__btn-icon');
        if (icon) {
          gsap.to(icon, {
            rotation: -10,
            scale: 1.2,
            duration: 0.2,
            yoyo: true,
            repeat: 3,
            ease: 'power2.inOut'
          });
        }
      });

      primaryBtn.addEventListener('mouseleave', () => {
        gsap.to(primaryBtn, {
          rotation: 0,
          scale: 1,
          duration: 0.4,
          ease: 'power2.out'
        });
      });
    }

    // Secondary button: Gentle pulse
    if (secondaryBtn) {
      // Subtle bounce every few seconds
      gsap.to(secondaryBtn, {
        y: -5,
        duration: 0.8,
        repeat: -1,
        yoyo: true,
        ease: 'power1.inOut',
        repeatDelay: 4
      });

      // Enhanced hover
      secondaryBtn.addEventListener('mouseenter', () => {
        gsap.to(secondaryBtn, {
          scale: 1.08,
          y: -8,
          duration: 0.3,
          ease: 'back.out(1.7)',
          overwrite: true
        });

        // Spin the icon
        const icon = secondaryBtn.querySelector('.cta-final__btn-icon');
        if (icon) {
          gsap.to(icon, {
            rotation: 360,
            duration: 0.6,
            ease: 'power2.inOut'
          });
        }
      });

      secondaryBtn.addEventListener('mouseleave', () => {
        gsap.to(secondaryBtn, {
          scale: 1,
          y: 0,
          duration: 0.4,
          ease: 'power2.out'
        });
      });
    }

    // Add click animation to both buttons
    [primaryBtn, secondaryBtn].forEach(btn => {
      if (!btn) return;

      btn.addEventListener('click', function(e) {
        // Quick pulse on click
        gsap.fromTo(this,
          { scale: 1 },
          {
            scale: 0.95,
            duration: 0.1,
            yoyo: true,
            repeat: 1,
            ease: 'power2.out'
          }
        );
      });
    });
  }

  // Pause animations when tab is not visible (performance optimization)
  document.addEventListener('visibilitychange', () => {
    if (document.hidden) {
      gsap.globalTimeline.pause();
    } else {
      gsap.globalTimeline.resume();
    }
  });

  // Respect reduced motion preferences
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    gsap.globalTimeline.timeScale(0.01); // Drastically slow down all animations
  }

})();
