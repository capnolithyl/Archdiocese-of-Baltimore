# Standalone project plugins

Keep the Baltimore Content Migration plugin in `plugins/baltimore-content-migration/`, not in `theme/`.

Extract the complete v1.2.0 plugin ZIP into this directory (the ZIP already contains the plugin's folder). Commit its source, data catalogs, images and tests together. Do not add the installer ZIP itself to source control.

The theme ZIP builder in `node_scripts/zip.js` packages only `theme/`. The separate Build migration plugin workflow validates and packages the importer as a downloadable Actions artifact. It never installs or activates the plugin automatically.

Manual packaging from the repository root:

```sh
(cd plugins && zip -r ../baltimore-content-migration.zip baltimore-content-migration)
```

Import records on staging after backing up the database and uploads. Plugin deletion does not delete the records.
