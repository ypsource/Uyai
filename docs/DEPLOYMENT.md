# Deployment, update and rollback

**No production deployment is performed by this project without explicit approval.** This is the procedure to follow after approval.

## Requirements
WordPress 6.6+ (tested on 7.1.5 only), PHP 7.4+ (tested on 8.3 only), WooCommerce for shop features (tested on 11.3.1), HTTPS. No Node.js or build tools on the server.

## Deploy (staging first)
1. Take a full backup (files + database); use maintenance mode if the site is live.
2. On a staging copy: Appearance > Themes > Add New > Upload Theme > `uyai-0.2.5.zip` > Activate.
3. Check home, shop, a product, cart, checkout (test gateway), account, search, 404 and the mobile menu with your real plugins active.
4. Repeat on production in a quiet period; clear page and CDN caches after activation.
5. Do not cache cart, checkout or account pages (most cache plugins exclude them by default; confirm).

## Update
Upload the newer ZIP over the same theme (WordPress offers "Replace current"). Changes made in the Site Editor are stored in the database and **override** the theme's files for that template, part or style; they are kept on update. To adopt a new theme default for a template, open Appearance > Editor > the template or part > "Clear customizations".

## Rollback
Reactivate the previous theme or re-upload the previous ZIP. Products, orders, customers, pages and posts are stored by WordPress/WooCommerce, not by the theme, so they are unaffected (switching themes was not exercised in testing; see TEST-RECORD). Site Editor customisations made on UYAI stay in the database if you return to UYAI. Restore the pre-deployment backup for anything else.

## Hosting responsibilities (outside the theme)
TLS certificates, WordPress/WooCommerce/PHP updates, backups, access control and two-factor admin login, malware and uptime monitoring, caching/CDN configuration, email deliverability.

## Updates from GitHub (UYAI Theme Updater plugin)
The theme itself contains no update code. A small companion plugin, **UYAI Theme Updater** (`plugin/uyai-updater`, ZIP `uyai-updater-<version>.zip` attached to each GitHub release), reads the public releases of `ypsource/Uyai` and offers new theme versions under Dashboard > Updates. It needs no account or token, so the repository must stay **public**. It makes one request to `api.github.com` at most every 6 hours (failures are retried after 1 hour) and sends no site data.
1. Install the plugin once: Plugins > Add New > Upload Plugin > `uyai-updater-1.1.0.zip` > Activate (to upgrade the plugin, upload the newer ZIP and replace the current one).
2. To release: raise `Version` in `theme/uyai/style.css`, update `CHANGELOG.md`, commit, then `git tag v<version>` and `git push origin v<version>`. `.github/workflows/release.yml` builds both ZIPs and attaches them to the release.
3. On the site, Plugins > UYAI Theme Updater > **Check for updates now** (or Dashboard > Updates > Check again) offers the theme update immediately and reports what GitHub returned. Site Editor customizations stay in the database (see Update above).
4. A different repository can be set with the `uyai_updater_repo` filter. Git Updater is no longer used; deactivate and remove it.
