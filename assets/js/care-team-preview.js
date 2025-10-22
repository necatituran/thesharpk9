/**
 * Care Team Preview - Interactive Hover Effects
 *
 * Features:
 * - Professional portrait hover with vignette
 * - Credential badges appear on hover
 * - CTA button appears on interaction
 * - Smooth animations and transitions
 */

(function () {
  'use strict';

  /**
   * Initialize Care Team Preview interactions
   */
  function initCareTeamPreview() {
    const teamCards = document.querySelectorAll('.team-member-card');

    if (!teamCards.length) {
      return;
    }

    teamCards.forEach((card) => {
      // Add accessibility attributes
      card.setAttribute('role', 'article');
      card.setAttribute('tabindex', '0');

      // Track hover state
      let isHovered = false;

      // Mouse enter event
      card.addEventListener('mouseenter', () => {
        isHovered = true;
        handleCardInteraction(card, true);
      });

      // Mouse leave event
      card.addEventListener('mouseleave', () => {
        isHovered = false;
        handleCardInteraction(card, false);
      });

      // Keyboard focus event
      card.addEventListener('focus', () => {
        handleCardInteraction(card, true);
      });

      // Keyboard blur event
      card.addEventListener('blur', () => {
        handleCardInteraction(card, false);
      });

      // Touch events for mobile
      card.addEventListener('touchstart', (e) => {
        // Prevent default to avoid double-tap zoom
        if (isHovered) {
          return;
        }
        isHovered = true;
        handleCardInteraction(card, true);
      });

      // Click event for mobile - navigate to CTA
      card.addEventListener('click', (e) => {
        // If clicking the CTA button, let it work normally
        if (e.target.closest('.team-member-card__cta')) {
          return;
        }

        // On mobile, first click shows the credentials, second click navigates
        if (window.innerWidth <= 768) {
          if (!isHovered) {
            e.preventDefault();
            isHovered = true;
            handleCardInteraction(card, true);
          } else {
            // Navigate to contact form
            const ctaLink = card.querySelector('.team-member-card__cta');
            if (ctaLink) {
              window.location.href = ctaLink.href;
            }
          }
        }
      });
    });

    // Handle touch outside to close
    document.addEventListener('touchstart', (e) => {
      if (!e.target.closest('.team-member-card')) {
        teamCards.forEach((card) => {
          handleCardInteraction(card, false);
        });
      }
    });
  }

  /**
   * Handle card interaction state
   * @param {HTMLElement} card - The team member card element
   * @param {boolean} isActive - Whether the card is active/hovered
   */
  function handleCardInteraction(card, isActive) {
    const credentials = card.querySelector('.team-member-card__credentials');
    const cta = card.querySelector('.team-member-card__cta');
    const image = card.querySelector('.team-member-card__image');

    if (isActive) {
      card.classList.add('is-active');

      // Animate credentials
      if (credentials) {
        animateCredentials(credentials, true);
      }

      // Animate CTA
      if (cta) {
        animateCTA(cta, true);
      }

      // Subtle image zoom
      if (image) {
        image.style.transform = 'scale(1.05)';
      }
    } else {
      card.classList.remove('is-active');

      // Reverse animations
      if (credentials) {
        animateCredentials(credentials, false);
      }

      if (cta) {
        animateCTA(cta, false);
      }

      if (image) {
        image.style.transform = 'scale(1)';
      }
    }
  }

  /**
   * Animate credential badges
   * @param {HTMLElement} credentials - The credentials container
   * @param {boolean} show - Whether to show or hide
   */
  function animateCredentials(credentials, show) {
    const badges = credentials.querySelectorAll('.credential-badge');

    if (show) {
      credentials.style.opacity = '1';

      badges.forEach((badge, index) => {
        setTimeout(() => {
          badge.style.animation = 'floatIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) forwards';
        }, index * 100);
      });
    } else {
      credentials.style.opacity = '0';

      badges.forEach((badge) => {
        badge.style.animation = 'none';
      });
    }
  }

  /**
   * Animate CTA button
   * @param {HTMLElement} cta - The CTA button element
   * @param {boolean} show - Whether to show or hide
   */
  function animateCTA(cta, show) {
    if (show) {
      cta.style.opacity = '1';
      cta.style.transform = 'translateY(0)';
    } else {
      cta.style.opacity = '0';
      cta.style.transform = 'translateY(10px)';
    }
  }

  /**
   * Add smooth scroll to CTA links
   */
  function initSmoothScroll() {
    const ctaLinks = document.querySelectorAll('.team-member-card__cta[href^="#"]');

    ctaLinks.forEach((link) => {
      link.addEventListener('click', (e) => {
        const targetId = link.getAttribute('href');

        if (targetId === '#contact') {
          e.preventDefault();

          const contactSection = document.querySelector('#contact');

          if (contactSection) {
            contactSection.scrollIntoView({
              behavior: 'smooth',
              block: 'start'
            });
          }
        }
      });
    });
  }

  /**
   * Track analytics for team member interactions
   * @param {string} teamMember - The team member name
   */
  function trackTeamMemberClick(teamMember) {
    // Google Analytics tracking (if available)
    if (typeof gtag !== 'undefined') {
      gtag('event', 'team_member_click', {
        team_member: teamMember,
        event_category: 'engagement',
        event_label: 'Care Team Preview'
      });
    }

    // Facebook Pixel tracking (if available)
    if (typeof fbq !== 'undefined') {
      fbq('trackCustom', 'TeamMemberClick', {
        teamMember: teamMember
      });
    }

    console.log('Team member interaction:', teamMember);
  }

  /**
   * Initialize on DOM ready
   */
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
      initCareTeamPreview();
      initSmoothScroll();
    });
  } else {
    initCareTeamPreview();
    initSmoothScroll();
  }

})();
