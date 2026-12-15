# Shujaa Driving School — Project Brief (Final MVP)

> **Source of Truth.** Any AI or developer picking up this repository must read this file first, continue from the **Next** checklist, and update this file before ending their session.

---

## 1. Role & Workspace
- **Client**: Shujaa Driving School, Thika, Kenya
- **Role**: Senior Laravel developer on a real client site. Never invent facts. Never deploy. Local git commits only, no remote. Do not claim anything is done without verifying it.
- **Workspace**: `C:\Users\User\shujaa driving school\` (quote paths; Windows PowerShell).
  - `assets\`: holds originals — never modify, never commit.
  - `site\`: Laravel 13 project (update existing; do not recreate).
- **Pointers**: `AGENTS.md`, `GEMINI.md`, `CLAUDE.md` all point to this file.

---

## 2. Stack
- **Backend**: Laravel 13, real routes, controllers, Blade views (no `#` anchor navigation).
- **Frontend**: Blade components, Tailwind CSS v4 (Vite), Alpine.js for mobile menu, hero slider, and FAQ accordion only.
- **Fonts**: Self-hosted `@fontsource/barlow-condensed` (700, 800) and `@fontsource/barlow` (400, 500, 600).
- **Database**: SQLite locally (MySQL in production).
- **No**: React, jQuery, slider libraries, reCAPTCHA.
- **Content**: Lives in `config/school.php`, `config/fleet.php`, `config/hero.php`, `config/extras.php`.
- **Images**: Converted to WebP via `site/scripts/optimize-images.mjs` (`sharp`).

---

## 3. Brand & Design Rules (Overrides Earlier Rules)
- **Colors**: `--green-900: #0B3D20`, `--green-600: #0F7B3A`, `--red-600: #D4161C`, `--ink: #121614`, `--paper: #F5F2EA`, `--line: #DAD5C8`. Existing logo and favicon.
- **Design**: Photo-led, bold, mobile-first. Big condensed headlines, large photos, alternating paper and dark green sections, one entrance animation per page, hero crossfade with slow zoom, slight photo zoom on hover. Respect `prefers-reduced-motion`.
- **Banned**: gradients, glow or heavy shadows, glass effects, emoji, pill tags, small all-caps labels above headings, divider ornaments, counters, arrows on buttons, decorative ticks, scrollbars on content, popups, identical card rows, fake reviews, statistics, or awards.

---

## 4. Stage 1: Pages (Real Routes, Controllers, Blade Views)
- `/` (**Home**): Split hero (solid green text panel left: `"Be a hero on the road."`, one short line, WhatsApp and `"See courses"` buttons, text badge `"NTSA Approved"`; photo slider right, no overlay, class plate and road-dash progress bar). Slides: `A` `Motorbike-hero`, `B` `toyota-axio-hero`, `C` `isuzu-fsr`, `D` `toyota-hiace-hero`, `B` `toyota-vitz-hero`. Then `"Where are you starting from?"` (one wide + two stacked photo panels: `New to driving` -> `/courses`; `Adding a class` -> `/endorsement`; `Driving for work` -> `/courses/class-c`). Then four class tiles, four enrolment steps, Why Shujaa as one short paragraph, CTA band.
- `/courses`: Four large photo rows (`A` `Motorbike-hero`, `B` `toyota-axio`, `C` `isuzu-fsr`, `D` `toyota-hiace`), alternating sides, each linking to its page. Also shows a `"How you train"` row with `theory-board` and `driving-simulator` photos (alt text only; no text claiming Shujaa owns them).
- `/courses/class-a`, `/courses/class-b`, `/courses/class-c`, `/courses/class-d`: Header, large photo, price panel, intro line, what you learn, train on, enrolment steps, WhatsApp button, previous and next links. Empty config fields (minimum age, duration, test steps) render nothing.
- `/fees`: Table of all classes and NTSA charges.
- `/endorsement`: Endorsement details, NTSA charges table with total, requirements, steps, WhatsApp CTA.
- `/fleet`: Photo grid (`isuzu-fsr` large, then `toyota-axio`, `toyota-corolla`, `toyota-fielder`, `toyota-vitz`, `toyota-hiace`, `toyota-noah`, `mitsubishi-canter`, `hino-300`).
- `/enrol`: Short intro, enquiry form, four enrolment steps.
- `/faq`: Accordion from verified facts only (hours, location, Class A lesson length, endorsement requirements and charges, vehicles per class, how to enrol).
- `/contact`: Enquiry form on the left, office details on the right (address, hours, phone, email, directions link).
- `/sitemap.xml`: Dynamic XML sitemap using `APP_URL`.
- **Branded 404**: `resources/views/errors/404.blade.php`.
- **Layout**: Shared header and footer, real links, active-page highlight, mobile menu, footer with page links and contact details, floating Call and WhatsApp buttons on every page. Unique title, meta description, canonical link, and Open Graph tags per page. `LocalBusiness` (`DrivingSchool`) JSON-LD on Home and Contact. Use `APP_URL`, hardcode no domain.

---

## 5. Verified Facts (Use Exactly)
- **Phone / WhatsApp**: `0713 636 664` (`254713636664`) — only in `config/school.php`.
- **Email**: `shujaadrivingsch@gmail.com` — only in `config/school.php`.
- **Hours**: Monday to Saturday, 8:00AM to 6:00PM.
- **Address**: Thika (Muguga), P.O. Box 1520-01000, Thika. Class A lessons at Thika (Gatuanyaga), along Thika-Garissa Road.
- **Taglines**: `"Be a hero on the road"`; `"Drive Smart. Drive Safe. Be a hero on the road."`; `"We train, you drive, the nation moves."`; `"Learn. Drive. Succeed."`; `"Drive Safe, Drive Smart, Drive with Shujaa!"`; `"Enrol today and ride with confidence."`
- **Core points**: NTSA approved; experienced and certified instructors; practical and theory training; mock tests and assessment; friendly customer care; quality training you can trust; safe driving for life.
- **Class A Motorbike**: KSh 6,000, 2 hours per class. Learn: motorbike safety and control; traffic rules and road signs; defensive riding techniques; practical riding on road; confidence and discipline. Also: NTSA approved curriculum; well maintained training motorbikes.
- **Class B Saloon car**: `"Call for a quote"`. *(TODO: confirm Class B price with client).*
- **Class C Commercial vehicle**: `"Get trained to drive commercial vehicles safely and professionally with our certified instructors."` KSh 14,000 package, no hidden costs. Professional driving lessons; road safety and traffic rules; defensive driving training; vehicle inspection and maintenance basics; NTSA approved training and certification. Train on Isuzu NPR, Isuzu FSR, 3 tonne truck, 8 tonne truck.
- **Class D Public service vehicle**: `"Get trained to drive Public Service Vehicles professionally and responsibly."` KSh 10,000 package, no hidden costs. Professional driving lessons; road safety and traffic rules; defensive driving training; PSV compliance training; vehicle inspection and maintenance; NTSA approved training; experienced and certified instructors. Train on PSV 14 seater minibus, PSV 16 seater minibus, large passenger PSV.
- **Endorsement only**: `"Already a driver? Get your endorsement added to your driving licence without attending practical training. Quick. Easy. Convenient."` Classes B (saloon car), C (commercial vehicle), D (public service vehicle), KSh 10,000 each, no practical. NTSA charges are separate: PDL 650, test booking 1,050, assessment 2,000, interim driving licence 750, total KSh 4,450. Requirements: valid Provisional Driving Licence, National ID/Passport, passport size photo, completed application form. Steps: visit our office with the documents; we process your application; pay NTSA fees; endorsement added to your licence; receive your Interim Driving Licence.
- **Enrolment steps (4)**: pick your class; message us on WhatsApp; visit the Muguga office with your documents; train and take mock tests.

---

## 6. Hidden Until Filled & Never Show
- **Hidden until filled** (empty config, render nothing): minimum age, duration per class, test steps, instalment terms, M-Pesa Paybill, class videos, Google review link, Class B price.
- **`config/extras.php`**: `online_theory`, `first_aid`, `refresher`, `smart_dl` (`enabled => false`, render nothing). No blog.
- **Never show**: `tuk-tuks`, `tvs-hlx-150`, `motorbikes-group`, `fuso-fighter`, `fvr-tipper`, `defensive-driving` crash photo, `shujaa-blog-1`, `shujaa-blog-2`, `shujaa-ntsa-blog`, `course-first-aid`, `course-online-theory`, `course-ntsa-theory`, `smart-dl`. `ntsa-certified`: config flag `show_ntsa_logo => false` until owner confirms. No placeholder badges, reviews, counters, years in business, or awards.

---

- **Replace Before Launch**:
  - All vehicle images are AI-generated; replace with real photos of the actual Shujaa fleet, instructors, and Muguga/Gatuanyaga offices over time.
  - `Motorbike-clean-hero` livery does not match the posters.
  - `theory-board` (`assets/theory-board.jpg`) and `driving-simulator` (`assets/driving-simulator.jpg`): need confirmation of source, permission, and ownership.
  - `ntsa-certified` (`assets/ntsa-certified.jpg`): source and permission unconfirmed (`show_ntsa_logo` stays `false` until owner confirms).
  - The poster truck shows `www.shujaadrivingschool.co.ke` — confirm the domain with the client.

---

## 8. Stage 2: Enquiry Forms
- One Blade form component on `/enrol` and `/contact`: full name, phone (placeholder `07XX XXX XXX`), email (optional), class (`A`, `B`, `C`, `D`, `Endorsement`, `Not sure`), preferred start (optional), message (optional), consent checkbox (`"I agree Shujaa Driving School may contact me about my enquiry"`).
- Protection: honeypot, minimum-time check, 5 submissions per minute per IP. No reCAPTCHA.
- On success: save to `enquiries` table first; then email `shujaadrivingsch@gmail.com`, subject `"New enquiry: [class] - [name]"`, `Reply-To` learner's email if given, wrapped in `try/catch`; then redirect to thank-you page with prefilled WhatsApp button.
- `MAIL_MAILER=log` locally; `site/README.md` documents SMTP & Gmail app password setup.

---

## 9. Session Checklist

### Done
- [x] Initialized repo, `PROJECT_BRIEF.md`, IDE pointers, Laravel 13 (`site/`), image pipeline (`sharp`)
- [x] Rewrote `PROJECT_BRIEF.md` with Final MVP Prompt
- [x] Stage 1: Updated `config/school.php` and `config/extras.php`, removed `defensive-driving`, gated `ntsa-certified` with `show_ntsa_logo=false`, built `PageController`, `CourseController`, `EnquiryController`, all multi-page routes (`/`, `/courses`, `/courses/class-{a,b,c,d}`, `/fees`, `/endorsement`, `/fleet`, `/enrol`, `/faq`, `/contact`, `/sitemap.xml`, branded `404`), active nav highlighting, floating Call/WhatsApp buttons, per-page SEO meta/OG/canonical, and LocalBusiness JSON-LD on Home & Contact
- [x] Stage 2: Created `enquiries` migration & `Enquiry` model, `EnquirySubmitted` mailable (`New enquiry: [class] - [name]`, `Reply-To`), `<x-enquiry-form>` on `/enrol` and `/contact` with honeypot, 2-second minimum-time check, `throttle:5,1` rate limit, `/enrol/thank-you` with prefilled WhatsApp button, and `site/README.md` SMTP/Gmail setup docs
- [x] Stage 3: Built Vite assets (`npm run build`), passed PHPUnit feature tests (`5` tests, `51` assertions covering all 13 routes, 404, zero `#` anchor nav, validation, honeypot, min-time, email, rate limit), verified live DB row + logged email in `laravel.log`, and captured `1366px` & `375px` screenshots of `/`, `/courses/class-c`, `/enrol`, `/contact`

- **Hero & Class A**: Replaced `Motorbike-hero` everywhere with `Motorbike-clean-hero` (`assets/Motorbike-clean-hero.png`, zero `0791` phone numbers).
- **Page Heroes**: Shared `<x-page-hero>` component for all sub-pages (340px desktop, 220px mobile, solid `#0B3D20` overlay at 60%, left-aligned title + intro, `hero-<page>` when present or vehicle fallback with per-image `object-position`).
- **Backgrounds**: Paper (`#F5F2EA`) and dark green (`#0B3D20`) alternating — no pure white page sections.
- **Floating & Header**: Phone number shown in desktop header; desktop has one 52px WhatsApp button at bottom right hidden when footer is visible; mobile has bottom Call + WhatsApp bar with page padding.

### Next
- [ ] Apply Design Fix Pass + `hero-*` image script support + `Motorbike-clean-hero` replacement, verify zero `0791` in built site, inspect `1366px` & `375px` screenshots of every page, and commit
