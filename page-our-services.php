<?php /* Template Name: Our Services */ ?>
<?php get_header(); ?>
<main class="page page--our-services">

    <!-- Hero (React Island) -->
    <section class="c-hero theme-cream">
        <div class="animated-gradient">
            <div data-island="HeroContainer" data-props='<?php echo json_encode([
                "headlineStatic" => "Pet",
                "rotatingWords" => ["Care", "Health", "Happiness"],
                "subcopy" => "Trainer-led programs for behavior, enrichment, and health—tailored for pets, working and service dogs. Thoughtful routines. Health-first standards.",
                "ctas" => [
                    ["label" => "Call (240) 415-4103", "href" => "tel:2404154103", "variant" => "primary"],
                    ["label" => "Make Appointment", "href" => "#contact", "variant" => "ghost"]
                ],
                "stats" => [
                    ["label" => "Happy clients", "value" => 250, "suffix" => "+"],
                    ["label" => "Training hours", "value" => 4000, "suffix" => "+"],
                    ["label" => "5-star satisfaction", "value" => 98, "suffix" => "%"]
                ],
                "badges" => [
                    "Reactivity management",
                    "Puppy training",
                    "Obedience training",
                    "Aggression training",
                    "Service dog support"
                ],
                "footnote" => "⭐️ 4.9/5 average • Insured & CPR/First Aid trained • Multi-species expertise — Compassion in every visit.",
                "theme" => "cream"
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>'>
            </div>
        </div>

        <noscript>
            <div class="container c-hero__content">
                <h1 class="c-hero__title">Pet Care</h1>
                <p class="c-hero__subtitle">Trainer-led programs for behavior, enrichment, and health.</p>
            </div>
        </noscript>
    </section>

    <?php
    $service_cards = [
        [
            'id' => 'pet-care',
            'eyebrow' => ['label' => 'Pet Care', 'icon' => '??'],
            'title' => 'Pet Care',
            'session' => 'Typical session: 45–75 min',
            'dek' => 'Thoughtful, enrichment-focused care for high-maintenance pets. We specialize in pets with complex routines and extra needs.',
            'bullets' => ['Habitat maintenance', 'Complicated routines', 'Training reinforcement', 'Intense exercise', 'Medication administration', 'Bike rides or jogging'],
            'media' => [
                'img' => get_template_directory_uri() . '/assets/images/otsd_1.webp',
                'alt' => 'Pet Care',
            ],
            'cta' => ['label' => 'Learn more / Book', 'href' => '#contact'],
            'span' => '2x1',
        ],
        [
            'id' => 'livestock',
            'eyebrow' => ['label' => 'Livestock', 'icon' => '??'],
            'title' => 'Livestock Care',
            'session' => 'Typical session: 60–90 min',
            'dek' => 'Reliable care for barn friends and farm animals, including poultry, goats, horses, and more.',
            'bullets' => ['Complex feeding', 'Medication administration', 'Turn-out/in', 'Livestock guardian grooming', 'Poultry & waterfowl enrichment', 'Foal/young horse desensitization'],
            'media' => [
                'img' => get_template_directory_uri() . '/assets/images/livestock_care.jpg',
                'alt' => 'Livestock Care',
            ],
            'cta' => ['label' => 'Learn more / Book', 'href' => '#contact'],
            'span' => '1x1',
        ],
        [
            'id' => 'training',
            'eyebrow' => ['label' => 'Training', 'icon' => '??'],
            'title' => 'Private Dog Training',
            'session' => 'Typical session: 75–90 min',
            'dek' => 'Custom training packages for every dog and goal, matched to your needs and style.',
            'bullets' => ['Puppy training', 'Obedience', 'Bike-joring', 'Reactivity', 'Aggression'],
            'media' => [
                'img' => get_template_directory_uri() . '/assets/images/doggy_1.jpg',
                'alt' => 'Private Dog Training',
            ],
            'cta' => ['label' => 'Learn more / Book', 'href' => '#contact'],
            'span' => '1x1',
        ],
        [
            'id' => 'otsd',
            'eyebrow' => ['label' => 'OTSD', 'icon' => '??'],
            'title' => 'OTSD Support',
            'session' => 'Typical session: 60 min',
            'dek' => 'Guidance for self-trained service dog teams and ADA compliance, including public access and rights education.',
            'bullets' => ['ADA/EEOC/FAA/FHA guidance', 'Task training', 'Public access prep', 'Rights education', 'Ongoing coaching'],
            'media' => [
                'img' => get_template_directory_uri() . '/assets/images/otsd_2.webp',
                'alt' => 'OTSD Support',
            ],
            'cta' => ['label' => 'Learn more / Book', 'href' => '#contact'],
            'span' => '1x1',
        ],
    ];
    ?>

    <!-- Service Categories (React Island) -->
    <section class="section section--services aurora-bg aurora-bg--services aurora-bg--paws" id="service-categories">
        <div class="container">
            <div data-island="ServicesGrid" data-props='<?php
            $services_data = [];
            foreach ($service_cards as $card) {
                $services_data[] = [
                    "title" => $card['title'],
                    "excerpt" => $card['dek'],
                    "imgSrc" => esc_url($card['media']['img']),
                    "hoverVideoSrc" => "", // Assuming no hover video for now, can be added later
                    "ctaText" => $card['cta']['label'],
                    "ctaLink" => esc_url($card['cta']['href']),
                ];
            }
            echo json_encode(['services' => $services_data], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            ?>'></div>
        </div>
        <noscript>
            <div class="container">
                <h2 class="section-title">Service Categories</h2>
                <ul>
                    <li><strong>Pet Care:</strong> Thoughtful, enrichment-focused care...</li>
                    <li><strong>Livestock Care:</strong> Reliable care for farm animals...</li>
                    <li><strong>Private Dog Training:</strong> Custom training packages...</li>
                    <li><strong>OTSD Support:</strong> Guidance for self-trained teams...</li>
                </ul>
            </div>
        </noscript>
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
            <ol class="stepper c-stepper" aria-label="Our simple process" data-component="StepperActive">
                <li class="c-stepper__step c-stepper__step--active" data-for="#service-categories"><span class="c-stepper__dot">1</span><span
                        class="c-stepper__label">Contact</span></li>
                <li class="c-stepper__step" data-for="#packages"><span class="c-stepper__dot">2</span><span class="c-stepper__label">Free
                        Consult</span></li>
                <li class="c-stepper__step" data-for="#coverage"><span class="c-stepper__dot">3</span><span class="c-stepper__label">Get on the
                        Books</span></li>
                <li class="c-stepper__step" data-for="#faq"><span class="c-stepper__dot">4</span><span class="c-stepper__label">Review &amp;
                        Re-book</span></li>
            </ol>
        </div>
    </section>

    <!-- Coverage & Availability -->
    <section class="section section--coverage" id="coverage">
        <div class="container c-coverage">
            <div class="coverage-list-wrap">
                <h3 class="h5">Coverage Areas</h3>
                <ul class="c-coverage__list">
                    <li>Rockville, MD</li>
                    <li>Bethesda, MD</li>
                    <li>Silver Spring, MD</li>
                    <li>Gaithersburg, MD</li>
                    <li>Potomac, MD</li>
                    <li>Surrounding areas</li>
                </ul>
                <span class="c-coverage__badge">Accepting new clients</span>
            </div>
            <div class="coverage-map">
                <div class="c-coverage__map-placeholder" aria-label="Service area map placeholder" data-component="CoverageMap">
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
    <section class="section c-faq" id="faq" data-component="FAQAccordion">
        <div class="container reveal">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <div class="c-faq" itemscope itemtype="https://schema.org/FAQPage">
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
                            Customized training programs for all breeds and ages, from basic obedience to advanced
                            skills.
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

    <!-- Final CTA Strip -->
    <section class="section c-cta-final">
        <div class="container reveal">
            <h2 class="section-title">Ready to get started?</h2>
            <div class="cta-strip">
                <a href="tel:2404154103" class="btn animated-button btn--ghost-cream">Call (240) 415-4103</a>
                <a href="#contact" class="btn btn--ghost">Book Free Consult</a>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>