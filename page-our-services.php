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
    <section class="section section--services" id="service-categories">
        <div class="container">
            <h2 class="section-title">Service Categories</h2>
            <div class="bento">
                <!-- Pet Care: Primary Card, spans 2 columns -->
                <article class="svc-card svc-card--primary" itemscope itemtype="https://schema.org/Service">
                    <div class="svc-media"
                        data-poster="<?php echo get_template_directory_uri(); ?>/assets/images/care.png" data-video="">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/placeholder-pet.jpg"
                            alt="Pet Care" loading="lazy">
                    </div>
                    <div class="svc-body">
                        <h3 class="svc-title" itemprop="name">Pet Care</h3>
                        <p class="svc-dek" itemprop="description">
                            Thoughtful, enrichment-focused care for high-maintenance pets. We specialize in pets with
                            complex routines and extra needs.
                        </p>
                        <ul class="svc-bullets">
                            <li>Habitat maintenance</li>
                            <li>Complicated routines</li>
                            <li>Training reinforcement</li>
                            <li>Intense exercise</li>
                            <li>Medication administration</li>
                            <li>Bike rides or jogging</li>
                        </ul>
                    </div>
                    <a href="#contact" class="svc-cta">Learn more / Book</a>
                </article>
                <!-- Livestock Care -->
                <article class="svc-card" itemscope itemtype="https://schema.org/Service">
                    <div class="svc-media"
                        data-poster="<?php echo get_template_directory_uri(); ?>/assets/images/bolt.png" data-video="">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/placeholder-pet.jpg"
                            alt="Livestock Care" loading="lazy">
                    </div>
                    <div class="svc-body">
                        <h3 class="svc-title" itemprop="name">Livestock Care</h3>
                        <p class="svc-dek" itemprop="description">
                            Reliable care for barn friends and farm animals, including poultry, goats, horses, and more.
                        </p>
                        <ul class="svc-bullets">
                            <li>Complex feeding</li>
                            <li>Medication administration</li>
                            <li>Turn-out/in</li>
                            <li>Livestock guardian grooming</li>
                            <li>Poultry & waterfowl enrichment</li>
                            <li>Foal/young horse desensitization</li>
                        </ul>
                    </div>
                    <a href="#contact" class="svc-cta">Learn more / Book</a>
                </article>
                <!-- Private Dog Training -->
                <article class="svc-card" itemscope itemtype="https://schema.org/Service">
                    <div class="svc-media"
                        data-poster="<?php echo get_template_directory_uri(); ?>/assets/images/book.png" data-video="">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/placeholder-pet.jpg"
                            alt="Private Dog Training" loading="lazy">
                    </div>
                    <div class="svc-body">
                        <h3 class="svc-title" itemprop="name">Private Dog Training</h3>
                        <p class="svc-dek" itemprop="description">
                            Custom training packages for every dog and goal, matched to your needs and style.
                        </p>
                        <ul class="svc-bullets">
                            <li>Puppy training</li>
                            <li>Obedience</li>
                            <li>Bike-joring</li>
                            <li>Reactivity</li>
                            <li>Aggression</li>
                        </ul>
                    </div>
                    <a href="#contact" class="svc-cta">Learn more / Book</a>
                </article>
                <!-- OTSD Support -->
                <article class="svc-card" itemscope itemtype="https://schema.org/Service">
                    <div class="svc-media"
                        data-poster="<?php echo get_template_directory_uri(); ?>/assets/images/care.png" data-video="">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/placeholder-pet.jpg"
                            alt="OTSD Support" loading="lazy">
                    </div>
                    <div class="svc-body">
                        <h3 class="svc-title" itemprop="name">OTSD Support</h3>
                        <p class="svc-dek" itemprop="description">
                            Guidance for self-trained service dog teams and ADA compliance, including public access and
                            rights education.
                        </p>
                        <ul class="svc-bullets">
                            <li>ADA/EEOC/FAA/FHA guidance</li>
                            <li>Task training</li>
                            <li>Public access prep</li>
                            <li>Rights education</li>
                            <li>Ongoing coaching</li>
                        </ul>
                    </div>
                    <a href="#contact" class="svc-cta">Learn more / Book</a>
                </article>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="section" id="why-choose">
        <div class="container">
            <h2 class="section-title">Why Choose Us?</h2>
            <ul class="why-pills">
                <li class="why-pill">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/structured-plans.png"
                        alt="Structured Plans" loading="lazy">
                    <span>Structured Plans</span>
                    <p>Customized care routines designed for your pet's specific needs and behavior.</p>
                </li>
                <li class="why-pill">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/health-first.png"
                        alt="Health First" loading="lazy">
                    <span>Health First</span>
                    <p>Prioritizing your pet's wellbeing with health monitoring and preventive care.</p>
                </li>
                <li class="why-pill">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/safety.png" alt="Safety"
                        loading="lazy">
                    <span>Safety</span>
                    <p>Pet first aid & CPR trained professionals ensuring a secure environment.</p>
                </li>
                <li class="why-pill">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/compassion.png" alt="Compassion"
                        loading="lazy">
                    <span>Compassion</span>
                    <p>Genuine love and care for every animal, treating them as family members.</p>
                </li>
            </ul>
        </div>
    </section>

    <!-- Packages & Pricing -->
    <section class="section" id="packages">
        <div class="container">
            <h2 class="section-title">Packages & Pricing</h2>
            <div class="pkg-grid">
                <article class="pkg-card">
                    <div class="card-media badge">Pet Care</div>
                    <div class="card-body">
                        <h3>Daily Visits</h3>
                        <ul>
                            <li>Feeding, play, medication</li>
                            <li>Flexible scheduling</li>
                            <li>Photo updates</li>
                        </ul>
                        <p class="starts-at">Starts at</p>
                    </div>
                </article>
                <article class="pkg-card">
                    <div class="card-media badge">Training</div>
                    <div class="card-body">
                        <h3>Board & Train</h3>
                        <ul>
                            <li>Daily training sessions</li>
                            <li>Progress reports</li>
                            <li>Video updates</li>
                        </ul>
                        <p class="starts-at">Starts at</p>
                    </div>
                </article>
                <article class="pkg-card">
                    <div class="card-media badge">OTSD Support</div>
                    <div class="card-body">
                        <h3>Consult & Coaching</h3>
                        <ul>
                            <li>Compliance guidance</li>
                            <li>Task training</li>
                            <li>Ongoing support</li>
                        </ul>
                        <p class="starts-at">Starts at</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- Simple Process -->
    <section class="section" id="process">
        <div class="container">
            <h2 class="section-title">Our Simple Process</h2>
            <ol class="stepper stepper--horizontal" role="list">
                <li class="step">
                    <div class="step-icon" aria-label="Step 1: Contact"></div>
                    <div class="step-content">
                        <h3>Contact</h3>
                        <p>Tell us about your pet's needs & routine.</p>
                    </div>
                </li>
                <li class="step">
                    <div class="step-icon" aria-label="Step 2: Free Consult"></div>
                    <div class="step-content">
                        <h3>Free Consult</h3>
                        <p>Trainer reviews goals, sets milestones.</p>
                    </div>
                </li>
                <li class="step">
                    <div class="step-icon" aria-label="Step 3: Get on the Books"></div>
                    <div class="step-content">
                        <h3>Get on the Books</h3>
                        <p>Pick dates; we prep a tailored plan.</p>
                    </div>
                </li>
                <li class="step">
                    <div class="step-icon" aria-label="Step 4: Review & Re-book"></div>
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
            <ul class="coverage-list">
                <li>Rockville, MD</li>
                <li>Bethesda, MD</li>
                <li>Silver Spring, MD</li>
                <li>Gaithersburg, MD</li>
                <li>Potomac, MD</li>
                <li>Surrounding areas</li>
            </ul>
            <span class="availability-badge">Accepting new clients</span>
        </div>
    </section>

    <!-- Reviews -->
    <section class="section" id="reviews">
        <div class="container">
            <h2 class="section-title">What Pet Parents Say</h2>
            <div class="reviews-grid">
                <div class="rev-card">
                    <div class="rev-avatar">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/avatar1.jpg" alt="Lena G.">
                    </div>
                    <p class="rev-quote">"The Sharp K9 turned our anxious pup into a confident companion."</p>
                    <p class="rev-name">Lena G.</p>
                </div>
                <div class="rev-card">
                    <div class="rev-avatar">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/avatar2.jpg"
                            alt="Michael B.">
                    </div>
                    <p class="rev-quote">"Professional, safe, and caring. Task work progressed faster than we expected."
                    </p>
                    <p class="rev-name">Michael B.</p>
                </div>
                <div class="rev-card">
                    <div class="rev-avatar">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/avatar3.jpg" alt="Kim T.">
                    </div>
                    <p class="rev-quote">"Trainer gave us simple daily reps that actually fit our routine."</p>
                    <p class="rev-name">Kim T.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="section faq" id="faq">
        <div class="container">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <div class="faq">
                <details>
                    <summary>What types of pets do you care for?</summary>
                    <div class="faq-body">
                        <p>We care for dogs, cats, rodents, birds, reptiles, livestock, and more. High-maintenance and
                            special needs pets are welcome!</p>
                    </div>
                </details>
                <details>
                    <summary>How do I get updates about my pet?</summary>
                    <div class="faq-body">
                        <p>We offer live text or email updates, including photos and summaries after each visit.</p>
                    </div>
                </details>
                <details>
                    <summary>Do you provide habitat maintenance?</summary>
                    <div class="faq-body">
                        <p>Yes! We maintain aquariums, reptile enclosures, bird cages, stalls, pens, and more. Ask us
                            about habitat upgrades.</p>
                    </div>
                </details>
                <details>
                    <summary>How do you keep pets stimulated?</summary>
                    <div class="faq-body">
                        <p>We include enrichment activities like interactive play, exercise, and training to keep pets
                            happy and healthy.</p>
                    </div>
                </details>
                <details>
                    <summary>Is my pet's safety guaranteed?</summary>
                    <div class="faq-body">
                        <p>Your pet's safety is our top priority. Our team is trained in pet first aid and CPR, and we
                            provide regular updates for your peace of mind.</p>
                    </div>
                </details>
                <details>
                    <summary>Do you offer support for self-trained service dogs?</summary>
                    <div class="faq-body">
                        <p>Absolutely! We guide OTSD teams through compliance, task training, and public access
                            challenges.</p>
                    </div>
                </details>
            </div>
        </div>
    </section>

    <!-- Final CTA Strip -->
    <section class="section section--cta-final">
        <div class="container">
            <h2 class="section-title">Ready to get started?</h2>
            <div class="cta-strip">
                <a href="tel:2404154103" class="btn btn-primary shine">Call (240) 415-4103</a>
                <a href="#contact" class="btn btn-ghost">Book Free Consult</a>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>