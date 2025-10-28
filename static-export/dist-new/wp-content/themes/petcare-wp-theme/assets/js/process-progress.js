/**
 * Process Section - Scroll-Based Progress Bar Animation
 * Fills the progress bar based on scroll position through the process section
 */

(function() {
  'use strict';

  // Wait for DOM to be ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initProcessProgress);
  } else {
    initProcessProgress();
  }

  function initProcessProgress() {
    const processSection = document.querySelector('.process');
    const progressBar = document.querySelector('.process__bar');
    const steps = document.querySelectorAll('.process__step');

    if (!processSection || !progressBar || !steps.length) {
      return;
    }

    // Throttle function to limit scroll event calls
    function throttle(func, limit) {
      let inThrottle;
      return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
          func.apply(context, args);
          inThrottle = true;
          setTimeout(() => inThrottle = false, limit);
        }
      };
    }

    // Update progress bar based on scroll position
    function updateProgress() {
      const sectionRect = processSection.getBoundingClientRect();
      const sectionTop = sectionRect.top;
      const sectionHeight = sectionRect.height;
      const windowHeight = window.innerHeight;

      // Calculate when section enters and leaves viewport
      const sectionStart = sectionTop + windowHeight * 0.2; // Start when 20% into view
      const sectionEnd = sectionTop - windowHeight * 0.8; // End when 80% through

      // Calculate progress (0 to 1)
      let progress = 0;
      if (sectionStart < windowHeight && sectionEnd < 0) {
        progress = 1 - (sectionStart / (sectionStart - sectionEnd));
        progress = Math.max(0, Math.min(1, progress)); // Clamp between 0 and 1
      } else if (sectionEnd >= 0) {
        progress = 0;
      } else {
        progress = 1;
      }

      // Apply smooth progress
      const progressPercent = progress * 100;
      progressBar.style.width = `${progressPercent}%`;

      // Activate steps based on progress
      steps.forEach((step, index) => {
        const stepThreshold = (index + 1) / steps.length;
        if (progress >= stepThreshold) {
          step.classList.add('is-active');
        } else {
          step.classList.remove('is-active');
        }
      });
    }

    // Create Intersection Observer for better performance
    const observerOptions = {
      root: null,
      rootMargin: '0px',
      threshold: [0, 0.1, 0.2, 0.3, 0.4, 0.5, 0.6, 0.7, 0.8, 0.9, 1.0]
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          // Section is visible, add scroll listener
          window.addEventListener('scroll', throttledUpdate);
          updateProgress(); // Initial update
        } else {
          // Section is not visible, remove scroll listener
          window.removeEventListener('scroll', throttledUpdate);
        }
      });
    }, observerOptions);

    // Throttled update function
    const throttledUpdate = throttle(updateProgress, 16); // ~60fps

    // Start observing the section
    observer.observe(processSection);

    // Initial update
    updateProgress();

    // Update on resize
    window.addEventListener('resize', throttle(updateProgress, 250));

    // Accessibility: Allow keyboard users to activate steps
    steps.forEach((step, index) => {
      step.setAttribute('tabindex', '0');
      step.setAttribute('role', 'button');
      step.setAttribute('aria-label', `Process step ${index + 1}`);

      step.addEventListener('click', () => {
        step.classList.toggle('is-active');
      });

      step.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          step.classList.toggle('is-active');
        }
      });
    });
  }
})();
