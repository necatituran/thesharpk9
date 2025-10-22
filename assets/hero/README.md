# Interactive Hero Assets - PNG-based Modern Design

This directory contains all assets for the modern, interactive hero section with PNG-based dog states and floating items.

## Directory Structure

```
/assets/hero/
├── dogs/
│   ├── dog_sad.png       (Dog in sad/lonely state)
│   ├── dog_neutral.png   (Dog in neutral/calm state)
│   └── dog_happy.png     (Dog in happy/playful state)
├── items/
│   ├── item_collar.png   (3D premium collar)
│   ├── item_treats.png   (3D dog treats/food)
│   ├── item_toy.png      (3D dog toy - ball or bone)
│   ├── item_brush.png    (3D grooming brush)
│   ├── item_bowl.png     (3D food/water bowl)
│   └── item_leash.png    (3D dog leash)
└── effects/
    ├── golden_glow.svg   (Radial gradient glow effect - already included)
    └── noise_texture.png (Subtle grain texture)
```

## Required Assets

### Dog Images (`/dogs/`)

Create 3 PNG images of the same dog in different emotional states:

- **dog_sad.png**: Sad/lonely expression
- **dog_neutral.png**: Neutral/calm expression
- **dog_happy.png**: Happy/playful expression

**Specifications:**
- Format: PNG with transparency
- Size: 800x800px minimum (1200x1200px recommended for Retina)
- Background: Transparent
- Style: Realistic or illustrated, matching your brand
- Position: Dog should be centered, facing slightly forward
- Expression: Clear emotional states that differentiate each image

### Floating Items (`/items/`)

Create 6 PNG images of pet care items with 3D/claymorphic style:

1. **item_collar.png**: Premium dog collar
2. **item_treats.png**: Dog treats or food bag
3. **item_toy.png**: Dog toy (ball, bone, or rope)
4. **item_brush.png**: Grooming brush
5. **item_bowl.png**: Food or water bowl
6. **item_leash.png**: Dog leash

**Specifications:**
- Format: PNG with transparency
- Size: 300x300px minimum (600x600px recommended)
- Background: Transparent
- Style: 3D claymorphic (soft, rounded, playful)
- Lighting: Soft shadows and highlights for depth
- Color: Match your brand colors (#1B4332 green, #FFD700 gold accents)

### Effects (`/effects/`)

- **golden_glow.svg**: Already included (radial gradient)
- **noise_texture.png**: Subtle grain texture

**Noise Texture Specifications:**
- Format: PNG
- Size: 512x512px (will tile)
- Type: Subtle grain/noise pattern
- Opacity: Very light (will be overlaid at 3% opacity)
- Color: Grayscale

## Asset Creation Tips

### Design Tools
- **3D Software**: Blender (free), Cinema 4D, or Spline.design
- **Illustration**: Adobe Illustrator, Figma, or Procreate
- **AI Generation**: Midjourney, DALL-E, or Stable Diffusion
- **Optimization**: TinyPNG, ImageOptim, or Squoosh

### Style Guidelines

**Claymorphic 3D Style:**
- Soft, rounded edges (high border-radius)
- Matte/clay-like texture
- Subtle shadows for depth
- Playful, friendly appearance
- Pastel or muted colors with pops of gold

**Color Palette:**
- Primary: #1B4332 (dark forest green)
- Secondary: #0D2818 (darker green)
- Accent: #FFD700 (gold)
- Highlight: #FFA500 (orange-gold)
- Light: #FDFBF7 (cream white)

### Dog Images

**Tips for Consistency:**
1. Use the same dog in all 3 images
2. Keep the same pose/angle
3. Only change facial expression
4. Maintain same lighting/shadows
5. Use high-quality source photos or illustrations

**Expression Guide:**
- **Sad**: Droopy ears, downturned mouth, looking down
- **Neutral**: Relaxed face, neutral ears, looking forward
- **Happy**: Perked ears, open mouth (tongue out?), bright eyes

## Placeholder Creation

If you need to test before final assets are ready:

### Quick Placeholder Method
```bash
# Create colored placeholder PNGs (requires ImageMagick)
convert -size 800x800 xc:transparent -fill "#1B4332" -draw "circle 400,400 400,200" dogs/dog_sad.png
convert -size 800x800 xc:transparent -fill "#2A5F47" -draw "circle 400,400 400,200" dogs/dog_neutral.png
convert -size 800x800 xc:transparent -fill "#3A7B5C" -draw "circle 400,400 400,200" dogs/dog_happy.png

# Create item placeholders
for item in collar treats toy brush bowl leash; do
  convert -size 300x300 xc:transparent -fill "#FFD700" -draw "roundrectangle 50,50 250,250 30,30" items/item_$item.png
done

# Create noise texture
convert -size 512x512 xc: +noise Random -colorspace Gray effects/noise_texture.png
```

### Manual Placeholder
1. Create blank 800x800px transparent PNG in Photoshop/GIMP
2. Draw a simple shape (circle, oval) in brand colors
3. Save with appropriate filename
4. Repeat for all required files

## Optimization

Before deploying, optimize all images:

```bash
# Using ImageOptim (Mac)
imageoptim assets/hero/**/*.png

# Using TinyPNG CLI
tinypng assets/hero/**/*.png

# Using Squoosh CLI
squoosh-cli --resize '{width:800}' --oxipng auto assets/hero/dogs/*.png
squoosh-cli --resize '{width:300}' --oxipng auto assets/hero/items/*.png
```

**Target File Sizes:**
- Dog images: < 150KB each
- Items: < 50KB each
- Noise texture: < 20KB

## Implementation

Once assets are in place:

1. **Compile SCSS:**
   ```bash
   npm run build:css
   # or
   sass assets/scss/main.scss assets/css/main.css
   ```

2. **Clear WordPress cache** (if using caching plugin)

3. **Test on multiple devices:**
   - Desktop (hover interactions)
   - Tablet (reduced items)
   - Mobile (touch gestures, tilt sensor)

4. **Check performance:**
   - Lighthouse score
   - Page load time
   - Image loading (should use lazy loading)

## Features

### Interactions
- **Scroll-triggered dog states**: Dog transitions from sad → neutral → happy as user scrolls
- **Mouse parallax**: Floating items move with cursor (desktop only)
- **Hover effects**: Items scale up with glow on hover
- **Touch gestures**: Swipe left/right to change dog state (mobile)
- **Tilt sensor**: Items respond to device orientation (mobile, if permitted)
- **Reduced motion**: Respects user's motion preferences

### Responsive
- **Desktop (>1024px)**: All 6 items, full parallax
- **Tablet (768-1024px)**: 4 items, reduced parallax
- **Mobile (<768px)**: 3 items (collar, toy, bowl), touch gestures

### Performance
- Images preloaded for smooth transitions
- CSS animations use `transform` and `opacity` (GPU-accelerated)
- Debounced/throttled event handlers
- `will-change` only during active animations

## Troubleshooting

### Images not showing?
1. Check file paths in [front-page.php](../../../front-page.php)
2. Verify file permissions (should be readable)
3. Clear browser cache
4. Check browser console for 404 errors

### Animations not working?
1. Ensure JavaScript is loaded: [hero-interactive.js](../js/hero-interactive.js)
2. Check browser console for errors
3. Verify SCSS is compiled to CSS
4. Test with reduced motion disabled

### Performance issues?
1. Optimize image file sizes (see Optimization section)
2. Reduce number of floating items on mobile
3. Disable tilt sensor if causing lag
4. Check for JavaScript errors blocking execution

## Credits

Design System: Modern Claymorphism with Interactive Elements
Created: 2025
WordPress Theme: PetCare WP Theme

For questions or customization, see [hero-interactive.scss](../../scss/components/_hero-interactive.scss) and [hero-interactive.js](../js/hero-interactive.js).
