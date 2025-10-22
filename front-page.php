<?php get_header(); ?>
<main class="page page--front">
    <!-- Interactive Hero Section - Monolith -->
    <section class="c-hero-interactive" id="hero">
        <div class="c-hero-interactive__container">

            <!-- Monolith Card - Large cream rectangle with gold frame -->
            <div class="c-hero-interactive__monolith">

                <!-- Left Column: Text Content (Embedded in card) -->
                <div class="c-hero-interactive__content">
                    <!-- Eyebrow - sage green -->
                    <span class="c-hero-interactive__title-pre">WHERE PETS FEEL</span>

                    <!-- H1 - "Loved," in satin gold, rest in dark green -->
                    <h1 class="c-hero-interactive__title">
                        <span class="c-hero-interactive__title-main">
                            <span class="gold-word">Loved,</span> Trained & Protected
                        </span>
                    </h1>

                    <!-- Paragraph - short, 2 lines -->
                    <p class="c-hero-interactive__subtitle">
                        Professional training, certified care, and genuine love—delivered by experts who treat your pet like family.
                    </p>
                    <div class="c-hero-interactive__ctas">
                        <a href="tel:2404154103" class="c-hero-interactive__cta c-hero-interactive__cta--primary">
                            <svg class="cta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Call (240) 415-4103
                        </a>
                        <a href="#contact" class="c-hero-interactive__cta c-hero-interactive__cta--secondary">
                            Book Free Consultation
                            <svg class="cta-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 12h14M12 5l7 7-7 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Tilted Video (Inside monolith) -->
                <div class="c-hero-interactive__video-column">
                    <div class="c-hero-interactive__video-card" data-tilt>
                        <video class="c-hero-interactive__video" autoplay loop muted playsinline preload="auto">
                            <source src="<?php echo get_template_directory_uri(); ?>/assets/hero/dogs/dog.mp4"
                                type="video/mp4">
                        </video>
                    </div>
                </div>

            </div>

        </div>

        <!-- wave: hero bottom -->
        <div class="wave wave--bottom" aria-hidden="true">
            <svg viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0,64 C240,96 480,0 720,32 C960,64 1200,112 1440,80 L1440,120 L0,120 Z" fill="currentColor">
                </path>
            </svg>
        </div>
    </section>

    <!-- PREMIUM VALUE PROPOSITION - Why Choose Us (First 5 seconds) -->
    <section class="premium-value section" id="premium-value" aria-label="Premium Pet Care Value">
        <div class="container">
            <!-- Optional subtle header (can be removed for more impact) -->
            <div class="premium-value__header">
                <span class="premium-value__badge">The Premium Difference</span>
            </div>

            <div class="premium-value__grid">

                <!-- Value 1: Total Pet Wellness -->
                <article class="value-card" data-tilt data-tilt-max="6" data-tilt-hover="translateY(-8px) scale(1.02)" data-tilt-perspective="1200">
                    <div class="value-card__icon-wrapper">
                        <svg class="value-card__icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Paw print icon -->
                            <path d="M12 14c-3.866 0-7 3.134-7 7h14c0-3.866-3.134-7-7-7z"/>
                            <circle cx="8" cy="7" r="1.5"/>
                            <circle cx="16" cy="7" r="1.5"/>
                            <circle cx="12" cy="4" r="1.5"/>
                            <circle cx="6" cy="10" r="1.5"/>
                            <circle cx="18" cy="10" r="1.5"/>
                        </svg>
                    </div>
                    <div class="value-card__content">
                        <h3 class="value-card__title">Total Pet Wellness</h3>
                        <p class="value-card__description">
                            Health, behavior & grooming in one trusted service.
                        </p>
                    </div>
                </article>

                <!-- Value 2: We Come to You -->
                <article class="value-card" data-tilt data-tilt-max="6" data-tilt-hover="translateY(-8px) scale(1.02)" data-tilt-perspective="1200">
                    <div class="value-card__icon-wrapper">
                        <svg class="value-card__icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Van/Truck icon -->
                            <path d="M16 3h5v11h-5V3z"/>
                            <path d="M3 8h10v9H3V8z"/>
                            <circle cx="7.5" cy="19" r="2"/>
                            <circle cx="16.5" cy="19" r="2"/>
                            <path d="M16 11h5l-1.5 3"/>
                        </svg>
                    </div>
                    <div class="value-card__content">
                        <h3 class="value-card__title">We Come to You</h3>
                        <p class="value-card__description">
                            Stress-free, vet-level care at your doorstep.
                        </p>
                    </div>
                </article>

                <!-- Value 3: Trained & Certified -->
                <article class="value-card" data-tilt data-tilt-max="6" data-tilt-hover="translateY(-8px) scale(1.02)" data-tilt-perspective="1200">
                    <div class="value-card__icon-wrapper">
                        <svg class="value-card__icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Badge/Certificate icon -->
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 6v6l4 2"/>
                            <path d="M9 15l3 3 6-6"/>
                        </svg>
                    </div>
                    <div class="value-card__content">
                        <h3 class="value-card__title">Trained & Certified</h3>
                        <p class="value-card__description">
                            Service dogs, exotic pets, and special needs.
                        </p>
                    </div>
                </article>

            </div>
        </div>
    </section>

    <!-- MASONRY GALLERY - Emotional Impact, Real Results -->
    <section class="masonry-gallery section" id="results-gallery" aria-label="Happy Pets Gallery">
        <div class="container">

            <!-- Header -->
            <div class="masonry-gallery__header">
                <h2 class="masonry-gallery__title">Real Results. Happy Pets.</h2>
                <p class="masonry-gallery__subtitle">
                    See the transformations our care delivers.
                </p>
            </div>

            <!-- Masonry Photo Grid -->
            <div class="masonry-gallery__grid">

                <!-- Happy Pet #1 - Wide opener -->
                <article class="gallery-item gallery-item--wide gallery-item--happy-pets">
                    <div class="gallery-item__image-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/01.jpg"
                             alt="Happy pet enjoying professional care"
                             class="gallery-item__image"
                             loading="lazy">
                        <div class="gallery-item__overlay"></div>
                        <span class="gallery-item__badge">Happy Pets</span>
                    </div>
                </article>

                <!-- Pet + Owner Bond - Square for better fit -->
                <article class="gallery-item gallery-item--square gallery-item--bond">
                    <div class="gallery-item__image-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/02.jpg"
                             alt="Strong bond between pet and owner"
                             class="gallery-item__image"
                             loading="lazy">
                        <div class="gallery-item__overlay"></div>
                        <span class="gallery-item__badge">Pet + Owner Bond</span>
                    </div>
                </article>

                <!-- Training/Care Session - Tall with better positioning -->
                <article class="gallery-item gallery-item--tall gallery-item--before-after">
                    <div class="gallery-item__image-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/03.jpg"
                             alt="Professional training and care session"
                             class="gallery-item__image"
                             loading="lazy">
                        <div class="gallery-item__overlay"></div>
                        <span class="gallery-item__badge">Training</span>
                    </div>
                </article>

                <!-- Happy Pet #2 -->
                <article class="gallery-item gallery-item--happy-pets">
                    <div class="gallery-item__image-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/04.jpg"
                             alt="Happy dog receiving care"
                             class="gallery-item__image"
                             loading="lazy">
                        <div class="gallery-item__overlay"></div>
                        <span class="gallery-item__badge">Happy Pets</span>
                    </div>
                </article>

                <!-- Mobile Service/Team -->
                <article class="gallery-item gallery-item--on-road">
                    <div class="gallery-item__image-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/05.jpg"
                             alt="Professional pet care team at work"
                             class="gallery-item__image"
                             loading="lazy">
                        <div class="gallery-item__overlay"></div>
                        <span class="gallery-item__badge">Our Team</span>
                    </div>
                </article>

                <!-- Happy Pet #3 -->
                <article class="gallery-item gallery-item--happy-pets">
                    <div class="gallery-item__image-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/06.jpg"
                             alt="Joyful pet after care session"
                             class="gallery-item__image"
                             loading="lazy">
                        <div class="gallery-item__overlay"></div>
                        <span class="gallery-item__badge">Happy Pets</span>
                    </div>
                </article>

                <!-- Training/Grooming - Square for better fit -->
                <article class="gallery-item gallery-item--square gallery-item--before-after">
                    <div class="gallery-item__image-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/07.jpg"
                             alt="Professional grooming and training"
                             class="gallery-item__image"
                             loading="lazy">
                        <div class="gallery-item__overlay"></div>
                        <span class="gallery-item__badge">Grooming</span>
                    </div>
                </article>

                <!-- Happy Pet #4 - Wide closer -->
                <article class="gallery-item gallery-item--wide gallery-item--happy-pets">
                    <div class="gallery-item__image-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/08.JPG"
                             alt="Happy pets playing together"
                             class="gallery-item__image"
                             loading="lazy">
                        <div class="gallery-item__overlay"></div>
                        <span class="gallery-item__badge">Happy Pets</span>
                    </div>
                </article>

                <!-- Bond/Care #2 - Square for better fit -->
                <article class="gallery-item gallery-item--square gallery-item--bond">
                    <div class="gallery-item__image-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/09.jpg"
                             alt="Loving care and companionship"
                             class="gallery-item__image"
                             loading="lazy">
                        <div class="gallery-item__overlay"></div>
                        <span class="gallery-item__badge">Care & Love</span>
                    </div>
                </article>

                <!-- Happy Pet #5 -->
                <article class="gallery-item gallery-item--happy-pets">
                    <div class="gallery-item__image-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/10.jpg"
                             alt="Smiling happy pet"
                             class="gallery-item__image"
                             loading="lazy">
                        <div class="gallery-item__overlay"></div>
                        <span class="gallery-item__badge">Happy Pets</span>
                    </div>
                </article>

                <!-- Service/Mobile -->
                <article class="gallery-item gallery-item--on-road">
                    <div class="gallery-item__image-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/11.jpg"
                             alt="Mobile pet care service"
                             class="gallery-item__image"
                             loading="lazy">
                        <div class="gallery-item__overlay"></div>
                        <span class="gallery-item__badge">Mobile Care</span>
                    </div>
                </article>

                <!-- Training/Professional -->
                <article class="gallery-item gallery-item--before-after">
                    <div class="gallery-item__image-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/12.jpg"
                             alt="Professional pet training"
                             class="gallery-item__image"
                             loading="lazy">
                        <div class="gallery-item__overlay"></div>
                        <span class="gallery-item__badge">Training</span>
                    </div>
                </article>

            </div>

            <!-- CTA Button -->
            <div class="masonry-gallery__cta">
                <a href="#contact" class="masonry-gallery__cta-btn">
                    See More Success Stories
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M5 12h14M12 5l7 7-7 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>

        </div>
    </section>

    <!-- Service Preview Carousel -->
    <section class="service-carousel section" id="service-carousel">
        <div class="service-carousel__header">
            <h2 class="service-carousel__title">Premium Care Services</h2>
            <p class="service-carousel__subtitle">
                Transformative care that goes beyond basic pet sitting
            </p>
        </div>

        <div class="service-carousel__scroll-container">
            <div class="service-carousel__track">

                <!-- Service 1: Luxury Pet Sitting -->
                <article class="service-card">
                    <div class="service-card__images">
                        <div class="service-card__image-wrapper" data-label="Before">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/services/service-sitting-before.png"
                                alt="Before luxury pet sitting">
                        </div>
                        <div class="service-card__image-wrapper" data-label="After">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/services/service-sitting-after.png"
                                alt="After luxury pet sitting">
                        </div>
                    </div>

                    <div class="service-card__content">
                        <div class="service-card__header">
                            <div class="service-card__icon">🏠</div>
                            <h3 class="service-card__title">Luxury Pet Sitting</h3>
                        </div>
                        <p class="service-card__description">
                            Premium in-home care with enrichment activities, detailed updates, and genuine
                            companionship.
                        </p>
                        <div class="service-card__footer">
                            <div class="service-card__price">
                                <span class="service-card__price-label">Starting at</span>
                                <span class="service-card__price-value">$45/visit</span>
                            </div>
                            <a href="#contact" class="service-card__cta">
                                Learn More
                                <svg class="service-card__cta-arrow" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor">
                                    <path d="M5 12h14M12 5l7 7-7 7" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </article>

                <!-- Service 2: Behavioral Transformation Training -->
                <article class="service-card">
                    <div class="service-card__images">
                        <div class="service-card__image-wrapper" data-label="Before">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/services/service-training-before.png"
                                alt="Before behavioral training">
                        </div>
                        <div class="service-card__image-wrapper" data-label="After">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/services/service-training-after.png"
                                alt="After behavioral training">
                        </div>
                    </div>

                    <div class="service-card__content">
                        <div class="service-card__header">
                            <div class="service-card__icon">🎓</div>
                            <h3 class="service-card__title">Behavioral Training</h3>
                        </div>
                        <p class="service-card__description">
                            Evidence-based training programs that create lasting behavioral change and strengthen your
                            bond.
                        </p>
                        <div class="service-card__footer">
                            <div class="service-card__price">
                                <span class="service-card__price-label">Starting at</span>
                                <span class="service-card__price-value">$120/session</span>
                            </div>
                            <a href="#contact" class="service-card__cta">
                                Learn More
                                <svg class="service-card__cta-arrow" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor">
                                    <path d="M5 12h14M12 5l7 7-7 7" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </article>

                <!-- Service 3: Service Dog Excellence Program -->
                <article class="service-card">
                    <div class="service-card__images">
                        <div class="service-card__image-wrapper" data-label="Before">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/services/service-otsd-before.jpg"
                                alt="Before service dog training">
                        </div>
                        <div class="service-card__image-wrapper" data-label="After">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/services/service-otsd-after.jpg"
                                alt="After service dog training">
                        </div>
                    </div>

                    <div class="service-card__content">
                        <div class="service-card__header">
                            <div class="service-card__icon">🐕‍🦺</div>
                            <h3 class="service-card__title">Service Dog Program</h3>
                        </div>
                        <p class="service-card__description">
                            Owner-trained service dog support with ADA compliance, public access prep, and task
                            training.
                        </p>
                        <div class="service-card__footer">
                            <div class="service-card__price">
                                <span class="service-card__price-label">Starting at</span>
                                <span class="service-card__price-value">$150/session</span>
                            </div>
                            <a href="#contact" class="service-card__cta">
                                Learn More
                                <svg class="service-card__cta-arrow" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor">
                                    <path d="M5 12h14M12 5l7 7-7 7" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </article>

                <!-- Service 4: Exotic & Livestock Specialist Care -->
                <article class="service-card">
                    <div class="service-card__images">
                        <div class="service-card__image-wrapper" data-label="Before">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/services/service-exotic-before.jpg"
                                alt="Before exotic pet care">
                        </div>
                        <div class="service-card__image-wrapper" data-label="After">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/services/service-exotic-after.jpg"
                                alt="After exotic pet care">
                        </div>
                    </div>

                    <div class="service-card__content">
                        <div class="service-card__header">
                            <div class="service-card__icon">🦎</div>
                            <h3 class="service-card__title">Exotic Pet Care</h3>
                        </div>
                        <p class="service-card__description">
                            Expert care for reptiles, birds, farm animals, and aquariums with specialized knowledge.
                        </p>
                        <div class="service-card__footer">
                            <div class="service-card__price">
                                <span class="service-card__price-label">Starting at</span>
                                <span class="service-card__price-value">$55/visit</span>
                            </div>
                            <a href="#contact" class="service-card__cta">
                                Learn More
                                <svg class="service-card__cta-arrow" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor">
                                    <path d="M5 12h14M12 5l7 7-7 7" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </article>

            </div>
        </div>

        <!-- Carousel Navigation -->
        <div class="service-carousel__nav service-carousel__nav--left">
            <button class="service-carousel__nav-btn" aria-label="Previous service">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M19 12H5M12 19l-7-7 7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
        </div>
        <div class="service-carousel__nav service-carousel__nav--right">
            <button class="service-carousel__nav-btn" aria-label="Next service">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M5 12h14M12 5l7 7-7 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
        </div>
    </section>

    <!-- MOVED: Mobile Pet Care now comes right after Service Carousel -->
    <section class="mobile-pet-care section" id="mobile-pet-care" aria-label="Mobile Pet Care Service">
        <div class="container">
            <div class="mobile-pet-care__wrapper">
                <!-- Left Column: Content -->
                <div class="mobile-pet-care__content">
                    <div class="mobile-pet-care__header">
                        <span class="mobile-pet-care__badge">On-The-Go Care</span>
                        <h2 class="mobile-pet-care__title">Mobile Pet Care That Comes to You</h2>
                    </div>
                    <p class="mobile-pet-care__description">
                        No more stressful car rides or unfamiliar environments. Our mobile pet care service brings professional,
                        compassionate care right to your doorstep. Whether it's routine check-ups, grooming, training sessions,
                        or specialized care, we adapt to your pet's comfort zone—your home.
                    </p>
                    <ul class="mobile-pet-care__features">
                        <li class="mobile-pet-care__feature">
                            <svg class="feature-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Fully-equipped mobile care unit</span>
                        </li>
                        <li class="mobile-pet-care__feature">
                            <svg class="feature-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Stress-free care in familiar surroundings</span>
                        </li>
                        <li class="mobile-pet-care__feature">
                            <svg class="feature-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Flexible scheduling for busy families</span>
                        </li>
                        <li class="mobile-pet-care__feature">
                            <svg class="feature-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Professional care across Maryland</span>
                        </li>
                    </ul>
                    <div class="mobile-pet-care__cta-group">
                        <a href="tel:2404154103" class="btn btn--primary">
                            Schedule Mobile Visit
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 12h14M12 5l7 7-7 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <a href="#contact" class="btn btn--ghost">Learn More</a>
                    </div>
                </div>

                <!-- Right Column: 3D Image Card -->
                <div class="mobile-pet-care__visual">
                    <div class="mobile-pet-care__card" data-tilt>
                        <div class="mobile-pet-care__card-gradient"></div>
                        <div class="mobile-pet-care__card-shine"></div>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/mobile_pet_care.png"
                             alt="Mobile Pet Care Van"
                             class="mobile-pet-care__image"
                             loading="lazy">
                        <!-- Floating badge -->
                        <div class="mobile-pet-care__floating-badge">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Service Area: Rockville & Beyond</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- OUR SIMPLE PROCESS - 3 Steps -->
    <section class="simple-process section" id="simple-process" aria-label="Our Simple Process">
        <div class="container">
            <div class="simple-process__header">
                <h2>Our Simple Process</h2>
                <p>Three easy steps from hello to happy pet</p>
            </div>

            <div class="simple-process__steps">

                <!-- Step 1: Book -->
                <article class="process-step">
                    <div class="process-step__number">1</div>
                    <div class="process-step__icon-wrapper">
                        <svg class="process-step__icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="process-step__content">
                        <h3 class="process-step__title">Book</h3>
                        <p class="process-step__description">
                            Schedule a free consultation in minutes.
                        </p>
                    </div>
                </article>

                <!-- Step 2: Care -->
                <article class="process-step">
                    <div class="process-step__number">2</div>
                    <div class="process-step__icon-wrapper">
                        <svg class="process-step__icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 14c-3.866 0-7 3.134-7 7h14c0-3.866-3.134-7-7-7z"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </div>
                    <div class="process-step__content">
                        <h3 class="process-step__title">Care</h3>
                        <p class="process-step__description">
                            We come to you for stress-free, premium care.
                        </p>
                    </div>
                </article>

                <!-- Step 3: Happy Pet -->
                <article class="process-step">
                    <div class="process-step__number">3</div>
                    <div class="process-step__icon-wrapper">
                        <svg class="process-step__icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M8 14s1.5 2 4 2 4-2 4-2"/>
                            <path d="M9 9h.01M15 9h.01"/>
                        </svg>
                    </div>
                    <div class="process-step__content">
                        <h3 class="process-step__title">Happy Pet</h3>
                        <p class="process-step__description">
                            See lasting progress and enjoy peace of mind.
                        </p>
                    </div>
                </article>

            </div>

            <div class="simple-process__trust-note">
                <p>
                    <span>No contracts</span>
                    <span>Transparent pricing</span>
                    <span>Flexible scheduling</span>
                </p>
            </div>

            <div class="simple-process__cta">
                <a href="#contact" class="btn">
                    Book Free Consultation
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M5 12h14M12 5l7 7-7 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- WHY OUR CARE WORKS - Accordion -->
    <section class="why-care-works section" id="why-care-works" aria-label="Why Our Care Works">
        <div class="container">
            <div class="why-care-works__header">
                <h2>Why Our Care Works</h2>
                <p>Science-based methods, personalized plans, proven results</p>
            </div>

            <div class="why-care-works__accordion">

                <!-- Accordion Item 1 -->
                <article class="accordion-item">
                    <button class="accordion-item__trigger" aria-expanded="false">
                        <h3 class="accordion-item__trigger-title">Behavior-First Method</h3>
                        <div class="accordion-item__trigger-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </button>
                    <div class="accordion-item__content">
                        <div class="accordion-item__content-inner">
                            <p class="accordion-item__description">
                                Positive reinforcement, desensitization, and science-based training methods that create lasting behavioral change without stress or force.
                            </p>
                        </div>
                    </div>
                </article>

                <!-- Accordion Item 2 -->
                <article class="accordion-item">
                    <button class="accordion-item__trigger" aria-expanded="false">
                        <h3 class="accordion-item__trigger-title">Personalized Plans</h3>
                        <div class="accordion-item__trigger-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </button>
                    <div class="accordion-item__content">
                        <div class="accordion-item__content-inner">
                            <p class="accordion-item__description">
                                Every pet gets a tailored program with clear weekly goals. No cookie-cutter approaches—we adapt to your pet's unique personality, history, and needs.
                            </p>
                        </div>
                    </div>
                </article>

                <!-- Accordion Item 3 -->
                <article class="accordion-item">
                    <button class="accordion-item__trigger" aria-expanded="false">
                        <h3 class="accordion-item__trigger-title">Low-Stress Mobile Care</h3>
                        <div class="accordion-item__trigger-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </button>
                    <div class="accordion-item__content">
                        <div class="accordion-item__content-inner">
                            <p class="accordion-item__description">
                                In-home visits reduce anxiety and follow Fear Free protocols. Your pet learns in their comfort zone, leading to faster progress and better retention.
                            </p>
                        </div>
                    </div>
                </article>

                <!-- Accordion Item 4 -->
                <article class="accordion-item">
                    <button class="accordion-item__trigger" aria-expanded="false">
                        <h3 class="accordion-item__trigger-title">Qualified Team</h3>
                        <div class="accordion-item__trigger-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </button>
                    <div class="accordion-item__content">
                        <div class="accordion-item__content-inner">
                            <p class="accordion-item__description">
                                Certified trainers and exotic pet specialists, fully insured and background-checked. Continuous education ensures we stay current with best practices.
                            </p>
                        </div>
                    </div>
                </article>

                <!-- Accordion Item 5 -->
                <article class="accordion-item">
                    <button class="accordion-item__trigger" aria-expanded="false">
                        <h3 class="accordion-item__trigger-title">Progress You Can See</h3>
                        <div class="accordion-item__trigger-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </button>
                    <div class="accordion-item__content">
                        <div class="accordion-item__content-inner">
                            <p class="accordion-item__description">
                                Receive video updates and detailed progress reports after every session. Track milestones, celebrate wins, and stay informed about your pet's journey.
                            </p>
                        </div>
                    </div>
                </article>

            </div>

            <div class="why-care-works__cta">
                <a href="#contact" class="btn">
                    Start Your Pet's Journey
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M5 12h14M12 5l7 7-7 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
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

    <!-- IMPROVED: Social Proof with Testimonials + Stats Combined -->
    <section class="social-proof section" id="social-proof" aria-label="Trusted by Pet Parents">
        <div class="container">
            <div class="social-proof__header">
                <h2 class="social-proof__title">Trusted by Pet Parents Across Maryland</h2>
                <p class="social-proof__subtitle">
                    Real results, real reviews, real peace of mind
                </p>
            </div>

            <!-- Two Column Layout: Testimonials LEFT + Stats RIGHT -->
            <div class="social-proof__split">

                <!-- LEFT: Testimonials -->
                <div class="social-proof__testimonials">
                    <div class="testimonials__eyebrow">
                        <span class="eyebrow-badge">Pet Parent Approved</span>
                    </div>

                    <div class="testimonial-card">
                        <div class="testimonial-card__content">
                            <p class="testimonial-card__quote">
                                "Mobile care made training stress-free. We saw changes by week two."
                            </p>
                            <div class="testimonial-card__author">
                                <div class="testimonial-card__avatar">SM</div>
                                <div class="testimonial-card__info">
                                    <strong>Sarah M.</strong>
                                    <span>Rockville, MD</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-card">
                        <div class="testimonial-card__content">
                            <p class="testimonial-card__quote">
                                "They treat my senior cat like family. Detailed updates every visit give me peace of mind."
                            </p>
                            <div class="testimonial-card__author">
                                <div class="testimonial-card__avatar">JK</div>
                                <div class="testimonial-card__info">
                                    <strong>James K.</strong>
                                    <span>Bethesda, MD</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-card">
                        <div class="testimonial-card__content">
                            <p class="testimonial-card__quote">
                                "Finally found someone who understands exotic pets. My parrot loves them!"
                            </p>
                            <div class="testimonial-card__author">
                                <div class="testimonial-card__avatar">AL</div>
                                <div class="testimonial-card__info">
                                    <strong>Anna L.</strong>
                                    <span>Silver Spring, MD</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: Stats Grid -->
                <div class="social-proof__stats">
                    <div class="social-proof__grid">
                        <!-- Stat Card 1: Google Rating -->
                        <article class="stat-card stat-card--featured" data-tilt>
                            <div class="stat-card__gradient-bg"></div>
                            <div class="stat-card__icon-wrapper">
                                <svg class="stat-card__icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"
                                          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                          class="icon-path icon-path--1"/>
                                </svg>
                            </div>
                            <div class="stat-card__content">
                                <div class="stat-card__value">
                                    <span class="stat-number" data-count-up="4.9">4.9</span>
                                    <span class="stat-unit">/5</span>
                                </div>
                                <h3 class="stat-card__label">Google Rating</h3>
                                <p class="stat-card__detail">From 250+ verified reviews</p>
                            </div>
                        </article>

                        <!-- Stat Card 2: Happy Clients -->
                        <article class="stat-card" data-tilt>
                            <div class="stat-card__gradient-bg"></div>
                            <div class="stat-card__icon-wrapper">
                                <svg class="stat-card__icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M20 21V19C20 17.9391 19.5786 16.9217 18.8284 16.1716C18.0783 15.4214 17.0609 15 16 15H8C6.93913 15 5.92172 15.4214 5.17157 16.1716C4.42143 16.9217 4 17.9391 4 19V21M16 7C16 9.20914 14.2091 11 12 11C9.79086 11 8 9.20914 8 7C8 4.79086 9.79086 3 12 3C14.2091 3 16 4.79086 16 7Z"
                                          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                          class="icon-path icon-path--2"/>
                                </svg>
                            </div>
                            <div class="stat-card__content">
                                <div class="stat-card__value">
                                    <span class="stat-number" data-count-up="250">250</span>
                                    <span class="stat-unit">+</span>
                                </div>
                                <h3 class="stat-card__label">Happy Clients</h3>
                                <p class="stat-card__detail">Families we've served</p>
                            </div>
                        </article>

                        <!-- Stat Card 3: Care Hours -->
                        <article class="stat-card" data-tilt>
                            <div class="stat-card__gradient-bg"></div>
                            <div class="stat-card__icon-wrapper">
                                <svg class="stat-card__icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"
                                          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                          class="icon-path icon-path--1"/>
                                    <path d="M12 6V12L16 14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                          class="icon-path icon-path--2"/>
                                </svg>
                            </div>
                            <div class="stat-card__content">
                                <div class="stat-card__value">
                                    <span class="stat-number" data-count-up="4000">4,000</span>
                                    <span class="stat-unit">+</span>
                                </div>
                                <h3 class="stat-card__label">Care Hours</h3>
                                <p class="stat-card__detail">Of premium pet care</p>
                            </div>
                        </article>

                        <!-- Stat Card 4: Success Rate -->
                        <article class="stat-card" data-tilt>
                            <div class="stat-card__gradient-bg"></div>
                            <div class="stat-card__icon-wrapper">
                                <svg class="stat-card__icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 12L11 14L15 10M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z"
                                          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                          class="icon-path icon-path--1"/>
                                </svg>
                            </div>
                            <div class="stat-card__content">
                                <div class="stat-card__value">
                                    <span class="stat-number" data-count-up="98">98</span>
                                    <span class="stat-unit">%</span>
                                </div>
                                <h3 class="stat-card__label">Satisfaction</h3>
                                <p class="stat-card__detail">Would recommend us</p>
                            </div>
                        </article>
                    </div>

                    <!-- Trust Badges -->
                    <div class="social-proof__trust-badges">
                        <div class="trust-badge">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-width="2"/>
                            </svg>
                            <span>ADA Compliant</span>
                        </div>
                        <div class="trust-badge">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-width="2"/>
                            </svg>
                            <span>Fully Insured</span>
                        </div>
                        <div class="trust-badge">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke-width="2"/>
                            </svg>
                            <span>Background-Checked</span>
                        </div>
                    </div>
                </div>

            </div>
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

    <!-- Conversion-Focused Footer CTA -->

    <!-- Final CTA - Enhanced -->
    <section class="section c-cta-final cta-final" id="final-cta">
        <!-- Decorative Background Elements -->
        <div class="cta-final__bg-shapes">
            <div class="cta-final__shape cta-final__shape--1"></div>
            <div class="cta-final__shape cta-final__shape--2"></div>
            <div class="cta-final__shape cta-final__shape--3"></div>
        </div>

        <!-- Floating Paw Prints -->
        <div class="cta-final__paws">
            <span class="cta-final__paw" style="--delay: 0s; --x: 10%; --y: 20%;">🐾</span>
            <span class="cta-final__paw" style="--delay: 1s; --x: 85%; --y: 15%;">🐾</span>
            <span class="cta-final__paw" style="--delay: 2s; --x: 15%; --y: 70%;">🐾</span>
            <span class="cta-final__paw" style="--delay: 1.5s; --x: 90%; --y: 75%;">🐾</span>
        </div>

        <div class="container">
            <div class="cta-final__content">
                <!-- LIMITED TIME OFFER Badge -->
                <div class="cta-final__limited-badge">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    LIMITED TIME OFFER
                </div>

                <!-- Icon Badge -->
                <div class="cta-final__badge">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>

                <!-- Main Content -->
                <div class="cta-final__text">
                    <h3 class="cta-final__title">Ready to meet your pet's new favorite people?</h3>
                    <p class="cta-final__subtitle">Join hundreds of happy pet parents who trust us with their furry family members</p>

                    <!-- Features List -->
                    <ul class="cta-final__features">
                        <li class="cta-final__feature">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <polyline points="20 6 9 17 4 12" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Free 30-minute consultation</span>
                        </li>
                        <li class="cta-final__feature">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <polyline points="20 6 9 17 4 12" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Personalized care plan</span>
                        </li>
                        <li class="cta-final__feature">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <polyline points="20 6 9 17 4 12" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>100% transparent pricing</span>
                        </li>
                    </ul>
                </div>

                <!-- CTA Buttons -->
                <div class="cta-final__actions">
                    <a href="tel:+12404184938" class="cta-final__btn cta-final__btn--primary">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="cta-final__btn-icon cta-final__btn-icon--phone">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span class="cta-final__btn-text">
                            Call Now - 10% Off First Month
                            <small class="cta-final__btn-number">(240) 418-4938</small>
                        </span>
                        <span class="cta-final__btn-shine"></span>
                    </a>
                    <a href="#contact" class="cta-final__btn cta-final__btn--secondary">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="cta-final__btn-icon cta-final__btn-icon--calendar">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2" stroke-width="2"/>
                            <line x1="16" y1="2" x2="16" y2="6" stroke-width="2" stroke-linecap="round"/>
                            <line x1="8" y1="2" x2="8" y2="6" stroke-width="2" stroke-linecap="round"/>
                            <line x1="3" y1="10" x2="21" y2="10" stroke-width="2"/>
                        </svg>
                        Book Free Consultation
                        <span class="cta-final__btn-shine"></span>
                    </a>
                </div>

                <!-- Trust Indicators -->
                <div class="cta-final__trust">
                    <div class="cta-final__trust-item">
                        <span class="cta-final__trust-icon">⭐</span>
                        <span class="cta-final__trust-text">4.9/5 Rating</span>
                    </div>
                    <div class="cta-final__trust-item">
                        <span class="cta-final__trust-icon">✓</span>
                        <span class="cta-final__trust-text">250+ Reviews</span>
                    </div>
                    <div class="cta-final__trust-item">
                        <span class="cta-final__trust-icon">🏆</span>
                        <span class="cta-final__trust-text">Award Winning</span>
                    </div>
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


