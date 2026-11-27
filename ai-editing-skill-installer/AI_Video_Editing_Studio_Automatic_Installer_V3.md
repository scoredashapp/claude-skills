CREATOR EDITION  /  FRESH INSTALL  /  3.0 PROPOSED

AI Video Editing Studio

Claude Code automatic setup manual

A complete local motion-editing workspace for a new creator. Core V2.1 tools, optional Blender 3D, reusable editing skills and actual verification. No personal branding or credentials from another user are included.

Start here — give this PDF to Claude Code

Open Claude Code inside a new, empty folder named AI-Video-Studio, or an existing editing workspace you authorize. Save this PDF in that folder. Give Claude the following instruction:

Read this entire PDF. Execute the installation instructions on pages 2–7 in my local workspace. Detect, install, configure, repair and test everything automatically. Do not just give me commands or a plan. Ask only for required permissions, sign-in, paid services or a genuine blocker.

What the installer will build

• Remotion + GSAP + React Three Fiber + Lottie, with local video and audio processing.

• Optional Blender and selected upgrades based on machine compatibility; no forced heavy model downloads.

• Permanent /video-editing and /video-branding skills with an editable neutral brand.

• Actual smoke-test videos, an installation inventory and a documented ready-to-use workflow.

What this PDF is not

This is an agent-executed installation guide, not an executable installer or a guarantee of success. Claude needs authorized local terminal and file access. A normal web chat cannot install local software. No paid API is required for the motion-only baseline, but Claude access, rendering time and licenses still matter.

Prepared as a shareable, brand-neutral guide. Based on the earlier AI Motion Editing Master Guide V2, extended with V2.1 engines and optional upgrade instructions.


---

INSTALLER  /  01

Environment and safe setup

Claude: act as the local AI video studio engineer. Execute pages 2–7 as one continuous master instruction. Do not ask the user to check every tool or approve routine steps. Maintain a step log and continue automatically after successful checks.

A. Bootstrap Claude Code if necessary (user only)

If Claude Code is not installed, use the current official quickstart at https://code.claude.com/docs/en/quickstart. The following are example native installer commands from the previous guide; check the current official instructions before running.

```text
macOS / Linux / WSL terminal:
curl -fsSL https://claude.ai/install.sh | bash

Windows PowerShell:
irm https://claude.ai/install.ps1 | iex
```

Open a new terminal in the authorized workspace, run claude, and sign in. If Claude Code is already working, skip this bootstrap. Use an eligible account; usage limits may apply.

B. Detect first, install missing items only

• Detect OS, CPU architecture, shell, disk space, RAM, GPU capabilities, package managers, project files and existing tool versions. Keep dependencies within one native environment or the existing WSL environment; do not mix incompatible binaries.

• Verify supported Node.js LTS and npm, Git, FFmpeg and FFprobe, compatible Python and a virtual environment. Use trusted package managers or official installers. Reuse working installations.

• Use supported, compatible versions and current official documentation, not guessed future release numbers. Avoid unnecessary global installations. Pin project versions and preserve lockfiles.

• Use an isolated Python virtual environment. Do not modify system Python or install random shell scripts from untrusted sources.

• If an operation needs OS administrator access, agent permission, sign-in, paid service approval or a material download decision, request only that action. Never bypass permission prompts or collect credentials in chat.

• If a command fails, inspect the error, repair the smallest cause, and retry. Preserve originals, unrelated projects and existing user settings.


---

INSTALLER  /  02

Core editing engines

Install or reuse a compatible Remotion React/TypeScript workspace. Use the current official Remotion setup and agent skills instructions. Install missing dependencies inside the actual studio project, not an unrelated folder.

C. Required animation packages


Remotion | remotion, @remotion/cli | Composition, previews, rendering
GSAP | gsap | Frame-driven motion and typography
Three.js / R3F | three, @react-three/fiber, @remotion/three | 3D models and camera scenes
Lottie | @remotion/lottie, lottie-web | Frame-synced vector animation
React | react, react-dom | Reusable scene components

D. Local speech and media processing

• Use FFprobe to inspect actual duration, resolution, FPS and streams. Use FFmpeg for audio extraction, conversion, mixing, encoding and inspection.

• Install a compatible local multilingual Whisper implementation (for example faster-whisper in a venv, CPU int8 where suitable, or an equivalent supported local engine). Choose model size for the machine. Use genuine segment and word timestamps; never invent timestamps.

• Build a script to produce reusable transcription JSON, media metadata, frame-based timelines and H.264/AAC MP4 output. Cache metadata and transcripts to avoid redundant processing.

• Keep all @remotion packages on matching versions. Resolve React, R3F and Three.js peer dependencies without forcing incompatible installs. Verify compilation before moving on.

E. Deterministic animation

Use useCurrentFrame and useVideoConfig for timing. Pause GSAP timelines and explicitly seek from the current frame; use Remotion-compatible ThreeCanvas and frame-synchronized Lottie. Avoid uncontrolled requestAnimationFrame, timers, randomness and wall-clock-driven physics. Use seeded random values when needed.


---

INSTALLER  /  03

Optional Blender and upgrades

Core editing must work without these extras. Detect existing installations and evaluate compatibility, storage, RAM and realistic rendering speed. Install the lightweight recommended extras if supported and authorized. Treat heavyweight tools as optional, not core blockers.

F. Blender + Python API

• If Blender is already installed, detect the executable and version. Otherwise offer to install a current stable compatible release from blender.org or a trusted package manager. Ask only for any required installation permission or significant download approval.

• Use Blender built-in Python (bpy), not an unrelated pip bpy package. On macOS check /Applications/Blender.app/Contents/MacOS/Blender; on other systems discover the executable. Test background rendering with a local Python script.

• Build one reusable Blender scene with camera, area lights, metallic gold ring, glass/metal smartphone and camera keyframes. Render actual frames in Eevee or Cycles with supported CPU/GPU settings. Verify the result and retain .blend and .py files.

• Use Blender-rendered image sequences or MP4 in Remotion. Cache models and renders. Report realistic hardware limits. Ask whether to use Blender for each new creative project unless already specified.

G. Recommended lightweight extensions

• @react-three/drei: model loading, environment lighting, shadows and helpers.

• @react-three/postprocessing: bloom and depth of field; test deterministic rendering.

• GLSL shaders: custom material effects, water-like distortion, particles and gradients; built into the Three.js workflow.

• D3.js: animated charts and data visualizations; optional local package.

• HDRI: approved, licensed environment maps for realistic reflections; download only useful assets.

H. Install on demand, not all at once

Rapier physics (@react-three/rapier), Theatre.js, PixiJS, Motion Canvas, Rive, MapLibre GL, Manim, OpenCV, MediaPipe, PySceneDetect, WhisperX, DeepFilterNet, pyloudnorm, Pedalboard, Librosa, Demucs, SAM 2 and upscaling/restoration models may be added when a specific project needs them. Mixamo is an external rigging service, not a local package. Verify versions, licenses and hardware requirements; avoid forcing expensive GPU models or duplicate frameworks.


---

INSTALLER  /  04

Reusable editing workspace

I. Build or reuse this project layout

```text
AI-Video-Studio/
  CLAUDE.md
  .claude/skills/video-editing/SKILL.md
  .claude/skills/video-branding/SKILL.md
  brand/              # tokens, style guide, feedback
  src/                # Remotion compositions/components
  public/             # controlled runtime assets
  shared/             # licensed fonts, SFX, 3D models
  scripts/            # probe, transcribe, render, verify
  projects/<id>/      # isolated input and project data
    input/            # preserve originals
    transcript/       # JSON with actual timestamps
    timeline/         # editable scene timing
    previews/
    final/
    temp/
  tests/
  README.md
  install-report.md
```

J. Create persistent skills

• Create or update CLAUDE.md with concise routing, workspace conventions and non-destructive editing rules. Preserve unrelated existing instructions.

• Write .claude/skills/video-editing/SKILL.md with valid YAML frontmatter (name: video-editing, description), $ARGUMENTS and the full project workflow. Provide /video-editing and a natural-language alternative.

• Write .claude/skills/video-branding/SKILL.md with name: video-branding, description and instructions for updating brand tokens, fonts, logos, CTAs and preview. Follow current Claude Code skill documentation.

• Build shared components for opaque explanation scenes, kinetic typography, word-level captions, diagrams, charts, product/device UI, 3D objects, animated cursor and ripple, CTA, transitions and sound events. Use staticFile and safe asset paths.

• Make default composition 1080x1920, 9:16, 30 FPS for audio-only; preserve source FPS where practical. Support 16:9 and 1:1. Preserve original voice, duration, cuts and grading unless requested otherwise.


---

INSTALLER  /  05

Editing and brand rules

K. Neutral brand first

Create brand/tokens.json, brand/style-guide.md and brand/feedback.md. Preserve any existing approved brand. Otherwise use a neutral provisional design: off-white #F5F5F5, charcoal #111111, neutral gray #A3A3A3, blue #2563EB and white #FFFFFF. Use Manrope headlines and Inter captions if available under suitable licenses. Do not copy another creator’s name, profile, logo or tagline.

L. Ask only missing creative choices on each real project

• Editing mode: Only Motion Editing (no new generated or stock images) or Motion Editing + Supporting Images (motion remains primary; use approved images as needed). Original source footage and supplied logo assets are allowed in both modes.

• Blender: Use Blender or existing animation engines only. Respect the chosen mode; do not silently substitute Blender when declined.

• Audio: Low-volume licensed background music or no music. Use subtle synchronized SFX; never force music when disabled. Ask aspect ratio and input source type only if unclear.

M. Semantic motion and audio

• Animate meaningful setup, action and result for each concept. Do not deliver caption-only edits, random decorative icons or static slides. During full-screen explanations, hide underlying talking-head footage completely while retaining narration. For audio-only content, cover the full timeline with meaningful visuals.

• Use actual narration timing. Preserve original facts and label illustrative data, UI and fictional scenarios. Do not invent features, statistics, user reviews or guaranteed results.

• Default Hindi/Hinglish captions to Roman Hinglish, English to English, unless requested otherwise. Use readable two-line captions, safe zones, and selective keyword highlights. Use appropriate fonts for other languages.

• Mix SFX only at meaningful actions. Start very low, measure loudness and adjust to preserve clear narration. Use only licensed or original sounds. If licensed music is unavailable, omit it and report the limitation.

N. Two creative workflows

Support direct Claude editing or an externally supplied ChatGPT creative brief. If a full editing prompt is supplied, implement it rather than repeating creative planning. Preserve brand and shared assets; keep project-specific media isolated.


---

INSTALLER  /  06

Actual tests and handover

Run these tests yourself. Do not mark an installation or engine as working merely because the package installed. Test actual rendered files, inspect representative frames and inspect audio and video streams with FFprobe.

O. Core smoke-test suite

• Compile/type-check the Remotion project. Run a 5–10 second 9:16 test composition with a neutral brand, moving text, captions, a technical diagram and a licensed or original sound effect. Render MP4 and inspect frames.

• Render separate short GSAP, R3F/Three.js and Lottie test compositions. Confirm real motion at separated frames, correct duration and no blank output. Save each result in tests/.

• Test FFmpeg and FFprobe on the rendered media. Verify actual resolution, frame rate, codec, duration and audio stream. Test real multilingual speech transcription on a suitable available clip; if none exists mark real-speech verification pending.

• If Blender is selected and available, run a separate 10-second 3D test or shorter smoke render using gold jewellery, a smartphone, an architectural object and a stylized character if suitable assets are available. Do not claim photorealism if not achieved.

• If optional modules are installed, test each with a small relevant task. Report skipped, pending or failed modules separately. Fix errors and rerun failed core tests.

P. Installation report and readiness

Create install-report.md with OS/architecture, detected tools, exact versions, install actions, dependency lockfiles, actual render paths, test outcomes, remaining blockers, optional modules, hardware limitations and the next editing command. Report actual evidence, not invented results.

Use READY TO USE only when the core compilation and real MP4 render tests pass. If transcription is pending due to missing speech, say so. If Blender is skipped or failed, core can still be ready; distinguish its status.

Q. Execution instruction

EXECUTE NOW. Do not stop at an installation plan. Install what is missing, configure the workspace, implement the skills, run actual tests, repair errors, and hand over a usable local editor. Continue automatically through routine stages. Only interrupt for genuine permission, sign-in, paid services, destructive changes or unresolved blockers.


---

AFTER INSTALLATION  /  07

Your first real video

Option A — Claude handles the edit

Place your source MP4, MOV, MP3 or WAV in your authorized project input folder. Open Claude Code in the studio and use this single request. Replace the path with your actual file.

```text
/video-editing
Edit projects/demo/input/voiceover.mp3.
Mode: Only Motion Editing. Blender: No.
Ratio: 9:16. Music: Off. Natural subtle SFX.
Use my saved brand and actual narration timing.
Create a real representative preview before final export.
```

Option B — ChatGPT directs, Claude executes

Give ChatGPT the script, target duration, brand, selected editing mode, Blender choice and audio preference. Request one complete Claude Code execution brief with scene-by-scene setup, action, outcome, narration synchronization, captions and SFX. Paste that brief into Claude Code with the actual media path.

Personalize the brand

```text
/video-branding
Creator: [your name / brand]
Handle: [your social handle]
Colors: [your palette]
Logo: [your local approved file]
Caption style: [your preference]
Save my brand and render a short branding preview.
```

Preview, approve and export

Render a representative 15-second preview (or the entire short clip if shorter). Inspect actual frames and audio, and wait for creative approval. After approval render the complete H.264/AAC MP4; verify duration, dimensions, FPS, audio, captions and file integrity. Preserve editable source and originals.

Approval message: I approve the preview. Render the complete video and verify the final file. Preserve my original media and editable project.

After reviewing the final video, clean only verified disposable files within the project preview/temp folders, with explicit approval and a cleanup manifest. Never delete originals, final MP4, editable source, required assets, shared brand, credentials or unrelated projects.


---

REFERENCE  /  08

Official resources and limits

Claude should consult current official documentation before selecting versions or installing packages. The following are starting points; this PDF does not pin an unverified future release.

Claude Code quickstart: https://code.claude.com/docs/en/quickstart

Claude Code skills: https://code.claude.com/docs/en/skills

Remotion documentation: https://www.remotion.dev/docs/

Remotion agent skills: https://www.remotion.dev/docs/agents/skills

Remotion licensing: https://www.remotion.dev/docs/license/pricing

Node.js: https://nodejs.org/en/download

FFmpeg: https://ffmpeg.org/download.html

Python: https://www.python.org/downloads/

Faster Whisper: https://github.com/SYSTRAN/faster-whisper

GSAP: https://gsap.com/docs/v3/

React Three Fiber: https://r3f.docs.pmnd.rs/

Lottie: https://www.remotion.dev/docs/lottie/

Blender: https://www.blender.org/download/

Blender Python API: https://docs.blender.org/api/current/

Important practical limits

• A local agent cannot run without account access and OS/agent permissions. Do not disable safeguards to simulate automation.

• Rendering and model downloads may take substantial time and storage; use hardware-appropriate settings. Realistic characters require suitable models, rigs, materials and animation skill.

• Commercial use depends on applicable software, font, music and asset licenses. Verify Remotion licensing and service terms for the intended organization.

• This document has not been executed on the recipient’s computer. The installation report and actual test renders are the evidence of readiness.

If Claude cannot read this PDF

Place the accompanying plain-text Markdown edition in the workspace, then ask Claude Code to read it completely and execute the installation section. Both editions contain the same setup directions. Do not upload both unless needed.