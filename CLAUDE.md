# EO2 Concepts website rebuild (Phase 1)

Robot Creative project. Rebuilding eo2.com on WordPress with Divi 5. Client: EO2 Concepts (CDO oxygen wound therapy). Client contacts: Mark Niederauer, Gabriella Boyle, Joey Monosmith. Internal: Ricky (dev and PM), Belinda (director review), Tangela (business development), Lara/Lana (brand research).

Put the estimate, sitemap and research docs in a `docs/` folder next to this file so they can be read when needed.

## Scope for this build

Phase 1 only: the core medical site with CDO product names from launch. The customer portal, Rx upload and Coverage and Access page are Phase 2 and are NOT part of this build.

The EO2 company brand stays. Only the product names change, from OxyGenie and OxySpur to CDO. Old product URLs redirect to the CDO pages. Product pages carry a short "formerly OxyGenie / OxySpur" notice. No hidden landing pages for the old names.

## Phase 1 sitemap (16 pages plus 4 product pages)

Menu order follows Mark: Patients, Healthcare Providers, Clinical Research, then About last.

- Home
- Patients, with segment pages: Veterans, Diabetic, Bedridden, Plastics and Aesthetics
- Healthcare Providers
- Clinical Research: Publications, Case Studies
- How It Works
- Products: CDO Delivery Unit, Extension Set, CDO Dressing, CDO Dressing Lite (final names not confirmed)
- About, with Recent News
- Request Information (form)
- Privacy Policy

Redirected or retired: Blog, Educational Videos, Therapy Info, Contact page, Careers page, secondary menu, Medicaid, Podiatry, and about 15 old, draft and test pages.

Not in scope: a separate Plastics and Aesthetics section, Plastics Publications, a Face Mask page, a Wounds or Plastics home page choice.

## Build plan from the estimate

- Replace the Goral theme and KingComposer. Divi 5 child theme, global presets, Theme Builder base.
- Custom post types with ACF Pro: Products, Publications, Case Studies, News, Resources. Product fields: category, size, adhesive option, IFU / spec PDF, reimbursement note.
- Publications table with search and filter by year, topic and study type (Search & Filter Pro). About 21 publications after Mark's trim, 7 case studies, 3 news items.
- Homepage: 3 design options go to the client, who picks one. Header and nav: Patients first, About last, footer, sticky CTA.
- Audience landing template reused across Patients, its segment pages and Healthcare Providers.
- Request Information form with role and payer routing and a required location field (modeled on Natrox).
- Short embedded videos on the Patients and Providers pages instead of links out.
- "CDO vs other therapies" comparison on the Patients and Providers pages.
- Patient copy at a 5th grade reading level.
- Privacy Policy page and the HQAA certification badge in the footer.
- Terms / disclaimer notice only if EO2 confirms it is still needed.
- SEO setup with Yoast, redirect map and 301s with the Redirection plugin, QR code destinations remapped to new URLs, performance, caching and backups.
- Clean up the media library (424 items, keep only what is in use) and fix missing alt text.
- Confirm no patient information is collected in forms.

## Still open, do not assume

- Final CDO product names, including the dressing lite.
- Whether Diabetic and Bedridden are the right Patients segments (they came from an internal review, not from Mark).
- Whether EO2 wants the Request Information form to replace the Contact page.
- Whether the site can use CDO names before packaging and labeling change.
- Hosting and HIPAA. This only matters for Phase 2 prescription uploads. WP Engine does not sign BAAs.
- Whether the insurer dossier goes on the site as a clinical resource library.
- ADOSITE, Maskadd and Clinical Luxury from the regroup notes are unidentified.

## Working style

- Plain, direct language. No em dashes. Nothing that sounds AI-written, in code comments and in page copy.
- Step-by-step technical guidance with exact UI references (menu paths, setting names).
- Practical solutions over over-engineered ones.
- Light edits over full rewrites of drafted text.
- EO2 supplies and approves all clinical claims, product specs and imagery. Do not invent clinical claims.
