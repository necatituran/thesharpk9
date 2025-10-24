# Project Plan: WordPress Theme with React Islands and Vite

## 1. Overall Project Milestones

### Phase 1: Core Setup & Documentation (Current)

- [x] Initialize project scaffolding (directories, basic files).
- [x] Draft core documentation (Cheatsheet, Tech Spec, Plan, Project Context).
- [x] Establish coding and documentation rules.
- [x] Set up ADR process.

### Phase 2: React Islands Development - Core Components

- [x] Implement Hero section as a React Island.
- [ ] Implement Services Grid as a React Island.
- [ ] Implement Interactive Map as a React Island.
- [ ] Implement FAQ Accordion as a React Island.

### Phase 3: WordPress Integration & Theming

- [ ] Integrate React Islands into WordPress templates.
- [ ] Develop WordPress theme structure and styling.
- [ ] Implement dynamic data passing from WordPress to React Islands.

### Phase 4: Optimization & Deployment

- [ ] Performance optimization for React Islands and WordPress.
- [ ] Accessibility (A11y) review and improvements.
- [ ] Cross-browser compatibility testing.
- [ ] Final deployment strategy and documentation.

## 2. Component-Specific Milestones

### 2.1. Hero Section (React Island)

- **Goal:** Create a dynamic and engaging hero section with interactive elements.
- **Milestones:**
  - [ ] Design Hero component UI/UX.
  - [ ] Develop static Hero React component.
  - [ ] Implement dynamic content (e.g., text, images, video) via props from WordPress.
  - [ ] Add interactive elements (e.g., call-to-action buttons, animations).
  - [ ] Integrate into WordPress `front-page.php` or similar.
- **Acceptance Criteria:**
  - Background video via `videoSrc` with cover + overlay
  - Visible aurora CSS effect
  - Edge-to-edge CTA footer inside card
  - A11y: heading order, focusable CTA, aria-labels
  - Mount via data-island="HeroAurora" and parseProps for `videoSrc`

### 2.2. Services Grid (React Island)

- **Goal:** Display services in an appealing, interactive grid layout.
- **Milestones:**
  - [ ] Design Services Grid component UI/UX.
  - [ ] Develop static Services Grid React component.
  - [ ] Implement dynamic service data (title, description, icon) from WordPress.
  - [ ] Add hover effects or other interactive features.
  - [ ] Integrate into WordPress `page-our-services.php` or similar.

### 2.3. Interactive Map (React Island)

- **Goal:** Provide an interactive map displaying service areas or locations.
- **Milestones:**
  - [ ] Design Map component UI/UX.
  - [ ] Research and select mapping library (e.g., Leaflet, Google Maps API).
  - [ ] Develop static Map React component with basic display.
  - [ ] Implement dynamic location data (coordinates, markers) from WordPress.
  - [ ] Add interactive features (e.g., zoom, pan, popups).
  - [ ] Integrate into relevant WordPress page.

### 2.4. FAQ Accordion (React Island)

- **Goal:** Create an accessible and user-friendly FAQ section.
- **Milestones:**
  - [ ] Design FAQ Accordion component UI/UX.
  - [ ] Develop static FAQ Accordion React component.
  - [ ] Implement dynamic FAQ data (questions, answers) from WordPress.
  - [ ] Ensure accessibility standards (ARIA attributes, keyboard navigation).
  - [ ] Integrate into relevant WordPress page.
