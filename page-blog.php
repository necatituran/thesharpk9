<?php
/**
 * Template Name: Blog Archive
 * Description: Main blog listing page
 */

get_header();
?>

<main class="blog-archive">
    <div class="container">
        <!-- Blog Archive Header -->
        <header class="blog-archive__header">
            <h1 class="blog-archive__title">Pet Care Insights</h1>
            <p class="blog-archive__subtitle">
                Expert advice, tips, and guides to help you provide the best care for your beloved pets.
            </p>
        </header>

        <!-- Blog Posts Grid -->
        <div class="blog-archive__grid">

            <!-- Post 1: Dog Training Signs -->
            <article class="blog-archive-card">
                <a href="<?php echo esc_url(home_url('/blog/dog-training-signs')); ?>" class="blog-archive-card__link">
                    <div class="blog-archive-card__image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dog_training_1.jpg"
                            alt="Dog training" loading="lazy">
                        <span class="blog-archive-card__category">Dog Training</span>
                    </div>
                    <div class="blog-archive-card__content">
                        <h2 class="blog-archive-card__title">5 Signs Your Dog Needs Professional Training</h2>
                        <p class="blog-archive-card__excerpt">
                            Is your furry friend showing challenging behaviors? Discover the key indicators that it's time to seek professional dog training help.
                        </p>
                        <div class="blog-archive-card__meta">
                            <span class="blog-archive-card__date">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                Dec 15, 2024
                            </span>
                            <span class="blog-archive-card__read-time">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                </svg>
                                5 min read
                            </span>
                        </div>
                    </div>
                </a>
            </article>

            <!-- Post 2: Exotic Pet Care -->
            <article class="blog-archive-card">
                <a href="<?php echo esc_url(home_url('/blog/exotic-pet-care-guide')); ?>" class="blog-archive-card__link">
                    <div class="blog-archive-card__image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/ada_dog.png"
                            alt="Exotic pet care" loading="lazy">
                        <span class="blog-archive-card__category">Exotic Pets</span>
                    </div>
                    <div class="blog-archive-card__content">
                        <h2 class="blog-archive-card__title">The Ultimate Guide to Exotic Pet Care</h2>
                        <p class="blog-archive-card__excerpt">
                            From reptiles to birds, exotic pets require specialized care. Learn essential tips for keeping your unique companion healthy and happy.
                        </p>
                        <div class="blog-archive-card__meta">
                            <span class="blog-archive-card__date">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                Dec 10, 2024
                            </span>
                            <span class="blog-archive-card__read-time">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                </svg>
                                7 min read
                            </span>
                        </div>
                    </div>
                </a>
            </article>

            <!-- Post 3: Service Dog Benefits -->
            <article class="blog-archive-card">
                <a href="<?php echo esc_url(home_url('/blog/service-dog-benefits')); ?>" class="blog-archive-card__link">
                    <div class="blog-archive-card__image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/services/service-otsd-after.jpg"
                            alt="Service dog with handler" loading="lazy">
                        <span class="blog-archive-card__category">Service Dogs</span>
                    </div>
                    <div class="blog-archive-card__content">
                        <h2 class="blog-archive-card__title">How Service Dogs Transform Lives</h2>
                        <p class="blog-archive-card__excerpt">
                            Service dogs provide independence, safety, and emotional support to individuals with disabilities. Discover their profound impact.
                        </p>
                        <div class="blog-archive-card__meta">
                            <span class="blog-archive-card__date">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                Dec 5, 2024
                            </span>
                            <span class="blog-archive-card__read-time">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                </svg>
                                6 min read
                            </span>
                        </div>
                    </div>
                </a>
            </article>

        </div>

        <!-- CTA Section -->
        <div class="blog-archive__cta">
            <div class="blog-archive-cta-box">
                <h3 class="blog-archive-cta-box__title">Need Professional Pet Care?</h3>
                <p class="blog-archive-cta-box__text">
                    Our team is ready to provide expert care for your pets. From daily pet sitting to specialized exotic animal care and professional dog training.
                </p>
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn--gold">
                    Get Started Today
                </a>
            </div>
        </div>

    </div>
</main>

<?php get_footer(); ?>
