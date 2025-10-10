# Petcare WP Theme

This repository contains the WordPress theme for the Petcare website.

## CSS Pruning Workflow

This project includes a semi-automated workflow for identifying and removing unused CSS classes from SCSS files under `assets/scss/**`.

### Overview

The process uses a CSS usage report to generate a prune plan, which can then be applied in two stages: `mark` and `delete`. A safelist ensures that dynamically generated or critical classes are never removed. Before any file is modified, a backup copy with a `.bak` extension is created.

### Commands & Workflow

Run these commands from the theme root in the specified order:

1.  **Generate Prune Plan**

    Creates `prune-plan.json` and `prune-plan.md` by comparing the usage report against the safelist.

    ```bash
    node tools/make-prune-plan.js --report css-usage-report.md --safelist tools/safelist.json
    ```

2.  **Mark Unused Classes**

    Adds a `/* UNUSED */` comment above selectors identified in the plan. This is a non-destructive step for verification.

    ```bash
    node tools/apply-prune-plan.js --plan prune-plan.json --mode mark
    ```

3.  **Rebuild & Verify**

    Compile the SCSS to CSS and manually review the application, paying close attention to the Hero section, badges, stats, and any `noscript` fallbacks.

    ```bash
    npx sass assets/scss/main.scss assets/css/main.css --no-source-map
    ```

4.  **Delete Marked Classes**

    After verification, this command removes the simple `.class { ... }` blocks that were previously marked. It will skip complex or nested selectors.

    ```bash
    node tools/apply-prune-plan.js --plan prune-plan.json --mode delete
    ```

5.  **Final Rebuild**

    Recompile the SCSS one last time.

    ```bash
    npx sass assets/scss/main.scss assets/css/main.css --no-source-map
    ```

### Safelist

The safelist at `tools/safelist.json` prevents specific classes from being pruned. It contains two lists:

- `exact`: An array of exact class names to keep (e.g., `"hero"`).
- `prefixes`: An array of prefixes to keep (e.g., `"u-"`, `"theme-"`).
