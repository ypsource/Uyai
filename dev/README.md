# Dev tooling (not part of the shipped theme)

Local site: WordPress Playground (Node only, no PHP install). From a scratch folder with `@wp-playground/cli` installed:

    npx @wp-playground/cli server --port=9400 --blueprint=dev/blueprint.json --mount-dir <abs>/theme/uyai /wordpress/wp-content/themes/uyai

Windows: run from PowerShell/cmd (Git Bash rewrites `/wordpress/...`). Default Playground login is the throwaway local admin account.

Block markup: edit `dev/src/**` (templates, parts, patterns), run `node dev/tools/writer.mjs`, then in a block-editor page on the local site run the normaliser snippet (parses each source with Gutenberg, re-serialises, POSTs to the writer which emits theme files; patterns get i18n wrapping and asset URLs). `dev/tools/seed.js` creates demo logo, products and a Home page.
Note: patterns are cached per theme version; WP_DEBUG (set in the blueprint) disables the cache.
