# Claude Skills

A collection of reusable agent skills for browser work, hosting, video production, narration, and payment integrations. Each skill lives in its own directory and provides a `SKILL.md` entry point, with supporting files where needed.

## Included skills

| Directory | Purpose |
| --- | --- |
| `browseros-neo` | BrowserOS Neo browser workflow using its signed-in profile. |
| `dvhosting-cpanel-access` | DV Hosting / Hostingial hosting inventory and cPanel access. |
| `elevenlabs-emotion-script` | Expressive narration and dialogue with ElevenLabs audio tags. |
| `go-live-cpanel-confirm` | cPanel website deployment workflow. |
| `hyperframes` | Create, edit, animate, and render HyperFrames videos. |
| `hyperframes-cli` | HyperFrames CLI project, preview, validation, and rendering operations. |
| `hyperframes-registry` | Find and use reusable HyperFrames visual components. |
| `instagram-post-seo` | Create SEO-aware Instagram post and Reel captions with relevant keywords and hashtags. |
| `media-use` | Source, generate, and prepare video media and audio. |
| `reverse-any-video` | Rebuild a reference video as an editable HyperFrames project. |
| `scoredash-yt-seo` | Create ScoreDash cricket YouTube titles and SEO metadata. |
| `style-sampling` | Create a new episode in an established video style. |
| `watchpay-chinese-payment-gateway-setup` | WatchPay payment checkout and callback integration. |
| `wedding-card-maker` | Mobile-first animated wedding invitation as one `index.php` (video intro, scratch-card date, flower rain, guest-name links, API-key data, cPanel pre-deploy checks). |

## Use a skill

Read the selected directory's `SKILL.md` and follow its setup requirements. These are agent instructions rather than a standalone application; there is no repository-wide build or server command. Browser, hosting, video, and payment workflows require their respective tools, accounts, and dependencies.

### Install into Codex

Using Codex's built-in skill installer, request:

> Install all skills from scoredashapp/claude-skills.

For manual installation, clone this repository and copy each complete skill directory into `~/.codex/skills/` (or `$CODEX_HOME/skills/` when configured). Preserve supporting scripts and assets. Skills are discovered on a subsequent turn; avoid overwriting locally customized copies without reviewing them.

## Repository organization

- Each top-level skill directory is an independently installable skill.
- `SKILL.md` supplies the skill name, description, and workflow.
- Supporting files remain alongside the corresponding skill.

Changes to a workflow should be made in its own directory. Never store account credentials or payment keys in committed skill files.
