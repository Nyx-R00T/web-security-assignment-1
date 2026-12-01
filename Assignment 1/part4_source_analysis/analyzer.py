"""Source code analyzer for Part 4 (comments, hidden fields, forms, validation, tech clues)."""
import argparse
from html.parser import HTMLParser
import os
import re
import sys
from urllib.error import URLError
from urllib.request import Request, urlopen


VALIDATION_ATTRS = ("type", "name", "required", "pattern", "minlength", "maxlength", "min", "max", "readonly")
SENSITIVE_RE = re.compile(
    r"(todo|fixme|password|passwd|secret|api[_-]?key|token|debug|internal|/admin|staging)",
    re.IGNORECASE,
)


class SourceAnalyzer(HTMLParser):
    def __init__(self):
        super().__init__()
        self.comments = []
        self.hidden_fields = []
        self.forms = []
        self.meta_generators = []
        self.scripts = []
        self._current_form = None

    def handle_comment(self, data):
        text = data.strip()
        if text:
            self.comments.append(text)

    def handle_starttag(self, tag, attrs):
        attr_map = {k.lower(): (v if v is not None else "") for k, v in attrs}
        tag = tag.lower()

        if tag == "meta" and attr_map.get("name", "").lower() == "generator":
            self.meta_generators.append(attr_map.get("content", ""))

        if tag == "script" and "src" in attr_map:
            self.scripts.append(attr_map["src"])

        if tag == "form":
            self._current_form = {
                "action": attr_map.get("action", "(current URL)"),
                "method": attr_map.get("method", "GET").upper(),
                "novalidate": "novalidate" in attr_map,
                "inputs": [],
            }
            self.forms.append(self._current_form)

        if tag in ("input", "select", "textarea"):
            if tag == "input" and attr_map.get("type", "").lower() == "hidden":
                self.hidden_fields.append({
                    "name": attr_map.get("name", "(unnamed)"),
                    "value": attr_map.get("value", ""),
                })
            if self._current_form is not None:
                field_info = {k: attr_map[k] for k in VALIDATION_ATTRS if k in attr_map}
                field_info["tag"] = tag
                self._current_form["inputs"].append(field_info)

    def handle_endtag(self, tag):
        if tag.lower() == "form":
            self._current_form = None


def fetch_source(target):
    if os.path.exists(target):
        with open(target, "r", encoding="utf-8", errors="replace") as f:
            return f.read(), {}
    req = Request(target, headers={"User-Agent": "SourceAnalysisLab/1.0"})
    with urlopen(req, timeout=15) as resp:
        raw = resp.read().decode("utf-8", errors="replace")
        return raw, dict(resp.headers.items())


def detect_tech(headers, parser, raw_html):
    clues = []
    for h in ("Server", "X-Powered-By", "X-Generator", "Set-Cookie"):
        if h in headers:
            clues.append(f"Header {h}: {headers[h]}")
    for g in parser.meta_generators:
        clues.append(f"Meta generator: {g}")
    lower_html = raw_html.lower()
    for tech, marker in (
        ("jQuery", "jquery"),
        ("Bootstrap", "bootstrap"),
        ("React", "react"),
        ("Vue.js", "vue"),
        ("WordPress", "wp-content"),
        ("Tailwind CSS", "tailwind"),
    ):
        if marker in lower_html:
            clues.append(f"HTML/Script marker: {tech}")
    return clues


def analyze_target(target):
    print(f"\n=== Source Analysis: {target} ===")
    try:
        raw_html, headers = fetch_source(target)
    except (OSError, URLError) as exc:
        print(f"Error loading target: {exc}")
        return

    parser = SourceAnalyzer()
    parser.feed(raw_html)

    print(f"Comments found ({len(parser.comments)}):")
    for c in parser.comments[:15]:
        flag = " [SENSITIVE CLUE]" if SENSITIVE_RE.search(c) else ""
        print(f"  - {c}{flag}")

    print(f"Hidden fields found ({len(parser.hidden_fields)}):")
    for hf in parser.hidden_fields:
        print(f"  - name={hf['name']!r}, value={hf['value']!r}")

    print(f"Forms found ({len(parser.forms)}):")
    for idx, form in enumerate(parser.forms, 1):
        print(f"  Form #{idx}: method={form['method']}, action={form['action']!r}, novalidate={form['novalidate']}")
        for inp in form["inputs"]:
            print(f"    * {inp}")

    tech = detect_tech(headers, parser, raw_html)
    print(f"Technology clues ({len(tech)}):")
    for item in tech:
        print(f"  - {item}")


def main():
    ap = argparse.ArgumentParser(description="Analyze HTML source for comments, hidden fields, forms, and tech clues.")
    ap.add_argument("targets", nargs="+", help="Local HTML file paths or http(s):// URLs")
    args = ap.parse_args()
    for target in args.targets:
        analyze_target(target)


if __name__ == "__main__":
    main()
