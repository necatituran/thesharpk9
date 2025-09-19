<?php
// Theme Setup
function petcare_theme_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    register_nav_menus([
        'primary' => 'Primary Menu'
    ]);
}
add_action('after_setup_theme', 'petcare_theme_setup');

// Enqueue Styles and Scripts
function petcare_enqueue_assets()
{
    $theme_dir = get_template_directory();
    $theme_uri = get_template_directory_uri();

    $style_path = $theme_dir . '/style.css';
    $style_ver = file_exists($style_path) ? filemtime($style_path) : false;
    wp_enqueue_style(
        'petcare-style',
        $theme_uri . '/style.css',
        [],
        $style_ver
    );

    $k9_css_path = $theme_dir . '/assets/css/k9_fixed.css';
    $k9_css_ver = file_exists($k9_css_path) ? filemtime($k9_css_path) : false;
    wp_enqueue_style(
        'petcare-k9-fixed',
        $theme_uri . '/assets/css/k9_fixed.css',
        ['petcare-style'],
        $k9_css_ver
    );

    $k9_js_path = $theme_dir . '/assets/js/k9.js';
    $k9_js_ver = file_exists($k9_js_path) ? filemtime($k9_js_path) : false;
    wp_enqueue_script(
        'petcare-k9-js',
        $theme_uri . '/assets/js/k9.js',
        ['jquery'],
        $k9_js_ver,
        true
    );
}
add_action('wp_enqueue_scripts', 'petcare_enqueue_assets');