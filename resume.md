# Baltimore checkpoint · 2026-12-23

Read [AGENTS.md](AGENTS.md), [README.md](README.md), [architecture](docs/architecture.md) and the related [GIS-2 checkpoint](https://github.com/capnolithyl/GIS-2/blob/main/resume.md).

## Current objective
Complete the Archdiocese of Baltimore WordPress rebuild and integrate the standalone GIS-2 directory without duplicating its data or behavior in the theme.

## Accomplished / last known state
- Classic _tw PHP theme, Tailwind 4, ACF Pro, Gravity Forms, theme.json and Gutenberg. Homepage, desktop/mobile header, predictive search and editable quicklinks, footer and reusable interior templates implemented.
- Media Center with four local types plus Captivate Podcasts and YouTube Videos (Events excluded); Policy Library with hierarchical navigation and regular editable landing page; Ministries & Offices archive and single views with shared sidebar navigation; Staff CPT and Staff Grid.
- [Content/support block documentation](docs/blocks.md) and 12 individual guides completed. Legacy Contact & Form remains supported for existing content; use its pattern for new sections. Last implementation/documentation baseline: [Dec 16 commit](https://github.com/capnolithyl/Archdiocese-of-Baltimore/commit/b9567f8fa65961628f49bd22166df1ec26546fa4).
- Content migration is a separately packaged plugin; setup in [plugins/README.md](plugins/README.md), now v1.4.2 (fix demo Trash child attachment guard; owner reported skipped posts in prior version) with reusable demo taxonomy terms and staging-only generic demo generation and ownership-scoped Trash actions; CI and runtime verification pending. Owner reported running imports on staging; verify migrated content, headings and links there rather than assuming completeness.
- GIS-2 v0.6.0 is implemented independently with native parish/school/job posts, worship sites, CSV tools, geocoding and a reusable Gutenberg block. Owner reported importing Baltimore test data and viewing the directory. Latest jobs build delivered; installation/live sync not yet confirmed.

- RSS News now supports optional 1–4 configurable tabs, RSS/local public content/upcoming The Events Calendar events, per-tab counts and links. Existing untabbed mode retained. Source changes committed; build, staging and live event integration still require verification. GIS work paused by owner.

- Shared post sharing component added for news, campaigns and events (TEC classic single-event hook); X, Facebook, copy link. Generic editorial single layout now uses the event Figma baseline: archive backlink, navy title, optional date, compact right-aligned sharing, capped uncropped featured image and same-type navigation. Source changes only; build and live verification pending.

- News landing and native category archives now share Media Center slider/card components; dynamic category sidebar, seven recent posts per category, paginated category grids and contextual single-post backlinks. Existing /news/ page uses slug template automatically. Owner verified category archive rendering; All News homepage fallback fixed in source, deployment pending.

## Next actions
1. Install The Events Calendar on staging, build/deploy theme, configure homepage News and Events tabs and verify event ordering, keyboard interaction, editor preview and legacy RSS behavior. Verify current staging theme, plugin versions and migrated content; complete responsive/design QA, including the ministry sidebar and media player integration.
2. Verify the Staff archive and shared mobile sidebar dropdowns (mobile grid row stretch and nested ministry scroll fixed in source) (News, Staff, Policies, Ministries, Media Center, Diocese Resources) on staging; verify Feature Grid, Image CTA Grid and Staff Grid at 399/400/402px using new xs breakpoint; verify Feature Banner and Stats stacked mobile CTAs; verify gold stars on grouped and standalone policy headings at all widths; review remaining Figma requirements. Full staff table remains separate.
3. Integrate GIS Directory blocks on Find a Parish, Find a School and jobs pages. Configure approved theme colors; verify list mode now and maps when keys arrive. Follow GIS-2 checkpoint for Paylocity/MassTimes and county boundaries.
4. Before launch, verify navigation/search, forms, content, accessibility, caching and backups; confirm domain transition and indexing settings.

## Verification / constraints
Repository features are documented, not a claim of current live deployment, full design approval or launch readiness. No CLI/SFTP deployment performed as part of this checkpoint. Theme source is `theme/`; `npm ci`, `npm run bundle` build the installer, with local deployment separate. Current staging is intended to become production at launch; confirm before any live changes.

- Podcast and Video CPTs unregistered without deleting records; shared Captivate players and cached YouTube RSS cards retain both sources. Configure URLs/channel in Customizer. Shared media slider and YouTube cards now match the existing thumbnail hover zoom. External YouTube See All opens a new tab; native smooth anchor scrolling accounts for the fixed header. CI build and PHP lint passed; outdated media CPT assertions and missing YouTube test dependency corrected, rerun pending. Deployment and live feed verification pending.
