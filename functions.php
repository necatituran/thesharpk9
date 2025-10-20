<?php
// functions.php

function petcare_get_latest_islands_bundle()
{
    static $cached = null;

    if ($cached !== null) {
        return $cached;
    }

    $bundle_dir = get_template_directory() . '/dist/react-islands';
    if (!is_dir($bundle_dir)) {
        return $cached = null;
    }

    $files = glob($bundle_dir . '/islands.*.js');
    if (!$files) {
        return $cached = null;
    }

    usort($files, function ($a, $b) {
        return filemtime($b) <=> filemtime($a);
    });

    $latest = $files[0];

    return $cached = [
        'path' => $latest,
        'uri' => str_replace(get_template_directory(), get_template_directory_uri(), $latest),
        'version' => filemtime($latest),
    ];
}

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    register_nav_menus(['primary' => __('Primary Menu', 'petcare-wp-theme')]);
});

if (!function_exists('petcare_enqueue_assets')) {
    function petcare_enqueue_assets()
    {
        $theme_dir = get_template_directory();
        $theme_dir_uri = get_template_directory_uri();

        // --- Google Fonts (RECOMMENDED: enqueue instead of @import in CSS) ---
        wp_enqueue_style(
            'petcare-google-fonts',
            'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap',
            array(),
            null
        );

        // --- Main compiled stylesheet from SCSS ---
        $main_css_rel = '/assets/css/main.css';
        $main_css_path = $theme_dir . $main_css_rel;
        $main_css_uri = $theme_dir_uri . $main_css_rel;
        $main_css_ver = file_exists($main_css_path) ? filemtime($main_css_path) : null;

        wp_enqueue_style(
            'petcare-main',
            $main_css_uri,
            array('petcare-google-fonts'),
            $main_css_ver
        );

        // Enqueue Font Awesome (before other styles)
        wp_enqueue_style(
            'font-awesome',
            'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
            array(),
            null
        );

        // Enqueue Leaflet CSS from local vendor directory if present
        $leaflet_css_rel = '/assets/vendor/leaflet/leaflet.css';
        $leaflet_css_path = get_template_directory() . $leaflet_css_rel;
        if (file_exists($leaflet_css_path)) {
            wp_enqueue_style(
                'leaflet',
                get_template_directory_uri() . $leaflet_css_rel,
                array('petcare-main'),
                filemtime($leaflet_css_path)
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
                true
            );
        }

        // Enqueue bento-grid.js for animated feature cards
        $bento_js_rel = '/assets/js/bento-grid.js';
        $bento_js_path = get_template_directory() . $bento_js_rel;
        if (file_exists($bento_js_path)) {
            wp_enqueue_script(
                'petcare-bento-grid',
                get_template_directory_uri() . $bento_js_rel,
                [],
                filemtime($bento_js_path),
                true
            );
        }

        // Enqueue process-progress.js for scroll-based progress bar
        $process_js_rel = '/assets/js/process-progress.js';
        $process_js_path = get_template_directory() . $process_js_rel;
        if (file_exists($process_js_path)) {
            wp_enqueue_script(
                'petcare-process-progress',
                get_template_directory_uri() . $process_js_rel,
                [],
                filemtime($process_js_path),
                true
            );
        }

        // Enqueue React islands bundle if available
        $bundle = petcare_get_latest_islands_bundle();
        if ($bundle) {
            // If there is a matching CSS file from the Vite build, enqueue it before the JS
            $bundle_dir = dirname($bundle['path']);
            $css_files = glob($bundle_dir . '/islands.*.css');
            if ($css_files && isset($css_files[0]) && file_exists($css_files[0])) {
                $css_path = $css_files[0];
                $css_uri = str_replace(get_template_directory(), get_template_directory_uri(), $css_path);
                wp_enqueue_style(
                    'petcare-islands-style',
                    $css_uri,
                    array('petcare-main'),
                    filemtime($css_path)
                );
            }
            wp_enqueue_script(
                'petcare-islands',
                $bundle['uri'],
                array('wp-element'),
                $bundle['version'],
                true
            );
            wp_script_add_data('petcare-islands', 'type', 'module');
        }

        // enqueue the page-scoped patch AFTER main.css
        $patch_rel = '/assets/css/islands_patch.css';
        $patch_path = get_template_directory() . $patch_rel;
        if (file_exists($patch_path)) {
            wp_enqueue_style(
                'petcare-islands-patch',
                get_template_directory_uri() . $patch_rel,
                array('petcare-main'), // ensure it loads after main.css
                filemtime($patch_path)
            );
        }
    }
    add_action('wp_enqueue_scripts', 'petcare_enqueue_assets');
}

add_filter('script_loader_tag', function ($t, $h, $s) {
    return $h === 'petcare-islands'
        ? '<script type="module" src="' . esc_url($s) . '" id="petcare-islands-js"></script>'
        : $t;
}, 10, 3);

