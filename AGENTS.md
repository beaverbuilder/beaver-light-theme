# Beaver Builder Canvas: guide for agents

Beaver Builder Canvas is a lightweight classic theme built for Beaver Builder. It has no settings screens. This file is the map for an agent helping someone style or extend it.

## Styling: which tool to use

Each style value resolves on its own, strongest first:

1. **Design system token.** When the site has a default Beaver Builder AI design system, its tokens (for example `--ds-color-primary`) win. Token names are free: the theme tries familiar names first, skipping a familiar muted text name too faint to read on the surface, and for any color with no familiar name present, including a hover color on a design system that names everything else, it works out a token from the design system's color values, using one only when it has enough contrast. A worked-out color, like a named one, wins over Global Styles. Change those with Beaver Builder AI's design system abilities.
2. **Beaver Builder Global Styles.** Text, heading, link and button colors, and body and heading fonts. These also style Beaver Builder content, so they keep the whole site consistent.
3. **Theme default.**

**Pages with their own design system.** Beaver Builder loads one design system per page, so on a page with its own design system the theme's header and footer take that page's fonts and colors, not the site default's. This is intended. For a different header or footer on such a page, use a Beaver Themer header or footer styled with its own fonts and colors, or remove both with the No Header/Footer template.

On a Beaver Builder site, change the design system or Global Styles first. Use CSS only for touches neither one covers.

On a site without Beaver Builder, restyle the theme with CSS in Appearance → Customize → Additional CSS. Setting the custom properties below on `:root` restyles every theme surface at once, for example:

```css
:root {
	--fl-canvas-primary: #2d6a4f;
	--fl-canvas-link: #2d6a4f;
	--fl-canvas-font-heading: Georgia, serif;
	--fl-canvas-surface: #ffffff;
}
```

All theme CSS sits in cascade layers, so Additional CSS and any other unlayered CSS wins without extra specificity. The theme never styles inside Beaver Builder layouts (`.fl-builder-content`), except to give text fields and textareas the same border, padding and radius as its own forms.

**Fonts.** The theme loads no remote fonts. Use system stacks (for example `Georgia, serif` or `system-ui, sans-serif`), or a family the user has installed under Appearance → Fonts (the WordPress Font Library), named exactly as installed with a fallback: `"Inter", system-ui, sans-serif`.

**Contrast.** Keep `--fl-canvas-text` on `--fl-canvas-surface` and `--fl-canvas-on-primary` on `--fl-canvas-primary` at a 4.5:1 contrast ratio or better.

## Layout facts

- The site column (header, footer, archives) follows Beaver Builder's global row width, so native pages line up with builder rows. Change it in Beaver Builder → Global Settings → Rows.
- Posts and plain pages use a reading width of about 46rem.
- A page or post built with Beaver Builder renders full width with no theme title.
- The **No Header/Footer** template (`tpl-no-header-footer.php`) removes both.

## Code-level customization (child theme)

When the user wants more than CSS, build a child theme on the user's computer and have them upload it under Appearance → Themes → Add New → Upload Theme. Never write files to the site.

Minimal child theme, two files in a folder such as `canvas-child/`:

`style.css`
```css
/*
Theme Name: Canvas Child
Template: beaver-builder-canvas
*/
```

`functions.php`
```php
<?php
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'canvas-child', get_stylesheet_uri(), array( 'fl-canvas-theme' ), '1.0' );
} );
```

`Template:` must match the parent theme's folder name on the site.

Child theme CSS should target the theme's classes and custom properties. All theme CSS sits in cascade layers, so any unlayered child CSS wins without extra specificity.

### Custom properties

`--fl-canvas-surface`, `--fl-canvas-text`, `--fl-canvas-heading`, `--fl-canvas-muted`, `--fl-canvas-line`, `--fl-canvas-primary`, `--fl-canvas-primary-hover`, `--fl-canvas-on-primary`, `--fl-canvas-link`, `--fl-canvas-link-hover`, `--fl-canvas-font-body`, `--fl-canvas-font-heading`, `--fl-canvas-font-size`, `--fl-canvas-heading-weight`, `--fl-canvas-radius`, `--fl-canvas-site-width`, `--fl-canvas-gutter`.

### Main classes

`.fl-canvas-header`, `.fl-canvas-nav`, `.fl-canvas-footer`, `.fl-canvas-container`, `.fl-canvas-container--narrow`, `.fl-canvas-archive`, `.fl-canvas-loop-item`, `.fl-canvas-entry`, `.fl-canvas-prose` (native post and page content), `.fl-canvas-comments`, `.fl-canvas-404`. Body classes: `.fl-canvas-builder-page`, `.fl-canvas-no-header-footer`.

### Filters

- `beaver_canvas_header_footer` (bool): output the header and footer slots. False on the No Header/Footer template.
- `beaver_canvas_footer_copyright` (string): the footer line, default "© {year} {site name}".

### Action hooks

Content can be added at these positions with `add_action()`, or as Beaver Themer Parts:

- Page: `beaver_canvas_page_open`, `beaver_canvas_page_close`
- Header: `beaver_canvas_header_before`, `beaver_canvas_header_after`
- Content: `beaver_canvas_content_before`, `beaver_canvas_content_open`, `beaver_canvas_content_close`, `beaver_canvas_content_after`
- Loop: `beaver_canvas_loop_before`, `beaver_canvas_loop_after`
- Entry: `beaver_canvas_entry_before`, `beaver_canvas_entry_meta_open`, `beaver_canvas_entry_meta_close`, `beaver_canvas_entry_content_before`, `beaver_canvas_entry_content_after`, `beaver_canvas_entry_footer_open`, `beaver_canvas_entry_footer_close`, `beaver_canvas_entry_after`
- Footer: `beaver_canvas_footer_before`, `beaver_canvas_footer_open`, `beaver_canvas_footer_close`, `beaver_canvas_footer_after`
- Comments: `beaver_canvas_comments_open`, `beaver_canvas_comments_close`

The classic Beaver Builder Theme hook names (`fl_before_header`, `fl_after_content` and so on) also fire at the matching positions, for sites switching from that theme. Prefer the `beaver_canvas_` names for new work.

## Beaver Themer

The theme supports Themer headers, footers and Parts. A Themer header or footer replaces the theme's own. Parts can be placed at any of the action hooks above.
