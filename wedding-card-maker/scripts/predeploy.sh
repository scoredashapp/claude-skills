#!/bin/bash
# Usage: predeploy.sh "<project dir>"   — run BEFORE telling the user to upload.
# Project dir = ONE folder per project holding index.php + assets/ (nothing else is uploaded).
# Fixes permissions, removes junk, verifies every referenced asset exists, checks watermark/emoji rules,
# builds <project>/<project>-deploy.zip (upload + Extract in cPanel File Manager).
set -u
P="${1:-.}"; cd "$P" || exit 1
NAME=$(basename "$PWD")
[ -f index.php ] || { echo "index.php missing"; exit 1; }
find . -name .DS_Store -delete
find . -type d -exec chmod 755 {} \;
find . -type f -exec chmod 644 {} \;
echo "== permissions fixed (dirs 755, files 644)"
bad=0
# 1) literal assets/... paths
grep -oE "assets/[A-Za-z0-9_./-]+\.(webp|png|jpg|jpeg|mp4|mp3|svg)" index.php | sort -u | while read f; do
  [ -f "$f" ] || echo "MISSING: $f"; done
# 2) as('name') helpers  -> assets/a/name.webp
for n in $(grep -oE "\bas\('[a-z0-9_]+'" index.php | sed "s/.*('//;s/'//" | sort -u); do
  [ -f "assets/a/$n.webp" ] || echo "MISSING (as()): assets/a/$n.webp"; done
# 4) rules
grep -q "shagunshurwat.hemnity.in" index.php || { echo "RULE FAIL: watermark link missing"; bad=1; }
grep -q "made with" index.php || { echo "RULE FAIL: 'made with Shagunshurwat' text missing"; bad=1; }
python3 - <<'PY'
import re
for n,l in enumerate(open('index.php',encoding='utf-8'),1):
    if re.search('[\U0001F300-\U0001FAFF\u2600-\u27BF\u2764\u2709]',l): print('WARN: emoji at line',n,'- use SVG icons:',l.strip()[:90])
PY
grep -q "\.\./" index.php && echo "WARN: '../' path found – project must be self-contained"
php -l index.php
ls -l assets | awk '{print $1, $5, $9}'
rm -f "$NAME-deploy.zip"; zip -qr "$NAME-deploy.zip" index.php assets -x "*.DS_Store" && echo "== zip: $PWD/$NAME-deploy.zip  (cPanel File Manager > Upload > Extract)"
echo "== After upload: open https://DOMAIN/PATH/assets/finale.webp (403 = permission, 404 = path). Hard-refresh."
exit $bad
