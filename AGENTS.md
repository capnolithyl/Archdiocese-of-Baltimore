# Baltimore project instructions

This repository owns the Archdiocese of Baltimore WordPress theme and project-specific tools. The reusable directory plugin is maintained independently in [GIS-2](https://github.com/capnolithyl/GIS-2); read its [checkpoint](https://github.com/capnolithyl/GIS-2/blob/main/resume.md) for integration work. Reusable DPI Blocks functionality lives in the separate DPI Blocks repository.

## Continuity workflow

- At the start of a new chat/session, read [resume.md](resume.md) first, then inspect relevant code, documentation, current branch/HEAD and any known task tracker. Check deployed/installed versions separately from repository state.
- Before finishing each turn, check whether it produced a durable decision, completed task, finding, test result, error, blocker or changed next step. If so, update the relevant documentation and **rewrite resume.md in place** with the current state. Commit the checkpoint with the work where practical; update both repositories when a shared dependency or handoff changes.
- Keep resume.md under 500 words: current objective, completed/verified state, unresolved issues, next concrete steps and links. Replace obsolete tasks rather than accumulating a chronological log. Git history preserves previous checkpoints; durable design decisions and technical detail belong in their own documentation.
- Distinguish implemented, locally tested, owner-reported and independently verified live behavior. Never claim tests or deployments that did not happen. Record blockers and failed writes honestly. If no meaningful state changed, no checkpoint write is needed.
- Preserve unrelated changes; never commit secrets, private client data, credentials or sensitive configuration. Do not perform live deployment or destructive data operations merely to update a checkpoint.

## Development rules

- Read [README.md](README.md) and [architecture](docs/architecture.md) for ownership and build conventions. Use the approved Figma design for theme presentation, not as a replacement for the PHP production architecture. For GIS use the accepted legacy visual baseline until a new design is supplied.
- Maintain the classic _tw PHP theme with Tailwind 4, theme.json, ACF Pro and Gutenberg-compatible blocks; follow existing block/field ownership and naming. Reuse components and scoped utilities instead of duplicating them. Do not create parallel parish, school or job records in the theme.
- Prefer regular editable WordPress pages for content landing pages where editors need control. Keep the client-facing [block guide](docs/blocks.md) and corresponding individual guides current; update architecture for lasting technical changes.
- Build and test frontend and editor assets; check responsive behavior, accessibility and existing integrations. Follow documented npm commands, keep migration plugin packaging separate, and never commit generated bundles or SFTP credentials.
- Routine focused commits go to main; use separate branches for major experiments. CI validates builds but does not deploy; local SFTP deployment is a separate action. Verify staging before claiming readiness.
