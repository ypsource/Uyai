# Project Instructions

## Objective

Convert the approved Claude Design output into a production-ready, native WordPress and WooCommerce website.

## Mandatory project references

Before implementation read `docs/HANDOFF.md`, `docs/ENGINEERING-REQUIREMENTS.md`, and, once created, `docs/ARCHITECTURE.md` and `docs/IMPLEMENTATION-PLAN.md`.

Use `design-reference/` as the approved visual source of truth. If the Claude Design handoff has already placed source files elsewhere, locate and inventory them without destructively relocating or modifying the original source. Record their location in the audit.

## Non-negotiable principles

- Preserve the approved design. Native before custom; configuration before code.
- Provide no-code customization for business users.
- Minimize dependencies and preserve WordPress/WooCommerce extensibility.
- Never modify WordPress or WooCommerce core, hardcode editable content/commerce data or introduce proprietary builder lock-in.
- Separate presentation from persistent business functionality; preserve user content during updates.
- Follow current official development and security standards. Never expose or commit credentials.
- Test before claiming completion. Do not modify original reference files or deploy to production without approval.

## Development workflow

Maintain an implementation plan, architecture decision log, test record and changelog. Use incremental implementation and logical Git commits. Resolve routine decisions independently.

Begin with Stage A in `docs/HANDOFF.md`. Present the audit, compatibility assessment and architecture recommendation for approval before substantial implementation. Also obtain approval before fundamental architecture changes, significant design departures, paid dependencies, destructive operations or production deployment.

Consider design fidelity, no-code usability, interoperability, performance, security and maintenance for every decision. Visual reproduction alone is not completion.
