<?php get_header(); ?>
<main>
    <!-- Hero Section -->
    <section class="hero" id="hero">
        <div class="hero-video">
            <video autoplay muted loop playsinline preload="auto">
                <source src="<?php echo get_template_directory_uri(); ?>/assets/videos/petcare_hero_video.mp4"
                    type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-content container">
            <h1 class="hero-title headline-gradient">
                Pet Care Like <span class="accent">No Other</span>
            </h1>
            <p class="hero-subtitle">
                Private, safe, trainer-led care for happy, healthy pets.
            </p>
            <div class="hero-ctas">
                <a href="tel:2404154103" class="btn btn-primary shine">
                    Call (240) 415-4103
                </a>
                <a href="#contact" class="btn btn-ghost">
                    Book Free Consultation
                </a>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services section">
        <div class="container">
            <h2 class="section-title">Tailored Care for Every Pet</h2>
            <div class="services-grid">
                <!-- Service Card 1 -->
                <article class="service-card">
                    <div class="service-media">
                        <video class="service-video" autoplay muted loop playsinline preload="metadata">
                            <source src="<?php echo get_template_directory_uri(); ?>/assets/videos/sensory_dog.mp4"
                                type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="service-body">
                        <h3 class="service-title">Owner-Trained Service Dog Support</h3>
                        <p class="service-desc">
                            Expert guidance for training your own service dog with ADA/EEOC/FAA/FHA compliance support.
                        </p>
                    </div>
                    <a class="card-footer-cta" href="#otsd">
                        <span>Learn More</span>
                        <i aria-hidden="true">→</i>
                    </a>
                </article>
                <!-- Service Card 2 -->
                <article class="service-card">
                    <div class="service-media">
                        <video class="service-video" autoplay muted loop playsinline preload="metadata">
                            <source src="<?php echo get_template_directory_uri(); ?>/assets/videos/bts_dog.mp4"
                                type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="service-body">
                        <h3 class="service-title">Professional Dog Training</h3>
                        <p class="service-desc">
                            Customized programs for all breeds and ages, from basic obedience to advanced skills.
                        </p>
                    </div>
                    <a class="card-footer-cta" href="#contact">
                        <span>Learn More</span>
                        <i aria-hidden="true">→</i>
                    </a>
                </article>
                <!-- Service Card 3 -->
                <article class="service-card">
                    <div class="service-media">
                        <video class="service-video" autoplay muted loop playsinline preload="metadata">
                            <source src="<?php echo get_template_directory_uri(); ?>/assets/videos/desent.mp4"
                                type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="service-body">
                        <h3 class="service-title">Mobile Pet-Sitting & Livestock Care</h3>
                        <p class="service-desc">
                            Reliable in-home pet care services and comprehensive livestock management.
                        </p>
                    </div>
                    <a class="card-footer-cta" href="#contact">
                        <span>Learn More</span>
                        <i aria-hidden="true">→</i>
                    </a>
                </article>
                <!-- Service Card 4 -->
                <article class="service-card">
                    <div class="service-media">
                        <video class="service-video" autoplay muted loop playsinline preload="metadata">
                            <source src="<?php echo get_template_directory_uri(); ?>/assets/videos/social_dog.mp4"
                                type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="service-body">
                        <h3 class="service-title">Reliable, Top-Quality Care</h3>
                        <p class="service-desc">
                            Consistent, trustworthy care with attention to detail for special needs pets.
                        </p>
                    </div>
                    <a class="card-footer-cta" href="#contact">
                        <span>Learn More</span>
                        <i aria-hidden="true">→</i>
                    </a>
                </article>
            </div>
        </div>
    </section>

    <!-- Caretakers Section -->
    <section id="caretakers" class="caretakers section" aria-label="Meet Our Caretakers">
        <div class="container">
            <h2 class="section-title">Meet Our Caretakers</h2>
            <div class="caretakers-grid">
                <!-- Caretaker Card 1 -->
                <article class="ct-card" itemscope itemtype="https://schema.org/Person">
                    <header class="ct-header">
                        <div class="ct-avatar">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/rachael.jpg"
                                alt="Rachael Lauren" itemprop="image">
                        </div>
                        <div class="ct-id">
                            <h3 class="ct-name" itemprop="name">Rachael Lauren</h3>
                            <span class="ct-role">CARETAKER</span>
                        </div>
                    </header>
                    <div class="ct-body">
                        <ul class="ct-stats">
                            <li><strong>8+</strong> yrs exp.</li>
                            <li><strong>AKC</strong> CGC</li>
                            <li><strong>CPR</strong> certified</li>
                        </ul>
                        <p class="ct-bio">
                            Comprehensive pet care specialist with expertise in multiple animal types and specialized
                            services.
                        </p>
                        <ul class="ct-chips">
                            <li>Cats</li>
                            <li>Chickens</li>
                            <li>Dogs</li>
                            <li>Livestock</li>
                            <li>Rodents</li>
                        </ul>
                        <div class="ct-rating" aria-label="4.9 out of 5 stars">
                            <span class="stars" aria-hidden="true">★★★★★</span>
                            <span class="score">4.9</span>
                            <span class="reviews">/ 120 reviews</span>
                        </div>
                    </div>
                    <a class="card-footer-cta" href="#rachael">
                        <span>Learn More</span>
                        <i aria-hidden="true">→</i>
                    </a>
                </article>
                <!-- Caretaker Card 2 -->
                <article class="ct-card" itemscope itemtype="https://schema.org/Person">
                    <header class="ct-header">
                        <div class="ct-avatar">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/taylor.png"
                                alt="Taylor Hendershot" itemprop="image">
                        </div>
                        <div class="ct-id">
                            <h3 class="ct-name" itemprop="name">Taylor Hendershot</h3>
                            <span class="ct-role">CARETAKER</span>
                        </div>
                    </header>
                    <div class="ct-body">
                        <ul class="ct-stats">
                            <li><strong>6</strong> yrs exp.</li>
                            <li>Fear-free</li>
                            <li>First Aid</li>
                        </ul>
                        <p class="ct-bio">
                            Specialized in exotic pet care with a focus on creating safe, comfortable habitats.
                        </p>
                        <ul class="ct-chips">
                            <li>Aquariums</li>
                            <li>Amphibians</li>
                            <li>Cats</li>
                            <li>Dogs</li>
                            <li>Reptiles</li>
                            <li>Rodents</li>
                        </ul>
                        <div class="ct-rating" aria-label="5 out of 5 stars">
                            <span class="stars" aria-hidden="true">★★★★★</span>
                            <span class="score">5.0</span>
                            <span class="reviews">/ 84 reviews</span>
                        </div>
                    </div>
                    <a class="card-footer-cta" href="#taylor">
                        <span>Learn More</span>
                        <i aria-hidden="true">→</i>
                    </a>
                </article>
                <!-- Caretaker Card 3 -->
                <article class="ct-card" itemscope itemtype="https://schema.org/Person">
                    <header class="ct-header">
                        <div class="ct-avatar">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/nara.jpg"
                                alt="Nara Nemo" itemprop="image">
                        </div>
                        <div class="ct-id">
                            <h3 class="ct-name" itemprop="name">Nara Nemo</h3>
                            <span class="ct-role">CARETAKER</span>
                        </div>
                    </header>
                    <div class="ct-body">
                        <ul class="ct-stats">
                            <li><strong>10</strong> yrs</li>
                            <li>Insured</li>
                            <li>Background-checked</li>
                        </ul>
                        <p class="ct-bio">
                            Experienced caretaker specializing in dog care, grooming, and outdoor activities.
                        </p>
                        <ul class="ct-chips">
                            <li>Dogs</li>
                            <li>Cats</li>
                            <li>Livestock</li>
                            <li>Chickens</li>
                        </ul>
                        <div class="ct-rating" aria-label="4.8 out of 5 stars">
                            <span class="stars" aria-hidden="true">★★★★★</span>
                            <span class="score">4.8</span>
                            <span class="reviews">/ 96 reviews</span>
                        </div>
                    </div>
                    <a class="card-footer-cta" href="#nara">
                        <span>Learn More</span>
                        <i aria-hidden="true">→</i>
                    </a>
                </article>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section id="process" class="process process--zigzag section" aria-label="Our Simple Process">
        <div class="container">
            <h2 class="section-title">Our Simple Process</h2>
            <p class="section-subtitle">Clear steps from hello → booked → results.</p>
            <ol class="stepper" role="list">
                <li class="step step-contact">
                    <div class="step-icon" aria-hidden="true"></div>
                    <div class="step-content">
                        <h3>Contact</h3>
                        <p>Tell us about your pet's needs & routine.</p>
                    </div>
                </li>
                <li class="step step-consult">
                    <div class="step-icon" aria-hidden="true"></div>
                    <div class="step-content">
                        <h3>Free Consult</h3>
                        <p>Trainer reviews goals, sets milestones.</p>
                    </div>
                </li>
                <li class="step step-books">
                    <div class="step-icon" aria-hidden="true"></div>
                    <div class="step-content">
                        <h3>Get on the Books</h3>
                        <p>Pick dates; we prep a tailored plan.</p>
                    </div>
                </li>
                <li class="step step-review">
                    <div class="step-icon" aria-hidden="true"></div>
                    <div class="step-content">
                        <h3>Review & Re-book</h3>
                        <p>Track progress, adjust, keep momentum.</p>
                    </div>
                </li>
            </ol>
        </div>
    </section>

    <!-- Why It Works Section -->
    <section id="why" class="why section" aria-label="Why Our Care Works">
        <div class="container">
            <h2 class="section-title">Why Our Care Works</h2>
            <div class="why-grid">
                <article class="why-card">
                    <div class="why-icon" aria-hidden="true">🏷️</div>
                    <h3>Structured Plans</h3>
                    <p>Clear sessions, measurable tasks, visible wins.</p>
                </article>
                <article class="why-card">
                    <div class="why-icon" aria-hidden="true">🧠</div>
                    <h3>Habit-First</h3>
                    <p>Small, repeatable reps for durable behavior.</p>
                </article>
                <article class="why-card">
                    <div class="why-icon" aria-hidden="true">🛡️</div>
                    <h3>Safety</h3>
                    <p>Trainer-led protocols, insured & background-checked.</p>
                </article>
                <article class="why-card">
                    <div class="why-icon" aria-hidden="true">❤️</div>
                    <h3>Compassion</h3>
                    <p>Pet-first care with owner coaching & support.</p>
                </article>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->

    <section class="home-testimonials" id="testimonials">
        <div class="container">
            <h2 class="section-title">What Pet Parents Say</h2>
            <div class="rating-row" aria-label="Average rating 4.9 out of 5 on Google">
                <div class="rating-badge">
                    <span class="g-star" aria-hidden="true">★</span>
                    <strong>4.9</strong>
                    <span class="muted">/ 5</span>
                </div>
                <span class="divider"></span>
                <div class="source-badge">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/google_g.svg" alt=""
                        aria-hidden="true">
                    <span>Google Reviews</span>
                </div>
                <span class="muted">from 250+ locals</span>
            </div>
            <div class="t-grid">
                <!-- Testimonial Card 1 -->
                <article class="t-card">
                    <header class="t-head">
                        <img class="t-avatar"
                            src="<?php echo get_template_directory_uri(); ?>/assets/images/avatars/1.jpeg" alt="">
                        <div class="t-author">
                            <strong class="name">Lena G.</strong>
                            <span class="meta"><span class="stars" aria-hidden="true">★★★★★</span> • Board &
                                Train</span>
                        </div>
                        <span class="verified" title="Verified Reviewer" aria-label="Verified Reviewer">✔</span>
                    </header>
                    <p class="t-body">
                        The Sharp K9 turned our anxious pup into a confident companion. Clear plan, weekly updates, real
                        results.
                    </p>
                    <footer class="t-foot">
                        <time datetime="2025-05">May 2025</time>
                        <span>Rockville, MD</span>
                    </footer>
                </article>
                <!-- Testimonial Card 2 -->
                <article class="t-card">
                    <header class="t-head">
                        <img class="t-avatar"
                            src="<?php echo get_template_directory_uri(); ?>/assets/images/avatars/2.jpeg" alt="">
                        <div class="t-author">
                            <strong class="name">Michael B.</strong>
                            <span class="meta"><span class="stars" aria-hidden="true">★★★★★</span> • Service Dog
                                Tasks</span>
                        </div>
                        <span class="verified" title="Verified Reviewer" aria-label="Verified Reviewer">✔</span>
                    </header>
                    <p class="t-body">
                        Professional, safe, and caring. Task work progressed faster than we expected. Couldn’t recommend
                        more.
                    </p>
                    <footer class="t-foot">
                        <time datetime="2025-03">Mar 2025</time>
                        <span>Bethesda, MD</span>
                    </footer>
                </article>
                <!-- Testimonial Card 3 -->
                <article class="t-card">
                    <header class="t-head">
                        <img class="t-avatar"
                            src="<?php echo get_template_directory_uri(); ?>/assets/images/avatars/3.jpeg" alt="">
                        <div class="t-author">
                            <strong class="name">Kim T.</strong>
                            <span class="meta"><span class="stars" aria-hidden="true">★★★★★</span> • Reactivity</span>
                        </div>
                        <span class="verified" title="Verified Reviewer" aria-label="Verified Reviewer">✔</span>
                    </header>
                    <p class="t-body">
                        Trainer gave us simple daily reps that actually fit our routine. Reactivity is way down. We’re
                        thrilled.
                    </p>
                    <footer class="t-foot">
                        <time datetime="2025-02">Feb 2025</time>
                        <span>Silver Spring, MD</span>
                    </footer>
                </article>
                <!-- Daha fazla kart ekleyebilirsin -->
            </div>
        </div>
    </section>



    <!-- Social Section -->
    <section id="social" class="social section" aria-label="Social Animals">
        <div class="container">
            <h2 class="section-title">Social Animals Gather Here</h2>
            <p class="section-subtitle">Meet some of our beloved companions.</p>
            <div class="social-grid">
                <figure class="s-card">
                    <div class="video-wrapper">
                        <video class="s-video" autoplay muted loop playsinline>
                            <source src="<?php echo get_template_directory_uri(); ?>/assets/videos/border_720p_h264.mp4"
                                type="video/mp4">
                        </video>
                    </div>
                    <figcaption><strong>Zara</strong><span>Reactivity → calm focus (8 weeks)</span></figcaption>
                </figure>
                <figure class="s-card">
                    <div class="video-wrapper">
                        <video class="s-video" autoplay muted loop playsinline>
                            <source src="<?php echo get_template_directory_uri(); ?>/assets/videos/cat_720p_h264.mp4"
                                type="video/mp4">
                        </video>
                    </div>
                    <figcaption><strong>Lily</strong><span>Loose-leash & recall progress</span></figcaption>
                </figure>
                <figure class="s-card">
                    <div class="video-wrapper">
                        <video class="s-video" autoplay muted loop playsinline>
                            <source src="<?php echo get_template_directory_uri(); ?>/assets/videos/horse_720p_h264.mp4"
                                type="video/mp4">
                        </video>
                    </div>
                    <figcaption><strong>Bori</strong><span>Day care social butterfly</span></figcaption>
                </figure>

            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact section" aria-label="Contact Us">
        <div class="container">
            <h2 class="section-title">Contact Us</h2>
            <p class="section-subtitle">Ready to get started? Book a free consultation today.</p>
            <div class="contact-grid">
                <article class="c-card c-benefits">
                    <h3 class="c-title">During your consult, we'll discuss:</h3>
                    <ul class="c-list">
                        <li>Goals & baseline behaviors</li>
                        <li>Home routine & enrichment</li>
                        <li>Program options & schedule</li>
                        <li>Transparent pricing & expected timeline</li>
                        <li>Care/safety protocols & medication</li>
                    </ul>
                    <div class="c-pill"><span class="g-dot"></span><strong>Same-week openings</strong></div>
                </article>
                <article class="c-card c-info">
                    <h3 class="c-title">Reach us</h3>
                    <div class="c-rows">
                        <a class="c-row" href="tel:2404154103"><span>📞</span>(240) 415-4103</a>
                        <a class="c-row" href="mailto:hello@thesharpk9.com"><span>✉️</span>hello@thesharpk9.com</a>
                        <div class="c-row"><span>📍</span>Rockville, MD</div>
                        <div class="c-row"><span>🕘</span>Mon–Sat, 9:00–19:00</div>
                    </div>
                    <div class="map-card">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/map.png"
                            alt="Our service area map">
                    </div>
                </article>
                <form class="c-card c-form" action="#" method="post" novalidate>
                    <h3 class="c-title">Book your free consult</h3>
                    <div class="f-grid">
                        <label class="f-field"><span>Your Name *</span><input required name="name"
                                autocomplete="name" /></label>
                        <label class="f-field"><span>Email Address *</span><input required type="email" name="email"
                                autocomplete="email" /></label>
                        <label class="f-field"><span>Phone *</span><input required type="tel" name="phone"
                                autocomplete="tel" /></label>
                        <label class="f-field"><span>ZIP Code</span><input name="zip" inputmode="numeric" /></label>
                        <label class="f-field f-span2"><span>Tell us about your pet & goals</span><textarea
                                name="message" rows="4"></textarea></label>
                    </div>
                    <div class="f-consent">
                        <input id="agree" type="checkbox" required />
                        <label for="agree">I agree to the <a href="/terms">Terms</a> & <a
                                href="/privacy">Privacy</a>.</label>
                    </div>
                    <button class="btn btn-primary shine f-submit" type="submit">Send Request</button>
                    <p class="f-note">Average reply time: <strong>&lt; 2 hours</strong>.</p>
                </form>
            </div>
            <div class="contact-cta">
                <a class="btn btn-ghost" href="tel:2404154103">Call Now</a>
                <a class="btn btn-primary shine" href="#contact">Book Free Consultation</a>
            </div>
        </div>
    </section>

    <!-- Hiring Section -->
    <section class="hiring">
        <div class="container">
            <h3>Join our mobile care team</h3>
            <a href="mailto:jobs@thesharpk9.com" class="btn btn-secondary">Apply</a>
        </div>
    </section>
</main>

<!-- Footer (multi-column, sosyal linkli) -->
<footer class="site-footer" role="contentinfo">
    <div class="container">
        <div class="f-grid">
            <div class="f-brand">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="f-logo shine-logo"
                    aria-label="The Sharp K9 Home">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/thesharp_logo.png" alt="">
                </a>
                <p class="f-tag">Trustworthy, modern care for happy, healthy pets.</p>
                <div class="f-social">
                    <a aria-label="Instagram" href="https://instagram.com/yourprofile" target="_blank" rel="noopener"><i
                            class="fab fa-instagram"></i></a>
                    <a aria-label="Facebook" href="https://facebook.com/yourpage" target="_blank" rel="noopener"><i
                            class="fab fa-facebook-f"></i></a>
                    <a aria-label="YouTube" href="https://youtube.com/yourchannel" target="_blank" rel="noopener"><i
                            class="fab fa-youtube"></i></a>
                </div>
            </div>
            <nav class="f-col">
                <h4>Services</h4>
                <a href="#services">Dog Training</a>
                <a href="#services">Home Boarding</a>
                <a href="#services">Day Care</a>
                <a href="#services">Service-Dog Support</a>
            </nav>
            <nav class="f-col">
                <h4>Company</h4>
                <a href="#caretakers">Caretakers</a>
                <a href="#process">How It Works</a>
                <a href="#testimonials">Reviews</a>
                <a href="/faq">FAQ</a>
            </nav>
            <div class="f-col">
                <h4>Contact</h4>
                <a href="tel:2404154103">(240) 415-4103</a>
                <a href="mailto:hello@thesharpk9.com">hello@thesharpk9.com</a>
                <span>Rockville, MD</span>
                <a class="btn btn-primary shine f-cta" href="#contact">Book Free Consult</a>
            </div>
        </div>
        <div class="f-legal">
            <span>© <?php echo date('Y'); ?> The Sharp K9 LLC. All rights reserved.</span>
            <div class="f-links">
                <a href="/terms">Terms</a>
                <a href="/privacy">Privacy</a>
            </div>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
