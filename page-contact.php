<?php
/**
 * Template Name: Contact Page
 * Description: Contact form and information page
 */

get_header();
?>

<main class="contact-page">
    <!-- Animated Background Elements -->
    <div class="contact-bg-elements" aria-hidden="true">
        <div class="contact-bg-gradient"></div>
        <div class="contact-bg-paws">
            <span class="paw-icon">🐾</span>
            <span class="paw-icon">🐾</span>
            <span class="paw-icon">🐾</span>
            <span class="paw-icon">🐾</span>
            <span class="paw-icon">🐾</span>
        </div>
    </div>

    <div class="container">

        <!-- Enhanced Hero Header -->
        <header class="contact-page__hero">
            <span class="contact-page__eyebrow">Let's Talk</span>
            <h1 class="contact-page__title">
                <span class="contact-page__title-main">Let's Care</span>
                <span class="contact-page__title-sub">for Your Pets Together</span>
            </h1>
            <p class="contact-page__subtitle">
                Whether you need daily pet care, professional training, or specialized exotic animal services—we're here
                to help.
            </p>
            <a href="#contact-form" class="contact-page__hero-cta btn btn--gold">
                Get in Touch
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M19 14l-7 7m0 0l-7-7m7 7V3" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        </header>

        <!-- Contact Grid -->
        <div class="contact-grid">

            <!-- Contact Form -->
            <div class="contact-grid__form" id="contact-form">
                <div class="contact-card contact-card--form">
                    <div class="contact-card__header">
                        <div class="contact-card__icon contact-card__icon--large">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="contact-card__title">Send Us a Message</h2>
                            <p class="contact-card__subtitle">We'll respond within 24 hours</p>
                        </div>
                    </div>

                    <form class="contact-form" method="post"
                        action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <input type="hidden" name="action" value="contact_form_submission">
                        <?php wp_nonce_field('contact_form_nonce', 'contact_nonce'); ?>

                        <div class="contact-form__row">
                            <div class="contact-form__field">
                                <label for="contact-name" class="contact-form__label">Your Name *</label>
                                <input type="text" id="contact-name" name="contact_name" class="contact-form__input"
                                    required placeholder="John Doe">
                            </div>

                            <div class="contact-form__field">
                                <label for="contact-email" class="contact-form__label">Email Address *</label>
                                <input type="email" id="contact-email" name="contact_email" class="contact-form__input"
                                    required placeholder="john@example.com">
                            </div>
                        </div>

                        <div class="contact-form__row">
                            <div class="contact-form__field">
                                <label for="contact-phone" class="contact-form__label">Phone Number</label>
                                <input type="tel" id="contact-phone" name="contact_phone" class="contact-form__input"
                                    placeholder="(555) 123-4567">
                            </div>

                            <div class="contact-form__field">
                                <label for="contact-service" class="contact-form__label">Service Interested In *</label>
                                <select id="contact-service" name="contact_service" class="contact-form__select"
                                    required>
                                    <option value="">Select a service...</option>
                                    <option value="Pet Care">Pet Care / Pet Sitting</option>
                                    <option value="Exotic Animal Care">Exotic Animal Care</option>
                                    <option value="Dog Training">Private Dog Training</option>
                                    <option value="OTSD Support">OTSD Support</option>
                                    <option value="Livestock Care">Livestock Care</option>
                                    <option value="Aquarium Cleaning">Aquarium Cleaning</option>
                                    <option value="Other">Other / Not Sure</option>
                                </select>
                            </div>
                        </div>

                        <div class="contact-form__field">
                            <label for="contact-pet-type" class="contact-form__label">What type of pet(s) do you
                                have?</label>
                            <input type="text" id="contact-pet-type" name="contact_pet_type" class="contact-form__input"
                                placeholder="e.g., Dog, Cat, Bearded Dragon, Parrot">
                        </div>

                        <div class="contact-form__field">
                            <label for="contact-message" class="contact-form__label">Your Message *</label>
                            <textarea id="contact-message" name="contact_message" class="contact-form__textarea"
                                rows="5" required
                                placeholder="Tell us about your pet care needs, training goals, or any questions..."></textarea>
                        </div>

                        <button type="submit" class="contact-form__submit btn btn--gold">
                            <span class="btn-text">Send Message</span>
                            <span class="btn-loader">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M5 12h14M12 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Contact Info Cards -->
            <aside class="contact-grid__info">

                <!-- Email Card -->
                <div class="contact-card contact-card--email">
                    <div class="contact-card__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="contact-card__title">Email Us</h3>
                    <p class="contact-card__text">
                        <a href="mailto:info@thesharpk9.com">info@thesharpk9.com</a>
                    </p>
                    <p class="contact-card__meta">Response within 24 hours</p>
                </div>

                <!-- Phone Card -->
                <div class="contact-card contact-card--phone">
                    <div class="contact-card__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                    </div>
                    <h3 class="contact-card__title">Call Us</h3>
                    <p class="contact-card__text">
                        <a href="tel:+12404154103">(240) 415-4103</a>
                    </p>
                    <p class="contact-card__meta">Mon-Sat: 8am - 8pm EST</p>
                </div>

                <!-- Location Card -->
                <div class="contact-card contact-card--location">
                    <div class="contact-card__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="contact-card__title">Service Area</h3>
                    <p class="contact-card__text">Washington DC Metro</p>
                    <p class="contact-card__meta">DC, MD, Northern VA</p>
                </div>

                <!-- What to Expect Card -->
                <div class="contact-card contact-card--expect">
                    <h3 class="contact-card__title">What to Expect</h3>
                    <ul class="contact-expect-list">
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                            Response within 24 hours
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                            Free consultation call
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                            Custom care plan
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                            Flexible scheduling
                        </li>
                    </ul>
                </div>

            </aside>

        </div>

        <!-- FAQ Accordion Section -->
        <section class="contact-faq">
            <h2 class="contact-faq__title">Frequently Asked Questions</h2>
            <p class="contact-faq__subtitle">Find quick answers to common questions</p>

            <div class="faq-accordion">

                <div class="faq-item">
                    <button class="faq-item__trigger" aria-expanded="false">
                        <span class="faq-item__icon">🚑</span>
                        <span class="faq-item__question">Do you offer emergency pet care?</span>
                        <svg class="faq-item__arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </button>
                    <div class="faq-item__content">
                        <p>Yes! We understand emergencies happen. Contact us immediately and we'll do our best to
                            accommodate urgent requests for existing clients.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-item__trigger" aria-expanded="false">
                        <span class="faq-item__icon">📍</span>
                        <span class="faq-item__question">What areas do you serve?</span>
                        <svg class="faq-item__arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </button>
                    <div class="faq-item__content">
                        <p>We serve the entire DC Metro area including Washington DC, Maryland, and Northern Virginia.
                            Contact us to confirm service in your specific location.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-item__trigger" aria-expanded="false">
                        <span class="faq-item__icon">✅</span>
                        <span class="faq-item__question">Are you insured and bonded?</span>
                        <svg class="faq-item__arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </button>
                    <div class="faq-item__content">
                        <p>Absolutely. We carry full liability insurance and are bonded for your peace of mind. All our
                            team members are background-checked and certified.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-item__trigger" aria-expanded="false">
                        <span class="faq-item__icon">👋</span>
                        <span class="faq-item__question">Can I meet the caretaker before booking?</span>
                        <svg class="faq-item__arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </button>
                    <div class="faq-item__content">
                        <p>Yes! We always arrange a meet-and-greet before your first service. This allows you, your
                            pets, and our caretaker to get acquainted.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-item__trigger" aria-expanded="false">
                        <span class="faq-item__icon">💊</span>
                        <span class="faq-item__question">What if my pet has special needs?</span>
                        <svg class="faq-item__arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </button>
                    <div class="faq-item__content">
                        <p>We specialize in pets with unique requirements! From medication administration to specialized
                            diets and handling techniques, we're experienced with high-maintenance care.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-item__trigger" aria-expanded="false">
                        <span class="faq-item__icon">📅</span>
                        <span class="faq-item__question">How far in advance should I book?</span>
                        <svg class="faq-item__arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </button>
                    <div class="faq-item__content">
                        <p>We recommend booking at least 1-2 weeks in advance, especially during holidays. However,
                            we'll do our best to accommodate last-minute requests when possible.</p>
                    </div>
                </div>

            </div>
        </section>

    </div>
</main>

<?php get_footer(); ?>