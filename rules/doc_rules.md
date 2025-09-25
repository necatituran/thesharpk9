# Documentation Rules

## 1. General Principles

- **Clarity and Conciseness:** Documentation should be clear, easy to understand, and to the point. Avoid jargon where simpler terms suffice.
- **Accuracy:** Ensure all documentation is accurate and up-to-date with the current codebase and project state.
- **Consistency:** Maintain a consistent style, tone, and formatting across all documentation.
- **Audience:** Consider the target audience (developers, project managers, end-users) when writing documentation and tailor the content accordingly.

## 2. Markdown Usage

- **Standard Markdown:** All documentation files should be written in GitHub Flavored Markdown (GFM).
- **Headings:** Use appropriate heading levels (`#`, `##`, `###`, etc.) to structure content logically.
- **Code Blocks:** Use fenced code blocks with language identifiers for all code examples.
  ````markdown
  ```javascript
  // Example code
  console.log("Hello, world!");
  ```
  ````
  ```

  ```
- **Links:** Use relative links for internal project files and absolute links for external resources.
- **Lists:** Use ordered or unordered lists for readability.

## 3. Specific Document Types

### 3.1. `PROJECT_CHEATSHEET.md`

- **Purpose:** Quick reference for project setup, common commands, and key information.
- **Content:**
  - Project overview.
  - Installation and setup instructions.
  - Development workflow (starting servers, building).
  - Deployment steps.
  - Frequently used commands.

### 3.2. `TECH_SPEC.md`

- **Purpose:** Detailed technical overview of the project's architecture and key technical decisions.
- **Content:**
  - Overall architecture (e.g., WordPress, React Islands, Vite integration).
  - Data flow between different parts of the system.
  - Key technical concepts (e.g., React Islands mount strategy).
  - Diagrams (e.g., Mermaid) for complex flows.

### 3.3. `PLAN.md`

- **Purpose:** High-level project plan and milestones.
- **Content:**
  - Overall project phases and their goals.
  - Component-specific milestones with clear deliverables.
  - Dependencies between tasks.

### 3.4. `projectContext.md`

- **Purpose:** Document the business goals and non-goals of the project.
- **Content:**
  - Clear articulation of what the project aims to achieve from a business perspective.
  - Explicitly state what the project will _not_ do to manage expectations and scope.

### 3.5. `DECISIONS.md` and ADRs

- **Purpose:** Record significant architectural and design decisions.
- **Content:**
  - `DECISIONS.md`: A high-level log of key decisions with links to detailed ADRs.
  - ADRs (`ADR-XXXX-title.md`): Follow a structured template (see `ADR-0001-template.md`) to document individual architectural decisions, including context, decision, and consequences.

## 4. Code Comments

- **Purpose:** Explain _why_ certain code exists or _how_ complex logic works, rather than _what_ it does (which should be clear from the code itself).
- **Guidelines:**
  - Comment on non-obvious code.
  - Explain design choices or workarounds.
  - Document public APIs (functions, components, props).
  - Keep comments up-to-date with code changes.
