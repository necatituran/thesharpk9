<footer class="site-footer">
    <div class="container">
        <!-- Circular Rotating Text Badge -->
        <div class="footer-circle-badge">
            <svg class="footer-circle-badge__svg" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <path id="circlePath" d="M 100, 100 m -75, 0 a 75,75 0 1,1 150,0 a 75,75 0 1,1 -150,0"/>
                </defs>
                <circle cx="100" cy="100" r="75" fill="none" stroke="var(--primary-light)" stroke-width="1" opacity="0.3"/>
                <text class="footer-circle-badge__text">
                    <textPath href="#circlePath" startOffset="0%">
                        Trusted Pet Care • Expert Trainers • DC Metro Area •
                    </textPath>
                </text>
                <g class="footer-circle-badge__icon">
                    <circle cx="100" cy="100" r="45" fill="var(--secondary)" opacity="0.95"/>
                    <text x="100" y="110" text-anchor="middle" font-size="40" fill="var(--clay-white)">🐾</text>
                </g>
            </svg>
        </div>

        <div class="site-footer__cols">
            <div class="footer-col footer-col--brand">
                <a class="site-footer__brand-logo shine-logo" href="<?php echo esc_url(home_url('/')); ?>">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/thesharp_logo.png"
                        alt="The Sharp K9 logo">
                </a>
                <p class="site-footer__tagline">Trainer-led pet care, enrichment, and OTSD support across the DC metro
                    area.</p>
                <div class="site-footer__social">
                    <a href="https://www.instagram.com/thesharpk9" target="_blank" rel="noopener"
                        aria-label="Instagram">IG</a>
                    <a href="https://www.facebook.com/thesharpk9" target="_blank" rel="noopener"
                        aria-label="Facebook">FB</a>
                </div>
            </div>
            <div class="footer-col footer-col--contact">
                <h4 class="footer-col__title">Contact</h4>
                <a href="tel:2404154103" class="footer-col__link">(240) 415-4103</a>
                <a href="mailto:hello@thesharpk9.com" class="footer-col__link">hello@thesharpk9.com</a>
                <span class="footer-col__meta">Rockville, MD</span>
                <a class="btn animated-button btn--gold" href="#contact">Book Free Consult</a>
            </div>
            <nav class="footer-nav">
                <h4 class="footer-nav__title">Services</h4>
                <a href="<?php echo esc_url(home_url('/services')); ?>" class="footer-nav__item">Our Services</a>
                <a href="<?php echo esc_url(home_url('/service-dog-support')); ?>" class="footer-nav__item">OTSD
                    Support</a>
                <a href="<?php echo esc_url(home_url('/private-training')); ?>" class="footer-nav__item">Private
                    Training</a>
            </nav>
            <nav class="footer-nav">
                <h4 class="footer-nav__title">Resources</h4>
                <a href="<?php echo esc_url(home_url('/faq')); ?>" class="footer-nav__item">FAQ</a>
                <a href="<?php echo esc_url(home_url('/coverage')); ?>" class="footer-nav__item">Coverage</a>
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="footer-nav__item">Contact</a>
            </nav>
        </div>
        <div class="site-footer__legal">
            <span>&copy; <?php echo date('Y'); ?> The Sharp K9 LLC. All rights reserved.</span>
            <div class="site-footer__links">
                <a href="<?php echo esc_url(home_url('/terms')); ?>">Terms</a>
                <a href="<?php echo esc_url(home_url('/privacy')); ?>">Privacy</a>
            </div>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>

<!-- Float CTA Island Mount -->
<div id="float-cta-island" data-island="float-cta" data-phone="2404154103" data-wa="12404154103" aria-hidden="false">
</div>

</body>

</html>