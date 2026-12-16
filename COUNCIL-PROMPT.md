Use the tstack `council` skill for this task, with the changes below. Talk to me in Egyptian Arabic. Write files, code and website copy in English. The website is English only.

# Goal

Create the design system for Califrut's website as an HTML file, then build the site from it. Califrut (Califrut Egypt for Food Industry, tagline "Quality Food Products") exports Egyptian frozen fruit. Its visitors are importers, distributors and food manufacturers, and the site's job is to get them to request a quote.

The client sent https://obaitrading.com/ and wants something like it. Use it as a reference for the kind of site and its structure. Do not copy its layout, text, images, logo, claims or numbers.

# Council

Three delegates, all read-only:

- Claude Opus 5.5
- GPT Sol 6.2
- Gemini 4 Neon (Antigravity provider)

Resolve the exact model IDs with `orchestrator_capabilities` and run each round as three parallel `delegate_task` calls at medium effort. If one of the three is unavailable, stop and tell me. Do not replace it with another model or continue with two.

You are the orchestrator. Only you edit files. Delegates do not see this conversation, so give each one the goal, the file paths and the rules it needs.

If the `council` or `extract-taste` skill is missing, ask me before installing it. Sources: https://github.com/t3dotgg/tstack (`skills/council`) and https://github.com/ibelick/skills (`skills/extract-taste`).

# Inputs

The project root is `C:\Users\ahmed\Local Sites\califruits\app\public`. It is a fresh WordPress 7.2 install, served at http://califruits.local/. The git repository tracks only our own files: `.gitignore` ignores everything else, including WordPress core. When you create a new top-level file or folder, such as `design/`, check that it is tracked. Do not commit or push unless I ask.

- `taste/obaitrading/index.html`: the client's reference, already extracted with `extract-taste`. Read its header rules and `:root` values. Do not extract it again.
- `client-requrement/califrut-logo.jpg`: the logo. Near-black lettering, with leaf greens from about #337f08 to #8db604 and a little lime #dde41f.
- `client-requrement/CALIFRUT_IQF_Strawberry_Packaging.pdf`: pack shots for strawberries. Page 2 is blank.
- `client-requrement/Frozen Fruits/Frozen Fruits/*.pdf`: seven product sheets: strawberries, mango, guava, pomegranate arils, peach, apricot and figs. Use the files ending in "- Updated". `Frozen Guava.pdf` is an older version, useful only for its notes.

The client's sheets use Lato, greens #205d3c and #26372e, and a pale green panel #edf3ee. Treat these as a starting point, not a requirement. The logo is fixed.

What works in the reference: large glossy produce photos, a short menu (products, packaging, about, catalogue, contact), packaging as its own page, and contact details always in view. What to improve: product pages with almost no text, long centred paragraphs in a decorative font, menu items that disappear against the photo, spelling mistakes, and no way to request a quote.

# Phase 1: research

Each delegate works alone and proposes five live websites close to this idea, such as frozen fruit and IQF suppliers, food exporters, ingredient companies, or strong B2B product catalogues. At least two of the five must come from outside frozen food. For each site, it returns:

- the exact URL, opened during this task
- one specific part worth using, such as the product filter, specification table, hero, season calendar, packaging display or quote form
- why that part helps a Califrut buyer
- what to leave behind

Open every URL yourself and take desktop and phone screenshots. Drop any site that does not load or does not show what the delegate described.

# Phase 2: vote

Send all three delegates the same merged list with the screenshots, without saying who proposed what. Each votes yes or no on every part, with a one-line reason.

- 3 of 3 yes: accepted.
- 2 of 3 yes: send the objection to all three and vote once more. It needs 3 of 3 to pass.
- Anything else: rejected.

Accept at most one part per purpose, and take parts from at least three different sites. Then ask each delegate whether the accepted parts work together as one site. Continue only when all three say yes.

Run `extract-taste` on each site that has an accepted part, saving to `taste/<site>/`. Write `design/references.md` with the accepted parts, their sources, the votes, and what was rejected and why.

# Phase 3: design system

Build `design/califrut-design-system.html`, one page that opens directly in a browser. It is Califrut's own system: the references inform it, but nobody should be able to point at one of them and say it was copied. It contains:

- colour, type, spacing, radius and motion values as CSS custom properties, with the reason for each main choice
- the logo on light, dark and photo backgrounds, with its minimum size
- components with all their states: header and mobile menu, buttons, product card, forms-and-sizes grid, specification table, packaging selector, season display, quote form, footer
- the home page hero and one complete product page section, using real strawberry content
- desktop and phone layouts

One idea for the council to judge: the seven production seasons together cover all twelve months, so a harvest calendar could be the site's memorable moment.

Text must meet WCAG AA contrast, everything must work by keyboard, and reduced-motion settings must be respected.

Run council rounds on the design system. Give the delegates the file and current desktop and phone screenshots. Each returns a score out of 10, APPROVE or REJECT, and its findings. Check each finding yourself, fix the real ones, and run a fresh round. The phase passes when all three return APPROVE with 9/10 or higher in the same round. Never average scores or invent one. If that has not happened after four rounds, stop and show me what they disagree on.

**Stop here.** Show me the design system, the references and the vote table, and wait for my approval before building.

# Phase 4: build, after my approval

Build a custom WordPress block theme called `califrut`, and keep the product data in a small separate plugin so it survives a theme change. Do not edit WordPress core or the bundled themes.

Pages: Home, Products, one page per product, Packaging and Private Label, About, Contact and Request a Quote. The quote form asks for product, form or cut, packaging, quantity, destination country, company and contact details. Opening it from a product page selects that product. Save requests in WordPress, and do not send real email while testing.

Check every page in a real browser at phone, tablet and desktop widths, and submit the quote form with both valid and invalid data. Then run council rounds on the finished site with the same pass rule as Phase 3.

# Content rules

- Product facts come only from the client's PDFs. Keep their qualifiers, such as "subject to availability" and "indicative".
- Never invent certificates, years of experience, client counts, capacity, minimum orders, export countries, addresses or phone numbers. Show a visible `[NEEDS CLIENT: ...]` marker and list every one in `design/client-questions.md`.
- Leave out the PDFs' working notes, such as "Market reference notes", "confirm with the supplier" and "WEBSITE PRODUCT CONTENT".
- The older guava sheet says its images are AI-generated and do not show actual stock. Treat the PDF product images as temporary, do not describe them as photos of Califrut's stock, and add this to the client questions.
- The strawberry packaging PDF lists 400 g and 500 g bags, but the strawberry product sheet does not. Ask the client which is right.
- The brand is spelled "Califrut", although the local site is named "califruits".

# Report

At the end of each phase, tell me what was decided, show the council table with each delegate's score per round, and list what you need from me.
