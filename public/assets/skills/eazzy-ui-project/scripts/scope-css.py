#!/usr/bin/env python3
"""Scope kelas utilitas Tailwind di ui-v2.css ke dalam .ez-home.

Tujuan: ui-v2.css dimuat setelah style.css. Tanpa scoping, utilitas seperti
`.hidden` dari ui-v2.css menimpa varian responsif milik style.css (mis.
`.md:flex` pada navigasi header & `.md:block` pada mega menu), sehingga
menu header menghilang di desktop.

Pemakaian:
    python3 scope-css.py input-raw.css output.css [.ez-atoms]
"""
import sys


SCOPE = ".ez-home"

def find_block_end(s: str, open_idx: int) -> int:
    """Kembalikan indeks '}' penutup untuk '{' di open_idx."""
    depth = 0
    i = open_idx
    n = len(s)
    while i < n:
        c = s[i]
        if c == "/" and i + 1 < n and s[i + 1] == "*":
            j = s.find("*/", i + 2)
            i = n if j < 0 else j + 2
            continue
        if c == '"' or c == "'":
            q = c
            i += 1
            while i < n:
                if s[i] == "\\":
                    i += 2
                    continue
                if s[i] == q:
                    break
                i += 1
        elif c == "{":
            depth += 1
        elif c == "}":
            depth -= 1
            if depth == 0:
                return i
        i += 1
    raise ValueError("unbalanced braces")


def split_selectors(sel: str):
    parts = []
    buf = []
    depth = 0
    i = 0
    n = len(sel)
    while i < n:
        c = sel[i]
        if c == "\\" and i + 1 < n:
            buf.append(c)
            buf.append(sel[i + 1])
            i += 2
            continue
        if c in "([":
            depth += 1
        elif c in ")]":
            depth -= 1
        if c == "," and depth == 0:
            parts.append("".join(buf).strip())
            buf = []
        else:
            buf.append(c)
        i += 1
    tail = "".join(buf).strip()
    if tail:
        parts.append(tail)
    return parts


def prefix_selector(sel: str, scope: str) -> str:
    if not sel or sel.startswith("@"):
        return sel
    if sel == scope or sel.startswith(scope + " ") or sel.startswith(scope + ":"):
        return sel
    return f"{scope} {sel}"


def scope_block(content: str, scope: str) -> str:
    out = []
    i = 0
    n = len(content)
    while i < n:
        # whitespace / comments
        if content[i].isspace():
            out.append(content[i])
            i += 1
            continue
        if content.startswith("/*", i):
            j = content.find("*/", i + 2)
            j = n if j < 0 else j + 2
            out.append(content[i:j])
            i = j
            continue
        # find next top-level '{' or ';'
        start = i
        j = i
        while j < n and content[j] not in "{;":
            if content.startswith("/*", j):
                k = content.find("*/", j + 2)
                j = n if k < 0 else k + 2
                continue
            j += 1
        if j >= n:
            out.append(content[start:])
            break
        header = content[start:j].strip()
        if content[j] == ";":
            out.append(content[start:j + 1])
            i = j + 1
            continue
        end = find_block_end(content, j)
        inner = content[j + 1:end]
        if header.startswith("@"):
            # aturan bersarang (media/supports/container/starting-style) -> rekursi
            out.append(content[start:j + 1])
            if header.startswith(("@media", "@supports", "@container", "@starting-style", "@layer")):
                out.append(scope_block(inner, scope))
            else:
                out.append(inner)
            out.append("}")
        else:
            selectors = split_selectors(header)
            scoped = ",".join(prefix_selector(s, scope) for s in selectors)
            out.append(scoped + "{")
            out.append(inner)
            out.append("}")
        i = end + 1
    return "".join(out)


def main():
    global SCOPE
    src, dst = sys.argv[1], sys.argv[2]
    if len(sys.argv) > 3:
        SCOPE = sys.argv[3]
    css = open(src, encoding="utf-8").read()
    marker = "@layer utilities{"
    idx = css.find(marker)
    if idx < 0:
        raise SystemExit("layer utilities tidak ditemukan")
    open_idx = idx + len(marker) - 1
    end = find_block_end(css, open_idx)
    inner = css[open_idx + 1:end]
    scoped = css[:open_idx + 1] + scope_block(inner, SCOPE) + css[end:]
    open(dst, "w", encoding="utf-8").write(scoped)
    print(f"scoped utilities -> {dst} ({len(css)} -> {len(scoped)} bytes)")


if __name__ == "__main__":
    main()
