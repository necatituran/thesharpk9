<?php get_header(); ?>
<main class="page page--front">
    <!-- Hero Section -->
    <section class="c-hero" id="hero">
        <div class="c-hero__video">
            <video autoplay muted loop playsinline preload="none"
                poster="<?php echo get_template_directory_uri(); ?>/assets/images/hero-services-poster.jpg">
                <source src="<?php echo get_template_directory_uri(); ?>/assets/videos/petcare_hero_video.mp4"
                    type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>

        <div class="c-hero__overlay"></div>

        <div class="c-hero__content container">
            <h1 class="c-hero__title c-hero__headline-gradient">
                Pet Care Like <span class="accent">No Other</span>
            </h1>
            <p class="c-hero__subtitle">
                Private, safe, trainer-led care for happy, healthy pets.
            </p>
            <div class="c-hero__ctas">
                <a href="tel:2404154103" class="btn animated-button btn--gold">
                    Call (240) 415-4103
                </a>
                <a href="#contact" class="btn btn--ghost">
                    Book Free Consultation
                </a>
            </div>
        </div>

        <!-- wave: hero bottom -->
        <div class="wave wave--bottom" aria-hidden="true">
            <svg viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0,64 C240,96 480,0 720,32 C960,64 1200,112 1440,80 L1440,120 L0,120 Z"></path>
            </svg>
        </div>
    </section>

    <!-- Bento Grid Features Section - Premium Claymorphic 3D -->
    <section class="bento-features section" id="bento-features" aria-label="Premium Features">
        <div class="container">
            <div class="bento-features__header">
                <h2 class="bento-features__title">Why Pet Parents Choose Us</h2>
                <p class="bento-features__subtitle">
                    Four pillars of exceptional pet care that set us apart
                </p>
            </div>

            <div class="bento-grid">

                <!-- Card 1: Anti-Neglect Approach (SPOTLIGHT - Large) -->
                <article class="bento-card bento-card--spotlight bento-card--animate bento-card--delay-1"
                    tabindex="0"
                    role="button"
                    aria-label="Anti-Neglect Approach - Reserved for responsible pet owners">

                    <span class="bento-card__badge">Our Promise</span>

                    <div class="bento-card__content">
                        <div class="bento-card__icon-wrapper">
                            <span class="bento-card__icon" aria-hidden="true">🛡️</span>
                        </div>

                        <h3 class="bento-card__title">Anti-Neglect Approach</h3>

                        <p class="bento-card__description">
                            We exclusively serve responsible, loving pet owners who are committed to their pet's well-being.
                            Our selective approach ensures your furry family member receives the exceptional care they deserve
                            from caretakers who share your values.
                        </p>

                        <ul class="bento-card__features">
                            <li class="bento-card__feature-item">Rigorous caretaker screening process</li>
                            <li class="bento-card__feature-item">Pet welfare always comes first</li>
                            <li class="bento-card__feature-item">Transparent communication & updates</li>
                            <li class="bento-card__feature-item">Emergency protocols & 24/7 support</li>
                        </ul>

                        <a href="tel:2404154103" class="bento-card__cta">
                            Call (240) 415-4103
                            <i class="fas fa-phone" aria-hidden="true"></i>
                        </a>
                    </div>

                    <!-- Glassmorphic Overlay (visible on hover) -->
                    <div class="bento-card__overlay">
                        <h4 class="bento-card__overlay-title">Quality Over Quantity</h4>
                        <p class="bento-card__overlay-text">
                            We carefully select our clients to maintain the highest standards of care.
                            This means better availability, personalized attention, and peace of mind for you.
                        </p>
                    </div>
                </article>

                <!-- Card 2: Quick & Easy (Medium) -->
                <article class="bento-card bento-card--quick bento-card--animate bento-card--delay-2"
                    tabindex="0"
                    role="button"
                    aria-label="Quick and Easy - 30-minute call gets you 10% off">

                    <!-- Animated Clock -->
                    <div class="bento-clock" aria-hidden="true">
                        <div class="bento-clock__face">
                            <div class="bento-clock__hand bento-clock__hand--hour"></div>
                            <div class="bento-clock__hand bento-clock__hand--minute"></div>
                        </div>
                    </div>

                    <div class="bento-card__content">
                        <div class="bento-card__icon-wrapper">
                            <span class="bento-card__icon" aria-hidden="true">⚡</span>
                        </div>

                        <h3 class="bento-card__title">Quick & Easy</h3>

                        <p class="bento-card__description">
                            Just 30 minutes on your first call and you'll receive an instant 10% discount.
                            We value your time and make onboarding seamless.
                        </p>

                        <div class="bento-counter" data-count-up="10" aria-label="10 percent discount">
                            <span class="counter-value">10</span>%
                        </div>
                        <p style="font-size: var(--text-sm); color: var(--text-secondary); margin-top: -var(--space-2);">
                            Off Your First Month
                        </p>

                        <ul class="bento-card__features">
                            <li class="bento-card__feature-item">30-minute consultation call</li>
                            <li class="bento-card__feature-item">Instant 10% discount applied</li>
                            <li class="bento-card__feature-item">Flexible scheduling options</li>
                        </ul>
                    </div>

                    <!-- Glassmorphic Overlay -->
                    <div class="bento-card__overlay">
                        <h4 class="bento-card__overlay-title">Fast Track to Care</h4>
                        <p class="bento-card__overlay-text">
                            Book your free 30-minute consultation today and get started with premium pet care
                            while saving 10% on your first month.
                        </p>
                    </div>
                </article>

                <!-- Card 3: High-Maintenance Friendly (Medium) -->
                <article class="bento-card bento-card--high-maintenance bento-card--animate bento-card--delay-3"
                    tabindex="0"
                    role="button"
                    aria-label="High-Maintenance Friendly - Specialized care for special needs pets">

                    <div class="bento-card__content">
                        <div class="bento-card__icon-wrapper">
                            <span class="bento-card__icon" aria-hidden="true">💚</span>
                        </div>

                        <h3 class="bento-card__title">High-Maintenance Friendly</h3>

                        <p class="bento-card__description">
                            Got a high-energy pup, elderly pet, or special needs companion? We thrive on detailed
                            care instructions and love the challenge of meeting unique requirements.
                        </p>

                        <ul class="bento-card__features">
                            <li class="bento-card__feature-item">Detailed care plan execution</li>
                            <li class="bento-card__feature-item">Medication administration</li>
                            <li class="bento-card__feature-item">Special diet management</li>
                            <li class="bento-card__feature-item">Mobility assistance & therapy</li>
                        </ul>
                    </div>

                    <!-- Glassmorphic Overlay -->
                    <div class="bento-card__overlay">
                        <h4 class="bento-card__overlay-title">We Love Complex Care</h4>
                        <p class="bento-card__overlay-text">
                            High-energy dogs need enrichment. Senior pets need patience. Special needs pets need expertise.
                            We bring all three, plus detailed photo/video updates.
                        </p>
                    </div>
                </article>

                <!-- Card 4: Owner-Trained Service Dogs (Medium) -->
                <article class="bento-card bento-card--otsd bento-card--animate bento-card--delay-4"
                    tabindex="0"
                    role="button"
                    aria-label="Owner-Trained Service Dog Support">

                    <div class="bento-card__content">
                        <div class="bento-card__icon-wrapper">
                            <span class="bento-card__icon" aria-hidden="true">🐕‍🦺</span>
                        </div>

                        <h3 class="bento-card__title">Owner-Trained Service Dog Support</h3>

                        <p class="bento-card__description">
                            Expert guidance for training your own service dog with full ADA, EEOC, FAA, and FHA compliance.
                            We also support hospital stays and emergency care situations.
                        </p>

                        <ul class="bento-card__features">
                            <li class="bento-card__feature-item">Handler training programs</li>
                            <li class="bento-card__feature-item">Public access test preparation</li>
                            <li class="bento-card__feature-item">ADA compliance guidance</li>
                            <li class="bento-card__feature-item">Hospital & emergency support</li>
                        </ul>

                        <a href="#contact" class="bento-card__cta">
                            Get Started
                            <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>

                    <!-- Glassmorphic Overlay -->
                    <div class="bento-card__overlay">
                        <h4 class="bento-card__overlay-title">Professional OTSD Training</h4>
                        <p class="bento-card__overlay-text">
                            From basic task training to advanced public access skills, we guide you through
                            every step of creating a reliable, confident service dog team.
                        </p>
                    </div>
                </article>

            </div>
        </div>
    </section>

    <!-- Services Section - 3D Claymorphism Cards -->
    <section id="services" class="services section" style="padding: 4rem 0; background: var(--surface-base);">
        <div class="container">
            <div style="text-align: center; margin-bottom: 3rem;">
                <h2 class="section-title text-3xl font-bold">Tailored Care for Every Pet</h2>
                <p class="text-xl text-secondary" style="margin-top: 1rem;">
                    Professional pet care services with our signature anti-neglect approach
                </p>
            </div>

            <div class="service-cards service-cards--4">

                <!-- Service Card 1: OTSD Support -->
                <a href="#otsd" class="service-card service-card--primary service-card--has-video">
                    <span class="service-card__badge service-card__badge--featured">Featured</span>

                    <div class="service-card__top">
                        <h3 class="service-card__title">Owner-Trained Service Dog Support</h3>
                    </div>

                    <div class="service-card__video-wrapper">
                        <video class="service-card__video" autoplay muted loop playsinline preload="none"
                            poster="<?php echo get_template_directory_uri(); ?>/assets/images/otsd_1.webp">
                            <source src="<?php echo get_template_directory_uri(); ?>/assets/videos/sensory_dog.mp4"
                                type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>

                    <div class="service-card__bottom">
                        <p class="service-card__description">
                            Expert guidance for training your own service dog with ADA/EEOC/FAA/FHA compliance support.
                        </p>
                        <ul class="service-card__features">
                            <li class="service-card__feature">Handler training programs</li>
                            <li class="service-card__feature">Public access test prep</li>
                            <li class="service-card__feature">ADA compliance guidance</li>
                        </ul>
                    </div>

                    <div class="service-card__learn-more">
                        Learn More
                    </div>
                </a>

                <!-- Service Card 2: Dog Training -->
                <a href="#contact" class="service-card service-card--secondary service-card--has-video">
                    <span class="service-card__badge service-card__badge--popular">Popular</span>

                    <div class="service-card__top">
                        <h3 class="service-card__title">Professional Dog Training</h3>
                    </div>

                    <div class="service-card__video-wrapper">
                        <video class="service-card__video" autoplay muted loop playsinline preload="none"
                            poster="<?php echo get_template_directory_uri(); ?>/assets/images/otsd_2.webp">
                            <source src="<?php echo get_template_directory_uri(); ?>/assets/videos/bts_dog.mp4"
                                type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>

                    <div class="service-card__bottom">
                        <p class="service-card__description">
                            Customized training programs for all breeds and ages, from basic obedience to advanced skills.
                        </p>
                        <ul class="service-card__features">
                            <li class="service-card__feature">Puppy socialization</li>
                            <li class="service-card__feature">Obedience training</li>
                            <li class="service-card__feature">Behavioral solutions</li>
                        </ul>
                    </div>

                    <div class="service-card__learn-more">
                        Learn More
                    </div>
                </a>

                <!-- Service Card 3: Livestock Care -->
                <a href="#contact" class="service-card service-card--accent service-card--has-video">

                    <div class="service-card__top">
                        <h3 class="service-card__title">Livestock & Farm Care</h3>
                    </div>

                    <div class="service-card__video-wrapper">
                        <video class="service-card__video" autoplay muted loop playsinline preload="none"
                            poster="<?php echo get_template_directory_uri(); ?>/assets/images/livestock_care.jpg">
                            <source src="<?php echo get_template_directory_uri(); ?>/assets/videos/desent.mp4"
                                type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>

                    <div class="service-card__bottom">
                        <p class="service-card__description">
                            Comprehensive care for horses, poultry, and all farm animals with experienced handling.
                        </p>
                        <ul class="service-card__features">
                            <li class="service-card__feature">Horse care & riding</li>
                            <li class="service-card__feature">Poultry management</li>
                            <li class="service-card__feature">Farm animal care</li>
                        </ul>
                    </div>

                    <div class="service-card__learn-more">
                        Learn More
                    </div>
                </a>

                <!-- Service Card 4: Pet Sitting -->
                <a href="#contact" class="service-card service-card--primary service-card--has-video">

                    <div class="service-card__top">
                        <h3 class="service-card__title">Premium Pet Sitting</h3>
                    </div>

                    <div class="service-card__video-wrapper">
                        <video class="service-card__video" autoplay muted loop playsinline preload="none"
                            poster="<?php echo get_template_directory_uri(); ?>/assets/images/dog_2.jpg">
                            <source src="<?php echo get_template_directory_uri(); ?>/assets/videos/social_dog.mp4"
                                type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>

                    <div class="service-card__bottom">
                        <p class="service-card__description">
                            Reliable, top-quality in-home care with attention to detail for all your pet's needs.
                        </p>
                        <ul class="service-card__features">
                            <li class="service-card__feature">Daily or overnight visits</li>
                            <li class="service-card__feature">Photo & video updates</li>
                            <li class="service-card__feature">Special needs support</li>
                        </ul>
                    </div>

                    <div class="service-card__learn-more">
                        Learn More
                    </div>
                </a>

            </div>
        </div>
    </section>

    <!-- Caretakers Section -->
    <section id="caretakers" class="caretakers section" aria-label="Meet Our Caretakers">
        <div class="container">
            <h2 class="section-title">Meet Our Caretakers</h2>
            <div class="caretakers__grid">
                <!-- Caretaker Card 1 -->
                <article class="caretakers__card" itemscope itemtype="https://schema.org/Person">
                    <header class="caretakers__head">
                        <div class="caretakers__avatar">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/rachael.jpg"
                                alt="Rachael Lauren" itemprop="image" loading="lazy">
                        </div>
                        <div class="caretakers__id">
                            <h3 class="caretakers__name" itemprop="name">Rachael Lauren</h3>
                            <span class="caretakers__role">CARETAKER</span>
                        </div>
                    </header>
                    <div class="caretakers__body">
                        <ul class="caretakers__stats">
                            <li><strong>8+</strong> yrs exp.</li>
                            <li><strong>AKC</strong> CGC</li>
                            <li><strong>CPR</strong> certified</li>
                        </ul>
                        <p class="caretakers__bio">
                            Comprehensive pet care specialist with expertise in multiple animal types and specialized
                            services.
                        </p>
                        <ul class="caretakers__chips">
                            <li>Cats</li>
                            <li>Chickens</li>
                            <li>Dogs</li>
                            <li>Livestock</li>
                            <li>Rodents</li>
                        </ul>
                        <div class="caretakers__rating" aria-label="4.9 out of 5 stars">
                            <span class="stars" aria-hidden="true">★★★★★</span>
                            <span class="score">4.9</span>
                            <span class="reviews">/ 120 reviews</span>
                        </div>
                    </div>
                    <p class="caretakers__quote">“Detail-oriented care that keeps anxious pets calm.”</p>
                    <a class="caretakers__cta" href="#rachael">
                        <span>Learn More</span>
                        <i aria-hidden="true">→</i>
                    </a>
                </article>
                <!-- Caretaker Card 2 -->
                <article class="caretakers__card" itemscope itemtype="https://schema.org/Person">
                    <header class="caretakers__head">
                        <div class="caretakers__avatar">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/taylor.png"
                                alt="Taylor Hendershot" itemprop="image" loading="lazy">
                        </div>
                        <div class="caretakers__id">
                            <h3 class="caretakers__name" itemprop="name">Taylor Hendershot</h3>
                            <span class="caretakers__role">CARETAKER</span>
                        </div>
                    </header>
                    <div class="caretakers__body">
                        <ul class="caretakers__stats">
                            <li><strong>6</strong> yrs exp.</li>
                            <li>Fear-free</li>
                            <li>First Aid</li>
                        </ul>
                        <p class="caretakers__bio">
                            Specialized in exotic pet care with a focus on creating safe, comfortable habitats.
                        </p>
                        <ul class="caretakers__chips">
                            <li>Aquariums</li>
                            <li>Amphibians</li>
                            <li>Cats</li>
                            <li>Dogs</li>
                            <li>Reptiles</li>
                            <li>Rodents</li>
                        </ul>
                        <div class="caretakers__rating" aria-label="5 out of 5 stars">
                            <span class="stars" aria-hidden="true">★★★★★</span>
                            <span class="score">5.0</span>
                            <span class="reviews">/ 84 reviews</span>
                        </div>
                    </div>
                    <p class="caretakers__quote">“Expert with aquariums & exotics—habitats stay spotless.”</p>
                    <a class="caretakers__cta" href="#taylor">
                        <span>Learn More</span>
                        <i aria-hidden="true">→</i>
                    </a>
                </article>
                <!-- Caretaker Card 3 -->
                <article class="caretakers__card" itemscope itemtype="https://schema.org/Person">
                    <header class="caretakers__head">
                        <div class="caretakers__avatar">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/nara.jpg"
                                alt="Nara Nemo" itemprop="image" loading="lazy">
                        </div>
                        <div class="caretakers__id">
                            <h3 class="caretakers__name" itemprop="name">Nara Nemo</h3>
                            <span class="caretakers__role">CARETAKER</span>
                        </div>
                    </header>
                    <div class="caretakers__body">
                        <ul class="caretakers__stats">
                            <li><strong>10</strong> yrs</li>
                            <li>Insured</li>
                            <li>Background-checked</li>
                        </ul>
                        <p class="caretakers__bio">
                            Experienced caretaker specializing in dog care, grooming, and outdoor activities.
                        </p>
                        <ul class="caretakers__chips">
                            <li>Dogs</li>
                            <li>Cats</li>
                            <li>Livestock</li>
                            <li>Chickens</li>
                        </ul>
                        <div class="caretakers__rating" aria-label="4.8 out of 5 stars">
                            <span class="stars" aria-hidden="true">★★★★★</span>
                            <span class="score">4.8</span>
                            <span class="reviews">/ 96 reviews</span>
                        </div>
                    </div>
                    <p class="caretakers__quote">“High-energy enrichment that sends dogs home happy.”</p>
                    <a class="caretakers__cta" href="#nara">
                        <span>Learn More</span>
                        <i aria-hidden="true">→</i>
                    </a>
                </article>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section id="process" class="process section" aria-label="Our Simple Process">
        <div class="container">
            <h2 class="section-title">Our Simple Process</h2>
            <p class="section-subtitle">Clear steps from hello → booked → results.</p>

            <div class="process__timeline" data-component="StepperActive" data-props='{
    "containerSelector": ".process",
    "stepSelector": ".process__steps .process__step[data-for]",
    "progressBarSelector": "#processBar",
    "rootMargin": "0px 0px -55% 0px",
    "thresholds": [0.01, 0.1, 0.25, 0.5]
  }'>
                <div class="process__progress">
                    <div class="process__bar" id="processBar"></div>
                </div>

                <div class="process__steps" data-steps="4">
                    <article class="process__step" data-step="1" data-for="#services">
                        <div class="process__icon">
                            <div class="process__icon-circle" aria-hidden="true">🐾</div>
                            <div class="process__num">1</div>
                        </div>
                        <h3 class="process__title">Share Your Needs</h3>
                        <p class="process__desc">Tell us about your pet's personality, routine, and care requirements.</p>
                    </article>

                    <article class="process__step" data-step="2" data-for="#caretakers">
                        <div class="process__icon">
                            <div class="process__icon-circle" aria-hidden="true">🤝</div>
                            <div class="process__num">2</div>
                        </div>
                        <h3 class="process__title">Meet & Greet</h3>
                        <p class="process__desc">Free consultation to discuss goals and match with perfect caretaker.</p>
                    </article>

                    <article class="process__step" data-step="3" data-for="#why">
                        <div class="process__icon">
                            <div class="process__icon-circle" aria-hidden="true">📋</div>
                            <div class="process__num">3</div>
                        </div>
                        <h3 class="process__title">Tailored Plan</h3>
                        <p class="process__desc">Custom care schedule designed around your pet's unique needs.</p>
                    </article>

                    <article class="process__step" data-step="4" data-for="#contact">
                        <div class="process__icon">
                            <div class="process__icon-circle" aria-hidden="true">⭐</div>
                            <div class="process__num">4</div>
                        </div>
                        <h3 class="process__title">Happy Pets</h3>
                        <p class="process__desc">Regular updates, ongoing support, and peace of mind for you.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <!-- OPTION A: Numbered Timeline - How to Get Started -->
    <section id="process-timeline" class="process-timeline section" aria-label="How to Get Started">
        <div class="container">
            <h2 class="section-title">How to Get Started</h2>
            <p class="section-subtitle">Four simple steps to premium pet care</p>

            <div class="timeline">
                <!-- Timeline Line -->
                <svg class="timeline__line" viewBox="0 0 1200 4" preserveAspectRatio="none" aria-hidden="true">
                    <line x1="0" y1="2" x2="1200" y2="2" class="timeline__line-bg" />
                    <line x1="0" y1="2" x2="0" y2="2" class="timeline__line-progress" />
                </svg>

                <!-- Step 1 -->
                <article class="timeline__step" data-step="1">
                    <div class="timeline__number">
                        <span>1</span>
                    </div>
                    <div class="timeline__content">
                        <h3 class="timeline__title">Contact Us</h3>
                        <p class="timeline__description">Call or book online for a free consultation</p>
                    </div>
                </article>

                <!-- Step 2 -->
                <article class="timeline__step" data-step="2">
                    <div class="timeline__number">
                        <span>2</span>
                    </div>
                    <div class="timeline__content">
                        <h3 class="timeline__title">Meet the Team</h3>
                        <p class="timeline__description">Connect with your perfect caretaker match</p>
                    </div>
                </article>

                <!-- Step 3 -->
                <article class="timeline__step" data-step="3">
                    <div class="timeline__number">
                        <span>3</span>
                    </div>
                    <div class="timeline__content">
                        <h3 class="timeline__title">Book Service</h3>
                        <p class="timeline__description">Schedule your first visit and get 10% off</p>
                    </div>
                </article>

                <!-- Step 4 -->
                <article class="timeline__step" data-step="4">
                    <div class="timeline__number">
                        <span>4</span>
                    </div>
                    <div class="timeline__content">
                        <h3 class="timeline__title">Review & Rebook</h3>
                        <p class="timeline__description">Enjoy updates and schedule regular care</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- OPTION B: Interactive Step Cards -->
    <section id="process-cards" class="process-cards section" aria-label="How It Works - Interactive">
        <div class="container">
            <h2 class="section-title">How It Works</h2>
            <p class="section-subtitle">Click or hover to learn more about each step</p>

            <div class="step-cards">
                <!-- Step Card 1 -->
                <article class="step-card" tabindex="0" role="button" aria-expanded="false">
                    <div class="step-card__front">
                        <div class="step-card__number">1</div>
                        <h3 class="step-card__title">Contact Us</h3>
                        <p class="step-card__hint">Click to learn more →</p>
                    </div>
                    <div class="step-card__back">
                        <h4 class="step-card__subtitle">Get Started Today</h4>
                        <p class="step-card__details">
                            Call us at (240) 415-4103 or fill out our online form. We'll respond within 2 hours
                            to schedule your free 30-minute consultation.
                        </p>
                        <ul class="step-card__features">
                            <li>Free consultation call</li>
                            <li>Instant 10% discount</li>
                            <li>Same-week availability</li>
                        </ul>
                    </div>
                </article>

                <!-- Step Card 2 -->
                <article class="step-card" tabindex="0" role="button" aria-expanded="false">
                    <div class="step-card__front">
                        <div class="step-card__number">2</div>
                        <h3 class="step-card__title">Meet the Team</h3>
                        <p class="step-card__hint">Click to learn more →</p>
                    </div>
                    <div class="step-card__back">
                        <h4 class="step-card__subtitle">Perfect Match Guaranteed</h4>
                        <p class="step-card__details">
                            We'll match you with a caretaker who specializes in your pet's specific needs.
                            Meet them during a free meet & greet session.
                        </p>
                        <ul class="step-card__features">
                            <li>Experienced professionals</li>
                            <li>Background-checked & insured</li>
                            <li>Specialty care expertise</li>
                        </ul>
                    </div>
                </article>

                <!-- Step Card 3 -->
                <article class="step-card" tabindex="0" role="button" aria-expanded="false">
                    <div class="step-card__front">
                        <div class="step-card__number">3</div>
                        <h3 class="step-card__title">Book Service</h3>
                        <p class="step-card__hint">Click to learn more →</p>
                    </div>
                    <div class="step-card__back">
                        <h4 class="step-card__subtitle">Flexible Scheduling</h4>
                        <p class="step-card__details">
                            Choose your service type and schedule. We'll create a custom care plan
                            tailored to your pet's routine and requirements.
                        </p>
                        <ul class="step-card__features">
                            <li>Daily or overnight visits</li>
                            <li>Custom care schedules</li>
                            <li>Easy rescheduling</li>
                        </ul>
                    </div>
                </article>

                <!-- Step Card 4 -->
                <article class="step-card" tabindex="0" role="button" aria-expanded="false">
                    <div class="step-card__front">
                        <div class="step-card__number">4</div>
                        <h3 class="step-card__title">Review & Rebook</h3>
                        <p class="step-card__hint">Click to learn more →</p>
                    </div>
                    <div class="step-card__back">
                        <h4 class="step-card__subtitle">Ongoing Care & Updates</h4>
                        <p class="step-card__details">
                            Get photo/video updates after each visit. Review your experience and
                            easily rebook recurring services with your favorite caretaker.
                        </p>
                        <ul class="step-card__features">
                            <li>Daily photo/video updates</li>
                            <li>Easy rebooking</li>
                            <li>Ongoing support</li>
                        </ul>
                    </div>
                </article>
            </div>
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

    <section id="faq" class="c-faq section">
        <div class="container">
            <h2 class="section-title">Frequently Asked Questions</h2>

            <details class="faq-item" open>
                <summary>What types of pets do you care for?</summary>
                <div class="faq-body">Dogs, cats, rodents, birds, reptiles, livestock, and more. High-maintenance &
                    special-needs pets are welcome.</div>
            </details>

            <details class="faq-item">
                <summary>How do I get updates about my pet?</summary>
                <div class="faq-body">Daily photo/video via WhatsApp or email, plus a summary at the end of each visit.
                </div>
            </details>

            <details class="faq-item">
                <summary>Do you provide habitat maintenance?</summary>
                <div class="faq-body">Yes&mdash;feeding schedules, water changes, substrate refresh, temperature &
                    humidity checks.</div>
            </details>

            <details class="faq-item">
                <summary>How do you keep pets stimulated?</summary>
                <div class="faq-body">Enrichment plans: sniff walks, puzzle feeders, flirt poles, nose work, custom play
                    routines.</div>
            </details>

            <details class="faq-item">
                <summary>Is my pet&rsquo;s safety guaranteed?</summary>
                <div class="faq-body">Insured & background-checked caretakers, GPS-logged visits, safety protocols,
                    emergency contacts on file.</div>
            </details>
        </div>
    </section>
    <!-- Trust Strip -->
    <section class="trust-strip section">
        <div class="container trust-row">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/google_5_stars.png"
                alt="Google 5-star reviews" loading="lazy" width="180" height="36" />
            <p>4.8/5 average from local pet parents</p>
        </div>
    </section>

    <!-- Testimonials Section -->

    <section class="c-testimonials" id="testimonials">
        <!-- wave: testimonials top -->
        <div class="wave wave--top wave--flip" aria-hidden="true">
            <svg viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0,64 C240,96 480,0 720,32 C960,64 1200,112 1440,80 L1440,120 L0,120 Z"></path>
            </svg>
        </div>
        <div class="container">
            <h2 class="section-title">What Pet Parents Say</h2>
            <div class="c-testimonials__rating-row" aria-label="Average rating 4.9 out of 5 on Google">
                <div class="rating-badge">
                    <span class="g-star" aria-hidden="true">&#9733;</span>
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
            <div class="testimonial-marquee c-testimonials__grid">
                <div class="testimonial-marquee__track">
                    <div class="testimonial-marquee__group">
                        <article class="c-testimonials__card">
                            <header class="t-head">
                                <img class="t-avatar"
                                    src="<?php echo get_template_directory_uri(); ?>/assets/images/avatars/1.jpeg"
                                    alt="" loading="lazy">
                                <div class="t-author">
                                    <strong class="name">Lena G.</strong>
                                    <span class="meta"><span class="stars"
                                            aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span> &bull; Board
                                        & Train</span>
                                </div>
                                <span class="verified" title="Verified Reviewer"
                                    aria-label="Verified Reviewer">&#10003;</span>
                            </header>
                            <p class="t-body">
                                The Sharp K9 turned our anxious pup into a confident companion. Clear plan, weekly
                                updates, real results.
                            </p>
                            <footer class="t-foot">
                                <time datetime="2025-05">May 2025</time>
                                <span>Rockville, MD</span>
                            </footer>
                        </article>
                        <article class="c-testimonials__card">
                            <header class="t-head">
                                <img class="t-avatar"
                                    src="<?php echo get_template_directory_uri(); ?>/assets/images/avatars/2.jpeg"
                                    alt="" loading="lazy">
                                <div class="t-author">
                                    <strong class="name">Michael B.</strong>
                                    <span class="meta"><span class="stars"
                                            aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span> &bull; Service
                                        Dog Tasks</span>
                                </div>
                                <span class="verified" title="Verified Reviewer"
                                    aria-label="Verified Reviewer">&#10003;</span>
                            </header>
                            <p class="t-body">
                                Professional, safe, and caring. Task work progressed faster than we expected.
                                Couldn&rsquo;t recommend more.
                            </p>
                            <footer class="t-foot">
                                <time datetime="2025-03">Mar 2025</time>
                                <span>Bethesda, MD</span>
                            </footer>
                        </article>
                        <article class="c-testimonials__card">
                            <header class="t-head">
                                <img class="t-avatar"
                                    src="<?php echo get_template_directory_uri(); ?>/assets/images/avatars/3.jpeg"
                                    alt="" loading="lazy">
                                <div class="t-author">
                                    <strong class="name">Kim T.</strong>
                                    <span class="meta"><span class="stars"
                                            aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span> &bull;
                                        Reactivity</span>
                                </div>
                                <span class="verified" title="Verified Reviewer"
                                    aria-label="Verified Reviewer">&#10003;</span>
                            </header>
                            <p class="t-body">
                                Trainer gave us simple daily reps that actually fit our routine. Reactivity is way down.
                                We&rsquo;re thrilled.
                            </p>
                            <footer class="t-foot">
                                <time datetime="2025-02">Feb 2025</time>
                                <span>Silver Spring, MD</span>
                            </footer>
                        </article>
                    </div>
                    <div class="testimonial-marquee__group" aria-hidden="true">
                        <article class="c-testimonials__card">
                            <header class="t-head">
                                <img class="t-avatar"
                                    src="<?php echo get_template_directory_uri(); ?>/assets/images/avatars/1.jpeg"
                                    alt="" loading="lazy">
                                <div class="t-author">
                                    <strong class="name">Lena G.</strong>
                                    <span class="meta"><span class="stars"
                                            aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span> &bull; Board
                                        & Train</span>
                                </div>
                                <span class="verified" title="Verified Reviewer"
                                    aria-label="Verified Reviewer">&#10003;</span>
                            </header>
                            <p class="t-body">
                                The Sharp K9 turned our anxious pup into a confident companion. Clear plan, weekly
                                updates, real results.
                            </p>
                            <footer class="t-foot">
                                <time datetime="2025-05">May 2025</time>
                                <span>Rockville, MD</span>
                            </footer>
                        </article>
                        <article class="c-testimonials__card">
                            <header class="t-head">
                                <img class="t-avatar"
                                    src="<?php echo get_template_directory_uri(); ?>/assets/images/avatars/2.jpeg"
                                    alt="" loading="lazy">
                                <div class="t-author">
                                    <strong class="name">Michael B.</strong>
                                    <span class="meta"><span class="stars"
                                            aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span> &bull; Service
                                        Dog Tasks</span>
                                </div>
                                <span class="verified" title="Verified Reviewer"
                                    aria-label="Verified Reviewer">&#10003;</span>
                            </header>
                            <p class="t-body">
                                Professional, safe, and caring. Task work progressed faster than we expected.
                                Couldn&rsquo;t recommend more.
                            </p>
                            <footer class="t-foot">
                                <time datetime="2025-03">Mar 2025</time>
                                <span>Bethesda, MD</span>
                            </footer>
                        </article>
                        <article class="c-testimonials__card">
                            <header class="t-head">
                                <img class="t-avatar"
                                    src="<?php echo get_template_directory_uri(); ?>/assets/images/avatars/3.jpeg"
                                    alt="" loading="lazy">
                                <div class="t-author">
                                    <strong class="name">Kim T.</strong>
                                    <span class="meta"><span class="stars"
                                            aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span> &bull;
                                        Reactivity</span>
                                </div>
                                <span class="verified" title="Verified Reviewer"
                                    aria-label="Verified Reviewer">&#10003;</span>
                            </header>
                            <p class="t-body">
                                Trainer gave us simple daily reps that actually fit our routine. Reactivity is way down.
                                We&rsquo;re thrilled.
                            </p>
                            <footer class="t-foot">
                                <time datetime="2025-02">Feb 2025</time>
                                <span>Silver Spring, MD</span>
                            </footer>
                        </article>
                    </div>
                </div>
            </div>
        </div>
        <!-- wave: testimonials bottom -->
        <div class="wave wave--bottom" aria-hidden="true">
            <svg viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0,64 C240,96 480,0 720,32 C960,64 1200,112 1440,80 L1440,120 L0,120 Z"></path>
            </svg>
        </div>
    </section>


    <!-- Social Section -->
    <section id="social" class="c-social section" aria-label="Social Animals">
        <div class="container">
            <h2 class="section-title">Social Animals Gather Here</h2>
            <p class="section-subtitle">Meet some of our beloved companions.</p>
            <div class="c-social__grid">
                <figure class="c-social__card">
                    <div class="video-wrapper">
                        <video class="s-video" autoplay muted loop playsinline preload="none"
                            poster="<?php echo get_template_directory_uri(); ?>/assets/images/doggy_1.jpg">
                            <source src="<?php echo get_template_directory_uri(); ?>/assets/videos/border_720p_h264.mp4"
                                type="video/mp4">
                        </video>
                    </div>
                    <figcaption><strong>Zara</strong><span>Reactivity → calm focus (8 weeks)</span></figcaption>
                </figure>
                <figure class="c-social__card">
                    <div class="video-wrapper">
                        <video class="s-video" autoplay muted loop playsinline preload="none"
                            poster="<?php echo get_template_directory_uri(); ?>/assets/images/cat_bg.png">
                            <source src="<?php echo get_template_directory_uri(); ?>/assets/videos/cat_720p_h264.mp4"
                                type="video/mp4">
                        </video>
                    </div>
                    <figcaption><strong>Lily</strong><span>Loose-leash & recall progress</span></figcaption>
                </figure>
                <figure class="c-social__card">
                    <div class="video-wrapper">
                        <video class="s-video" autoplay muted loop playsinline preload="none"
                            poster="<?php echo get_template_directory_uri(); ?>/assets/images/chickens_1.jpg">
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
    <section id="contact" class="c-contact section" aria-label="Contact Us">
        <div class="container">
            <h2 class="section-title">Contact Us</h2>
            <p class="section-subtitle">Ready to get started? Book a free consultation today.</p>
            <div class="c-contact__grid">
                <!-- Form Card - Left/Top -->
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
                    <button class="btn btn--primary shine f-submit" type="submit">Send Request</button>
                    <p class="f-note">Average reply time: <strong>< 2 hours</strong>.</p>
                </form>

                <!-- Info Sidebar - Right/Bottom -->
                <div class="c-card--info-sidebar">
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
                                alt="Our service area map" loading="lazy">
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section class="section c-cta-final cta-final" id="final-cta">
        <div class="container">
            <div class="cta-final__row">
                <div class="cta-final__copy">
                    <h3 class="section-title">Ready to meet your pet’s new favorite people?</h3>
                    <p>Free consult · Personalized plan · Transparent pricing</p>
                </div>
                <div class="cta-final__actions">
                    <a href="tel:+12404184938" class="btn animated-button btn--gold">
                        Call (240) 418-4938
                    </a>
                    <a href="#contact" class="btn animated-button btn--cream">
                        Book Free Consultation
                    </a>
                </div>

            </div>
        </div>
    </section>


    <!-- Hiring Section -->
    <section class="section section--hiring hiring" id="hiring">
        <div class="container hiring__row">
            <h3 class="hiring__title">Join our mobile care team</h3>
            <a href="mailto:jobs@thesharpk9.com" class="btn animated-button btn--ghost-cream btn--sm">Apply</a>
        </div>
    </section>

</main>
<?php get_footer(); ?>