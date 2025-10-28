/**
 * Go to Top Button
 * Minimal scroll-to-top functionality
 */

(function() {
  'use strict';

  // Wait for DOM to be ready
  document.addEventListener('DOMContentLoaded', function() {
    const goToTopBtn = document.getElementById('goToTop');

    if (!goToTopBtn) return;

    // Show/hide button based on scroll position
    function toggleButtonVisibility() {
      // Show button after scrolling down 400px
      if (window.scrollY > 400) {
        goToTopBtn.classList.add('visible');
      } else {
        goToTopBtn.classList.remove('visible');
      }
    }

    // Smooth scroll to top
    function scrollToTop() {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    }

    // Event listeners
    window.addEventListener('scroll', toggleButtonVisibility, { passive: true });
    goToTopBtn.addEventListener('click', scrollToTop);

    // Initial check
    toggleButtonVisibility();
  });
})();
