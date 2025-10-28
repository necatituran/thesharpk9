<?php
/**
 * Template Name: About Us
 * Description: Our story, mission, and values with creative design
 */
get_header(); ?>

<main class="page page--about-us">

  <!-- Opening Story Banner -->
  <section class="about-opening">
    <div class="container-fluid">
      <div class="about-opening__grid">
        <div class="about-opening__content">
          <span class="about-opening__eyebrow">Our Story</span>
          <h1 class="about-opening__title">
            Where <span class="highlight">Love</span> Meets<br>
            <span class="highlight">Professional</span> Care
          </h1>
          <p class="about-opening__text">
            Since 2015, we've been more than just a pet care service. We're a family of animal lovers dedicated to providing your furry friends with the same love, attention, and quality care we give our own pets.
          </p>
          <div class="about-opening__stats">
            <div class="stat-pill">
              <span class="stat-pill__value">8+</span>
              <span class="stat-pill__label">Years</span>
            </div>
            <div class="stat-pill">
              <span class="stat-pill__value">5,000+</span>
              <span class="stat-pill__label">Happy Pets</span>
            </div>
            <div class="stat-pill">
              <span class="stat-pill__value">98%</span>
              <span class="stat-pill__label">Satisfaction</span>
            </div>
          </div>
        </div>
        <div class="about-opening__visual">
          <div class="about-visual-grid">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/happy_dog_default.png" alt="Happy dogs in our care" class="visual-grid__large">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dog_training_2.jpg" alt="Professional care" class="visual-grid__small">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Our Journey Timeline -->
  <section class="our-journey">
    <div class="container-fluid">
      <div class="section-header section-header--center">
        <h2 class="section-title">Our Journey</h2>
        <p class="section-subtitle">From a small passion project to your trusted pet care partner</p>
      </div>

      <div class="journey-roadmap">
        <!-- Animated Path SVG -->
        <svg class="journey-path" viewBox="0 0 1200 800" preserveAspectRatio="none">
          <defs>
            <linearGradient id="pathGradient" x1="0%" y1="0%" x2="100%" y2="0%">
              <stop offset="0%" style="stop-color:var(--primary);stop-opacity:0.6" />
              <stop offset="50%" style="stop-color:var(--secondary);stop-opacity:0.6" />
              <stop offset="100%" style="stop-color:var(--primary);stop-opacity:0.6" />
            </linearGradient>
          </defs>
          <path class="journey-path__line"
                d="M 100 650 Q 300 450 500 500 T 900 350 Q 1000 300 1100 250"
                stroke="url(#pathGradient)"
                stroke-width="6"
                fill="none"
                stroke-linecap="round"
                stroke-dasharray="10 15"/>
        </svg>

        <!-- 2015 - Bottom Left -->
        <div class="journey-milestone journey-milestone--1" data-year="2015">
          <div class="journey-milestone__clay-card">
            <div class="clay-card__shine"></div>
            <div class="journey-milestone__image-wrapper">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/happy_dog_default.png" alt="The Beginning">
              <div class="image-wrapper__gradient"></div>
            </div>
            <div class="journey-milestone__content">
              <div class="milestone-year-badge">
                <span class="year-number">2015</span>
                <div class="year-badge__glow"></div>
              </div>
              <h3 class="milestone-title">The Beginning</h3>
              <p class="milestone-description">Just 2 caretakers, a dream, and endless love</p>
              <div class="milestone-icon">
                <svg viewBox="0 0 24 24" fill="currentColor">
                  <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/>
                </svg>
              </div>
            </div>
          </div>
        </div>

        <!-- 2017 - Top Center-Left -->
        <div class="journey-milestone journey-milestone--2" data-year="2017">
          <div class="journey-milestone__clay-card">
            <div class="clay-card__shine"></div>
            <div class="journey-milestone__image-wrapper">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dog_training_3.jpg" alt="Certified Excellence">
              <div class="image-wrapper__gradient"></div>
            </div>
            <div class="journey-milestone__content">
              <div class="milestone-year-badge">
                <span class="year-number">2017</span>
                <div class="year-badge__glow"></div>
              </div>
              <h3 class="milestone-title">Certified Excellence</h3>
              <p class="milestone-description">Professional certifications achieved</p>
              <div class="milestone-icon">
                <svg viewBox="0 0 24 24" fill="currentColor">
                  <path d="M12 15c-1.66 0-3-1.34-3-3 0-1.66 1.34-3 3-3s3 1.34 3 3c0 1.66-1.34 3-3 3zm0-13C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/>
                </svg>
              </div>
            </div>
          </div>
        </div>

        <!-- 2019 - Middle Center-Right -->
        <div class="journey-milestone journey-milestone--3" data-year="2019">
          <div class="journey-milestone__clay-card">
            <div class="clay-card__shine"></div>
            <div class="journey-milestone__image-wrapper">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dog_training_4.jpg" alt="Training Program">
              <div class="image-wrapper__gradient"></div>
            </div>
            <div class="journey-milestone__content">
              <div class="milestone-year-badge">
                <span class="year-number">2019</span>
                <div class="year-badge__glow"></div>
              </div>
              <h3 class="milestone-title">Training Program</h3>
              <p class="milestone-description">Transforming behaviors, building bonds</p>
              <div class="milestone-icon">
                <svg viewBox="0 0 24 24" fill="currentColor">
                  <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                </svg>
              </div>
            </div>
          </div>
        </div>

        <!-- 2023 - Top Right -->
        <div class="journey-milestone journey-milestone--4" data-year="2023">
          <div class="journey-milestone__clay-card">
            <div class="clay-card__shine"></div>
            <div class="journey-milestone__image-wrapper">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dog_training_1.jpg" alt="Community Leaders">
              <div class="image-wrapper__gradient"></div>
            </div>
            <div class="journey-milestone__content">
              <div class="milestone-year-badge">
                <span class="year-number">2023</span>
                <div class="year-badge__glow"></div>
              </div>
              <h3 class="milestone-title">5,000+ Happy Pets</h3>
              <p class="milestone-description">Community leaders, trusted partners</p>
              <div class="milestone-icon">
                <svg viewBox="0 0 24 24" fill="currentColor">
                  <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                </svg>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Core Values - 3D Clay Bento Grid -->
  <section class="core-values">
    <div class="container-fluid">
      <div class="section-header section-header--center">
        <span class="section-eyebrow">What Drives Us</span>
        <h2 class="section-title">Our Core Values</h2>
        <p class="section-subtitle">The principles that guide everything we do</p>
      </div>

      <div class="values-clay-grid">
        <!-- Love First - HERO CARD (2x2) -->
        <article class="clay-value clay-value--hero">
          <div class="clay-value__3d-wrapper">
            <div class="clay-value__shine-layer"></div>
            <div class="clay-value__depth-layer"></div>
            <div class="clay-value__image-container">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/happy_dog_default.png" alt="Love First">
              <div class="image-container__glow"></div>
            </div>
            <div class="clay-value__content">
              <div class="floating-icon floating-icon--hero">
                <div class="icon-pulse"></div>
                <svg viewBox="0 0 24 24" fill="currentColor">
                  <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
              </div>
              <h3 class="clay-value__title">Love First</h3>
              <p class="clay-value__text">Every pet deserves unconditional love and compassion</p>
            </div>
          </div>
        </article>

        <!-- Safety Always - STANDARD CLAY CARD -->
        <article class="clay-value clay-value--standard clay-value--primary">
          <div class="clay-value__3d-wrapper">
            <div class="clay-value__shine-layer"></div>
            <div class="clay-value__depth-layer"></div>
            <div class="clay-value__content">
              <div class="floating-icon">
                <div class="icon-pulse"></div>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
              </div>
              <h3 class="clay-value__title">Safety Always</h3>
              <p class="clay-value__text">Certified professionals, secure environments</p>
            </div>
          </div>
        </article>

        <!-- Excellence - TALL PHOTO CARD (1x2) -->
        <article class="clay-value clay-value--tall clay-value--photo">
          <div class="clay-value__3d-wrapper">
            <div class="clay-value__shine-layer"></div>
            <div class="clay-value__depth-layer"></div>
            <div class="clay-value__image-container">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dog_training_3.jpg" alt="Excellence">
              <div class="image-container__glow"></div>
              <div class="image-container__overlay"></div>
            </div>
            <div class="clay-value__content">
              <div class="floating-icon floating-icon--glass">
                <div class="icon-pulse"></div>
                <svg viewBox="0 0 24 24" fill="currentColor">
                  <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/>
                </svg>
              </div>
              <h3 class="clay-value__title">Excellence</h3>
              <p class="clay-value__text">Exceeding expectations</p>
            </div>
          </div>
        </article>

        <!-- Community - STANDARD CLAY CARD -->
        <article class="clay-value clay-value--standard clay-value--secondary">
          <div class="clay-value__3d-wrapper">
            <div class="clay-value__shine-layer"></div>
            <div class="clay-value__depth-layer"></div>
            <div class="clay-value__content">
              <div class="floating-icon">
                <div class="icon-pulse"></div>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                  <circle cx="9" cy="7" r="4"/>
                  <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                  <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
              </div>
              <h3 class="clay-value__title">Community</h3>
              <p class="clay-value__text">Supportive network of pet lovers</p>
            </div>
          </div>
        </article>

        <!-- Communication - WIDE PHOTO CARD (2x1) -->
        <article class="clay-value clay-value--wide clay-value--photo">
          <div class="clay-value__3d-wrapper">
            <div class="clay-value__shine-layer"></div>
            <div class="clay-value__depth-layer"></div>
            <div class="clay-value__image-container">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dog_training_4.jpg" alt="Communication">
              <div class="image-container__glow"></div>
              <div class="image-container__overlay"></div>
            </div>
            <div class="clay-value__content">
              <div class="floating-icon floating-icon--glass">
                <div class="icon-pulse"></div>
                <svg viewBox="0 0 24 24" fill="currentColor">
                  <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
              </div>
              <h3 class="clay-value__title">Clear Communication</h3>
              <p class="clay-value__text">Transparent, honest updates keeping you informed</p>
            </div>
          </div>
        </article>

        <!-- Reliability - STANDARD CLAY CARD -->
        <article class="clay-value clay-value--standard clay-value--accent">
          <div class="clay-value__3d-wrapper">
            <div class="clay-value__shine-layer"></div>
            <div class="clay-value__depth-layer"></div>
            <div class="clay-value__content">
              <div class="floating-icon">
                <div class="icon-pulse"></div>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <circle cx="12" cy="12" r="10"/>
                  <polyline points="12 6 12 12 16 14"/>
                </svg>
              </div>
              <h3 class="clay-value__title">Reliability</h3>
              <p class="clay-value__text">Dependable service every time</p>
            </div>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- Mission & Vision -->
  <section class="mission-vision">
    <div class="container">
      <div class="mission-vision__grid">
        <div class="mission-panel">
          <div class="panel-icon">🎯</div>
          <h2 class="panel-title">Our Mission</h2>
          <p class="panel-text">
            To provide exceptional, loving, and professional pet care services that give pet owners complete peace of mind while their furry family members receive the highest quality attention, exercise, and companionship.
          </p>
          <ul class="panel-list">
            <li>Professional certified care</li>
            <li>Personalized attention</li>
            <li>Safe & loving environment</li>
            <li>Transparent communication</li>
          </ul>
        </div>

        <div class="vision-panel">
          <div class="panel-icon">🚀</div>
          <h2 class="panel-title">Our Vision</h2>
          <p class="panel-text">
            To become the most trusted and beloved pet care community, where every pet receives world-class care, every owner has complete confidence, and every team member is empowered to make a positive impact.
          </p>
          <ul class="panel-list">
            <li>Industry-leading standards</li>
            <li>Growing community impact</li>
            <li>Innovation in pet care</li>
            <li>Empowered team culture</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- By The Numbers -->
  <section class="by-the-numbers">
    <div class="container">
      <div class="section-header section-header--center">
        <h2 class="section-title">Impact by the Numbers</h2>
        <p class="section-subtitle">Our commitment measured in results</p>
      </div>

      <div class="numbers__grid">
        <div class="number-card">
          <div class="number-card__value" data-count="5000">5,000+</div>
          <div class="number-card__label">Happy Pets Cared For</div>
          <div class="number-card__icon">🐾</div>
        </div>

        <div class="number-card">
          <div class="number-card__value" data-count="98">98%</div>
          <div class="number-card__label">Client Satisfaction Rate</div>
          <div class="number-card__icon">⭐</div>
        </div>

        <div class="number-card">
          <div class="number-card__value" data-count="15">15+</div>
          <div class="number-card__label">Certified Professionals</div>
          <div class="number-card__icon">👥</div>
        </div>

        <div class="number-card">
          <div class="number-card__value" data-count="50000">50,000+</div>
          <div class="number-card__label">Hours of Care Provided</div>
          <div class="number-card__icon">⏰</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Team Spotlight -->
  <section class="team-spotlight">
    <div class="container">
      <div class="section-header section-header--center">
        <span class="section-eyebrow">Meet The Founders</span>
        <h2 class="section-title">Passionate Pet Lovers</h2>
        <p class="section-subtitle">The people behind our mission</p>
      </div>

      <div class="team__grid">
        <article class="founder-card">
          <div class="founder-card__image">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dog_training_3.jpg" alt="Rachael Martin - Co-Founder">
            <div class="founder-card__overlay">
              <p class="founder-card__quote">"Every pet deserves to feel loved and safe. That's our promise."</p>
            </div>
          </div>
          <div class="founder-card__info">
            <h3 class="founder-card__name">Rachael Martin</h3>
            <span class="founder-card__role">Co-Founder & CEO</span>
            <p class="founder-card__bio">15+ years in animal care, certified trainer, and lifelong animal advocate.</p>
          </div>
        </article>

        <article class="founder-card">
          <div class="founder-card__image">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dog_training_4.jpg" alt="Taylor Hendershot - Co-Founder">
            <div class="founder-card__overlay">
              <p class="founder-card__quote">"Building trust through transparency and excellence."</p>
            </div>
          </div>
          <div class="founder-card__info">
            <h3 class="founder-card__name">Taylor Hendershot</h3>
            <span class="founder-card__role">Co-Founder & COO</span>
            <p class="founder-card__bio">Veterinary technician background, operations expert, and dog dad of 3.</p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- Final CTA -->
  <section class="about-cta">
    <div class="container">
      <div class="about-cta__content">
        <h2 class="about-cta__title">Join Our Growing Family</h2>
        <p class="about-cta__text">
          Experience the difference that professional, loving pet care makes. Your furry friend deserves the best.
        </p>
        <div class="about-cta__actions">
          <a href="#contact" class="btn btn--primary btn--large">Get Started Today</a>
          <a href="<?php echo esc_url(home_url('/our-services')); ?>" class="btn btn--secondary btn--large">Explore Services</a>
        </div>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>
