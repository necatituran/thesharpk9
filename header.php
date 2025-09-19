<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <script>
        document.addEventListener('scroll', function () {
            var header = document.querySelector('.header');
            if (!header) return;
            if (window.scrollY > 8) header.classList.add('scrolled');
            else header.classList.remove('scrolled');
        });

        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function () {
            var menuToggle = document.querySelector('.mobile-menu-toggle');
            var mobileMenu = document.querySelector('.mobile-menu');
            var menuClose = document.querySelector('.mobile-menu-close');
            if (menuToggle && mobileMenu) {
                menuToggle.addEventListener('click', function () {
                    mobileMenu.classList.toggle('active');
                });
            }
            if (menuClose && mobileMenu) {
                menuClose.addEventListener('click', function () {
                    mobileMenu.classList.remove('active');
                });
            }
        });
    </script>

    <!-- Top Utility Bar -->
    <div class="top-utility-bar">
        <div class="contact-info">
            <i class="fas fa-paw"></i>
            <span>Trusted Care for Every Paw</span>
        </div>
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/k9sharp_logo.png" alt="The Sharp K9 Logo"
            class="logo-center shine-logo">
        <div class="social-icons">
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-tiktok"></i></a>
        </div>
    </div>

    <!-- Header / Navbar -->
    <div class="header-wrap">
        <header class="header">
            <div class="container">
                <div class="header-content">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="brand">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/thesharp_logo.png"
                            alt="The Sharp K9 Wordmark" class="logo">
                    </a>
                    <nav class="nav-menu">
                        <?php
                        // Eğer özel menü istiyorsan, aşağıdaki satırları kullanabilirsin:
                        // wp_nav_menu([
                        //     'theme_location' => 'primary',
                        //     'container' => false,
                        //     'menu_class' => '',
                        //     'fallback_cb' => false
                        // ]);
                        ?>
                        <!-- Statik menü örneği -->
                        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                        <a href="#services">Our Services</a>
                        <a href="#caretakers">Caretakers</a>
                        <a href="#trainers">Trainers</a>
                        <a href="#about">About Us</a>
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
            </div>
        </header>
    </div>

    <!-- Mobile Menu Overlay (fullscreen) -->
    <div class="mobile-menu">
        <button class="mobile-menu-close">
            <i class="fas fa-times"></i>
        </button>
        <nav class="mobile-menu-nav">
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
            <a href="#services">Our Services</a>
            <a href="#caretakers">Caretakers</a>
            <a href="#trainers">Trainers</a>
            <a href="#about">About Us</a>
        </nav>
    </div>
    <!-- Mobile Menu Overlay -->
    <div class="mobile-menu">
        <button class="mobile-menu-close">
            <i class="fas fa-times"></i>
        </button>
        <nav class="mobile-menu-nav">
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
            <a href="#services">Our Services</a>
            <a href="#caretakers">Caretakers</a>
            <a href="#trainers">Trainers</a>
            <a href="#about">About Us</a>
        </nav>
    </div>
    </div>

    </div>
    </header>
    </div>