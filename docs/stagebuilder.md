# Stagebuilder private test site

Stagebuilder is available for private testing at https://stagebuilder.lssk.no/ as a standalone web application. It runs separately from WordPress.

## Access

The initial test site uses a shared username/password. Obtain both privately from Peter; credentials are not stored in this repository. The browser may show its own sign-in dialog rather than a page inside the app.

Authentication protects both the application and its bundled files. Individual accounts can be introduced later without changing the address. Individual accounts, password resets and shared project storage are not implemented in this deployment.

## Version

Deployed on 2 December 2026 from the privately supplied `Stagebuilder-test-20261201.92.zip`:

- Build: `20261201.92`, dated 1 December 2026.
- Development: `v15-dev`.
- Application metadata: `pluginVersion` `1.2.0-beta.48`.

This is the supplied snapshot, which may not be Kenneth's newest version. The ZIP and game source have not been published in this repository.

## Project storage

Projects are currently saved in each browser's local storage. They do not automatically follow you between devices, browser profiles, WordPress and this standalone site. Use the app's whole-project backup/export and import functions to move work.

Server backups do not protect project files stored only in a user's browser. Keep exported project backups separately.

## Updating the app

Obtain a new ZIP from Kenneth and check its structure and version before deployment. Serve the complete `app/` directory; its root HTML loads files from several subdirectories. Retain the previous release for rollback, and keep the hostname unchanged. Users should export their projects before updates that change project formats or storage.

Authentication is configured separately from the game so app updates can preserve access settings. The temporary transfer mechanism used for the initial deployment has been removed.

## Checks

Live HTTPS checks confirmed that unauthenticated requests to the homepage, JavaScript and example project are blocked; authenticated requests return the supplied files with appropriate content types. HEAD requests used for version checking also work.

A visual test in a regular browser remains: sign in, open/import `The start`, manipulate the 3D scene, export a building plan, and repeat on a phone. The Codex browser could not handle the HTTP login prompt, so these visual workflows are not claimed as verified.

Private infrastructure and operator notes are kept separately rather than in this guide.
