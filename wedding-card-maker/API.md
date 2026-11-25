# Invitation API (shagunshurwat.hemnity.in) – data shape

`GET https://shagunshurwat.hemnity.in/api.php?code=<32-char KEY>` → JSON `{ "wedding": { ... } }`.
Different key = different invitation. Needs a browser-like User-Agent (otherwise an HTML bot page comes back), so always call it through the PHP proxy in `index.php` (`?json=1&code=KEY`). Every field is optional – skip a section when its data is missing.

```json
{
  "wedding": {
    "title": "Rahul",
    "date": "2026-11-30",            // YYYY-MM-DD
    "time": "00:56",                 // HH:MM 24h
    "invitation_message": "text",
    "groom": { "name": "", "father_name": "", "mother_name": "", "address": "line1\nline2", "image": "https://.../x.webp" },
    "bride": { "name": "", "father_name": "", "mother_name": "", "address": "", "image": "" },
    "couple_image": "https://.../x.webp",
    "celebrations": [ { "name": "Haldi", "date": "2026-11-25", "time": "00:57", "venue": "", "address": "", "image": "", "google_map_url": "" } ],
    "love_story": { "title": "", "description": "", "timeline": [ { "title": "", "date": "", "description": "", "image": "" } ] },
    "gallery": [ "https://.../1.webp", "..." ],
    "family": {
      "invited_by": "Kunal family",
      "special_invitation": "text",
      "members": [                    // NEW (2026-11-25): add as many as wanted
        { "name": "Ajay Shah", "relation": "Dulhe Ke Papa", "image": "https://.../x.webp", "email": "" }   // email optional ("" = none)
      ]
    },
    "contact": { "whatsapp": "", "phone": "", "email": "", "instagram": "", "facebook": "", "youtube": "", "google_map_url": "" },
    "rsvp": { "enabled": true, "title": "Kindly RSVP", "deadline": "2026-11-30", "allow_guest_count": true, "allow_message": true },
    "blessings": { "title": "", "message": "", "allow_guest_wishes": true },
    "background_music": "https://.../x.mp3"
  }
}
```

## How each field is used in the card
- `family.invited_by / special_invitation` → "With blessings of" (peacocks/ornaments flank it).
- **`family.members[]` → "Family Members" section** (right after the blessings): circle photo frame + relation label (small caps) + name; email icon only if `email` is non-empty; no image → gold circle with the initial; odd last member is centred; 2-column grid, any number of members.
- `contact` also accepts optional `twitter`, `telegram`, `website` (shown in the "Follow us" list).
- `celebrations[]` → surprise letter + "Add to calendar" (all dates → one .ics; per-event Google Calendar link).
- Sample test key (public demo data): `34a58f906bc92f8471cc9fe9271e50c1`.
