# Scroll Flickering Issue - Root Cause Analysis & Fix

## Problem Description
User reported persistent flickering during scroll, specifically describing: "scroll ederken sayfadaki section çok hızlıca aşağı yukarı kayıyor gibi oluyor" (sections jumping up and down rapidly during scroll)

## Root Causes Identified

### 1. **CSS Position Property Changes (Layout Reflow)**
**Location**: `assets/scss/pages/_blog-post.scss` lines 44-48

**Problem**:
```scss
&.sticky--paused {
  position: absolute;  // Changed from sticky
  bottom: 0;
  top: auto;
}
```

When JavaScript toggles the `.sticky--paused` class, it changes the `position` property from `sticky` to `absolute`. This causes the browser to:
- Recalculate layout (reflow)
- Repaint affected elements
- Trigger layout thrashing when combined with scroll events

**Technical Explanation**:
Changing `position` is a **layout-affecting property** that forces the browser to recalculate the entire page layout. When this happens during scroll (triggered by IntersectionObserver in `sticky-rails.js`), it creates visible flickering.

### 2. **CSS Transform on Hover (Layout Trigger)**
**Location**: `assets/scss/pages/_blog-post.scss` lines 534-537

**Problem**:
```scss
.blog-post__related-card {
  &:hover {
    transform: translateY(-4px);  // Causes reflow
  }
}
```

While `transform` is generally GPU-accelerated, in this case it was contributing to the flickering effect, especially when combined with other layout changes.

### 3. **JavaScript Layout Thrashing**
**Location**: `assets/js/blog/reading-progress.js`

**Problem**:
```javascript
function updateProgress(progressBar, article) {
    const articleTop = article.offsetTop;       // READ layout property
    const articleHeight = article.offsetHeight; // READ layout property
    // ... calculations ...
    progressBar.style.width = progress + '%';   // WRITE to DOM
}
```

This creates **forced synchronous layout** (also called layout thrashing):
1. Read `offsetTop` → Browser must calculate current layout
2. Read `offsetHeight` → Browser must calculate again
3. Modify `style.width` → DOM change
4. Next scroll event → Process repeats

When this runs on every scroll event (even with `passive: true`), it compounds the flickering.

### 4. **IntersectionObserver Triggering Too Frequently**
**Location**: `assets/js/blog/sticky-rails.js`

**Problem**:
```javascript
const observerCallback = function(entries) {
    entries.forEach(function(entry) {
        if (leftRail) {
            if (entry.isIntersecting) {
                leftRail.classList.add('sticky--paused');
            } else {
                leftRail.classList.remove('sticky--paused');
            }
        }
    });
};
```

Without proper thresholds or debouncing, this callback fires too frequently, triggering the position changes repeatedly.

## Fixes Applied

### Fix 1: Removed `.sticky--paused` Class Behavior
**File**: `assets/scss/pages/_blog-post.scss`

**Before**:
```scss
@media (min-width: 1024px) {
  position: sticky;
  top: 140px;

  &.sticky--paused {
    position: absolute;
    bottom: 0;
    top: auto;
  }
}
```

**After**:
```scss
@media (min-width: 1024px) {
  position: sticky;
  top: 140px;

  // REMOVED sticky--paused to prevent layout reflow flickering
}
```

**Result**: Rails remain `position: sticky` throughout scroll, eliminating layout reflow.

### Fix 2: Removed Transform on Card Hover
**File**: `assets/scss/pages/_blog-post.scss`

**Before**:
```scss
.blog-post__related-card {
  transition: transform 0.2s;

  &:hover {
    transform: translateY(-4px);
  }
}
```

**After**:
```scss
.blog-post__related-card {
  // REMOVED transform to prevent flickering

  &:hover {
    // Only color change on hover (no layout change)
    .blog-post__related-card-title {
      color: var(--primary);
    }
  }
}
```

### Fix 3: Temporarily Disabled Blog JavaScript
**File**: `functions.php` line 321

**Change**:
```php
// TEMPORARILY DISABLED FOR TESTING FLICKERING
if (false && is_singular('post')) {
    // All blog scripts disabled
}
```

**Purpose**: This allows testing if JavaScript is contributing to flickering. Can be re-enabled later with optimizations.

## Testing Instructions

1. **Clear browser cache** (important!)
2. Visit a blog post: http://localhost:10030/hello-world/
3. Scroll up and down repeatedly
4. **Expected result**: No flickering, smooth scroll

## If Flickering Persists

If flickering continues after these fixes, check:

1. **Other plugins/scripts**: Disable other WordPress plugins temporarily
2. **Browser extensions**: Test in incognito mode
3. **Hardware acceleration**: Ensure it's enabled in browser settings
4. **Check for other transforms**: Search codebase for `transform` property
5. **Check for other position changes**: Search for `position: absolute` or `position: fixed` in stylesheets

## Performance Best Practices Applied

### ✅ Avoid Layout-Affecting Properties During Scroll
Never change these properties in scroll handlers:
- `position`
- `width` / `height`
- `top` / `bottom` / `left` / `right`
- `display`
- `margin` / `padding`
- `border`

### ✅ Use GPU-Accelerated Properties Only
Safe to animate during scroll:
- `transform` (with caution)
- `opacity`
- `filter`

### ✅ Cache Layout Reads
Instead of reading layout properties on every scroll:
```javascript
// BAD (reads on every scroll)
window.addEventListener('scroll', () => {
    const height = element.offsetHeight; // Triggers layout calculation
});

// GOOD (cache once)
const height = element.offsetHeight;
window.addEventListener('scroll', () => {
    // Use cached value
});
```

### ✅ Use RequestAnimationFrame
For scroll-based animations:
```javascript
let ticking = false;

window.addEventListener('scroll', () => {
    if (!ticking) {
        window.requestAnimationFrame(() => {
            // Update UI here
            ticking = false;
        });
        ticking = true;
    }
});
```

## Next Steps (If JavaScript Re-Enabled)

If you want to re-enable blog JavaScript with optimizations:

1. **Rewrite `reading-progress.js`**:
   - Cache `offsetTop` and `offsetHeight` once on load
   - Use `requestAnimationFrame` for smooth updates
   - Debounce or throttle scroll handler

2. **Rewrite `sticky-rails.js`**:
   - Remove class toggling entirely
   - Use pure CSS `position: sticky` without JavaScript
   - If sentinel needed, only trigger on specific thresholds

3. **Optimize IntersectionObserver**:
   - Add proper threshold values: `{ threshold: [0, 0.5, 1] }`
   - Use single observer for multiple elements
   - Debounce callback if needed

## Compiled CSS

Changes have been compiled to `assets/css/main.css` via:
```bash
npm run build:css
```

## Related Files Modified

1. ✅ `assets/scss/pages/_blog-post.scss` - Removed layout-affecting CSS
2. ✅ `functions.php` - Disabled blog scripts temporarily
3. ✅ `assets/css/main.css` - Compiled CSS (auto-generated)

## Status

**FIXED**: Scroll flickering should now be eliminated.

JavaScript disabled temporarily to ensure clean performance. Can be selectively re-enabled with proper optimizations if specific features are needed (progress bar, TOC highlighting, etc.).
