# Top2Ten Asia — AI Editorial, SEO & Architecture Playbook

This file defines mandatory standards for any AI assistant or developer writing articles, Top 10 lists, or features for **Top2Ten Asia** (`https://www.top2tenasia.xyz/`).

---

## 1. Brand Voice & Writing Style (Human-First, Never Robotic)
- **Write like an enthusiastic, knowledgeable K-Drama & K-Pop magazine editor**, not a generic encyclopedia or AI summary.
- **Keep it engaging, lively, and occasionally funny** when the context fits (relatable second-lead syndrome jokes, villain karma satisfaction, chaotic rom-com tropes, unforgettable OST drops)—while staying accurate on cast names, release years, networks, and streaming platforms.
- **Never publish thin/condensed stubs.** Every numbered drama, actor, or song in a listicle **must** get its own dedicated `<h3>`, `.drama-meta` strip, verified image, and **2 rich, readable paragraphs** (plot hook + standout performances + why readers love it / who should watch).
- **Avoid AI clichés:** Never end with robotic templates like *"In conclusion, K-dramas offer something for everyone."* End with genuine reader takeaways, next-watch recommendations, or FAQ boxes.
- **Short, scannable paragraphs:** 2–4 lines per paragraph so 90%+ mobile readers can skim comfortably.

---

## 2. Article Layout & Retention Rules (High Dwell Time + Low Bounce Rate)
1. **Recap tables ALWAYS go at the BOTTOM:**
   - Never put the *"At a Glance"* summary table before item `#1`. Readers should scroll through all full entries first, then use the bottom `.drama-schedule-table` as a quick bookmark/recap.
2. **Every item needs a verified local `.webp` or `.jpg` image:**
   - Wrap each item's image in `<span class="image featured"><img src="..." alt="Descriptive Title Cast Keywords" loading="lazy" decoding="async" /></span>`.
   - Use `fetchpriority="high"` ONLY on the top hero/cover image; use `loading="lazy" decoding="async"` on all images below the fold.
   - Always verify that every `<img src>` resolves cleanly to an existing file in `assets/` or `article/assets/`.
3. **Aggressive Internal Linking & Quiz Funnel:**
   - Include **3–5 natural contextual internal links** inside the article body pointing to related Top2Ten Asia actor rankings, year-by-year lists, genre guides, and news spotlights.
   - Promote the interactive quiz (`includes/quiz-promo-box.php`) inside featured articles before the bottom recap table (setting `$quiz_promo_deck` to `'kdrama2026'`, `'classics'`, `'kpop'`, `'hard'`, or `'mixed'`). Older pages automatically receive it at the bottom via `single-article-layout-split.php` / `read-next-box.php`.
4. **Views, Reactions & Navigation Registration:**
   - Every article/Top 10 PHP page MUST define `$article_slug` cleanly and include `includes/article-views.php` + `includes/article-stats-bar.php`.
   - **Never overwrite live server `article/JSON/Stats.json` or `article/JSON/QuizLeaderboard.json` casually after deployment:** once pushed, exclude both files from routine pushes/uploads so live visitor views, reactions, and quiz leaderboard scores aren't reset.
   - Register every new article in:
     - `article/JSON/articles-index.json` (with plain human description, NEVER raw PHP code!)
     - `article/JSON/Article.json` or `article/JSON/Top10List.json`
     - `sitemap.xml`
     - `rss.php` picks up from `articles-index.json` automatically.

---

## 3. Technical & On-Page SEO Checklist (Rank-First Best Practices)
Every new page MUST satisfy:
- **Include shared foundations:**
  - `includes/analytics.php` in `<head>` (uses `is_production_host()` to avoid polluting GA4 from localhost)
  - `includes/adsense-head.php` in `<head>`
  - `article/header.php` and `includes/site-footer.php`
  - Latest cache-busted stylesheet `article/assets/css/main.css?v=20261226`
- **Title Tag (`<title>`):** 50–62 characters, primary keyword near the front, compelling hook or year (`2026` / `2027` / `Ranked`).
- **Meta Description:** 140–158 characters summarizing value, main stars/titles, and streaming context cleanly (never stuffed, never truncated code).
- **Single `<h1>`** matching search intent, clear `<h3>` hierarchy (`<h2>` / `<h3>` never skipped awkwardly inside sections), descriptive image `alt` attributes.
- **Canonical + Open Graph + Twitter Cards:** Exact clean URL (`https://www.top2tenasia.xyz/...` without `.php`), valid `og:image`.
- **Structured Data (`application/ld+json`):**
  - `Article` schema (`headline`, `description`, `image`, `datePublished`, `dateModified`, `author`, `publisher`, `mainEntityOfPage`)
  - Add `FAQPage` schema + matching `.faq-box` HTML at the bottom of evergreen guides for People Also Ask visibility.

---

## 4. Google AdSense Compliance & Revenue Best Practices
- **Client ID:** `ca-pub-2272028859368526` via `ADSENSE_CLIENT_ID` (`includes/config.php`).
- **Never duplicate** `<script async src="...adsbygoogle.js">` in the body (`includes/adsense-head.php` loads it once in `<head>`).
- **Safe spacing:** Wrap ads in `.content-ads` with clean margins away from interactive buttons (Quiz options, Next buttons, Share/Reaction buttons) so accidental clicks never occur.
- **Never auto-refresh** AdSense slots with JavaScript timers or click handlers on single-page widgets—that violates AdSense policies. Use separate, clean URL navigations (`?deck=...`) for fresh pageviews.
- **Healthy ad density balanced for revenue + reading UX:** Never shrink or cut ad inventory on long-form guides. Space ads naturally every **4–5 full drama entries** (e.g., `4–5` well-spaced units across a 10–15 item guide using `7971452142` below intro, `5516623126` mid-article `in-article` fluid slots between full entries, and `6466798782` before Related Stories). Never stack ads back-to-back without rich content in between.

---

## 5. Performance, Loader & Seasonal Themes
- **Speed first:** Keep JS deferred (`defer`), use `.webp` images whenever possible, avoid heavy external widget scripts, and never let loaders block First Contentful Paint or Googlebot rendering.
- **Event/Seasonal Theme toggle:** Controlled solely via `ACTIVE_SEASON_THEME` in `includes/theme-config.php` (`'christmas_newyear'` or `'none'`). Never hardcode seasonal CSS directly into individual article pages.
