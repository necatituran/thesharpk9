# Project Progress

## 2025-09-25: Hero Aurora React Island Implementation

- Implemented `HeroAurora.tsx` with optional background video, aurora CSS effects, and an accessible edge-to-edge CTA footer.
- Synchronized `PLAN.md`, `coding_rules.md`, and `TECH_SPEC.md` with current project conventions.
- Reconciled `PROJECT_CHEATSHEET.md` for portability and consistency.
- Guardrails + ignores active.
- Synchronized `PLAN.md` and `coding_rules.md` to reflect current project reality.
- Implemented Services Grid Island with responsive layout, hover-to-video, and accessibility.

- Implemented Services Grid Island with responsive layout, hover-to-video, and accessibility.

- Fixed Our Services hero visuals by defining scoped styles for FloatingImage component.

- Fixed Our Services hero layout width for desktop and mobile.

- Stabilized rotating words in hero to prevent layout shift.

- Scaffolding of IconBurst, Counters, StepperActive, CoverageMap, TestimonialCarousel, and FAQAccordion React Islands completed.

- Introduced agent safety guard rule to prevent unintended component replacements.

- Restored StepperActive (IO-based) as a React Island and used it across pages.

- Upgraded IconBurst, Counters, TestimonialCarousel, FAQAccordion, and CoverageMap islands to be functional.

- Added a CSS purge step to the Vite build process to prepare for bundle size reduction.

- Unified Process section: top card-based block only, scroll-driven via StepperActive; removed duplicate horizontal stepper.

- “Unified Process section: removed duplicate horizontal stepper; StepperActive now drives the card-based Process with scroll; progress bar updates on scroll.”

- Enforced `poster` and `preload="none"` for videos, and added `loading="lazy"` to images to improve loading performance.
- Added `prefers-reduced-motion` fallbacks to CSS for animations to enhance accessibility.

- Migrated front-page styles (Hero, Process, Why, Testimonials, FAQ) from `islands_patch.css` to new SCSS partials.

- Consolidated SCSS partials, removing duplicates and enforcing a clear separation between `sections` and `components`.
