# Unused CSS / Style Audit

This note covers the WordPress templates (`front-page.php`, every `page-*.php`, `header.php`, `footer.php`) and all React islands registered in `react-islands/src/main.jsx`. I used `rg` searches across the PHP/JSX sources to see which selectors actually appear. Anything that never shows up in markup or island markup is listed below.

## Whole SCSS Partials That Are Not Referenced

These partials are still pulled into `assets/scss/main.scss`, but no live template or island ever uses their class names.

- `assets/scss/layout/_grid.scss` – no `l-grid*` or `u-col-*` helper found in PHP/JSX (`rg 'l-grid' -g '*.php'`, `rg 'u-col-' -g '*.php'`).
- `assets/scss/components/_services.scss` – the legacy `.services` block and its BEM children never appear (`rg 'services__'` only hits docs).
- `assets/scss/components/_team.scss` and `_team-block.scss` – no `c-team` or `team-block` usage (`rg 'c-team'`, `rg 'team-block'`).
- `assets/scss/components/_value-props.scss` – `c-value-props*` selectors unused (`rg 'c-value-props'`).
- `assets/scss/components/_why-it-works.scss` – nothing matches `why-it-works*`.
- `assets/scss/components/_why-pills.scss` – no `c-why-pills*` markup.
- `assets/scss/components/_otsd.scss` – `.otsd-section` classes never show up (`rg 'otsd-'` only finds image filenames).
- `assets/scss/components/_hero-aurora.scss` – the `HeroAurora` island is not mounted anywhere (`rg 'HeroAurora' -g '*.php'` returns nothing), so `.hero--aurora` rules are dead code.
- `assets/scss/components/_shuffle-gallery.scss` – no `shuffle-gallery*` classes in templates.

Leaving these partials in the bundle increases the CSS payload without affecting the UI.

## Unused Selectors Inside Otherwise Active Files

These selectors live inside partials that are needed elsewhere, but the specific modifiers/elements below are never called.

- `assets/scss/components/_service-cards.scss`
  - `.service-card--compact`
  - `.service-card--horizontal`
  - `.service-card--loading`
  - `.service-card__badge--new`
  - `.service-card__sr-only`
  - `.service-card__text`
  (Checked with `rg 'service-card--compact' -g '*.php'` and the equivalent JSX searches; all returned empty.)

- `assets/scss/components/_hero-layout.scss`
  - `.hero .left .hero-subtitle`
  (`rg 'hero-subtitle'` has no hits.)

- `assets/scss/components/_buttons-3d.scss`
  - `.btn--green`
  (`rg 'btn--green'` appears only in SCSS/compiled CSS.)

Removing these selectors will not change the rendered pages.

## React Islands That Never Mount

The registry still exports islands that no template instantiates (`data-component` / `data-island` search):

- `RevealOnScroll`
- `ServiceHoverVideo`
- `HealthBadge`
- `VideoHoverCard`
- `HeroAurora`

Their helper styles and scripts sit idle today. If they are not on the roadmap, you can drop them from the registry and from `@use` blocks to keep bundles lean.

## Next Steps

- Before deleting anything, take a fresh build of `assets/css/main.css` and smoke test the key pages (Home, Our Services, Caretakers, Trainers) to be sure nothing depended on the removed selectors indirectly.
- If any of the islands above are planned for future use, consider commenting out their `@use` imports for now; that keeps the code around without inflating the live bundle.

Ping me if you want deeper checks (for example, Gutenberg blocks or shortcodes that inject classes at runtime). This report only covers the static PHP/JSX sources in the repository tree.
