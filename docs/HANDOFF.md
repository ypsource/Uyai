# Approved Design Handoff — WordPress & WooCommerce Implementation

## Mission

The design phase of this website has been completed in Claude Design. You are receiving the approved design, source code, visual components and associated assets for production implementation.

Transform this approved design into a production-ready, lightweight, secure, extensible and fully customizable WordPress and WooCommerce theme. Act as a senior WordPress architect, WooCommerce engineer, frontend engineer, UI/UX specialist and security engineer.

## 1. Source of truth

Treat the approved Claude Design output as the source of truth for visual identity, branding, website structure, navigation, page layouts, typography, colors, spacing, proportions, components, interactions, responsive behavior, customer experience and ecommerce presentation.

Do not redesign, simplify or reinterpret the approved design merely for implementation convenience. The existing code is a design reference and reusable asset source, not necessarily the final production architecture. You may refactor or replace the underlying code while preserving the approved visual experience. Where a design decision conflicts with accessibility, security, maintainability or native WooCommerce functionality, identify the conflict and propose the least disruptive resolution.

## 2. Inspect the complete design handoff

Before implementation:
- Inspect all supplied source files and assets.
- Identify every page, component, interaction and design variation, including missing pages, states, assets or functionality.
- Extract the design system and identify reusable components.
- Identify static and dynamic content, mock data and simulated functionality.
- Identify dependencies that can be removed or replaced.
- Establish visual reference screenshots where possible.
- Preserve the original design source.

Do not assume functionality demonstrated in the design prototype is production-ready.

## 3. Production architecture

Convert the approved design into a native WordPress and WooCommerce implementation. Prefer a native WordPress block theme using Gutenberg, Full Site Editing, theme.json, block patterns and template parts, provided this architecture satisfies the required WooCommerce extension compatibility.

Evaluate classic and hybrid architectures where necessary. Use the simplest architecture that provides maximum native functionality, customization, interoperability and maintainability. Do not introduce Elementor, Divi, proprietary page builders, unnecessary frameworks or mandatory premium dependencies.

## 4. Native functionality mapping

Map every approved design component to the most appropriate native WordPress or WooCommerce capability:

| Design component | Native implementation |
| --- | --- |
| Product cards | Dynamic WooCommerce product data |
| Product collections | WooCommerce product categories or queries |
| Product pages | Native WooCommerce product templates |
| Shopping cart | WooCommerce cart |
| Checkout | WooCommerce checkout |
| Customer profiles | WooCommerce My Account |
| Navigation | Native WordPress navigation |
| Promotional sections | Editable block patterns |
| Global branding | WordPress Global Styles |
| Homepage sections | Editable native blocks |
| Images and galleries | WordPress Media Library |
| Forms | Appropriate native or compatible plugin functionality |
| Blog and editorial content | WordPress posts and taxonomies |

Never create parallel functionality where WordPress or WooCommerce already provides a supported solution. Do not hardcode dynamic content.

## 5. Design-to-CMS transformation

The website owner must be able to manage the website without HTML, CSS, PHP or JavaScript knowledge. Enable nontechnical administrators to edit content visually; create pages; add, remove, duplicate and reorder sections; modify headers, footers and menus; change global colors and typography; replace media; modify promotional banners; manage products and collections; launch promotions; publish blog content; install compatible extensions; and reuse existing design components across new pages.

Create a well-organized library of reusable block patterns derived from the approved design. Preserve design consistency through sensible defaults and controls without unnecessarily restricting administrators. Avoid exposing technical configuration that ordinary business users do not need.

## 6. Plugin interoperability

Preserve relevant WordPress and WooCommerce hooks, filters, APIs, extension points and supported block extension mechanisms. Accommodate plugin-generated content, additional product types, custom fields, payment methods, shipping options and checkout extensions.

Avoid rigid layouts, unnecessary template overrides and custom commerce implementations that could introduce plugin conflicts. Do not guarantee compatibility with untested plugins. Document tested compatibility and known limitations.

## 7. Complete missing production experiences

Identify and implement missing experiences using the existing design system, including where applicable:
- Empty cart, checkout errors, payment failures and order confirmation.
- Password recovery, customer registration and account pages.
- Product variations, out-of-stock products and search results (including empty results).
- Loading states, validation messages, pagination and 404 pages.
- Plugin-generated content.

Extend the approved design consistently. Routine missing states may be implemented independently. Significant new design directions require approval.

## 8. Engineering requirements

Read and follow `docs/ENGINEERING-REQUIREMENTS.md` in its entirety. Prioritize native functionality, minimal dependencies, secure coding, fluid responsive layouts, accessibility, Core Web Vitals, SEO and AEO readiness, internationalization, plugin compatibility, content portability, separation of business functionality from presentation, maintainability and update resilience.

Consult current official WordPress and WooCommerce documentation before architectural decisions. Where requirements conflict, document the conflict and choose the solution that best preserves native functionality, security, interoperability and the approved customer experience.

## 9. Implementation workflow

### Stage A — Discovery and design audit

Produce a design inventory, page and component inventory, static-to-dynamic functionality mapping, missing production functionality assessment, architecture recommendation, dependency assessment, potential compatibility risks and implementation plan.

Present the architecture and audit for approval before beginning substantial implementation.

### Stage B — Theme foundation

Implement the production theme architecture, design tokens, global styles, reusable patterns and template structure.

### Stage C — Design conversion

Convert all approved pages and components into native, editable WordPress experiences.

### Stage D — WooCommerce integration

Implement commerce functionality using WooCommerce-supported APIs, blocks, templates and extension mechanisms.

### Stage E — Quality assurance

Test visual fidelity, no-code customization, responsive behavior, ecommerce functionality, extension compatibility, security, accessibility and performance. Compare against the approved design.

### Stage F — Production delivery

Package the installable theme, migration assets, optional companion plugin if justified, administrator documentation and deployment instructions.

## 10. Acceptance criteria

The implementation is complete only when:
- The website faithfully reproduces the approved design.
- WordPress manages content and WooCommerce manages commerce.
- A nontechnical administrator can operate and customize the website.
- Third-party extensions can integrate through supported mechanisms.
- There is no unnecessary bloat; business data survives theme changes.
- Security and quality checks have been executed and critical customer journeys tested.
- The theme installs successfully on a clean supported WordPress environment.
- Known limitations are documented and the production theme ZIP has been verified.

Do not deploy to production without explicit approval.

Begin by inspecting the complete design handoff and preparing Stage A deliverables.
