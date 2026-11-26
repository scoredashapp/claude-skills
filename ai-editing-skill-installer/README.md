# AI Editing Skill Installer for Claude Code

Automatic setup (V2) is the recommended version. V1 is preserved as historical documentation. This package is for any creator; branding is customizable.

## Use

Open Claude Code in your local editing workspace. Give it this directory and request: "Read SKILL.md and guides/V2.md. Install and configure my AI video editor automatically, using the V2 workflow. Verify with a real test render." The private repository must be accessible to your local GitHub account. To install as a project skill, copy this entire directory to .claude/skills/ai-editing-skill-installer/ in your editing workspace, then run /ai-editing-skill-installer in Claude Code. Alternatively use install.py from the checkout. After setup, use the generated /video-editing skill.

## Contents

- SKILL.md — installer agent instructions
- install.py — copies the skill into a project, without overwriting existing files
- guides/V1.md — original manual guide
- guides/V2.md — current automatic guide
- notion/V1.md — archived Notion workflow and prompt (reconstructed)
- notion/V2.md — latest Notion page instructions (attachment references replaced)

Original V1/V2 PDF binaries are not included in this commit; they remain in the original ChatGPT conversation. The Markdown guides preserve the full guide text. No personal assets, credentials, or tokens included. Local installation and render were not executed in this repository. Claude Code must perform and verify them on the user's computer. Official docs: https://code.claude.com/docs/en/quickstart and https://www.remotion.dev/docs/.

Notion source: https://app.notion.com/p/42499ef2dc7c81aba9e8c146f6d78731
