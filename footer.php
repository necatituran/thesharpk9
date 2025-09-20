<footer class="site-footer">
    <div class="container">
        <div class="f-grid">
            <div class="f-brand">
                <a class="f-logo shine-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/thesharp_logo.png" alt="The Sharp K9 logo">
                </a>
                <p class="f-tag">Trainer-led pet care, enrichment, and OTSD support across the DC metro area.</p>
                <div class="f-social">
                    <a href="https://www.instagram.com/thesharpk9" target="_blank" rel="noopener" aria-label="Instagram">IG</a>
                    <a href="https://www.facebook.com/thesharpk9" target="_blank" rel="noopener" aria-label="Facebook">FB</a>
                </div>
            </div>
            <div class="f-col">
                <h4>Contact</h4>
                <a href="tel:2404154103">(240) 415-4103</a>
                <a href="mailto:hello@thesharpk9.com">hello@thesharpk9.com</a>
                <span>Rockville, MD</span>
                <a class="btn btn-primary shine f-cta" href="#contact">Book Free Consult</a>
            </div>
            <div class="f-col">
                <h4>Services</h4>
                <a href="<?php echo esc_url( home_url( '/services' ) ); ?>">Our Services</a>
                <a href="<?php echo esc_url( home_url( '/service-dog-support' ) ); ?>">OTSD Support</a>
                <a href="<?php echo esc_url( home_url( '/private-training' ) ); ?>">Private Training</a>
            </div>
            <div class="f-col">
                <h4>Resources</h4>
                <a href="<?php echo esc_url( home_url( '/faq' ) ); ?>">FAQ</a>
                <a href="<?php echo esc_url( home_url( '/coverage' ) ); ?>">Coverage</a>
                <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Contact</a>
            </div>
        </div>
        <div class="f-legal">
            <span>&copy; <?php echo date('Y'); ?> The Sharp K9 LLC. All rights reserved.</span>
            <div class="f-links">
                <a href="<?php echo esc_url( home_url( '/terms' ) ); ?>">Terms</a>
                <a href="<?php echo esc_url( home_url( '/privacy' ) ); ?>">Privacy</a>
            </div>
        </div>
    </div>
</footer>
<div class="float-cta">
    <a href="tel:2404154103" aria-label="Call The Sharp K9">Call</a>
    <a href="#contact" aria-label="Book Free Consult">Consult</a>
</div>
<?php wp_footer(); ?>
</body>

</html>