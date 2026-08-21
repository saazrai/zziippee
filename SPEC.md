# SPEC — ZZIIPPEE DIGITAL LLP Brand Site

_Draft: 2026-08-21. Greenfield static site for the parent company brand. Learning platform SaazAcademy reviewed alongside._

> **Architecture: 9/10 — approved. Content/positioning: revised to sit the site as an established enterprise cybersecurity consultancy with a learning platform, not a training-company marketing site.**

---

## 1. Purpose & Scope

A **static marketing brand site** for **ZZIIPPEE DIGITAL LLP** — the legal entity behind SaazAcademy / SecureStart™. It positions the company as a provider of **cybersecurity consulting and training** services, delivered **online or onsite**. It is the _corporate_ face; SaazAcademy (`../saazacademy`) remains the _product_ face (cert-exam e-learning).

**In scope:** Home, Services, Expertise, About, Experience, Contact, **Privacy Policy (`/privacy`)**.

**Out of scope:** auth, payments, learn hub, admin, any e-learning logic. No Laravel dependency in the build. Terms & Conditions can wait unless there is a business/legal requirement.

### Non-goals

- Not a landing page for a single course.
- Not a documentation site.
- Not a web app (no SPA, no state, no API in the build).
- No fabricated, placeholder, or generic testimonials (§3.6).
- No Vue in the build — everything is Astro (§10).

---

## 2. Relationship to SaazAcademy

|        | ZZIIPPEE brand site                   | SaazAcademy (`../saazacademy`)   |
| ------ | ------------------------------------- | -------------------------------- |
| Role   | Corporate / B2B services face         | Product / B2B2C e-learning       |
| Stack  | Astro static site (see §4)            | Laravel 13 + Vue 3 + Inertia     |
| Host   | Corporate site at root `zziippee.com` | `academy.zziippee.com` subdomain |
| Shared | **Design tokens only** (see §5)       | same                             |

**Keep it a separate repo.** Do not build inside the Laravel monolith. The only thing borrowed from SaazAcademy is the _design language_ — brand blue, type, dark mode, spacing — captured as a documented token contract (§5) so the two brands stay visually aligned without a code coupling.

**SaazAcademy stays subordinate, and is referenced once.** Instead of repeatedly saying "parent brand behind SaazAcademy," the site has one polished section — **"Learning powered by SaazAcademy"** (§3.1) — that reads roughly:

> Our training capabilities are supported by SaazAcademy, ZZIIPPEE DIGITAL's cybersecurity learning platform for structured certification and competency development.

followed by a cross-sell CTA: **Explore SaazAcademy →**. This creates cross-selling without confusing the two brands.

> Target architecture (§7): `zziippee.com` = corporate site, `academy.zziippee.com` = SaazAcademy. If moving the existing SaazAcademy production domain is operationally inconvenient now, it can be staged later — but this is the target.

---

## 3. Pages & Information Architecture

Single nav, consistent across all pages (desktop):

```
ZZIIPPEE DIGITAL LLP
[Services]  [Expertise]  [Experience]  [About]  [SaazAcademy]      |   [Book a Consultation]
```

No "Home" in the nav — the logo returns home. **Contact is not a desktop nav item** (its action is redundant with the persistent "Book a Consultation" CTA); on mobile it appears as a menu item alongside the CTA. FAQ lives near the bottom of Services or Contact, not as prime nav.

### 3.1 Home (`/`)

Tell a single, simple B2B story:

```
Cybersecurity Consulting & Training
↓
Enterprise credibility
↓
Consulting | Training
↓
GRC · Architecture · Cloud Security · AppSec · AI Security
↓
How we engage: Online & Onsite
↓
Experience / clients / testimonials
↓
SaazAcademy learning platform
↓
Book a Consultation
```

Section order (top to bottom):

1. **Hero** — eyebrow ("Cybersecurity Consulting & Training") → headline → 1-line subhead → primary CTA ("Book a Consultation"), secondary CTA ("Explore our services"). Brand-blue glow backdrop (mirrors SaazAcademy `Index.vue` hero).
2. **Client / credibility strip** — trusted-by logos/names (approved clients only; approval model in §8). Credibility outranks the "how it works" strip.
3. **Services** — two cards: _Consulting_ and _Training_, each linking to its page.
4. **Why ZZIIPPEE** — why a buyer chooses this consultancy (depth of expertise, enterprise delivery, SaazAcademy-backed training).
5. **Engagement model** — how we engage: **Online & Onsite**. The Discover → Deliver → Harden strip lives here, _after_ credibility, not before it.
6. **Selected experience / testimonials** — approved experience (approval model in §8) + approved testimonials (§3.6).
7. **Learning powered by SaazAcademy** — the single subordinate cross-sell section (§2).
8. **Closing CTA** band — "Book a Consultation."

### 3.2 Services (`/services`)

**Services = what clients can engage ZZIIPPEE to do.** The two pillars, each with Online/Onsite delivery.

| Pillar                          | Examples                                                                                                                                                              |
| ------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Advisory & Consulting**       | Security program strategy, board/advisory engagement, security roadmaps, regulatory guidance (NIST, ISO 27001, PCI-DSS, Privacy Act, Cyber Security Act, Essential 8) |
| **Assessments & Reviews**       | Gap analysis, control assessments, security architecture reviews, cyber resilience assessment, AI risk assessment                                                     |
| **Corporate Training**          | Enterprise upskilling, role-based training, executive/security-leadership workshops, certification prep                                                               |
| **Workshops**                   | Hands-on technical workshops, custom security workshops, AI governance workshops                                                                                      |
| **Security Awareness Programs** | Organization-wide awareness programs                                                                                                                                  |

Each offering: title, 2–3 sentence description, "Online / Onsite" tag, link to Contact. The full list lives in `src/data/services.ts` (§8).

### 3.3 Expertise (`/expertise`)

**Expertise = the domains in which ZZIIPPEE has capability.** This is the specialist-consultancy positioning — a distinct page from Services, not a second version of it.

| Domain                                  | Resume-backed depth                                                                                                                             |
| --------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------- |
| **Governance, Risk & Compliance (GRC)** | NIST, ISO 27001, PCI-DSS, Privacy Act, Cyber Security Act, Essential 8, High Security Protection; security governance and compliance frameworks |
| **Security Architecture**               | Enterprise security architecture, SaaS/on-prem/cloud transformation, multi-cloud design                                                         |
| **Cloud Security**                      | AWS, Azure, GCP; hybrid multi-cloud security; cloud security posture                                                                            |
| **Application Security / Secure SDLC**  | DevSecOps, CI/CD security, threat modeling, secure-by-design                                                                                    |
| **AI Security & Governance**            | AI governance frameworks, AI risk assessments, secure AI architecture, AI threat modelling, responsible AI controls, AI security training       |
| **Cybersecurity Leadership**            | Security program delivery and roadmaps, board-level advisory, security as a business enabler                                                    |

The full list lives in `src/data/expertise.ts` (§8).

### 3.4 About Us (`/about`)

- Mission / what the company is (ZZIIPPEE DIGITAL LLP as a cybersecurity consultancy).
- Why cybersecurity / the gap in the market.
- **Credentials & approach** — the company's leadership brings 25+ years of CISO/CTO-level experience leading security at global enterprises (financial services, telecommunications), with hands-on depth across governance, architecture, cloud, and AI security. Certifications held: CISSP, CISM, CEH, CHRM, VCP, ITIL, Prince2. (Company attribution only — see §12 decision.)
- **"Learning powered by SaazAcademy"** section (§2) — the one subordinate cross-sell.

### 3.5 Experience (`/experience`)

Promoted from optional to a **planned** page. For enterprise buyers, demonstrated organizational experience is stronger than testimonial cards.

- A lead line such as: _Trusted cybersecurity training and consulting experience across global enterprises._
- Approved customer logos / names (approval model in §8).
- Optional case studies when content is approved.

### 3.6 Testimonials

**No fabricated, placeholder, or generic testimonials.** The section is **hidden until approved testimonials exist** (data-driven — the component renders nothing when the dataset is empty, so the architecture is ready before content is). Artificial-looking testimonials reduce trust for a cybersecurity consultancy more than having none (§3.6).

### 3.7 Contact (`/contact`)

- Short intro.
- Contact form — see §6. Fields: name, email, organization, service interest (select: Consulting / Training / Both / Other), message.
- **Privacy acknowledgement:** a line such as _"By submitting this form, you acknowledge our Privacy Policy."_ with a link to `/privacy`.
- Alternate contact (email) + optional location.

### 3.8 Privacy Policy (`/privacy`)

A utility/legal page (in scope per §1). Placed in the **footer**, not in primary navigation. Sets out how contact-form PII is handled. Terms & Conditions can wait.

### 3.9 FAQ

Initial version lives near the bottom of Services or Contact, not as a top-level nav item. Promote to its own page if it grows.

---

## 4. Tech Stack

**Primary recommendation: Astro + Tailwind CSS v4.**

Why Astro for a marketing static site:

- **Zero-JS by default** — no client bundle shipped unless a component opts in. Fast LCP / SEO for a content site.
- **Content-first, but not over-engineered** — for ~10–15 services, plain typed TypeScript data is cleaner than Content Collections (see §8). Use Content Collections only when creating substantial individual service/case-study pages.
- **Native Tailwind v4** — consume the SaazAcademy tokens directly.
- **Tiny interactive bits** — contact-form validation, mobile nav with vanilla JS. No framework weight. (Testimonials, when they exist, render as a static responsive grid — no carousel, to avoid added JS and accessibility complexity.)
- **Cheap hosting** — deployable anywhere static files are served (see §7).

**Fallback (zero build):** plain HTML/CSS/JS if the stakeholder wants no tooling at all. Trade-off: no component reuse, manual visual consistency. Recommend only if Astro is rejected.

**Rejected options:** Next.js static export (overkill, React runtime), Vue/Inertia (drags in the Laravel build), WordPress/CMS (maintenance burden for a static need).

### Tooling

- Package manager: npm.
- Lint/format: Prettier (match SaazAcademy `.prettierrc` style — 4-space indent, single quotes).
- Deploy preview: `astro dev`; production: `astro build` → `dist/` (static files).

---

## 5. Design Tokens (shared with SaazAcademy)

Reuse the **exact** SaazAcademy design language — do not invent a new palette. Canonical source is `../saazacademy/docs/DESIGN_SYSTEM.md`.

| Token                     | Value                                      | Usage                                       |
| ------------------------- | ------------------------------------------ | ------------------------------------------- |
| Brand accent (primary)    | `#0171e3` (blue 600)                       | Primary CTAs, active accents, hero glow     |
| Brand dark accent         | `brand-700` hover                          | CTA hover                                   |
| Typeface                  | **Instrument Sans** (Bunny Fonts)          | Body + headings, `font-sans`                |
| Reading width (prose)     | `max-w-prose` / ~680px                     | Legal, About, service descriptions          |
| Content container (pages) | `max-w-6xl`                                | Page sections                               |
| Radius                    | `rounded-lg` / `rounded-full` for CTAs     | Cards vs. pill buttons                      |
| Dark mode                 | `.dark` class on `<html>`                  | Semantic token classes switch automatically |
| Spacing                   | Tailwind default scale (4/8/16/24/48/96px) | Section padding `py-24`, gaps `gap-*`       |

### Contrast & accessibility (carry over from the design system)

- Primary CTA = `bg-brand-600 text-white` (4.70:1).
- Secondary text on a muted fill = `text-foreground/70`, **not** `text-muted-foreground` (fails AA in light mode).
- Interactive labels ≥ `text-sm`; `text-xs` only for non-operable metadata.
- 44px minimum touch targets.
- Respect user color scheme; ship both light and dark.

### Theme toggle (light/dark)

**Current state (as of this draft): the dark theme is built but inert.** `theme.css` already defines a full `.dark` token set, `app.css` wires up `@variant dark (&:where(.dark, .dark *))`, and `BaseLayout.astro` already accepts a `dark?: boolean | string` prop that adds the `.dark` class to `<html>`. None of that is connected to anything a visitor can trigger — no page passes the prop, there's no toggle control, and nothing reads `prefers-color-scheme`. Previewing it (by adding `.dark` to `<html>` manually) confirms the tokens themselves render well; the only missing piece is the runtime toggle described below.

**Decision: light is the default; dark is opt-in via toggle, not forced.** This is a B2B consulting site (procurement/CISO audience, long-form regulatory copy, content that ends up screenshotted into decks and PDFs) — that's a different context from SaazAcademy's dashboard/learning-tool audience, where dark-by-default fits. Don't copy SaazAcademy's behavior of forcing dark regardless of system preference; respect the visitor's OS setting instead.

Required behavior:

1. **Initial theme resolution**, in priority order: (a) an explicit prior choice in `localStorage`, (b) `prefers-color-scheme: dark`, (c) fall back to light. No stored preference + light system preference = light. No stored preference + dark system preference = dark.
2. **No flash of wrong theme.** Resolve and apply the `.dark` class via a small **synchronous, inline** script in `BaseLayout`'s `<head>` (not `defer`/`async`/`type="module"`) that runs before first paint — don't rely on a component-level script that fires after hydration/render.
3. **Persistence key:** use `theme` in `localStorage`, with values `'light' | 'dark'` — this matches the key SaazAcademy's own production toggle already uses, so the two sibling sites stay consistent even though they don't share code.
4. **Toggle control:** a sun/moon icon button in `Header.astro`, present in both the desktop nav and the mobile menu. Clicking it flips `.dark` on `<html>`, writes the new value to `localStorage`, and swaps the icon — no page reload. `aria-label` must reflect the action available (e.g. "Switch to dark theme" / "Switch to light theme"), and it needs a visible focus ring and a real button element (not a div).
5. **Transition:** `theme.css` already has a 200ms color/background/border transition on `*` for exactly this purpose — keep it, don't add a second one.
6. **Relationship to the existing `dark` prop:** treat `BaseLayout`'s `dark` prop as a static/per-page override only (e.g. for internal preview or a future dark-only page), not the mechanism real visitors use. The header toggle is what visitors interact with and takes priority at runtime.

**Hard blocker — fix before wiring the toggle:** `public/logo.png` is an RGB PNG with a baked-in white background (no alpha channel — confirmed via `file public/logo.png`). In dark mode it currently renders as a white box behind the logo in both the header and footer. Replace it with a transparent-background PNG or SVG (or an explicit dark-mode logo variant) before shipping the toggle, or the very first thing a visitor sees after switching themes is broken.

### Fonts note

Instrument Sans loads via Bunny Fonts in SaazAcademy's `app.blade.php`. For the static site, load it via a `<link>` in the Astro `<head>` with the same font display setting. Confirm Bunny Fonts usage is permitted / add the webfont files to the repo if offline hosting is required.

---

## 6. Contact Form — `POST /api/contact`

The static Astro build has **no server-side form processor**, so form submissions require an external endpoint, serverless function, or form service. The **recommended** handler (§6.1) is a small unauthenticated endpoint on the company's own infrastructure. Because it is public, it needs its own hardening — it does **not** reuse app auth/spam protection.

### 6.1 Handler options

- **[Recommended] Small endpoint on the company's own infrastructure** — keeps PII within systems that already have `PIIRedaction`, audit, and Brevo mail; the parent company's email domain stays on the form action.
- Form service — Formspree / Getform. Fastest, zero backend, but sends PII to a third party.
- Host serverless forms — if the static host offers form handling (e.g. Netlify Forms, Vercel Serverless Functions).

### 6.2 API contract — security & behaviour

`POST /api/contact`

| Concern            | Requirement                                                                                                                                                                                                                                                    |
| ------------------ | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Validation         | Server-side validation of every field; reject empty / malformed input before processing.                                                                                                                                                                       |
| Rate limiting      | Per-IP rate limiting (e.g. a few submits per minute) to blunt abuse.                                                                                                                                                                                           |
| Bot protection     | Honeypot field always; Turnstile (Cloudflare) or equivalent once abuse appears.                                                                                                                                                                                |
| Origin validation  | Validate the expected `Origin`/`Referer` **where present** as defense-in-depth. **Do not treat CORS as bot or CSRF protection** — bots can call the API directly without a browser. The real abuse controls are rate limiting + honeypot + optional Turnstile. |
| Payload size       | Enforce a hard request-body size limit.                                                                                                                                                                                                                        |
| User-supplied HTML | **Never** render or store user-supplied HTML; treat all input as text.                                                                                                                                                                                         |
| Logging            | Minimal logging of submitted PII; log only what is needed for abuse review (IP, timestamp, coarse fields).                                                                                                                                                     |
| Mail               | Send via a **mail queue** (Brevo transport), not inline, so a mail outage can't fail the request.                                                                                                                                                              |
| Responses          | Generic success/error JSON — no details about what was/wasn't sent, no leaked PII.                                                                                                                                                                             |
| No secrets         | No keys, credentials, or unredacted PII in responses, logs, or serialized state.                                                                                                                                                                               |

---

## 7. Hosting & Domain

**Target architecture: corporate site at the root.**

```
zziippee.com              →  ZZIIPPEE corporate site
├── Consulting
├── Training
├── AI Security
├── Experience
└── academy.zziippee.com  →  SaazAcademy
```

This gives the cleanest long-term brand hierarchy: the corporate identity at the root, SaazAcademy as a subdomain.

- **If moving the existing SaazAcademy production domain is operationally inconvenient now**, it can be staged later — but `zziippee.com` (corporate) + `academy.zziippee.com` (SaazAcademy) is the target.
- **Host:** any static host — Netlify / Vercel / Cloudflare Pages / GitHub Pages / a static folder on the existing Laravel Cloud server. Recommend the one that already serves the company's other assets to keep billing/DNS consolidated.

**Repo:** new git repo at `/Users/saaz/Projects/zziippee` (currently empty, not yet a repo). Initialize fresh (do not initialize inside the SaazAcademy repo).

---

## 8. Content Model — plain typed TypeScript data

For ~10–15 services, **plain typed TypeScript data is cleaner than Astro Content Collections / MDX.** Reach for Content Collections only when creating substantial individual service- or case-study pages.

> **Provisional content.** The services/expertise/credentials text below is derived from Saaz Rai's resume (for reference only). It is a starting point — confirm, trim, and rewrite copy before publishing. No personal contact details, personal email, or home address from the resume should appear on the corporate site.

```ts
// src/data/services.ts — the two pillars + their offerings
export const services = [
  { id: 'consulting', title: 'Consulting', summary: '…', links: ['/expertise'] },
  { id: 'training', title: 'Training', summary: '…', links: ['/expertise'] },
]

// src/data/expertise.ts — expertise areas grouped under each pillar
export const expertise = {
  consulting: [
    { id: 'grc', title: 'Cybersecurity Governance & Risk', delivery: ['online', 'onsite'], summary: '…' },
    { id: 'arch', title: 'Security Architecture & Design', delivery: ['online', 'onsite'], summary: '…' },
    { id: 'cloud', title: 'Cloud Security', delivery: ['online', 'onsite'], summary: '…' },
    { id: 'appsec', title: 'Application Security / Secure SDLC', delivery: ['online', 'onsite'], summary: '…' },
    { id: 'ai', title: 'AI Security & Governance', delivery: ['online', 'onsite'], summary: '…' },
    { id: 'assess', title: 'Security Assessments', delivery: ['online', 'onsite'], summary: '…' },
  ],
  training: [
    { id: 'enterprise', title: 'Enterprise Cybersecurity Training', delivery: ['online', 'onsite'], summary: '…' },
    { id: 'awareness', title: 'Security Awareness', delivery: ['online', 'onsite'], summary: '…' },
    { id: 'rolebased', title: 'Role-Based Training', delivery: ['online', 'onsite'], summary: '…' },
    { id: 'exec', title: 'Executive / Leadership Workshops', delivery: ['online', 'onsite'], summary: '…' },
    { id: 'cert', title: 'Certification Training', delivery: ['online', 'onsite'], summary: '…' },
    { id: 'custom', title: 'Custom Workshops', delivery: ['online', 'onsite'], summary: '…' },
  ],
}
```

**AI Security & Governance** is a **first-class expertise area** (consulting, with corresponding training), not an afterthought — an explicit capability for enterprise clients:

- AI governance frameworks
- AI risk assessments
- Secure AI architecture
- AI threat modelling
- Responsible AI controls
- AI security training

```ts
// src/data/testimonials.ts — empty array until APPROVED testimonials exist;
// the section renders nothing while empty.
export const testimonials: Array<{ quote: string; name: string; role: string; org: string }> = []

// src/data/clients.ts — approved customer logos/names for the Experience strip.
// Production rendering must require the appropriate approval flag; a delivered
// engagement does not imply permission to display a logo or reference.
export const clients: Array<{
  name: string
  logo?: string
  logoApproved: boolean
  publicReferenceApproved: boolean
}> = []
```

---

## 9. SEO & Meta

- `<meta charset="utf-8" />` as the **first** element in `<head>`, before `<title>`. (Was missing in an earlier draft — without it the browser mis-guesses the encoding and every em dash / `©` in the copy renders as mojibake, e.g. `â€"`. Fixed 2026-08-21; don't drop it.)
- Semantic HTML (`<header>`, `<nav>`, `<main>`, `<section>`, `<footer>`), one `<h1>` per page.
- Per-page `<title>` + meta description (mirror SaazAcademy's pattern).
- `ZZIIPPEE DIGITAL LLP` as the brand in title/footer copyright.
- **Structured data (JSON-LD):** `Organization` on the home page; `WebSite` (with a SearchAction) on the site; `Service` where appropriate; `BreadcrumbList` on internal pages. Add article/case-study schema later if those pages are added.
- Canonical links, Open Graph + Twitter card tags, sitemap + robots.txt on build.
- Cross-brand link to SaazAcademy from the About page and a footer link — without code coupling.
- OpenGraph + sitemap/robots validated against the quality gates (§11).

---

## 10. Project Layout (Astro)

Everything is Astro — no Vue introduced merely because SaazAcademy uses Vue. One of the architecture's main benefits is avoiding unnecessary client JS.

```
zziippee/
├─ astro.config.mjs
├─ package.json
├─ tsconfig.json
├─ .prettierrc
├─ public/                # robots.txt, favicon, static assets
├─ src/
│  ├─ layouts/
│  │  └─ BaseLayout.astro   # header/nav/footer; dark-mode toggle spec'd in §5 but not yet built
│  ├─ components/
│  │  ├─ Header.astro
│  │  ├─ Footer.astro
│  │  ├─ Hero.astro
│  │  ├─ ServiceCard.astro
│  │  ├─ TestimonialCard.astro
│  │  ├─ ExperienceLogo.astro
│  │  └─ CTA.astro
│  ├─ pages/
│  │  ├─ index.astro            (Home)
│  │  ├─ services.astro
│  │  ├─ expertise.astro
│  │  ├─ about.astro
│  │  ├─ experience.astro
│  │  └─ contact.astro
│  ├─ data/
│  │  ├─ services.ts
│  │  ├─ expertise.ts
│  │  ├─ testimonials.ts
│  │  └─ clients.ts
│  ├─ styles/
│  │  └─ app.css                # SaazAcademy brand tokens re-declared here
│  └─ lib/
│     └─ contact.ts             # contact-form validation (client)
└─ dist/                       # build output (static)
```

**Token sharing:** `src/styles/app.css` re-declares the brand tokens from §5 (documented as "mirror of `../saazacademy/resources/css/theme.css`"). A one-line comment points back to the canonical source so future token changes are made in SaazAcademy and mirrored here.

---

## 11. Quality Gates

- Prettier clean (`prettier --check`).
- Builds clean (`astro build`, no warnings).
- **Lighthouse:** Performance ≥ 95, Accessibility ≥ 95, **SEO ≥ 95**.
- **WCAG 2.2 AA** throughout.
- **Core Web Vitals** targeted (not just a Lighthouse score).
- **Keyboard-only navigation** works end-to-end.
- **Visible focus states** on every interactive element.
- **`prefers-reduced-motion`** respected (animations defer).
- **No horizontal overflow at 320px**; responsive checks at **375 / 768 / 1024 / 1440**.
- **OpenGraph** tags validated (render correctly when shared).
- **sitemap + robots.txt** validated.
- **Broken-link check** across all pages.
- **404 page** present and sensible.
- **Contact form**: client-side + server-side validation; abuse / rate-limit test passes.
- **No secrets** in the static build (no keys, PII, or config shipped).
- Both light and dark verified on ≥1 page each.

---

## 12. Open Decisions (need stakeholder input)

1. **Contact form handler** (§6): company-owned endpoint vs form service vs host forms. _(Recommended: company-owned endpoint.)_
2. **Analytics** — an explicit decision, not something that appears accidentally during implementation. Options: **none initially** vs **privacy-friendly analytics** (e.g. Plausible, Fathom) vs **GA4**. Track CTA clicks, contact form starts/submissions, SaazAcademy outbound clicks, Services → Contact conversion, traffic sources, popular expertise areas. Pick one up front.
3. **Content confirmation**: confirm/trim the service & expertise areas in §3.2 / §3.3, and the engagement model wording.
4. **Experience content**: approved client logos/names (with `logoApproved` / `publicReferenceApproved`) and approved testimonials — when available.
5. **Stakeholder name for CTAs** ("Book a Consultation" vs an alternative).
6. **Domain cutover timing** (§7): target `zziippee.com` + `academy.zziippee.com`, or stage the SaazAcademy move later.

---

## 13. Suggested Build Order

1. Scaffold Astro + Tailwind, wire brand tokens, verify light/dark.
2. `BaseLayout` (nav/footer/dark toggle) + Home hero.
3. Services + Expertise pages (data-driven).
4. About + Experience (logo wall; testimonials section stays hidden until approved).
5. Contact + `POST /api/contact` handler.
6. SEO/meta/sitemap, accessibility pass, deploy.
