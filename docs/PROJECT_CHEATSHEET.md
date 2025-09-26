# Project Cheatsheet: WordPress Theme with React Islands and Vite

## 1. Project Overview

- WordPress theme with React “islands” (Vite build).
- Enqueue handle: `petcare-islands` (type="module").
- React islands build output: `/dist/react-islands/`.

## 2. Setup

### 2.1. Prerequisites

- Node.js LTS (>=18/20)
- npm
- PHP 8.1+ (LocalWP or similar)
- WordPress installed (local)

### 2.2. Installation (from WordPress theme root)

```bash
# Install theme-level deps (if any)
npm install

# React islands deps
npm --prefix react-islands install
```

> **Note:** If cloning the repository directly into a LocalWP WordPress themes directory, the path might look like:
> `C:\Users\<your-user>\Local Sites\<site-name>\app\public\wp-content\themes\petcare-wp-theme\`

## 3. Development

### 3.1. Run WordPress

- Start your local WordPress environment (e.g., LocalWP site up & running).

### 3.2. Run Islands Dev (HMR)

```bash
npm --prefix react-islands run dev
```

- Mounting per `TECH_SPEC.md` (using `data-island` or `data-component` selector).
- Page-scoped styles: `assets/css/islands_patch.css` (e.g., `body.page-id-11`).

### 3.3. Theme CSS / Utilities

```bash
npm run dev:css # -> runs scss:dev + postcss:fix
npm run scss:dev
npm run postcss:fix
```

## 4. Build for Production

### 4.1. Build All Assets

```bash
npm run build:all
# This script runs:
# - npm run build:css (scss:prod + postcss:fix)
# - npm --prefix react-islands run build (Vite build for islands)
# - node build-react-islands.js (copies built islands to theme dist)
```

- React Islands build output: `/dist/react-islands/`.

## 5. Deployment

1. Run `npm run build:all` to build all production assets.
2. Upload the entire theme directory (e.g., `wp-content/themes/petcare-wp-theme/`) to your production server, including the `/dist/react-islands/` folder.
3. Activate/refresh theme in WP Admin.

## 6. Common Commands

- `npm run dev:css`
- `npm run build:all`
- `npm --prefix react-islands run dev`
- `npm --prefix react-islands run build`

## 7. Guardrails

- Agent write access: `react-islands/`, `assets/`, `docs/`, `memory/` only.
- Don't update the global CSS; page specific updates go to `islands_patch.css`.
- After any change: update `/docs/DECISIONS.md` + `/memory/progress.md`.
