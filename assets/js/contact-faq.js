(function() {
  'use strict';

  document.addEventListener('DOMContentLoaded', function() {
    const faqItems = document.querySelectorAll('.faq-item');

    if (!faqItems.length) return;

    faqItems.forEach(function(item) {
      const trigger = item.querySelector('.faq-item__trigger');
      const content = item.querySelector('.faq-item__content');

      if (!trigger || !content) return;

      // Set initial state
      content.style.maxHeight = '0';
      content.style.overflow = 'hidden';
      content.style.transition = 'max-height 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.3s ease';
      content.style.opacity = '0';

      trigger.addEventListener('click', function() {
        const isExpanded = trigger.getAttribute('aria-expanded') === 'true';

        // Close all other items
        faqItems.forEach(function(otherItem) {
          if (otherItem !== item) {
            const otherTrigger = otherItem.querySelector('.faq-item__trigger');
            const otherContent = otherItem.querySelector('.faq-item__content');

            otherTrigger.setAttribute('aria-expanded', 'false');
            otherItem.classList.remove('is-open');
            otherContent.style.maxHeight = '0';
            otherContent.style.opacity = '0';
          }
        });

        // Toggle current item
        if (isExpanded) {
          trigger.setAttribute('aria-expanded', 'false');
          item.classList.remove('is-open');
          content.style.maxHeight = '0';
          content.style.opacity = '0';
        } else {
          trigger.setAttribute('aria-expanded', 'true');
          item.classList.add('is-open');
          content.style.maxHeight = content.scrollHeight + 'px';
          content.style.opacity = '1';
        }
      });
    });

    // Smooth scroll for hero CTA
    const heroCTA = document.querySelector('.contact-page__hero-cta');
    if (heroCTA) {
      heroCTA.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector('#contact-form');
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    }
  });
})();
