# Archdiocese of Baltimore

**Project continuity:** [Agent instructions](AGENTS.md) · [Current checkpoint](resume.md).

The WordPress website theme and supporting project tools for the Archdiocese of Baltimore.

## Content editors, support and client reviewers

Start with the **[Website blocks: content and support guide](docs/blocks.md)**. It explains which blocks to choose, what each setting does, how to edit them and how to troubleshoot common problems. Each of the twelve supported custom blocks has its own guide. The old Contact & Form block is supported for existing content; use its pattern for new sections.

The Styles / Block Showcase page can be used as a visual companion when it has been added to WordPress.

## Current implementation (December 16, 2026)

- Custom homepage sections, desktop/mobile navigation, predictive search and configurable quicklinks, sitewide footer and reusable interior pages.
- Media Center block and dedicated filterable page template with six media categories (Events are excluded).
- Policy Library with hierarchical categories and document navigation.
- Ministries & Offices archive and single ministry pages with shared drill-down navigation.
- Staff records and Staff Grid; the full table directory and GIS integration remain separate work.
- Content migration tooling is distributed separately from the theme. See [plugins/README.md](plugins/README.md).

This describes repository code, not verification of live content, design approval or final launch readiness. Media player integration and visual QA remain separate tasks.

## Development and support reference

The custom PHP theme is based on _tw, with Tailwind CSS 4, theme.json, ACF Pro and Gravity Forms. The Font Awesome field extension supports icon selectors. See [technical architecture](docs/architecture.md) for ownership, content models and deployment.

```bash
npm ci
npm run dev
npm run watch
npm run bundle     # build theme and create baltimore.zip
npm run deploy     # build + SFTP upload using local settings
npm run ship       # build, commit on main, push and deploy
```

Theme code lives in `theme/`. Generated CSS and compiled editor JavaScript are ignored by Git. The theme bundle includes only that directory. The migration plugin has a separate packaging workflow. Never commit credentials.

Commit related changes directly to `main` for routine project work; use branches for major experiments. GitHub Actions validates builds; local deployment commands handle SFTP. Check CI and staging before considering a change complete.

### Tailwind CSS conventions

Use utility classes directly in PHP templates, first-party HTML and JavaScript-rendered markup. Keep existing semantic, JavaScript and WordPress hooks when moving styling. Use `@apply` for scoped styling of native Gutenberg markup, plugin output, or shared interaction states that cannot reasonably be expressed on the element. Define design tokens in `@theme` and genuinely reusable primitives with `@utility`. Keep raw CSS limited to necessary custom properties, keyframes, complex runtime transitions, asset masks and browser integration. Use rem-based named breakpoints (`xs` at 25rem, `desktop` at 62rem and `policy-resources` at 75rem) to keep responsive variants ordered. Build both frontend and editor CSS and run smoke checks.

## Documentation maintenance

When changing an editor-facing setting, update the corresponding guide in `docs/blocks/` in the same commit. Update [the block index](docs/blocks.md) if blocks or patterns are added or retired, and the architecture document when technical ownership or content models change.
