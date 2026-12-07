# Meridian Advisory: a WordPress block-theme demo

Meridian Advisory is a stand-in advisory firm. The site shows how a finished design becomes a set of fill-in-the-form blocks that a non-technical editor can change safely, in English and Spanish.

## Open it

[Open the live demo](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/infosoftdoes/meridian-wp-demo/main/blueprint.json)

It runs in your browser on WordPress Playground, logged in as an administrator. Nothing is saved to a server, and a reload starts fresh. The first load takes up to a minute while it installs the plugins and builds the content.

## What to try

- Open any page in the editor and look at the sidebar. Each section (hero, cards, steps, FAQ, stats, testimonial, contact) is edited through plain fields, not styling controls.
- In the editor the page title shows above the hero. That is standard WordPress: on the live page the hero's heading is the page's main title, so the separate title is hidden there.
- Add, remove and reorder cards, steps or FAQ items and watch the page update.
- Switch to Español with the language switcher in the header. Every page has a Spanish twin.
- Submit the contact form, then open Fluent Forms > Entries to see it arrive.
- View the source of a page with FAQs and look for the FAQ schema in the page markup.
- Check the Rank Math score in the editor toolbar. Every page has a focus keyword and meta description, and Rank Math reads the text inside the section blocks.

## Plugins used

All free, all from wordpress.org:

- Secure Custom Fields (the field blocks)
- Polylang (English and Spanish)
- Fluent Forms (contact forms)
- Rank Math SEO (meta data and FAQ schema)

## A note on the Spanish copy

The Spanish text was written by us for this demo and has not had a native review. A real launch needs one. That review should also settle the number style: the Spanish pages currently mix European separators ("1.100", "1,4 millones") with the US dollar sign ("US$61").

## How we'd apply your design

- Colours, type sizes and spacing live as tokens in `meridian/theme.json`. A new look starts there.
- Each block has its own CSS file in `meridian/blocks/<name>/style.css`.
- Fonts are bundled in `meridian/assets/fonts`.

The firm, its people, address and figures are fictional. Photos are public-domain or CC0 and credited in `meridian/assets/images/CREDITS.md`.
