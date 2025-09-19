<?php /* Template Name: Our Services */ ?>
<?php get_header(); ?>
<main>
    <!-- Sub-Hero Section -->
    <section class="section section--subhero">
        <div class="container">
            <h1 class="section-title">Our Services</h1>
            <p class="section-subtitle">
                Discover modern, trainer-led care for pets, livestock, and service dogs. We offer thoughtful,
                enrichment-focused programs tailored to your family’s needs.
            </p>
            <div class="badge badge--trusted">Trusted by local families</div>
            <div class="cta-strip">
                <a href="tel:2404154103" class="btn btn-primary shine">Call (240) 415-4103</a>
                <a href="#contact" class="btn btn-ghost">Book Free Consult</a>
            </div>
        </div>
    </section>

    <!-- Service Categories -->
    <section class="section" id="service-categories">
        <div class="container">
            <h2 class="section-title">Service Categories</h2>
            <div class="grid-3">
                <!-- Pet Care Card -->
                <article class="card" data-image="<?php echo get_template_directory_uri(); ?>/assets/images/care.png">
                    <div class="card-media badge">Pet Care</div>
                    <div class="card-body">
                        <p>Thoughtful, enrichment-focused care for high-maintenance pets.</p>
                        <ul>
                            <li>Habitat maintenance</li>
                            <li>Complicated routines</li>
                            <li>Training reinforcement</li>
                            <li>Intense exercise</li>
                            <li>Medication administration</li>
                            <li>Bike rides or jogging</li>
                        </ul>
                    </div>
                </article>
                <!-- Livestock Care Card -->
                <article class="card" data-image="<?php echo get_template_directory_uri(); ?>/assets/images/bolt.png">
                    <div class="card-media badge">Livestock Care</div>
                    <div class="card-body">
                        <p>Reliable care for barn friends and farm animals.</p>
                        <ul>
                            <li>Complex feeding</li>
                            <li>Medication administration</li>
                            <li>Turn-out/in</li>
                            <li>Livestock guardian grooming</li>
                            <li>Poultry & waterfowl enrichment</li>
                            <li>Foal/young horse desensitization</li>
                        </ul>
                    </div>
                </article>
                <!-- Private Dog Training Card -->
                <article class="card" data-image="<?php echo get_template_directory_uri(); ?>/assets/images/book.png">
                    <div class="card-media badge">Private Dog Training</div>
                    <div class="card-body">
                        <p>Custom training packages for every dog and goal.</p>
                        <ul>
                            <li>Puppy training</li>
                            <li>Obedience</li>
                            <li>Bike-joring</li>
                            <li>Reactivity</li>
                            <li>Aggression</li>
                        </ul>
                    </div>
                </article>
                <!-- OTSD Support Card -->
                <article class="card" data-image="<?php echo get_template_directory_uri(); ?>/assets/images/care.png">
                    <div class="card-media badge">OTSD Support</div>
                    <div class="card-body">
                        <p>Guidance for self-trained service dog teams and ADA compliance.</p>
                        <ul>
                            <li>ADA/EEOC/FAA/FHA guidance</li>
                            <li>Task training</li>
                            <li>Public access prep</li>
                            <li>Rights education</li>
                            <li>Ongoing coaching</li>
                        </ul>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="section" id="why-choose">
        <div class="container">
            <h2 class="section-title">Why Choose Us?</h2>
            <div class="icon-row">
                <div class="badge"><span aria-hidden="true">🛡️</span> Safety: Pet first aid & CPR trained</div>
                <div class="badge"><span aria-hidden="true">📸</span> Peace of Mind: Live updates & photos</div>
                <div class="badge"><span aria-hidden="true">🏠</span> Habitat Care: Enclosure & environment maintenance
                </div>
                <div class="badge"><span aria-hidden="true">🎾</span> Stimulation: Enrichment & exercise every visit
                </div>
            </div>
        </div>
    </section>

    <!-- Packages & Pricing -->
    <section class="section" id="packages">
        <div class="container">
            <h2 class="section-title">Packages & Pricing</h2>
            <div class="grid-3">
                <article class="card">
                    <div class="card-media badge">Pet Care</div>
                    <div class="card-body">
                        <h3>Daily Visits</h3>
                        <p>Starts at <span class="note">30 min/session</span></p>
                        <ul>
                            <li>Feeding, play, medication</li>
                            <li>Flexible scheduling</li>
                        </ul>
                    </div>
                </article>
                <article class="card">
                    <div class="card-media badge">Dog Training</div>
                    <div class="card-body">
                        <h3>Board & Train</h3>
                        <p>Starts at <span class="note">2 weeks</span></p>
                        <ul>
                            <li>Daily training</li>
                            <li>Progress reports</li>
                        </ul>
                    </div>
                </article>
                <article class="card">
                    <div class="card-media badge">OTSD Support</div>
                    <div class="card-body">
                        <h3>Consult & Coaching</h3>
                        <p>Starts at <span class="note">60 min/session</span></p>
                        <ul>
                            <li>Compliance guidance</li>
                            <li>Task training</li>
                        </ul>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- Simple Process -->
    <section class="section" id="process">
        <div class="container">
            <h2 class="section-title">Our Simple Process</h2>
            <ol class="stepper" role="list">
                <li class="step">
                    <div class="step-icon" aria-hidden="true"></div>
                    <div class="step-content">
                        <h3>Contact</h3>
                        <p>Tell us about your pet's needs & routine.</p>
                    </div>
                </li>
                <li class="step">
                    <div class="step-icon" aria-hidden="true"></div>
                    <div class="step-content">
                        <h3>Free Consult</h3>
                        <p>Trainer reviews goals, sets milestones.</p>
                    </div>
                </li>
                <li class="step">
                    <div class="step-icon" aria-hidden="true"></div>
                    <div class="step-content">
                        <h3>Get on the Books</h3>
                        <p>Pick dates; we prep a tailored plan.</p>
                    </div>
                </li>
                <li class="step">
                    <div class="step-icon" aria-hidden="true"></div>
                    <div class="step-content">
                        <h3>Review & Re-book</h3>
                        <p>Track progress, adjust, keep momentum.</p>
                    </div>
                </li>
            </ol>
        </div>
    </section>

    <!-- Coverage & Availability -->
    <section class="section" id="coverage">
        <div class="container">
            <h2 class="section-title">Coverage & Availability</h2>
            <ul class="note">
                <li>Rockville, MD</li>
                <li>Bethesda, MD</li>
                <li>Silver Spring, MD</li>
                <li>Gaithersburg, MD</li>
                <li>Potomac, MD</li>
                <li>Surrounding areas</li>
            </ul>
            <span class="badge" style="margin-top:1rem;">Accepting new clients</span>
        </div>
    </section>

    <!-- Reviews -->
    <section class="section" id="reviews">
        <div class="container">
            <h2 class="section-title">What Pet Parents Say</h2>
            <div class="grid-3">
                <article class="card">
                    <div class="card-body">
                        <p>“The Sharp K9 turned our anxious pup into a confident companion. Clear plan, weekly updates,
                            real results.”</p>
                        <span class="note">Lena G. • Board & Train</span>
                    </div>
                </article>
                <article class="card">
                    <div class="card-body">
                        <p>“Professional, safe, and caring. Task work progressed faster than we expected. Couldn’t
                            recommend more.”</p>
                        <span class="note">Michael B. • Service Dog Tasks</span>
                    </div>
                </article>
                <article class="card">
                    <div class="card-body">
                        <p>“Trainer gave us simple daily reps that actually fit our routine. Reactivity is way down.
                            We’re thrilled.”</p>
                        <span class="note">Kim T. • Reactivity</span>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="section faq" id="faq">
        <div class="container">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <div class="faq">
                <div class="faq-item">
                    <h3>What types of pets do you care for?</h3>
                    <p>We care for dogs, cats, rodents, birds, reptiles, livestock, and more. High-maintenance and
                        special needs pets are welcome!</p>
                </div>
                <div class="faq-item">
                    <h3>How do I get updates about my pet?</h3>
                    <p>We offer live text or email updates, including photos and summaries after each visit.</p>
                </div>
                <div class="faq-item">
                    <h3>Do you provide habitat maintenance?</h3>
                    <p>Yes! We maintain aquariums, reptile enclosures, bird cages, stalls, pens, and more. Ask us about
                        habitat upgrades.</p>
                </div>
                <div class="faq-item">
                    <h3>How do you keep pets stimulated?</h3>
                    <p>We include enrichment activities like interactive play, exercise, and training to keep pets happy
                        and healthy.</p>
                </div>
                <div class="faq-item">
                    <h3>Is my pet’s safety guaranteed?</h3>
                    <p>Your pet’s safety is our top priority. Our team is trained in pet first aid and CPR, and we
                        provide regular updates for your peace of mind.</p>
                </div>
                <div class="faq-item">
                    <h3>Do you offer support for self-trained service dogs?</h3>
                    <p>Absolutely! We guide OTSD teams through compliance, task training, and public access challenges.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA Strip -->
    <section class="section cta-strip" id="final-cta">
        <div class="container">
            <h2 class="section-title">Ready to get started?</h2>
            <div>
                <a href="tel:2404154103" class="btn btn-primary shine">Call Now</a>
                <a href="#contact" class="btn btn-ghost">Book Free Consultation</a>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>