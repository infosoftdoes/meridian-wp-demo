# Meridian

A WordPress block theme for a fictional mid-sized advisory firm, Meridian Advisory. The page
sections are custom blocks whose content is typed into a sidebar form (Secure Custom Fields),
so an editor never touches layout, colour or spacing. The site runs in English and Spanish.
All text, names and numbers in the demo are sample content.

Requires WordPress 6.8 or later and PHP 8.1 or later.

## What is in the box

Plugins (all free, from wordpress.org):

- Secure Custom Fields (the sidebar forms; ACF Pro also works)
- Polylang (English at `/`, Spanish at `/es/`)
- Fluent Forms (the contact form)
- Rank Math SEO (titles, descriptions, JSON-LD)

Section blocks, in the "Meridian sections" group of the inserter:

- **Hero**: eyebrow, heading, intro, two buttons, optional background photo, dark or light style.
- **Card grid**: cards (any number, shown in a grid) with an icon or photo, title, text and optional link.
- **Text and image**: a heading, text and photo side by side, either way round.
- **Process steps**: a numbered list of steps.
- **FAQ**: questions and answers. Adds FAQPage structured data to the page.
- **Stats strip**: 2 to 4 large figures with labels on a dark band.
- **Testimonial**: a quote with name, role and optional photo.
- **Contact**: contact details next to a Fluent Forms form chosen from a list.

Blocks with no fields: Site header, Site footer and Page title (used by the templates).

Six page starters (home, service, industry, about, contact, legal) appear when a new page is
created. Pick one or start blank.

Site details (tagline, address, phone, email, copyright line) are edited on one options page and
appear in the header, footer and contact block. Each value can be translated per language.

## Reskinning for another client

Everything that gives the theme its look is in a few places, so a reskin is mostly a find and
replace in this list.

1. **Tokens: `theme.json`.** Colours, the two font families, the font size scale and the spacing
   scale are all defined here. Block CSS uses only these presets (`var(--wp--preset--...)`) and
   never hard-codes a colour, so changing a value in `theme.json` changes every block.
2. **Block CSS: one file per block.** Each block lives in `blocks/<name>/` with `block.json`
   (settings), `fields.php` (the sidebar form), `render.php` (the markup) and `style.css` (the
   look). Shared rules, such as buttons and the placeholder shown in the editor, are in
   `assets/base.css`.
3. **Fonts: `assets/fonts`.** Two variable WOFF2 files, loaded locally with no external requests.
   Swap the files and update the font face entries in `theme.json`.
4. **Images: `assets/images`.** Replace the photos and update `assets/images/CREDITS.md` with the
   source and licence of each. The demo photos are public domain (CC0) from Openverse. Icons are
   plain SVG files in `assets/icons`.
5. **Copy and facts.** Firm name, address, phone and email live in `inc/site-details.php`
   (defaults) and in the demo content files. Page text is in `demo/content-en.php` and
   `demo/content-es.php`.

To add a section block, copy an existing block folder, rename it, edit the four files, and it is
registered automatically. Keep `supports` to `anchor` and `align: full` so editors get no
colour, type or spacing controls.

## Languages

Polylang runs two languages, English (default, no URL prefix) and Spanish (`/es/`). Each page,
menu and site detail has a translation. Strings that live in code (button labels, form labels,
site details) are registered with Polylang under the "Meridian" group, so translators find them
under Languages, Translations. Internal links in Spanish pages should point to the Spanish page;
the theme does not rewrite links an editor types.

The Spanish copy is a first draft in a formal, neutral register ("usted"). It needs a native
speaker's review before launch, especially headings, legal text and the form. The review should
also settle the number style: the Spanish pages mix European separators ("1.100", "1,4 millones")
with the US dollar sign ("US$61"). Pick one convention for the audience and apply it throughout.

## Contact form

The Contact block lists the forms in Fluent Forms. If no form is chosen, or the chosen form has
been deleted, the live page shows only the contact details and the editor shows a prompt. The demo
has one English and one Spanish form.

## SEO

Rank Math prints titles, descriptions, Open Graph tags and JSON-LD. The FAQ block adds a single
FAQPage node with plain-text answers to Rank Math's graph (or prints its own if Rank Math is off). The
Rank Math setup wizard is skipped in the demo.

Each seeded page and post has a Rank Math focus keyword, meta description and, where the page
title lacks the keyword, an SEO title (`meridian_seo_en()` and `meridian_seo_es()` in the content
files). Section blocks keep their text in block attributes, which Rank Math's editor analysis does
not read, so `assets/rank-math-content.js` (block editor only) adds each Meridian block's text to
the content Rank Math scores. The Content AI module is switched off: it needs a Rank Math account.

## Rebuilding the demo content

The demo pages, menus, forms, languages and settings are created by `demo/seed.php`. It is
idempotent: it finds each item by a seed key, so running it twice updates content instead of
duplicating it. The content itself is in `demo/content-en.php`, `demo/content-es.php` and
`demo/forms.php`.

To rebuild, run it from a PHP context with the WordPress admin loaded, for example from a
Playground blueprint step:

```php
<?php
define( 'WP_ADMIN', true );
require '/wordpress/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/admin.php';
require get_theme_file_path( 'demo/seed.php' );
echo json_encode( meridian_seed_run() );
```

`WP_ADMIN` must be defined first, because Polylang only exposes its API in admin once a language
exists. Define `MERIDIAN_DEMO_STRESS` as `true` before the seed (the local test blueprint does) to
also create the private "Layout test" page the test suite uses; the public demo leaves it out. To edit the demo, change the content files and run the seed again. Do not ship the demo
files to a client site; delete the `demo` folder once real content is in.

## Credits

Photos: see `assets/images/CREDITS.md`. Fonts: Fraunces and Inter, both under the SIL Open Font
License.
