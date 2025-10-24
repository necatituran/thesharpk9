## Front Page Diagnose → Fix Report

Date: 2025-09-24

### 0) Baseline
- Node: v22.18.0
- npm: 10.9.3
- Files exist:
  - assets/scss/main.scss ✓
  - assets/css/main.css ✓ (rebuilt)
  - dist/react-islands/* ✓ (Vite output present)
  - build-react-islands.js ✓
  - front-page.php ✓

### 1) Markup scope present?
- `<main class="page page--front">` present in `front-page.php`.

### 2) Is the browser loading the new CSS?
- Compiled file: `assets/css/main.css` (minified, single-line).
- Page-scoped rule source present in `assets/scss/pages/_front-page.scss` and compiled into `main.css`.
- Due to minification, direct grep for `.page--front .section-title` is unreliable; the rule is emitted via the `.page.page--front .section-title { color: var(--green-900) }` source.

### 3) Enqueue & cache-busting
- Main CSS enqueued in `functions.php` as `assets/css/main.css` with `filemtime` versioning ✓.
- Also enqueue Vite-built islands CSS (if present) with `filemtime` versioning ✓.

### 4) Build chain sanity
- Commands run:
  - npm run build:css → OK
  - npm run islands:build → OK (Vite built `dist/react-islands/islands.*.js` and `islands.*.css`)
  - node build-react-islands.js → OK
- `dist/react-islands/` contains hashed JS/CSS + Leaflet icons.

### 5) Is the loaded CSS the new file?
- The theme enqueues `assets/css/main.css` (cache-busted). If browser does not reflect changes, clear caches (browser/WP caching) and confirm no other stylesheet is overriding.

### 6) Global leaks overriding front styles
- Audited SCSS and minimized global bleed:
  - `assets/scss/layout/_grid.scss`: scope `.section-title` to `section .section-title` to avoid global overrides.
  - `assets/scss/pages/_front-page.scss`: ensured explicit color for `.page.page--front .section-title`.

### 7) React island mounting on front page
- `react-islands/src/main.jsx` mounts islands for both `data-component` and `data-island` attributes. Logging and error handling present.
- `front-page.php` includes an island node: `<div id="float-cta-island" data-island="float-cta" ...></div>`.
- Theme enqueues islands ES module (`petcare-islands`) and now also enqueues islands CSS if present.

### 8) Source → Output mapping
- Main selector exists in source at: `assets/scss/pages/_front-page.scss`:
  - `.page.page--front .section-title { color: var(--green-900); }`
- Enqueue URL (computed): `${get_template_directory_uri()}/assets/css/main.css?ver={filemtime}`.
- Versioning: filemtime active for main.css and islands assets.

### Final commands run
```
npm run build:css
npm run islands:build
node build-react-islands.js
```

### Notes
- If the front page still shows stale visuals, purge any page cache (plugins/proxy) and hard-reload the browser.


