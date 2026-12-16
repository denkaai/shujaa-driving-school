# Shujaa Driving School — Project Brief (FINAL MVP)

> **Source of Truth.** Any AI or developer picking up this repository must read this file first, continue from the **Next** checklist, and update this file before ending their session. The prompt below replaces all earlier prompts.

---

## FINAL MVP PROMPT

**ROLE**
Senior Laravel developer on a real client site. Never invent facts. Never claim anything is done without verifying it: for every visual check, VIEW the image or screenshot and name two specific things you saw. If a step is already done, check it and skip it. Commit after each stage. Do NOT push or deploy. If quota ends, the brief's Next list must show exactly where to continue.

**WORKSPACE**
`C:\Users\User\shujaa driving school\` (quote paths; Windows PowerShell). `assets\` = originals: never modify, never rename, never commit. `site\` = Laravel project: UPDATE it, do not recreate. First rewrite `PROJECT_BRIEF.md` to contain this whole prompt, a Done/Next checklist, an Image map table (file, what it shows, where used) and a "Replace before launch" list. Keep `AGENTS.md`, `GEMINI.md` and `CLAUDE.md` pointing to it. A git remote (origin on GitHub, `denkaai/shujaa-driving-school`) exists: do not push until the owner says. Run `git branch -M main`.

**DEPLOYMENT PLAN**
Laravel runs locally only, to generate pages. The live site is a static export on Cloudflare Workers (free). No PHP hosting. Form submissions open WhatsApp.

**STACK**
Laravel, Blade components, Tailwind (Vite), Alpine.js for menu, slider, FAQ and form validation only. Self-hosted Barlow Condensed and Barlow. No React, jQuery or slider libraries. Content in `config/school.php`, `fleet.php`, `hero.php`, `extras.php`, `page-heroes.php`. Images become WebP via `site/scripts/optimize-images.mjs` (`sharp`).

**BRAND**
Green `#0B3D20` and `#0F7B3A`, red `#D4161C`, ink `#121614`, paper `#F5F2EA`, line `#DAD5C8`. Existing logo and favicon.

**DESIGN**
Photo-led, bold, mobile first, looks like a modern brand site, not a template. Big condensed headlines, large sharp photos, alternating paper and dark green sections (no pure white sections), one entrance animation per page, hero crossfade with slow zoom, slight photo zoom on hover. Respect `prefers-reduced-motion`.
Banned: gradients, glow or heavy shadows, glass effects, emoji, pill tags, small all-caps labels above headings, divider ornaments, counters, arrows on buttons, decorative ticks, scrollbars on content, popups, identical card rows, reviews, statistics, years in business, awards, placeholder badges.
Structure ideas only from saferideafrica.com, topgeardrivingschool.co.ke, wajimmydrivingschool.co.ke and the union, psalms and topride contact pages. Copy no text, images or layout.

**IMAGES: PROCESSING**
`optimize-images.mjs` keeps an explicit map from each exact source file name in `assets` (spaces, capitals and typos included, for example `"toyota-feilder"`, `"Toyota-hiace -hero"`, `"Mazda-demio - hero"`) to a clean lowercase output name. Do not rename the originals. Output WebP at widths `960` and `1920`, quality `84`, never upscale, effort high. Only mapped images are generated: nothing else may reach `site/public/images`. Delete any generated file not on the allowed list.

**IMAGES: PAGE BANNERS** (`config/page-heroes.php`, explicit map, no filename guessing)
Candidates, to be viewed and approved one by one:
- courses: `hero-courses-3`, `hero-courses-4`, `hero-courses-5`
- enrol: `hero-enrol-1`, `hero-enrol-2`, `hero-enrol-3`
- fleet: `hero-fleet-1`, `hero-fleet-2` (only if it shows clean vehicles, not a collage)
- `courses-1` (motorbike): only if it shows no phone number or sign
- fees, endorsement, faq, contact: no usable banner yet. Use these fallbacks: fees = `toyota-corolla`, endorsement = `isuzu-fsr`, faq = `mazda-demio`, contact = `toyota-fielder`.
View every candidate. Reject any with a phone number other than `0713 636 664`, a sign, garbled or wrong lettering, a collage, a poster or flyer, blur, or a person. Report each as accepted or rejected with the reason.
NEVER use as banners: `hero-fees-1`, `hero-fees-2`, `hero-fees-3` (posters), `hero-faq-1`, `hero-faq-2`, `hero-contact-1`, `hero-contact-2`, `hero-courses-2`, `hero-endorsement-2`, `hero-endorsement-3`, `hero-endorsement-ntsa` (copies of unconfirmed or banned images).

**PAGE HERO COMPONENT** (`<x-page-hero>`, used on every page except Home)
Full-width background photo, srcset (`960`, `1920`), `sizes="100vw"`, eager loading, width and height set. Height `340px` desktop, `220px` mobile (up to `420px` if the vehicle looks cramped). Solid `#0B3D20` overlay at `28%`, no gradient. Title in white Barlow Condensed, very large, left aligned, one short line under it. Set `object-position` per image so the whole vehicle stays visible, clear of the text. Photos must look sharp: report each source image's pixel width and flag any under `1600px`.

**STAGE 1: PAGES** (real routes, no anchor navigation)
- `/` Home: split hero (solid green text panel left: headline `"Be a hero on the road."`, one short line, WhatsApp and `"See courses"` buttons, text `"NTSA Approved"`; photo slider right, NO overlay, class plate, road-dash progress bar). Slides use files that exist: A `motorbike-clean-hero`, B `toyota-axio-hero`, C `isuzu-fsr`, D `toyota-hiace-hero`, then any other clean vehicle hero. Then `"Where are you starting from?"`: one wide and two stacked photo panels showing WHOLE vehicles (New to driving -> `/courses`; Adding a class -> `/endorsement` with three photos side by side, `toyota-corolla`, `isuzu-fsr`, `toyota-hiace`; Driving for work -> `/courses/class-c`). Then four class tiles, four enrolment steps, Why Shujaa as one short paragraph, CTA band.
- `/courses`: page hero, four large photo rows alternating sides (A `motorbike-clean-hero`, B `toyota-axio`, C `isuzu-fsr`, D `toyota-hiace`), each linking to its page. Then a `"How you train"` row with `theory-board` and `driving-simulator` photos: alt text only, no claim that Shujaa owns them.
- `/courses/class-a` to `class-d`: header, large photo, price panel, intro line, what you learn, train on, enrolment steps, WhatsApp button, previous and next links. Empty config fields render nothing.
- `/fees`: page hero, table of all classes with a small class photo in the first column, NTSA charges, CTA band.
- `/endorsement`: page hero, poster-style row of three photos (Class B saloon car, Class C commercial vehicle, Class D public service vehicle) each `"KSh 10,000, no practical"`; NTSA table with the total highlighted; requirements; five steps.
- `/fleet`: page hero, one photo grid, no scrollbars: `isuzu-fsr` large (2x2), then `toyota-axio`, `toyota-corolla`, `toyota-fielder`, `toyota-vitz`, `toyota-hiace`, `toyota-noah`, `mitsubishi-canter`, `hino-300`. Show only vehicles whose source image exists in `assets`. Report any missing. Do not substitute. 4 columns desktop, 2 mobile.
- `/enrol`: page hero, short intro, the full form, the four steps. `/contact`: page hero, short form (name, phone, email, message) left, office details right (address, hours, phone, email, directions link). `/faq`: page hero, two columns: intro and WhatsApp button left, accordion right. Branded 404.

**LAYOUT**: shared header (phone number visible on desktop) and footer, real links, active-page highlight, mobile menu. Mobile: fixed bottom bar with Call and WhatsApp plus page padding so nothing is covered. Desktop: one 52px WhatsApp button bottom right, hidden when the footer is visible. Each page has its own title, meta description, canonical, Open Graph. `/sitemap.xml` and LocalBusiness JSON-LD on Home and Contact. Use `APP_URL`, hardcode no domain.

**FACTS** (use exactly)
Phone/WhatsApp `0713 636 664` (`254713636664`), email `shujaadrivingsch@gmail.com`, both only in `config/school.php`. Hours Monday to Saturday, `8:00AM` to `6:00PM`. Thika (Muguga), P.O. Box `1520-01000`, Thika. Class A lessons at Thika (Gatuanyaga), along Thika-Garissa Road.
Taglines: `"Be a hero on the road"`; `"Drive Smart. Drive Safe. Be a hero on the road."`; `"We train, you drive, the nation moves."`; `"Learn. Drive. Succeed."`; `"Drive Safe, Drive Smart, Drive with Shujaa!"`; `"Enrol today and ride with confidence."`
Core points: NTSA approved; experienced and certified instructors; practical and theory training; mock tests and assessment; friendly customer care; quality training you can trust; safe driving for life.
Class A Motorbike: `KSh 6,000`, `2 hours per class`. Learn: motorbike safety and control; traffic rules and road signs; defensive riding techniques; practical riding on road; confidence and discipline. Also: NTSA approved curriculum; well maintained training motorbikes.
Class B Saloon car: `"Call for a quote"`. Keep a TODO in the brief.
Class C Commercial vehicle: `"Get trained to drive commercial vehicles safely and professionally with our certified instructors."` `KSh 14,000` package, no hidden costs. Professional driving lessons; road safety and traffic rules; defensive driving training; vehicle inspection and maintenance basics; NTSA approved training and certification. Train on Isuzu NPR, Isuzu FSR, 3 tonne truck, 8 tonne truck.
Class D Public service vehicle: `"Get trained to drive Public Service Vehicles professionally and responsibly."` `KSh 10,000` package, no hidden costs. Professional driving lessons; road safety and traffic rules; defensive driving training; PSV compliance training; vehicle inspection and maintenance; NTSA approved training; experienced and certified instructors. Train on PSV 14 seater minibus, PSV 16 seater minibus, large passenger PSV.
Endorsement only: `"Already a driver? Get your endorsement added to your driving licence without attending practical training. Quick. Easy. Convenient."` Classes B (saloon car), C (commercial vehicle), D (public service vehicle), `KSh 10,000` each, no practical. NTSA charges are separate: PDL `650`, test booking `1,050`, assessment `2,000`, interim driving licence `750`, total `KSh 4,450`. Requirements: valid Provisional Driving Licence, National ID/Passport, passport size photo, completed application form. Steps: visit our office with the documents; we process your application; pay NTSA fees; endorsement added to your licence; receive your Interim Driving Licence.
Enrolment steps (4): pick your class; message us on WhatsApp; visit the Muguga office with your documents; train and take mock tests.
FAQ only from these facts: hours, location, Class A lesson length, endorsement requirements and charges, vehicles per class, how to enrol.

**HIDDEN UNTIL FILLED** (empty config, render nothing)
Minimum age and duration per class, instalment terms, M-Pesa Paybill, class videos, Google review link, Class B price, `form_endpoint`.
`config/extras.php`: online theory, first aid, refresher, Smart DL, `enabled=false`, render nothing. No blog.

**NEVER SHOW** (and never publish into `site/public/images`)
`tuk-tuks`, `tvs-hlx-150`, `bajaj boxer`, `motorbikes-group`, `gallery collages`, `fuso-fighter`, `fvr-tipper`, the old `Motorbike-hero`, `shujaa-blog-1`, `shujaa-blog-2`, `shujaa-ntsa-blog`, `course-first-aid`, `course-online-theory`, `course-ntsa-theory`, `smart-dl`, `hero-fees-*`, `hero-faq-*`, `hero-contact-*`, `hero-courses-2`, `hero-endorsement-*`. `ntsa-certified`: only behind `config show_ntsa_logo=false`.
"Replace before launch" in the brief: all vehicle images are AI-generated; `theory-board` and `driving-simulator` need source and ownership confirmed; poster truck shows `www.shujaadrivingschool.co.ke`, confirm the domain; `Motorbike-clean` livery does not match the posters; real photos of the school's cars, an instructor and the office are wanted; the `hero-*` copies listed above were taken from other schools' sites.

**STAGE 2: FORMS** (static-compatible)
One Blade form component on `/enrol` (full) and `/contact` (short). Fields on `/enrol`: full name, phone (placeholder `07XX XXX XXX`), email (optional), class (`A`, `B`, `C`, `D`, `Endorsement`, `Not sure`), preferred start (optional), message (optional), consent box (`"I agree Shujaa Driving School may contact me about my enquiry"`). Alpine validates in the browser with clear errors, keeps typed values, then opens `wa.me/254713636664` with a filled message built from the entries. No database, no server email on the exported site. Keep the existing server-side code (`enquiries` table, mailable, honeypot, throttle) in the repo but unused by the export. If `config form_endpoint` is filled, also POST the form there; if empty, render nothing extra.

**STAGE 3: POLISH**
Alt text on every image, visible focus states, good contrast (title against each banner), lazy-load below the fold, unique meta per page.

**STAGE 4: STATIC EXPORT**
Add an artisan command (or `spatie/laravel-export` if it supports this Laravel version; verify first) that writes every public route to `site/dist` with clean URLs: `/`, `/courses`, `/courses/class-a` to `class-d`, `/fees`, `/endorsement`, `/fleet`, `/enrol`, `/faq`, `/contact`, `sitemap.xml`, `404.html`. Copy `public/build`, optimised WebP, favicon and fonts. Canonical, sitemap, Open Graph and JSON-LD use `APP_URL`, never localhost. Add `wrangler.jsonc` at the repo root: `name` `"shujaa-driving-school"`, current `compatibility_date`, `assets.directory` pointing to the export folder (check the layout, use the correct path), `not_found_handling` `"404-page"`. Commit the export folder (optimised WebP only). Confirm `assets\`, `.env` and `database\database.sqlite` are in `.gitignore` and not tracked: run `git ls-files | Select-String -Pattern "\.env|\.sqlite|^assets"` and report the result.

**FINISH** (after each stage)
`npm run build` and the tests. Serve the export with a plain static server (no PHP), open every route and the 404, check no request fails, no link goes to localhost, no `#` navigation (except the skip link). Search the built site for `0791`. Then VIEW every image used on every page and confirm none shows a phone number other than `0713 636 664`. Screenshot Home, `/courses`, a class page, `/fees`, `/endorsement`, `/fleet`, `/enrol`, `/faq` and `/contact` at `1366px` and `375px`, name two specific things you saw on each, report pass or fail for each item, list anything unfinished, update the brief, commit. Do not push.

---

## 1. Role & Workspace
- **Client**: Shujaa Driving School, Thika, Kenya
- **Role**: Senior Laravel developer on a real client site. Never invent facts. Never deploy. Local git commits only; do not push until the owner says.
- **Workspace**: `C:\Users\User\shujaa driving school\`
  - `assets\`: originals — never modify, rename, or commit.
  - `site\`: Laravel project — update existing; do not recreate.
- **Pointers**: `AGENTS.md`, `GEMINI.md`, `CLAUDE.md` point to this file.
- **Git**: remote `origin` exists (`https://github.com/denkaai/shujaa-driving-school.git`); local branch renamed to `main`. Do not push.

## 2. Current Verified State (from code inspection, not visual approval)
- Laravel 13 app exists in `site/` with routes, controllers, Blade views, configs, enquiry migration/model/mailable, tests, Vite/Tailwind/Alpine setup.
- `php artisan route:list` shows the public routes plus Laravel `storage`/`up` routes.
- `php artisan migrate:status` shows all migrations ran, including `enquiries`.
- Previous grep found no `0791` in `site`/`site/public` and no `Motorbike-hero` references.
- `public/build` exists locally but is gitignored; `site/public/images` contains generated WebP files, including stale banned/collage-derived files that must be removed under the new image rules.
- `<x-page-hero>` exists but is unused; sub-pages currently use ad-hoc green headers.
- Forms currently POST server-side to `/enrol`; final export must use WhatsApp/static flow while keeping server code unused.

## 3. Done Checklist
- [x] Rewrote `PROJECT_BRIEF.md` with the final MVP prompt, checklist, image map, and replace-before-launch list
- [x] Renamed local branch to `main` (`git branch -M main`); remote left configured, no push
- [x] Verified PHP `8.5.13` and Composer `2.11.3` in PowerShell
- [x] Confirmed existing Laravel routes/controllers/views/configs/enquiry code/tests/Vite setup
- [x] Rebuilt `site/scripts/optimize-images.mjs` into an explicit allowed-source map; generated only allowed WebP at `960`/`1920`, quality `84`, effort high, never upscale; deleted generated files not on the allowed list (committed `0621c62`)
- [x] Removed `mitsubishi-canter` and `hino-300` from `config/fleet.php` because their only sources are banned gallery collages; reported missing, no substitution
- [x] Added `config/page-heroes.php` and rewrote `<x-page-hero>` (960/1920 srcset, `sizes="100vw"`, eager, 220px mobile/340px desktop/420px tall option, solid `#0B3D20` overlay at 28%); used on courses, fees, endorsement, fleet, enrol, contact, faq (committed `d90098a`)
- [x] Human image review applied: approved banners `hero-courses-3/4/5` + `hero-enrol-1/2/3` mapped to `banners/`; `hero-fleet-1` quadrant crops generated for fleet grid; `hero-fleet-2`, `hero-courses-1`, `hero-courses-2`, `hero-contact-*`, `hero-faq-*`, `hero-fees-*`, `hero-endorsement-*`, `assets/rejected`, Fuso never used. Vehicle/training photos remain "not visually verified" by a human.
- [x] `<x-page-hero>` rewritten as split layout (green `#0B3D20` panel left / photo right ~400px desktop, photo 4:3 top on mobile, no overlay, object-position center); `config/page-heroes.php` maps all 7 non-home pages to approved banners (contact reuses `hero-enrol-1`)
- [x] Mazda Demio labelled "Mazda Demio" everywhere (was "Toyota Vitz"): `cars/mazda-demio`, `hero/mazda-demio-hero`, fleet entry, alts, meta description
- [x] Mitsubishi Canter + Hino 300 added to fleet grid via approved `hero-fleet-1` crops (small cells only); `toyota-dyna`/`isuzu` crops generated but unused
- [x] Updated home "Where are you starting from?" to wide + stacked panels, with Adding a class showing three photos (`toyota-corolla`, `isuzu-fsr`, `toyota-hiace`) (committed `c1e1334`)
- [x] Converted `<x-enquiry-form>` to static-compatible Alpine WhatsApp validation/message flow for `/enrol` (full) and `/contact` (short); added optional `school.hidden.form_endpoint`; kept server-side enquiry routes/model/mailable unused by the export (committed `136b9b0`)
- [x] `npm run build` passed; `php artisan test` passed (`7` tests, `53` assertions) after page-hero and form changes
- [x] Stage 1 leftovers done: `/fees` class-photo thumbnails + NTSA total highlight + CTA band; `/endorsement` poster row (B saloon/`toyota-corolla`, C/`isuzu-fsr`, D/`toyota-hiace`, "KSh 10,000 each · no practical") + highlighted NTSA total; `/faq` two-column (intro/WhatsApp/hours left, accordion right); all section-level `bg-white` replaced (home tiles → `green-900`, enrol steps → `green-600`, courses "How you train" + fleet + faq → `paper`); fleet grid includes Canter + Hino 300 crops
- [x] Polish pass: alt text on all images (0 missing in DOM audit), `:focus-visible` covers textarea, banner titles white on `#0B3D20`, below-fold images `loading="lazy"`, unique title/description per page
- [x] `npm run build` + `php artisan test` re-verified after all changes; `0791` absent from `site/`; DOM audit of all 12 routes at 1366px and 375px: 0 failed requests, 0 broken images, 0 missing alts, no horizontal overflow, only `#main-content` anchor; full-page screenshots in `screenshots/` — NOT visually verified (model cannot display images)
- [x] Stage 4 static export: fixed double-escaped `Driving &amp; Riding Courses`; OCR-checked banners — `hero-enrol-2` clean (Isuzu/Shujaa only, no Kiambu sign), but `hero-courses-5` REJECTED (Kiambu sign + Fuso Fighter) → `/endorsement` now reuses `banners/hero-enrol-1`, image removed from pipeline
- [x] `EXPORT_URL=https://shujaa-driving-school.karurikenga.workers.dev` + `EXPORT_NOINDEX=true` in `site/.env` (and `.env.example`); `config/export.php` added; canonical/sitemap/OG/JSON-LD verified to use EXPORT_URL; asset/link URLs rewritten root-relative in export
- [x] `php artisan site:export` command added (runs `npm run build`, wipes `site/dist`, renders all 12 public routes + 404.html with clean URLs, copies `public/build`+`images/`+favicons, writes `_headers` noindex + `robots.txt` disallow-all when `export.noindex`); meta robots noindex in layout behind same flag
- [x] `wrangler.jsonc` at repo root (name `shujaa-driving-school`, compatibility_date `2026-12-16`, assets `./site/dist`, `not_found_handling: "404-page"`, no main script)
- [x] `git ls-files | Select-String "\.env|\.sqlite|^assets"` → only `site/.env.example` (no secrets); `assets/`, `.env`, `database/*.sqlite`, `node_modules` all ignored
- [x] `site/dist` exported (9.4 MB) and committed; served via `scripts/static-server.mjs` (plain Node, no PHP): all routes 200, `/nonexistent` → branded 404; DOM audit: 0 failed requests, 0 broken images, 0 localhost links, 0 pages depending on a server; enrol form opens `wa.me/254713636664` with filled Name/Phone/Class/Message (verified via `scripts/test-form.mjs`); `0791`/`127.0.0.1`/`localhost` absent from `site/dist`; export screenshots `screenshots/export-*.png` — NOT visually verified

## 4. Next Checklist
- [ ] WAITING ON USER: review `screenshots/export-*.png` (10 full-page shots of the export) before deploy
- [ ] Human to confirm the remaining in-page vehicle/training photos (course rows, fleet grid, home panels, theory-board, driving-simulator) — banner approval is done; these are still "not visually verified"
- [ ] AT LAUNCH: set `EXPORT_NOINDEX=false` in `site/.env`, re-run `php artisan site:export`, commit the new `site/dist`, then deploy `site/dist` via `wrangler deploy` (only when the owner says)

## 5. Image Map

> Statuses are working statuses until each image is visually approved. “Allowed” means it may be generated/published if it passes the visual rules. “Banned” means never generate into `site/public/images` and never show.

| Source file in `assets/` | Output slug(s) | What it shows / status | Where used / planned use |
|---|---|---|---|
| `shujaa-logo.png` | `brand/logo`, `brand/logo-trimmed` | Existing logo; allowed | Header, footer |
| `shujaa-favicon.png` | `favicon.ico`, `favicon-16x16.png`, `favicon-32x32.png`, `favicon-48x48.png`, `apple-touch-icon.png`, `brand/favicon` | Existing favicon; allowed | Layout head |
| `ntsa-certified.jpg` | `brand/ntsa-certified` | Certification seal; unconfirmed permission; gated | Footer only if `show_ntsa_logo=true` |
| `theory-board.jpg` | `training/theory-board` | Theory board photo; source/ownership unconfirmed; alt text only | `/courses` "How you train" |
| `driving-simulator.jpg` | `training/driving-simulator` | Simulator photo; source/ownership unconfirmed; alt text only | `/courses` "How you train" |
| `Motorbike-clean-hero.png` | `hero/motorbike-clean-hero` | Class A motorbike hero; livery mismatch noted; visual check pending | Home slide A, Class A/course row |
| `toyota-axio-hero.png` | `hero/toyota-axio-hero` | Toyota Axio hero; visual check pending | Home slide B |
| `Isuzu FSR Truck.png` | `hero/isuzu-fsr`, `trucks/isuzu-fsr` | Isuzu FSR truck; visual check pending | Home slide C, Class C, fleet, endorsement fallback, fees photo |
| `Toyota-hiace -hero.png` | `hero/toyota-hiace-hero` | Toyota Hiace hero; visual check pending | Home slide D |
| `Mazda-demio - hero.png` | `hero/mazda-demio-hero` | Mazda Demio hero (labelled "Mazda Demio" everywhere, never "Toyota Vitz"); visual check pending | Home fifth slide |
| `Toyota-noah -hero.png` | `hero/toyota-noah-hero` | Toyota Noah hero; visual check pending | Optional extra clean hero only |
| `toyota-axio.png` | `cars/toyota-axio` | Toyota Axio car; visual check pending | Class B/course row, fleet, fees photo |
| `Toyota-corolla.png` | `cars/toyota-corolla` | Toyota Corolla car; visual check pending | Fleet, endorsement Class B photo, fees fallback banner |
| `toyota-feilder.png` | `cars/toyota-fielder` | Toyota Fielder car; note source typo `feilder`; visual check pending | Fleet, contact fallback banner |
| `Mazda-demio.png` | `cars/mazda-demio` | Mazda Demio (labelled "Mazda Demio" everywhere, never "Toyota Vitz"); visual check pending | Fleet grid, Class B course context |
| `Toyota-hiace.png` | `minivans/toyota-hiace` | Toyota Hiace minibus; visual check pending | Class D/course row, fleet, endorsement Class D photo |
| `Toyota-noah.png` | `minivans/toyota-noah` | Toyota Noah minivan; visual check pending | Fleet only under final fleet rules |
| `Isuzu NPR Box Truck.png` | `mini-lorries/isuzu-nkr` | Isuzu NPR box truck mapped to `isuzu-nkr`; visual check pending | Currently unused unless approved for Class C/fleet context |
| `Isuzu FVR 8-Tonne Truck.png` | `trucks/isuzu-fvr-tipper` | FVR tipper; banned | Never show/publish |
| `Mitsubishi Fuso Fighter.png` | `trucks/mitsubishi-fuso-fighter` | Fuso Fighter; banned | Never show/publish |
| `Bajaj Boxer 150.png` | `motorbikes/motorbikes-group` | Bajaj Boxer; banned | Never show/publish |
| `T VS-HLX-150` / missing exact source | `motorbikes/tvs-hlx-150` | TVS HLX; banned; exact source not confirmed in current `assets` listing | Never show/publish |
| `Shujaa Driving School Tuk-Tuk.png` | `tuk-tuks/tuk-tuk` | Tuk-tuk; banned | Never show/publish |
| `Electric Tuk-Tuk at Driving School.png` | `tuk-tuks/tuk-tuk-electric` | Electric tuk-tuk; banned | Never show/publish |
| `gallery-1.png`, `gallery-2.png` | `mini-lorries/*` crops (`isuzu-nkr-caution`, `mitsubishi-canter`, `toyota-dyna`, `hino-300`, `-b` variants) | Gallery collages; banned | Never show/publish; do not use for fleet substitutes |
| `course-first-aid.jpg` | `training/course-first-aid` | First aid course image; banned | Never show/publish |
| `course-online-theory.jpg` | `training/course-online-theory` | Online theory image; banned | Never show/publish |
| `course-ntsa-theory.webp` | `training/course-ntsa-theory` | NTSA theory image; banned | Never show/publish |
| `smart-dl.webp` | `training/smart-dl` | Smart DL image; banned | Never show/publish |
| `shujaa-blog-1.jpg`, `shujaa-blog-2.jpg`, `shujaa-ntsa-blog.png` | blog images | Blog assets; banned/no blog | Never show/publish |
| `hero-courses-3.png`, `hero-courses-4.png` | `banners/hero-courses-3/4` | Human-approved page banner photos | `/courses`, `/fees` banners |
| `hero-courses-5.png` | — | REJECTED at export check: OCR found "County Government of Kiambu" sign + Mitsubishi Fuso Fighter | Never use; removed from image map |
| `hero-enrol-1.png`, `hero-enrol-2.png`, `hero-enrol-3.png` | `banners/hero-enrol-1/2/3` | Human-approved page banner photos; OCR check: enrol-2 shows only Isuzu/Shujaa branding, no Kiambu sign | `/enrol`, `/fleet`, `/faq`, `/contact` + `/endorsement` (reuses `hero-enrol-1`) |
| `hero-fleet-1.png` | `fleet/isuzu`, `fleet/mitsubishi-canter`, `fleet/toyota-dyna`, `fleet/hino-300` (768x512 quadrant crops) | Human-approved for fleet-grid crops only | Canter + Hino 300 in `/fleet` grid at small size; never a banner; Dyna/Isuzu crops generated but unused |
| `hero-fleet-2.png`, `hero-courses-1.png` | — | Rejected/unused by human review | Never use |
| `hero-fees-*`, `hero-faq-*`, `hero-contact-*`, `hero-courses-2`, `hero-endorsement-*` | banned hero copies | Posters/copies/unconfirmed images; banned | Never use as banners; never publish |

**Fleet source note:** `mitsubishi-canter` and `hino-300` now use human-approved 768x512 crops from `hero-fleet-1.png` in the `/fleet` grid at small size only. `hero-fleet-2` and any crop must never be used as a banner. If real standalone photos arrive later, replace the crops.

## 6. Replace Before Launch
- All vehicle images are AI-generated; replace with real photos of the actual Shujaa fleet, instructors, and Muguga/Gatuanyaga offices over time.
- `Motorbike-clean-hero` livery does not match the posters.
- `theory-board` (`assets/theory-board.jpg`) and `driving-simulator` (`assets/driving-simulator.jpg`): need confirmation of source, permission, and ownership.
- `ntsa-certified` (`assets/ntsa-certified.jpg`): source and permission unconfirmed (`show_ntsa_logo` stays `false` until owner confirms).
- The poster truck shows `www.shujaadrivingschool.co.ke` — confirm the domain with the client.
- Real photos wanted: school's cars, an instructor, and the office.
- The `hero-*` copies listed as banned were taken from other schools' sites.
- Class B price remains TODO: confirm with client; keep `"Call for a quote"` until then.
