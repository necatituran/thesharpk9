# Coding Rules

## 1. TypeScript Strict Mode

- **Rule:** All TypeScript code must adhere to `strict: true` in `tsconfig.json`.
- **Rationale:** Enables a higher level of type safety, catching common programming errors early and improving code quality and maintainability.
- **Guidelines:**
  - Explicitly define types for variables, function parameters, and return values.
  - Avoid `any` type unless absolutely necessary and with clear justification.
  - Use optional properties (`?`) or union types (`| undefined`) for potentially undefined values.
  - Leverage TypeScript's advanced features like generics and interfaces for robust type definitions.

## 2. CSS Scoping

- **Rule:** CSS styles for React Islands must be scoped to prevent global style conflicts.
- **Rationale:** Ensures that component-specific styles do not unintentionally affect other parts of the application or WordPress theme, promoting modularity and easier maintenance.
- **Guidelines:**
  - **CSS Modules (Optional):** CSS Modules can be used for React components. Name CSS files with `.module.css` or `.module.scss` extension.
  - **Current Approach (Page-Scoped & BEM):** For page-specific styles, use `assets/css/islands_patch.css` and scope styles using `body.page-id-XX` selectors. Within these scoped styles, adopt a strict BEM (Block-Element-Modifier) naming convention for classes to provide clear ownership and reduce collision risk.
  - **Utility Classes:** Use utility classes sparingly and only for truly generic, single-purpose styles (e.g., `margin-sm`, `text-center`).
  - **Avoid Global Selectors:** Do not use global element selectors (e.g., `h1`, `p`) within component-specific stylesheets unless explicitly resetting or providing base styles within a controlled environment.
  - **Vite Integration:** Ensure Vite's CSS handling is configured to support CSS Modules or other scoping mechanisms effectively.
  - **Future Consideration:** Adopting CSS Modules more broadly is allowed via a future ADR if the project's needs evolve.

## 3. General Best Practices

- **Code Formatting:** Adhere to a consistent code formatting style (e.g., Prettier, ESLint with formatting rules).
- **Linting:** Use ESLint with appropriate rules for React, TypeScript, and general JavaScript best practices.
- **Meaningful Naming:** Use descriptive names for variables, functions, and components.
- **Modularity:** Break down complex components and functions into smaller, reusable units.
- **Comments:** Write clear and concise comments for complex logic or non-obvious implementations.
- **Accessibility:** Ensure all interactive components are built with accessibility in mind (ARIA attributes, keyboard navigation).
