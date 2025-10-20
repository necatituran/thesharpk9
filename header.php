<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>document.documentElement.classList.remove('no-js'); document.documentElement.classList.add('js');</script>

    <script>
        (function () {
            var params = new URLSearchParams(window.location.search);
            if (params.get('debug-motion') === '1' || localStorage.getItem('motion-okay') === '1') {
                document.documentElement.classList.add('motion-okay');
                localStorage.setItem('motion-okay', '1');
            }
        })();
    </script>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <script>
        document.addEventListener('scroll', function () {
            var header = document.querySelector('.site-header');
            if (!header) return;
            if (window.scrollY > 8) {
                header.classList.add('site-header--scrolled');
            } else {
                header.classList.remove('site-header--scrolled');
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            var toggle = document.querySelector('.site-header__toggle');
            var mobileMenu = document.querySelector('.site-header__mobile');
            var close = document.querySelector('.site-header__mobile-close');
            if (!mobileMenu) return;

            function closeMenu() {
                mobileMenu.classList.remove('is-active');
                if (toggle) {
                    toggle.setAttribute('aria-expanded', 'false');
                }
            }

            if (toggle) {
                toggle.addEventListener('click', function () {
                    var isOpen = mobileMenu.classList.toggle('is-active');
                    toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                });
            }

            if (close) {
                close.addEventListener('click', closeMenu);
            }

            mobileMenu.querySelectorAll('.site-nav__item').forEach(function (link) {
                link.addEventListener('click', closeMenu);
            });
        });
    </script>

    <header class="site-header">
        <div class="site-header__utility">
            <div class="container site-header__utility-inner">
                <div class="site-header__contact">
                    <i class="fas fa-paw" aria-hidden="true"></i>
                    <span>Trusted Care for Every Paw</span>
                </div>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/k9sharp_logo.png"
                    alt="The Sharp K9 Logo" class="site-header__badge shine-logo">
                <div class="site-header__social">
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                    <a href="#" aria-label="TikTok"><i class="fab fa-tiktok" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>

        <div class="site-header__bar">
            <div class="container site-header__bar-inner">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="site-header__brand">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/thesharp_logo.png"
                        alt="The Sharp K9 Wordmark" class="site-header__logo">
                </a>
                <nav class="site-nav" aria-label="Primary">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="site-nav__item <?php echo (is_front_page()) ? 'active' : ''; ?>" <?php echo (is_front_page()) ? 'aria-current="page"' : ''; ?>>Home</a>
                    <a href="#services" class="site-nav__item">Our Services</a>
                    <a href="#caretakers" class="site-nav__item">Caretakers</a>
                    <a href="#trainers" class="site-nav__item">Trainers</a>
                    <a href="#about" class="site-nav__item">About Us</a>
                </nav>
                <div class="site-header__cta">
                    <a href="tel:2404154103" class="btn animated-button btn--gold btn--sm">
                        <i class="fa fa-comments-o" aria-hidden="true"></i>
                        <span>Get Quote</span>
                    </a>
                </div>
                <button class="site-header__toggle" type="button" aria-expanded="false"
                    aria-controls="site-header-mobile">
                    <span class="sr-only">Toggle menu</span>
                    <i class="fas fa-bars" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <div class="site-header__mobile" id="site-header-mobile">
            <button class="site-header__mobile-close" type="button" aria-label="Close menu">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
            <nav class="site-nav site-nav--mobile" aria-label="Mobile">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="site-nav__item <?php echo (is_front_page()) ? 'active' : ''; ?>">Home</a>
                <a href="#services" class="site-nav__item">Our Services</a>
                <a href="#caretakers" class="site-nav__item">Caretakers</a>
                <a href="#trainers" class="site-nav__item">Trainers</a>
                <a href="#about" class="site-nav__item">About Us</a>
            </nav>
        </div>
    </header>