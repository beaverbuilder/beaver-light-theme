# Contributing to Beaver Builder Canvas

Beaver Builder Canvas is an ultra-minimal theme for Beaver Builder, distributed on WordPress.org. It keeps an unstyled site from looking broken, then gets out of the way. These principles decide what belongs in it. `AGENTS.md` is a different file: it ships with the theme and tells a user's agent how to style it.

## Principles

- **No settings.** No Customizer settings, no admin pages, no theme options. The one Customizer section, Colors and Fonts, only links to the design system and Global Styles. The logo, site title, menus, Site Icon and Additional CSS come from WordPress core. Styling comes from Beaver Builder Global Styles or a design system.
- **One plain look.** White, system fonts, links in the body color with an underline, near-black buttons, neutral grays. The defaults exist only to keep an unstyled site from looking broken, so there is no second look to switch to and nothing for a user to undo.
- **Each style value resolves on its own:** design system token (a known name, except a muted one below text contrast on the surface, else, for any color role without one, including on a system that uses known names elsewhere, a color token picked by value with passing contrast; see `Beaver_Canvas_Color_Inference`), then Global Styles, then the theme default. Every `--fl-canvas-*` property is printed by PHP (`Beaver_Canvas_Styles::bridge_css()`) on the front end and in the block editor.
- **The theme styles what the theme renders.** The header, footer, archives, native posts and pages. Never anything inside `.fl-builder-content`, with one exception: text fields and textareas, which browsers leave unstyled and Beaver Builder modules do not style themselves.
- **Every rule sits in a cascade layer**, so Beaver Builder, a child theme and Additional CSS win without a specificity fight. `editor.css` is the one exception, because nothing competes with it in the editor.
- **Hybrid theme.** PHP templates for structure, because Beaver Themer attaches through PHP action hooks, and `theme.json` for editor settings only. Colors and fonts stay out of `theme.json` `styles`: WordPress prints those unlayered, and they would beat Global Styles.
- **No build step, no dependencies, no jQuery.**
- **No plugin territory.** No SEO output, head cleanup, favicons, code fields, remote fonts or custom post types. WordPress.org reviewers reject them in themes, and they belong in a plugin.
- **Never define `FL_THEME_VERSION`.** Beaver Themer and the builder read it as "this is bb-theme", which loads bb-theme's Themer shim and drops the builder's button defaults.
- **No agent abilities in the theme.** Beaver Builder AI is the agentic route for Beaver Builder users. A standalone user's agent can write Additional CSS or a child theme from `AGENTS.md`. If abilities are ever needed, they go in a companion plugin.

## Public surface

These are frozen once the first beta ships. Adding is fine; renaming or removing needs a deprecation path.

- Hook names `beaver_canvas_*` and the frozen set of `fl_*` aliases in `inc/class-beaver-canvas-compat-fl.php`. The aliases keep Themer Parts saved against bb-theme rendering after a switch; new positions get `beaver_canvas_*` names only.
- Filters `beaver_canvas_header_footer` and `beaver_canvas_footer_copyright`.
- CSS classes `fl-canvas-*` and custom properties `--fl-canvas-*`.
- Menu locations `header` and `footer`, and the template file `tpl-no-header-footer.php`. These match bb-theme so menus and page templates survive a switch.

## Code

- WordPress 6.6 and PHP 7.4 minimums.
- Files stay under 300 lines and functions under 30.
- Escape output late, sanitize input at the boundary.
- Every PHP method gets a docblock: one sentence, `@since`, `@param` and `@return`.

## Checks

Pull requests run three checks: `Lint` (PHP lint on 7.4 to 8.4, then PHPCS with WordPress-Extra and PHPCompatibilityWP at PHP 7.4 and WordPress 6.6), `Test` (PHPUnit on WordPress 6.6 and the latest release) and `Theme Check` (the built zip, then the Theme Check plugin and a version-consistency check). To run them locally:

- `composer install`, then `composer lint` for PHPCS.
- `composer test` for PHPUnit. It needs a local MySQL and a throwaway database, since the suite drops its tables. Set `WP_CORE_DIR` to a WordPress download that matches the installed `wp-phpunit/wp-phpunit` version, and `WP_TESTS_DB_NAME`, `WP_TESTS_DB_USER`, `WP_TESTS_DB_PASSWORD` and `WP_TESTS_DB_HOST` if the defaults in `tests/wp-tests-config.php` do not fit.
- `.github/scripts/build-zip.sh` builds the release zip from `HEAD` into `build/` and checks what it contains. Uncommitted changes are not in it. To check the versions and requirements agree, unzip it into an empty directory and run the check on the extracted `beaver-builder-canvas/` folder, not on your checkout, whose folder name does not match the text domain. From the repository root: `rm -rf build/extract && unzip -q build/beaver-builder-canvas.zip -d build/extract && php .github/scripts/check-metadata.php build/extract/beaver-builder-canvas`.

Theme Check prints recommendations that do not fail the check. These stay unfixed on purpose: widget areas (the layout is one column, and the header and footer come from menus or Beaver Themer), `custom-header` and `custom-background` (no settings), `register_block_style` and `wp-block-styles` (one plain look, and core's block theme styles load unlayered), and `register_block_pattern` (styling and layout come from Beaver Builder). Fix any other recommendation it prints.

The tooling, tests and workflows are development files: the zip leaves them out (see `.gitattributes`), and `AGENTS.md` ships.

A release is a tag named `v` plus the `Version` in `style.css`. Pushing it builds the zip and attaches it to a GitHub release.
