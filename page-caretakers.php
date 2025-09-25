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
</main>

<?php get_footer(); ?>