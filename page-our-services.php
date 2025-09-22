<?php /* Template Name: Our Services */ ?>
<?php get_header(); ?>
<main>
    <div data-component="HealthBadge"></div>

    <!-- Hero Aurora Island -->
    <div class="hero hero--aurora">
        <div data-island="HeroAurora" data-props='<?php echo json_encode([
            "title" => "Our Services",
            "subtitle" => "Modern, tailored care for pets, livestock, and service dogs. Thoughtful routines. Health-first standards.",
            "ctas" => [
                ["label" => "Call (240) 415-4103", "href" => "tel:2404154103", "variant" => "primary"],
                ["label" => "Book Free Consult", "href" => "#contact", "variant" => "ghost"]
            ],
            "badges" => ["★ 4.9/5 average", "Insured & CPR/First Aid trained", "Multi-species expertise"],
            "note" => "Compassion in every visit."
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>'>
        </div>
        <noscript>
            <div class="container hero__content">
                <h1 class="hero__title">Our Services</h1>
                <p class="hero__subtitle">Modern, tailored care for pets, livestock, and service dogs.</p>
            </div>
        </noscript>
    </div>

    <!-- Service Categories -->
    <section class="section section--services" id="service-categories" data-component="RevealOnScroll,ServiceHoverVideo"
        data-target=".svc-card">
        <div class="container reveal">
            <h2 class="section-title">Service Categories</h2>
            <div class="bento">
                <!-- Pet Care: Primary Card, spans 2 columns -->
                <article class="svc-card svc-card--primary u-card" itemscope itemtype="https://schema.org/Service">
                    <div class="svc-media"
                        data-poster="<?php echo get_template_directory_uri(); ?>/assets/images/otsd_1.webp"
                        data-video="<?php echo get_template_directory_uri(); ?>/assets/videos/hover-demo.mp4">
                        <span class="svc-chip">Pet Care</span>
                        <div class="svc-media-ring">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/otsd_1.webp"
                                alt="Pet Care" loading="lazy">
                        </div>
                    </div>
                    <div class="svc-body">
                        <h3 class="svc-title" itemprop="name">Pet Care</h3>
                        <div class="svc-meta">Typical session: 45-75 min</div>
                        <p class="svc-dek" itemprop="description">
                            Thoughtful, enrichment-focused care for high-maintenance pets. We specialize in
                            pets with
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
                    <a href="#contact" class="svc-cta" rel="nofollow"
                        aria-label="Learn more or book Pet Care services">Learn more / Book</a>
                </article>

                <article class="svc-card u-card" itemscope itemtype="https://schema.org/Service">
                    <div class="svc-media"
                        data-poster="<?php echo get_template_directory_uri(); ?>/assets/images/livestock_care.jpg"
                        data-video="<?php echo get_template_directory_uri(); ?>/assets/videos/hover-demo.mp4">
                        <span class="svc-chip">Livestock</span>
                        <div class="svc-media-ring">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/livestock_care.jpg"
                                alt="Livestock Care" loading="lazy">
                        </div>
                    </div>
                    <div class="svc-body">
                        <h3 class="svc-title" itemprop="name">Livestock Care</h3>
                        <div class="svc-meta">Typical session: 60-90 min</div>
                        <p class="svc-dek" itemprop="description">
                            Reliable care for barn friends and farm animals, including poultry, goats,
                            horses, and more.
                        </p>
                        <ul class="svc-bullets">
                            <li>Complex feeding</li>
                            <li>Medication administration</li>
                            <li>Turn-out/in</li>
                            <li>Livestock guardian grooming</li>
                            <li>Poultry &amp; waterfowl enrichment</li>
                            <li>Foal/young horse desensitization</li>
                        </ul>
                    </div>
                    <a href="#contact" class="svc-cta" rel="nofollow"
                        aria-label="Learn more or book Livestock Care services">Learn more / Book</a>
                </article>

                <article class="svc-card u-card" itemscope itemtype="https://schema.org/Service">
                    <div class="svc-media"
                        data-poster="<?php echo get_template_directory_uri(); ?>/assets/images/doggy_1.jpg"
                        data-video="<?php echo get_template_directory_uri(); ?>/assets/videos/hover-demo.mp4">
                        <span class="svc-chip">Training</span>
                        <div class="svc-media-ring">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/doggy_1.jpg"
                                alt="Private Dog Training" loading="lazy">
                        </div>
                    </div>
                    <div class="svc-body">
                        <h3 class="svc-title" itemprop="name">Private Dog Training</h3>
                        <div class="svc-meta">Typical session: 75-90 min</div>
                        <p class="svc-dek" itemprop="description">
                            Custom training packages for every dog and goal, matched to your needs and
                            style.
                        </p>
                        <ul class="svc-bullets">
                            <li>Puppy training</li>
                            <li>Obedience</li>
                            <li>Bike-joring</li>
                            <li>Reactivity</li>
                            <li>Aggression</li>
                        </ul>
                    </div>
                    <a href="#contact" class="svc-cta" rel="nofollow"
                        aria-label="Learn more or book Private Dog Training services">Learn more / Book</a>
                </article>

                <article class="svc-card u-card" itemscope itemtype="https://schema.org/Service">
                    <div class="svc-media"
                        data-poster="<?php echo get_template_directory_uri(); ?>/assets/images/otsd_2.webp"
                        data-video="<?php echo get_template_directory_uri(); ?>/assets/videos/hover-demo.mp4">
                        <span class="svc-chip">OTSD</span>
                        <div class="svc-media-ring">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/otsd_2.webp"
                                alt="OTSD Support" loading="lazy">
                        </div>
                    </div>
                    <div class="svc-body">
                        <h3 class="svc-title" itemprop="name">OTSD Support</h3>
                        <div class="svc-meta">Typical session: 60 min</div>
                        <p class="svc-dek" itemprop="description">
                            Guidance for self-trained service dog teams and ADA compliance, including public
                            access and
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
                    <a href="#contact" class="svc-cta" rel="nofollow"
                        aria-label="Learn more or book OTSD Support services">Learn more / Book</a>
                </article>
            </div>
        </div>

    </section>

    <!-- Why Choose Us -->
    <section class="section" id="why-choose" data-component="IconBurst" data-target=".why-cap img">
        <div class="container reveal">
            <h2 class="section-title">Why Choose Us?</h2>
            <ul class="why-caps">
                <li class="why-cap">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/strategy.gif" alt=""
                        loading="lazy" />
                    <div class="why-title">Structured Plans</div>
                    <p class="why-copy">Clear plans, progress notes, and enrichment in every visit.</p>
                </li>
                <li class="why-cap">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/medicine.gif" alt=""
                        loading="lazy" />
                    <div class="why-title">Health-First Care</div>
                    <p class="why-copy">Vitals tracking, medication support, and proactive wellness checks.
                    </p>
                </li>
                <li class="why-cap">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/safety.gif" alt=""
                        loading="lazy" />
                    <div class="why-title">Safety Protocols</div>
                    <p class="why-copy">CPR/first-aid trained handlers with secure routines every visit.</p>
                </li>
                <li class="why-cap">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/pet-love.gif" alt=""
                        loading="lazy" />
                    <div class="why-title">Compassion</div>
                    <p class="why-copy">A calm, attuned team that treats every animal like family.</p>
                </li>
            </ul>
        </div>
    </section>

    <!-- Packages & Pricing -->
    <section class="section" id="packages" data-component="Counters" data-target="[data-count]">
        <div class="container reveal">
            <h2 class="section-title">Packages &amp; Pricing</h2>
            <div class="pkg-grid">
                <article class="pkg-card">
                    <div class="label-badge">Pet Care</div>
                    <div class="card-body">
                        <h3>Daily Visits</h3>
                        <ul>
                            <li>Feeding, play, medication</li>
                            <li>Flexible scheduling</li>
                            <li>Photo updates</li>
                        </ul>
                        <p class="starts-at">Starts at</p>
                        <p class="pkg-metric">Trusted by <span data-count="120">0</span> families</p>
                    </div>
                    <a class="pkg-cta" href="#contact" rel="nofollow"
                        aria-label="Request a custom Pet Care quote">Request Quote &rarr;</a>
                </article>
                <article class="pkg-card">
                    <div class="label-badge">Training</div>
                    <div class="card-body">
                        <h3>Board &amp; Train</h3>
                        <ul>
                            <li>Daily training sessions</li>
                            <li>Progress reports</li>
                            <li>Video updates</li>
                        </ul>
                        <p class="starts-at">Starts at</p>
                        <p class="pkg-metric">Over <span data-count="85">0</span> success stories</p>
                    </div>
                    <a class="pkg-cta" href="#contact" rel="nofollow"
                        aria-label="Request a custom Training quote">Request Quote &rarr;</a>
                </article>
                <article class="pkg-card">
                    <div class="label-badge">OTSD</div>
                    <div class="card-body">
                        <h3>Consult &amp; Coaching</h3>
                        <ul>
                            <li>Compliance guidance</li>
                            <li>Task training</li>
                            <li>Ongoing support</li>
                        </ul>
                        <p class="starts-at">Starts at</p>
                        <p class="pkg-metric"><span data-count="60">0</span> OTSD teams supported</p>
                    </div>
                    <a class="pkg-cta" href="#contact" rel="nofollow"
                        aria-label="Request a custom OTSD Support quote">Request Quote &rarr;</a>
                </article>
            </div>
        </div>
    </section>

    <!-- Simple Process -->
    <section class="section" id="process">
        <div class="container reveal">
            <h2 class="section-title">Our Simple Process</h2>
            <ol class="stepper stepper--h" aria-label="Our simple process" data-component="StepperActive">
                <li class="step is-active" data-for="#service-categories"><span class="step-dot">1</span><span
                        class="step-name">Contact</span></li>
                <li class="step" data-for="#packages"><span class="step-dot">2</span><span class="step-name">Free
                        Consult</span></li>
                <li class="step" data-for="#coverage"><span class="step-dot">3</span><span class="step-name">Get on the
                        Books</span></li>
                <li class="step" data-for="#faq"><span class="step-dot">4</span><span class="step-name">Review &amp;
                        Re-book</span></li>
            </ol>
        </div>
    </section>

    <!-- Coverage & Availability -->
    <section class="section section--coverage" id="coverage">
        <div class="container coverage">
            <div class="coverage-list-wrap">
                <h3 class="h5">Coverage Areas</h3>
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
            <div class="coverage-map">
                <div class="map-placeholder" aria-label="Service area map placeholder" data-component="CoverageMap">
                    Map placeholder &mdash; we'll mount a React Leaflet map here later.
                </div>
            </div>
        </div>
    </section>

    <!-- Reviews -->
    <section class="section" id="reviews" data-component="TestimonialCarousel">
        <div class="container reveal">
            <h2 class="section-title">What Pet Parents Say</h2>
            <div class="rev-grid">
                <article class="rev-card">
                    <img class="rev-avatar"
                        src="<?php echo get_template_directory_uri(); ?>/assets/images/avatars/1.jpeg" alt="Lena G."
                        loading="lazy">
                    <blockquote>&ldquo;The Sharp K9 turned our anxious pup into a confident
                        companion.&rdquo;
                    </blockquote>
                    <div class="rev-name">Lena G.</div>
                </article>
                <article class="rev-card">
                    <img class="rev-avatar"
                        src="<?php echo get_template_directory_uri(); ?>/assets/images/avatars/2.jpeg" alt="Michael B."
                        loading="lazy">
                    <blockquote>&ldquo;Professional, safe, and caring. Task work progressed faster than we
                        expected.&rdquo;</blockquote>
                    <div class="rev-name">Michael B.</div>
                </article>
                <article class="rev-card">
                    <img class="rev-avatar"
                        src="<?php echo get_template_directory_uri(); ?>/assets/images/avatars/3.jpeg" alt="Kim T."
                        loading="lazy">
                    <blockquote>&ldquo;Trainer gave us simple daily reps that actually fit our
                        routine.&rdquo;
                    </blockquote>
                    <div class="rev-name">Kim T.</div>
                </article>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="section faq" id="faq" data-component="FAQAccordion">
        <div class="container reveal">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <div class="faq" itemscope itemtype="https://schema.org/FAQPage">
                <details itemprop="mainEntity" itemscope itemtype="https://schema.org/Question">
                    <summary><span itemprop="name">What types of pets do you care for?</span></summary>
                    <div class="faq-body" itemprop="acceptedAnswer" itemscope itemtype="https://schema.org/Answer">
                        <div itemprop="text">
                            <p>We care for dogs, cats, rodents, birds, reptiles, livestock, and more.
                                High-maintenance
                                and special needs pets are welcome!</p>
                        </div>
                    </div>
                </details>
                <details itemprop="mainEntity" itemscope itemtype="https://schema.org/Question">
                    <summary><span itemprop="name">How do I get updates about my pet?</span></summary>
                    <div class="faq-body" itemprop="acceptedAnswer" itemscope itemtype="https://schema.org/Answer">
                        <div itemprop="text">
                            <p>We offer live text or email updates, including photos and summaries after
                                each visit.</p>
                        </div>
                    </div>
                </details>
                <details itemprop="mainEntity" itemscope itemtype="https://schema.org/Question">
                    <summary><span itemprop="name">Do you provide habitat maintenance?</span></summary>
                    <div class="faq-body" itemprop="acceptedAnswer" itemscope itemtype="https://schema.org/Answer">
                        <div itemprop="text">
                            <p>Yes! We maintain aquariums, reptile enclosures, bird cages, stalls, pens, and
                                more. Ask
                                us about habitat upgrades.</p>
                        </div>
                    </div>
                </details>
                <details itemprop="mainEntity" itemscope itemtype="https://schema.org/Question">
                    <summary><span itemprop="name">How do you keep pets stimulated?</span></summary>
                    <div class="faq-body" itemprop="acceptedAnswer" itemscope itemtype="https://schema.org/Answer">
                        <div itemprop="text">
                            <p>We include enrichment activities like interactive play, exercise, and
                                training to keep
                                pets happy and healthy.</p>
                        </div>
                    </div>
                </details>
                <details itemprop="mainEntity" itemscope itemtype="https://schema.org/Question">
                    <summary><span itemprop="name">Is my pet's safety guaranteed?</span></summary>
                    <div class="faq-body" itemprop="acceptedAnswer" itemscope itemtype="https://schema.org/Answer">
                        <div itemprop="text">
                            <p>Your pet's safety is our top priority. Our team is trained in pet first aid
                                and CPR, and
                                we provide regular updates for your peace of mind.</p>
                        </div>
                    </div>
                </details>
                <details itemprop="mainEntity" itemscope itemtype="https://schema.org/Question">
                    <summary><span itemprop="name">Do you offer support for self-trained service
                            dogs?</span></summary>
                    <div class="faq-body" itemprop="acceptedAnswer" itemscope itemtype="https://schema.org/Answer">
                        <div itemprop="text">
                            <p>Absolutely! We guide OTSD teams through compliance, task training, and public
                                access
                                challenges.</p>
                        </div>
                    </div>
                </details>
            </div>
        </div>
    </section>

    <!-- Final CTA Strip -->
    <section class="section section--cta-final">
        <div class="container reveal">
            <h2 class="section-title">Ready to get started?</h2>
            <div class="cta-strip">
                <a href="tel:2404154103" class="btn btn-primary shine">Call (240) 415-4103</a>
                <a href="#contact" class="btn btn-ghost">Book Free Consult</a>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>