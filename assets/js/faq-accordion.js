/**
 * FAQ Accordion with Dynamic Visual Switching
 * Handles expand/collapse interactions and image switching
 */

(function() {
  'use strict';

  // Wait for DOM to be ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initFAQAccordion);
  } else {
    initFAQAccordion();
  }

  function initFAQAccordion() {
    const faqTriggers = document.querySelectorAll('[data-faq-trigger]');
    const visualItems = document.querySelectorAll('[data-faq-visual]');

    if (!faqTriggers.length) return;

    faqTriggers.forEach(trigger => {
      trigger.addEventListener('click', handleFAQClick);
    });

    // Ensure default image is shown initially (all FAQs closed)
    showDefaultVisual();
  }

  function handleFAQClick(e) {
    const trigger = e.currentTarget;
    const answer = trigger.nextElementSibling;
    const faqItem = trigger.closest('[data-faq-item]');
    const isExpanded = trigger.getAttribute('aria-expanded') === 'true';

    if (!answer || !faqItem) return;

    const allTriggers = document.querySelectorAll('[data-faq-trigger]');

    if (isExpanded) {
      // Collapse current item
      trigger.setAttribute('aria-expanded', 'false');
      answer.style.maxHeight = '0';
      answer.style.opacity = '0';

      // Show default visual when all are closed
      showDefaultVisual();

    } else {
      // Close all other items first (only one open at a time)
      allTriggers.forEach(otherTrigger => {
        if (otherTrigger !== trigger) {
          const otherAnswer = otherTrigger.nextElementSibling;
          otherTrigger.setAttribute('aria-expanded', 'false');
          if (otherAnswer) {
            otherAnswer.style.maxHeight = '0';
            otherAnswer.style.opacity = '0';
          }
        }
      });

      // Expand current item
      trigger.setAttribute('aria-expanded', 'true');
      answer.style.maxHeight = answer.scrollHeight + 'px';
      answer.style.opacity = '1';

      // Switch to corresponding visual
      const imageKey = faqItem.getAttribute('data-faq-image');
      if (imageKey) {
        switchVisual(imageKey);
      }
    }
  }

  function showDefaultVisual() {
    switchVisual('default');
  }

  function switchVisual(imageKey) {
    const visualItems = document.querySelectorAll('[data-faq-visual]');

    visualItems.forEach(item => {
      const itemKey = item.getAttribute('data-faq-visual');

      if (itemKey === imageKey) {
        // Show this visual
        item.classList.add('active');
      } else {
        // Hide other visuals
        item.classList.remove('active');
      }
    });
  }

})();
