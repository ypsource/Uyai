# Dev tooling (not part of the shipped theme)

Local site: WordPress Playground (Node only, no PHP install). From a scratch folder with `@wp-playground/cli` installed:

    npx @wp-playground/cli server --port=9400 --site-url=http://labN.localhost:9400 --blueprint=dev/blueprint.json --mount-dir <abs>/theme/uyai /wordpress/wp-content/themes/uyai

Windows: run from PowerShell/cmd (Git Bash rewrites `/wordpress/...`). Default Playground login is the throwaway local admin account.

Block markup: edit `dev/src/**` (templates, parts, patterns), run `node dev/tools/writer.mjs`, then in a block-editor page on the local site run the normaliser snippet (parses each source with Gutenberg, re-serialises, POSTs to the writer which emits theme files; patterns get i18n wrapping and asset URLs). `dev/tools/seed.js` creates demo logo, products and a Home page.
Note: patterns are cached per theme version; WP_DEBUG (set in the blueprint) disables the cache.

Known tooling quirk: re-serialising `parts/footer.html` through Gutenberg drops the footer group's `"layout":{"type":"constrained"}`. After running the normaliser, confirm the first line of `theme/uyai/parts/footer.html` still has it (the theme file is the source of truth).

## Lint and checks
PHP: install PHP 8.3 (e.g. `winget install PHP.PHP.NTS.8.3`), then Composer, then `composer require --dev wp-coding-standards/wpcs phpcompatibility/phpcompatibility-wp dealerdirect/phpcodesniffer-composer-installer` in a scratch folder (not the theme).
Run from the repo root: `phpcs --standard=phpcs.xml.dist`, plus `php -l` on every `theme/uyai/**/*.php`.
Theme Check: install the wordpress.org "Theme Check" plugin on the local site, Appearance > Theme Check > UYAI.
Note: Plugin Check applies to plugins, not themes.
Keep theme files LF-terminated (WPCS rejects CRLF); `.gitattributes` enforces this on commit.

## Visual comparison
Serve a read-only copy of the design export (e.g. `node refserver.mjs <folder> ` on port 9600), open it in one tab and the site in another at the same width, run `dev/tools/measure.js` in each (the reference tab posts to the writer's `/mb` mailbox), then `dev/tools/diff.js` on the site tab. See docs/VISUAL-COMPARISON.md.

Login note: Playground logs you in only when the browser has no cookie for the host. Its login cookies are invalidated on every restart, so give each restart a fresh host name (`--site-url=http://lab1.localhost:9400`, then `lab2`, ...). `*.localhost` names resolve to loopback in Chromium. Using one host name for the site URL and the browser address avoids cross-origin errors in the block editor.
