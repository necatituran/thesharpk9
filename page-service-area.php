<?php
/**
 * Template Name: Service Area
 * Description: Our service coverage areas
 */

get_header(); ?>

<main class="service-areas-page">
    <!-- Animated Background Elements -->
    <div class="service-areas-bg-elements" aria-hidden="true">
        <div class="service-areas-bg-gradient"></div>
        <div class="service-areas-bg-paws">
            <span class="paw-icon">🐾</span>
            <span class="paw-icon">🐾</span>
            <span class="paw-icon">🐾</span>
            <span class="paw-icon">🐾</span>
        </div>
    </div>

    <div class="container">
        <!-- Hero Header -->
        <header class="service-areas-page__hero">
            <span class="service-areas-page__eyebrow">Where We Serve</span>
            <h1 class="service-areas-page__title">
                <span class="service-areas-page__title-main">Service Areas</span>
                <span class="service-areas-page__title-sub">Caring for Pets Across the Region</span>
            </h1>
            <p class="service-areas-page__subtitle">
                We proudly provide professional pet care, training, and exotic animal services across Maryland, Pennsylvania, Virginia, and West Virginia.
            </p>
        </header>

        <!-- Service Areas Grid -->
        <div class="service-areas-grid">

            <!-- Maryland -->
            <div class="service-area-card">
                <div class="service-area-card__header">
                    <div class="service-area-card__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>
                            <circle cx="12" cy="9" r="2.5"/>
                        </svg>
                    </div>
                    <div class="service-area-card__state">
                        <h2 class="service-area-card__title">Maryland</h2>
                        <span class="service-area-card__abbr">MD</span>
                    </div>
                </div>
                <ul class="service-area-card__cities">
                    <li>Frederick</li>
                    <li>Monrovia</li>
                    <li>Mount Airy</li>
                    <li>Damascus</li>
                    <li>Hagerstown</li>
                    <li>Boonsboro</li>
                    <li>Ellicott City</li>
                    <li>Thurmond</li>
                    <li>Urbana</li>
                    <li>Germantown</li>
                    <li>Gaithersburg</li>
                    <li>Rockville</li>
                    <li>Point of Rocks</li>
                    <li>Clarksburg</li>
                    <li>Westminster</li>
                    <li>Eldersburg</li>
                    <li>Sykesville</li>
                    <li>Middletown</li>
                </ul>
            </div>

            <!-- Pennsylvania -->
            <div class="service-area-card">
                <div class="service-area-card__header">
                    <div class="service-area-card__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>
                            <circle cx="12" cy="9" r="2.5"/>
                        </svg>
                    </div>
                    <div class="service-area-card__state">
                        <h2 class="service-area-card__title">Pennsylvania</h2>
                        <span class="service-area-card__abbr">PA</span>
                    </div>
                </div>
                <ul class="service-area-card__cities">
                    <li>Chambersburg</li>
                    <li>Waynesboro</li>
                </ul>
            </div>

            <!-- Virginia -->
            <div class="service-area-card">
                <div class="service-area-card__header">
                    <div class="service-area-card__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>
                            <circle cx="12" cy="9" r="2.5"/>
                        </svg>
                    </div>
                    <div class="service-area-card__state">
                        <h2 class="service-area-card__title">Virginia</h2>
                        <span class="service-area-card__abbr">VA</span>
                    </div>
                </div>
                <ul class="service-area-card__cities">
                    <li>Leesburg</li>
                    <li>Lovettsville</li>
                </ul>
            </div>

            <!-- West Virginia -->
            <div class="service-area-card">
                <div class="service-area-card__header">
                    <div class="service-area-card__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>
                            <circle cx="12" cy="9" r="2.5"/>
                        </svg>
                    </div>
                    <div class="service-area-card__state">
                        <h2 class="service-area-card__title">West Virginia</h2>
                        <span class="service-area-card__abbr">WV</span>
                    </div>
                </div>
                <ul class="service-area-card__cities">
                    <li>Harper's Ferry</li>
                </ul>
            </div>

        </div>

        <!-- CTA Section -->
        <div class="service-areas-cta">
            <div class="service-areas-cta__content">
                <h3 class="service-areas-cta__title">Don't See Your Location?</h3>
                <p class="service-areas-cta__text">
                    We're always expanding our service areas. Contact us to see if we can help with your pet care needs.
                </p>
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn--gold">
                    Get in Touch
                </a>
            </div>
        </div>

    </div>
</main>

<?php get_footer(); ?>
