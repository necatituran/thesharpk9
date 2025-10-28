<?php
/**
 * Template Name: Our Services
 * Description: Premium pet care services with claymorphism design
 */
get_header(); ?>

<main class="page page--our-services">

    <!-- 1. HERO SECTION - Premium Pet & Owner Connection -->
    <section class="services-hero" id="services-hero">
        <!-- Soft Gradient Background Orbs -->
        <div class="aurora-orb aurora-orb--1" aria-hidden="true"></div>
        <div class="aurora-orb aurora-orb--2" aria-hidden="true"></div>
        <div class="aurora-orb aurora-orb--3" aria-hidden="true"></div>

        <div class="container">
            <!-- Left: Image with Pet, Owner & Service Cues -->
            <div class="services-hero__image-side">
                <div class="services-hero__image-wrapper">
                    <!-- Main Hero Image: Happy Pet + Owner with Service Context -->
                    <img
                        src="<?php echo get_template_directory_uri(); ?>/assets/images/dog_training_1.jpg"
                        alt="Happy dog with owner receiving professional pet care services"
                        class="services-hero__main-image"
                    >

                    <!-- Floating Service Badges -->
                    <div class="services-hero__badge services-hero__badge--1">
                        <svg class="badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span class="badge-text">ADA Certified</span>
                    </div>

                    <div class="services-hero__badge services-hero__badge--2">
                        <svg class="badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span class="badge-text">24/7 Care</span>
                    </div>

                    <div class="services-hero__badge services-hero__badge--3">
                        <svg class="badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span class="badge-text">Expert Trainers</span>
                    </div>

                    <!-- Decorative Paw Trail -->
                    <div class="services-hero__paw-decoration" aria-hidden="true">
                        <span class="paw">🐾</span>
                        <span class="paw">🐾</span>
                        <span class="paw">🐾</span>
                    </div>
                </div>
            </div>

            <!-- Right: Content with Title, Subtitle & CTA -->
            <div class="services-hero__content">
                <span class="services-hero__eyebrow">
                    <svg class="eyebrow-icon" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                    </svg>
                    PREMIUM PET CARE SERVICES
                </span>
                <h1 class="services-hero__title">
                    <span class="green-word">Expert Care</span> for <span class="gold-word">Every Pet,</span> <span class="green-word">Every Need</span>
                </h1>
                <p class="services-hero__subtitle">
                    From service dog training to exotic pet care, we provide professional, science-based services
                    designed to strengthen the bond between you and your pet while ensuring their health, happiness, and well-being.
                </p>

                <!-- Service Highlights -->
                <div class="services-hero__highlights">
                    <div class="highlight-item">
                        <svg class="highlight-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M5 13l4 4L19 7" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Service Dog Training</span>
                    </div>
                    <div class="highlight-item">
                        <svg class="highlight-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M5 13l4 4L19 7" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Exotic Pet Specialists</span>
                    </div>
                    <div class="highlight-item">
                        <svg class="highlight-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M5 13l4 4L19 7" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Mobile Care Available</span>
                    </div>
                </div>

                <div class="services-hero__cta">
                    <a href="tel:2404154103" class="btn btn--primary btn--lg">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" stroke-width="2" />
                        </svg>
                        Book Free Consultation
                    </a>
                    <a href="#service-categories" class="btn btn--secondary btn--lg">
                        Explore Services
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M19 14l-7 7m0 0l-7-7m7 7V3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Bottom Wave -->
        <div class="wave wave--bottom" aria-hidden="true">
            <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
                <path d="M0,64 C240,96 480,0 720,32 C960,64 1200,112 1440,80 L1440,120 L0,120 Z" fill="currentColor"></path>
            </svg>
        </div>
    </section>

    <!-- 2. SERVICE CATEGORIES OVERVIEW (4-Box Grid) -->
    <section class="service-categories section" id="service-categories">
        <div class="container">
            <div class="service-categories__header">
                <h2 class="service-categories__title">Our Core Services</h2>
                <p class="service-categories__subtitle">Expert care in four specialized areas</p>
            </div>

            <div class="service-categories__grid">

                <!-- Category 1: Service Dog Training -->
                <article class="service-category-card" data-tilt>
                    <div class="service-category-card__gradient"></div>
                    <div class="service-category-card__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"
                                stroke-width="2" />
                        </svg>
                    </div>
                    <div class="service-category-card__image-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/doggy_1.jpg"
                            alt="Service Dog Training" loading="lazy">
                    </div>
                    <div class="service-category-card__content">
                        <h3 class="service-category-card__title">Service Dog Training</h3>
                        <p class="service-category-card__description">
                            ADA compliant, public access, task training.
                        </p>
                        <a href="#service-dog-training" class="service-category-card__link">
                            Learn More
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 12h14M12 5l7 7-7 7" stroke-width="2" />
                            </svg>
                        </a>
                    </div>
                </article>

                <!-- Category 2: Exotic Pet Care -->
                <article class="service-category-card" data-tilt>
                    <div class="service-category-card__gradient"></div>
                    <div class="service-category-card__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
                                stroke-width="2" />
                        </svg>
                    </div>
                    <div class="service-category-card__image-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/exotic_pet_2.jpg"
                            alt="Exotic Pet Care" loading="lazy">
                    </div>
                    <div class="service-category-card__content">
                        <h3 class="service-category-card__title">Exotic Pet Care</h3>
                        <p class="service-category-card__description">
                            Expert care for reptiles, birds, aquariums.
                        </p>
                        <a href="#exotic-pet-care" class="service-category-card__link">
                            Learn More
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 12h14M12 5l7 7-7 7" stroke-width="2" />
                            </svg>
                        </a>
                    </div>
                </article>

                <!-- Category 3: Behavioral Training -->
                <article class="service-category-card" data-tilt>
                    <div class="service-category-card__gradient"></div>
                    <div class="service-category-card__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path
                                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"
                                stroke-width="2" />
                        </svg>
                    </div>
                    <div class="service-category-card__image-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/behavioral_training.jpg"
                            alt="Behavioral Training" loading="lazy">
                    </div>
                    <div class="service-category-card__content">
                        <h3 class="service-category-card__title">Behavioral Training</h3>
                        <p class="service-category-card__description">
                            Science-based methods for lasting change.
                        </p>
                        <a href="#behavioral-training" class="service-category-card__link">
                            Learn More
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 12h14M12 5l7 7-7 7" stroke-width="2" />
                            </svg>
                        </a>
                    </div>
                </article>

                <!-- Category 4: Luxury Pet Sitting -->
                <article class="service-category-card" data-tilt>
                    <div class="service-category-card__gradient"></div>
                    <div class="service-category-card__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                                stroke-width="2" />
                        </svg>
                    </div>
                    <div class="service-category-card__image-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/luxury_pet_sitting.jpg"
                            alt="Luxury Pet Sitting" loading="lazy">
                    </div>
                    <div class="service-category-card__content">
                        <h3 class="service-category-card__title">Luxury Pet Sitting</h3>
                        <p class="service-category-card__description">
                            Trusted, premium in-home sitting & wellness.
                        </p>
                        <a href="#luxury-pet-sitting" class="service-category-card__link">
                            Learn More
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 12h14M12 5l7 7-7 7" stroke-width="2" />
                            </svg>
                        </a>
                    </div>
                </article>

            </div>
        </div>
    </section>

    <!-- 3. INDIVIDUAL SERVICE DETAIL BLOCKS -->

    <!-- Service Detail: Service Dog Training -->
    <section class="service-detail" id="service-dog-training" data-theme="sage">
        <div class="container">
            <div class="service-detail__wrapper">
                <div class="service-detail__image" data-tilt>
                    <div class="service-detail__image-card">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/services/service-otsd-after.jpg"
                            alt="Service Dog Training" loading="lazy">
                        <div class="service-detail__image-badge">
                            <svg class="badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>ADA Compliant</span>
                        </div>
                    </div>
                </div>
                <div class="service-detail__content">
                    <h2 class="service-detail__title">Service Dog Training</h2>
                    <p class="service-detail__pitch">
                        Helping you train with ADA compliance and confidence.
                    </p>
                    <ul class="service-detail__benefits">
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 13l4 4L19 7" stroke-width="2.5" />
                            </svg>
                            Public access preparation
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 13l4 4L19 7" stroke-width="2.5" />
                            </svg>
                            Task-specific training
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 13l4 4L19 7" stroke-width="2.5" />
                            </svg>
                            Owner-supported methods
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 13l4 4L19 7" stroke-width="2.5" />
                            </svg>
                            Ongoing handler support
                        </li>
                    </ul>
                    <div class="service-detail__actions">
                        <a href="tel:2404154103" class="btn btn--primary btn--pricing">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" width="20" height="20">
                                <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" stroke-width="2" />
                            </svg>
                            Call for Pricing
                        </a>
                        <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn--secondary">
                            Book Session
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 12h14M12 5l7 7-7 7" stroke-width="2" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Service Detail: Exotic Pet Care -->
    <section class="service-detail" id="exotic-pet-care" data-theme="gold">
        <div class="container">
            <div class="service-detail__wrapper service-detail__wrapper--reverse">
                <div class="service-detail__image" data-tilt>
                    <div class="service-detail__image-card">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/services/service-exotic-after.jpg"
                            alt="Exotic Pet Care" loading="lazy">
                        <div class="service-detail__image-badge">
                            <svg class="badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Specialist Care</span>
                        </div>
                    </div>
                </div>
                <div class="service-detail__content">
                    <h2 class="service-detail__title">Exotic Pet Care</h2>
                    <p class="service-detail__pitch">
                        Expert care for the pets that need specialized knowledge.
                    </p>
                    <ul class="service-detail__benefits">
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 13l4 4L19 7" stroke-width="2.5" />
                            </svg>
                            Reptile & amphibian care
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 13l4 4L19 7" stroke-width="2.5" />
                            </svg>
                            Avian specialists
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 13l4 4L19 7" stroke-width="2.5" />
                            </svg>
                            Aquarium maintenance
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 13l4 4L19 7" stroke-width="2.5" />
                            </svg>
                            Farm animal welfare
                        </li>
                    </ul>
                    <div class="service-detail__actions">
                        <a href="tel:2404154103" class="btn btn--primary btn--pricing">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" width="20" height="20">
                                <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" stroke-width="2" />
                            </svg>
                            Call for Pricing
                        </a>
                        <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn--secondary">
                            Book Session
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 12h14M12 5l7 7-7 7" stroke-width="2" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Service Detail: Behavioral Training -->
    <section class="service-detail" id="behavioral-training" data-theme="sage">
        <div class="container">
            <div class="service-detail__wrapper">
                <div class="service-detail__image" data-tilt>
                    <div class="service-detail__image-card">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/services/service-training-after.png"
                            alt="Behavioral Training" loading="lazy">
                        <div class="service-detail__image-badge">
                            <span>Science-Based</span>
                        </div>
                    </div>
                </div>
                <div class="service-detail__content">
                    <h2 class="service-detail__title">Behavioral Training</h2>
                    <p class="service-detail__pitch">
                        Transform behavior issues into lasting positive habits.
                    </p>
                    <ul class="service-detail__benefits">
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 13l4 4L19 7" stroke-width="2.5" />
                            </svg>
                            Positive reinforcement methods
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 13l4 4L19 7" stroke-width="2.5" />
                            </svg>
                            Anxiety & reactivity solutions
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 13l4 4L19 7" stroke-width="2.5" />
                            </svg>
                            Fear-free protocols
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 13l4 4L19 7" stroke-width="2.5" />
                            </svg>
                            Personalized training plans
                        </li>
                    </ul>
                    <div class="service-detail__actions">
                        <a href="tel:2404154103" class="btn btn--primary btn--pricing">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" width="20" height="20">
                                <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" stroke-width="2" />
                            </svg>
                            Call for Pricing
                        </a>
                        <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn--secondary">
                            Book Session
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 12h14M12 5l7 7-7 7" stroke-width="2" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Service Detail: Luxury Pet Sitting -->
    <section class="service-detail" id="luxury-pet-sitting" data-theme="gold">
        <div class="container">
            <div class="service-detail__wrapper service-detail__wrapper--reverse">
                <div class="service-detail__image" data-tilt>
                    <div class="service-detail__image-card">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/services/service-sitting-after.png"
                            alt="Luxury Pet Sitting" loading="lazy">
                        <div class="service-detail__image-badge">
                            <span>Premium Care</span>
                        </div>
                    </div>
                </div>
                <div class="service-detail__content">
                    <h2 class="service-detail__title">Luxury Pet Sitting</h2>
                    <p class="service-detail__pitch">
                        Trusted in-home care with love, enrichment, and peace of mind.
                    </p>
                    <ul class="service-detail__benefits">
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 13l4 4L19 7" stroke-width="2.5" />
                            </svg>
                            Daily photo & video updates
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 13l4 4L19 7" stroke-width="2.5" />
                            </svg>
                            Medication administration
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 13l4 4L19 7" stroke-width="2.5" />
                            </svg>
                            Enrichment activities
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 13l4 4L19 7" stroke-width="2.5" />
                            </svg>
                            Background-checked sitters
                        </li>
                    </ul>
                    <div class="service-detail__actions">
                        <a href="tel:2404154103" class="btn btn--primary btn--pricing">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" width="20" height="20">
                                <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" stroke-width="2" />
                            </svg>
                            Call for Pricing
                        </a>
                        <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn--secondary">
                            Book Session
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 12h14M12 5l7 7-7 7" stroke-width="2" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. BEFORE/AFTER GALLERY -->
    <section class="before-after-gallery section" id="before-after">
        <div class="container">
            <div class="before-after-gallery__header">
                <h2 class="before-after-gallery__title">See the Difference Our Training Makes</h2>
                <p class="before-after-gallery__subtitle">Real transformations, real results</p>
            </div>

            <div class="before-after-gallery__grid">

                <!-- Before/After Item 1 -->
                <article class="before-after-item" data-tilt>
                    <div class="before-after-item__images">
                        <div class="before-after-item__image before-after-item__image--before">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/services/service-training-before.png"
                                alt="Before training" loading="lazy">
                            <span class="before-after-item__label before-after-item__label--before">Before</span>
                        </div>
                        <div class="before-after-item__image before-after-item__image--after">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/services/service-training-after.png"
                                alt="After training" loading="lazy">
                            <span class="before-after-item__label before-after-item__label--after">After</span>
                        </div>
                    </div>
                    <div class="before-after-item__content">
                        <h3 class="before-after-item__title">Reactivity to Calm Focus</h3>
                        <p class="before-after-item__duration">8 weeks</p>
                    </div>
                </article>

                <!-- Before/After Item 2 -->
                <article class="before-after-item" data-tilt>
                    <div class="before-after-item__images">
                        <div class="before-after-item__image before-after-item__image--before">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/services/service-sitting-before.png"
                                alt="Before care" loading="lazy">
                            <span class="before-after-item__label before-after-item__label--before">Before</span>
                        </div>
                        <div class="before-after-item__image before-after-item__image--after">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/services/service-sitting-after.png"
                                alt="After care" loading="lazy">
                            <span class="before-after-item__label before-after-item__label--after">After</span>
                        </div>
                    </div>
                    <div class="before-after-item__content">
                        <h3 class="before-after-item__title">Anxious to Confident</h3>
                        <p class="before-after-item__duration">4 weeks</p>
                    </div>
                </article>

            </div>
        </div>
    </section>

    <!-- 5. TRUST & PROOF SECTION -->
    <section class="trust-proof section" id="trust-proof">
        <div class="container">
            <div class="trust-proof__wrapper">

                <!-- Left: Reviews -->
                <div class="trust-proof__reviews">
                    <h3 class="trust-proof__reviews-title">What Pet Parents Say</h3>

                    <div class="trust-proof__review-card" data-tilt>
                        <div class="trust-proof__review-stars">⭐⭐⭐⭐⭐</div>
                        <p class="trust-proof__review-text">
                            "The service dog training changed our lives. Professional, compassionate, and thorough."
                        </p>
                        <div class="trust-proof__review-author">
                            <img src="https://i.pravatar.cc/150?img=20" alt="Lisa M." loading="lazy">
                            <div>
                                <strong>Lisa M.</strong>
                                <span>Frederick, MD</span>
                            </div>
                        </div>
                    </div>

                    <div class="trust-proof__review-card" data-tilt>
                        <div class="trust-proof__review-stars">⭐⭐⭐⭐⭐</div>
                        <p class="trust-proof__review-text">
                            "Finally found someone who understands my parrot's needs. Truly exotic pet experts!"
                        </p>
                        <div class="trust-proof__review-author">
                            <img src="https://i.pravatar.cc/150?img=30" alt="David K." loading="lazy">
                            <div>
                                <strong>David K.</strong>
                                <span>Annapolis, MD</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Numbers & Badges -->
                <div class="trust-proof__stats">
                    <h3 class="trust-proof__stats-title">Proven Excellence</h3>

                    <div class="trust-proof__stat-grid">
                        <div class="trust-proof__stat" data-tilt>
                            <div class="trust-proof__stat-number">4,000+</div>
                            <div class="trust-proof__stat-label">Training Sessions</div>
                        </div>
                        <div class="trust-proof__stat" data-tilt>
                            <div class="trust-proof__stat-number">98%</div>
                            <div class="trust-proof__stat-label">Satisfaction Rate</div>
                        </div>
                        <div class="trust-proof__stat" data-tilt>
                            <div class="trust-proof__stat-number">250+</div>
                            <div class="trust-proof__stat-label">Happy Families</div>
                        </div>
                        <div class="trust-proof__stat" data-tilt>
                            <div class="trust-proof__stat-number">5★</div>
                            <div class="trust-proof__stat-label">Average Rating</div>
                        </div>
                    </div>

                    <div class="trust-proof__badges">
                        <div class="trust-proof__badge">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"
                                    stroke-width="2" />
                            </svg>
                            <span>ADA Certified</span>
                        </div>
                        <div class="trust-proof__badge">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"
                                    stroke-width="2" />
                            </svg>
                            <span>Fully Insured</span>
                        </div>
                        <div class="trust-proof__badge">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                                    stroke-width="2" />
                            </svg>
                            <span>Background-Checked</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 6. FAQ SECTION -->
    <section class="services-faq section" id="services-faq">
        <div class="container">
            <div class="services-faq__header">
                <h2 class="services-faq__title">Frequently Asked Questions</h2>
                <p class="services-faq__subtitle">Everything you need to know about our services</p>
            </div>

            <div class="services-faq__accordion">

                <div class="faq-item">
                    <button class="faq-item__trigger" aria-expanded="false">
                        <h3 class="faq-item__question">How long does training take?</h3>
                        <span class="faq-item__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M19 9l-7 7-7-7" stroke-width="2.5" />
                            </svg>
                        </span>
                    </button>
                    <div class="faq-item__answer">
                        <div class="faq-item__answer-inner">
                            <p>Most programs show results in 2–4 weeks with consistent practice. Service dog training
                                typically takes 3–6 months for full certification depending on the tasks required.</p>
                        </div>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-item__trigger" aria-expanded="false">
                        <h3 class="faq-item__question">Do you handle aggressive dogs?</h3>
                        <span class="faq-item__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M19 9l-7 7-7-7" stroke-width="2.5" />
                            </svg>
                        </span>
                    </button>
                    <div class="faq-item__answer">
                        <div class="faq-item__answer-inner">
                            <p>Yes, with behavior-first, fear-free protocols. We assess each case individually and
                                create customized training plans that prioritize safety and positive reinforcement.</p>
                        </div>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-item__trigger" aria-expanded="false">
                        <h3 class="faq-item__question">Can you care for exotic pets?</h3>
                        <span class="faq-item__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M19 9l-7 7-7-7" stroke-width="2.5" />
                            </svg>
                        </span>
                    </button>
                    <div class="faq-item__answer">
                        <div class="faq-item__answer-inner">
                            <p>Absolutely! We have specialists experienced with reptiles, amphibians, birds, small
                                mammals, aquarium maintenance, and farm animals. Each exotic pet gets specialized care
                                tailored to their unique needs.</p>
                        </div>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-item__trigger" aria-expanded="false">
                        <h3 class="faq-item__question">What areas do you serve?</h3>
                        <span class="faq-item__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M19 9l-7 7-7-7" stroke-width="2.5" />
                            </svg>
                        </span>
                    </button>
                    <div class="faq-item__answer">
                        <div class="faq-item__answer-inner">
                            <p>We serve all of Maryland including Rockville, Bethesda, Silver Spring, Frederick,
                                Annapolis, Baltimore, and surrounding counties. Mobile care brings our services directly
                                to your home!</p>
                        </div>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-item__trigger" aria-expanded="false">
                        <h3 class="faq-item__question">Do you offer emergency services?</h3>
                        <span class="faq-item__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M19 9l-7 7-7-7" stroke-width="2.5" />
                            </svg>
                        </span>
                    </button>
                    <div class="faq-item__answer">
                        <div class="faq-item__answer-inner">
                            <p>Yes! We offer 24/7 emergency support for existing clients. For urgent care needs, call us
                                directly at (240) 415-4103.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 7. FINAL CTA BANNER -->
    <section class="services-final-cta section" id="services-final-cta">
        <!-- Floating particles -->
        <div class="cta-final__floating-items">
            <div class="cta-final__floating-item cta-final__floating-item--paw-1" data-float-item></div>
            <div class="cta-final__floating-item cta-final__floating-item--bone-1" data-float-item></div>
            <div class="cta-final__floating-item cta-final__floating-item--ball-1" data-float-item></div>
            <div class="cta-final__floating-item cta-final__floating-item--paw-2" data-float-item></div>
            <div class="cta-final__floating-item cta-final__floating-item--ball-2" data-float-item></div>
        </div>

        <div class="container">
            <div class="services-final-cta__content">
                <h2 class="services-final-cta__title">Your Pet Deserves the Best Care</h2>
                <p class="services-final-cta__subtitle">
                    Book a free consultation today and see real results
                </p>
                <div class="services-final-cta__actions">
                    <a href="tel:2404154103" class="btn btn--primary btn--lg">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"
                                stroke-width="2" />
                        </svg>
                        Call (240) 415-4103
                    </a>
                    <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn--secondary btn--lg">
                        Book Free Consultation
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M5 12h14M12 5l7 7-7 7" stroke-width="2" />
                        </svg>
                    </a>
                </div>

                <!-- Trust badges -->
                <div class="services-final-cta__trust">
                    <div class="services-final-cta__trust-item">
                        <span>⭐ 4.9/5 Rating</span>
                    </div>
                    <div class="services-final-cta__trust-item">
                        <span>✓ 250+ Reviews</span>
                    </div>
                    <div class="services-final-cta__trust-item">
                        <span>🏆 ADA Certified</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>