# Architectural Decisions Log

## 2025-09-25: Project Scaffolding and Core Documentation

- **Decision:** Initialize project with WordPress theme, React Islands, and Vite.
- **Rationale:** To leverage modern frontend development practices for improved performance, maintainability, and developer experience while retaining WordPress for content management.
- **Related Documents:**
  - [PROJECT_CHEATSHEET.md](PROJECT_CHEATSHEET.md)
  - [TECH_SPEC.md](TECH_SPEC.md)
  - [PLAN.md](PLAN.md)
  - [projectContext.md](../../memory/projectContext.md)
  - [coding_rules.md](../../rules/coding_rules.md)
  - [doc_rules.md](../../rules/doc_rules.md)
  - [crud_rules.md](../../rules/crud_rules.md)
  - [ADR-0001-template.md](ADR/ADR-0001-template.md)

## 2025-09-25: Hero Aurora React Island Implementation

- **Decision:** Implemented the Hero Aurora React Island with video background, pure CSS aurora effect, and an accessible CTA footer.
- **Related Documents:**
  - [HeroAurora.tsx](../../react-islands/hero/HeroAurora.tsx)
  - [islands_patch.css](../../assets/css/islands_patch.css)
  - [progress.md](../../memory/progress.md)

## 2025-09-25: Synchronized Plan, Rules, and Tech Spec

- **Decision:** Updated documentation to reflect current project conventions and the completion of the Hero Aurora React Island.

## 2025-09-25: Project Cheatsheet Synchronization

- **Decision:** Reconciled `PROJECT_CHEATSHEET.md` with actual project conventions, making it portable and consistent.

## 2025-09-25: Enabled Refined Flash Guardrails and Ignore Patterns

- **Decision:** Documented and enabled refined rate limits, concurrency rules, and file read/write ignore patterns for Gemini 2.5 Flash.

## 2025-09-25: Synchronized PLAN.md and coding_rules.md

- **Decision:** Updated `PLAN.md` to mark Hero Island as complete with acceptance criteria, and `coding_rules.md` to clarify CSS Modules and BEM usage.

## 2025-09-25: Services Grid Island Implementation

- **Decision:** Implemented the Services Grid React Island with responsive 12-column layout, hover-to-video functionality, and accessibility features.

## 2025-09-25: Services Grid React Island Implementation

- **Decision:** Implemented the Services Grid React Island with responsive 12-column layout, hover-to-video functionality, and accessibility features.

## 2025-09-25: Scoped Hero Image Styles for Our Services Page

- **Decision:** Defined scoped CSS for the FloatingImage component (`.dog-wrap`, `.dog-frame`, `.floating-image`) within `assets/css/islands_patch.css`, ensuring proper visual presentation and responsiveness on the "Our Services" page.

## 2025-09-25: Hero Layout Width Fix for Our Services Page

- **Decision:** Implemented a responsive 2-column grid layout for the hero section on the "Our Services" page, ensuring the image is wide enough and stable on desktop while maintaining mobile responsiveness.

## 2025-09-25: Stabilized Rotating Words in Hero

- **Decision:** Implemented CSS to prevent layout shift in the hero's rotating words by wrapping them in a fixed-height inline block and using opacity/translate animations, with a `prefers-reduced-motion` guard.

## 2025-09-25: Scaffolding of Our Services Page React Islands

- **Decision:** Created skeleton React components and minimal scoped CSS for IconBurst, Counters, StepperActive, CoverageMap, TestimonialCarousel, and FAQAccordion, and updated `main.jsx` imports.

## 2025-09-25: Agent Safety Guard Rule Introduced

- **Decision:** Introduced `rules/agent_safety.md` to prevent replacing non-trivial components with placeholders and to ensure safe refactoring practices.

- Restored StepperActive (IO-based) as a React Island.

## 2025-09-26: Minimal Feature Upgrades for React Islands

- **Decision:** Upgraded IconBurst, Counters, TestimonialCarousel, FAQAccordion, and CoverageMap islands from placeholders to minimal functional versions.
- **Rationale:** To provide core functionality for the "Our Services" page, keeping the implementations lightweight and scoped to avoid global side effects.

## 2025-09-26: CSS Purging and Minification

- **Decision:** Added `vite-plugin-purgecss` to the Vite build pipeline to remove unused CSS.
- **Rationale:** To reduce the final CSS bundle size by scanning theme files and React components and removing unused styles.

## 2025-09-26: Unified Process Section Refactor

- **Decision:** Unified the Process section by making the top card-based block the single source of truth, driving it with a scroll-aware `StepperActive` component, and removing the redundant horizontal stepper.
- **Rationale:** To eliminate duplicate content, improve maintainability, and create a more interactive, scroll-driven user experience.

- “Unified Process section: removed duplicate horizontal stepper; StepperActive now drives the card-based Process with scroll; progress bar updates on scroll.”

## 2025-09-26: Media Islands Performance and Accessibility

- **Decision:** Enforced `poster` and `preload="none"` for videos, and added `loading="lazy"` to images across the theme and React components to improve loading performance.
- **Rationale:** To reduce initial page load times and defer the loading of offscreen media assets.
- **Decision:** Added `prefers-reduced-motion` fallbacks to CSS for animations to enhance accessibility.
- **Rationale:** To provide a better experience for users who are sensitive to motion.

## 2025-09-26: Front-Page Styles Migration to SCSS

- **Decision:** Migrated ad-hoc styles for front-page sections (Hero, Process, Why, Testimonials, FAQ) from `assets/css/islands_patch.css` into dedicated SCSS partials under `assets/scss/sections/`.
- **Rationale:** To improve modularity, maintainability, and scalability of the theme's stylesheet by organizing styles into a proper BEM/section-based SCSS structure. This reduces reliance on a temporary patch file and prepares for future migrations.

## 2025-09-26: Hero Section Polish

- **Decision:** Polished the hero section by adding a layered gradient mesh and a subtle micro-parallax effect on the headline and CTAs.
- **Rationale:** To enhance the visual appeal of the hero section without altering the existing markup or media assets, ensuring a modern and engaging user experience. The parallax effect is disabled for users who prefer reduced motion.

## 2025-09-26: SCSS Consolidation and Refactor

- **Decision:** Consolidated SCSS partials by removing duplicate files from `assets/scss/components` and enforcing a clear separation between `sections` and `components`.
- **Rationale:** To improve maintainability, reduce redundancy, and ensure a single source of truth for all styles. This simplifies the import structure in `main.scss` and prevents future conflicts.
