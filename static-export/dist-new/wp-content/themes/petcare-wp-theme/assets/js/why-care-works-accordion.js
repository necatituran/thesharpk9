/**
 * Why Our Care Works - Accordion Functionality
 * Handles expand/collapse of accordion items
 */

(function() {
  'use strict';

  // Wait for DOM to be ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAccordion);
  } else {
    initAccordion();
  }

  function initAccordion() {
    const accordionTriggers = document.querySelectorAll('.accordion-item__trigger');

    if (!accordionTriggers.length) return;

    accordionTriggers.forEach(trigger => {
      trigger.addEventListener('click', handleAccordionClick);
    });
  }

  function handleAccordionClick(event) {
    event.preventDefault();

    const trigger = event.currentTarget;
    const accordionItem = trigger.closest('.accordion-item');
    const isActive = accordionItem.classList.contains('is-active');

    // Optional: Close all other accordion items (for single-open behavior)
    // Comment out these lines if you want multiple items to be open at once
    const allItems = document.querySelectorAll('.accordion-item');
    allItems.forEach(item => {
      if (item !== accordionItem) {
        item.classList.remove('is-active');
        item.querySelector('.accordion-item__trigger').setAttribute('aria-expanded', 'false');
      }
    });

    // Toggle current item
    if (isActive) {
      accordionItem.classList.remove('is-active');
      trigger.setAttribute('aria-expanded', 'false');
    } else {
      accordionItem.classList.add('is-active');
      trigger.setAttribute('aria-expanded', 'true');
    }
  }
})();
