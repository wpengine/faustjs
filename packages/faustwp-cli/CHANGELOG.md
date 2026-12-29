# @faustwp/cli

## [4.1.3](https://github.com/wpengine/faustjs/compare/@faustwp/cli@4.1.2...@faustwp/cli@4.1.3) (2026-12-29)


### Dependencies

* bump the production-dependencies group with 3 updates ([#2761](https://github.com/wpengine/faustjs/issues/2761)) ([335c256](https://github.com/wpengine/faustjs/commit/335c2562b27684e7e0a6af28daac10a3144c65d7))

## [4.1.2](https://github.com/wpengine/faustjs/compare/@faustwp/cli@4.1.1...@faustwp/cli@4.1.2) (2026-11-17)


### Bug Fixes

* **cli:** start Next.js on Windows with Node 22+ ([#2733](https://github.com/wpengine/faustjs/issues/2733)) ([caf9158](https://github.com/wpengine/faustjs/commit/caf9158eb447b4eef685dada1340bac5e5cf5d8d))


### Dependencies

* bump the production-dependencies group across 1 directory with 4 updates ([#2737](https://github.com/wpengine/faustjs/issues/2737)) ([a12e51c](https://github.com/wpengine/faustjs/commit/a12e51c8d781c3fd922e76bbf0869cf7b9dac211))

## [4.1.1](https://github.com/wpengine/faustjs/compare/@faustwp/cli@4.1.0...@faustwp/cli@4.1.1) (2026-11-03)


### Dependencies

* bump glob from 13.0.6 to 14.0.2 ([#2718](https://github.com/wpengine/faustjs/issues/2718)) ([2504ed8](https://github.com/wpengine/faustjs/commit/2504ed81d2ea0ceee025ef17a75ea9a99939b23d))

## [4.1.0](https://github.com/wpengine/faustjs/compare/@faustwp/cli@4.0.0...@faustwp/cli@4.1.0) (2026-10-26)


### Miscellaneous

* **@faustwp/cli:** Synchronize core-cli versions

## [4.0.0](https://github.com/wpengine/faustjs/compare/@faustwp/cli@3.6.0...@faustwp/cli@4.0.0) (2026-10-22)


### ⚠ BREAKING CHANGES

* @faustwp/core, @faustwp/cli and @faustwp/blocks now require Node.js 22 or newer. Sites that need to stay on Node.js 20 can keep using core and cli 3.x and blocks 6.x.

### Features

* connect Faust.js to WordPress with an Application Password ([#2676](https://github.com/wpengine/faustjs/issues/2676)) ([f34412c](https://github.com/wpengine/faustjs/commit/f34412ca683c6663a5176ffb590845721ff59f34))
* require Node.js 22 or newer ([#2670](https://github.com/wpengine/faustjs/issues/2670)) ([79e700c](https://github.com/wpengine/faustjs/commit/79e700c00313368573810af6bfeb0618d11f2f3b))

## [3.6.0](https://github.com/wpengine/faustjs/compare/@faustwp/cli@3.5.2...@faustwp/cli@3.6.0) (2026-10-20)


### Features

* **cli:** let generateGlobalStylesheet write to a custom path with --output ([#2668](https://github.com/wpengine/faustjs/issues/2668)) ([9e3c249](https://github.com/wpengine/faustjs/commit/9e3c249db8edc0df0d7da801ef0365b48cf25e1a))


### Bug Fixes

* **cli:** reach the FaustWP REST endpoints on sites with Plain permalinks ([#2661](https://github.com/wpengine/faustjs/issues/2661)) ([9252d34](https://github.com/wpengine/faustjs/commit/9252d34f0707752a5f2f3c85a52b8436cc9c4219))

## [3.5.2](https://github.com/wpengine/faustjs/compare/@faustwp/cli@3.5.1...@faustwp/cli@3.5.2) (2026-10-19)


### Miscellaneous

* **@faustwp/cli:** Synchronize core-cli versions

## [3.5.1](https://github.com/wpengine/faustjs/compare/@faustwp/cli@3.5.0...@faustwp/cli@3.5.1) (2026-10-08)


### Miscellaneous

* **@faustwp/cli:** Synchronize core-cli versions

## [3.5.0](https://github.com/wpengine/faustjs/compare/@faustwp/cli@3.4.1...@faustwp/cli@3.5.0) (2026-10-07)


### Bug Fixes

* **cli:** build the blockset ZIP with the archiver 8 API ([#2592](https://github.com/wpengine/faustjs/issues/2592)) ([98e3db6](https://github.com/wpengine/faustjs/commit/98e3db623bc396e16d4af2ecbd56fd50ebf72435))
* **cli:** find blocks when the project path contains glob characters ([#2531](https://github.com/wpengine/faustjs/issues/2531)) ([f8d34d9](https://github.com/wpengine/faustjs/commit/f8d34d93f1eecf08a86116f6edc7e0d04ac904f2))


### Reverts

* eslint 10 and @types/node 26 bumps ([#2587](https://github.com/wpengine/faustjs/issues/2587)) ([e1d4312](https://github.com/wpengine/faustjs/commit/e1d431207bab493e8043078c47e04f1429aaf583))

## 3.4.1

### Patch Changes

- d8b9d2e: fix[faustwp-cli]: detect HTTP Basic Auth on 401 response and show accurate error message instead of misleading secret key mismatch

## 3.3.6

### Patch Changes

- 97ec3e8: Publish release after NPM auth changes

## 3.3.5

### Patch Changes

- a726de7: Testing infrastructure improvements
  - Updated Jest configuration for better ESM support
  - Switched to V8 coverage provider
  - Enhanced health check test with more descriptive error output
  - Added coverage directory to .eslintignore

## 3.3.4

### Patch Changes

- f9d3ecf: Update glob

## 3.3.3

### Patch Changes

- 17816f7: Improve validateNextWordPressUrl error messages by including HTTP status code and status text, also providing an additional clarity for fatal errors.

## 3.3.1

### Patch Changes

- afb25f4: Updated glob to version 10.4.5

## 3.2.5

### Patch Changes

- f5e1253: Previously, WordPress connection failures lacked clear feedback. This update adds an error message when a 500 error occurs, improving debugging and usability.

## 3.2.4

### Patch Changes

- a1fb6dd: chore: security update for packages brace-extension and form-data.

## 3.2.3

### Patch Changes

- 709fe4a: chore: Forced an update for babel packages for security vulnerability - GHSA-968p-4wvh-cqc8

## 3.2.2

### Patch Changes

- f4c0abb: chore: Update various babel packages.

## 3.2.1

### Patch Changes

- 74e55bc: Updated code formatting config and switch to tabs. Configure your editor config settings for tab sizing preferences.

## 3.1.1

### Patch Changes

- e22b87d: **@faustwp/cli**: Migrates `glob-promise` dependency to Promise support.

  **@faustwp/experimental-app-router**: Update peer dependency of `@apollo/experimental-nextjs-app-support >=0.11.5`.

## 3.1.0

### Patch Changes

- 031c2393: Added "glob" as a dependency

## 3.0.2

### Patch Changes

- f946d7a: Faust CLI now outputs version number when running dev|build|start commands.

  When running those commands it will print the current Faust core and cli versions in the console:

  ```bash
  % npm run dev -w examples/next/faustwp-getting-started
  info - Faust.js v3.0.1
  info - Faust.js CLI v3.0.1
  ready - started server on 0.0.0.0:3000, url: http://localhost:3000
  ...
  ```

## 3.0.1

### Patch Changes

- 4724719: Faust now errors if the NEXT_PUBLIC_WORDPRESS_URL matches the Headless URL in Faust Plugin settings.

## 3.0.0

### Major Changes

- aad3bbc: BREAKING CHANGE: With the deprecation of node version 16.x and it no longer being maintained we have updated our engines and workflows to only use 18+. Please update to use node version 18+.

### Minor Changes

- 572b253: Added: Detect if the `NEXT_PUBLIC_WORDPRESS_URL` is a `wpengine.com` TLD and if so recommend a switch to `wpenginepowered.com`

### Patch Changes

- 47f6bd0: Faust now warns you if the secret key in your environment is invalid or incorrect.

## 2.0.0

### Major Changes

- c163fa5: **BREAKING**: Removed telemetry CLI commands for `faust telemetry enable/disable/status` for managing and viewing telemetry opt-in status. Telemetry functionality has been moved to the Faust WordPress plugin. Sites that previously opted in from CLI will no longer send telemetry data unless someone opts in from the WordPress side.

### Patch Changes

- c163fa5: Adds block_editor_utils and experimental_app_router to telemetry events.

## 1.2.1

### Patch Changes

- c75ab2b: Bug: Quote blockset "output-path" to prevent issues with space in paths.

## 1.2.0

### Minor Changes

- c29f83d: Add blockset command in @faust/cli and faustwp plugin.

  Add your blocks inside `wp-blocks` folder. Then run `faust blockset` to compile and upload the blocks into WordPress. Blocks will be available in the editor.

- d3d30aa: Added support for authenticated WPGraphQL introspection queries using FAUST_SECRET_KEY. It is no longer required to enable "Public Introspection" in WPGraphQL.

### Patch Changes

- 03ee9e8: Bug Fix: Forces cli blockset command to use @wordpress/scripts package.

## 1.1.4

### Patch Changes

- 9a84eb4: Allow CLI health checks to be skipped via `--skip-health-checks` argument

## 1.1.3

### Patch Changes

- b201ba2: Fixed a regression where an improper exit code was being thrown when 1. the `NEXT_PUBLIC_WORDPRESS_URL` environment variable was not set or 2. the GraphQL endpoint was not available

## 1.1.1

### Patch Changes

- 176bc82: Adds reference to parent tsconfig.json and fixes type resolution errors.

## 1.0.1

### Patch Changes

- c79d881: Bump to 1.0.1 since 1.0.0 release already existed in NPM from initial setup

## 1.0.0

### Minor Changes

- 7952ebe: Transitioned to [Semantic Versioning](https://semver.org). There are no breaking changes in this release.

### Patch Changes

- ef92d02: Added `@faustwp/blocks` version to telemetry data.

## 0.2.13

### Patch Changes

- 200bdb8: Add min engines declaration in package.json

## 0.2.12

### Patch Changes

- 02f7f78: Added new command `faust generateGlobalStyles` which adds the connected WordPress site's global stylesheet to the root of your project.

## 0.2.10

### Patch Changes

- c46eac9: Give human readable errors when `faust generatePossibleTypes` fails. Typically due to having "Public Introspection" disabled
- 0ad4567: - Improved error handling for scenarios when [WPGraphQL](https://wordpress.org/plugins/wp-graphql/) is unavailable due to it being deactivated or the WordPress site is unavailable.

## 0.2.7

### Patch Changes

- 02f7bee: Include Platform info in telemetry payload

## 0.2.2

### Patch Changes

- 0111d9c: Fixed issue where the child process for Next.js CLI was preventing the node server from starting up in a Windows environment.
- c545b11: Fixed a bug where the CLI was overriding the NODE_ENV environment variable if it was predefined
- 15603a9: Telemetry events will now be send for any Faust command. Previously, telemetry events were only being sent for the `faust dev` and `faust build` commands.
- 5c15889: Fixed an issue where telemetry data could be incomplete. Now, if the request to get telemetry data from WordPress fails, we will not continue on with the telemetry request.
- c545b11: Added a debug mode by setting the `FAUST_DEBUG` environment variable to either `true` or `1`
- 4dce6dc: Added support for FAUST_SECRET_KEY in addition to the pre-existing FAUSTWP_SECRET_KEY.

## 0.2.0

### Minor Changes

- fa2009f: Added new telemetry commands: `faust telemetry status`, `faust telemetry enable`, & `faust telemetry disable`.
  These new commands replace `faust faust-telemetry`, which previously required additional user interaction.
  Removed `FAUST_NO_INTERACTION` as the CLI no longer requires interaction.

## 0.1.6

### Patch Changes

- 0c03272: Fixes: CLI does not return non zero exit code on unsuccessful build

## 0.1.5

### Patch Changes

- f5c5867: Added new `.env` variable, FAUST_NO_INTERACTION, intended for CI environments.

## 0.1.4

### Patch Changes

- ede0fc4: Fixed a bug where the `NODE_ENV` was not being set properly when `faust start` was ran. Additionally, fixed a bug that halted the `faust start` command from running in some CI/node environments.

## 0.1.3

### Patch Changes

- fbccb4f: Implements telemetry in the Faust CLI. Telemetry is opt-in by default: if you do not have any preferences, the CLI will ask if you'd like to enroll in Telemetry. Thereafter, you can use the `npx faust faust-telemetry` command to update your preferences. The following information is collected if you enroll:

  - Which settings are enabled/disabled in the Faust plugin
  - Faust plugin version
  - If the WP site is hosted on WP Engine
  - If the WP site is multisite
  - PHP Version of the WP site
  - WP version
  - `@faustwp/core` version
  - `@faustwp/cli` version
  - `@apollo/client` version
  - Node version
  - `next` version
  - If the Node environment is in dev mode (was `npm run dev` ran)
  - The command that gets ran (i.e. `npm run dev`, `npm run build`)

## 0.1.2

### Patch Changes

- 4f46f81: Handles .env.production and .env.development in example

## 0.1.1

### Patch Changes

- f1b80a4: Added new command, `generatePossibleTypes`, that enables users to update their project's possible types schema for the Apollo GraphQL Client.
- 401ba91: Excluded unnecessary files in production release (src, config files, etc.)

## 0.1.0

### Minor Changes

- ddbd104: Initial Release
