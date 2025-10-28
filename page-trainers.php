<?php
/**
 * Template Name: Trainers
 * Description: Professional dog trainers with creative design
 */
get_header(); ?>

<main class="page page--trainers">

  <!-- Split Screen Opening Banner -->
  <section class="trainers-opening">
    <div class="container-fluid">
      <div class="trainers-opening__grid">
        <div class="trainers-opening__content">
          <span class="trainers-opening__eyebrow">Expert Dog Training</span>
          <h1 class="trainers-opening__title">
            Transform <span class="highlight">Behavior</span><br>
            Build <span class="highlight">Confidence</span><br>
            Create <span class="highlight">Connection</span>
          </h1>
          <p class="trainers-opening__description">
            Our certified trainers use science-backed, positive reinforcement methods to help your dog become their best self. From basic obedience to complex behavior modification.
          </p>
          <div class="trainers-opening__stats-mini">
            <div class="stat-mini">
              <span class="stat-mini__value">500+</span>
              <span class="stat-mini__label">Dogs Trained</span>
            </div>
            <div class="stat-mini">
              <span class="stat-mini__value">98%</span>
              <span class="stat-mini__label">Success Rate</span>
            </div>
            <div class="stat-mini">
              <span class="stat-mini__value">15+</span>
              <span class="stat-mini__label">Years Experience</span>
            </div>
          </div>
        </div>
        <div class="trainers-opening__visual">
          <div class="image-stack">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dog_training_1.jpg" alt="Professional dog training session" class="image-stack__main">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dog_training_2.jpg" alt="Happy trained dog" class="image-stack__floating">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Training Philosophy Cards -->
  <section class="training-philosophy">
    <div class="container">
      <div class="section-header section-header--center">
        <h2 class="section-title">Our Training Philosophy</h2>
        <p class="section-subtitle">Science-based methods that build lasting results through positive reinforcement</p>
      </div>
      <div class="philosophy__grid">
        <div class="philosophy-card" data-tilt>
          <div class="philosophy-card__icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <h3 class="philosophy-card__title">Positive Reinforcement</h3>
          <p class="philosophy-card__text">We <strong>reward good behavior</strong> to encourage repetition, creating <strong>happy, confident dogs</strong> who love to learn.</p>
        </div>

        <div class="philosophy-card" data-tilt>
          <div class="philosophy-card__icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M22 12h-4l-3 9L9 3l-3 9H2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <h3 class="philosophy-card__title">Science-Backed Methods</h3>
          <p class="philosophy-card__text">Our techniques are based on <strong>modern behavioral science</strong> and <strong>veterinary-approved</strong> training protocols.</p>
        </div>

        <div class="philosophy-card" data-tilt>
          <div class="philosophy-card__icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <h3 class="philosophy-card__title">Relationship-Focused</h3>
          <p class="philosophy-card__text">We strengthen the <strong>bond between you and your dog</strong>, building <strong>trust and communication</strong> that lasts.</p>
        </div>

        <div class="philosophy-card" data-tilt>
          <div class="philosophy-card__icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <h3 class="philosophy-card__title">Customized Approach</h3>
          <p class="philosophy-card__text"><strong>Every dog is unique.</strong> We tailor our training to your dog's <strong>personality, breed, and specific needs</strong>.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Meet Our Expert Trainers -->
  <section class="trainers-roster">
    <div class="container">
      <div class="section-header section-header--center">
        <span class="section-eyebrow">Expert Team</span>
        <h2 class="section-title">Meet Your Trainers</h2>
        <p class="section-subtitle">Certified professionals with decades of combined experience</p>
      </div>

      <div class="trainers-roster__grid">
        <!-- Trainer 1 -->
        <article class="trainer-card">
          <div class="trainer-card__head">
            <div class="trainer-card__avatar">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/rachael.jpg" alt="Rachael Lauren">
              <div class="trainer-card__avatar-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" stroke-width="2"/>
                </svg>
              </div>
            </div>
            <div class="trainer-card__id">
              <h3 class="trainer-card__name">Rachael Lauren</h3>
              <span class="trainer-card__role">Lead Trainer</span>
            </div>
          </div>
          <div class="trainer-card__body">
            <p class="trainer-card__bio">Specialized in positive reinforcement and behavior modification.</p>
            <div class="trainer-card__specialties">
              <ul class="trainer-card__chips">
                <li>Obedience</li>
                <li>Aggression</li>
                <li>Service Dogs</li>
              </ul>
            </div>
            <div class="trainer-card__meta">
              <div class="trainer-card__rating">
                <span class="stars">★★★★★</span>
                <span class="score">4.9</span>
              </div>
              <div class="trainer-card__experience">8+ years • CPDT-KA</div>
            </div>
            <a href="#contact" class="trainer-card__cta">Book with Rachael</a>
          </div>
        </article>

        <!-- Trainer 2 -->
        <article class="trainer-card">
          <div class="trainer-card__head">
            <div class="trainer-card__avatar">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/taylor.png" alt="Taylor Hendershot">
              <div class="trainer-card__avatar-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" stroke-width="2"/>
                </svg>
              </div>
            </div>
            <div class="trainer-card__id">
              <h3 class="trainer-card__name">Taylor Hendershot</h3>
              <span class="trainer-card__role">Puppy Specialist</span>
            </div>
          </div>
          <div class="trainer-card__body">
            <p class="trainer-card__bio">Expert in early socialization and building confident puppies.</p>
            <div class="trainer-card__specialties">
              <ul class="trainer-card__chips">
                <li>Puppies</li>
                <li>Socialization</li>
                <li>Basic Manners</li>
              </ul>
            </div>
            <div class="trainer-card__meta">
              <div class="trainer-card__rating">
                <span class="stars">★★★★★</span>
                <span class="score">5.0</span>
              </div>
              <div class="trainer-card__experience">6 years • KPA-CTP</div>
            </div>
            <a href="#contact" class="trainer-card__cta">Book with Taylor</a>
          </div>
        </article>

        <!-- Trainer 3 -->
        <article class="trainer-card">
          <div class="trainer-card__head">
            <div class="trainer-card__avatar">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/nara.jpg" alt="Nara Nemo">
              <div class="trainer-card__avatar-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" stroke-width="2"/>
                </svg>
              </div>
            </div>
            <div class="trainer-card__id">
              <h3 class="trainer-card__name">Nara Nemo</h3>
              <span class="trainer-card__role">Advanced Trainer</span>
            </div>
          </div>
          <div class="trainer-card__body">
            <p class="trainer-card__bio">Competition obedience and therapy dog preparation expert.</p>
            <div class="trainer-card__specialties">
              <ul class="trainer-card__chips">
                <li>Advanced Obedience</li>
                <li>Therapy Dogs</li>
                <li>Competition</li>
              </ul>
            </div>
            <div class="trainer-card__meta">
              <div class="trainer-card__rating">
                <span class="stars">★★★★★</span>
                <span class="score">4.8</span>
              </div>
              <div class="trainer-card__experience">10 years • AKC CGC</div>
            </div>
            <a href="#contact" class="trainer-card__cta">Book with Nara</a>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- Training Programs -->
  <section class="training-programs">
    <div class="container">
      <div class="section-header section-header--center">
        <h2 class="section-title">Training Programs</h2>
        <p class="section-subtitle">Comprehensive programs designed for every stage and challenge</p>
      </div>

      <div class="programs__grid">
        <div class="program-card program-card--featured">
          <div class="program-card__ribbon">Most Popular</div>
          <div class="program-card__header">
            <div class="program-card__icon">🐕</div>
            <h3 class="program-card__title">Puppy Foundations</h3>
          </div>
          <p class="program-card__description">Perfect foundation with socialization, potty training, and basic commands for pups 8-20 weeks old.</p>
          <ul class="program-card__features">
            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12" stroke-width="2"/></svg>6-week program</li>
            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12" stroke-width="2"/></svg>Socialization playtime</li>
            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12" stroke-width="2"/></svg>House training</li>
            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12" stroke-width="2"/></svg>Basic commands</li>
          </ul>
          <a href="#contact" class="program-card__cta">Get Pricing</a>
        </div>

        <div class="program-card">
          <div class="program-card__header">
            <div class="program-card__icon">🎓</div>
            <h3 class="program-card__title">Advanced Obedience</h3>
          </div>
          <p class="program-card__description">Master off-leash control, distance commands, and complex behaviors for a well-mannered companion.</p>
          <ul class="program-card__features">
            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12" stroke-width="2"/></svg>8-week intensive</li>
            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12" stroke-width="2"/></svg>Off-leash reliability</li>
            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12" stroke-width="2"/></svg>Distraction training</li>
            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12" stroke-width="2"/></svg>AKC CGC prep</li>
          </ul>
          <a href="#contact" class="program-card__cta">Get Pricing</a>
        </div>

        <div class="program-card">
          <div class="program-card__header">
            <div class="program-card__icon">🧠</div>
            <h3 class="program-card__title">Behavior Modification</h3>
          </div>
          <p class="program-card__description">Address reactivity, aggression, anxiety, and fear with proven behavior modification protocols.</p>
          <ul class="program-card__features">
            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12" stroke-width="2"/></svg>Custom duration</li>
            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12" stroke-width="2"/></svg>Behavioral assessment</li>
            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12" stroke-width="2"/></svg>Counter-conditioning</li>
            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12" stroke-width="2"/></svg>Follow-up support</li>
          </ul>
          <a href="#contact" class="program-card__cta">Get Pricing</a>
        </div>

        <div class="program-card">
          <div class="program-card__header">
            <div class="program-card__icon">🏆</div>
            <h3 class="program-card__title">Therapy/Service Prep</h3>
          </div>
          <p class="program-card__description">Prepare your dog for therapy work or service dog certification with specialized training.</p>
          <ul class="program-card__features">
            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12" stroke-width="2"/></svg>12-week program</li>
            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12" stroke-width="2"/></svg>Public access training</li>
            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12" stroke-width="2"/></svg>Task-specific skills</li>
            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12" stroke-width="2"/></svg>Certification guidance</li>
          </ul>
          <a href="#contact" class="program-card__cta">Get Pricing</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Success Stories -->
  <section class="success-stories">
    <div class="container">
      <div class="section-header section-header--center">
        <span class="section-eyebrow">Real Results</span>
        <h2 class="section-title">Transformation Stories</h2>
        <p class="section-subtitle">Real dogs, real progress, real impact</p>
      </div>

      <div class="success-stories__grid">
        <!-- Story 1 -->
        <article class="success-card">
          <!-- Before/After Photo Section -->
          <div class="success-card__photos">
            <div class="success-card__photo-side success-card__photo-side--before">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dog_training_1.jpg" alt="Luna before training">
            </div>
            <div class="success-card__photo-side success-card__photo-side--after">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dog_training_2.jpg" alt="Luna after training">
            </div>
          </div>

          <div class="success-card__content">
            <div class="success-card__badge">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" stroke-width="2"/>
              </svg>
            </div>

            <div class="success-card__dog-header">
              <h3 class="success-card__dog-name">Luna</h3>
              <span class="success-card__breed">German Shepherd</span>
            </div>

            <!-- Transformation Section -->
            <div class="success-card__transformation">
              <div class="transformation-box transformation-box--before">
                <div class="transformation-label">
                  <span class="transformation-icon">😟</span> Before
                </div>
                <p class="transformation-text">Lunging at dogs, walks were stressful, avoiding parks entirely</p>
              </div>

              <div class="transformation-arrow">→</div>

              <div class="transformation-box transformation-box--after">
                <div class="transformation-label">
                  <span class="transformation-icon">😊</span> After
                </div>
                <p class="transformation-text">Calm walks, confident in busy areas, off-leash ready</p>
              </div>
            </div>

            <!-- Testimonial -->
            <div class="success-card__quote-box">
              <p class="success-card__quote">
                Rachael <strong>worked miracles</strong>. We went from <strong>dreading walks</strong> to enjoying them every single day!
              </p>
            </div>

            <footer class="success-card__footer">
              <div class="success-card__author">
                <span class="author-name">Jennifer K.</span>
                <span class="author-location">Denver, CO</span>
              </div>
              <div class="success-card__rating">★★★★★</div>
            </footer>
          </div>
        </article>

        <!-- Story 2 -->
        <article class="success-card">
          <!-- Before/After Photo Section -->
          <div class="success-card__photos">
            <div class="success-card__photo-side success-card__photo-side--before">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dog_training_3.jpg" alt="Max before training">
            </div>
            <div class="success-card__photo-side success-card__photo-side--after">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dog_training_4.jpg" alt="Max after training">
            </div>
          </div>

          <div class="success-card__content">
            <div class="success-card__badge">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" stroke-width="2"/>
              </svg>
            </div>

            <div class="success-card__dog-header">
              <h3 class="success-card__dog-name">Max</h3>
              <span class="success-card__breed">Rescue Mix</span>
            </div>

            <!-- Transformation Section -->
            <div class="success-card__transformation">
              <div class="transformation-box transformation-box--before">
                <div class="transformation-label">
                  <span class="transformation-icon">😟</span> Before
                </div>
                <p class="transformation-text">Fear-based aggression, separation anxiety, house soiling</p>
              </div>

              <div class="transformation-arrow">→</div>

              <div class="transformation-box transformation-box--after">
                <div class="transformation-label">
                  <span class="transformation-icon">😊</span> After
                </div>
                <p class="transformation-text">Confident, friendly, stays home alone 6+ hours happily</p>
              </div>
            </div>

            <!-- Testimonial -->
            <div class="success-card__quote-box">
              <p class="success-card__quote">
                Taylor gave us <strong>hope</strong> when we were ready to give up. Max is the dog we <strong>always knew he could be</strong>.
              </p>
            </div>

            <footer class="success-card__footer">
              <div class="success-card__author">
                <span class="author-name">Robert & Lisa M.</span>
                <span class="author-location">Aurora, CO</span>
              </div>
              <div class="success-card__rating">★★★★★</div>
            </footer>
          </div>
        </article>

        <!-- Story 3 -->
        <article class="success-card">
          <!-- Before/After Photo Section -->
          <div class="success-card__photos">
            <div class="success-card__photo-side success-card__photo-side--before">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dog_training_2.jpg" alt="Bella before training">
            </div>
            <div class="success-card__photo-side success-card__photo-side--after">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dog_training_1.jpg" alt="Bella after training">
            </div>
          </div>

          <div class="success-card__content">
            <div class="success-card__badge">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" stroke-width="2"/>
              </svg>
            </div>

            <div class="success-card__dog-header">
              <h3 class="success-card__dog-name">Bella</h3>
              <span class="success-card__breed">Labrador Puppy</span>
            </div>

            <!-- Transformation Section -->
            <div class="success-card__transformation">
              <div class="transformation-box transformation-box--before">
                <div class="transformation-label">
                  <span class="transformation-icon">😟</span> Before
                </div>
                <p class="transformation-text">Jumping, mouthing, ignoring commands, house accidents</p>
              </div>

              <div class="transformation-arrow">→</div>

              <div class="transformation-box transformation-box--after">
                <div class="transformation-label">
                  <span class="transformation-icon">😊</span> After
                </div>
                <p class="transformation-text">Perfect manners, polite greetings, fully house trained</p>
              </div>
            </div>

            <!-- Testimonial -->
            <div class="success-card__quote-box">
              <p class="success-card__quote">
                The <strong>puppy program</strong> was life-changing. Bella learned fast and we learned how to <strong>guide her</strong>. Best decision!
              </p>
            </div>

            <footer class="success-card__footer">
              <div class="success-card__author">
                <span class="author-name">David S.</span>
                <span class="author-location">Lakewood, CO</span>
              </div>
              <div class="success-card__rating">★★★★★</div>
            </footer>
          </div>
        </article>

        <!-- Story 4 -->
        <article class="success-card">
          <!-- Before/After Photo Section -->
          <div class="success-card__photos">
            <div class="success-card__photo-side success-card__photo-side--before">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dog_training_3.jpg" alt="Rocky before training">
            </div>
            <div class="success-card__photo-side success-card__photo-side--after">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dog_training_4.jpg" alt="Rocky after training">
            </div>
          </div>

          <div class="success-card__content">
            <div class="success-card__badge">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" stroke-width="2"/>
              </svg>
            </div>

            <div class="success-card__dog-header">
              <h3 class="success-card__dog-name">Rocky</h3>
              <span class="success-card__breed">Pit Bull Mix</span>
            </div>

            <!-- Transformation Section -->
            <div class="success-card__transformation">
              <div class="transformation-box transformation-box--before">
                <div class="transformation-label">
                  <span class="transformation-icon">😟</span> Before
                </div>
                <p class="transformation-text">Dog reactivity, leash pulling, fearful of strangers</p>
              </div>

              <div class="transformation-arrow">→</div>

              <div class="transformation-box transformation-box--after">
                <div class="transformation-label">
                  <span class="transformation-icon">😊</span> After
                </div>
                <p class="transformation-text">Walks calmly past dogs, loose leash, welcomes visitors</p>
              </div>
            </div>

            <!-- Testimonial -->
            <div class="success-card__quote-box">
              <p class="success-card__quote">
                Nara's <strong>patience and expertise</strong> transformed Rocky. He went from scary to <strong>therapy dog certified</strong>!
              </p>
            </div>

            <footer class="success-card__footer">
              <div class="success-card__author">
                <span class="author-name">Michael P.</span>
                <span class="author-location">Denver, CO</span>
              </div>
              <div class="success-card__rating">★★★★★</div>
            </footer>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- Animated Stats Banner -->
  <section class="trainers-stats-banner">
    <div class="container">
      <div class="stats-banner__grid">
        <div class="stat-banner-item" data-count="500">
          <div class="stat-banner-item__icon">🐕</div>
          <div class="stat-banner-item__value">500+</div>
          <div class="stat-banner-item__label">Dogs Successfully Trained</div>
        </div>
        <div class="stat-banner-item" data-count="98">
          <div class="stat-banner-item__icon">✅</div>
          <div class="stat-banner-item__value">98%</div>
          <div class="stat-banner-item__label">Success Rate</div>
        </div>
        <div class="stat-banner-item" data-count="15">
          <div class="stat-banner-item__icon">⭐</div>
          <div class="stat-banner-item__value">15+</div>
          <div class="stat-banner-item__label">Years Combined Experience</div>
        </div>
        <div class="stat-banner-item" data-count="450">
          <div class="stat-banner-item__icon">💬</div>
          <div class="stat-banner-item__value">450+</div>
          <div class="stat-banner-item__label">5-Star Reviews</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Final CTA -->
  <section class="trainers-final-cta">
    <div class="container">
      <div class="final-cta__content">
        <h2 class="final-cta__title">Ready to Start Your Training Journey?</h2>
        <p class="final-cta__text">
          Every great dog starts with great training. Let's unlock your dog's full potential together.
        </p>
        <div class="final-cta__actions">
          <a href="#contact" class="btn btn--primary btn--large">Schedule Free Consultation</a>
          <a href="tel:+1234567890" class="btn btn--secondary btn--large">Call Us: (123) 456-7890</a>
        </div>
        <div class="final-cta__guarantee">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" stroke-width="2"/>
          </svg>
          <span>100% Satisfaction Guarantee - We're committed to your success</span>
        </div>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>
