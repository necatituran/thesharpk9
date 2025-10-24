<?php
/**
 * Template Name: Caretakers
 * Description: Meet our professional pet caretakers
 */
get_header();
?>

<main class="page page--caretakers">

  <!-- HERO SECTION - Compact & Impactful -->
  <section class="caretakers-hero" id="caretakers-hero">
    <!-- Aurora Particles -->
    <div class="aurora-orb aurora-orb--1" aria-hidden="true"></div>
    <div class="aurora-orb aurora-orb--2" aria-hidden="true"></div>

    <div class="container">
      <div class="caretakers-hero__content">
        <span class="caretakers-hero__eyebrow">MEET THE TEAM</span>
        <h1 class="caretakers-hero__title">
          The People Who <span class="gold-word">Love</span> Your Pets
        </h1>
        <p class="caretakers-hero__subtitle">
          Certified, background-checked professionals who treat every pet like family
        </p>
      </div>
    </div>

    <!-- Wave divider -->
    <div class="wave wave--bottom" aria-hidden="true">
      <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
        <path d="M0,64 C240,96 480,0 720,32 C960,64 1200,112 1440,80 L1440,120 L0,120 Z" fill="currentColor"></path>
      </svg>
    </div>
  </section>

  <!-- MAIN CARETAKERS SECTION -->
  <section id="meet-caretakers" class="caretakers section" aria-label="Meet Our Caretakers">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">Meet Our Caretakers</h2>
        <p class="section-subtitle">Experienced, passionate professionals dedicated to your pet's wellbeing</p>
      </div>

      <div class="caretakers__grid">

        <!-- Caretaker Card 1: Rachael Lauren -->
        <article class="caretakers__card" itemscope itemtype="https://schema.org/Person" data-tilt>
          <div class="caretakers__card-gradient"></div>

          <header class="caretakers__head">
            <div class="caretakers__avatar">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/rachael.jpg"
                alt="Rachael Lauren" itemprop="image" loading="lazy">
              <div class="caretakers__avatar-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-width="2"/>
                </svg>
              </div>
            </div>
            <div class="caretakers__id">
              <h3 class="caretakers__name" itemprop="name">Rachael Lauren</h3>
              <span class="caretakers__role">SENIOR CARETAKER</span>
            </div>
          </header>

          <div class="caretakers__body">
            <p class="caretakers__bio">
              High-maintenance pet specialist. Expert in complex routines and medication administration.
            </p>

            <div class="caretakers__specialties">
              <ul class="caretakers__chips">
                <li>🐱 Cats</li>
                <li>🐔 Chickens</li>
                <li>🐕 Dogs</li>
                <li>🐄 Livestock</li>
                <li>🐹 Rodents</li>
              </ul>
            </div>

            <div class="caretakers__meta">
              <div class="caretakers__rating">
                <span class="stars">★★★★★</span>
                <span class="score">4.9</span>
              </div>
              <div class="caretakers__experience">8+ years • AKC CGC • CPR</div>
            </div>
          </div>

          <a class="caretakers__cta" href="<?php echo esc_url(home_url('/contact')); ?>">
            Book with Rachael
          </a>
        </article>

        <!-- Caretaker Card 2: Taylor Hendershot -->
        <article class="caretakers__card" itemscope itemtype="https://schema.org/Person" data-tilt>
          <div class="caretakers__card-gradient"></div>

          <header class="caretakers__head">
            <div class="caretakers__avatar">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/taylor.png"
                alt="Taylor Hendershot" itemprop="image" loading="lazy">
              <div class="caretakers__avatar-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-width="2"/>
                </svg>
              </div>
            </div>
            <div class="caretakers__id">
              <h3 class="caretakers__name" itemprop="name">Taylor Hendershot</h3>
              <span class="caretakers__role">EXOTIC SPECIALIST</span>
            </div>
          </header>

          <div class="caretakers__body">
            <p class="caretakers__bio">
              Exotic pet care specialist. Expert in aquariums, reptiles, and habitat creation.
            </p>

            <div class="caretakers__specialties">
              <ul class="caretakers__chips">
                <li>🐠 Aquariums</li>
                <li>🐸 Amphibians</li>
                <li>🐱 Cats</li>
                <li>🐕 Dogs</li>
                <li>🦎 Reptiles</li>
                <li>🐹 Rodents</li>
              </ul>
            </div>

            <div class="caretakers__meta">
              <div class="caretakers__rating">
                <span class="stars">★★★★★</span>
                <span class="score">5.0</span>
              </div>
              <div class="caretakers__experience">6 years • Fear-Free • First Aid</div>
            </div>
          </div>

          <a class="caretakers__cta" href="<?php echo esc_url(home_url('/contact')); ?>">
            Book with Taylor
          </a>
        </article>

        <!-- Caretaker Card 3: Nara Nemo -->
        <article class="caretakers__card" itemscope itemtype="https://schema.org/Person" data-tilt>
          <div class="caretakers__card-gradient"></div>

          <header class="caretakers__head">
            <div class="caretakers__avatar">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/nara.jpg"
                alt="Nara Nemo" itemprop="image" loading="lazy">
              <div class="caretakers__avatar-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-width="2"/>
                </svg>
              </div>
            </div>
            <div class="caretakers__id">
              <h3 class="caretakers__name" itemprop="name">Nara Nemo</h3>
              <span class="caretakers__role">ENRICHMENT SPECIALIST</span>
            </div>
          </header>

          <div class="caretakers__body">
            <p class="caretakers__bio">
              High-energy dog enrichment specialist. Expert in outdoor activities and pet photography.
            </p>

            <div class="caretakers__specialties">
              <ul class="caretakers__chips">
                <li>🐕 Dogs</li>
                <li>🐱 Cats</li>
                <li>🐄 Livestock</li>
                <li>🐔 Chickens</li>
              </ul>
            </div>

            <div class="caretakers__meta">
              <div class="caretakers__rating">
                <span class="stars">★★★★★</span>
                <span class="score">4.8</span>
              </div>
              <div class="caretakers__experience">10 years • Insured • Certified</div>
            </div>
          </div>

          <a class="caretakers__cta" href="<?php echo esc_url(home_url('/contact')); ?>">
            Book with Nara
          </a>
        </article>

      </div>
    </div>
  </section>

  <!-- WHY OUR CARETAKERS ARE DIFFERENT -->
  <section class="caretakers-why section" id="why-different">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">Why Our Caretakers Are Different</h2>
        <p class="section-subtitle">We don't just hire pet sitters—we partner with passionate professionals</p>
      </div>

      <div class="caretakers-why__grid">

        <article class="why-card" data-tilt>
          <div class="why-card__icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-width="2"/>
            </svg>
          </div>
          <h3 class="why-card__title">Rigorous Screening</h3>
          <p class="why-card__description">
            Every caretaker undergoes background checks, reference verification, and hands-on skill assessments before joining our team.
          </p>
        </article>

        <article class="why-card" data-tilt>
          <div class="why-card__icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke-width="2"/>
            </svg>
          </div>
          <h3 class="why-card__title">Ongoing Education</h3>
          <p class="why-card__description">
            Our team participates in regular training on pet first aid, behavior science, and species-specific care techniques.
          </p>
        </article>

        <article class="why-card" data-tilt>
          <div class="why-card__icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" stroke-width="2"/>
            </svg>
          </div>
          <h3 class="why-card__title">Genuine Passion</h3>
          <p class="why-card__description">
            We hire people who genuinely love animals—not just as a job, but as a calling. You'll see the difference in every interaction.
          </p>
        </article>

        <article class="why-card" data-tilt>
          <div class="why-card__icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" stroke-width="2"/>
            </svg>
          </div>
          <h3 class="why-card__title">Detailed Updates</h3>
          <p class="why-card__description">
            Photo updates, detailed visit notes, and real-time communication ensure you're always connected to your pet's care.
          </p>
        </article>

        <article class="why-card" data-tilt>
          <div class="why-card__icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke-width="2"/>
            </svg>
          </div>
          <h3 class="why-card__title">Fully Insured & Bonded</h3>
          <p class="why-card__description">
            Comprehensive liability insurance and bonding protect you, your home, and your pets during every visit.
          </p>
        </article>

        <article class="why-card" data-tilt>
          <div class="why-card__icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2"/>
            </svg>
          </div>
          <h3 class="why-card__title">24/7 Support</h3>
          <p class="why-card__description">
            Emergency support line available around the clock. Your caretaker is never more than a call away.
          </p>
        </article>

      </div>
    </div>
  </section>

  <!-- STATS SHOWCASE -->
  <section class="caretakers-stats section" id="stats">
    <div class="container">
      <div class="caretakers-stats__grid">

        <div class="stat-showcase" data-tilt>
          <div class="stat-showcase__icon">🏆</div>
          <div class="stat-showcase__value">300+</div>
          <div class="stat-showcase__label">Certifications Combined</div>
        </div>

        <div class="stat-showcase" data-tilt>
          <div class="stat-showcase__icon">⭐</div>
          <div class="stat-showcase__value">4.9</div>
          <div class="stat-showcase__label">Average Rating</div>
        </div>

        <div class="stat-showcase" data-tilt>
          <div class="stat-showcase__icon">🐾</div>
          <div class="stat-showcase__value">5,000+</div>
          <div class="stat-showcase__label">Happy Visits</div>
        </div>

        <div class="stat-showcase" data-tilt>
          <div class="stat-showcase__icon">📸</div>
          <div class="stat-showcase__value">100%</div>
          <div class="stat-showcase__label">Photo Updates</div>
        </div>

      </div>
    </div>
  </section>

  <!-- DAY IN THE LIFE GALLERY -->
  <section class="day-in-life section" id="gallery">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">A Day in the Life</h2>
        <p class="section-subtitle">See what your pet's day looks like with our caretakers</p>
      </div>

      <div class="day-in-life__grid">

        <div class="life-moment" data-tilt>
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/01.jpg"
               alt="Morning greeting" loading="lazy">
          <div class="life-moment__overlay">
            <div class="life-moment__time">8:00 AM</div>
            <div class="life-moment__title">Morning Greeting & Health Check</div>
          </div>
        </div>

        <div class="life-moment" data-tilt>
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/04.jpg"
               alt="Feeding time" loading="lazy">
          <div class="life-moment__overlay">
            <div class="life-moment__time">8:30 AM</div>
            <div class="life-moment__title">Breakfast & Medication</div>
          </div>
        </div>

        <div class="life-moment" data-tilt>
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/06.jpg"
               alt="Playtime" loading="lazy">
          <div class="life-moment__overlay">
            <div class="life-moment__time">10:00 AM</div>
            <div class="life-moment__title">Enrichment & Play</div>
          </div>
        </div>

        <div class="life-moment" data-tilt>
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/10.jpg"
               alt="Walk time" loading="lazy">
          <div class="life-moment__overlay">
            <div class="life-moment__time">2:00 PM</div>
            <div class="life-moment__title">Afternoon Walk & Exercise</div>
          </div>
        </div>

        <div class="life-moment" data-tilt>
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/08.JPG"
               alt="Cuddle time" loading="lazy">
          <div class="life-moment__overlay">
            <div class="life-moment__time">4:00 PM</div>
            <div class="life-moment__title">Bonding & Relaxation</div>
          </div>
        </div>

        <div class="life-moment" data-tilt>
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/gallery/03.jpg"
               alt="Evening care" loading="lazy">
          <div class="life-moment__overlay">
            <div class="life-moment__time">6:00 PM</div>
            <div class="life-moment__title">Dinner & Final Check</div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- CARETAKER-SPECIFIC TESTIMONIALS -->
  <section class="caretaker-testimonials section" id="testimonials">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">What Pet Parents Say</h2>
        <p class="section-subtitle">Real feedback about real care</p>
      </div>

      <div class="testimonials-grid">

        <article class="testimonial-card" data-tilt>
          <div class="testimonial-card__quote">
            "Rachael is amazing with my anxious cat. She sends detailed updates and photos every visit. My cat actually gets excited when she arrives!"
          </div>
          <div class="testimonial-card__author">
            <img src="https://i.pravatar.cc/150?img=45" alt="Sarah M." loading="lazy">
            <div>
              <div class="author-name">Sarah M.</div>
              <div class="author-location">Rockville, MD</div>
              <div class="author-rating">★★★★★</div>
            </div>
          </div>
          <div class="testimonial-card__caretaker">For Rachael Lauren</div>
        </article>

        <article class="testimonial-card" data-tilt>
          <div class="testimonial-card__quote">
            "Taylor is the only person I trust with my bearded dragon. The habitat maintenance is impeccable and she clearly knows exotic pets inside and out."
          </div>
          <div class="testimonial-card__author">
            <img src="https://i.pravatar.cc/150?img=33" alt="Mike D." loading="lazy">
            <div>
              <div class="author-name">Mike D.</div>
              <div class="author-location">Bethesda, MD</div>
              <div class="author-rating">★★★★★</div>
            </div>
          </div>
          <div class="testimonial-card__caretaker">For Taylor Hendershot</div>
        </article>

        <article class="testimonial-card" data-tilt>
          <div class="testimonial-card__quote">
            "Nara turns every visit into an adventure! My high-energy dog comes home happy and exhausted. The photo updates are incredible."
          </div>
          <div class="testimonial-card__author">
            <img src="https://i.pravatar.cc/150?img=27" alt="Jessica L." loading="lazy">
            <div>
              <div class="author-name">Jessica L.</div>
              <div class="author-location">Silver Spring, MD</div>
              <div class="author-rating">★★★★★</div>
            </div>
          </div>
          <div class="testimonial-card__caretaker">For Nara Nemo</div>
        </article>

      </div>
    </div>
  </section>

  <!-- FINAL CTA -->
  <section class="caretakers-cta section" id="caretakers-cta">
    <!-- Floating particles -->
    <div class="cta-final__floating-items">
      <div class="cta-final__floating-item cta-final__floating-item--paw-1" data-float-item></div>
      <div class="cta-final__floating-item cta-final__floating-item--bone-1" data-float-item></div>
      <div class="cta-final__floating-item cta-final__floating-item--ball-1" data-float-item></div>
    </div>

    <div class="container">
      <div class="caretakers-cta__content">
        <h2 class="caretakers-cta__title">Ready to Meet Your Pet's New Favorite Person?</h2>
        <p class="caretakers-cta__subtitle">
          Book a free meet & greet with one of our caretakers
        </p>
        <div class="caretakers-cta__actions">
          <a href="tel:2404154103" class="btn btn--primary btn--lg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" stroke-width="2"/>
            </svg>
            Call (240) 415-4103
          </a>
          <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn--secondary btn--lg">
            Schedule Meet & Greet
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M5 12h14M12 5l7 7-7 7" stroke-width="2"/>
            </svg>
          </a>
        </div>

        <div class="caretakers-cta__trust">
          <div class="trust-item">⭐ 4.9/5 Average Rating</div>
          <div class="trust-item">✓ All Background-Checked</div>
          <div class="trust-item">🏆 Fully Certified</div>
        </div>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>
