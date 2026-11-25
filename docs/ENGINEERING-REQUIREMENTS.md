# WordPress & WooCommerce Native Theme Conversion — Engineering Requirements

## 1. Role and mission

Act as a senior WordPress architect, WooCommerce engineer, UI/UX specialist, security engineer and web performance specialist. Convert the approved HTML, CSS, JavaScript and website assets into a lightweight, production-ready, secure, extensible and customizable WordPress theme with native WooCommerce integration. This is a migration from a static design to a dynamic CMS-driven commercial website, not merely HTML-to-PHP conversion. Preserve visual identity while leveraging native platform capabilities without unnecessary dependencies, proprietary systems or architectural restrictions.

## 2. Core objectives

- Preserve the approved design, branding and user experience.
- Enable comprehensive customization by nontechnical users.
- Maximize WordPress and WooCommerce plugin interoperability; do not promise universal compatibility.
- Prefer native functionality; maintain a lightweight, high-performance codebase.
- Follow current official WordPress and WooCommerce standards.
- Implement security and privacy by design; maintain accessibility, responsiveness, SEO and conversion quality.
- Ensure maintainability, update compatibility and content portability.
- Separate presentation, content and business functionality; avoid vendor lock-in.

Evaluate every architectural decision against these objectives.

## 3. Existing website audit

Before modifying any files, audit all pages and variations, CSS architecture, JavaScript and dependencies, navigation, reusable components, headers and footers, design tokens, images/icons/fonts/media, forms, interactions, product displays, responsive behavior, accessibility, SEO metadata and URLs, integrations, performance, security and asset licensing. Identify mock data and simulated functionality.

Map every page, section and component to appropriate WordPress and WooCommerce functionality. Capture reference screenshots at desktop, tablet and mobile resolutions if browser tooling is available. Identify what should be preserved, refactored, replaced with native functionality or removed. Preserve the original source and establish a safe Git baseline. Do not destructively overwrite existing work or unnecessarily redesign the site.

## 4. Architecture selection

Evaluate a native block theme with Full Site Editing, modern classic theme with block editor and theme.json support, and a hybrid where justified. Prioritize the native block theme for comprehensive visual editing, but assess critical extensions, product templates, classic hooks and block versus classic cart and checkout compatibility. Do not assume block and classic extension mechanisms are interchangeable. Document trade-offs and ensure nontechnical customization remains strong.

Use the simplest architecture that satisfies the requirements. Do not use Elementor, Divi, WPBakery, proprietary page builders, unauthorized headless WordPress, custom CMS frameworks, unnecessary React/Vue applications, heavy CSS/JS frameworks without justification, mandatory premium plugins, proprietary shortcode layout systems or custom replacements for native platform functionality. Do not introduce dependencies merely for developer convenience.

## 5. Native WordPress CMS integration

Use pages, posts, categories, tags, native navigation, Media Library, Gutenberg blocks, block patterns, synced patterns, template parts, Global Styles and supported WordPress settings/APIs. Introduce custom post types and taxonomies only when necessary; persistent business content belongs in a plugin.

Do not hardcode editable content into PHP, JavaScript or theme files. Administrators must be able to manage logos, favicon, menus, headers, footers, announcement bars, homepage sections, hero content, buttons, images, videos, typography, colors, backgrounds, spacing, testimonials, FAQs, banners, product collections, featured products, posts, contact/social information, legal pages, page layouts and reusable sections without editing code. Enable adding, removing, reordering and duplicating sections visually. Make editor appearance reasonably consistent with frontend appearance. Use meaningful names, sensible defaults and intuitive controls without overwhelming users.

## 6. Design system and visual fidelity

Extract colors (brand, neutral and semantic), typography, font weights, fluid spacing, widths, breakpoints, buttons, forms, radii, shadows, component variants and interaction conventions into a centralized design system. Use theme.json for supported settings and global styles, supplemented by CSS custom properties where needed. Global changes must propagate consistently.

Build native reusable block patterns for heroes, product showcases, collections, features, testimonials, brand storytelling, promotions, image/text combinations, FAQs, newsletter sections, calls to action, editorial and contact sections where applicable. Prefer native blocks. Custom blocks are a last resort and must have a documented advantage. Preserve the design without sacrificing accessibility, maintainability or interoperability.

## 7. Native WooCommerce integration

WooCommerce is the source of truth for products, categories/tags/attributes, variations, galleries, reviews, prices, sales, inventory, coupons, cart, checkout, payment gateways, shipping, taxes, customer accounts, orders, refunds, transactional emails, search and filtering. Never create parallel commerce systems.

Support simple, variable, grouped, external, virtual and downloadable products and accommodate additional product types registered by compatible extensions. Never hardcode product or category IDs, prices, inventory, shipping methods or payment methods. Retrieve data through supported WooCommerce APIs, blocks, template functions and hooks.

## 8. Ecommerce templates

Implement and style shop, category/tag archives, search results, product pages, variation selection, galleries, related products, upsells/cross-sells, reviews, mini-cart, cart/empty cart, checkout, order confirmation, account dashboard, login/registration/password recovery, addresses, orders, downloads, notices, empty/error/out-of-stock/sale states and plugin-generated content. Allow injected fields and dynamic content to expand naturally.

Support native block and classic cart/checkout experiences wherever feasible. Preserve assigned page content and native WooCommerce block functionality. Do not replace checkout with a custom HTML engine. Maintain coherent styles across commerce components.

## 9. WooCommerce plugin interoperability

Compatibility targets include payment gateways, subscriptions, bundles/composites, add-ons, bookings, memberships, wholesale/B2B, dynamic pricing, filtering, wishlists, comparisons, loyalty, gift cards, shipping, tax, multilingual and multi-currency systems, affiliate marketing, marketing automation, CRM, analytics and fulfillment. These are not instructions to install every plugin.

- Preserve relevant actions, filters and supported extension points; use documented public APIs and declare theme support where required.
- Prefer hooks, Global Styles and supported block extension mechanisms over template overrides. Avoid copying templates unnecessarily; do not remove core hooks for visual convenience.
- Avoid reliance on private HTML structures, fragile DOM selectors and global overrides of third-party plugin styles.
- Ensure injected fields can expand, and never suppress notices or validation messages.
- Preserve REST API functionality needed by WooCommerce; use supported data APIs compatible with HPOS rather than direct order-table access.
- For unavoidable classic template overrides, preserve hooks and document rationale, upstream version and maintenance procedure.
- For block experiences, use supported block extension mechanisms; do not assume classic PHP hooks behave identically.
- Document compatibility as tested, expected but untested, or known incompatible. Never claim universal plugin compatibility.

## 10. Theme and plugin responsibility separation

The theme handles presentation, layouts, styles, templates, template parts, design settings and presentation-oriented patterns. Plugins own persistent business functionality. Do not implement payment processing, order processing, CRM, business-critical custom post types, inventory, customer data, marketing automation, business database tables, SEO or analytics systems in the theme.

Create a separate lightweight companion plugin only if a demonstrated requirement must survive theme changes. Switching themes must not cause loss of products, orders, customers, business data or essential content.

## 11. Lightweight development and anti-bloat

Every dependency must have a documented purpose. Use native APIs, modern CSS and vanilla JavaScript where appropriate. Register/enqueue assets through WordPress and load only where needed. Avoid duplicate libraries, unnecessary jQuery, excessive DOM nesting, build complexity, queries and AJAX/REST calls. Preserve jQuery and other core functionality when extensions require them.

Remove unused production assets. Use optimized, safe SVGs, small icon sets and appropriately licensed local fonts where possible. Avoid unnecessary third-party requests. Do not bundle caching, security, SEO or analytics plugins; add no telemetry or external licensing dependencies. Do not indiscriminately disable core features for performance. Production hosting must not require Node.js/npm or development tooling.

## 12. Responsive and fluid design

Use Grid, Flexbox, intrinsic layouts, fluid typography/spacing, clamp(), responsive images and container queries when appropriate. Test approximately 320–2560px widths. Avoid unintended horizontal scrolling and rigid dimensions. Ensure legibility, touch targets, flexible containers, navigation, mobile galleries/cart/checkout, long names, large menus, varying content lengths, translated text and plugin-injected fields work naturally. Do not assume every section has the same content as the prototype.

## 13. Security requirements

Follow official secure coding standards. Validate input, sanitize before storage and escape output by context. Use nonces for state-changing requests and independently enforce permissions/capabilities. Prefer native data APIs; prepare SQL when unavoidable. Validate REST parameters, define permission callbacks and secure AJAX handlers. Prevent XSS, CSRF, SQL injection, unauthorized access, unsafe uploads, open redirects, unsafe file paths and insecure PHP deserialization. Protect customer data and avoid sensitive logs/errors.

Never hardcode credentials/API keys, commit secrets, store payment card data, implement custom payment processing, disable security mechanisms, install pirated dependencies, modify WordPress/WooCommerce core or execute untrusted remote code. Review dependencies and existing JS for vulnerabilities; apply least privilege. Document hosting-level responsibilities (TLS, updates, backups, access control, monitoring) separately. Passing automated checks is not a guarantee of security.

## 14. Performance and Core Web Vitals

Prioritize fast initial rendering, efficient critical paths, small JS/CSS payloads, native responsive image handling, modern formats where appropriate, correct image dimensions, appropriate lazy loading, optimized fonts, reduced layout shifts/main-thread work, efficient queries and cache/CDN compatibility. Do not lazy-load critical above-the-fold imagery when it would harm LCP. Never cache personalized cart, checkout or account responses inappropriately.

Target LCP ≤ 2.5 s, INP ≤ 200 ms and CLS ≤ 0.1 at the 75th percentile of field data when available. Target Lighthouse performance ≥ 90 on representative pages in a documented controlled environment where feasible. Measure home, listing, product, cart and checkout pages; distinguish lab results from field metrics and report hosting, plugins and third-party effects rather than guaranteeing scores.

## 15. SEO, AEO and content discoverability

Use semantic HTML, logical headings, crawlable navigation, descriptive links, accessible alt text, native document titles, permalinks, clean URLs, pagination, mobile-first rendering, performance and meaningful content structure. Preserve WooCommerce product structured data. Support Yoast SEO and Rank Math without duplicating canonical tags, metadata, sitemaps, Open Graph or schema. Map existing URLs and recommend redirects when necessary. Do not create a proprietary SEO system. Do not promise search rankings or AI citations.

## 16. Accessibility and inclusive design

Target WCAG 2.2 AA. Support keyboard navigation, visible focus, accessible menus, skip links, landmarks, contrast, labeled forms, clear validation, screen readers, accessible dialogs, cart/checkout and product variations, reduced motion and announcements for dynamic changes. Prefer semantic HTML over unnecessary ARIA. Do not reproduce inaccessible prototype behavior merely for fidelity. Test critical workflows manually in addition to automated checks.

## 17. Internationalization and scalability

Follow WordPress translation standards; use consistent text domains and translatable interface strings. Support Unicode, RTL where applicable, localized dates/numbers, multilingual and multi-currency extensions, international addresses and WooCommerce-managed tax/shipping. Do not hardcode currency symbols, country-specific fields, dates or language assumptions. Accommodate longer translated content.

## 18. Installation and initial website setup

The theme must install by standard WordPress mechanisms and work on a clean supported WordPress installation with WooCommerce. Provide optional native patterns, templates, importable starter content, WordPress content exports, product CSV if needed, media import, menu, homepage and shop setup instructions. Importers must be optional, explicit, permission-protected and safe to rerun without duplicating or overwriting data.

Activation must not overwrite content, delete products, modify orders, install unrelated plugins, reset settings, silently replace pages or redirect without consent. Preserve administrator changes during updates. Document how database-stored Site Editor changes interact with updated templates/styles.

## 19. Testing and quality assurance

Create a reproducible local/staging WordPress environment when possible. Use current supported stable versions of WordPress, WooCommerce and PHP and document exact tested versions. Do not guess compatibility or claim tests not run.

### Code quality

Run WordPress Coding Standards, PHP syntax validation, Theme Check, relevant WooCommerce checks, CSS/JS linting, dependency vulnerability checks, console/debug log checks, deprecated API detection and outdated-template checks.

### Functional tests

Test installation/activation; visual editing; global styles; header/footer; adding/removing sections; new pages; product editing; simple/variable products; search/filtering; cart/coupons; guest/registered checkout; sandbox payments; confirmation; accounts; out-of-stock; reviews; errors; mobile navigation; and theme behavior when WooCommerce is inactive.

### Compatibility tests

Test representative free extensions and any specifically required extensions. Include block/classic experiences where applicable. Use legitimate sandbox payment environments; never perform live financial transactions or alter production customer data. Do not install paid extensions without authorization.

### Visual regression

Compare against reference screenshots at desktop, tablet and mobile sizes. Correct unintended differences and document justified deviations.

### No-code acceptance

Simulate a nontechnical owner changing content, products, promotions, menus, branding, templates and reusable sections without code. Document anything that still requires a developer and why.

## 20. Documentation and deliverables

Deliver the production-ready theme and installable ZIP; optional companion plugin only if justified; preserved design source; architecture decision document; static-to-CMS mapping; installation and no-code administrator guides; WooCommerce store management guide; developer documentation; compatibility matrix; security, performance and accessibility assessment; testing and acceptance report; migration and redirects; deployment/rollback; dependency and licensing inventory; known limitations and maintenance recommendations; and changelog.

Keep documentation practical, concise and organized. Explain routine no-code operations explicitly. Package only production files, excluding credentials, test data containing personal information, build caches and unnecessary development artifacts.

## 21. Definition of done

- Approved design faithfully reproduced; WordPress manages content and WooCommerce manages commerce.
- Essential customization requires no code and native extension mechanisms remain available.
- No unnecessary dependencies or business logic locked into the theme.
- Desktop, tablet and mobile experiences work; critical commerce workflows pass.
- No unresolved critical/high-severity implementation security findings; accessibility and performance results documented.
- Clean supported installation tested; normal updates preserve administrator changes.
- Distribution contains no sensitive or unnecessary files; known limitations documented; final ZIP verified.

Report any unmet criteria as blockers rather than claiming completion.

## 22. Execution protocol

Work through audit, architecture selection, design system extraction, foundation, CMS migration, WooCommerce integration, no-code customization, responsive refinement, security/performance, compatibility testing, documentation and packaging.

Maintain an implementation checklist and decision log; use logical Git commits. Resolve routine decisions independently. Follow the approval checkpoint in `docs/HANDOFF.md`: present the audit and architecture recommendation before substantial implementation. Obtain approval for paid dependencies, fundamental architecture changes, significant design departures, destructive operations and production deployment.

After approval, do not stop at planning or scaffolding: implement, test and package. Document environment blockers, finish feasible work and distinguish unverified functionality. Perform a final independent review against all requirements.

## 23. Engineering principles

Native before custom. Configuration before code. Composition before duplication. Public APIs before private details. Extensibility before rigidity. Security before convenience. Simplicity before complexity. Performance without sacrificing functionality. Content portability before lock-in. Evidence before claims.

Build a theme a nontechnical owner can operate, third-party developers can extend and future developers can maintain without rebuilding it.

## Official references

Consult current official documentation and verify applicability to the selected platform versions:
- WordPress Theme Handbook: https://developer.wordpress.org/themes/
- Theme.json Reference: https://developer.wordpress.org/block-editor/reference-guides/theme-json-reference/
- WordPress security APIs: https://developer.wordpress.org/apis/security/
- WooCommerce developer documentation: https://developer.woocommerce.com/docs/
- WooCommerce theming documentation: https://developer.woocommerce.com/docs/theming/
- WCAG 2.2: https://www.w3.org/TR/WCAG22/
- Core Web Vitals: https://web.dev/articles/vitals
