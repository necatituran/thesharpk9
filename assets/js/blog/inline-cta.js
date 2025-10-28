/**
 * Inline CTA Modal
 *
 * Features:
 * - Open/close modal functionality
 * - Form validation
 * - Analytics events
 * - Keyboard accessibility (ESC to close)
 */

(function() {
    'use strict';

    function initInlineCTA() {
        const modal = document.getElementById('cta-modal');
        const trigger = document.querySelector('[data-cta-trigger]');
        const closeButtons = document.querySelectorAll('[data-modal-close]');
        const form = document.querySelector('[data-cta-form]');

        if (!modal || !trigger) return;

        // Open modal
        trigger.addEventListener('click', function() {
            openModal(modal);
        });

        // Close modal
        closeButtons.forEach(function(btn) {
            btn.addEventListener('click', function() {
                closeModal(modal);
            });
        });

        // Close on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !modal.hidden) {
                closeModal(modal);
            }
        });

        // Form submission
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                handleFormSubmit(form, modal);
            });
        }
    }

    /**
     * Open modal
     */
    function openModal(modal) {
        modal.hidden = false;
        document.body.style.overflow = 'hidden';

        // Focus first input
        setTimeout(function() {
            const firstInput = modal.querySelector('input, textarea');
            if (firstInput) {
                firstInput.focus();
            }
        }, 100);

        emitEvent('inline_cta_open', {});
    }

    /**
     * Close modal
     */
    function closeModal(modal) {
        modal.hidden = true;
        document.body.style.overflow = '';

        emitEvent('inline_cta_close', {});
    }

    /**
     * Handle form submission
     */
    function handleFormSubmit(form, modal) {
        // Basic validation
        const nameInput = form.querySelector('[name="name"]');
        const emailInput = form.querySelector('[name="email"]');

        if (!nameInput || !nameInput.value.trim()) {
            alert('Please enter your name');
            nameInput.focus();
            return;
        }

        if (!emailInput || !emailInput.value.trim()) {
            alert('Please enter your email');
            emailInput.focus();
            return;
        }

        // Email validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(emailInput.value)) {
            alert('Please enter a valid email address');
            emailInput.focus();
            return;
        }

        // Collect form data
        const formData = {
            name: nameInput.value,
            email: emailInput.value,
            phone: form.querySelector('[name="phone"]')?.value || '',
            message: form.querySelector('[name="message"]')?.value || ''
        };

        // Emit analytics event
        emitEvent('inline_cta_submit', formData);

        // TODO: Send to backend/API
        // For now, just show success and close
        alert('Thank you! We\'ll get back to you within 24 hours.');

        // Reset form and close
        form.reset();
        closeModal(modal);
    }

    /**
     * Emit custom event (for analytics)
     */
    function emitEvent(eventName, payload) {
        const event = new CustomEvent(eventName, {
            detail: payload
        });
        document.dispatchEvent(event);

        if (window.dataLayer) {
            window.dataLayer.push({
                event: eventName,
                ...payload
            });
        }
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initInlineCTA);
    } else {
        initInlineCTA();
    }

})();
