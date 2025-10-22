# Service Images - Requirements

This directory contains before/after transformation photos for the Service Preview Carousel section.

## Required Images

### 1. Pet Sitting & Care
- **service-sitting-before.jpg** - Pet before care (e.g., anxious dog, messy space)
- **service-sitting-after.jpg** - Pet after care (e.g., happy relaxed dog, clean space)
- **Recommended Size**: 800x800px minimum
- **Format**: JPG or WebP
- **Aspect Ratio**: 1:1 (square)

### 2. Training & Behavior
- **service-training-before.jpg** - Pet with behavioral issues (e.g., pulling on leash, jumping)
- **service-training-after.jpg** - Pet after training (e.g., calm walking, sitting politely)
- **Recommended Size**: 800x800px minimum
- **Format**: JPG or WebP
- **Aspect Ratio**: 1:1 (square)

### 3. On-the-Spot Daycare
- **service-otsd-before.jpg** - Pet looking bored/inactive indoors
- **service-otsd-after.jpg** - Pet playing actively/socialized outdoors
- **Recommended Size**: 800x800px minimum
- **Format**: JPG or WebP
- **Aspect Ratio**: 1:1 (square)

### 4. Exotic Pet Care
- **service-exotic-before.jpg** - Exotic pet in basic setup (e.g., standard cage)
- **service-exotic-after.jpg** - Exotic pet in enriched environment (e.g., upgraded habitat)
- **Recommended Size**: 800x800px minimum
- **Format**: JPG or WebP
- **Aspect Ratio**: 1:1 (square)

## Image Guidelines

### Quality
- High resolution (800x800px minimum, 1200x1200px recommended)
- Clear, well-lit photos
- Professional or high-quality amateur photography
- Consistent lighting across before/after pairs

### Content
- Show clear transformation between before and after
- Feature real pets (stock photos acceptable if authentic-looking)
- Avoid overly posed or artificial-looking images
- Ensure pets look healthy and well-cared-for in "after" images

### Technical
- Compressed for web (aim for <200KB per image)
- Use tools like TinyPNG or ImageOptim
- Consider WebP format for better compression
- Include fallback JPG for older browsers

### Accessibility
- Use descriptive alt text in HTML
- Ensure good contrast between pet and background
- Avoid busy backgrounds that distract from the pet

## Placeholder Generation

If you don't have real photos yet, you can:

1. **Use Stock Photos**: Sites like Unsplash, Pexels (search: "dog training", "pet care", etc.)
2. **Create Simple Placeholders**: Use tools like:
   - Figma/Canva with pet illustrations
   - AI image generators (DALL-E, Midjourney)
   - Placeholder services: https://placedog.net/800/800
3. **Commission Photography**: Hire a pet photographer or use client photos with permission

## Quick Placeholder Command

Generate colored placeholder squares (temporary):

```bash
# Install ImageMagick first, then:
convert -size 800x800 xc:#FAF7F2 -pointsize 48 -gravity center -annotate +0+0 'Pet Sitting\nBefore' service-sitting-before.jpg
convert -size 800x800 xc:#7C9885 -pointsize 48 -gravity center -annotate +0+0 'Pet Sitting\nAfter' service-sitting-after.jpg

convert -size 800x800 xc:#FAF7F2 -pointsize 48 -gravity center -annotate +0+0 'Training\nBefore' service-training-before.jpg
convert -size 800x800 xc:#E4A853 -pointsize 48 -gravity center -annotate +0+0 'Training\nAfter' service-training-after.jpg

convert -size 800x800 xc:#FAF7F2 -pointsize 48 -gravity center -annotate +0+0 'OTSD\nBefore' service-otsd-before.jpg
convert -size 800x800 xc:#6B9F7F -pointsize 48 -gravity center -annotate +0+0 'OTSD\nAfter' service-otsd-after.jpg

convert -size 800x800 xc:#FAF7F2 -pointsize 48 -gravity center -annotate +0+0 'Exotic\nBefore' service-exotic-before.jpg
convert -size 800x800 xc:#7C9885 -pointsize 48 -gravity center -annotate +0+0 'Exotic\nAfter' service-exotic-after.jpg
```

## Current Status

- [ ] service-sitting-before.jpg
- [ ] service-sitting-after.jpg
- [ ] service-training-before.jpg
- [ ] service-training-after.jpg
- [ ] service-otsd-before.jpg
- [ ] service-otsd-after.jpg
- [ ] service-exotic-before.jpg
- [ ] service-exotic-after.jpg

**Note**: The carousel will still render without images, but will show broken image placeholders. Add images as soon as possible for proper visual display.
