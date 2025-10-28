<?php
// functions.php

// Include blog helper functions
require_once get_template_directory() . '/inc/blog-helpers.php';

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

        // --- Font Awesome (Load FIRST - before everything) ---
        wp_enqueue_style(
            'font-awesome',
            'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
            array(),
            '6.5.1'
        );

        // --- Google Fonts ---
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
            array('font-awesome', 'petcare-google-fonts'),
            $main_css_ver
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

        // Enqueue hero-interactive.js for video-based interactive hero
        $hero_js_rel = '/assets/js/hero-interactive.js';
        $hero_js_path = get_template_directory() . $hero_js_rel;
        if (file_exists($hero_js_path)) {
            wp_enqueue_script(
                'petcare-hero-interactive',
                get_template_directory_uri() . $hero_js_rel,
                [],
                filemtime($hero_js_path),
                true
            );
        }

        // Enqueue sharp-difference.js for 3D tilt and mouse gradients
        $sharp_js_rel = '/assets/js/sharp-difference.js';
        $sharp_js_path = get_template_directory() . $sharp_js_rel;
        if (file_exists($sharp_js_path)) {
            wp_enqueue_script(
                'petcare-sharp-difference',
                get_template_directory_uri() . $sharp_js_rel,
                [],
                filemtime($sharp_js_path),
                true
            );
        }

        // Enqueue service-carousel.js for momentum scrolling carousel
        $carousel_js_rel = '/assets/js/service-carousel.js';
        $carousel_js_path = get_template_directory() . $carousel_js_rel;
        if (file_exists($carousel_js_path)) {
            wp_enqueue_script(
                'petcare-service-carousel',
                get_template_directory_uri() . $carousel_js_rel,
                [],
                filemtime($carousel_js_path),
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

        // Enqueue care-team-preview.js for team member card interactions
        $care_team_js_rel = '/assets/js/care-team-preview.js';
        $care_team_js_path = get_template_directory() . $care_team_js_rel;
        if (file_exists($care_team_js_path)) {
            wp_enqueue_script(
                'petcare-care-team-preview',
                get_template_directory_uri() . $care_team_js_rel,
                [],
                filemtime($care_team_js_path),
                true
            );
        }

        // Enqueue why-care-works-accordion.js for accordion expand/collapse
        $accordion_js_rel = '/assets/js/why-care-works-accordion.js';
        $accordion_js_path = get_template_directory() . $accordion_js_rel;
        if (file_exists($accordion_js_path)) {
            wp_enqueue_script(
                'petcare-why-care-works-accordion',
                get_template_directory_uri() . $accordion_js_rel,
                [],
                filemtime($accordion_js_path),
                true
            );
        }

        // Enqueue FAQ accordion functionality
        $faq_js_rel = '/assets/js/faq-accordion.js';
        $faq_js_path = get_template_directory() . $faq_js_rel;
        if (file_exists($faq_js_path)) {
            wp_enqueue_script(
                'petcare-faq-accordion',
                get_template_directory_uri() . $faq_js_rel,
                ['gsap'],
                filemtime($faq_js_path),
                true
            );
        }

        // Enqueue footer interactive JS
        $footer_js_rel = '/assets/js/footer-interactive.js';
        $footer_js_path = get_template_directory() . $footer_js_rel;
        if (file_exists($footer_js_path)) {
            wp_enqueue_script(
                'petcare-footer-interactive',
                get_template_directory_uri() . $footer_js_rel,
                [],
                filemtime($footer_js_path),
                true
            );
        }

        // Enqueue go-to-top button functionality
        $go_to_top_js_rel = '/assets/js/go-to-top.js';
        $go_to_top_js_path = get_template_directory() . $go_to_top_js_rel;
        if (file_exists($go_to_top_js_path)) {
            wp_enqueue_script(
                'petcare-go-to-top',
                get_template_directory_uri() . $go_to_top_js_rel,
                [],
                filemtime($go_to_top_js_path),
                true
            );
        }

        // Enqueue contact page FAQ accordion
        $contact_faq_js_rel = '/assets/js/contact-faq.js';
        $contact_faq_js_path = get_template_directory() . $contact_faq_js_rel;
        if (file_exists($contact_faq_js_path)) {
            wp_enqueue_script(
                'petcare-contact-faq',
                get_template_directory_uri() . $contact_faq_js_rel,
                [],
                filemtime($contact_faq_js_path),
                true
            );
        }

        // Enqueue Our Services page interactive features
        $services_page_js_rel = '/assets/js/services-page.js';
        $services_page_js_path = get_template_directory() . $services_page_js_rel;
        if (file_exists($services_page_js_path)) {
            wp_enqueue_script(
                'petcare-services-page',
                get_template_directory_uri() . $services_page_js_rel,
                [],
                filemtime($services_page_js_path),
                true
            );
        }

        // Enqueue GSAP library from CDN
        wp_enqueue_script(
            'gsap',
            'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',
            [],
            '3.12.5',
            true
        );

        // Enqueue CTA animations (depends on GSAP)
        $cta_anim_js_rel = '/assets/js/cta-animations.js';
        $cta_anim_js_path = get_template_directory() . $cta_anim_js_rel;
        if (file_exists($cta_anim_js_path)) {
            wp_enqueue_script(
                'petcare-cta-animations',
                get_template_directory_uri() . $cta_anim_js_rel,
                ['gsap'],
                filemtime($cta_anim_js_path),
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

        // Enqueue blog post scripts (only on single post pages)
        // TEMPORARILY DISABLED FOR TESTING FLICKERING
        if (false && is_singular('post')) {
            // Seeded metrics (must load first)
            $seeded_metrics_js_rel = '/assets/js/blog/seeded-metrics.js';
            $seeded_metrics_js_path = get_template_directory() . $seeded_metrics_js_rel;
            if (file_exists($seeded_metrics_js_path)) {
                wp_enqueue_script(
                    'petcare-seeded-metrics',
                    get_template_directory_uri() . $seeded_metrics_js_rel,
                    [],
                    filemtime($seeded_metrics_js_path),
                    true
                );
            }

            // Sticky rails
            $sticky_rails_js_rel = '/assets/js/blog/sticky-rails.js';
            $sticky_rails_js_path = get_template_directory() . $sticky_rails_js_rel;
            if (file_exists($sticky_rails_js_path)) {
                wp_enqueue_script(
                    'petcare-sticky-rails',
                    get_template_directory_uri() . $sticky_rails_js_rel,
                    [],
                    filemtime($sticky_rails_js_path),
                    true
                );
            }

            // Share rail (depends on seeded-metrics)
            $share_rail_js_rel = '/assets/js/blog/share-rail.js';
            $share_rail_js_path = get_template_directory() . $share_rail_js_rel;
            if (file_exists($share_rail_js_path)) {
                wp_enqueue_script(
                    'petcare-share-rail',
                    get_template_directory_uri() . $share_rail_js_rel,
                    ['petcare-seeded-metrics'],
                    filemtime($share_rail_js_path),
                    true
                );
            }

            // Table of contents
            $toc_js_rel = '/assets/js/blog/toc.js';
            $toc_js_path = get_template_directory() . $toc_js_rel;
            if (file_exists($toc_js_path)) {
                wp_enqueue_script(
                    'petcare-toc',
                    get_template_directory_uri() . $toc_js_rel,
                    [],
                    filemtime($toc_js_path),
                    true
                );
            }

            // Reading progress
            $reading_progress_js_rel = '/assets/js/blog/reading-progress.js';
            $reading_progress_js_path = get_template_directory() . $reading_progress_js_rel;
            if (file_exists($reading_progress_js_path)) {
                wp_enqueue_script(
                    'petcare-reading-progress',
                    get_template_directory_uri() . $reading_progress_js_rel,
                    [],
                    filemtime($reading_progress_js_path),
                    true
                );
            }

            // Inline CTA modal
            $inline_cta_js_rel = '/assets/js/blog/inline-cta.js';
            $inline_cta_js_path = get_template_directory() . $inline_cta_js_rel;
            if (file_exists($inline_cta_js_path)) {
                wp_enqueue_script(
                    'petcare-inline-cta',
                    get_template_directory_uri() . $inline_cta_js_rel,
                    [],
                    filemtime($inline_cta_js_path),
                    true
                );
            }
        }
    }
    add_action('wp_enqueue_scripts', 'petcare_enqueue_assets');
}

add_filter('script_loader_tag', function ($t, $h, $s) {
    return $h === 'petcare-islands'
        ? '<script type="module" src="' . esc_url($s) . '" id="petcare-islands-js"></script>'
        : $t;
}, 10, 3);

