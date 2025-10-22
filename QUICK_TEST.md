# Quick Test Guide - New Sections

## 1. Open Browser Console

Press F12 and look for these initialization messages:

```
✅ HeroInteractive (Video) initialized
✅ Dog container: true
✅ Floating items found: 6
✅ SharpDifference initialized
✅ Tilt cards found: 3
✅ ServiceCarousel initialized
✅ Cards found: 4
```

If you see all 6 messages, JavaScript is working correctly.

---

## 2. Test Sharp Difference Section

**Visual Check:**
- [ ] 3 cards visible (1 large left, 2 medium right)
- [ ] SVG icons draw on page load
- [ ] Each card has different color accent

**Hover Test:**
- [ ] Move mouse over first card
- [ ] Card should tilt in 3D following your cursor
- [ ] Gradient glow should follow mouse position
- [ ] Mouse leave: card returns to flat state

**Console Output:**
```
SharpDifference initialized
Tilt cards found: 3
```

---

## 3. Test Service Carousel

**Visual Check:**
- [ ] 4 service cards in horizontal row
- [ ] Navigation arrows visible (desktop only)
- [ ] Each card shows pricing and "Learn More" button
- [ ] Before/after image placeholders (2 per card)

**Scroll Test (Desktop):**
- [ ] Click and drag left/right on carousel
- [ ] Cursor changes to "grabbing" hand
- [ ] Release: momentum continues briefly then stops
- [ ] Click left/right arrows: scrolls one card

**Scroll Test (Mobile):**
- [ ] Swipe left/right with finger
- [ ] Snaps to center of card when you release
- [ ] Navigation arrows hidden on mobile

**Hover Test:**
- [ ] Hover over a service card
- [ ] Card lifts up slightly
- [ ] Images zoom in
- [ ] Hover "Learn More": arrow bounces

**Console Output:**
```
ServiceCarousel initialized
Cards found: 4
```

---

## 4. Responsive Test

### Desktop (>1024px)
- Sharp cards: 7+5 column layout (large left, 2 medium right)
- Carousel: All 4 cards visible, arrows shown

### Tablet (768-1024px)
- Sharp cards: 6+6 column layout (2 medium cards side by side)
- Carousel: 2-3 cards visible, arrows shown

### Mobile (<768px)
- Sharp cards: Stacked vertically (3 cards, one per row)
- Carousel: 1 card visible, arrows hidden, snap scrolling

**Quick Test:** Resize browser window and watch layout change at 768px and 1024px breakpoints.

---

## 5. Performance Check

Open Chrome DevTools > Performance tab:
- [ ] Start recording
- [ ] Scroll page, hover cards, drag carousel
- [ ] Stop recording
- [ ] Check FPS: Should be 60fps (green line)
- [ ] Check for long tasks: Should be <50ms

---

## 6. Known Visual Issues (Expected)

1. **Service Images Missing:**
   - You'll see broken image icons (8 total: 4 before, 4 after)
   - This is expected until you add images to `assets/services/`
   - Carousel still functions, just looks incomplete

2. **SVG Icons Generic:**
   - Sharp Difference cards use placeholder SVG paths
   - They animate correctly but aren't custom designed yet

---

## 7. Quick Fixes

### Problem: Console shows "Sharp Difference section not found"
**Solution:** Refresh page. Section is in front-page.php after hero.

### Problem: Carousel not scrolling
**Solution 1:** Check if cards are wide enough (should overflow container)
**Solution 2:** Try horizontal scroll with mouse wheel or trackpad
**Solution 3:** Drag with mouse, don't just click

### Problem: 3D tilt not working
**Solution 1:** Check if data-tilt attribute exists on cards
**Solution 2:** Disable browser "Reduce Motion" setting
**Solution 3:** Try Firefox or Chrome (Safari may differ)

### Problem: Images show broken icons
**Solution:** Expected! Add images to `assets/services/` directory.
See [assets/services/README.md](assets/services/README.md)

---

## 8. Test on Real Devices

**Desktop:**
- Chrome/Firefox/Edge on Windows
- Safari/Chrome on macOS
- Test mouse interactions and arrow navigation

**Tablet:**
- iPad: Test touch scrolling and 2-column layout
- Android tablet: Test responsive breakpoints

**Mobile:**
- iPhone: Test snap scrolling and stacked layout
- Android: Test touch gestures and performance

---

## 9. Final Checklist

- [ ] All 3 console messages appear on page load
- [ ] Sharp cards tilt in 3D on hover
- [ ] Carousel drag-to-scroll works
- [ ] Momentum scrolling feels smooth
- [ ] Arrow buttons scroll carousel
- [ ] Responsive layout changes at breakpoints
- [ ] No JavaScript errors in console
- [ ] Page loads in <3 seconds
- [ ] Smooth 60fps animations

---

## 10. Next Steps

1. **Add Service Images:**
   - Create 8 images (800x800px each)
   - Place in `assets/services/` directory
   - See [assets/services/README.md](assets/services/README.md)

2. **Test on Real Devices:**
   - Desktop, tablet, mobile
   - Different browsers
   - Different screen sizes

3. **Visual QA:**
   - Colors match design system
   - Typography is consistent
   - Spacing feels balanced
   - Animations are smooth

4. **Optional Enhancements:**
   - Custom SVG icons for Sharp Difference
   - Real before/after photos from clients
   - Video clips instead of static images
   - Testimonials within service cards

---

**Current Status:** ✅ **Code Complete - Ready for Testing**

**Estimated Test Time:** 15-20 minutes for full manual test

**Priority:** Add service images first, then test interactions.
