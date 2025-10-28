/**
 * Our Services Page - Interactive Features
 * Handles FAQ accordion, tilt effects, and animations
 */

document.addEventListener('DOMContentLoaded', function() {

  // ============================================
  // FAQ ACCORDION
  // ============================================

  const faqItems = document.querySelectorAll('.faq-item');

  faqItems.forEach(item => {
    const trigger = item.querySelector('.faq-item__trigger');
    const answer = item.querySelector('.faq-item__answer');

    if (trigger && answer) {
      trigger.addEventListener('click', () => {
        const isExpanded = trigger.getAttribute('aria-expanded') === 'true';

        // Close all other FAQ items
        faqItems.forEach(otherItem => {
          const otherTrigger = otherItem.querySelector('.faq-item__trigger');
          const otherAnswer = otherItem.querySelector('.faq-item__answer');

          if (otherItem !== item) {
            otherTrigger.setAttribute('aria-expanded', 'false');
            otherAnswer.style.maxHeight = '0';
          }
        });

        // Toggle current item
        if (isExpanded) {
          trigger.setAttribute('aria-expanded', 'false');
          answer.style.maxHeight = '0';
        } else {
          trigger.setAttribute('aria-expanded', 'true');
          answer.style.maxHeight = answer.scrollHeight + 'px';
        }
      });
    }
  });

  // ============================================
  // TILT EFFECT (Vanilla Tilt)
  // ============================================

  const initTilt = () => {
    const tiltElements = document.querySelectorAll('[data-tilt]');

    tiltElements.forEach(element => {
      // Add will-change and transition for smooth tilt
      element.style.willChange = 'transform';
      element.style.transition = 'transform 0.15s ease-out';

      element.addEventListener('mouseenter', handleMouseEnter);
      element.addEventListener('mousemove', handleTilt);
      element.addEventListener('mouseleave', resetTilt);
    });

    function handleMouseEnter() {
      this.style.transition = 'transform 0.1s ease-out';
    }

    function handleTilt(e) {
      const rect = this.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;

      const centerX = rect.width / 2;
      const centerY = rect.height / 2;

      const rotateX = ((y - centerY) / centerY) * -3; // Reduced to 3deg for smoother feel
      const rotateY = ((x - centerX) / centerX) * 3;

      this.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.01, 1.01, 1.01)`;
    }

    function resetTilt() {
      this.style.transition = 'transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1)';
      this.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)';
    }
  };

  initTilt();

  // ============================================
  // FLOATING PARTICLES ANIMATION
  // ============================================

  const floatingItems = document.querySelectorAll('[data-float-item]');

  floatingItems.forEach((item, index) => {
    // Random animation duration between 3-6 seconds
    const duration = 3 + Math.random() * 3;
    // Random delay
    const delay = Math.random() * 2;
    // Random Y movement
    const yMovement = 20 + Math.random() * 40;

    item.style.animation = `float ${duration}s ease-in-out ${delay}s infinite`;
    item.style.setProperty('--float-y', `${yMovement}px`);
  });

  // ============================================
  // SCROLL ANIMATIONS
  // ============================================

  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      }
    });
  }, observerOptions);

  // Observe all animated sections
  const animatedSections = document.querySelectorAll('.service-category-card, .before-after-item, .trust-proof__review-card, .trust-proof__stat');

  animatedSections.forEach(section => {
    section.style.opacity = '0';
    section.style.transform = 'translateY(30px)';
    section.style.transition = 'opacity 0.6s ease, transform 0.6s ease';

    observer.observe(section);
  });

  // Add is-visible class styles
  const style = document.createElement('style');
  style.textContent = `
    .is-visible {
      opacity: 1 !important;
      transform: translateY(0) !important;
    }
  `;
  document.head.appendChild(style);

  // ============================================
  // SMOOTH SCROLL FOR ANCHOR LINKS
  // ============================================

  const anchorLinks = document.querySelectorAll('a[href^="#"]');

  anchorLinks.forEach(link => {
    link.addEventListener('click', function(e) {
      const href = this.getAttribute('href');

      // Skip if it's just "#"
      if (href === '#') return;

      const target = document.querySelector(href);

      if (target) {
        e.preventDefault();
        const headerOffset = 100;
        const elementPosition = target.getBoundingClientRect().top;
        const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

        window.scrollTo({
          top: offsetPosition,
          behavior: 'smooth'
        });
      }
    });
  });

});

// ============================================
// FLOATING ANIMATION KEYFRAMES
// ============================================

const floatStyle = document.createElement('style');
floatStyle.textContent = `
  @keyframes float {
    0%, 100% {
      transform: translateY(0) rotate(0deg);
    }
    50% {
      transform: translateY(var(--float-y, -30px)) rotate(5deg);
    }
  }
`;
document.head.appendChild(floatStyle);
