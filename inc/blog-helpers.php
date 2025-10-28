<?php
/**
 * Blog Post Helper Functions
 *
 * Provides utility functions for enhanced blog post functionality:
 * - Estimated reading time calculation
 * - Breadcrumb generation
 * - Related posts retrieval
 * - Date formatting
 * - Post metadata
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Calculate estimated reading time for post content
 *
 * @param string|null $content Post content (defaults to current post)
 * @return int Minutes to read
 */
function petcare_get_reading_time($content = null) {
    if ($content === null) {
        $content = get_the_content();
    }

    // Strip HTML tags and shortcodes
    $content = wp_strip_all_tags(strip_shortcodes($content));

    // Count words
    $word_count = str_word_count($content);

    // Average reading speed: 200 words per minute
    $reading_time = ceil($word_count / 200);

    // Minimum 1 minute
    return max(1, $reading_time);
}

/**
 * Generate breadcrumb trail for current post
 *
 * @return array Breadcrumb items with name and url
 */
function petcare_get_breadcrumbs() {
    $breadcrumbs = [];

    // Home
    $breadcrumbs[] = [
        'name' => 'Home',
        'url' => home_url('/')
    ];

    // Blog
    $breadcrumbs[] = [
        'name' => 'Blog',
        'url' => get_permalink(get_option('page_for_posts'))
    ];

    // Primary category (if exists)
    $categories = get_the_category();
    if (!empty($categories)) {
        $primary_cat = $categories[0]; // First category as primary
        $breadcrumbs[] = [
            'name' => $primary_cat->name,
            'url' => get_category_link($primary_cat->term_id)
        ];
    }

    // Current post (no link)
    $breadcrumbs[] = [
        'name' => get_the_title(),
        'url' => ''
    ];

    return $breadcrumbs;
}

/**
 * Get related posts based on primary category or tags
 *
 * @param int $post_id Current post ID (defaults to current post)
 * @param int $count Number of related posts to retrieve
 * @return WP_Post[] Array of related post objects
 */
function petcare_get_related_posts($post_id = null, $count = 3) {
    if ($post_id === null) {
        $post_id = get_the_ID();
    }

    // Get primary category
    $categories = get_the_category($post_id);
    $category_ids = [];
    if (!empty($categories)) {
        $category_ids[] = $categories[0]->term_id;
    }

    // Get tags
    $tags = get_the_tags($post_id);
    $tag_ids = [];
    if (!empty($tags)) {
        $tag_ids = wp_list_pluck($tags, 'term_id');
    }

    // Build query args
    $args = [
        'post_type' => 'post',
        'posts_per_page' => $count,
        'post_status' => 'publish',
        'post__not_in' => [$post_id],
        'orderby' => 'rand'
    ];

    // Try category first
    if (!empty($category_ids)) {
        $args['category__in'] = $category_ids;
        $related = get_posts($args);

        if (count($related) >= $count) {
            return $related;
        }
    }

    // Fallback to tags if not enough posts
    if (!empty($tag_ids)) {
        $args['tag__in'] = $tag_ids;
        unset($args['category__in']);
        $related = get_posts($args);

        if (!empty($related)) {
            return $related;
        }
    }

    // Final fallback: recent posts
    unset($args['tag__in']);
    $args['orderby'] = 'date';
    return get_posts($args);
}

/**
 * Get primary category for current post
 *
 * @param int $post_id Post ID (defaults to current post)
 * @return WP_Term|null Primary category object or null
 */
function petcare_get_primary_category($post_id = null) {
    if ($post_id === null) {
        $post_id = get_the_ID();
    }

    $categories = get_the_category($post_id);

    if (empty($categories)) {
        return null;
    }

    return $categories[0];
}

/**
 * Get formatted publish date
 *
 * @param int $post_id Post ID (defaults to current post)
 * @return string ISO 8601 formatted date
 */
function petcare_get_publish_date($post_id = null) {
    if ($post_id === null) {
        $post_id = get_the_ID();
    }

    return get_the_date('c', $post_id);
}

/**
 * Get formatted modified date
 *
 * @param int $post_id Post ID (defaults to current post)
 * @return string ISO 8601 formatted date
 */
function petcare_get_modified_date($post_id = null) {
    if ($post_id === null) {
        $post_id = get_the_ID();
    }

    return get_the_modified_date('c', $post_id);
}

/**
 * Check if post has been significantly updated
 * (modified date is more than 24 hours after publish date)
 *
 * @param int $post_id Post ID (defaults to current post)
 * @return bool True if significantly updated
 */
function petcare_is_post_updated($post_id = null) {
    if ($post_id === null) {
        $post_id = get_the_ID();
    }

    $published = get_the_time('U', $post_id);
    $modified = get_the_modified_time('U', $post_id);

    // Consider updated if modified more than 24 hours after publish
    return ($modified - $published) > (24 * 60 * 60);
}

/**
 * Generate JSON-LD Article schema
 *
 * @param int $post_id Post ID (defaults to current post)
 * @return array Article schema array
 */
function petcare_get_article_schema($post_id = null) {
    if ($post_id === null) {
        $post_id = get_the_ID();
    }

    $post = get_post($post_id);
    $author = get_userdata($post->post_author);
    $primary_cat = petcare_get_primary_category($post_id);

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => get_the_title($post_id),
        'description' => get_the_excerpt($post_id),
        'datePublished' => petcare_get_publish_date($post_id),
        'dateModified' => petcare_get_modified_date($post_id),
        'author' => [
            '@type' => 'Person',
            'name' => $author->display_name,
            'url' => get_author_posts_url($author->ID)
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => get_bloginfo('name'),
            'url' => home_url('/'),
            'logo' => [
                '@type' => 'ImageObject',
                'url' => get_template_directory_uri() . '/assets/images/k9sharp_logo.png'
            ]
        ]
    ];

    // Add featured image if exists
    if (has_post_thumbnail($post_id)) {
        $image_id = get_post_thumbnail_id($post_id);
        $image_url = wp_get_attachment_image_url($image_id, 'full');
        $image_meta = wp_get_attachment_metadata($image_id);

        $schema['image'] = [
            '@type' => 'ImageObject',
            'url' => $image_url,
            'width' => $image_meta['width'] ?? 1200,
            'height' => $image_meta['height'] ?? 630
        ];
    }

    // Add category if exists
    if ($primary_cat) {
        $schema['articleSection'] = $primary_cat->name;
    }

    // Add keywords from tags
    $tags = get_the_tags($post_id);
    if (!empty($tags)) {
        $schema['keywords'] = implode(', ', wp_list_pluck($tags, 'name'));
    }

    return $schema;
}

/**
 * Generate JSON-LD BreadcrumbList schema
 *
 * @return array BreadcrumbList schema array
 */
function petcare_get_breadcrumb_schema() {
    $breadcrumbs = petcare_get_breadcrumbs();

    $items = [];
    $position = 1;

    foreach ($breadcrumbs as $crumb) {
        $item = [
            '@type' => 'ListItem',
            'position' => $position,
            'name' => $crumb['name']
        ];

        if (!empty($crumb['url'])) {
            $item['item'] = $crumb['url'];
        }

        $items[] = $item;
        $position++;
    }

    return [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $items
    ];
}

/**
 * Output combined JSON-LD schemas for blog post
 *
 * @param int $post_id Post ID (defaults to current post)
 */
function petcare_output_blog_schemas($post_id = null) {
    if ($post_id === null) {
        $post_id = get_the_ID();
    }

    $schemas = [
        petcare_get_article_schema($post_id),
        petcare_get_breadcrumb_schema()
    ];

    echo '<script type="application/ld+json">' . "\n";
    echo wp_json_encode($schemas, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    echo "\n" . '</script>' . "\n";
}

/**
 * Get author microcard data
 *
 * @param int $author_id Author user ID (defaults to current post author)
 * @return array Author data array
 */
function petcare_get_author_card($author_id = null) {
    if ($author_id === null) {
        global $post;
        $author_id = $post->post_author;
    }

    $author = get_userdata($author_id);

    return [
        'name' => $author->display_name,
        'url' => get_author_posts_url($author_id),
        'avatar' => get_avatar_url($author_id, ['size' => 96]),
        'bio' => get_the_author_meta('description', $author_id),
        'post_count' => count_user_posts($author_id, 'post')
    ];
}
