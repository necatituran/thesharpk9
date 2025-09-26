<?php get_header(); ?>
<main class="page page--front">
    <!-- Hero Section -->
    <section class="hero" id="hero">
        <div class="hero-video">
            <video autoplay muted loop playsinline preload="auto">
                <source src="<?php echo get_template_directory_uri(); ?>/assets/videos/petcare_hero_video.mp4"
                    type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-content container">
            <h1 class="hero-title headline-gradient">
                Pet Care Like <span class="accent">No Other</span>
            </h1>
            <p class="hero-subtitle">
                Private, safe, trainer-led care for happy, healthy pets.
            </p>
            <div class="hero-ctas">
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

    <!-- Services Section -->
    <section id="services" class="services section">
        <div class="container">
            <h2 class="section-title">Tailored Care for Every Pet</h2>
            <div class="services__grid">
                <!-- Service Card 1 -->
                <article class="services__card">
                    <div class="services__media">
                        <video class="services__video" autoplay muted loop playsinline preload="metadata">
                            <source src="<?php echo get_template_directory_uri(); ?>/assets/videos/sensory_dog.mp4"
                                type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="services__body">
                        <h3 class="services__card-title">Owner-Trained Service Dog Support</h3>
                        <p class="services__desc">
                            Expert guidance for training your own service dog with ADA/EEOC/FAA/FHA compliance support.
                        </p>
                    </div>
                    <a class="services__cta" href="#otsd">
                        <span>Learn More</span>
                        <i aria-hidden="true">→</i>
                    </a>
                </article>
                <!-- Service Card 2 -->
                <article class="services__card">
                    <div class="services__media">
                        <video class="services__video" autoplay muted loop playsinline preload="metadata">
                            <source src="<?php echo get_template_directory_uri(); ?>/assets/videos/bts_dog.mp4"
                                type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="services__body">
                        <h3 class="services__card-title">Professional Dog Training</h3>
                        <p class="services__desc">
                            Customized programs for all breeds and ages, from basic obedience to advanced skills.
                        </p>
                    </div>
                    <a class="services__cta" href="#contact">
                        <span>Learn More</span>
                        <i aria-hidden="true">→</i>
                    </a>
                </article>
                <!-- Service Card 3 -->
                <article class="services__card">
                    <div class="services__media">
                        <video class="services__video" autoplay muted loop playsinline preload="metadata">
                            <source src="<?php echo get_template_directory_uri(); ?>/assets/videos/desent.mp4"
                                type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="services__body">
                        <h3 class="services__card-title">Mobile Pet-Sitting & Livestock Care</h3>
                        <p class="services__desc">
                            Reliable in-home pet care services and comprehensive livestock management.
                        </p>
                    </div>
                    <a class="services__cta" href="#contact">
                        <span>Learn More</span>
                        <i aria-hidden="true">→</i>
                    </a>
                </article>
                <!-- Service Card 4 -->
                <article class="services__card">
                    <div class="services__media">
                        <video class="services__video" autoplay muted loop playsinline preload="metadata">
                            <source src="<?php echo get_template_directory_uri(); ?>/assets/videos/social_dog.mp4"
                                type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="services__body">
                        <h3 class="services__card-title">Reliable, Top-Quality Care</h3>
                        <p class="services__desc">
                            Consistent, trustworthy care with attention to detail for special needs pets.
                        </p>
                    </div>
                    <a class="services__cta" href="#contact">
                        <span>Learn More</span>
                        <i aria-hidden="true">→</i>
                    </a>
                </article>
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
                                alt="Rachael Lauren" itemprop="image">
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
                                alt="Taylor Hendershot" itemprop="image">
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
                                alt="Nara Nemo" itemprop="image">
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

            <div class="process__timeline">
                <div class="process__progress">
                    <div class="process__bar" id="processBar"></div>
                </div>

                <div class="process__steps" data-steps="4">
                    <article class="process__step" data-step="1">
                        <div class="process__icon">
                            <div class="process__icon-circle" aria-hidden="true">📞</div>
                            <div class="process__num">1</div>
                        </div>
                        <h3 class="process__title">Contact</h3>
                        <p class="process__desc">Tell us about your pet's needs and routine.</p>
                    </article>

                    <article class="process__step" data-step="2">
                        <div class="process__icon">
                            <div class="process__icon-circle" aria-hidden="true">💡</div>
                            <div class="process__num">2</div>
                        </div>
                        <h3 class="process__title">Free Consult</h3>
                        <p class="process__desc">Trainer reviews goals and sets milestones.</p>
                    </article>

                    <article class="process__step" data-step="3">
                        <div class="process__icon">
                            <div class="process__icon-circle" aria-hidden="true">📅</div>
                            <div class="process__num">3</div>
                        </div>
                        <h3 class="process__title">Get on the Books</h3>
                        <p class="process__desc">Pick dates; we prep a tailored plan.</p>
                    </article>

                    <article class="process__step" data-step="4">
                        <div class="process__icon">
                            <div class="process__icon-circle" aria-hidden="true">📊</div>
                            <div class="process__num">4</div>
                        </div>
                        <h3 class="process__title">Review &amp; Re-book</h3>
                        <p class="process__desc">Track progress, adjust, keep momentum.</p>
                    </article>
                </div>

                <div class="process__controls" aria-hidden="true">
                    <button class="btn" data-action="start">Start</button>
                    <button class="btn" data-action="reset">Reset</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Simple Process Stepper (React Island) -->
    <section class="section" id="front-page-stepper">
        <div class="container reveal">
            <h2 class="section-title">Our Simple Process</h2>
            <ol class="stepper stepper--h" aria-label="Our simple process" data-component="StepperActive">
                <li class="step is-active" data-for="#services"><span class="step-dot">1</span><span
                        class="step-name">Services</span></li>
                <li class="step" data-for="#caretakers"><span class="step-dot">2</span><span
                        class="step-name">Caretakers</span></li>
                <li class="step" data-for="#why"><span class="step-dot">3</span><span class="step-name">Why Us</span>
                </li>
                <li class="step" data-for="#contact"><span class="step-dot">4</span><span
                        class="step-name">Contact</span></li>
            </ol>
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

    <section id="faq" class="faq section">
        <div class="container">
            <h2 class="section-title">Frequently Asked Questions</h2>

            <details class="faq-item" open>
                <summary>What types of pets do you care for?</summary>
                <div class="faq-body">Dogs, cats, rodents, birds, reptiles, livestock, and more. High-maintenance &amp;
                    special-needs pets are welcome.</div>
            </details>

            <details class="faq-item">
                <summary>How do I get updates about my pet?</summary>
                <div class="faq-body">Daily photo/video via WhatsApp or email, plus a summary at the end of each visit.
                </div>
            </details>

            <details class="faq-item">
                <summary>Do you provide habitat maintenance?</summary>
                <div class="faq-body">Yes&mdash;feeding schedules, water changes, substrate refresh, temperature &amp;
                    humidity checks.</div>
            </details>

            <details class="faq-item">
                <summary>How do you keep pets stimulated?</summary>
                <div class="faq-body">Enrichment plans: sniff walks, puzzle feeders, flirt poles, nose work, custom play
                    routines.</div>
            </details>

            <details class="faq-item">
                <summary>Is my pet&rsquo;s safety guaranteed?</summary>
                <div class="faq-body">Insured &amp; background-checked caretakers, GPS-logged visits, safety protocols,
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

    <section class="home-testimonials" id="testimonials">
        <!-- wave: testimonials top -->
        <div class="wave wave--top wave--flip" aria-hidden="true">
            <svg viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0,64 C240,96 480,0 720,32 C960,64 1200,112 1440,80 L1440,120 L0,120 Z"></path>
            </svg>
        </div>
        <div class="container">
            <h2 class="section-title">What Pet Parents Say</h2>
            <div class="rating-row" aria-label="Average rating 4.9 out of 5 on Google">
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
            <div class="testimonial-marquee t-grid">
                <div class="testimonial-marquee__track">
                    <div class="testimonial-marquee__group">
                        <article class="t-card">
                            <header class="t-head">
                                <img class="t-avatar"
                                    src="<?php echo get_template_directory_uri(); ?>/assets/images/avatars/1.jpeg"
                                    alt="">
                                <div class="t-author">
                                    <strong class="name">Lena G.</strong>
                                    <span class="meta"><span class="stars"
                                            aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span> &bull; Board
                                        &amp; Train</span>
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
                        <article class="t-card">
                            <header class="t-head">
                                <img class="t-avatar"
                                    src="<?php echo get_template_directory_uri(); ?>/assets/images/avatars/2.jpeg"
                                    alt="">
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
                        <article class="t-card">
                            <header class="t-head">
                                <img class="t-avatar"
                                    src="<?php echo get_template_directory_uri(); ?>/assets/images/avatars/3.jpeg"
                                    alt="">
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
                        <article class="t-card">
                            <header class="t-head">
                                <img class="t-avatar"
                                    src="<?php echo get_template_directory_uri(); ?>/assets/images/avatars/1.jpeg"
                                    alt="">
                                <div class="t-author">
                                    <strong class="name">Lena G.</strong>
                                    <span class="meta"><span class="stars"
                                            aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span> &bull; Board
                                        &amp; Train</span>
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
                        <article class="t-card">
                            <header class="t-head">
                                <img class="t-avatar"
                                    src="<?php echo get_template_directory_uri(); ?>/assets/images/avatars/2.jpeg"
                                    alt="">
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
                        <article class="t-card">
                            <header class="t-head">
                                <img class="t-avatar"
                                    src="<?php echo get_template_directory_uri(); ?>/assets/images/avatars/3.jpeg"
                                    alt="">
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
    <section id="social" class="social section" aria-label="Social Animals">
        <div class="container">
            <h2 class="section-title">Social Animals Gather Here</h2>
            <p class="section-subtitle">Meet some of our beloved companions.</p>
            <div class="social-grid">
                <figure class="s-card">
                    <div class="video-wrapper">
                        <video class="s-video" autoplay muted loop playsinline>
                            <source src="<?php echo get_template_directory_uri(); ?>/assets/videos/border_720p_h264.mp4"
                                type="video/mp4">
                        </video>
                    </div>
                    <figcaption><strong>Zara</strong><span>Reactivity → calm focus (8 weeks)</span></figcaption>
                </figure>
                <figure class="s-card">
                    <div class="video-wrapper">
                        <video class="s-video" autoplay muted loop playsinline>
                            <source src="<?php echo get_template_directory_uri(); ?>/assets/videos/cat_720p_h264.mp4"
                                type="video/mp4">
                        </video>
                    </div>
                    <figcaption><strong>Lily</strong><span>Loose-leash &amp; recall progress</span></figcaption>
                </figure>
                <figure class="s-card">
                    <div class="video-wrapper">
                        <video class="s-video" autoplay muted loop playsinline>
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
    <section id="contact" class="contact section" aria-label="Contact Us">
        <div class="container">
            <h2 class="section-title">Contact Us</h2>
            <p class="section-subtitle">Ready to get started? Book a free consultation today.</p>
            <div class="contact-grid">
                <article class="c-card c-benefits">
                    <h3 class="c-title">During your consult, we'll discuss:</h3>
                    <ul class="c-list">
                        <li>Goals &amp; baseline behaviors</li>
                        <li>Home routine &amp; enrichment</li>
                        <li>Program options &amp; schedule</li>
                        <li>Transparent pricing &amp; expected timeline</li>
                        <li>Care/safety protocols &amp; medication</li>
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
                            alt="Our service area map">
                    </div>
                </article>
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
                        <label class="f-field f-span2"><span>Tell us about your pet &amp; goals</span><textarea
                                name="message" rows="4"></textarea></label>
                    </div>
                    <div class="f-consent">
                        <input id="agree" type="checkbox" required />
                        <label for="agree">I agree to the <a href="/terms">Terms</a> &amp; <a
                                href="/privacy">Privacy</a>.</label>
                    </div>
                    <button class="btn btn--primary shine f-submit" type="submit">Send Request</button>
                    <p class="f-note">Average reply time: <strong>&lt; 2 hours</strong>.</p>
                </form>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section class="section section--cta-final cta-final" id="final-cta">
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

    <div id="float-cta-island" data-island="float-cta" data-phone="2404154103" data-wa="12404154103"></div>
</main>
<?php get_footer(); ?>

<script>
    // Process Timeline Animation
    (function () {
        'use strict';

        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        class ProcessTimeline {
            constructor() {
                this.stepsContainer = document.querySelector('.process__steps');
                this.progressBar = document.getElementById('processBar');
                this.steps = document.querySelectorAll('.process__step');
                this.startBtn = document.querySelector('[data-action="start"]');
                this.resetBtn = document.querySelector('[data-action="reset"]');
                this.animationInterval = null;
                this.currentStep = 0;
                this.totalSteps = this.steps.length;

                this.init();
            }

            init() {
                if (!this.stepsContainer || !this.progressBar) return;

                this.bindEvents();
                this.setupIntersectionObserver();
            }

            bindEvents() {
                if (this.startBtn) {
                    this.startBtn.addEventListener('click', () => this.startAnimation());
                }

                if (this.resetBtn) {
                    this.resetBtn.addEventListener('click', () => this.resetAnimation());
                }

                // Click on step to jump to that step
                this.steps.forEach((step, index) => {
                    step.addEventListener('click', () => this.jumpToStep(index + 1));
                });
            }

            setupIntersectionObserver() {
                if (prefersReducedMotion) return;

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateY(0)';
                        }
                    });
                }, {
                    threshold: 0.1,
                    rootMargin: '0px 0px -50px 0px'
                });

                this.steps.forEach((step, index) => {
                    step.style.opacity = '0';
                    step.style.transform = 'translateY(20px)';
                    step.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                    step.style.transitionDelay = `${index * 0.1}s`;
                    observer.observe(step);
                });
            }

            startAnimation() {
                if (this.animationInterval) return;

                this.resetAnimation();
                this.currentStep = 0;

                this.animationInterval = setInterval(() => {
                    this.currentStep++;

                    if (this.currentStep <= this.totalSteps) {
                        this.updateProgress();
                        this.updateStepStates();
                    } else {
                        this.stopAnimation();
                    }
                }, 2000);
            }

            resetAnimation() {
                this.stopAnimation();
                this.currentStep = 0;
                this.updateProgress();
                this.updateStepStates();
            }

            stopAnimation() {
                if (this.animationInterval) {
                    clearInterval(this.animationInterval);
                    this.animationInterval = null;
                }
            }

            jumpToStep(stepNumber) {
                this.stopAnimation();
                this.currentStep = stepNumber;
                this.updateProgress();
                this.updateStepStates();
            }

            updateProgress() {
                const progress = (this.currentStep / this.totalSteps) * 100;
                this.progressBar.style.width = `${progress}%`;
            }

            updateStepStates() {
                this.steps.forEach((step, index) => {
                    const stepNumber = index + 1;

                    // Remove all state classes
                    step.classList.remove('is-active', 'is-complete');

                    if (stepNumber < this.currentStep) {
                        step.classList.add('is-complete');
                    } else if (stepNumber === this.currentStep) {
                        step.classList.add('is-active');
                    }
                });
            }
        }

        // Initialize when DOM is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => new ProcessTimeline());
        } else {
            new ProcessTimeline();
        }
    })();
</script>