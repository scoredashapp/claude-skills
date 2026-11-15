---
name: elevenlabs-emotion-script
description: Write or rewrite any voice-over / narration / dialogue script with ElevenLabs audio tags (emotion, vocalizations, delivery, character voices, sound effects) so it sounds expressive in ElevenLabs v3 text-to-speech. Use whenever the user says "script", "voiceover", "ElevenLabs", "emotion tags", "audio tags", "ellabanlab", or asks to make a script more emotional / dramatic / natural, in any language (Hindi, Hinglish, English).
---

# ElevenLabs emotion script writer

Turn plain script text into a script with **audio tags** that ElevenLabs (Eleven v3) reads as performance directions. Tags go in **square brackets**, in lowercase, placed **right before the words they affect**. Tags are never spoken aloud.

## Allowed tags (use these first)

**Emotion:** `[weak]` `[angry]` `[bored]` `[menacing]` `[playful]` `[tired]` `[excited]`

**Vocalizations:** `[clears throat]` `[coughing]` `[chuckling]` `[sighing]` `[sniffling]` `[yawning]` `[laughing]` `[sharp exhale]` `[scoffing]` `[humming]` `[panting]` `[gasping]`

**Delivery:** `[whispering]` `[singing]` `[slowly]` `[softly]` `[pause]` `[voice breaking]`

**Character:** `[sleepy drowsy voice]` `[witch voice]` `[drunken voice]`

**Sound effects:** `[keyboard typing]` `[echoing]` `[knocking on door]` `[bell ringing]` `[phone ringing]` `[dog barking]` `[crowd cheering]` `[applause]` `[rain falling]` `[drum roll]` `[heartbeat]` `[engine starting]`

Other short descriptive tags can work too, but the list above is the safe, tested set.

## How to write

1. Keep the user's words and meaning. Only add tags (and light punctuation); do not rewrite the story unless asked.
2. Put the tag **before** the sentence or phrase it colours: `[excited] Aaj ka match zabardast tha!`
3. A tag usually lasts for the following sentence or two. Switch emotion with a new tag when the mood changes.
4. Combine at most 2 tags together (`[whispering] [slowly]`) and don't put a tag on every line: roughly one tag per 1-3 sentences reads natural. Too many tags sounds fake.
5. Match tag to scene: tension -> `[whispering]`, `[slowly]`, `[pause]`, `[heartbeat]`; comedy -> `[chuckling]`, `[laughing]`, `[playful]`; sadness -> `[sighing]`, `[voice breaking]`, `[softly]`; hype/sports -> `[excited]`, `[crowd cheering]`, `[applause]`, `[drum roll]`.
6. Sound-effect tags go on their own or at a natural beat, not in the middle of a word.
7. Use `...` and `—` for natural pauses, CAPS for a word to stress, and `?` `!` normally. `[pause]` is for a clear beat.
8. Hindi / Hinglish scripts: keep the tags in English (square brackets), the spoken text in the user's language/script. One script = one consistent script (Devanagari or Roman), don't mix unless the user does.
9. Eleven v3 works best with longer lines (about 250+ characters per generation chunk) and a voice that suits the emotion; suggest this if the user complains tags are ignored. Tags are for Eleven **v3**; older models may read them out loud, so say so if the user uses another model.

## Output format

- Return the finished script in one code block, ready to paste into ElevenLabs.
- Below it, one short line listing which tags you used. Ask whether to make it more/less intense only if the tone is unclear.
- If the user gave only an idea (not a script), write the script first, then tag it.

## Example

Input: `Aaj ka final match bahut close tha. Last over mein 6 run chahiye the. Aur phir chhakka!`

Output:
```
[softly] Aaj ka final match bahut close tha... [slowly] Last over mein sirf 6 run chahiye the. [pause] [heartbeat] [whispering] Ek ball... [excited] aur phir — CHHAKKA! [crowd cheering]
```

## Lessons learned (added 2026-11-15)

- **Model:** the account's ElevenLabs web app now uses **Eleven v4** (v3 successor); the same square-bracket tags work and are NOT read aloud. Tested with Hindi (Devanagari) and Hinglish (Roman).
- **Devanagari scripts:** keep the user's exact Devanagari words, only insert tags and `...` / `—` / `?` / `!`. Do not transliterate. Spell loanwords the way the user did (एंड्रॉयड, यूट्यूब).
- **Length:** a 450-char Devanagari script with ~8 tags generated ~26 s of speech; a ~900-char Hinglish script generated ~52 s. Plan scene timing from this (about 17-18 chars per second).
- **Do the whole job when asked ("make video / upload")**, in this order: tag script -> paste into https://elevenlabs.io/app/speech-synthesis/text-to-speech (voice already Bunty on this account; fill the textbox with form_input after `read_page` finds the `textbox` ref; refs go stale after reload) -> Generate speech -> download Generation 1 with its download icon -> file lands in ~/Downloads. Use the mp3 for the edit. Each generation costs ~1x chars of credits and the app makes two generations.
- **Sync the edit to the audio:** run `ffmpeg -af silencedetect=noise=-35dB:d=0.2` on the mp3; the silences are the sentence/tag-pause boundaries, so cut scenes there.
- **Tag habits that worked for promo/ad reads:** open with `[excited]` hook question, `[pause]` before the reveal, `[playful]` for the product name, `[softly]`/`[slowly]` for explanation lines, close with `[softly]` CTA. For Hinglish promos add `[drum roll]` / `[crowd cheering]` only at the climax.

## API voice (preferred for automation, added 2026-11-15)
- Browser download asks for permission every time, so it can't run unattended. Use the API instead: `tools/venv/bin/python tools/tts_elevenlabs.py <script.txt> <out.mp3>`.
- Keys live in the project `.env`: `ELEVENLABS_API_KEY` (must start with `sk_`; a key ID like `b1c6...` gets rejected) and `ELEVENLABS_VOICE_ID` (Bunty = "Bunty – Friendly & Fun Customer Agent" in My Voices → ⋮ → Copy voice ID).
- Model: `eleven_v3` by default (`ELEVENLABS_MODEL` in `.env` to change).
- After generating, check pauses with `ffmpeg -af silencedetect` and set scene cuts to those pauses; the API voice is shorter than the web one (Hindi 600-char script = ~42 s).
