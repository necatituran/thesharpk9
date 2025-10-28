<footer class="site-footer">
    <!-- Animated Aurora Background -->
    <div class="footer-aurora" aria-hidden="true"></div>

    <!-- Decorative Top Wave -->
    <div class="footer-wave-top">
        <svg viewBox="0 0 1200 120" preserveAspectRatio="none">
            <defs>
                <linearGradient id="waveGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" style="stop-color:rgba(124, 152, 133, 0.35)" />
                    <stop offset="50%" style="stop-color:rgba(228, 168, 83, 0.45)" />
                    <stop offset="100%" style="stop-color:rgba(124, 152, 133, 0.35)" />
                </linearGradient>
            </defs>
            <path d="M0,60 C300,100 400,20 600,60 C800,100 900,20 1200,60 L1200,0 L0,0 Z"
                  fill="url(#waveGradient)" class="footer-wave-path"/>
        </svg>
    </div>

    <div class="footer-container">

        <!-- Main Footer Grid (4 Columns) -->
        <div class="footer-grid">

            <!-- Column 1: Brand & Trust -->
            <div class="footer-col footer-col--brand">
                <a class="footer-brand__logo" href="<?php echo esc_url(home_url('/')); ?>">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/thesharp_logo.png"
                        alt="The Sharp K9 logo">
                </a>
                <p class="footer-brand__tagline">Certified Pet Care, DC Metro</p>
                <p class="footer-brand__description">
                    Professional pet care, training, and OTSD support with certified trainers who genuinely care about your pet's wellbeing.
                </p>

                <!-- Trust Badges with Glass Effect -->
                <div class="footer-trust-badges">
                    <div class="trust-badge">
                        <div class="trust-badge__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                <polyline points="22 4 12 14.01 9 11.01"/>
                            </svg>
                        </div>
                        <span class="trust-badge__text">Certified Trainers</span>
                    </div>
                    <div class="trust-badge">
                        <div class="trust-badge__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            </svg>
                        </div>
                        <span class="trust-badge__text">Insured & Bonded</span>
                    </div>
                    <div class="trust-badge">
                        <div class="trust-badge__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 16 14"/>
                            </svg>
                        </div>
                        <span class="trust-badge__text">24/7 Support</span>
                    </div>
                </div>

                <!-- Social Icons - Clay Style -->
                <div class="footer-social">
                    <a href="https://www.instagram.com/the_sharp_k9" target="_blank" rel="noopener"
                       aria-label="Follow us on Instagram" class="social-icon social-icon--instagram">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </a>
                    <a href="https://www.facebook.com/the.sharp.k9/" target="_blank" rel="noopener"
                       aria-label="Follow us on Facebook" class="social-icon social-icon--facebook">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </a>
                    <a href="https://www.tiktok.com/@thesharpk9" target="_blank" rel="noopener"
                       aria-label="Follow us on TikTok" class="social-icon social-icon--tiktok">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Column 2: Get in Touch (Glass Card) -->
            <div class="footer-col footer-col--contact">
                <div class="footer-card">
                    <h4 class="footer-card__title">Get in Touch</h4>

                    <a href="tel:2404154103" class="footer-contact-link">
                        <div class="footer-contact-link__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                        </div>
                        <div class="footer-contact-link__content">
                            <span class="footer-contact-link__label">Call or Text</span>
                            <span class="footer-contact-link__value">(240) 415-4103</span>
                        </div>
                    </a>

                    <a href="mailto:hello@thesharpk9.com" class="footer-contact-link">
                        <div class="footer-contact-link__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                        </div>
                        <div class="footer-contact-link__content">
                            <span class="footer-contact-link__label">Email Us</span>
                            <span class="footer-contact-link__value">hello@thesharpk9.com</span>
                        </div>
                    </a>

                    <div class="footer-contact-link">
                        <div class="footer-contact-link__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                        </div>
                        <div class="footer-contact-link__content">
                            <span class="footer-contact-link__label">Service Area</span>
                            <span class="footer-contact-link__value">DC Metro Area</span>
                        </div>
                    </div>

                    <div class="footer-contact-link footer-contact-link--emergency">
                        <div class="footer-contact-link__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 16 14"/>
                            </svg>
                        </div>
                        <div class="footer-contact-link__content">
                            <span class="footer-contact-link__label">Emergency</span>
                            <span class="footer-contact-link__value">24/7 Available</span>
                        </div>
                    </div>

                    <a href="<?php echo esc_url(home_url('/contact')); ?>" class="footer-card__cta">
                        Contact Us
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Column 3: Our Services -->
            <nav class="footer-col footer-col--services">
                <h4 class="footer-col__title">Our Services</h4>
                <a href="<?php echo esc_url(home_url('/our-services#pet-care')); ?>" class="footer-nav-link">
                    <span class="footer-nav-link__icon">🐾</span>
                    <span class="footer-nav-link__text">Pet Care & Sitting</span>
                </a>
                <a href="<?php echo esc_url(home_url('/our-services#exotic')); ?>" class="footer-nav-link">
                    <span class="footer-nav-link__icon">🦎</span>
                    <span class="footer-nav-link__text">Exotic Animal Care</span>
                </a>
                <a href="<?php echo esc_url(home_url('/our-services#training')); ?>" class="footer-nav-link">
                    <span class="footer-nav-link__icon">🎓</span>
                    <span class="footer-nav-link__text">Private Dog Training</span>
                </a>
                <a href="<?php echo esc_url(home_url('/our-services#otsd')); ?>" class="footer-nav-link">
                    <span class="footer-nav-link__icon">🐕‍🦺</span>
                    <span class="footer-nav-link__text">OTSD Support</span>
                </a>
                <a href="<?php echo esc_url(home_url('/our-services#livestock')); ?>" class="footer-nav-link">
                    <span class="footer-nav-link__icon">🐴</span>
                    <span class="footer-nav-link__text">Livestock Care</span>
                </a>
            </nav>

            <!-- Column 4: Resources -->
            <nav class="footer-col footer-col--resources">
                <h4 class="footer-col__title">Resources</h4>
                <a href="<?php echo esc_url(home_url('/blog')); ?>" class="footer-nav-link">
                    <span class="footer-nav-link__icon">📚</span>
                    <span class="footer-nav-link__text">Pet Care Blog</span>
                </a>
                <a href="<?php echo esc_url(home_url('/#c-faq__accordion')); ?>" class="footer-nav-link">
                    <span class="footer-nav-link__icon">❓</span>
                    <span class="footer-nav-link__text">FAQ</span>
                </a>
                <a href="<?php echo esc_url(home_url('/service-area')); ?>" class="footer-nav-link">
                    <span class="footer-nav-link__icon">📍</span>
                    <span class="footer-nav-link__text">Service Area</span>
                </a>
                <a href="<?php echo esc_url(home_url('/about-us')); ?>" class="footer-nav-link">
                    <span class="footer-nav-link__icon">👥</span>
                    <span class="footer-nav-link__text">About Us</span>
                </a>
                <a href="<?php echo esc_url(home_url('/careers')); ?>" class="footer-nav-link">
                    <span class="footer-nav-link__icon">💼</span>
                    <span class="footer-nav-link__text">Join Our Team</span>
                </a>
            </nav>

        </div>

        <!-- Full-Width CTA Strip: Join Our Family -->
        <div class="footer-cta-strip">
            <div class="footer-cta-strip__content">
                <div class="footer-cta-strip__text">
                    <h3 class="footer-cta-strip__title">Join Our Family</h3>
                    <p class="footer-cta-strip__subtitle">Join hundreds of happy pet families in the DC Metro</p>
                </div>
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="footer-cta-strip__button">
                    <span class="btn-text">Get Started Today</span>
                    <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                    </svg>
                </a>
            </div>
            <!-- Decorative Paw Pattern -->
            <div class="footer-cta-strip__pattern" aria-hidden="true">
                <span class="paw">🐾</span>
                <span class="paw">🐾</span>
                <span class="paw">🐾</span>
            </div>
        </div>

        <!-- Legal Footer -->
        <div class="footer-legal">
            <div class="footer-legal__content">
                <span>&copy; <?php echo date('Y'); ?> The Sharp K9 LLC</span>
                <span class="footer-legal__separator">•</span>
                <span>Made with ❤️ for pets in DC Metro</span>
            </div>
            <div class="footer-legal__links">
                <a href="<?php echo esc_url(home_url('/terms')); ?>">Terms</a>
                <a href="<?php echo esc_url(home_url('/privacy')); ?>">Privacy</a>
            </div>
        </div>

    </div>

    <!-- Minimal Go to Top Button -->
    <button id="goToTop" class="go-to-top" aria-label="Go to top" title="Back to top">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <polyline points="18 15 12 9 6 15"/>
        </svg>
    </button>
</footer>
<?php wp_footer(); ?>

</body>

</html>
