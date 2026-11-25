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
4. Start from `templates/index.php` (latest finished reference build = Krishna theme; `index_v1_ganesh.php` is the older one) and adapt; do not rewrite from scratch. Asset *names* in `as('...')` are theme slots – map them to what the user's sheet contains.
5. **ONE FOLDER PER PROJECT**: create `<Desktop-or-cwd>/<project-name>/` containing only `index.php` + `assets/` (+ the generated `<project-name>-deploy.zip`). **NEVER create a `<project-name>-source/` (or any backup/source/scratch) folder next to it** – the user does not want it. Do all temporary work (sheet crops, scripts, grid/contact previews, video frames) in the session scratchpad dir (or /tmp-style scratch), never in the user's project directory; do not keep backups of sources. The folder must be upload-ready for cPanel as is. Never put another project's files in it.
6. **NEVER use assets from another project or from the skill templates** – only the user's own sheet/video/images for this theme. If the sheet lacks a slot (vertical border, circle frame, scroll…), *generate it from this sheet's own pieces* (tile flowers into a strip, CSS gold ring, slice the blank frame) – don't borrow old ones.
7. **Watermark in EVERY theme** (static, at the very bottom of `#p2`, outside `#content` so it always shows): `<a id="wm" href="https://shagunshurwat.hemnity.in/" target="_blank" rel="noopener">made with <heart svg> <b>Shagunshurwat</b></a>`. Exact text "made with Shagunshurwat", not all-caps (use a font with lowercase, e.g. Cormorant Garamond), theme-coloured dark bar. Do not remove/obscure it.
8. **No emoji anywhere** (buttons, text, title, canvas text). Use inline SVG icons (`IC` map + `ic('phone'|'wa'|'mail'|'pin'|'ig'|'fb'|'yt'|'heart')`, `fill:currentColor; fill-rule:evenodd`) coloured by the theme (gold buttons). Music button = SVG note, SKIP = SVG chevrons.
9. **Audio order**: tap on cover → video plays WITH its own sound (unmuted, inside the gesture; muted retry only if rejected) → bgm (API `background_music` mp3) stays paused during the video, unlocked silently in the tap (play+pause) → on video `ended`/skip → fade-in mp3. Fallback: first touch after reveal starts the mp3 if the browser blocked it. Music button toggles.
11. **WIDTH IS ALWAYS FIXED – never let it shrink** (user-reported bug: when the on-screen keyboard opened for RSVP name/guests inputs, the app became narrow). Never size `#app` from a height-based unit on phones: `@media (max-width:700px){#app{width:100vw}}` (no `dvh`/`vh` there), `html{-webkit-text-size-adjust:100%}`, inputs ≥16px (no iOS zoom). Only desktop/tablet uses `min(100vw,56.25vh)`; JS `fixW()` recomputes the width ONLY when `innerWidth` changes (keyboard changes height only). Don't touch width in focus/resize handlers. Test: resize preview 390×844 → 390×380, `#app` width must stay 390.
10. **Countdown timer** ("The celebration begins in": DAYS/HOURS/MINS/SECS boxes) right after the Save-the-Date scratch card, ticking every second to `wedding.date + wedding.time` (local); when passed → "The wedding day is here" message.
12. **Each theme has its OWN Google-font style.** Never reuse the previous theme's fonts. Pick a pairing that fits the theme, load it in the Google Fonts `<link>` and set it only in `:root` (`--ft` titles/names, `--fk` small-caps labels/buttons, `--fs` script accents for "&"/"Dear X"/weds, `--fb` body). Examples: royal red-gold = Cinzel Decorative + Great Vibes; Krishna/Ganesh devotional = Cinzel + Dancing Script (+ Tiro Devanagari for shlokas); floral pastel = Playfair Display + Parisienne; Mughal/regal = Cormorant SC + Allura; modern minimal = Montserrat + Pinyon Script. Canvas text reads `--fk` via `FKF`. Check wide display fonts don't overflow long names (lower `.names` size, `overflow-wrap:anywhere`).
13. **Cursor / finger-movement animation in every theme**: gold (theme-coloured) sparkles + occasional petals follow the mouse (pointermove) and finger (touchmove), plus a glowing ring `#cur` on desktop that grows over buttons/photos. Per-theme: edit `TRAIL={cols:[...],petalEvery:n}` and `#cur` border colour. It draws on the rain canvas (z-index 55, above the cover).
14. **Gallery = swipeable carousel** (`.gcar` scroll-snap, centre slide highlighted, arrows + dots + "SWIPE TO SEE MORE"); tapping a photo opens the lightbox, which also swipes left/right (pointer events, slide animation, "2 / 5" counter, arrows, keyboard). Lightbox list = only that gallery's photos.
15. **Add to Calendar**: a "Save to your calendar" section after the countdown lists every date (wedding + each celebration) with one **ADD ALL DATES TO CALENDAR** button (downloads `wedding-dates.ics`, 3h events, 1-day reminder, all-day if no time) and each celebration in the letter has an **ADD** (Google Calendar) button.
16. **Social media = one list** ("Follow us"): full-width gold buttons with icon + label + arrow, built from any of `contact.instagram|facebook|youtube|twitter|telegram|website` that is a valid http(s) URL. Call/WhatsApp/Email/Map stay in the round-pill row above.


## Inputs the user may give (understand whatever is given)
- **PNG asset sheet** (transparent, many ornaments) → slice it (see Assets).
- **Intro video** (9:16, ~7s, first frame == cover image, last frame = blank card held by Ganesh etc.).
- **Cover image** (first screen, envelope), **finale image** (very bottom of page).
- **API URL + sample JSON** (`api.php?code=KEY`). Key can be given as `index.php?KEY`.
Copy media into `assets/` (cover.webp, intro.mp4, finale.webp, `assets/a/*.webp` for ornaments). Read the video's last frame (`ffmpeg -sseof -0.1 -i intro.mp4 -frames:v 1 last.png`) and look at it to place the text area on the card.

## Folder layout (always)
```
<project-name>/            <- upload this (or its -deploy.zip)
  index.php
  assets/ cover.webp intro.mp4 finale.webp  a/*.webp
  <project-name>-deploy.zip   (made by predeploy.sh)
(NO -source folder. The only deliverables are the project folder and its -deploy.zip.)
```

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
- JSON shape used: wedding{title,date,time,invitation_message,groom{name,father_name,mother_name,address,image},bride{…},couple_image,celebrations[{name,date,time,venue,address,image,google_map_url}],love_story{title,description,timeline[{title,date,description,image}]},gallery[],family{invited_by,special_invitation,members[{name,relation,image,email?}]}  (members = NEW "Family Members" section, any count; full schema in `API.md`),contact{whatsapp,phone,email,instagram,facebook,youtube,google_map_url},rsvp{enabled,title,deadline,allow_guest_count,allow_message},blessings{title,message,allow_guest_wishes},background_music}. If a new API differs, map fields in `build()` only.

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

## Sheet → assets recipe (see scripts/crop_sheet_krishna_example.py)
- Look at the sheet on a green bg with a 50px grid (2x zoom) to read boxes; crop by explicit boxes; per-asset ERASE rects remove neighbour/petal fragments; component filter drops specks; petals = separate connected components (no scipy: use own BFS).
- **Frames with an opaque cream centre** (blank card/frame): flood-fill the cream from the centre → punch it transparent (grow 2px, blur .8) and read the hole bbox → photo `.ph` % (frame: `left12.5 top10.5 w75 h81`). For the *letter*, slice the un-punched frame into `fr_top` (rows 0–105), `fr_mid` (12px strip at the plain middle, tiled `repeat-y`), `fr_bot` (last 100 rows).
- Arch with an open middle: read the transparent opening bbox; photo sits *behind* it (`left22 top14 w62 h84`).
- Missing vertical border → compose `vine.webp` (48×260 tile: gold line + 2 flower sprigs from the sheet), shown 36px wide, right side `scaleX(-1)`.
- `.rv.in` clip-path must be `inset(-60px)` (not `inset(0)`) or box-shadows/rings get clipped.
- Last-frame card text: measure the blank card in the video's last frame; `#card` uses `calc(Xcqw*var(--k))` and `fitCard()` shrinks `--k` until it fits (re-run on resize).

## Testing locally (always)
```bash
cd "<project>" && php -l index.php && (php -S 127.0.0.1:8099 >/dev/null 2>&1 &)
```
**Full-page visual check trick**: the preview pane freezes screenshots during scripted scrolls. Instead `resize_window 390×1500`, hide `#p1` + `#cover`, add `in` to every `.rv`, `#main.classList.add('on')`, then `main.scrollTop=N` + wait 1.2s + screenshot – each shot shows ~1500px of page. Verify audio order in JS: after tap `video.muted===false`, `bgm.paused===true`; after `video.ended` `bgm.paused===false`. Check `#cd` text ticks and `#wm.href`.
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
Run `bash ~/.claude/skills/wedding-card-maker/scripts/predeploy.sh "<project dir>"` (project dir = the per-project folder). It: sets dirs 755 / files 644 (cp from temp folders makes 600 → 403 on cPanel, that is why finale.webp once failed), deletes `.DS_Store`, lists any referenced asset that is missing, fails if the watermark link/text is missing, warns about emoji, runs `php -l`, and builds `<project>/<project>-deploy.zip` (upload + Extract in File Manager keeps paths). Fix every `MISSING` / `RULE FAIL` / `WARN` line. Also: filenames lowercase, no spaces; hosting Linux is case-sensitive; video <~12MB; tell the user to hard-refresh and to open `/assets/finale.webp` directly (403 = permission, 404 = path). Remember `assets/` must sit next to index.php.

## Deliver
Hand over ONLY the finished project folder and the `<project>-deploy.zip` inside it (what the user uploads). Do not mention/offer source folders, scripts or backups.
Tell the user: file path, what each feature does, URL forms (`index.php?KEY`, `index.php?KEY/?GuestName`), required `assets/` files, `chmod 644`. Mention anything unverified (real hosting not tested, low-res assets, API image duplicates). Offer deployment via the `go-live-cpanel-confirm` skill if they use cPanel.
