# Assignment 1 — Web Foundations, PHP/MySQL, HTTP Analysis & Source Review

Start from the unified portal at [index.html](index.html) (styled with [assets/theme.css](assets/theme.css)).

## Project Structure

### 1. Basic HTML Pages (`part1_html/`)
- [01_profile_lists.html](part1_html/01_profile_lists.html) — Unordered, ordered, nested, and description lists + DevTools console exercises
- [02_course_schedule_table.html](part1_html/02_course_schedule_table.html) — Tables (`thead`, `tbody`, `tfoot`, `colspan`, `rowspan`)
- [03_get_search_form.html](part1_html/03_get_search_form.html) — `method="GET"` form with query string parameter preview
- [04_post_registration_form.html](part1_html/04_post_registration_form.html) — `method="POST"` registration form with HTML5 validation & hidden fields
- [05_feedback_combined.html](part1_html/05_feedback_combined.html) — Combined GET/POST forms, comparison table, lists, and console snippets
- [DEVTOOLS_GUIDE.md](part1_html/DEVTOOLS_GUIDE.md) — Step-by-step DevTools Elements inspection & Console modification guide

### 2. PHP Scripting & MySQL (`part2_php/`)
- [README.md](part2_php/README.md) — XAMPP (Windows), WAMP, and LAMP (Linux) setup + MySQL import guide
- [index.php](part2_php/index.php) — Styled navigation hub for all PHP scripts and forms
- [\_layout.php](part2_php/_layout.php) — Shared PHP header/navigation/terminal output layout helper
- **10 Basic PHP Scripts:** `01_variables_types.php` through `10_file_form_helpers.php`
- [get_post_practice.php](part2_php/get_post_practice.php) — Side-by-side `$_GET` and `$_POST` handler
- [database.sql](part2_php/database.sql) & [db_connect.php](part2_php/db_connect.php) — MySQL schema (`web_sec_lab`) & PDO connection
- [login.php](part2_php/login.php), [register.php](part2_php/register.php), [dashboard.php](part2_php/dashboard.php), [logout.php](part2_php/logout.php) — Session-based login flow backed by MySQL

### 3. Web Request/Response & Burp Suite (`part3_http_lab/`)
- [burp_lab.php](part3_http_lab/burp_lab.php) — PHP target echoing headers, cookies, GET, POST, and JSON payloads
- [local_http_lab.py](part3_http_lab/local_http_lab.py) — Zero-dependency Python HTTP server fallback (`http://127.0.0.1:8081`)
- [BURP_SUITE_GUIDE.md](part3_http_lab/BURP_SUITE_GUIDE.md) — Walkthrough for intercepting requests, modifying GET/POST parameters, observing cookies/tokens, and analyzing HTTP headers

### 4. Source Code Analysis (`part4_source_analysis/`)
- [analyzer.py](part4_source_analysis/analyzer.py) — Python CLI tool to extract HTML comments, hidden inputs, form actions/validation, and technology clues
- [practice_target.html](part4_source_analysis/practice_target.html) — Styled local HTML practice target (`AcmeSec Demo Portal`)
- [SOURCE_ANALYSIS_REPORT.md](part4_source_analysis/SOURCE_ANALYSIS_REPORT.md) — View Page Source + Wappalyzer guide and 10-website analysis table
