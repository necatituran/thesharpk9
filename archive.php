<?php get_header(); ?>
<main class="site-main">
    <h1 class="archive-title"><?php the_archive_title(); ?></h1>
    <?php if (have_posts()): ?>
        <div class="archive-posts">
            <?php while (have_posts()):
                the_post(); ?>
                <article <?php post_class(); ?>>
                    <h2 class="post-title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h2>
                    <div class="post-excerpt">
                        <?php the_excerpt(); ?>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
        <div class="archive-pagination">
            <?php the_posts_pagination(); ?>
        </div>
    <?php else: ?>
        <p>No posts found.</p>
    <?php endif; ?>
</main>
<?php get_footer(); ?>