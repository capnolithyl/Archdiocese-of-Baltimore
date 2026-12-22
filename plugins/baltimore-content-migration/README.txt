Baltimore Content Migration 1.4.2
=================================
Requirements: WordPress 6.0+, PHP 8.0+, Baltimore theme/CPTs for policies.

SAFE REPLACEMENT
1. Back up the staging database and wp-content/uploads.
2. Deactivate the four old Baltimore demo plugins. Do NOT use their Remove or Cleanup buttons.
3. Upload this ZIP in Plugins > Add New > Upload Plugin, then activate.
4. Open Tools > Baltimore Content Migration. Preview the policy catalog.
5. Review conflicts and the expected 142 matches / 21 missing (the live database may have changed since the audit).
6. Apply if correct. Missing policies/appendices become EMPTY DRAFTS; matching records receive missing migration identity/source metadata only. Existing bodies, slugs, titles, post statuses, parents, term relationships, ACF values and media are not replaced.
7. Preview again: a successful repeat should have zero missing records, unless new records were removed or conflicts remain.
8. The old inactive plugins can be deleted after verifying the site. Their supplied versions have no uninstall or deactivation deletion hooks; their manual cleanup routines are destructive.

CONTENT AND IDENTITY
- Bundled 163-document policy catalog: 150 numbered entries, 13 appendices; no authoritative bodies yet. Audit data is from Dec 15, 2026; source URLs and labels need per-document verification during the body import. Audit WP IDs are never used for matching.
- Match by section and policy number, prior owner keys, migration key/source URL, or canonical slug. Multiple matches are flagged; existing trash/drafts are not restored or published.
- Existing term names and relationships are preserved, including the old Fiscal Services 100 folder label; rename explicitly after editorial review. New records receive the appropriate existing/new folder. No automatic repair of existing term assignment.
- Original 28 Media Center samples and 3 news samples, with all 31 images, are available for explicit staging-only recovery as drafts. Recovery skips existing fixtures and unavailable old CPTs/taxonomies (e.g. the historical balt_event CPT); it does not convert old events to The Events Calendar. Reused or existing images remain untouched. Original fiscal demo text and the prior policy catalog are kept as fixture data, not used to publish new policy placeholders.
- Existing database content is not embedded in this ZIP. Keep database and uploads backups to preserve editorial changes and media.

NO AUTOMATIC DELETION
No activation/deactivation/uninstall data changes or destructive cleanup action. Old ownership metadata is preserved. All apply operations require administrator permission, a valid nonce and inactive legacy plugins. A lock guards concurrent applies. If an interrupted request leaves the lock option balt_migration_running behind, verify the partial results before removing it with WP-CLI (wp option delete balt_migration_running). A repeat apply will match successfully inserted records. Any reported assignment/image failure needs manual review; the plugin will not overwrite existing content to repair it.

NEXT RELEASES
Official policy bodies (implemented in 1.1.0), attachments, selected live pages, recent news, events, videos, podcasts, other CPTs and redirects. No live remote content fetching or automatic publishing in 1.0.0.

VALIDATION
PHP syntax checked; in-memory contract test exercised catalog counts, 142 matches, 21 empty drafts, existing field preservation, idempotent repeat, ambiguous duplicates and fixture/asset counts. Not tested on an actual WordPress instance; preview on staging before applying.

== 1.1.0: Official policy body import ==
Upgrade over 1.0.0. Run catalog Apply first to create missing draft records and register their source identities. The new Official policy bodies section fetches up to five source pages per preview. Review proposed and current body, then explicitly select records to import. Nonempty records are never preselected. This operation changes selected bodies of existing published records without changing their publication status; newly created drafts stay drafts. Use a development/staging site and make a database backup first. No publishing or deletion operations are included.

Each preview expires after one hour and is tied to the current user. Apply uses the exact cached preview, checks the original record snapshot and source identity, and stores the previous body/excerpt/resource snapshot in repeatable _balt_migration_policy_backup metadata before updating the post. WordPress revisions remain available if enabled. Demo-only excerpts are cleared. Existing ACF resource values remain unchanged. Sidebars' explicitly labeled resource links are collected as candidates in _balt_migration_resource_candidates; attachments, inline images and internal URLs are not localized yet. The direct PDF policy is verified by signature and linked, not transcribed or downloaded into the media library.

Source parsing requires PHP DOM and outbound HTTPS access to policy.archbalt.org. The importer uses the verified Infinite theme content area and checks a heading against the policy identifier. Missing or ambiguous content, embedded forms/media, nonempty separate page-builder content and source failures are reported for manual review. Simple paragraphs and headings become native blocks; more complex markup uses sanitized Classic blocks. Exact text and original numbering should be reviewed, particularly complex formatting, links, lists and tables. This is not a validated complete crawl; verify each batch against the source. The legacy fixture recovery and catalog functionality are retained unchanged.


== 1.2.0: Ministries & Offices ==
The Ministries section replaces the standalone Baltimore Ministry Import plugin.
Deactivate that plugin if it was installed; it is no longer needed. The bundled
catalog contains 20 original menu destinations plus 15 related pages, organized
into 10 provisional groups and 10 standalone entries. The additional links
requiring editorial review are in data/ministry-review-links.csv.

Deploy the Ministries CPT and group taxonomy before importing. Preview first.
Apply creates missing records as drafts, or, only on archbalt.diocesanweb.org,
new published placeholders if the explicit publication checkbox is selected.
Existing records (including prior imports, drafts and trashed items) are never
updated or published by this importer. Matching uses migration identity, original
source metadata (including the standalone importer's legacy key), title and slug.
Ambiguous matches or conflicting source metadata are reported and skipped.
A failed group assignment leaves the new record as a draft for manual review.
No complete ministry bodies or images are copied. Review the proposed groups and
replace placeholder text before launch. The plugin can be deleted after use;
imported records remain ordinary WordPress content.

Repository location: plugins/baltimore-content-migration/ (outside theme/).
Package for WordPress by zipping that directory with its folder name at the ZIP
root. The theme ZIP builder packages theme/ only, not this plugin.

1.3.0: News fixture recovery adds 15 fictional drafts across three demo categories. Existing posts are preserved; publish the new drafts manually to test the news archive. Existing bundled images are reused.

1.4.0: Tools > Baltimore Demo Content discovers public admin-visible post types. Generate 1–30 fictional drafts per request with existing taxonomy terms and bundled sample images where supported. The balt_migration_demo_generated action permits type-specific metadata extensions. Trash requires confirmation and only targets records marked by this new generator. Legacy fixtures, migration records, terms and attachments are not deleted. Staging only. Specialized event dates and other custom fields are not populated by the generic generator.

1.4.1: Generate three marked demo terms per eligible public taxonomy and assign new posts to them. Existing terms are not modified; demo terms remain for reuse after posts are trashed.

1.4.2: Ignore attachments and revisions in child-content protection when trashing generated posts; count only non-trashed demo posts in the admin table. Media remains untouched.
