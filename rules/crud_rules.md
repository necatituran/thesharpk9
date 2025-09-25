# CRUD Rules (Architectural Decision Records - ADR)

## 1. Purpose of ADRs

- **Rule:** All significant architectural and design decisions must be documented as Architectural Decision Records (ADRs).
- **Rationale:** ADRs provide a historical log of decisions, their context, alternatives considered, and consequences. This helps new team members understand the system's evolution, prevents revisiting old decisions, and ensures consistency.

## 2. When to Write an ADR

- **Rule:** An ADR should be written for any decision that:
  - Has a significant impact on the system's architecture or design.
  - Involves a trade-off between different approaches.
  - Is not easily reversible.
  - Affects multiple components or teams.
  - Requires a clear rationale for future reference.
- **Examples:**
  - Choosing a new library or framework.
  - Deciding on a data storage mechanism.
  - Defining a new API contract.
  - Changing a core architectural pattern.

## 3. ADR Process

1. **Propose:** A team member identifies a significant decision point and proposes an ADR.
2. **Discuss:** The proposed ADR is discussed with relevant stakeholders (team members, architects).
3. **Decide:** A decision is made, and the ADR is updated to reflect the chosen solution and its rationale.
4. **Record:** The ADR is formally recorded in the `docs/ADR` directory.
5. **Communicate:** The decision is communicated to all affected parties.

## 4. ADR Template (`ADR-0001-template.md`)

- **Rule:** All ADRs must follow the standard template located at `docs/ADR/ADR-0001-template.md`.
- **Template Structure:**
  - **Title:** A concise, descriptive title.
  - **Status:** Proposed, Accepted, Superseded, Deprecated.
  - **Context:** The forces and background leading to the decision. What problem are we trying to solve?
  - **Decision:** The chosen solution or approach.
  - **Alternatives Considered:** Other options that were evaluated and why they were rejected.
  - **Consequences:** The positive and negative impacts of the decision.
  - **Date:** Date of decision.
  - **Authors:** Who made the decision.

## 5. Naming Convention

- **Rule:** ADR files must follow the naming convention `ADR-XXXX-short-description.md`, where `XXXX` is a sequential four-digit number.
- **Example:** `ADR-0001-choose-react-for-islands.md`

## 6. `DECISIONS.md` Integration

- **Rule:** `docs/DECISIONS.md` must be updated to include a high-level summary and a link to each new ADR.
- **Rationale:** Provides a central, easily browsable index of all architectural decisions.
