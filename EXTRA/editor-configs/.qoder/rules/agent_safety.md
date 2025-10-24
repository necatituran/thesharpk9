---
trigger: always_on
alwaysApply: true
---
# Agent Safety Rules

- Do not replace existing non-trivial components (≥ 20 LOC or with DOM APIs like IntersectionObserver) with placeholders.
- When scaffolding, only create new files if they do not exist; otherwise, augment in place.
- If a file already implements behavior (e.g., scroll/observer), preserve it and refactor safely.
