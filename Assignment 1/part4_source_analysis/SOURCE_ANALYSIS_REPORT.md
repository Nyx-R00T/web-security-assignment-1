# Part 4: Source Code Analysis Guide & 10-Website Worksheet

## How to Perform Source Code Analysis
1. **View Page Source:** Open a target website in Chrome/Edge/Firefox and press `Ctrl + U` (or right-click -> **View Page Source**).
2. **Search Source (`Ctrl + F`):**
   - Comments: search `<!--` and `//` or `/*` in inline `<script>` blocks for `TODO`, `FIXME`, staging URLs, emails, or debug notes.
   - Hidden inputs: search `type="hidden"` or `type='hidden'` to inspect tokens, IDs, prices, or roles.
   - Forms & validation: search `<form` to record `action="..."`, `method="GET|POST"`, and input attributes (`required`, `pattern`, `minlength`, `maxlength`, `type`).
3. **Identify Technologies with Wappalyzer:**
   - Install the **Wappalyzer** browser extension (Chrome Web Store / Firefox Add-ons).
   - Visit each website, click the Wappalyzer icon in the browser toolbar, and record detected CMS, web servers, JavaScript frameworks, analytics, CDNs, and backend languages.
4. **Optional CLI Helper (`analyzer.py`):**
   - Run `python part4_source_analysis/analyzer.py part4_source_analysis/practice_target.html` (or pass any `https://...` URL) to automatically extract comments, hidden fields, form actions, validation attributes, and header/HTML tech clues.

---

## 10-Website Source Code Analysis Report Template

> Use public, non-sensitive websites or authorized security practice sites (for example: `https://example.com`, `https://httpbin.org`, `https://www.wikipedia.org`, `https://github.com`, `https://developer.mozilla.org`, `http://testphp.vulnweb.com`, `https://books.toscrape.com`, `https://quotes.toscrape.com`, `https://owasp.org`, `https://www.apachefriends.org`).

| # | Website URL | Wappalyzer Technologies | Hidden Fields Found | Comments / Sensitive Clues | Form Actions &amp; Input Validation |
|---|-------------|-------------------------|---------------------|----------------------------|-----------------------------------|
| 1 | `practice_target.html` (Local Demo) | Static HTML5 (`Meta generator: Assignment1-StaticLab 1.0`) | `csrf_token`, `account_tier` | `TODO` staging endpoint `/api/v1/debug-users`, dev email, `/internal-admin-portal` | `POST /login_process.php` (`required`, `minlength`, `pattern`); `GET /search.php` (`maxlength=100`, `required`) |
| 2 | | | | | |
| 3 | | | | | |
| 4 | | | | | |
| 5 | | | | | |
| 6 | | | | | |
| 7 | | | | | |
| 8 | | | | | |
| 9 | | | | | |
| 10 | | | | | |
