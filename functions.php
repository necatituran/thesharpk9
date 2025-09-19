<?php
// functions.php

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    register_nav_menus(['primary' => __('Primary Menu', 'petcare-wp-theme')]);
});

add_action('wp_enqueue_scripts', function () {

    // Enqueue Font Awesome (before other styles)
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
        [],
        null
    );

    // Enqueue main stylesheet with filemtime version
    $style_path = get_template_directory() . '/style.css';
    wp_enqueue_style(
        'petcare-style',
        get_stylesheet_uri(),
        ['font-awesome'],
        file_exists($style_path) ? filemtime($style_path) : null
    );

    // Enqueue k9_fixed.css with filemtime version
    $k9_css_rel = '/assets/css/k9_fixed.css';
    $k9_css_path = get_template_directory() . $k9_css_rel;
    if (file_exists($k9_css_path)) {
        wp_enqueue_style(
            'petcare-k9',
            get_template_directory_uri() . $k9_css_rel,
            ['petcare-style'],
            filemtime($k9_css_path)
        );
    }

    // Enqueue k9.js in footer with filemtime version
    $k9_js_rel = '/assets/js/k9.js';
    $k9_js_path = get_template_directory() . $k9_js_rel;
    if (file_exists($k9_js_path)) {
        wp_enqueue_script(
            'petcare-k9',
            get_template_directory_uri() . $k9_js_rel,
            [],
            filemtime($k9_js_path),
            true // Load in footer
        );
    }
});