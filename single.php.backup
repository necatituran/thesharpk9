<?php get_header(); ?>
<main class="site-main">
    <?php if (have_posts()):
        while (have_posts()):
            the_post(); ?>
            <article <?php post_class(); ?>>
                <h1 class="post-title"><?php the_title(); ?></h1>
                <div class="post-meta">
                    <span class="post-date"><?php echo get_the_date(); ?></span>
                    <span class="post-categories"><?php the_category(', '); ?></span>
                </div>
                <div class="post-content">
                    <?php the_content(); ?>
                </div>
                <nav class="post-navigation">
                    <div class="nav-previous"><?php previous_post_link(); ?></div>
                    <div class="nav-next"><?php next_post_link(); ?></div>
                </nav>
                <?php if (comments_open() || get_comments_number()): ?>
                    <?php comments_template(); ?>
                <?php endif; ?>
            </article>
        <?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>