# React Hero Section Components

This document describes the React components created for the hero section of the pet care website.

## Components

### 1. RotatingText

A component that displays a headline with a fixed first word ("Pet") and a rotating second word with fade animation.

**Props:**

- `words` (array): Array of words to rotate between (default: ["Care", "Health", "Happiness"])

**Usage:**

```jsx
<RotatingText words={["Care", "Health", "Happiness"]} />
```

### 2. AnimatedButton

A button component with 3D effect and hover animations.

**Props:**

- `label` (string): Button text
- `href` (string): Link URL (optional)
- `variant` (string): Button style ("primary" or "secondary")
- `onClick` (function): Click handler (optional)

**Usage:**

```jsx
<AnimatedButton label="Our Services" href="/our-services" variant="primary" />
```

### 3. FloatingImage

An image component with floating animation and decorative toy elements.

**Props:**

- `src` (string): Image source URL
- `alt` (string): Image alt text

**Usage:**

```jsx
<FloatingImage
  src="/wp-content/themes/petcare-wp-theme/assets/images/hero_png.png"
  alt="Happy dog"
/>
```

### 4. AnimatedGradientBackground

A background component with animated gradient and decorative elements.

**Props:**

- `children` (node): Child components to render within the background

**Usage:**

```jsx
<AnimatedGradientBackground>
  {/* child components */}
</AnimatedGradientBackground>
```

### 5. HeroContainer

The main container component that combines all the above components into a complete hero section.

**Props:**

- `subtitle` (string): Subtitle text for the hero section

**Usage:**

```jsx
<HeroContainer subtitle="Professional pet care services..." />
```

## SCSS Modules

The components use the following SCSS modules:

1. `_animated-gradient.scss` - For the animated background with pet-care friendly colors
2. `_rotating-text.scss` - For the rotating text animation
3. `_buttons-3d.scss` - For the 3D button styles with depth and hover effects
4. `_floating-image.scss` - For the floating image animation with drop shadow
5. `_hero-layout.scss` - For the overall hero layout

## Enhancements

The hero section has been enhanced with:

1. **Balanced Typography**:

   - Smaller, more elegant headline with font size clamp(2.25rem, 4.8vw, 3.75rem)
   - Tighter line-height (1.08) and subtle letter-spacing (-0.01em) for better readability
   - Gold pill highlight on the rotating word with refined shadow

2. **Larger Dog Image**:

   - Increased base size with width clamp(320px, 36vw, 640px)
   - Maintained scroll animation: moves up ~80px and rotates ~8° across the first 600px of scroll
   - Preserved hover animation: scales to 1.08, moves up ~10px, increases drop shadow, and slight brightness bump

3. **Branded Glassmorphism Background**:

   - Replaced orange background with brand-matched dark-green radial gradient
   - Added frosted "glass layer" behind the hero content for text/buttons to pop
   - Subtle animated sheen for a living feel without being distracting

4. **Layout Improvements**:
   - Grid layout with 1.1fr 1fr ratio for better text/image balance
   - Glass panel wrapper for the left column content
   - Responsive design that works on all devices

## WordPress Integration

To use the HeroContainer component in a WordPress page:

1. Create a new page and select the "Hero Demo" template
2. The component will automatically render with the specified props

Alternatively, you can add the component directly to any page template:

```php
<div data-component="HeroContainer" data-props='{"subtitle": "Your subtitle here"}'></div>
```

## Building

To build the React components:

```bash
cd react-islands
npm run build
```

Or from the theme root:

```bash
node build-react-islands.js
```
