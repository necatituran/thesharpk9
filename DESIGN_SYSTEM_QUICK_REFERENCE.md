# Design System Quick Reference

## 🎨 Color Usage

### Primary Actions & Links
```html
<a href="#" class="btn btn--primary">Primary Action</a>
<span class="text-primary">Primary colored text</span>
```

### Secondary Actions
```html
<button class="btn btn--secondary">Secondary Action</button>
```

### State Colors
```html
<span class="text-success">Success message</span>
<span class="text-warning">Warning message</span>
<span class="text-error">Error message</span>
<span class="text-info">Info message</span>
```

---

## 📏 Spacing

### Using Spacing Tokens
```html
<!-- Padding -->
<div style="padding: var(--space-4);">16px padding</div>
<div style="padding: var(--space-8);">32px padding</div>

<!-- Margin -->
<div style="margin-bottom: var(--space-6);">24px bottom margin</div>

<!-- Gap in Flex/Grid -->
<div style="display: flex; gap: var(--space-4);">16px gap</div>
```

### Spacing Scale
- `--space-1` = 4px
- `--space-2` = 8px
- `--space-4` = 16px (most common)
- `--space-6` = 24px (common)
- `--space-8` = 32px (sections)
- `--space-12` = 48px (large sections)

---

## 📝 Typography

### Heading Sizes
```html
<h1 class="text-4xl">Extra Large - 40-64px</h1>
<h2 class="text-3xl">Large - 32-48px</h2>
<h3 class="text-2xl">Medium - 24-32px</h3>
<h4 class="text-xl">Regular - 20-24px</h4>
```

### Text Sizes
```html
<p class="text-xs">Extra Small - 12-14px</p>
<p class="text-sm">Small - 14-16px</p>
<p class="text-base">Base - 16-18px</p>
<p class="text-lg">Large - 18-20px</p>
```

### Font Weights
```html
<span class="font-light">Light (300)</span>
<span class="font-normal">Normal (400)</span>
<span class="font-medium">Medium (500)</span>
<span class="font-semibold">Semibold (600)</span>
<span class="font-bold">Bold (700)</span>
```

### Text Utilities
```html
<p class="text-center">Centered text</p>
<p class="text-muted">Muted color text</p>
<p class="text-uppercase">UPPERCASE</p>
<p class="truncate">Truncated single line...</p>
<p class="truncate-2">Truncated to 2 lines...</p>
```

---

## 🔘 Buttons

### Basic Buttons
```html
<!-- Primary -->
<button class="btn btn--primary">Primary Button</button>

<!-- Secondary -->
<button class="btn btn--secondary">Secondary Button</button>

<!-- Ghost -->
<button class="btn btn--ghost">Ghost Button</button>

<!-- Outline -->
<button class="btn btn--outline">Outline Button</button>

<!-- Text -->
<button class="btn btn--text">Text Button</button>
```

### Button Sizes
```html
<button class="btn btn--primary btn--xs">Extra Small</button>
<button class="btn btn--primary btn--sm">Small</button>
<button class="btn btn--primary">Default</button>
<button class="btn btn--primary btn--lg">Large</button>
<button class="btn btn--primary btn--xl">Extra Large</button>
```

### Button Shapes
```html
<button class="btn btn--primary btn--pill">Pill Shape</button>
<button class="btn btn--primary btn--rounded">Rounded</button>
<button class="btn btn--primary btn--square">Square</button>
```

### Special Buttons
```html
<!-- Icon Button -->
<button class="btn btn--icon btn--primary">
    <i class="fas fa-heart"></i>
</button>

<!-- Icon Button Round -->
<button class="btn btn--icon btn--icon-round btn--primary">
    <i class="fas fa-plus"></i>
</button>

<!-- CTA with Pulse -->
<button class="btn btn--cta btn--pulse">Get Started</button>

<!-- Loading State -->
<button class="btn btn--primary loading">Processing...</button>

<!-- Disabled -->
<button class="btn btn--primary" disabled>Disabled</button>
```

### Button Groups
```html
<!-- Separated Group -->
<div class="btn-group">
    <button class="btn btn--outline">Left</button>
    <button class="btn btn--outline">Middle</button>
    <button class="btn btn--outline">Right</button>
</div>

<!-- Attached Group -->
<div class="btn-group btn-group--attached">
    <button class="btn btn--outline">Day</button>
    <button class="btn btn--outline">Week</button>
    <button class="btn btn--outline">Month</button>
</div>
```

---

## 📦 Layout

### Container
```html
<div class="container">
    <!-- Max-width 1440px with responsive padding -->
</div>
```

### Grid System
```html
<!-- Auto-fit grid (2 columns) -->
<div class="grid grid--2">
    <div>Item 1</div>
    <div>Item 2</div>
</div>

<!-- Auto-fit grid (3 columns) -->
<div class="grid grid--3">
    <div>Item 1</div>
    <div>Item 2</div>
    <div>Item 3</div>
</div>

<!-- Auto-fit grid (4 columns) -->
<div class="grid grid--4">
    <div>Item 1</div>
    <div>Item 2</div>
    <div>Item 3</div>
    <div>Item 4</div>
</div>
```

---

## 🎭 Elevation (Shadows)

### Using Elevation
```html
<!-- Low elevation -->
<div style="box-shadow: var(--elevation-low);">
    Subtle depth
</div>

<!-- Medium elevation -->
<div style="box-shadow: var(--elevation-medium);">
    Standard card
</div>

<!-- High elevation -->
<div style="box-shadow: var(--elevation-high);">
    Prominent element
</div>

<!-- Inset (for inputs) -->
<input style="box-shadow: var(--elevation-inset);">
```

---

## 🎨 Gradients

### Using Gradients
```html
<!-- Warm gradient -->
<div style="background: var(--clay-gradient-warm);">
    Warm earth tones
</div>

<!-- Primary gradient -->
<div style="background: var(--clay-gradient-primary);">
    Sage green gradient
</div>

<!-- Secondary gradient -->
<div style="background: var(--clay-gradient-secondary);">
    Gold gradient
</div>

<!-- Aurora (animated) -->
<div style="background: var(--clay-gradient-aurora); background-size: 200% 200%; animation: aurora-shift 8s ease infinite;">
    Animated aurora
</div>
```

---

## 🔄 Transitions

### Standard Transition
```html
<div style="transition: all var(--transition-base);">
    300ms smooth transition
</div>
```

### Fast Transition
```html
<div style="transition: all var(--transition-fast);">
    200ms quick transition
</div>
```

### Slow Transition
```html
<div style="transition: all var(--transition-slow);">
    500ms slow transition
</div>
```

---

## 📐 Border Radius

### Radius Sizes
```html
<div style="border-radius: var(--radius-sm);">Small - 6px</div>
<div style="border-radius: var(--radius-md);">Medium - 12px</div>
<div style="border-radius: var(--radius-lg);">Large - 16px</div>
<div style="border-radius: var(--radius-xl);">Extra Large - 24px</div>
<div style="border-radius: var(--radius-2xl);">2XL - 32px</div>
<div style="border-radius: var(--radius-full);">Full Circle</div>
```

---

## 🎯 Common Patterns

### Card with Hover Effect
```html
<div style="
    background: var(--surface-raised);
    border-radius: var(--radius-lg);
    box-shadow: var(--elevation-medium);
    padding: var(--space-6);
    transition: all var(--transition-base);
"
onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='var(--elevation-high)';"
onmouseout="this.style.transform=''; this.style.boxShadow='var(--elevation-medium)';">

    <h3>Card Title</h3>
    <p>Card content with hover elevation</p>
</div>
```

### Glass Morphism Card
```html
<div style="
    background: var(--surface-glass);
    backdrop-filter: var(--clay-blur-medium);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: var(--radius-lg);
    padding: var(--space-6);
">
    <h3>Glass Card</h3>
    <p>Transparent with blur effect</p>
</div>
```

### Section Spacing
```html
<section style="padding: var(--space-16) 0;">
    <div class="container">
        <h2 style="margin-bottom: var(--space-8);">Section Title</h2>
        <!-- Content -->
    </div>
</section>
```

### Hero Section
```html
<section style="
    min-height: 80vh;
    display: flex;
    align-items: center;
    background: var(--clay-gradient-aurora);
">
    <div class="container">
        <h1 class="text-4xl font-bold">Hero Title</h1>
        <p class="text-xl" style="margin: var(--space-6) 0;">Hero subtitle</p>
        <div style="display: flex; gap: var(--space-4);">
            <a href="#" class="btn btn--cta btn--lg">Primary CTA</a>
            <a href="#" class="btn btn--ghost btn--lg">Secondary CTA</a>
        </div>
    </div>
</section>
```

---

## 🎨 Surface Colors

### Background Colors
```html
<div style="background: var(--surface-base);">Base surface (cream)</div>
<div style="background: var(--surface-raised);">Raised surface (white)</div>
<div style="background: var(--surface-sunken);">Sunken surface (sand)</div>
<div style="background: var(--surface-overlay);">Overlay (85% opacity)</div>
<div style="background: var(--surface-glass);">Glass (70% opacity)</div>
```

---

## 📱 Responsive Design

### Breakpoint Reference
```
xs:  375px  - Small mobile
sm:  640px  - Mobile
md:  768px  - Tablet
lg:  1024px - Small desktop
xl:  1280px - Desktop
2xl: 1440px - Large desktop
```

### Media Queries
```css
/* Mobile first approach */
.element {
    padding: var(--space-4);
}

@media (min-width: 768px) {
    .element {
        padding: var(--space-8);
    }
}

@media (min-width: 1024px) {
    .element {
        padding: var(--space-12);
    }
}
```

---

## ♿ Accessibility

### Focus States
All interactive elements have built-in focus states:
- 3px solid outline
- 2px offset
- Primary light color

### Touch Targets
All buttons meet 44px minimum:
```html
<button class="btn">Min 44px height ✓</button>
```

### Skip Link
```html
<a href="#main-content" class="skip-link">
    Skip to main content
</a>
```

### ARIA Labels
```html
<button class="btn btn--icon" aria-label="Like this post">
    <i class="fas fa-heart"></i>
</button>
```

---

## 💡 Best Practices

### DO ✅
- Use design tokens (CSS custom properties)
- Follow BEM naming convention
- Test keyboard navigation
- Use semantic HTML
- Add alt text to images
- Keep touch targets ≥ 44px
- Test in multiple browsers
- Use container for page width
- Add transitions for interactions
- Comment complex code

### DON'T ❌
- Hard-code colors or spacing
- Use `!important` (except utilities)
- Skip accessibility testing
- Forget mobile-first approach
- Ignore reduced motion preference
- Use non-semantic HTML
- Inline styles (except testing)
- Forget to compile SCSS
- Skip browser testing
- Leave console errors

---

## 🚀 Quick Start Snippets

### Complete Button with Icon
```html
<button class="btn btn--primary btn--lg">
    <i class="fas fa-rocket"></i>
    <span>Launch</span>
</button>
```

### Card with Image
```html
<div class="card">
    <img src="image.jpg" alt="Description" style="
        width: 100%;
        aspect-ratio: 16/9;
        object-fit: cover;
        border-radius: var(--radius-md);
        margin-bottom: var(--space-4);
    ">
    <h3>Card Title</h3>
    <p>Card description</p>
    <a href="#" class="btn btn--ghost btn--sm">Read More</a>
</div>
```

### Form Input
```html
<div class="form-group">
    <label for="name" class="form-label">Name</label>
    <input
        type="text"
        id="name"
        class="form-input"
        placeholder="Enter your name"
        style="
            box-shadow: var(--elevation-inset);
            background: var(--surface-base);
            border: 2px solid transparent;
            border-radius: var(--radius-md);
            padding: var(--space-3) var(--space-4);
            width: 100%;
        "
    >
</div>
```

### Testimonial Card
```html
<div style="
    background: var(--surface-raised);
    border-radius: var(--radius-lg);
    box-shadow: var(--elevation-medium);
    padding: var(--space-6);
    border-left: 4px solid var(--primary);
">
    <div style="color: var(--secondary); margin-bottom: var(--space-4);">
        ⭐⭐⭐⭐⭐
    </div>
    <blockquote style="
        font-size: var(--text-lg);
        font-style: italic;
        margin-bottom: var(--space-4);
    ">
        "The Sharp K9 transformed our lives..."
    </blockquote>
    <footer class="text-sm text-muted">
        — Sarah M., Dog Parent
    </footer>
</div>
```

---

## 🔍 Debugging

### Check if CSS Loaded
```javascript
// In browser console
getComputedStyle(document.documentElement).getPropertyValue('--primary')
// Should return: #7C9885
```

### Verify Compilation
```bash
# Terminal
npm run scss:dev
# Look for errors in output
```

### Inspect Variables
```javascript
// Get all CSS custom properties
Array.from(document.styleSheets)
    .flatMap(sheet => Array.from(sheet.cssRules))
    .filter(rule => rule.selectorText === ':root')
    .flatMap(rule => Array.from(rule.style))
    .filter(prop => prop.startsWith('--'))
```

---

**Last Updated**: 2025-10-10
**Version**: 1.0
**Status**: Foundation Complete ✅

For complete documentation, see [UPGRADE_SUMMARY.md](./UPGRADE_SUMMARY.md)
For next steps, see [NEXT_STEPS.md](./NEXT_STEPS.md)
