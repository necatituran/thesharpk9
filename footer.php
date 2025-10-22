<footer class="site-footer">
    <!-- Floating Paw Print Trail Container -->
    <div class="footer-paw-trail" aria-hidden="true"></div>

    <!-- Decorative Top Wave with 3D Effect -->
    <div class="footer-wave-top">
        <svg viewBox="0 0 1200 120" preserveAspectRatio="none">
            <defs>
                <linearGradient id="waveGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" style="stop-color:rgba(124, 152, 133, 0.15)" />
                    <stop offset="50%" style="stop-color:rgba(228, 168, 83, 0.2)" />
                    <stop offset="100%" style="stop-color:rgba(124, 152, 133, 0.15)" />
                </linearGradient>
            </defs>
            <path d="M0,60 C300,100 400,20 600,60 C800,100 900,20 1200,60 L1200,0 L0,0 Z"
                  fill="url(#waveGradient)" class="footer-wave-path"/>
        </svg>
    </div>

    <div class="container">
        <!-- Premium 3D Circular Badge -->
        <div class="footer-circle-badge">
            <svg class="footer-circle-badge__svg" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <path id="circlePath" d="M 100, 100 m -75, 0 a 75,75 0 1,1 150,0 a 75,75 0 1,1 -150,0"/>
                    <filter id="badge-glow">
                        <feGaussianBlur stdDeviation="4" result="coloredBlur"/>
                        <feMerge>
                            <feMergeNode in="coloredBlur"/>
                            <feMergeNode in="SourceGraphic"/>
                        </feMerge>
                    </filter>
                </defs>
                <circle cx="100" cy="100" r="75" fill="none" stroke="var(--primary-light)"
                        stroke-width="2" opacity="0.4" stroke-dasharray="5,5"/>
                <text class="footer-circle-badge__text">
                    <textPath href="#circlePath" startOffset="0%">
                        🐾 Trusted Pet Care • Expert Trainers • DC Metro Area 🐾
                    </textPath>
                </text>
                <g class="footer-circle-badge__icon" filter="url(#badge-glow)">
                    <circle cx="100" cy="100" r="45" fill="var(--secondary)" opacity="0.98"/>
                    <text x="100" y="110" text-anchor="middle" font-size="42" fill="var(--clay-white)">🐾</text>
                </g>
            </svg>
        </div>

        <!-- Main Footer Columns -->
        <div class="site-footer__cols">
            <!-- Brand Column with Enhanced Design -->
            <div class="footer-col footer-col--brand">
                <a class="site-footer__brand-logo shine-logo" href="<?php echo esc_url(home_url('/')); ?>">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/thesharp_logo.png"
                        alt="The Sharp K9 logo">
                </a>
                <p class="site-footer__tagline">
                    Trainer-led pet care, enrichment, and OTSD support across the DC metro area.
                </p>

                <!-- Trust Badges -->
                <div class="footer-trust-badges">
                    <div class="trust-badge">
                        <span class="trust-badge__icon">✓</span>
                        <span class="trust-badge__text">Certified Trainers</span>
                    </div>
                    <div class="trust-badge">
                        <span class="trust-badge__icon">✓</span>
                        <span class="trust-badge__text">Insured & Bonded</span>
                    </div>
                    <div class="trust-badge">
                        <span class="trust-badge__icon">✓</span>
                        <span class="trust-badge__text">24/7 Support</span>
                    </div>
                </div>

                <!-- Social Media with SVG Icons -->
                <div class="site-footer__social">
                    <a href="https://www.instagram.com/thesharpk9" target="_blank" rel="noopener"
                       aria-label="Follow us on Instagram" class="social-link social-link--instagram">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </a>
                    <a href="https://www.facebook.com/thesharpk9" target="_blank" rel="noopener"
                       aria-label="Follow us on Facebook" class="social-link social-link--facebook">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </a>
                    <a href="https://www.tiktok.com/@thesharpk9" target="_blank" rel="noopener"
                       aria-label="Follow us on TikTok" class="social-link social-link--tiktok">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Contact Column -->
            <div class="footer-col footer-col--contact">
                <h4 class="footer-col__title">Get in Touch</h4>
                <div class="footer-contact-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <a href="tel:2404154103" class="footer-col__link">(240) 415-4103</a>
                </div>
                <div class="footer-contact-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <polyline points="22,6 12,13 2,6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <a href="mailto:hello@thesharpk9.com" class="footer-col__link">hello@thesharpk9.com</a>
                </div>
                <div class="footer-contact-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="12" cy="10" r="3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="footer-col__meta">Rockville, MD</span>
                </div>
                <div class="footer-hours">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="12" cy="12" r="10" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <polyline points="12 6 12 12 16 14" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="footer-col__meta">24/7 Emergency Support</span>
                </div>
            </div>

            <!-- Services Navigation -->
            <nav class="footer-nav">
                <h4 class="footer-nav__title">Our Services</h4>
                <a href="<?php echo esc_url(home_url('/services')); ?>" class="footer-nav__item">
                    <span class="footer-nav__icon">🐕</span>
                    Pet Sitting & Visits
                </a>
                <a href="<?php echo esc_url(home_url('/service-dog-support')); ?>" class="footer-nav__item">
                    <span class="footer-nav__icon">🐕‍🦺</span>
                    OTSD Support
                </a>
                <a href="<?php echo esc_url(home_url('/private-training')); ?>" class="footer-nav__item">
                    <span class="footer-nav__icon">🎓</span>
                    Private Training
                </a>
                <a href="<?php echo esc_url(home_url('/enrichment')); ?>" class="footer-nav__item">
                    <span class="footer-nav__icon">🎾</span>
                    Enrichment Activities
                </a>
            </nav>

            <!-- Resources Navigation -->
            <nav class="footer-nav">
                <h4 class="footer-nav__title">Resources</h4>
                <a href="<?php echo esc_url(home_url('/faq')); ?>" class="footer-nav__item">
                    <span class="footer-nav__icon">❓</span>
                    FAQ
                </a>
                <a href="<?php echo esc_url(home_url('/coverage')); ?>" class="footer-nav__item">
                    <span class="footer-nav__icon">📍</span>
                    Service Area
                </a>
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="footer-nav__item">
                    <span class="footer-nav__icon">💬</span>
                    Contact Us
                </a>
                <a href="<?php echo esc_url(home_url('/careers')); ?>" class="footer-nav__item">
                    <span class="footer-nav__icon">💼</span>
                    Join Our Team
                </a>
            </nav>
        </div>

        <!-- Legal Footer with Pet-Themed Divider -->
        <div class="site-footer__legal">
            <div class="footer-legal__content">
                <span>&copy; <?php echo date('Y'); ?> The Sharp K9 LLC. All rights reserved.</span>
                <span class="footer-legal__separator">•</span>
                <span>Made with ❤️ for pets in DC Metro</span>
            </div>
            <div class="site-footer__links">
                <a href="<?php echo esc_url(home_url('/terms')); ?>">Terms of Service</a>
                <a href="<?php echo esc_url(home_url('/privacy')); ?>">Privacy Policy</a>
            </div>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>

</body>

</html>