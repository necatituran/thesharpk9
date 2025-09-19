<?php get_header(); ?>
<main>
    <section class="hero" id="hero">
        <div class="hero-content">
            <h1>Welcome to The Sharp K9 LLC</h1>
            <p>Professional Pet Care & Dog Training in Maryland</p>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/petcare_hero_video.png" alt="Hero Image"
                class="hero-image">
            <div data-component="RevealOnScroll" data-target=".reveal"></div>
        </div>
    </section>
    <section class="home-services" id="services">
        <div class="container">
            <h2>Our Services</h2>
            <p>Dog training, mobile pet sitting, livestock care, and OTSD support across central Maryland.</p>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/services_pattern.png"
                alt="Services Pattern" class="services-pattern">
        </div>
    </section>
    <section class="home-testimonials" id="testimonials">
        <div class="container">
            <h2>Testimonials</h2>
            <div class="testimonial-list">
                <div class="testimonial-item reveal">
                    <p>"The best care for our pets!"</p>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/google_5_stars.png"
                        alt="5 Star Review">
                </div>
            </div>
        </div>
    </section>
    <!-- Add more sections as needed, keeping markup and data attributes intact -->
</main>
<?php get_footer(); ?>