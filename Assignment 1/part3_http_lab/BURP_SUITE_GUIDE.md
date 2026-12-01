# Part 3: Understanding HTTP Request/Response with Burp Suite

## Target Lab Options
- **With XAMPP:** Open `http://localhost/assignment1/part3_http_lab/burp_lab.php`
- **Without XAMPP (Python fallback):** Run `python part3_http_lab/local_http_lab.py` and open `http://127.0.0.1:8081/`

> **Localhost Proxy Tip:** Modern browsers bypass proxies for `localhost` / `127.0.0.1` by default.
> - **Easiest option:** Use Burp Suite's built-in **Open Browser** button under **Proxy -> Intercept** (it routes traffic automatically, and for `127.0.0.1` you can access your machine's LAN IP or configure proxy bypass rules).
> - **Firefox option:** Configure Manual Proxy (`127.0.0.1:8080`) in Firefox Settings and ensure `network.proxy.allow_hijacking_localhost` is `true` in `about:config`.

---

## Exercise 1: Intercept HTTP Requests
1. Launch **Burp Suite Community Edition** -> **Temporary Project** -> **Start Burp**.
2. Go to **Proxy -> Intercept** and toggle **Intercept is on**.
3. Open the lab page in the proxied browser and refresh (`F5`).
4. Inspect the raw HTTP request paused in Burp:
   - Request line: `GET /... HTTP/1.1`
   - Headers: `Host`, `User-Agent`, `Accept`, `Cookie`
5. Click **Forward** to release the request, then inspect the completed entry in **Proxy -> HTTP history**.

## Exercise 2: Modify GET & POST Parameters in Real Time
1. **GET Tampering:**
   - With **Intercept is on**, submit the GET form (`item=security-handbook&discount=10`).
   - In Burp's raw request editor, change `discount=10` to `discount=90` (or `item=modified-by-burp`).
   - Click **Forward** and verify the server page displays the modified GET parameters.
2. **POST Tampering:**
   - Submit the POST checkout form (`price=100&role=standard_user&product=Pro+Lab+Pass&quantity=1`).
   - Locate the body at the bottom of the intercepted request (below the blank line).
   - Change `price=100` to `price=1` and `role=standard_user` to `role=admin`.
   - Click **Forward** and observe how client-side hidden fields can be altered unless validated server-side.

## Exercise 3: Observe Cookies & Session Tokens
1. Clear cookies or open a fresh session and visit the lab page (or `part2_php/login.php`).
2. In **Proxy -> HTTP history**, click the first `200 OK` response and inspect **Response Headers**:
   - Look for `Set-Cookie: lab_session=...; Path=/; HttpOnly; SameSite=Lax` (and `PHPSESSID=...` in PHP).
3. Click the next request to the same host and inspect **Request Headers**:
   - Observe the browser automatically sending `Cookie: lab_session=...`.
4. Note the security flags: `HttpOnly` blocks `document.cookie` access in JavaScript; `SameSite=Lax` helps mitigate CSRF.

## Exercise 4: Analyze HTTP Headers
Send a request to **Proxy -> HTTP history** -> right-click -> **Send to Repeater** (`Ctrl+R`), then test and document:
- `User-Agent`: Identifies client browser/OS; try changing it in Repeater to `CustomSecurityLab/1.0` and check the echoed output.
- `Content-Type`: Observe `application/x-www-form-urlencoded` on standard HTML POST form submissions.
- `Host`: Specifies the target virtual host (`localhost` / `127.0.0.1`).
- Response headers (`Content-Type`, `Content-Length`, `Cache-Control`, `X-Lab-Mode`, `Server`, `X-Powered-By`): Notice what technology details the server reveals.
