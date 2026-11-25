---
name: wedding-card-maker
description: Build a mobile-first animated digital wedding invitation website as ONE index.php (PHP + inline CSS + inline JS). Use when the user gives a PNG asset sheet, intro video, cover/finale images and/or an invitation API and says "wedding card", "invitation", "shaadi card", "card banao", "wedding card maker", "digital invite", "wedding website". Covers ripple-to-open cover, intro video, last-frame details, scroll page with frames/borders/lanterns, scratch-card date reveal, surprise box, flower rain, per-guest name links and dynamic data from an API key.
---

# Wedding Card Maker

User (Gulashan) speaks Hinglish/Hindi. Reply in Hinglish, short. Always test locally before saying done.

## HARD RULES
1. **Everything in ONE `index.php`**: PHP + `<style>` + `<script>` inline. No separate css/js files (easy deploy). Only media files live beside it in `assets/`.
2. **Mobile-first, full screen**: on phones every screen (cover, video, last frame) fills the whole screen, **no letter-box bars** (use *cover* fit, not contain). On laptops the whole app is a centered 9:16 column (`#app{width:min(100vw,56.25dvh)}`, blurred bg outside).
3. **Data comes from the API by key** – different key = different invitation. Nothing hard-coded.
4. Start from `templates/index.php` (the finished reference build) and adapt; do not rewrite from scratch.

## Inputs the user may give (understand whatever is given)
- **PNG asset sheet** (transparent, many ornaments) → slice it (see Assets).
- **Intro video** (9:16, ~7s, first frame == cover image, last frame = blank card held by Ganesh etc.).
- **Cover image** (first screen, envelope), **finale image** (very bottom of page).
- **API URL + sample JSON** (`api.php?code=KEY`). Key can be given as `index.php?KEY`.
Copy media into `assets/` (cover.webp, intro.mp4, finale.webp, `assets/a/*.webp` for ornaments). Read the video's last frame (`ffmpeg -sseof -0.1 -i intro.mp4 -frames:v 1 last.png`) and look at it to place the text area on the card.

## Flow (as built)
1. **Cover**: full-screen image, golden ripple rings pulse on the seal ("TAP TO OPEN"); tap → 3 expanding ripples at touch point → fade to video. Unlock audio in the same gesture (play+pause), real music starts after video.
2. **Video** plays full screen (`playsinline`), SKIP button.
3. **Last frame stops** → only **groom & bride details** (names, parents, address) fade in on the card (+ "Dear <guest>" if guest name). Bottom of the frame **blends into cream** (`#blend` gradient) so the next page appears seamlessly. "SCROLL ⌄" hint.
4. **Flower rain starts** when last frame appears and never stops (single `<canvas id=rain>`, petals = rose/lotus/hibiscus assets, ~20 particles).
5. **Page 2** (scroll): cream paper, vertical borders both sides (red strip + vine, `repeat-y`, faded at top), **2 lanterns hang fixed at top corners and sway automatically with a constant CSS animation – NOT scroll-driven**. Horizontal dividers between sections (4 types), flowers/lotus/rose decor.
   Sections: top divider + toran(garland) → mandap + names + message (+ "Dear guest") → **Save the Date scratch card** → envelope + family blessing → couple photo in **arch frame**, groom & bride in **circle frames** → **surprise box** → love story (rect frames, alternate left/right) → gallery (rect frames) → RSVP (open envelope; submit opens WhatsApp prefilled) → blessings (tridents flank text, swinging bells) → contact buttons with flickering diyas → **finale image** (top masked into cream) with "WE WAIT FOR YOU, <GUEST>".
6. **Scratch card**: gold foil canvas over the date; scratch with finger/mouse (`destination-out`); ≥42% cleared → foil fades, **petal shower + fireworks** (same rain canvas, `shower()` + `firework()`).
7. **Surprise box**: closed box wobbles + tap ring; tap → shake → swaps to open box with glow + petal burst → **scroll letter unrolls** (3-slice scroll image: top rod / tiled mid / bottom rod) showing all celebrations (Haldi/Tilak/Bharat…: date, time, venue, address, map button, image in rect frame).
8. **Scroll-in animations on every element** (not whole sections): IntersectionObserver tags children with `rv-up | rv-pop | rv-bloom | rv-left | rv-right | rv-draw` + small stagger. Dividers "draw" from center, frames pop with tilt, flowers bloom, story items slide alternately.
9. Lightbox for all photos, music toggle button, RSVP → WhatsApp.

## API + key + guest name (PHP side)
- Proxy through PHP: `index.php?json=1&code=KEY` → cURL to `API?code=KEY`. **Must send a browser-like User-Agent** (API returns an HTML bot page otherwise). Add fallback `file_get_contents`. Return `{"error":..}` + 404 when `wedding` missing. Do not call `curl_close` on PHP ≥ 8 (deprecated warning breaks JSON).
- `parse_req()` reads raw `QUERY_STRING`: key = first `[A-Za-z0-9]{8,64}`; guest name from `KEY/?Amit%20Kumar`, `KEY/?Rahul_Sharma` (`_`/`+` → space), `&name=` / `&to=` / `&guest=`. Strip tags, max 40 chars, always `esc()` before inserting in HTML. Page renders immediately; JS fetches JSON (so the cover is never blocked).
- Guest name appears: cover top ("A SPECIAL INVITATION FOR"), page-1 card ("Dear X"), page-2 header ("Dear X, you and your family…"), RSVP name prefilled, finale "WE WAIT FOR YOU, X", `<title>`.
- Treat every field as optional (`esc(null)` → ''); skip sections whose data is missing; `url()` whitelist http(s)/mailto/tel only. Dates via `toLocaleDateString('en-IN')`, `HH:MM` → 12-hour.
- JSON shape used: wedding{title,date,time,invitation_message,groom{name,father_name,mother_name,address,image},bride{…},couple_image,celebrations[{name,date,time,venue,address,image,google_map_url}],love_story{title,description,timeline[{title,date,description,image}]},gallery[],family{invited_by,special_invitation},contact{whatsapp,phone,email,instagram,facebook,youtube,google_map_url},rsvp{enabled,title,deadline,allow_guest_count,allow_message},blessings{title,message,allow_guest_wishes},background_music}. If a new API differs, map fields in `build()` only.

## Assets from a PNG sheet
- Sheet is usually **already transparent** (check alpha; fringe alpha 2–12 is background). Don't threshold white.
- Composite on a green/blue bg and *look at it* to read pixel boxes, then crop by explicit boxes: `scripts/crop_sheet.py` (edit `B{}`; per-asset erase rects remove neighbour fragments; trims to alpha bbox; saves webp q92). Auto-segmentation (`seg_components.py`) merges touching items – prefer manual boxes. Variable named `name` (not `k`) in the loop – a shadowed `k` once overwrote all files as `2.webp`.
- Expected set: vine / red / thin vertical strips; 3–4 horizontal dividers; arch, circle, rect frames; closed box, open box; 2 lanterns (different chain lengths); bells; closed + open envelope; scroll (slice into `scroll_top`, `scroll_mid` (12px strip, tiled), `scroll_bot`); mandap; garland; flower branch, lotus, hibiscus, rose; trident; diya; 2 corner ornaments.
- **Use every asset** in the sheet. Frame photo opening %: arch `left14 top15 w72 h67` (rounded top), circle `17/16/66/68` radius 50%, rect `13/12/74/76`; frame image on top (`pointer-events:none`), photo below (`data-lb` for lightbox).
- Heavy `rm` of globs is blocked by the sandbox – overwrite files or `os.remove` single files.

## Layout maths (full-screen video + overlay)
- `#stage` is exactly video-sized (720×1280 scaled by `s=max(W/720,H/1280)`) centered inside `#p1{overflow:hidden}`; `container-type:size` so card text uses `cqw`. Card text box over the video's blank card ≈ `left12% right12% top27.5% bottom21.5%` (re-measure from the last frame of the new video).
- Use `app.clientWidth/Height` (not `innerWidth`) because the app is a column on desktop; ripple coordinates = `clientX - cover.getBoundingClientRect().left`.
- Cover hint position = seal position mapped through object-fit cover.

## Pitfalls learned (check these!)
- **Function name collisions inside the big IIFE** silently overwrite helpers (the rain loop named `frame()` clobbered the photo `frame()` → "undefined" text + broken images). Prefix engine functions (`rframe`, `rsize`…) and grep `function <name>` for duplicates.
- Canvas sized before layout (pane hidden / width 0) stays 300×150 → paint foil in a function and re-paint via `ResizeObserver` until first scratch.
- `.rv.in{transform:none}` overrides flipped images (`scaleX(-1)`) or swing animations – don't tag those (wrap in a container instead).
- Elements skipped by a jump-scroll stay hidden until they intersect – fine for real users.
- Smooth `scrollIntoView` + max-height animation can fight manual scroll; set `max-height:none` after the unroll finishes.
- Seam between page 1 and 2: page-2 wrap top must be **plain cream** (no white radial), borders masked-in with a gradient, horizontal divider at top, `#blend` end colour == cream exactly.
- Video `ended` must fall back (`reveal()` on skip/error); mobile Safari needs `playsinline`, muted retry if unmuted play rejected.
- Respect `prefers-reduced-motion`.

## Testing locally (always)
```bash
cd "<project>" && php -l index.php && (php -S 127.0.0.1:8099 >/dev/null 2>&1 &)
```
Open with `mcp__Claude_Browser__preview_start` (url `http://127.0.0.1:8099/index.php?KEY/?Amit`) and **use the returned tabId** for every later call (a new `preview_start` makes a new tab; old tab is stale). Emulate 390×844 with `resize_window`, then reset to desktop. Simulate: `#cover` `pointerdown`, wait for `video.ended` (pane throttles → poll), scroll `#main` (the scroll container, not window), `#bw.click()` for the box, pointer events on `#scv` for scratching. Verify: no `undefined` in `innerText`, no broken `img` (`complete&&naturalWidth===0`), console errors, desktop = phone column, seam looks clean. Kill the PHP server afterwards (`pkill -f "php -S 127.0.0.1:8099"`). Screenshots right after a scroll can be stale/unrevealed – wait 2s and re-shot.

## Finale video (optional, when user gives a footer video)
Use the video instead of the finale image (keep finale.webp as `poster`). Make the loop invisible by **pre-crossfading the file**: out = trim(X..D-X) + xfade(tail[D-X..D], head[0..X]) with X=1s, no audio, crf 26, `+faststart` (see ffmpeg one-liner below), then `<video autoplay muted loop playsinline preload=auto>` with native `loop` and IntersectionObserver play/pause. Muted is required for autoplay.
```
ffmpeg -y -i in.mp4 -an -filter_complex "[0:v]split=3[a][b][c];[a]trim=1:D-1,setpts=PTS-STARTPTS[mid];[b]trim=D-1:D,setpts=PTS-STARTPTS[tail];[c]trim=0:1,setpts=PTS-STARTPTS[head];[tail][head]xfade=transition=fade:duration=1:offset=0[bl];[mid][bl]concat=n=2:v=1:a=0[v]" -map "[v]" -c:v libx264 -crf 26 -pix_fmt yuv420p -movflags +faststart assets/finale.mp4
```
(replace D with the duration in seconds). chmod 644 the mp4.

## Deploy gotcha
`cp` from a temp/images folder creates files with mode **600** → cPanel returns 403 and that image silently doesn't load (finale image failed this way). Before telling the user to upload: `chmod 644 index.php assets/* assets/a/*` and `chmod 755` dirs; delete `.DS_Store`. If an image 404s on hosting: check upload path/case (`assets/finale.webp`), permissions, then DevTools Network.

## MANDATORY pre-deploy step (do this EVERY time before saying "done")
Run `bash ~/.claude/skills/wedding-card-maker/scripts/predeploy.sh "<project dir>"`. It: sets dirs 755 / files 644 (cp from temp folders makes 600 → 403 on cPanel, that is why finale.webp once failed), deletes `.DS_Store`, lists any asset referenced by index.php that is missing, runs `php -l`, and builds `../deploy.zip` (upload + Extract in File Manager keeps paths). Fix every `MISSING` line. Also: filenames lowercase, no spaces; hosting Linux is case-sensitive; video <~12MB; tell the user to hard-refresh and to open `/assets/finale.webp` directly (403 = permission, 404 = path). Remember `assets/` must sit next to index.php.

## Deliver
Tell the user: file path, what each feature does, URL forms (`index.php?KEY`, `index.php?KEY/?GuestName`), required `assets/` files, `chmod 644`. Mention anything unverified (real hosting not tested, low-res assets, API image duplicates). Offer deployment via the `go-live-cpanel-confirm` skill if they use cPanel.
