# Browser DevTools & Console Practice Guide (Part 1)

Use these steps with the 5 HTML pages in `part1_html/`:

## 1. Inspect HTML Elements (Elements / Inspector Tab)
1. Open `01_profile_lists.html` in Chrome, Edge, or Firefox.
2. Press `F12` (or `Ctrl + Shift + I`, or right-click any element -> **Inspect**).
3. In the **Elements** panel:
   - Expand `<ul id="skills-list">` and `<ol id="workflow-steps">` to inspect nested `<li>` nodes.
   - Double-click an attribute (such as `class` or `value`) or text node to edit it live in the Elements tree.
   - Check the **Styles** and **Computed** panes to view margins, padding, borders, and CSS variables (`--primary`).
4. Open `04_post_registration_form.html` and locate the `<input type="hidden">` elements inside `<form id="post-reg-form">`. Notice how hidden fields do not render visually on the page but are visible in the DOM inspector.

## 2. Modify Page Content Using Browser Console
Open the **Console** tab in DevTools and run these commands on the respective pages:

### On `01_profile_lists.html`
```javascript
// Change heading text and style
document.getElementById('main-heading').textContent = 'Updated via Browser Console';
document.getElementById('status-banner').style.backgroundColor = '#fef3c7';

// Append a new list item
const item = document.createElement('li');
item.textContent = 'Added dynamically from DevTools Console';
document.getElementById('skills-list').appendChild(item);
```

### On `02_course_schedule_table.html`
```javascript
// Count rows and update footer total
console.log('Rows:', document.querySelectorAll('#schedule-table tbody tr').length);
document.getElementById('total-hours').textContent = '10 (Edited)';
```

### On `04_post_registration_form.html`
```javascript
// Inspect and tamper with a hidden field client-side before submission
const roleInput = document.querySelector('input[name="role"]');
console.log('Original role:', roleInput.value);
roleInput.value = 'admin';
```

## 3. Observe GET vs POST in DevTools Network Tab
1. Open the **Network** tab in DevTools and check **Preserve log**.
2. Submit the form on `03_get_search_form.html` (`method="GET"`):
   - Notice the parameters appended to the URL (`?query=...&category=...`).
   - Click the request in the Network tab -> **Payload** -> **Query String Parameters**.
3. Submit the form on `04_post_registration_form.html` (when served by PHP/XAMPP or local Python server):
   - Notice the URL stays clean without query parameters.
   - Click the POST request in the Network tab -> **Payload** -> **Form Data** to see parameters in the request body.
