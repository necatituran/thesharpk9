/**
 * Global tilt & gradient helper for any card with a data-tilt attribute.
 * Provides the subtle 3D hover response used in the Sharp Difference section
 * and reuses it for other card layouts (e.g. Premium Value cards).
 */

(function () {
  'use strict';

  function throttle(fn, limit) {
    let inThrottle = false;
    return function throttled(...args) {
      if (!inThrottle) {
        fn.apply(this, args);
        inThrottle = true;
        setTimeout(() => {
          inThrottle = false;
        }, limit);
      }
    };
  }

  function clamp(value, min, max) {
    return Math.min(Math.max(value, min), max);
  }

  function setupMouseGradient(card) {
    const handleMouseMove = throttle((event) => {
      const rect = card.getBoundingClientRect();
      const x = ((event.clientX - rect.left) / rect.width) * 100;
      const y = ((event.clientY - rect.top) / rect.height) * 100;

      card.style.setProperty('--mouse-x', `${x}%`);
      card.style.setProperty('--mouse-y', `${y}%`);
    }, 16);

    card.addEventListener('mousemove', handleMouseMove);

    card.addEventListener('mouseleave', () => {
      card.style.setProperty('--mouse-x', '50%');
      card.style.setProperty('--mouse-y', '50%');
    });
  }

  function setupTilt(card) {
    const perspective = parseInt(card.dataset.tiltPerspective || '1000', 10);
    const maxTilt = parseFloat(card.dataset.tiltMax || '8');
    const hoverTransform = card.dataset.tiltHover || 'scale(1.02)';
    const restTransform = card.dataset.tiltRest || '';

    const applyRestTransform = () => {
      if (restTransform) {
        card.style.transform = `perspective(${perspective}px) ${restTransform}`;
      } else {
        card.style.removeProperty('transform');
      }
    };

    const applyTiltTransform = (rotateX, rotateY) => {
      const transforms = [`perspective(${perspective}px)`];

      if (hoverTransform) {
        transforms.push(hoverTransform);
      }

      transforms.push(`rotateX(${rotateX}deg)`, `rotateY(${rotateY}deg)`);

      card.style.transform = transforms.join(' ');
    };

    let isHovering = false;

    card.addEventListener('mouseenter', () => {
      isHovering = true;
      applyTiltTransform(0, 0);
    });

    card.addEventListener('mouseleave', () => {
      isHovering = false;
      applyRestTransform();
    });

    card.addEventListener('mousemove', throttle((event) => {
      if (!isHovering) {
        return;
      }

      const rect = card.getBoundingClientRect();
      const centerX = rect.left + rect.width / 2;
      const centerY = rect.top + rect.height / 2;

      const deltaX = (event.clientX - centerX) / (rect.width / 2);
      const deltaY = (event.clientY - centerY) / (rect.height / 2);

      const rotateY = clamp(deltaX * maxTilt, -maxTilt, maxTilt);
      const rotateX = clamp(deltaY * -maxTilt, -maxTilt, maxTilt);

      applyTiltTransform(rotateX, rotateY);
    }, 16));

    applyRestTransform();
  }

  function enhanceCard(card) {
    if (!card) {
      return;
    }

    card.style.transformStyle = 'preserve-3d';
    const currentWillChange = card.style.willChange || '';
    if (!currentWillChange.includes('transform')) {
      card.style.willChange = currentWillChange
        ? `${currentWillChange}, transform`
        : 'transform';
    }

    setupMouseGradient(card);
    setupTilt(card);
  }

  function init() {
    const cards = Array.from(document.querySelectorAll('[data-tilt]'));
    if (!cards.length) {
      return;
    }

    const reduceMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');

    cards.forEach((card) => {
      const respectReducedMotion = card.dataset.tiltRespectReduced === 'true';

      if (reduceMotionQuery.matches && respectReducedMotion) {
        card.style.removeProperty('transform');
        card.style.setProperty('--mouse-x', '50%');
        card.style.setProperty('--mouse-y', '50%');
        return;
      }

      enhanceCard(card);
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
