---
name: ai-editing-skill-installer
description: Set up or repair a local motion-first AI video editing studio with Claude Code, Remotion, FFmpeg, transcription, reusable branding and video-editing skills. Use when installing or upgrading a personal AI video editor.
disable-model-invocation: true
---

# AI Editing Skill Installer — V2.1

User arguments: $ARGUMENTS

Default to the automatic V2.1 setup (V2 guide with all three mandatory animation engines). Read the bundled guides/V2.md and notion/V2.md next to this skill. V1 is archival only. If they are not locally available, read the checked-out source repository's files before acting.

Execute the setup in the user's authorized local workspace, not in a remote chat without local access. Detect operating system, architecture, shell, package manager, existing workspace and dependencies yourself. Do not ask users to check versions manually. Use trusted official installation instructions for Node LTS/npm, FFmpeg/FFprobe, Git, Python, local multilingual Whisper, Remotion/React/TypeScript and Remotion's current agent skills. Install only missing compatible dependencies, using a Python virtual environment and project-local package installs where appropriate. Preserve existing projects, locks and configurations. Diagnose and repair routine failures. Stop only for necessary authentication, mandatory permission, purchases, destructive changes, or unresolved blockers; never bypass permission controls.

Create a working Remotion studio with a real motion/caption/audio sample, frame-based animations, two aspect ratios (9:16 default and 16:9), local media ingest and transcription, semantic storyboard, scene timeline, audio event timeline, reusable animation components, captions and branded CTAs. Configure neutral editable branding; never copy the guide author's personal identity. Create brand tokens, style guide and reusable project-level .claude/skills/video-editing/SKILL.md. Merge instructions into CLAUDE.md without deleting existing unrelated rules. Create optional branding workflow. Use the valid current Claude Code skill conventions.

## Required animation engines — V2.1

All new installations and upgrades must provision GSAP, React Three Fiber and Lottie in the main reusable Remotion project, not just isolated test folders. Required npm packages: `gsap`, `three`, `@react-three/fiber`, `@remotion/three`, `@remotion/lottie`, `lottie-web`. Inspect the existing package.json, package manager, lockfile, React and Remotion versions first. Keep all @remotion packages on the same compatible version; select compatible React Three Fiber/Three.js peer versions. Install missing packages with the existing package manager, retain working versions, and never force or ignore peer dependency errors. Record resolved versions in the dependency manifest. These engines are required capabilities, not a requirement to use all three in every scene.

- GSAP: complex stagger, masks, transformations and timelines. Use paused timelines explicitly seeked to the composition's current frame/fps; clean up timelines on unmount. No wall-clock playback.
- React Three Fiber + Three.js: real 3D geometry, materials, lights, camera, and frame-driven transforms; use Remotion's ThreeCanvas integration and deterministic frame timing. Check WebGL/renderer compatibility; report failures honestly.
- Lottie: original or licensed reusable animation JSON, imported through @remotion/lottie with deterministic frame synchronization. Save assets separately; no uncontrolled autoplay or external assets required at render time.

Automatically compile and render one short MP4 smoke test for each engine (GSAP stagger/mask, R3F rotating lit 3D object, Lottie animated vector). Verify each MP4 with ffprobe and inspect representative frames. If tests fail, diagnose and repair without unnecessary questions; if blocked, report which engine failed rather than claiming all are ready. Keep successful components/assets and register all engines and selection rules in CLAUDE.md, the project's permanent video-editing SKILL.md, component registry and dependency manifest. Preserve approved branding and original media. Do not ask routine installation questions. Required login, permissions, paid services and destructive changes still require user action.

The creator reported successful visual tests of all three engines on 26 November 2026 and approved their permanent inclusion. This is a user-reported result, not independent verification of local installed versions or cross-platform compatibility.

Editing mode A is Only Motion Editing (no new generated images; supplied approved branding assets allowed). Mode B is motion-first plus genuinely necessary supporting images. Ask for mode when needed on real projects, not during installer setup. Preserve original media, voice, cuts and duration. Fully opaque explanations must hide talking-head footage, while narration continues. Every concept needs a visual setup, action and outcome. Captions use Roman Hinglish for Hindi/Hinglish by default or the chosen language; use readable two-line safe-zone layout. Use synchronized sound effects and appropriately licensed topic-based music. Never fabricate data or product features.

Run real compilation, render smoke test and FFprobe verification. Inspect frames. Test transcription on suitable local sample if available; disclose if not validated. Report versions, file paths, pass/fail and limitations. Say ready only when the core render works. Provide next command and optional branding step. Never claim actual local tests if not run.

For each actual video, render a preview, await approval, then render and verify final. Cleanup only after explicit final approval: scoped disposable files, manifest first, preserve source media, final render, editable project, required assets, timeline, reusable components, credentials and personal browser sessions. No unrestricted deletion.

The installer is an agent-driven setup workflow, not a precompiled editor or unattended OS installer.