Footer rendering fixes

Changes made

- Ensured SCSS import order in `assets/scss/main.scss`: tokens → base → layout (includes `layout/footer`) → components → utilities → pages.
- Hardened footer styles in `assets/scss/layout/_footer.scss`:
  - Added `isolation: isolate` to contain pseudo-layers.
  - Ensured links inherit color and hover uses `--gold-500`.
  - Ensured `.btn` text color is dark (`var(--green-900)`) for gold pill contrast.
- Added missing tokens in `assets/scss/abstracts/_variables.scss`:
  - `--cream-50` and ensured `--gold-500`, `--green-900` are present.
- Rebuilt CSS via `npm run build:css`. Verified compiled selectors exist:
  - `.site-footer`, `.site-footer__cols`, `.footer-col`, `.footer-nav`, `.btn--primary`.
- Confirmed enqueueing in `functions.php`:
  - `assets/css/main.css` enqueued with `filemtime` for cache-busting, before other local styles.

Verification checklist

- Network shows fresh `assets/css/main.css?ver=<mtime>`.
- In DevTools, `.site-footer` has background `--green-900`, text `#fff`.
- `.btn.btn--primary` renders gold pill with dark text.
- Grid collapses to 1 column on mobile; spans apply at ≥768px.

Notes

- Background image path `assets/images/pet_care_footer.png` already correct relative to compiled CSS.
- No global `a { ... !important }` overrides found in SCSS.

