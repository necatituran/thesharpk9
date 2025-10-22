# Hero Assets Checklist

## Required Files: 9 PNG Images

### Dogs (3 files) - Priority 1
- [ ] `dogs/dog_sad.png` - 800x800px, transparent
- [ ] `dogs/dog_neutral.png` - 800x800px, transparent
- [ ] `dogs/dog_happy.png` - 800x800px, transparent

### Items (6 files) - Priority 2
- [ ] `items/item_collar.png` - 300x300px, transparent
- [ ] `items/item_treats.png` - 300x300px, transparent
- [ ] `items/item_toy.png` - 300x300px, transparent
- [ ] `items/item_brush.png` - 300x300px, transparent
- [ ] `items/item_bowl.png` - 300x300px, transparent
- [ ] `items/item_leash.png` - 300x300px, transparent

### Optional
- [ ] `effects/noise_texture.png` - 512x512px, grayscale

---

## Specifications Quick Reference

| Asset Type | Size | Format | Background | Max File Size |
|------------|------|--------|------------|---------------|
| Dog images | 800x800px | PNG | Transparent | 150KB |
| Item images | 300x300px | PNG | Transparent | 50KB |
| Noise texture | 512x512px | PNG | N/A | 20KB |

---

## Color Palette

```
Primary:   #1B4332  (dark forest green)
Secondary: #0D2818  (darker green)
Accent:    #FFD700  (gold)
Highlight: #FFA500  (orange-gold)
Light:     #FDFBF7  (cream white)
```

---

## Style: 3D Claymorphism

✅ Soft, rounded edges
✅ Matte/clay texture
✅ Subtle shadows
✅ Playful, friendly
✅ Pastel with gold accents

---

## Quick Placeholder Creation

### Using ImageMagick
```bash
# Dogs (green circles)
convert -size 800x800 xc:transparent -fill "#1B4332" -draw "circle 400,400 400,100" dogs/dog_sad.png
convert -size 800x800 xc:transparent -fill "#2A5F47" -draw "circle 400,400 400,100" dogs/dog_neutral.png
convert -size 800x800 xc:transparent -fill "#3A7B5C" -draw "circle 400,400 400,100" dogs/dog_happy.png

# Items (gold rounded squares)
for item in collar treats toy brush bowl leash; do
  convert -size 300x300 xc:transparent -fill "#FFD700" -draw "roundrectangle 50,50 250,250 30,30" items/item_$item.png
done

# Noise
convert -size 512x512 xc: +noise Random -colorspace Gray effects/noise_texture.png
```

### Using Figma/Photoshop
1. Create transparent artboard (800x800 or 300x300)
2. Draw shape (circle, rounded rectangle)
3. Fill with brand color
4. Export as PNG
5. Optimize with TinyPNG

---

## Optimization Before Upload

```bash
# Using TinyPNG CLI
tinypng dogs/*.png items/*.png

# Using ImageOptim (Mac)
open -a ImageOptim dogs/ items/

# Using Squoosh CLI
squoosh-cli --resize '{width:800}' --oxipng auto dogs/*.png
squoosh-cli --resize '{width:300}' --oxipng auto items/*.png
```

---

## After Adding Assets

1. [ ] Verify all 9 files are in place
2. [ ] Check file sizes (< limits above)
3. [ ] Test on localhost
4. [ ] Clear browser cache
5. [ ] Test all interactions
6. [ ] Deploy to staging
7. [ ] Test on mobile devices
8. [ ] Check Lighthouse score
9. [ ] Deploy to production

---

## Need Help?

See full documentation:
- **Asset Guide**: [README.md](README.md)
- **Implementation**: [../../HERO_IMPLEMENTATION.md](../../HERO_IMPLEMENTATION.md)
- **SCSS**: [../../assets/scss/components/_hero-interactive.scss](../scss/components/_hero-interactive.scss)
- **JavaScript**: [../../assets/js/hero-interactive.js](../js/hero-interactive.js)
