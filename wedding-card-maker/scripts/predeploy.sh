#!/bin/bash
# Usage: predeploy.sh "<project dir>"   — run BEFORE telling the user to upload.
# Fixes permissions, removes junk, verifies every asset referenced by index.php exists, builds deploy zip.
set -u
P="${1:-.}"; cd "$P" || exit 1
[ -f index.php ] || { echo "index.php missing"; exit 1; }
find . -name .DS_Store -delete
find . -type d -exec chmod 755 {} \;
find . -type f -exec chmod 644 {} \;
echo "== permissions fixed (dirs 755, files 644)"
miss=0
# every assets/... path mentioned in index.php (quoted, url(), A+'name')
grep -oE "assets/[A-Za-z0-9_./-]+\.(webp|png|jpg|jpeg|mp4|mp3|svg)" index.php | sort -u | while read f; do
  [ -f "$f" ] || { echo "MISSING: $f"; }
done
for n in $(grep -oE "(as|hd)\('[a-z0-9_]+'" index.php | sed "s/.*('//;s/'//" | sort -u); do
  [ -f "assets/a/$n.webp" ] || [ "$n" = "1" ] || echo "MISSING (as()): assets/a/$n.webp"
done
for n in 1 2 3 4; do [ -f assets/a/hdiv$n.webp ] || echo "MISSING: assets/a/hdiv$n.webp"; done
for n in arch circle rect; do [ -f assets/a/$n.webp ] || echo "MISSING frame: $n"; done
php -l index.php
ls -l assets | awk '{print $1, $5, $9}'
rm -f ../deploy.zip; zip -qr ../deploy.zip index.php assets -x "*.DS_Store" && echo "== zip: $(cd .. && pwd)/deploy.zip (upload & Extract in cPanel File Manager)"
echo "== After upload: open  https://DOMAIN/PATH/assets/finale.webp  (must show image, not 403/404)"
