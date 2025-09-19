<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <header>
        <div class="header-content">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="brand">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/thesharp_logo.png"
                    alt="The Sharp K9 Wordmark" class="logo">
            </a>
            <nav class="nav-menu">
                <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container' => false,
                    'menu_class' => '',
                    'fallback_cb' => false
                ]);
                ?>
            </nav>
            <div class="header-cta">
                <a href="tel:2404154103" class="call-button">
                    <i class="fa-solid fa-angles-right"></i>
                    Get Quote
                </a>
            </div>
            <button class="mobile-menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </header>