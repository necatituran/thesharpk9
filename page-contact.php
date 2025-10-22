<?php /* Template Name: Contact */ ?>
<?php get_header(); ?>
<main class="page page--contact">
    <section class="page-hero">
        <h1>Contact Us</h1>
        <p>Ready to get started? Book a free consultation today.</p>
    </section>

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
                    <p class="f-note">Average reply time: <strong>&lt; 2 hours</strong>.</p>
                </form>

                <!-- Info Sidebar - Right/Bottom -->
                <div class="c-card--info-sidebar">
                    <article class="c-card c-benefits">
                        <h3 class="c-title">During your consult, we'll discuss:</h3>
                        <ul class="c-list">
                            <li>Your pet's personality, routines, and health needs</li>
                            <li>Training or enrichment goals</li>
                            <li>Scheduling preferences and visit frequency</li>
                            <li>Care logistics, emergency contacts, and updates</li>
                        </ul>
                    </article>

                    <article class="c-card c-contact-info">
                        <h3 class="c-title">Prefer to reach out directly?</h3>
                        <ul class="c-list">
                            <li><strong>Call/Text:</strong> <a href="tel:2404154103">(240) 415-4103</a></li>
                            <li><strong>Email:</strong> <a href="mailto:hello@petcare.com">hello@petcare.com</a></li>
                            <li><strong>Service Area:</strong> DMV metro & surrounding counties</li>
                            <li><strong>Office Hours:</strong> Mon-Sat, 7am-7pm</li>
                        </ul>
                    </article>

                    <article class="c-card c-testimonial">
                        <figure>
                            <blockquote>
                                “Knox went from anxious to eager in just a few visits. The team listened, adapted,
                                and showed up every time.”
                            </blockquote>
                            <figcaption>
                                <strong>Lina M.</strong>
                                <span>Canine behavior client</span>
                            </figcaption>
                        </figure>
                    </article>
                </div>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>

