"""Hook MkDocs : lit le wiki écrit pour GitBook et le rend avec Material for MkDocs.

Ce fichier ne change rien aux pages : il traduit à la volée la syntaxe GitBook
(hints, onglets, étapes, cartes, content-ref, details) et construit le menu
à partir de SUMMARY.md. Les pages restent éditables comme avant.
"""
from __future__ import annotations

import html
import os
import re

HINT_STYLES = {"info": "info", "success": "success", "warning": "warning", "danger": "danger"}
TAG_RE = re.compile(r"^\{%\s*([a-z-]+)\s*(.*?)\s*%\}$")
ATTR_RE = re.compile(r'(\w[\w-]*)="([^"]*)"')
LINK_RE = re.compile(r"^\s*[*-]\s+\[(.+?)\]\((.+?)\)\s*$")
CARDS_RE = re.compile(r'<table data-view="cards">.*?</table>', re.S)
ROW_RE = re.compile(r"<tr>(.*?)</tr>", re.S)
CELL_RE = re.compile(r"<td>(.*?)</td>", re.S)
HREF_RE = re.compile(r'<a href="([^"]+)"')
H1_RE = re.compile(r"^#\s+(.+)$", re.M)


# ---------------------------------------------------------------- menu
def _parse_summary(path: str) -> list:
    nav: list = []
    current = nav
    stack: list[tuple[int, list]] = []
    with open(path, encoding="utf-8") as fh:
        for raw in fh:
            line = raw.rstrip("\n")
            if line.startswith("## "):
                section: list = []
                nav.append({line[3:].strip(): section})
                current = section
                stack = []
                continue
            m = LINK_RE.match(line)
            if not m:
                continue
            depth = len(line) - len(line.lstrip(" "))
            while stack and stack[-1][0] >= depth:
                stack.pop()
            target = stack[-1][1] if stack else current
            title, url = m.group(1), m.group(2)
            target.append({title: url})
            stack.append((depth, target))
    return nav


def on_config(config, **kwargs):
    summary = os.path.join(config["docs_dir"], "SUMMARY.md")
    if os.path.exists(summary) and not config.get("nav"):
        config["nav"] = _parse_summary(summary)
    return config


# ---------------------------------------------------------------- pages
def _title_of(page_path: str, url: str) -> str:
    target = os.path.normpath(os.path.join(os.path.dirname(page_path), url.split("#")[0]))
    try:
        with open(target, encoding="utf-8") as fh:
            m = H1_RE.search(fh.read())
            if m:
                return m.group(1).strip()
    except OSError:
        pass
    return os.path.splitext(os.path.basename(url))[0]


def _cards(match: re.Match) -> str:
    out = ['<div class="grid cards" markdown>', ""]
    for row in ROW_RE.findall(match.group(0)):
        cells = CELL_RE.findall(row)
        if len(cells) < 3:
            continue
        href = HREF_RE.search(cells[2])
        title = cells[0].strip()
        title = re.sub(r"</?strong>", "**", title)
        out.append(f"-   {title}")
        out.append("")
        out.append("    ---")
        out.append("")
        out.append(f"    {cells[1].strip()}")
        out.append("")
        if href:
            out.append(f"    [:octicons-arrow-right-24: Lire la page]({html.unescape(href.group(1))})")
            out.append("")
    out.append("</div>")
    return "\n".join(out)


def convert(markdown: str, page_path: str = "") -> str:
    markdown = CARDS_RE.sub(_cards, markdown)
    out: list[str] = []
    stack: list[tuple[str, str]] = []  # (closing text, indent of children)
    indent = ""
    fence = None
    ref_url = None

    def emit(text: str = "") -> None:
        out.append(indent + text if text else "")

    for line in markdown.split("\n"):
        s = line.strip()
        if fence:
            out.append(indent + line if s else "")
            if s.startswith(fence):
                fence = None
            continue
        if s.startswith("```") or s.startswith("~~~"):
            fence = s[:3]
            emit(line)
            continue
        if ref_url is not None:
            if s.startswith("{%") and "endcontent-ref" in s:
                emit('<div class="grid cards" markdown>')
                emit()
                emit(f"-   :octicons-arrow-right-24: [**{_title_of(page_path, ref_url)}**]({ref_url})")
                emit()
                emit("</div>")
                emit()
                ref_url = None
            continue
        m = TAG_RE.match(s)
        if m:
            tag, args = m.group(1), dict(ATTR_RE.findall(m.group(2)))
            if tag == "hint":
                emit(f'!!! {HINT_STYLES.get(args.get("style", "info"), "note")} ""')
                emit()
                stack.append(("", indent))
                indent += "    "
            elif tag == "tabs":
                stack.append(("", indent))
            elif tag == "tab":
                emit(f'=== "{args.get("title", "")}"')
                emit()
                stack.append(("", indent))
                indent += "    "
            elif tag == "stepper":
                emit('<div class="kh-stepper" markdown>')
                emit()
                stack.append(("</div>", indent))
            elif tag == "step":
                emit('<div class="kh-step" markdown>')
                emit()
                stack.append(("</div>", indent))
            elif tag == "content-ref":
                ref_url = args.get("url", "")
            elif tag.startswith("end") and stack:
                closing, indent = stack.pop()
                if closing:
                    emit()
                    emit(closing)
                emit()
            continue
        if s == "<details>":
            continue
        sm = re.match(r"^<summary>(.*)</summary>$", s)
        if sm:
            title = sm.group(1).replace('"', "&quot;")
            emit(f'??? question "{title}"')
            emit()
            stack.append(("", indent))
            indent += "    "
            continue
        if s == "</details>" and stack:
            _, indent = stack.pop()
            emit()
            continue
        out.append(indent + line if s else "")
    return "\n".join(out)


def on_page_markdown(markdown, page, config, files, **kwargs):
    page.meta.pop("icon", None)
    text = convert(markdown, page.file.abs_src_path)
    desc = page.meta.get("description")
    if desc:
        lead = f'\n<p class="kh-lead">{html.escape(str(desc))}</p>\n'
        text, n = H1_RE.subn(lambda m: m.group(0) + "\n" + lead, text, count=1)
        if not n:
            text = lead + text
    return text
