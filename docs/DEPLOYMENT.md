# Deployment, update and rollback

**No production deployment is performed by this project without explicit approval.** This is the procedure to follow after approval.

## Requirements
WordPress 6.6+ (tested on 7.1.5 only), PHP 7.4+ (tested on 8.3 only), WooCommerce for shop features (tested on 11.3.1), HTTPS. No Node.js or build tools on the server.

## Deploy (staging first)
1. Take a full backup (files + database); use maintenance mode if the site is live.
2. On a staging copy: Appearance > Themes > Add New > Upload Theme > `uyai-0.2.1.zip` > Activate.
3. Check home, shop, a product, cart, checkout (test gateway), account, search, 404 and the mobile menu with your real plugins active.
4. Repeat on production in a quiet period; clear page and CDN caches after activation.
5. Do not cache cart, checkout or account pages (most cache plugins exclude them by default; confirm).

## Update
Upload the newer ZIP over the same theme (WordPress offers "Replace current"). Changes made in the Site Editor are stored in the database and **override** the theme's files for that template, part or style; they are kept on update. To adopt a new theme default for a template, open Appearance > Editor > the template or part > "Clear customizations".

## Rollback
Reactivate the previous theme or re-upload the previous ZIP. Products, orders, customers, pages and posts are stored by WordPress/WooCommerce, not by the theme, so they are unaffected (switching themes was not exercised in testing; see TEST-RECORD). Site Editor customisations made on UYAI stay in the database if you return to UYAI. Restore the pre-deployment backup for anything else.

## Hosting responsibilities (outside the theme)
TLS certificates, WordPress/WooCommerce/PHP updates, backups, access control and two-factor admin login, malware and uptime monitoring, caching/CDN configuration, email deliverability.

## Updates from GitHub (optional)
1. Create a GitHub repository and push this project. A **public** repository is simplest; a private one also works but each site then needs a read-only access token stored in WordPress (never commit it).
2. Install the free **Git Updater** plugin on the site. Add these lines to the `style.css` header (replace the repository): `GitHub Theme URI: owner/repo` and `Release Asset: true`. Private repository: add the token in Git Updater's settings.
3. To release: raise `Version` in `theme/uyai/style.css`, update `CHANGELOG.md`, commit, then `git tag v<version>` and `git push origin v<version>`. `.github/workflows/release.yml` builds the ZIP and attaches it to a GitHub release; Git Updater then offers the update under Dashboard > Updates.
4. The ZIP replaces the theme files; Site Editor customizations stay in the database (see Update above).
