# 3D Claymorphism Service Cards - Usage Guide

## 🎨 Overview

Beautiful, interactive 3D service cards with depth, elevation, and smooth animations. Features include:

- **3D Elevation**: Layered shadows create true depth perception
- **Clay Effect**: Inner and outer shadows for tactile feel
- **Smooth Animations**: 400ms transitions with bounce easing
- **Hover Effects**: Cards lift and rotate slightly on hover
- **Full-Width CTA**: Edge-to-edge "Learn More" button with clay styling
- **Responsive**: Works perfectly on all screen sizes
- **Accessible**: WCAG 2.2 AA compliant with focus states

---

## 🚀 Basic Usage

### Simple Service Card

```html
<a href="/services/pet-sitting" class="service-card service-card--primary">
    <div class="service-card__content">
        <div class="service-card__icon">🐕</div>
        <h3 class="service-card__title">Pet Sitting</h3>
        <p class="service-card__description">
            Professional in-home pet care with our anti-neglect approach.
        </p>
    </div>
    <div class="service-card__learn-more">
        Learn More
    </div>
</a>
```

### With Features List

```html
<a href="/services/dog-training" class="service-card service-card--secondary">
    <div class="service-card__content">
        <div class="service-card__icon">🎓</div>
        <h3 class="service-card__title">Dog Training</h3>
        <p class="service-card__description">
            Expert training programs from puppy basics to advanced skills.
        </p>
        <ul class="service-card__features">
            <li class="service-card__feature">Puppy socialization</li>
            <li class="service-card__feature">Obedience training</li>
            <li class="service-card__feature">Behavioral solutions</li>
        </ul>
    </div>
    <div class="service-card__learn-more">
        Learn More
    </div>
</a>
```

### With Badge

```html
<a href="/services/otsd-support" class="service-card service-card--primary">
    <span class="service-card__badge service-card__badge--popular">Popular</span>
    <div class="service-card__content">
        <div class="service-card__icon">🦮</div>
        <h3 class="service-card__title">OTSD Support</h3>
        <p class="service-card__description">
            Specialized support for owner-trained service dogs.
        </p>
    </div>
    <div class="service-card__learn-more">
        Learn More
    </div>
</a>
```

---

## 🎭 Card Variants

### Color Variants

#### Primary (Sage Green)
```html
<a href="#" class="service-card service-card--primary">
    <!-- Content -->
</a>
```

#### Secondary (Warm Gold)
```html
<a href="#" class="service-card service-card--secondary">
    <!-- Content -->
</a>
```

#### Accent (Blue)
```html
<a href="#" class="service-card service-card--accent">
    <!-- Content -->
</a>
```

### Size Variants

#### Compact (Smaller Cards)
```html
<a href="#" class="service-card service-card--compact service-card--primary">
    <div class="service-card__content">
        <div class="service-card__icon">🐈</div>
        <h3 class="service-card__title">Cat Care</h3>
        <p class="service-card__description">Specialized feline care.</p>
    </div>
    <div class="service-card__learn-more">Learn More</div>
</a>
```

#### Featured (Larger, Spans 2 Columns)
```html
<a href="#" class="service-card service-card--featured service-card--primary">
    <span class="service-card__badge service-card__badge--featured">Featured</span>
    <div class="service-card__content">
        <div class="service-card__icon">⭐</div>
        <h3 class="service-card__title">Complete Package</h3>
        <p class="service-card__description">
            Our most comprehensive service with everything included.
        </p>
        <ul class="service-card__features">
            <li class="service-card__feature">Daily visits</li>
            <li class="service-card__feature">Training sessions</li>
            <li class="service-card__feature">24/7 support</li>
        </ul>
    </div>
    <div class="service-card__learn-more">Get Started</div>
</a>
```

### Badge Variants

```html
<!-- Popular Badge -->
<span class="service-card__badge service-card__badge--popular">Popular</span>

<!-- New Badge -->
<span class="service-card__badge service-card__badge--new">New</span>

<!-- Featured Badge -->
<span class="service-card__badge service-card__badge--featured">Featured</span>
```

---

## 📐 Grid Layouts

### 4 Column Grid (Default)
```html
<div class="service-cards service-cards--4">
    <a href="#" class="service-card">...</a>
    <a href="#" class="service-card">...</a>
    <a href="#" class="service-card">...</a>
    <a href="#" class="service-card">...</a>
</div>
```

### 3 Column Grid
```html
<div class="service-cards service-cards--3">
    <a href="#" class="service-card">...</a>
    <a href="#" class="service-card">...</a>
    <a href="#" class="service-card">...</a>
</div>
```

### 2 Column Grid
```html
<div class="service-cards service-cards--2">
    <a href="#" class="service-card">...</a>
    <a href="#" class="service-card">...</a>
</div>
```

### Auto-Fit Grid (Responsive)
```html
<!-- Automatically adjusts columns based on available space -->
<div class="service-cards">
    <a href="#" class="service-card">...</a>
    <a href="#" class="service-card">...</a>
    <a href="#" class="service-card">...</a>
</div>
```

---

## 🎯 Complete Example (Services Section)

```html
<section class="services-section" style="padding: 4rem 0;">
    <div class="container">
        <!-- Section Header -->
        <div style="text-align: center; margin-bottom: 3rem;">
            <h2 class="text-3xl font-bold">Our Services</h2>
            <p class="text-xl text-secondary" style="margin-top: 1rem;">
                Professional pet care tailored to your needs
            </p>
        </div>

        <!-- Service Cards Grid -->
        <div class="service-cards service-cards--4">

            <!-- Pet Sitting -->
            <a href="/services/pet-sitting" class="service-card service-card--primary">
                <span class="service-card__badge service-card__badge--popular">Popular</span>
                <div class="service-card__content">
                    <div class="service-card__icon">🐕</div>
                    <h3 class="service-card__title">Pet Sitting</h3>
                    <p class="service-card__description">
                        Professional in-home pet care with our anti-neglect approach.
                    </p>
                    <ul class="service-card__features">
                        <li class="service-card__feature">Daily or overnight visits</li>
                        <li class="service-card__feature">Photo updates</li>
                        <li class="service-card__feature">Medication admin</li>
                    </ul>
                </div>
                <div class="service-card__learn-more">Learn More</div>
            </a>

            <!-- Dog Training -->
            <a href="/services/dog-training" class="service-card service-card--secondary">
                <span class="service-card__badge service-card__badge--featured">Featured</span>
                <div class="service-card__content">
                    <div class="service-card__icon">🎓</div>
                    <h3 class="service-card__title">Dog Training</h3>
                    <p class="service-card__description">
                        Expert training from puppy basics to advanced skills.
                    </p>
                    <ul class="service-card__features">
                        <li class="service-card__feature">Puppy socialization</li>
                        <li class="service-card__feature">Obedience training</li>
                        <li class="service-card__feature">Behavioral solutions</li>
                    </ul>
                </div>
                <div class="service-card__learn-more">Learn More</div>
            </a>

            <!-- Livestock Care -->
            <a href="/services/livestock" class="service-card service-card--accent">
                <div class="service-card__content">
                    <div class="service-card__icon">🐎</div>
                    <h3 class="service-card__title">Livestock Care</h3>
                    <p class="service-card__description">
                        Comprehensive care for horses, poultry, and farm animals.
                    </p>
                    <ul class="service-card__features">
                        <li class="service-card__feature">Horse care & riding</li>
                        <li class="service-card__feature">Poultry management</li>
                        <li class="service-card__feature">Farm animal care</li>
                    </ul>
                </div>
                <div class="service-card__learn-more">Learn More</div>
            </a>

            <!-- OTSD Support -->
            <a href="/services/otsd-support" class="service-card service-card--primary">
                <span class="service-card__badge service-card__badge--new">New</span>
                <div class="service-card__content">
                    <div class="service-card__icon">🦮</div>
                    <h3 class="service-card__title">OTSD Support</h3>
                    <p class="service-card__description">
                        Specialized support for owner-trained service dogs.
                    </p>
                    <ul class="service-card__features">
                        <li class="service-card__feature">Handler training</li>
                        <li class="service-card__feature">Public access prep</li>
                        <li class="service-card__feature">Hospital support</li>
                    </ul>
                </div>
                <div class="service-card__learn-more">Learn More</div>
            </a>

        </div>
    </div>
</section>
```

---

## 🎨 Customization

### Custom Icon Colors

You can use any emoji, icon font (Font Awesome), or SVG:

```html
<!-- Emoji -->
<div class="service-card__icon">🐕</div>

<!-- Font Awesome -->
<div class="service-card__icon">
    <i class="fas fa-paw"></i>
</div>

<!-- SVG -->
<div class="service-card__icon">
    <svg><!-- SVG content --></svg>
</div>
```

### Custom Button Text

```html
<div class="service-card__learn-more">
    View Details
</div>

<div class="service-card__learn-more">
    Get Started
</div>

<div class="service-card__learn-more">
    Book Now
</div>

<div class="service-card__learn-more">
    Call: 240-415-4103
</div>
```

### Adding Custom Classes

```html
<a href="#" class="service-card service-card--primary my-custom-class">
    <!-- Content -->
</a>
```

---

## 🔧 WordPress Integration

### Template File (page-services.php)

```php
<?php get_header(); ?>

<section class="services-hero">
    <div class="container">
        <h1 class="text-4xl font-bold">Our Services</h1>
        <p class="lead">Professional pet care in Maryland</p>
    </div>
</section>

<section style="padding: 4rem 0;">
    <div class="container">
        <div class="service-cards service-cards--4">

            <?php
            // Query custom post type or use ACF
            $services = new WP_Query([
                'post_type' => 'service',
                'posts_per_page' => -1
            ]);

            if ($services->have_posts()) :
                while ($services->have_posts()) : $services->the_post();
                    $icon = get_field('service_icon'); // ACF field
                    $color = get_field('service_color'); // primary, secondary, accent
                    $featured = get_field('is_featured'); // boolean
                    ?>

                    <a href="<?php the_permalink(); ?>"
                       class="service-card service-card--<?php echo esc_attr($color); ?>">

                        <?php if ($featured) : ?>
                            <span class="service-card__badge service-card__badge--featured">
                                Featured
                            </span>
                        <?php endif; ?>

                        <div class="service-card__content">
                            <div class="service-card__icon">
                                <?php echo esc_html($icon); ?>
                            </div>
                            <h3 class="service-card__title">
                                <?php the_title(); ?>
                            </h3>
                            <p class="service-card__description">
                                <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
                            </p>

                            <?php if (have_rows('service_features')) : ?>
                                <ul class="service-card__features">
                                    <?php while (have_rows('service_features')) : the_row(); ?>
                                        <li class="service-card__feature">
                                            <?php the_sub_field('feature_text'); ?>
                                        </li>
                                    <?php endwhile; ?>
                                </ul>
                            <?php endif; ?>
                        </div>

                        <div class="service-card__learn-more">
                            Learn More
                        </div>
                    </a>

                <?php endwhile;
                wp_reset_postdata();
            endif;
            ?>

        </div>
    </div>
</section>

<?php get_footer(); ?>
```

### Hardcoded Services (No Custom Post Type)

```php
<div class="service-cards service-cards--4">

    <?php
    $services = [
        [
            'title' => 'Pet Sitting',
            'icon' => '🐕',
            'description' => 'Professional in-home pet care',
            'link' => '/services/pet-sitting',
            'color' => 'primary',
            'badge' => 'Popular',
            'features' => ['Daily visits', 'Photo updates', 'Medication']
        ],
        [
            'title' => 'Dog Training',
            'icon' => '🎓',
            'description' => 'Expert training programs',
            'link' => '/services/dog-training',
            'color' => 'secondary',
            'badge' => 'Featured',
            'features' => ['Puppy training', 'Obedience', 'Behavior']
        ],
        // Add more services...
    ];

    foreach ($services as $service) : ?>
        <a href="<?php echo esc_url($service['link']); ?>"
           class="service-card service-card--<?php echo esc_attr($service['color']); ?>">

            <?php if (!empty($service['badge'])) : ?>
                <span class="service-card__badge service-card__badge--popular">
                    <?php echo esc_html($service['badge']); ?>
                </span>
            <?php endif; ?>

            <div class="service-card__content">
                <div class="service-card__icon">
                    <?php echo esc_html($service['icon']); ?>
                </div>
                <h3 class="service-card__title">
                    <?php echo esc_html($service['title']); ?>
                </h3>
                <p class="service-card__description">
                    <?php echo esc_html($service['description']); ?>
                </p>

                <?php if (!empty($service['features'])) : ?>
                    <ul class="service-card__features">
                        <?php foreach ($service['features'] as $feature) : ?>
                            <li class="service-card__feature">
                                <?php echo esc_html($feature); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <div class="service-card__learn-more">Learn More</div>
        </a>
    <?php endforeach; ?>

</div>
```

---

## ♿ Accessibility Features

- **Semantic HTML**: Uses `<a>` tags for clickable cards
- **Focus States**: Visible outline on keyboard focus
- **Touch Targets**: Minimum 44px height
- **Screen Reader Support**: Proper heading hierarchy
- **Reduced Motion**: Respects `prefers-reduced-motion`
- **Keyboard Navigation**: Fully keyboard accessible

---

## 📱 Responsive Behavior

- **Desktop (1024px+)**: Full grid layout with all features
- **Tablet (768px-1023px)**: 2-3 columns depending on grid class
- **Mobile (< 768px)**: Single column, stacked cards
- **Touch Devices**: Tap interactions optimized

---

## 🎯 Best Practices

1. **Use Descriptive Titles**: Keep titles short but clear (2-4 words)
2. **Limit Description**: 15-25 words for optimal readability
3. **Feature Lists**: 3-5 features maximum per card
4. **Icon Selection**: Use consistent icon style across all cards
5. **Color Consistency**: Stick to 2-3 color variants per page
6. **Badge Usage**: Use badges sparingly (only 1-2 per grid)
7. **Featured Cards**: Limit to 1 featured card per section

---

## 🐛 Troubleshooting

### Cards Not Showing 3D Effect
- Ensure CSS is compiled: `npm run build:css`
- Check browser console for errors
- Verify `service-cards.scss` is imported in `main.scss`

### Layout Issues
- Check grid class: `.service-cards--3` for 3 columns
- Ensure container wrapper exists
- Verify responsive classes are applied

### Icons Not Displaying
- For emojis: Use actual emoji characters
- For Font Awesome: Include Font Awesome CSS
- For SVGs: Ensure SVG code is valid

---

## 📊 Performance Tips

1. **Lazy Load Images**: If using images instead of emojis
2. **Limit Cards**: Show 4-8 cards per page for optimal performance
3. **Pagination**: For many services, use pagination or "Load More"
4. **Optimize Icons**: Use SVG sprites for icon consistency

---

## 🎨 Design Tokens Used

```scss
// Colors
--primary: #7C9885 (sage green)
--secondary: #E4A853 (warm gold)
--surface-raised: #FEFEFE (white)
--surface-sunken: #E8DFD3 (sand)

// Spacing
--space-4: 1rem (16px)
--space-6: 1.5rem (24px)
--space-8: 2rem (32px)

// Border Radius
--radius-xl: 1.5rem (24px)
--radius-2xl: 2rem (32px)

// Shadows
--elevation-low, --elevation-medium, --elevation-high
```

---

**Last Updated**: 2025-10-10
**Component**: 3D Claymorphism Service Cards
**Status**: Production Ready ✅

For live demo: Open [service-cards-demo.html](./service-cards-demo.html)
For design system: See [DESIGN_SYSTEM_QUICK_REFERENCE.md](./DESIGN_SYSTEM_QUICK_REFERENCE.md)
