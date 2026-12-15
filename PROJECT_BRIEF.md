# Shujaa Driving School — Project Brief

> **Source of Truth.** Any AI or developer picking up this repository should read this file first, continue from the **Next** checklist, and update this file before ending their session.

---

## 1. Project Summary
- **Client**: Shujaa Driving School, Thika, Kenya
- **Slogan**: "Be a hero on the road"
- **Goal (Phase 1)**: Bold, photo-led, mobile-first MVP homepage (internal review draft — do **not** deploy). No new pages.
- **Git Policy**: Local git commits only. No GitHub repository and no remote.

---

## 2. Tech Stack
- **Backend**: Laravel 13 (PHP 8.5), SQLite locally (`Africa/Nairobi`, locale `en`)
- **Templates**: Blade templates & small focused Blade components
- **Styling**: Tailwind CSS v4 (Vite)
- **Interactivity**: Alpine.js only (hero slider, FAQ accordion, mobile menu, enrol-to-WhatsApp form). No React, no Inertia, no jQuery, no slider libraries.
- **Fonts** (self-hosted via npm):
  - Headings: `@fontsource/barlow-condensed` (700, 800)
  - Body: `@fontsource/barlow` (400, 500, 600)
- **Image Pipeline**: Node.js + `sharp` (`site/scripts/optimize-images.mjs`)
- **Admin Panel**: Filament (Phase 2 — **not** installed in Phase 1)

---

## 3. Brand & Design Rules (Overrides Earlier Rules)
- **Brand Colors** (CSS variables):
  - `--green-900`: `#0B3D20`
  - `--green-600`: `#0F7B3A`
  - `--red-600`: `#D4161C`
  - `--ink`: `#121614`
  - `--paper`: `#F5F2EA`
  - `--line`: `#DAD5C8`
- **Aesthetic**: Bold, photo-led, mobile-first. Big type, large photos, alternating `--paper` (`#F5F2EA`) and dark green (`#0B3D20`) sections.
- **Banned**:
  - Gradients, glass effects, emoji
  - Identical card rows
  - Small all-caps eyebrow labels
  - Arrows on buttons
  - Decorative ticks on lists
  - Horizontal scrollbars (fleet is a grid, not a scroller)
  - Popups, reviews, counters, years in business, awards, or placeholder badges
- **Motion** (respecting `prefers-reduced-motion`):
  - One headline entrance animation in the hero
  - Hero crossfade with slow Ken Burns zoom
  - Slight photo zoom on hover
- **Mobile**: Fixed bottom bar with `"Call"` and `"WhatsApp"` (`md:hidden`), with sufficient bottom padding on `<footer>` so it never covers footer content.

---

## 4. Homepage Sections (Exact Order)
1. **Header**: Logo, navigation links, WhatsApp button (no arrow), mobile menu.
2. **Hero**: Solid green (`#0B3D20`) text panel left (`"Be a hero on the road."`, one short line, WhatsApp and `"See courses"` buttons, `"NTSA Approved"`), photo slider right with **no overlay**. Mobile: photo on top. Slides: `A` `motorbike-hero` (skip if missing), `B` `toyota-axio-hero`, `C` `isuzu-fsr`, `D` `toyota-hiace-hero`, `B` `toyota-vitz-hero`. Class plate in photo corner, road-dash progress bar.
3. **Class Picker + "Where are you starting from?"**:
   - Directly under hero: 4 large photo tiles (`A` motorbike-hero / fallback, `B` toyota-axio, `C` isuzu-fsr, `D` toyota-hiace) with big class letter and price. `2x2` on mobile, 4 columns desktop. Tap scrolls to `#course-{a|b|c|d}`. Photo zooms slightly on hover.
   - `"Where are you starting from?"`: 1 wide + 2 stacked photo panels: `New to driving` (A, B), `Adding a class` (Endorsement), `Driving for work` (C, D). Each scrolls to its section.
4. **Fees at a glance**: Clean table of all classes (A, B, C, D) and Endorsement.
5. **Courses**: Large photo per class, alternating sides (left/right) and alternating paper/dark-green backgrounds. `A` `motorbike-hero` (else large plate letter), `B` `toyota-axio`, `C` `isuzu-fsr`, `D` `toyota-hiace`. Huge class letter, short list in two columns, large price, WhatsApp button.
6. **Endorsement**: Price (`KSh 10,000 each`), NTSA charges table with total (`KSh 4,450`), requirements, 5 steps, WhatsApp button.
7. **Fleet**: One photo grid (`4` columns desktop, `2` mobile), no scrollbars or badges. `isuzu-fsr` large, then `toyota-axio`, `toyota-corolla`, `toyota-fielder`, `toyota-vitz`, `toyota-hiace`, `toyota-noah`, `mitsubishi-canter`, `hino-300`.
8. **How it works**: Pick a class, WhatsApp us, bring documents to the office, train and take mock tests. Why Shujaa points as one short paragraph.
9. **Enrol form**: Name, class, preferred start date. Client-side validation, then opens `wa.me` with a prefilled message. No database.
10. **FAQ accordion**: Only from verified facts in config (endorsement requirements, NTSA charges for endorsement, opening hours, location).
11. **Find us & Footer**: Google Maps directions link (`Shujaa Driving School Thika`) and footer.

---

## 5. Verified Content & Facts
*(Do NOT invent anything outside these facts.)*
- **Phone / WhatsApp**: `0713 636 664` (`254713636664` for `wa.me` links). Keep ONLY in `config/school.php`.
- **Hours**: Monday to Saturday, 8:00AM to 6:00PM.
- **Address**: Thika (Muguga), P.O. Box 1520-01000, Thika. Class A lessons at Thika (Gatuanyaga), along Thika-Garissa Road.
- **Taglines**: `"Be a hero on the road"`, `"Drive Smart. Drive Safe. Be a hero on the road."`, `"We train, you drive, the nation moves."`
- **Courses**:
  - **A (Motorbike)**: KSh 6,000, 2 hours per class. Safety and control; traffic rules and road signs; defensive riding; practical road riding; confidence and discipline.
  - **B (Saloon car)**: `"Call for a quote"`.
  - **C (Commercial)**: KSh 14,000 package, no hidden costs. Professional lessons; road safety and traffic rules; defensive driving; vehicle inspection and maintenance basics; NTSA approved training and certification. Isuzu NPR, Isuzu FSR, 3 tonne, 8 tonne.
  - **D (PSV)**: KSh 10,000 package, no hidden costs. Professional lessons; road safety and traffic rules; defensive driving; PSV compliance; vehicle inspection and maintenance; NTSA approved training; certified instructors. 14 seater, 16 seater, large passenger PSV.
  - **Endorsement only (B, C or D, no practical training)**: KSh 10,000 each. NTSA charges extra: PDL 650, test booking 1,050, assessment 2,000, interim licence 750, total KSh 4,450. Requirements: valid Provisional Driving Licence, National ID/Passport, passport photo, completed application form. Steps: visit office with documents; we process the application; pay NTSA fees; endorsement added; receive Interim Driving Licence.
- **Why Shujaa**: NTSA approved; experienced certified instructors; practical and theory training; mock tests and assessment; friendly customer care; quality training you can trust.
- **Hidden until filled** (empty config fields in `config/school.php`, render nothing): `minimum_age`, `duration_per_class`, `instalment_terms`, `mpesa_paybill`, `class_videos`, `google_review_link`.
- **Do NOT show**: `tuk-tuks`, `tvs-hlx-150`, `motorbikes-group`, `mitsubishi-fuso-fighter`, `isuzu-fvr-tipper`.

---

## 6. Image Mapping & Hero Dimensions
- **Logo**: `assets/shujaa-logo.png` (`1286x1223`, transparent background verified) -> `public/images/brand/logo-trimmed.webp` (`1095x1216`).
- **Hero** (`public/images/hero/`, widths `1920` & `960` without enlargement):
  - `motorbike-hero`: `1536x1024` (from `Motorbike-hero.png`)
  - `toyota-axio-hero`: `1536x1024`
  - `isuzu-fsr`: `1536x1024` (from `Isuzu FSR Truck.png`)
  - `toyota-hiace-hero`: `1536x1024`
  - `toyota-vitz-hero`: `1536x1024` (from `Mazda-demio - hero.png`)

### Replace Before Launch (Source and Permission Unconfirmed)
- `theory-board` (`assets/theory-board.jpg`, `1920x1200`): source and permission unconfirmed.
- `driving-simulator` (`assets/driving-simulator.jpg`, `5801x3554`): source and permission unconfirmed.
- `defensive-driving` (not yet in `assets/`, optional in script): source and permission unconfirmed.
- `ntsa-certified` (`assets/ntsa-certified.jpg`, `192x192`): source and permission unconfirmed.

---

## 7. Open Questions (TODOs)
1. Confirm Class B (Saloon car) fee (currently `"Call for a quote"`).
2. Confirm main phone number (`0713 636 664` vs `0791 839 115` in AI-generated signs).
3. Supply `assets/Motorbike-hero.png` (clean motorbike hero photo) for Class A hero slide & course photo.
4. Supply real fleet, office, and instructor photos to replace AI-generated images.
5. Fill hidden config fields when available: `minimum_age`, `duration_per_class`, `instalment_terms`, `mpesa_paybill`, `class_videos`, `google_review_link`.

---

## 8. Roadmap (Future Phases — Do NOT Build Now)
- **Phase 2**: Enquiry/booking form saved to DB + Filament admin panel.
- **Phase 3**: Student accounts, lesson scheduling, M-Pesa Daraja payments, progress tracking.

---

## 9. Session Checklist

### Done
- [x] Initialized repo, `PROJECT_BRIEF.md`, IDE pointers, Laravel 13 (`site/`), image pipeline, and initial Phase 1 draft
- [x] Redesigned homepage layout & motion: split hero, 4-tile class picker, "Where are you starting from?" panels, fees table, alternating paper/dark-green courses, 4x2/2x2 fleet grid, how-it-works + Why Shujaa paragraph, enrol-to-WhatsApp form, FAQ accordion, Find us, and mobile fixed Call/WhatsApp bar
- [x] Added `Motorbike-hero.png`, `theory-board.jpg`, `driving-simulator.jpg`, `ntsa-certified.jpg` (and optional `defensive-driving` hook) to `optimize-images.mjs`, placed them in the requested sections, listed the 4 under "Replace Before Launch", and verified 1366px & 375px screenshots

### Next
- [ ] Supply `defensive-driving` image in `assets/` and re-run `npm run images`
- [ ] Replace unconfirmed-source images (`theory-board`, `driving-simulator`, `defensive-driving`, `ntsa-certified`) before launch
- [ ] Resolve Open Questions in Section 7 with client (Class B fee, main phone number, real fleet/office/instructor photos, hidden config fields)
- [ ] Phase 2: Enquiry/booking form saved to DB + Filament admin panel (do not start until Phase 1 review is approved)
