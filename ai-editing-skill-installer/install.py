#!/usr/bin/env python3
"""Copy this agent skill into a Claude Code project; no dependency installs here."""
from pathlib import Path
import argparse
import shutil
import sys

def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("workspace", nargs="?", default=".")
    args = parser.parse_args()
    source = Path(__file__).resolve().parent
    workspace = Path(args.workspace).expanduser().resolve()
    destination = workspace / ".claude" / "skills" / "ai-editing-skill-installer"
    files = ["SKILL.md", "README.md", "install.py", "guides/V1.md", "guides/V2.md", "notion/V1.md", "notion/V2.md"]
    if destination.resolve() == source:
        print("Already installed. Open Claude Code and run /ai-editing-skill-installer.")
        return 0
    for name in files:
        src, dst = source / name, destination / name
        if not src.is_file():
            print(f"Missing source file: {src}", file=sys.stderr)
            return 1
        if dst.exists() and (not dst.is_file() or dst.read_bytes() != src.read_bytes()):
            print(f"Existing different file; refusing to overwrite: {dst}", file=sys.stderr)
            return 1
    for name in files:
        dst = destination / name
        dst.parent.mkdir(parents=True, exist_ok=True)
        if not dst.exists():
            shutil.copy2(source / name, dst)
    print(f"Installed skill: {destination}")
    print("Open Claude Code in the workspace and run /ai-editing-skill-installer.")
    return 0

if __name__ == "__main__":
    raise SystemExit(main())
