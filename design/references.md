# Califrut — Reference Research & Council Vote Record

This document records the Phase 1 research and Phase 2 council voting conducted by three independent read-only delegates (**Claude Opus 5.5**, **GPT Sol 6.2**, and **Gemini 4 Neon**) at medium reasoning effort.

## Client Reference Baseline (`obaitrading.com`)

Already extracted at `taste/obaitrading/index.html`.
- **Keep:** Large, high-impact produce photography; concise top-level navigation (`Products`, `Packaging`, `About`, `Contact`, `Request a Quote`); Packaging as a dedicated page; persistent, easy-to-find contact details.
- **Improve:** Thin product pages lacking B2B specifications; long centred paragraphs in a decorative calligraphic font; low-contrast navigation over photography; spelling errors; absence of a structured Request a Quote (RFQ) flow.

---

## Accepted Reference Parts (5 Parts from 5 Distinct Sites)

All five accepted parts passed with **3/3 unanimous council approval**, at most one part per purpose, and **3/3 unanimous cohesion approval** confirming they form one unified buyer journey when restyled in Califrut's own design system.

| # | Purpose | Source Site | URL | Taste Extraction | What Califrut Adopts (Pattern Only) | What Califrut Leaves Behind |
|---|---|---|---|---|---|---|
| 1 | **Product Spec Header & Commercial Spec Table** | **Zaad Farms** (`frozen-food`) | https://zaadfarms.com/en/products/frozenstrawberries/ | `taste/zaadfarms/index.html` | Above-the-fold quick-facts grid (Origin, Varieties, Season, Packing, Private Label), compact "What to specify" buyer checklist, open commercial specification table, and product-scoped RFQ/contact action bar. | Split focus across fresh vegetables/citrus, generic placeholder cards, and competing bright-yellow CTA banners. |
| 2 | **Forms/Cuts Portfolio & Buyer-Segment Positioning** | **Blue Diamond Global Ingredients** (`outside-frozen-food`) | https://www.bluediamond.com/ingredients/ | `taste/bluediamond/index.html` | Visual cut/form portfolio showcasing a single fruit's 5–11 commercial cuts and formats, paired with concise B2B buyer-segment blocks (Importers & Distributors, Food Manufacturers, Foodservice & Retail Private Label). | Generic low-urgency "Contact Us" footer button, corporate cooperative copy, and empty whitespace below the fold. |
| 3 | **Quote / RFQ Flow** | **Joseph Flach & Sons** (`outside-frozen-food`) | https://www.josephflach.co.uk/wholesale/banana-powder/ | `taste/josephflach/index.html` | Persistent "Request a Quote" header action + product-page quote trigger that pre-selects the current fruit, with optional multi-fruit addition inside one short RFQ form (for mixed-container buyers). | Heavy shopping-cart/basket UX, competing orange vs. green header CTAs ("Get in touch" beside "Request a quote"), and search-led catalogue chrome. |
| 4 | **Harvest / Season Calendar** | **Egyberries** (`frozen-food`) | https://www.egyberries.com/ | `taste/egyberries/index.html` | Full 12-month Jan–Dec harvest matrix visible at once (showing Califrut's 7 fruits spanning all 12 months), current-month visual highlight, explicit note that frozen stock ships year-round subject to availability, and direct in-season RFQ CTA. | Auto-playing video hero, vegetable categories, dense SEO footer text, and unverified mobile table overflow (Califrut builds a dedicated responsive mobile calendar). |
| 5 | **Packaging & Private-Label Display** | **Scenic Fruit Company** (`frozen-food`) | https://www.scenicfruit.com/retail-packaging.html | `taste/scenicfruit/index.html` | Clean visual packaging size progression paired with a private-label ("Your Brand Here") showcase, extended equally across Califrut's retail bags (400g/500g/1kg — pending client confirmation), foodservice bags (2.5kg/5kg), and bulk export cartons/sacks (10kg/20kg/25kg). | Busy low-contrast hero over pack artwork, text baked into images, imperial-only oz/lb units, and generic marketing claims. |

### Buyer Journey Cohesion (3/3 YES)
1. **Discover & self-qualify** via the visual fruit/cuts portfolio and B2B buyer segments (**Blue Diamond** pattern).
2. **Plan crop timing** via the 12-month Egyptian harvest calendar showing year-round frozen availability (**Egyberries** pattern).
3. **Verify commercial specs** via the open product quick-facts and specification table (**Zaad Farms** pattern).
4. **Select retail, foodservice, or bulk packaging** and private-label options (**Scenic Fruit** pattern).
5. **Convert to RFQ** via the persistent header CTA or product-scoped quote form supporting single or multi-fruit enquiries (**Joseph Flach** pattern).

---

## Phase 2 Council Vote Tables

### Round 1 — All 15 Verified Candidates (Anonymized)

| ID | Site | Purpose | Claude Opus 5.5 | GPT Sol 6.2 | Gemini 4 Neon | Tally | Round 1 Result |
|---|---|---|---|---|---|---|---|
| **A** | zaadfarms.com | Product Spec Header & Commercial Spec Table | YES | YES | YES | 3/3 | **Accepted** |
| **B** | svz.com | Harvest / Season Calendar | NO | NO | NO | 0/3 | Rejected |
| **C** | ardo.com (raspberries) | Pack-Size Selector & Logistics Table | NO | NO | YES | 1/3 | Rejected |
| **D** | kingarthurbaking.com | Product Spec Header & Commercial Spec Table | NO | NO | NO | 0/3 | Rejected |
| **E** | josephflach.co.uk | Quote / RFQ Flow | YES | NO | YES | 2/3 | Runoff |
| **F** | egyberries.com | Harvest / Season Calendar | YES | NO | YES | 2/3 | Runoff |
| **G** | scenicfruit.com | Packaging & Private-Label Display | YES | NO | YES | 2/3 | Runoff |
| **H** | nedspice.com | Packaging & Export Grades Page | NO | NO | NO | 0/3 | Rejected |
| **I** | iqffoods.com | Packaging & Private-Label Display | NO | YES | NO | 1/3 | Rejected |
| **J** | fruitsfromchile.com | Harvest / Season Calendar | NO | YES | NO | 1/3 | Rejected |
| **K** | capfruit.com | Product Spec Header & Commercial Spec Table | NO | NO | NO | 0/3 | Rejected |
| **L** | batoryfoods.com | Quote / RFQ Flow | NO | YES | NO | 1/3 | Rejected |
| **M** | ardo.com (product finder) | Product Catalogue Filter | NO | NO | NO | 0/3 | Rejected |
| **N** | bluediamond.com | Forms/Cuts Portfolio & Buyer-Segment Positioning | YES | YES | YES | 3/3 | **Accepted** |
| **O** | agrana.com | Application / Use-Case Showcase | NO | NO | NO | 0/3 | Rejected |

### Round 2 — Runoff Vote (2/3 Candidates with Objections Shared) & Cohesion Check

| Item | Objection Addressed | Claude Opus 5.5 | GPT Sol 6.2 | Gemini 4 Neon | Result |
|---|---|---|---|---|---|
| **E** (josephflach.co.uk) | Avoid a heavy cart/basket for 7 fruits; use one short form with pre-selected product and optional multi-fruit rows. | YES | YES | YES | **Accepted (3/3)** |
| **F** (egyberries.com) | Full 12-month matrix is visible upfront without clicks; current month is highlighted visually alongside year-round frozen stock note. | YES | YES | YES | **Accepted (3/3)** |
| **G** (scenicfruit.com) | Extend visual size progression beyond retail pouches to give equal visual weight to foodservice bags and bulk 10–25 kg export cartons/sacks. | YES | YES | YES | **Accepted (3/3)** |
| **Cohesion Check** | Do `{A, N, E, F, G}` work together as one cohesive Califrut site? | YES | YES | YES | **Passed (3/3)** |

---

## Rejected Candidates & Reasons

- **B — SVZ (`svz.com/products/iqf/`) [0/3]:** Per-card 12-month dot strips force buyers to scan seven separate cards instead of seeing Califrut's full 12-month range coverage in one matrix; duplicated F.
- **C — Ardo Raspberries (`ardo.com/en/products/fruits/raspberries`) [1/3]:** Requires per-pack GTINs, item codes, and pallet layer data not supplied in Califrut's PDFs, and adds unnecessary clicks to compare standard pack sizes.
- **D — King Arthur Baking (`kingarthurbaking.com/pro/products/sir-galahad`) [0/3]:** Consumer discount popup and minimal 3-line flour spec list are far weaker for IQF export than A.
- **H — Nedspice (`nedspice.com/products/product-grades/`) [0/3]:** Text-heavy layout built for 150+ ground spice micron grades; overlaps with A and G without visual clarity.
- **I — IQF Foods (`iqffoods.com/packaging.php`) [1/3]:** Severely dated 2009-era layout; useful cold-chain facts (`-18°C`, container loads) belong cleanly inside Califrut's Packaging & Spec tables once confirmed by the client.
- **J — Fruits from Chile (`fruitsfromchile.com/trade/availability-chart/`) [1/3]:** Static fresh-fruit matrix without current-month highlight, year-round frozen stock distinction, or RFQ link; duplicated F.
- **K — Capfruit (`capfruit.com/.../figue-de-provence-entiere/`) [0/3]:** Hides technical specs inside closed accordions and prioritizes consumer recipes over B2B quote requests; duplicated A.
- **L — Batory Foods (`batoryfoods.com/`) [1/3]:** Buries quote entry low on the homepage behind a multi-step flow; duplicated E (though offering an "Unsure at this time" quantity option is a nice UX detail to include in Califrut's quote form).
- **M — Ardo Product Finder (`ardo.com/en/product-finder`) [0/3]:** Faceted filtering with live counts is enterprise bloat designed for 450+ SKUs; Califrut's 7 fruits fit cleanly in a single scannable grid.
- **O — AGRANA (`agrana.com/products-and-solutions/product/frozen-fruits`) [0/3]:** Generic smoothie/bakery carousel adds page weight; concise "best for" notes on cuts cover this without a separate carousel.
