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
        <!-- 3D CLAYMORPHIC UTILITY BAR -->
        <div class="site-header__utility">
            <div class="container site-header__utility-inner">
                <div class="site-header__contact">
                    <svg width="18" height="18" viewBox="0 0 512 512" fill="currentColor" style="flex-shrink: 0;">
                        <path d="M226.5 92.9c14.3 42.9-.3 86.2-32.6 96.8s-70.1-15.6-84.4-58.5s.3-86.2 32.6-96.8s70.1 15.6 84.4 58.5zM100.4 198.6c18.9 32.4 14.3 70.1-10.2 84.1s-59.7-.9-78.5-33.3S-2.7 179.3 21.8 165.3s59.7 .9 78.5 33.3zM69.2 401.2C121.6 259.9 214.7 224 256 224s134.4 35.9 186.8 177.2c3.6 9.7 5.2 20.1 5.2 30.5v1.6c0 25.8-20.9 46.7-46.7 46.7c-11.5 0-22.9-1.4-34-4.2l-88-22c-15.3-3.8-31.3-3.8-46.6 0l-88 22c-11.1 2.8-22.5 4.2-34 4.2C84.9 480 64 459.1 64 433.3v-1.6c0-10.4 1.6-20.8 5.2-30.5zM421.8 282.7c-24.5-14-29.1-51.7-10.2-84.1s54-47.3 78.5-33.3s29.1 51.7 10.2 84.1s-54 47.3-78.5 33.3zM310.1 189.7c-32.3-10.6-46.9-53.9-32.6-96.8s52.1-69.1 84.4-58.5s46.9 53.9 32.6 96.8s-52.1 69.1-84.4 58.5z"/>
                    </svg>
                    <span>Trusted Care for Every Paw</span>
                </div>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/thesharp_logo.png"
                    alt="The Sharp K9 Logo" class="site-header__badge">
                <div class="site-header__social">
                    <a href="https://www.instagram.com/the_sharp_k9" target="_blank" rel="noopener"
                        aria-label="Instagram">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </a>
                    <a href="https://www.facebook.com/the.sharp.k9/" target="_blank" rel="noopener" aria-label="Facebook">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </a>
                    <a href="https://www.tiktok.com/@thesharpk9" target="_blank" rel="noopener" aria-label="TikTok">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64 2.93 2.93 0 01.88.13V9.4a6.84 6.84 0 00-1-.05A6.33 6.33 0 005 20.1a6.34 6.34 0 0011.14-4.02v-6.95a8.16 8.16 0 004.65 1.46v-3.4a4.85 4.85 0 01-1.2-.5z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="site-header__bar">
            <div class="container site-header__bar-inner">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="site-header__brand">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/k9sharp_logo.png"
                        alt="The Sharp K9 Wordmark" class="site-header__logo">
                </a>
                <nav class="site-nav" aria-label="Primary">
                    <a href="<?php echo esc_url(home_url('/')); ?>"
                        class="site-nav__item <?php echo (is_front_page()) ? 'active' : ''; ?>" <?php echo (is_front_page()) ? 'aria-current="page"' : ''; ?>>Home</a>
                    <a href="<?php echo esc_url(home_url('/our-services')); ?>"
                        class="site-nav__item <?php echo (is_page('our-services')) ? 'active' : ''; ?>" <?php echo (is_page('our-services')) ? 'aria-current="page"' : ''; ?>>Our Services</a>
                    <a href="<?php echo esc_url(home_url('/caretakers')); ?>"
                        class="site-nav__item <?php echo (is_page('caretakers')) ? 'active' : ''; ?>" <?php echo (is_page('caretakers')) ? 'aria-current="page"' : ''; ?>>Caretakers</a>
                    <a href="<?php echo esc_url(home_url('/trainers')); ?>"
                        class="site-nav__item <?php echo (is_page('trainers')) ? 'active' : ''; ?>" <?php echo (is_page('trainers')) ? 'aria-current="page"' : ''; ?>>Trainers</a>
                    <a href="<?php echo esc_url(home_url('/about-us')); ?>"
                        class="site-nav__item <?php echo (is_page('about-us')) ? 'active' : ''; ?>" <?php echo (is_page('about-us')) ? 'aria-current="page"' : ''; ?>>About Us</a>
                    <a href="<?php echo esc_url(home_url('/blog')); ?>"
                        class="site-nav__item site-nav__item--subtle <?php echo (is_page('blog') || is_singular('post')) ? 'active' : ''; ?>" <?php echo (is_page('blog') || is_singular('post')) ? 'aria-current="page"' : ''; ?>>Blog</a>
                </nav>
                <div class="site-header__cta">
                    <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn--gold btn--sm">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" style="margin-right: 6px;">
                            <path d="M20.01 15.38c-1.23 0-2.42-.2-3.53-.56a.977.977 0 00-1.01.24l-1.57 1.97c-2.83-1.35-5.48-3.9-6.89-6.83l1.95-1.66c.27-.28.35-.67.24-1.02-.37-1.11-.56-2.3-.56-3.53 0-.54-.45-.99-.99-.99H4.19C3.65 3 3 3.24 3 3.99 3 13.28 10.73 21 20.01 21c.71 0 .99-.63.99-1.18v-3.45c0-.54-.45-.99-.99-.99z"/>
                        </svg>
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
                <a href="<?php echo esc_url(home_url('/')); ?>"
                    class="site-nav__item <?php echo (is_front_page()) ? 'active' : ''; ?>">Home</a>
                <a href="<?php echo esc_url(home_url('/our-services')); ?>"
                    class="site-nav__item <?php echo (is_page('our-services')) ? 'active' : ''; ?>">Our Services</a>
                <a href="<?php echo esc_url(home_url('/caretakers')); ?>"
                    class="site-nav__item <?php echo (is_page('caretakers')) ? 'active' : ''; ?>">Caretakers</a>
                <a href="<?php echo esc_url(home_url('/trainers')); ?>"
                    class="site-nav__item <?php echo (is_page('trainers')) ? 'active' : ''; ?>">Trainers</a>
                <a href="<?php echo esc_url(home_url('/about-us')); ?>"
                    class="site-nav__item <?php echo (is_page('about-us')) ? 'active' : ''; ?>">About Us</a>
                <a href="<?php echo esc_url(home_url('/blog')); ?>"
                    class="site-nav__item <?php echo (is_page('blog') || is_singular('post')) ? 'active' : ''; ?>">Blog</a>
            </nav>
        </div>
    </header>

    <!-- Sticky Contact Buttons - 3D Claymorphism -->
    <div class="sticky-contact-buttons">
        <a href="tel:2404154103" class="sticky-btn sticky-btn--phone" aria-label="Call us">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor">
                <path d="M20.01 15.38c-1.23 0-2.42-.2-3.53-.56a.977.977 0 00-1.01.24l-1.57 1.97c-2.83-1.35-5.48-3.9-6.89-6.83l1.95-1.66c.27-.28.35-.67.24-1.02-.37-1.11-.56-2.3-.56-3.53 0-.54-.45-.99-.99-.99H4.19C3.65 3 3 3.24 3 3.99 3 13.28 10.73 21 20.01 21c.71 0 .99-.63.99-1.18v-3.45c0-.54-.45-.99-.99-.99z"/>
            </svg>
            <span class="sticky-btn__label">Call</span>
        </a>
        <a href="https://wa.me/12404154103" target="_blank" rel="noopener noreferrer"
            class="sticky-btn sticky-btn--whatsapp" aria-label="WhatsApp">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
            </svg>
            <span class="sticky-btn__label">WhatsApp</span>
        </a>
    </div>