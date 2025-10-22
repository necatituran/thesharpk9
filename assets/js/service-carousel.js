/**
 * Service Preview Carousel - Momentum Scrolling
 * Features: Drag-to-scroll, navigation buttons, smooth momentum
 */

(function () {
  'use strict';

  class ServiceCarousel {
    constructor(element) {
      this.carousel = element;
      this.scrollContainer = this.carousel.querySelector('.service-carousel__scroll-container');
      this.track = this.carousel.querySelector('.service-carousel__track');
      this.navBtnLeft = this.carousel.querySelector('.service-carousel__nav--left .service-carousel__nav-btn');
      this.navBtnRight = this.carousel.querySelector('.service-carousel__nav--right .service-carousel__nav-btn');
      this.cards = Array.from(this.carousel.querySelectorAll('.service-card'));

      // Momentum scroll state
      this.isDragging = false;
      this.startX = 0;
      this.scrollLeft = 0;
      this.velocity = 0;
      this.lastX = 0;
      this.lastTime = Date.now();
      this.momentumID = null;

      console.log('ServiceCarousel initialized');
      console.log('Cards found:', this.cards.length);

      this.init();
    }

    init() {
      this.setupDragScroll();
      this.setupNavButtons();
      this.updateNavButtons();
    }

    // Drag-to-scroll with momentum
    setupDragScroll() {
      let isDragging = false;
      let startX;
      let scrollLeft;
      let lastX;
      let lastTime;
      let velocity = 0;

      // Mouse events
      this.scrollContainer.addEventListener('mousedown', (e) => {
        isDragging = true;
        startX = e.pageX - this.scrollContainer.offsetLeft;
        scrollLeft = this.scrollContainer.scrollLeft;
        lastX = e.pageX;
        lastTime = Date.now();
        velocity = 0;

        this.scrollContainer.style.cursor = 'grabbing';
        this.scrollContainer.style.scrollBehavior = 'auto';

        // Cancel any ongoing momentum
        if (this.momentumID) {
          cancelAnimationFrame(this.momentumID);
          this.momentumID = null;
        }
      });

      this.scrollContainer.addEventListener('mousemove', (e) => {
        if (!isDragging) return;
        e.preventDefault();

        const x = e.pageX - this.scrollContainer.offsetLeft;
        const walk = (x - startX) * 1.5; // Scroll speed multiplier
        this.scrollContainer.scrollLeft = scrollLeft - walk;

        // Calculate velocity for momentum
        const now = Date.now();
        const dt = now - lastTime;
        if (dt > 0) {
          velocity = (e.pageX - lastX) / dt;
        }
        lastX = e.pageX;
        lastTime = now;
      });

      this.scrollContainer.addEventListener('mouseup', () => {
        if (isDragging) {
          isDragging = false;
          this.scrollContainer.style.cursor = 'grab';
          this.scrollContainer.style.scrollBehavior = 'smooth';

          // Apply momentum
          this.applyMomentum(velocity);
        }
      });

      this.scrollContainer.addEventListener('mouseleave', () => {
        if (isDragging) {
          isDragging = false;
          this.scrollContainer.style.cursor = 'grab';
          this.scrollContainer.style.scrollBehavior = 'smooth';

          // Apply momentum
          this.applyMomentum(velocity);
        }
      });

      // Touch events (mobile)
      let touchStartX;
      let touchScrollLeft;
      let touchLastX;
      let touchLastTime;
      let touchVelocity = 0;

      this.scrollContainer.addEventListener('touchstart', (e) => {
        touchStartX = e.touches[0].pageX;
        touchScrollLeft = this.scrollContainer.scrollLeft;
        touchLastX = e.touches[0].pageX;
        touchLastTime = Date.now();
        touchVelocity = 0;
        this.scrollContainer.style.scrollBehavior = 'auto';

        if (this.momentumID) {
          cancelAnimationFrame(this.momentumID);
          this.momentumID = null;
        }
      }, { passive: true });

      this.scrollContainer.addEventListener('touchmove', (e) => {
        const x = e.touches[0].pageX;
        const walk = (x - touchStartX) * 1.2;
        this.scrollContainer.scrollLeft = touchScrollLeft - walk;

        const now = Date.now();
        const dt = now - touchLastTime;
        if (dt > 0) {
          touchVelocity = (x - touchLastX) / dt;
        }
        touchLastX = x;
        touchLastTime = now;
      }, { passive: true });

      this.scrollContainer.addEventListener('touchend', () => {
        this.scrollContainer.style.scrollBehavior = 'smooth';
        this.applyMomentum(touchVelocity);
      }, { passive: true });

      // Update nav buttons on scroll
      this.scrollContainer.addEventListener('scroll', () => {
        this.updateNavButtons();
      });
    }

    // Apply momentum scrolling after drag release
    applyMomentum(velocity) {
      const friction = 0.92; // Friction coefficient (higher = longer momentum)
      const minVelocity = 0.1; // Stop when velocity is very low

      const momentumScroll = () => {
        velocity *= friction;

        if (Math.abs(velocity) > minVelocity) {
          this.scrollContainer.scrollLeft -= velocity * 16; // 16ms frame time
          this.momentumID = requestAnimationFrame(momentumScroll);
        } else {
          this.momentumID = null;
        }
      };

      if (Math.abs(velocity) > minVelocity) {
        this.momentumID = requestAnimationFrame(momentumScroll);
      }
    }

    // Navigation buttons
    setupNavButtons() {
      if (this.navBtnLeft) {
        this.navBtnLeft.addEventListener('click', () => {
          this.scrollBy(-1);
        });
      }

      if (this.navBtnRight) {
        this.navBtnRight.addEventListener('click', () => {
          this.scrollBy(1);
        });
      }
    }

    // Scroll by one card width
    scrollBy(direction) {
      const cardWidth = this.cards[0]?.offsetWidth || 400;
      const gap = 40; // Gap between cards
      const scrollAmount = (cardWidth + gap) * direction;

      this.scrollContainer.scrollBy({
        left: scrollAmount,
        behavior: 'smooth'
      });
    }

    // Update navigation button states
    updateNavButtons() {
      if (!this.navBtnLeft || !this.navBtnRight) return;

      const scrollLeft = this.scrollContainer.scrollLeft;
      const maxScroll = this.scrollContainer.scrollWidth - this.scrollContainer.clientWidth;

      // Disable left button at start
      if (scrollLeft <= 10) {
        this.navBtnLeft.disabled = true;
      } else {
        this.navBtnLeft.disabled = false;
      }

      // Disable right button at end
      if (scrollLeft >= maxScroll - 10) {
        this.navBtnRight.disabled = true;
      } else {
        this.navBtnRight.disabled = false;
      }
    }
  }

  // Initialize on DOM ready
  function init() {
    const carouselElements = document.querySelectorAll('.service-carousel');
    if (!carouselElements.length) {
      console.warn('No service carousel elements found');
      return;
    }

    carouselElements.forEach(element => {
      new ServiceCarousel(element);
    });
  }

  // Run on DOM ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
