<?php
/**
 * Template Name: Blog Post (Single)
 * Template for displaying single blog posts with enhanced features:
 * - 3-column sticky layout
 * - Social share rail
 * - Table of contents
 * - Reading progress bar
 * - Related articles
 * - SEO structured data
 */

get_header();

if (have_posts()) :
    while (have_posts()) : the_post();

        // Get post metadata
        $post_id = get_the_ID();
        $reading_time = petcare_get_reading_time();
        $primary_cat = petcare_get_primary_category();
        $author = petcare_get_author_card();
        $related_posts = petcare_get_related_posts($post_id, 3);
        $is_updated = petcare_is_post_updated();
        ?>

        <!-- Reading Progress Bar -->
        <div class="blog-post__progress" role="progressbar" aria-label="Reading progress" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
            <div class="blog-post__progress-fill"></div>
        </div>

        <main class="blog-post" data-slug="<?php echo esc_attr(get_post_field('post_name', $post_id)); ?>" data-title="<?php echo esc_attr(get_the_title()); ?>" data-url="<?php echo esc_url(get_permalink()); ?>" data-primary-tag="<?php echo $primary_cat ? esc_attr($primary_cat->slug) : ''; ?>">

            <div class="container blog-post__container">

                <!-- Left Rail: Share & Stats -->
                <aside class="blog-post__rail blog-post__rail--left" aria-label="Share and engagement">
                    <div class="social-rail">

                        <!-- Engagement Stats -->
                        <div class="social-rail__stats">
                            <div class="social-rail__stat" data-metric="views">
                                <svg class="social-rail__icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <span class="social-rail__count" data-count="views">...</span>
                            </div>
                        </div>

                        <!-- Share Actions -->
                        <div class="social-rail__actions">

                            <button class="social-rail__btn social-rail__btn--like" data-action="like" aria-label="Like this post">
                                <svg class="social-rail__icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                </svg>
                                <span class="social-rail__count" data-count="likes">...</span>
                            </button>

                            <button class="social-rail__btn social-rail__btn--save" data-action="save" aria-label="Save for later">
                                <svg class="social-rail__icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path>
                                </svg>
                            </button>

                            <button class="social-rail__btn social-rail__btn--share" data-action="share" aria-label="Share this post">
                                <svg class="social-rail__icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="18" cy="5" r="3"></circle>
                                    <circle cx="6" cy="12" r="3"></circle>
                                    <circle cx="18" cy="19" r="3"></circle>
                                    <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line>
                                    <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line>
                                </svg>
                                <span class="social-rail__count" data-count="shares">...</span>
                            </button>

                            <button class="social-rail__btn social-rail__btn--copy" data-action="copy" aria-label="Copy link">
                                <svg class="social-rail__icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                                </svg>
                            </button>
                        </div>

                        <!-- Copy Tooltip -->
                        <div class="social-rail__tooltip" role="status" aria-live="polite" hidden>Link copied!</div>
                    </div>
                </aside>

                <!-- Main Content -->
                <article class="blog-post__main" id="blog-article">

                    <!-- Title Block -->
                    <header class="blog-post__header">

                        <?php if ($primary_cat) : ?>
                            <a href="<?php echo esc_url(get_category_link($primary_cat->term_id)); ?>" class="blog-post__category">
                                <?php echo esc_html($primary_cat->name); ?>
                            </a>
                        <?php endif; ?>

                        <h1 class="blog-post__title"><?php the_title(); ?></h1>

                        <div class="blog-post__meta">
                            <div class="blog-post__date">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                <time datetime="<?php echo esc_attr(petcare_get_publish_date()); ?>">
                                    <?php echo get_the_date('F j, Y'); ?>
                                </time>
                            </div>

                            <?php if ($is_updated) : ?>
                                <div class="blog-post__date blog-post__date--updated">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="23 4 23 10 17 10"></polyline>
                                        <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path>
                                    </svg>
                                    Updated <?php echo get_the_modified_date('F j, Y'); ?>
                                </div>
                            <?php endif; ?>

                            <div class="blog-post__read-time">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                <?php echo esc_html($reading_time); ?> min read
                            </div>
                        </div>

                        <!-- Author Microcard -->
                        <div class="blog-post__author-mini">
                            <img src="<?php echo esc_url($author['avatar']); ?>" alt="<?php echo esc_attr($author['name']); ?>" class="blog-post__author-avatar" width="48" height="48" loading="lazy">
                            <div class="blog-post__author-info">
                                <a href="<?php echo esc_url($author['url']); ?>" class="blog-post__author-name"><?php echo esc_html($author['name']); ?></a>
                                <div class="blog-post__author-posts"><?php echo esc_html($author['post_count']); ?> articles</div>
                            </div>
                        </div>

                        <!-- Benefit Statement -->
                        <?php if (has_excerpt()) : ?>
                            <p class="blog-post__excerpt"><?php echo get_the_excerpt(); ?></p>
                        <?php endif; ?>
                    </header>

                    <!-- Featured Image -->
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="blog-post__featured-image">
                            <?php
                            the_post_thumbnail('full', [
                                'loading' => 'eager',
                                'fetchpriority' => 'high',
                                'decoding' => 'async'
                            ]);
                            ?>
                        </div>
                    <?php endif; ?>

                    <!-- Table of Contents Placeholder -->
                    <div class="blog-post__toc-wrapper">
                        <div class="blog-post__toc" id="blog-toc" role="navigation" aria-label="Table of contents">
                            <!-- Generated by JavaScript -->
                        </div>
                    </div>

                    <!-- Post Content -->
                    <div class="blog-post__content">
                        <?php
                        $content = get_the_content();

                        // Split content for inline CTA injection (around 35-45%)
                        $paragraphs = explode('</p>', $content);
                        $total_paras = count($paragraphs);
                        $inject_position = (int) ($total_paras * 0.4); // 40% mark

                        // Output first portion
                        for ($i = 0; $i < $inject_position && $i < $total_paras; $i++) {
                            if (trim($paragraphs[$i])) {
                                echo $paragraphs[$i] . '</p>';
                            }
                        }
                        ?>

                        <!-- Inline CTA Block -->
                        <div class="blog-post__inline-cta" id="inline-cta-block">
                            <div class="inline-cta">
                                <div class="inline-cta__icon">
                                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                    </svg>
                                </div>
                                <h3 class="inline-cta__title">Ready to Transform Your Pet's Care?</h3>
                                <p class="inline-cta__text">Get a personalized quote for premium pet care services tailored to your dog's needs.</p>
                                <button class="inline-cta__btn btn btn--gold" data-cta-trigger>Get Your Free Quote</button>
                            </div>
                        </div>

                        <?php
                        // Output remaining content
                        for ($i = $inject_position; $i < $total_paras; $i++) {
                            if (trim($paragraphs[$i])) {
                                echo $paragraphs[$i] . '</p>';
                            }
                        }
                        ?>
                    </div>

                    <!-- Author Bio -->
                    <?php if (!empty($author['bio'])) : ?>
                        <div class="blog-post__author-bio">
                            <div class="author-bio">
                                <img src="<?php echo esc_url($author['avatar']); ?>" alt="<?php echo esc_attr($author['name']); ?>" class="author-bio__avatar" width="80" height="80" loading="lazy">
                                <div class="author-bio__content">
                                    <h3 class="author-bio__title">About <?php echo esc_html($author['name']); ?></h3>
                                    <p class="author-bio__text"><?php echo esc_html($author['bio']); ?></p>
                                    <a href="<?php echo esc_url($author['url']); ?>" class="author-bio__link">View all posts →</a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Newsletter Signup -->
                    <div class="blog-post__newsletter">
                        <div class="newsletter-box">
                            <h3 class="newsletter-box__title">Get Expert Pet Care Tips</h3>
                            <p class="newsletter-box__text">Join our community and receive weekly insights on dog training, health, and care.</p>
                            <form class="newsletter-box__form" data-newsletter-form>
                                <input type="email" class="newsletter-box__input" placeholder="Enter your email" required aria-label="Email address">
                                <button type="submit" class="newsletter-box__btn btn btn--primary">Subscribe</button>
                            </form>
                        </div>
                    </div>

                    <!-- Bottom Sentinel for Sticky Detection -->
                    <div class="blog-post__sentinel" data-sentinel></div>

                </article>

                <!-- Right Rail: Related Articles -->
                <aside class="blog-post__rail blog-post__rail--right" aria-label="Related articles">
                    <div class="related-rail">
                        <h3 class="related-rail__title">Related Articles</h3>

                        <?php if (!empty($related_posts)) : ?>
                            <div class="related-rail__list">
                                <?php foreach ($related_posts as $related) :
                                    $related_cat = petcare_get_primary_category($related->ID);
                                    ?>
                                    <article class="related-card">
                                        <?php if (has_post_thumbnail($related->ID)) : ?>
                                            <a href="<?php echo esc_url(get_permalink($related->ID)); ?>" class="related-card__image">
                                                <?php echo get_the_post_thumbnail($related->ID, 'medium', ['loading' => 'lazy', 'decoding' => 'async']); ?>
                                            </a>
                                        <?php endif; ?>

                                        <div class="related-card__content">
                                            <?php if ($related_cat) : ?>
                                                <span class="related-card__category"><?php echo esc_html($related_cat->name); ?></span>
                                            <?php endif; ?>

                                            <h4 class="related-card__title">
                                                <a href="<?php echo esc_url(get_permalink($related->ID)); ?>">
                                                    <?php echo esc_html(get_the_title($related->ID)); ?>
                                                </a>
                                            </h4>

                                            <time class="related-card__date" datetime="<?php echo esc_attr(get_the_date('c', $related->ID)); ?>">
                                                <?php echo get_the_date('M j, Y', $related->ID); ?>
                                            </time>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </aside>

            </div>
        </main>

        <!-- CTA Modal -->
        <div class="cta-modal" id="cta-modal" role="dialog" aria-modal="true" aria-labelledby="cta-modal-title" hidden>
            <div class="cta-modal__overlay" data-modal-close></div>
            <div class="cta-modal__content">
                <button class="cta-modal__close" data-modal-close aria-label="Close">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>

                <h2 class="cta-modal__title" id="cta-modal-title">Get Your Free Quote</h2>
                <p class="cta-modal__text">Fill out the form below and we'll get back to you within 24 hours with a personalized quote.</p>

                <form class="cta-modal__form" data-cta-form>
                    <div class="cta-modal__field">
                        <label for="cta-name">Your Name *</label>
                        <input type="text" id="cta-name" name="name" required>
                    </div>

                    <div class="cta-modal__field">
                        <label for="cta-email">Email Address *</label>
                        <input type="email" id="cta-email" name="email" required>
                    </div>

                    <div class="cta-modal__field">
                        <label for="cta-phone">Phone Number</label>
                        <input type="tel" id="cta-phone" name="phone">
                    </div>

                    <div class="cta-modal__field">
                        <label for="cta-message">Tell us about your dog</label>
                        <textarea id="cta-message" name="message" rows="4"></textarea>
                    </div>

                    <button type="submit" class="cta-modal__submit btn btn--gold">Send Request</button>
                </form>
            </div>
        </div>

        <!-- Mobile Dock Bar -->
        <div class="blog-post__mobile-dock" aria-label="Mobile actions">
            <button class="mobile-dock__btn mobile-dock__btn--share" data-action="share-mobile" aria-label="Share">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="18" cy="5" r="3"></circle>
                    <circle cx="6" cy="12" r="3"></circle>
                    <circle cx="18" cy="19" r="3"></circle>
                    <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line>
                    <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line>
                </svg>
                <span>Share</span>
            </button>

            <button class="mobile-dock__btn mobile-dock__btn--like" data-action="like-mobile" aria-label="Like">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
                <span class="mobile-dock__count" data-count="likes-mobile">...</span>
            </button>

            <button class="mobile-dock__btn mobile-dock__btn--save" data-action="save-mobile" aria-label="Save">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path>
                </svg>
                <span>Save</span>
            </button>
        </div>

        <?php
        // Output JSON-LD Schemas
        petcare_output_blog_schemas($post_id);
        ?>

    <?php endwhile;
endif;

get_footer();
