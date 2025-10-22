<?php
/**
 * Template Name: Caretakers
 * Description: Team/Caretakers bento grid page.
 */

global $post;

get_header();

$team_cards = [
  [
    'id' => 'rachael-lauren',
    'eyebrow' => ['label' => 'Caretaker', 'icon' => '🧡'],
    'title' => 'Rachael Lauren',
    'dek' => 'High-maintenance ve kompleks rutinli evcil dostlarda uzman.',
    'bullets' => ['Cats', 'Chickens', 'Dogs', 'Livestock', 'Rodents'],
    'other' => ['Aquarium Sitting', 'Dog Nails/Bath/Groom', 'Dog Bike/Jogging', 'Habitat Creation', 'Medication Admin'],
    'media' => [
      'img' => get_template_directory_uri() . '/assets/images/Rachael.jpg',
      'alt' => 'Rachael Lauren',
    ],
    'cta' => ['label' => 'Learn More', 'href' => '#contact'],
    'span' => '1x1',
  ],
  [
    'id' => 'taylor-hendershot',
    'eyebrow' => ['label' => 'Caretaker', 'icon' => '💚'],
    'title' => 'Taylor Hendershot',
    'dek' => 'Aquariums & exotics (amphibians, reptiles) deneyimi yüksek.',
    'bullets' => ['Aquariums', 'Amphibians', 'Cats', 'Dogs', 'Reptiles', 'Rodents'],
    'other' => ['Habitat Creation'],
    'media' => [
      'img' => get_template_directory_uri() . '/assets/images/taylor.png',
      'alt' => 'Taylor Hendershot',
    ],
    'cta' => ['label' => 'Learn More', 'href' => '#contact'],
    'span' => '1x1',
  ],
  [
    'id' => 'nara-nemo',
    'eyebrow' => ['label' => 'Caretaker', 'icon' => '✨'],
    'title' => 'Nara Nemo',
    'dek' => 'High-energy dog enrichment ve field care.',
    'bullets' => ['Dogs', 'Cats', 'Livestock', 'Chickens'],
    'other' => ['Bath/Brush/Nails', 'High-energy Dog Enrichment', 'Pet Photography & Videography', 'Tick Check & Removal'],
    'media' => [
      'img' => get_template_directory_uri() . '/assets/images/nara.jpg',
      'alt' => 'Nara Nemo',
    ],
    'cta' => ['label' => 'Learn More', 'href' => '#contact'],
    'span' => '1x1',
  ],
];
?>

<main class="page page--caretakers">
  <section class="section aurora-bg aurora-bg--team" id="caretakers" data-component="ServiceBentoGrid"
    data-allow-motion="true" data-props='<?php echo json_encode([
      "allowMotion" => true,
      "cards" => $team_cards,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>'>

    <div class="container" data-fallback>
      <h1 class="section-title">Caretakers</h1>

      <div class="svc-bento svc-bento--team">
        <div class="svc-bento__grid">
          <?php foreach ($team_cards as $card):
            $span_class = !empty($card['span']) ? ' svc-bento__card--' . esc_attr($card['span']) : '';
            ?>
            <article class="svc-bento__card<?php echo $span_class; ?>"
              data-card-id="<?php echo esc_attr($card['id']); ?>">
              <?php if (!empty($card['media']['img'])): ?>
                <div class="svc-bento__media svc-bento__media--avatar">
                  <img src="<?php echo esc_url($card['media']['img']); ?>"
                    alt="<?php echo esc_attr($card['media']['alt'] ?? $card['title']); ?>" loading="lazy" decoding="async">
                </div>
              <?php endif; ?>

              <?php if (!empty($card['eyebrow']['label'])): ?>
                <div class="svc-bento__eyebrow">
                  <span class="svc-bento__pill">
                    <?php if (!empty($card['eyebrow']['icon'])): ?>
                      <i class="svc-bento__icon" aria-hidden="true"><?php echo esc_html($card['eyebrow']['icon']); ?></i>
                    <?php endif; ?>
                    <span class="svc-bento__pill-text"><?php echo esc_html($card['eyebrow']['label']); ?></span>
                  </span>
                </div>
              <?php endif; ?>

              <?php if (!empty($card['title'])): ?>
                <h3 class="svc-bento__title"><?php echo esc_html($card['title']); ?></h3>
              <?php endif; ?>

              <?php if (!empty($card['dek'])): ?>
                <p class="svc-bento__dek"><?php echo esc_html($card['dek']); ?></p>
              <?php endif; ?>

              <?php if (!empty($card['bullets'])): ?>
                <ul class="svc-bento__bullets svc-bento__bullets--tight">
                  <?php foreach ($card['bullets'] as $bullet): ?>
                    <li><?php echo esc_html($bullet); ?></li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>

              <?php if (!empty($card['other'])): ?>
                <details class="svc-bento__details">
                  <summary>Other services</summary>
                  <ul class="svc-bento__bullets svc-bento__bullets--tight">
                    <?php foreach ($card['other'] as $entry): ?>
                      <li><?php echo esc_html($entry); ?></li>
                    <?php endforeach; ?>
                  </ul>
                </details>
              <?php endif; ?>

              <?php if (!empty($card['cta']['href']) && !empty($card['cta']['label'])): ?>
                <a class="svc-bento__cta" href="<?php echo esc_url($card['cta']['href']); ?>">
                  <?php echo esc_html($card['cta']['label']); ?>
                </a>
              <?php endif; ?>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <noscript>
      <div class="container">
        <h2 class="section-title">Caretakers</h2>
        <ul>
          <li><strong>Rachael Lauren:</strong> High-maintenance care…</li>
          <li><strong>Taylor Hendershot:</strong> Aquariums &amp; exotics…</li>
          <li><strong>Nara Nemo:</strong> High-energy dog enrichment…</li>
        </ul>
      </div>
    </noscript>
  </section>

  <!-- Caretakers Section (Additional Detail) -->
  <section id="caretakers-detail" class="caretakers section" aria-label="Meet Our Caretakers">
    <div class="container">
      <h2 class="section-title">Meet Our Caretakers</h2>
      <div class="caretakers__grid">
        <!-- Caretaker Card 1 -->
        <article class="caretakers__card" itemscope itemtype="https://schema.org/Person">
          <header class="caretakers__head">
            <div class="caretakers__avatar">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/rachael.jpg"
                alt="Rachael Lauren" itemprop="image" loading="lazy">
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
          <p class="caretakers__quote">"Detail-oriented care that keeps anxious pets calm."</p>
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
                alt="Taylor Hendershot" itemprop="image" loading="lazy">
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
          <p class="caretakers__quote">"Expert with aquariums & exotics—habitats stay spotless."</p>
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
                alt="Nara Nemo" itemprop="image" loading="lazy">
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
          <p class="caretakers__quote">"High-energy enrichment that sends dogs home happy."</p>
          <a class="caretakers__cta" href="#nara">
            <span>Learn More</span>
            <i aria-hidden="true">→</i>
          </a>
        </article>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>