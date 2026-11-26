# AI Editing Skill Installer for Claude Code

Automatic setup (V2.1) is the recommended version. V1 is preserved as historical documentation. This package is for any creator; branding is customizable.

## Required animation engines — V2.1

All new installations and upgrades must provision GSAP, React Three Fiber and Lottie in the main reusable Remotion project, not just isolated test folders. Required npm packages: `gsap`, `three`, `@react-three/fiber`, `@remotion/three`, `@remotion/lottie`, `lottie-web`. Inspect the existing package.json, package manager, lockfile, React and Remotion versions first. Keep all @remotion packages on the same compatible version; select compatible React Three Fiber/Three.js peer versions. Install missing packages with the existing package manager, retain working versions, and never force or ignore peer dependency errors. Record resolved versions in the dependency manifest. These engines are required capabilities, not a requirement to use all three in every scene.

- GSAP: complex stagger, masks, transformations and timelines. Use paused timelines explicitly seeked to the composition's current frame/fps; clean up timelines on unmount. No wall-clock playback.
- React Three Fiber + Three.js: real 3D geometry, materials, lights, camera, and frame-driven transforms; use Remotion's ThreeCanvas integration and deterministic frame timing. Check WebGL/renderer compatibility; report failures honestly.
- Lottie: original or licensed reusable animation JSON, imported through @remotion/lottie with deterministic frame synchronization. Save assets separately; no uncontrolled autoplay or external assets required at render time.

Automatically compile and render one short MP4 smoke test for each engine (GSAP stagger/mask, R3F rotating lit 3D object, Lottie animated vector). Verify each MP4 with ffprobe and inspect representative frames. If tests fail, diagnose and repair without unnecessary questions; if blocked, report which engine failed rather than claiming all are ready. Keep successful components/assets and register all engines and selection rules in CLAUDE.md, the project's permanent video-editing SKILL.md, component registry and dependency manifest. Preserve approved branding and original media. Do not ask routine installation questions. Required login, permissions, paid services and destructive changes still require user action.

The creator reported successful visual tests of all three engines on 26 November 2026 and approved their permanent inclusion. This is a user-reported result, not independent verification of local installed versions or cross-platform compatibility.

## Use

Open Claude Code in your local editing workspace. Give it this directory and request: "Read SKILL.md and guides/V2.md. Install and configure my AI video editor automatically, using the V2.1 workflow. Verify with a real test render." The private repository must be accessible to your local GitHub account. To install as a project skill, copy this entire directory to .claude/skills/ai-editing-skill-installer/ in your editing workspace, then run /ai-editing-skill-installer in Claude Code. Alternatively use install.py from the checkout. After setup, use the generated /video-editing skill.

## Contents

- SKILL.md — installer agent instructions
- install.py — copies the skill into a project, without overwriting existing files
- guides/V1.md — original manual guide
- guides/V2.md — current automatic guide
- notion/V1.md — archived Notion workflow and prompt (reconstructed)
- notion/V2.md — latest Notion page instructions (attachment references replaced)

Original V1/V2 PDF binaries are not included in this commit; they remain in the original ChatGPT conversation. The Markdown guides preserve the full guide text. No personal assets, credentials, or tokens included. Local installation and render were not executed in this repository. Claude Code must perform and verify them on the user's computer. Official docs: https://code.claude.com/docs/en/quickstart and https://www.remotion.dev/docs/.

Notion source: https://app.notion.com/p/42499ef2dc7c81aba9e8c146f6d78731
