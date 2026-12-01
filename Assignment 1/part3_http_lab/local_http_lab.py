"""Zero-dependency HTTP lab server for practicing Burp Suite without XAMPP."""
import html
import http.cookies
from http.server import BaseHTTPRequestHandler, HTTPServer
import secrets
from urllib.parse import parse_qs, urlparse


def render_page(method, path, query_params, post_params, raw_body, headers, cookies_sent, new_cookie=None):
    header_rows = "".join(
        f"<tr><td><code>{html.escape(k)}</code></td><td><code>{html.escape(v)}</code></td></tr>"
        for k, v in headers.items()
    )
    cookie_rows = "".join(
        f"<tr><td><code>{html.escape(k)}</code></td><td><code>{html.escape(morsel.value)}</code></td></tr>"
        for k, morsel in cookies_sent.items()
    ) or "<tr><td colspan='2'>(none sent yet — reload after first response)</td></tr>"

    note = ""
    if new_cookie:
        note = f"<div class='alert alert-info'><strong>Issued Set-Cookie:</strong> <code>lab_session={html.escape(new_cookie)}</code></div>"

    return f"""<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Part 3: Local Python HTTP Lab</title>
  <style>
    :root {{ --bg:#f1f5f9; --surface:#fff; --text:#0f172a; --muted:#475569; --primary:#2563eb; --border:#e2e8f0; }}
    * {{ box-sizing:border-box; }}
    body {{ margin:0; font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif; background:var(--bg); color:var(--text); line-height:1.6; }}
    .topbar {{ background:linear-gradient(135deg,#0f172a,#1e293b); color:#fff; padding:0.95rem 1.25rem; }}
    .topbar-inner {{ max-width:1100px; margin:0 auto; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.5rem; }}
    .container {{ max-width:1100px; margin:1.5rem auto 3rem; padding:0 1.25rem; }}
    .hero {{ background:linear-gradient(135deg,#0f172a,#1e3a8a 60%,#0284c7); color:#fff; border-radius:14px; padding:1.75rem; margin-bottom:1.25rem; }}
    .hero h1 {{ margin:0.25rem 0 0.4rem; font-size:1.65rem; }}
    .grid-2 {{ display:grid; grid-template-columns:repeat(auto-fit,minmax(320px,1fr)); gap:1.25rem; }}
    .card {{ background:var(--surface); border:1px solid var(--border); border-radius:12px; padding:1.25rem; margin-bottom:1.25rem; }}
    .badge {{ display:inline-block; background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe; padding:0.18rem 0.6rem; border-radius:999px; font-size:0.76rem; font-weight:600; }}
    .alert-info {{ background:#eff6ff; border:1px solid #bfdbfe; color:#1e40af; padding:0.75rem 1rem; border-radius:8px; margin-bottom:1rem; }}
    table {{ width:100%; border-collapse:collapse; font-size:0.9rem; }}
    th, td {{ border-bottom:1px solid var(--border); padding:0.55rem 0.7rem; text-align:left; }}
    th {{ background:#f8fafc; font-size:0.8rem; text-transform:uppercase; color:var(--muted); }}
    pre {{ background:#0f172a; color:#e2e8f0; padding:0.9rem; border-radius:8px; overflow-x:auto; font-size:0.85rem; }}
    code {{ background:#f1f5f9; padding:0.12em 0.35em; border-radius:4px; font-size:0.88em; }}
    label {{ display:block; font-weight:600; font-size:0.88rem; margin-bottom:0.25rem; }}
    input {{ padding:0.55rem 0.7rem; border:1px solid #cbd5e1; border-radius:8px; width:100%; margin-bottom:0.75rem; }}
    button {{ background:var(--primary); color:#fff; border:none; padding:0.6rem 1.15rem; border-radius:8px; font-weight:600; cursor:pointer; }}
  </style>
</head>
<body>
  <header class="topbar">
    <div class="topbar-inner">
      <strong>Part 3 — Local Burp Suite HTTP Lab (Python Fallback)</strong>
      <span class="badge">Method: {html.escape(method)}</span>
    </div>
  </header>

  <main class="container">
    <section class="hero">
      <span class="badge">127.0.0.1:8081</span>
      <h1>HTTP Request &amp; Response Inspector</h1>
      <p><strong>Path:</strong> {html.escape(path)}</p>
    </section>

    {note}

    <div class="grid-2">
      <section class="card">
        <h2>1. GET Form (Tamper in Burp Proxy)</h2>
        <form action="/" method="GET">
          <label>Item <input type="text" name="item" value="security-handbook"></label>
          <label>Discount (%) <input type="number" name="discount" value="10"></label>
          <button type="submit">Send GET</button>
        </form>
      </section>

      <section class="card">
        <h2>2. POST Form (Tamper Hidden Price/Role)</h2>
        <form action="/" method="POST">
          <input type="hidden" name="price" value="100">
          <input type="hidden" name="role" value="standard_user">
          <label>Product <input type="text" name="product" value="Pro Lab Pass"></label>
          <label>Quantity <input type="number" name="quantity" value="1"></label>
          <button type="submit">Send POST</button>
        </form>
      </section>
    </div>

    <div class="grid-2">
      <section class="card">
        <h2>3. Observed HTTP Headers</h2>
        <table><thead><tr><th>Header</th><th>Value</th></tr></thead><tbody>{header_rows}</tbody></table>
      </section>

      <section class="card">
        <h2>4. Observed Cookies</h2>
        <table><thead><tr><th>Cookie</th><th>Value</th></tr></thead><tbody>{cookie_rows}</tbody></table>
      </section>
    </div>

    <section class="card">
      <h2>5. Parsed GET / POST &amp; Raw Body</h2>
      <pre>GET:  {html.escape(repr(query_params))}
POST: {html.escape(repr(post_params))}
RAW:  {html.escape(raw_body or '(empty)')}</pre>
    </section>
  </main>
</body>
</html>"""


class LabHandler(BaseHTTPRequestHandler):
    def _handle(self):
        parsed = urlparse(self.path)
        query_params = parse_qs(parsed.query)

        length = int(self.headers.get("Content-Length", "0") or "0")
        raw_body = self.rfile.read(length).decode("utf-8", errors="replace") if length > 0 else ""
        content_type = self.headers.get("Content-Type", "")
        post_params = parse_qs(raw_body) if "application/x-www-form-urlencoded" in content_type else {}

        cookies_sent = http.cookies.SimpleCookie()
        if "Cookie" in self.headers:
            cookies_sent.load(self.headers["Cookie"])

        new_cookie = None
        if "lab_session" not in cookies_sent:
            new_cookie = secrets.token_hex(8)

        body = render_page(
            self.command,
            self.path,
            query_params,
            post_params,
            raw_body,
            dict(self.headers.items()),
            cookies_sent,
            new_cookie=new_cookie,
        ).encode("utf-8")

        self.send_response(200)
        self.send_header("Content-Type", "text/html; charset=utf-8")
        self.send_header("Content-Length", str(len(body)))
        self.send_header("X-Lab-Mode", "burp-interception-practice")
        self.send_header("Cache-Control", "no-store")
        if new_cookie:
            self.send_header("Set-Cookie", f"lab_session={new_cookie}; Path=/; HttpOnly; SameSite=Lax")
        self.end_headers()
        self.wfile.write(body)

    def do_GET(self):
        self._handle()

    def do_POST(self):
        self._handle()


if __name__ == "__main__":
    server = HTTPServer(("127.0.0.1", 8081), LabHandler)
    print("Serving Burp Suite HTTP Lab at http://127.0.0.1:8081 (Ctrl+C to stop)")
    server.serve_forever()
