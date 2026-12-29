# Faust

## [1.9.3](https://github.com/wpengine/faustjs/compare/@faustwp/wordpress-plugin@1.9.2...@faustwp/wordpress-plugin@1.9.3) (2026-12-29)


### Bug Fixes

* **faustwp:** restrict blockset uploads to static block assets and stop uploaded blocks from running PHP ([85e3875](https://github.com/wpengine/faustjs/commit/85e38756))
* **faustwp:** require a super admin's Application Password to upload blocksets on Multisite ([85e3875](https://github.com/wpengine/faustjs/commit/85e38756))
* **faustwp:** return the same login error for unknown accounts and wrong passwords ([85e3875](https://github.com/wpengine/faustjs/commit/85e38756))
* **faustwp:** ignore redirect_uri on invalid logout URLs ([85e3875](https://github.com/wpengine/faustjs/commit/85e38756))
* **faustwp:** mark the plugin tested up to WordPress 7.2 ([#2755](https://github.com/wpengine/faustjs/issues/2755)) ([66586c1](https://github.com/wpengine/faustjs/commit/66586c1e9ebd7b26586250e38c0b9a724ded1fa5))

## [1.9.2](https://github.com/wpengine/faustjs/compare/@faustwp/wordpress-plugin@1.9.1...@faustwp/wordpress-plugin@1.9.2) (2026-11-03)


### Bug Fixes

* **faustwp:** stop the templates field from changing other nodes' content ([#2719](https://github.com/wpengine/faustjs/issues/2719)) ([9303677](https://github.com/wpengine/faustjs/commit/930367782173d1fb0cb0657102a8612d8855097f))

## [1.9.1](https://github.com/wpengine/faustjs/compare/@faustwp/wordpress-plugin@1.9.0...@faustwp/wordpress-plugin@1.9.1) (2026-10-26)


### Bug Fixes

* **faustwp:** stop passing null to preg_match when a front-end URL is missing ([#2701](https://github.com/wpengine/faustjs/issues/2701)) ([cc616f2](https://github.com/wpengine/faustjs/commit/cc616f2163683b20ea32bffca6b1e9567e0241cf))

## [1.9.0](https://github.com/wpengine/faustjs/compare/@faustwp/wordpress-plugin@1.8.14...@faustwp/wordpress-plugin@1.9.0) (2026-10-22)


### Features

* connect Faust.js to WordPress with an Application Password ([#2676](https://github.com/wpengine/faustjs/issues/2676)) ([f34412c](https://github.com/wpengine/faustjs/commit/f34412ca683c6663a5176ffb590845721ff59f34))


### Bug Fixes

* end the WordPress session when logging out of the frontend ([#2684](https://github.com/wpengine/faustjs/issues/2684)) ([f32eb6b](https://github.com/wpengine/faustjs/commit/f32eb6b3295a812354d405028c8d97b2ead173b5))
* **faustwp:** make blockset files readable by the web server ([#2681](https://github.com/wpengine/faustjs/issues/2681)) ([89561a5](https://github.com/wpengine/faustjs/commit/89561a50384d4970a2f79e34c25e2b9c8beaec5d))

## [1.8.14](https://github.com/wpengine/faustjs/compare/@faustwp/wordpress-plugin@1.8.13...@faustwp/wordpress-plugin@1.8.14) (2026-10-20)


### Bug Fixes

* **faustwp:** keep posts and pages in Rank Math sitemaps when URL rewrites are on ([#2664](https://github.com/wpengine/faustjs/issues/2664)) ([288a7b1](https://github.com/wpengine/faustjs/commit/288a7b10374ee882c67816a0a8f864b2b0d0d6f7))
* **faustwp:** keep the View Post link after publishing in the block editor ([#2667](https://github.com/wpengine/faustjs/issues/2667)) ([183572b](https://github.com/wpengine/faustjs/commit/183572b242bc5623fd3f012ce737e8b58ccf0655))
* **faustwp:** only rewrite the block editor's save notice link ([#2671](https://github.com/wpengine/faustjs/issues/2671)) ([bbcd312](https://github.com/wpengine/faustjs/commit/bbcd31254244d771b2cafc9bc9f8245c89a050d6))

## [1.8.13](https://github.com/wpengine/faustjs/compare/@faustwp/wordpress-plugin@1.8.12...@faustwp/wordpress-plugin@1.8.13) (2026-10-19)


### Bug Fixes

* **faustwp:** stop repeating the subdirectory in public route redirects ([#2642](https://github.com/wpengine/faustjs/issues/2642)) ([e5f813a](https://github.com/wpengine/faustjs/commit/e5f813a53bceed7adad13dd54a2458bed3ba557b))

## 1.8.12

### Patch Changes

- 85d1b14: Route the `generateAuthorizationCode` mutation through `wp_authenticate()` so login policies hooked on the WordPress `authenticate` filter are enforced.

## 1.8.11

### Patch Changes

- 0ef93f8: Add WordPress 7.0 to the CI test matrix and update the plugin "Tested up to" header to 7.0.

## 1.8.10

### Patch Changes

- 81a854f: Maintenance release for WordPress.org. No functional changes. Sites still on 1.8.0 remain affected by GHSA-q6pm-r77q-qcv3 / CVE-2026-54239 and should update.

## 1.8.9

### Patch Changes

- 139479d: Remove the `Update URI: false` header from `faustwp.php` so WordPress checks wordpress.org for plugin updates. This restores wordpress.org as the canonical update channel for new installs. The 1.8.8 security fix (GHSA-q6pm-r77q-qcv3) — include the IV in the token envelope HMAC to prevent authentication bypass — was reported by ParkHyunWoo (@hwpark6804-gif) via Patchstack.

## 1.8.8

### Patch Changes

- cda00de: fix[faustwp]: include the IV in the token envelope HMAC to prevent authentication bypass via IV bit-flipping (GHSA-q6pm-r77q-qcv3)

## 1.8.7

### Patch Changes

- ca1e2f4: fix[faustwp]: update documentation links in settings page to use current URL structure

## 1.8.6

### Patch Changes

- 56dfa51: - Updated `phpstan/phpstan` from 1.10.55 to 1.12.33
  - Updated `psy/psysh` from v0.12.7 to v0.12.19
  - Updated `phpunit/phpunit` from 9.6.22 to 9.6.33
  - Updated `symfony/process` from v6.4.15 to v6.4.33

## 1.8.5

### Patch Changes

- 6bf8a7e: Add WordPress 6.9 to the CI test matrix and update the plugin "Tested up to" header to 6.9.

## 1.8.4

### Patch Changes

- 5ce074a: Tested Faust on WordPress 6.8.1
- 8684b83: Fixed issue in content_replacement when site_url() contains port

## 1.8.3

### Patch Changes

- 089ea0a: Fix for adding assets to the correct release for Github Actions.
  Small fix for Github actions to upload assets to the correct release

## 1.8.2

### Patch Changes

- b1898f8: Fix for adding assets to the correct release for Github Actions.

## 1.8.1

### Patch Changes

- 700f96e: bug: Fixes for Github workflow for faustwp releases. Added WPE info.json and automated for the release.
- 134f823: Added minor fixes for release process.

## 1.8.0

### Minor Changes

- aedd100: chore: Updated FaustWP to create a preview link for all draft post types.

  Removed actions `rest_prepare_post` and `rest_prepare_page` from the callback functions.
  Added a new action for `rest_api_init` to add `rest_prepare_{$post_type}` action for all publicably queryable post types including custom post types.

## 1.7.5

### Patch Changes

- 413fe9a: Added tested up to WordPress 6.7.2 for the FaustWP plugin.

## 1.7.4

### Patch Changes

- 3bf8104: Added author for FaustWP plugin.

## 1.7.3

### Patch Changes

- 4cee2d1: Fixed the token variable name for Github actions

## 1.7.2

### Patch Changes

- 4f82c31: Chore update faustwp release process

## 1.7.1

### Patch Changes

- 4dddd20: Bug: Fixed an issue with the function content_replacement throwing a 500 error for a null value.

## 1.7.0

### Minor Changes

- 33dda2e: ### Fixes

  - Fixes various issues with content replacement callback functions and replacing the site_url and media_urls
  - Fixed an issue with content replacement when media replacement was disabled and rewrites enabled, it was overwriting and updating the media URL to the frontend URL rather than leaving it as the original site URL

  ### Added

  - Added 6.6 and 6.7 to Github Actions
  - Added 2 new filters for `faustwp_get_wp_site_urls` and `faustwp_get_wp_site_media_urls` to allow users add/remove/edit site and media URLS for the content replacement.

### Patch Changes

- ab06786: Updated the package `lucatume/wp-browser` to fix a security vulnurability for `nesbot/carbon `. See https://github.com/briannesbitt/Carbon/releases/tag/2.72.6

## 1.6.0

### Minor Changes

- 28f1f83: Added new filter `faustwp_public_redirect_status_code`, allowing WordPress plugins and themes to choose the [HTTP status code](https://developer.mozilla.org/en-US/docs/Web/HTTP/Status) to use when generating redirects when the [enable public route redirects](https://faustjs.org/docs/faustwp/settings#enabling-public-route-redirects) setting is active.

## 1.5.0

### Minor Changes

- 011cd931: Added a custom PluginUpdater class to enable FaustWP plugin updates from an external API endpoint. Applies to non-wordpress.org distributions only.

## 1.4.1

### Patch Changes

- e80d80af: Tested up to WordPress v6.6.1

## 1.4.0

### Minor Changes

- 9ff1df86: Introduces a new setting on the Faust settings page that allows users to opt-in or out of Faust removing Nav Menu Locations that are not registered on the Faust Settings page.

## 1.3.2

### Patch Changes

- 84076cd1: Bug: Fixes issue with blocks not showing in the block editor when running blockset command on WP >=v6.5

## 1.3.1

### Patch Changes

- c28624c: Improve domain_match function to handle port checks and Add Comprehensive Test Cases

## 1.3.0

### Minor Changes

- a478997: The default settings for `enable_image_source` has been changed to "on" for new installs.

### Patch Changes

- bced682: Ensure's any related translations will properly load by calling `load_text_domain`

## 1.2.3

### Patch Changes

- 4724719: Faust now errors if the NEXT_PUBLIC_WORDPRESS_URL matches the Headless URL in Faust Plugin settings.

## 1.2.2

### Patch Changes

- 47f6bd0: Faust now warns you if the secret key in your environment is invalid or incorrect.

## 1.2.1

### Patch Changes

- 05cc940: Fix: swap traditional custom post type URLs in WordPress admin for the headless frontend custom post type URLs.

## 1.2.0

### Minor Changes

- 5f78b15: Requests to robots.txt on the WordPress site are now accessible and are no longer redirected to the front-end site.
- c163fa5: Added support for anonymous opt-in telemetry. Previously this functionality was in the Faust CLI package, but has been moved to the WordPress plugin instead. All telemetry collection is optional and anonymous, and it is disabled by default. If you were previously opted in from Faust CLI, once you update the Faust CLI packages your site will no longer send telemetry data unless you opt in again from the WordPress plugin.

### Patch Changes

- 205fb09: Improved plugin's process for handling blockset file uploads by leveraging WordPress' native [unzip_file](https://developer.wordpress.org/reference/functions/unzip_file/) function.
- 41a6d9c: Fixed issue where term URIs were rewritten from relative to absolute during GraphQL requests when they should not have been. This was causing nodeByUri queries for terms to fail.
- e725bda: Adds phpstan to CI/CD workflow. Runs as part of the lint step.

## 1.1.2

### Patch Changes

- 78a061a: Fixed a bug that caused links to files in wp-content to be rewritten to the Faust Front-end site URL when they should not have been.
- 2559958: Bug Fix: Fixed missing call to autosave when using Post/Page previews.
- 75f5c80: Fixed a bug where links were rewritten to the Faust Front-end Site URL when using the post editor, resulting in those rewritten links being saved to the post content and guid fields when they shouldn't be. These links are now saved with the URL pointing to the WP site, as they should be. They are still rewritten at runtime to link to the Front-end Site URL when appropriate.

## 1.1.1

### Patch Changes

- b2c0fd3: Updated the settings page to improve descriptions and documentation links.

## 1.1.0

### Minor Changes

- c29f83d: Add blockset command in @faust/cli and faustwp plugin.

  Add your blocks inside `wp-blocks` folder. Then run `faust blockset` to compile and upload the blocks into WordPress. Blocks will be available in the editor.

- d3d30aa: Added support for authenticated WPGraphQL introspection queries using FAUST_SECRET_KEY. It is no longer required to enable "Public Introspection" in WPGraphQL.

## 1.0.4

### Patch Changes

- fcc6d37: Fixed a bug in the block editor screen where the preview link was missing the `p` and `previewPathName` query arguments after saving a draft.

## 1.0.3

### Patch Changes

- 188bd75: Auto-update enqueued asset versions whenenever the plugin is updated.

## 1.0.2

### Patch Changes

- 0c9f9b5: Image URLs (and any URLs with file extensions) are now excluded from the replacement that Faust does in the GraphQL query results.

## 1.0.1

### Patch Changes

- 9ed3c40: Bug: Fixed an issue where the preview button could crash the browser

## 1.0.0

### Major Changes

- 7952ebe: Transitioned to [Semantic Versioning](https://semver.org). There are no breaking changes in this release.

### Patch Changes

- ef92d02: Added `wp-graphql-content-blocks` version to the telemetry endpoint.

## 0.8.7

### Patch Changes

- 2eeb366: The default plugin setting for "Disable WordPress Theme Admin Pages" is now unchecked, requiring a user to opt-in after initial activation.

## 0.8.6

### Patch Changes

- 02f7f78: Registered a new GraphQL field, `globalStylesheet`, that returns [wp_get_global_stylesheet](https://developer.wordpress.org/reference/functions/wp_get_global_stylesheet/) and provides the same arguments as the core WordPress function.

## 0.8.5

### Patch Changes

- eaa5e48: Added the `shouldShowFaustToolbar` field on the `viewer` WPGraphQL type to determine if the Faust toolbar should be shown based on user preferences.

## 0.8.4

### Patch Changes

- 43205e1: Bug Fix: "Post and Category URL rewrites" setting ignores protocol of configured front-end site URL

## 0.8.3

### Patch Changes

- c4696ef: - Added new filter `faustwp_exclude_from_public_redirect`, allowing WordPress plugins and themes to exclude certain routes from being redirected when the [enable public route redirects](https://faustjs.org/docs/faustwp/settings#enabling-public-route-redirects) setting is active.

## 0.8.2

### Patch Changes

- 4dce6dc: Added support for FAUST_SECRET_KEY in addition to the pre-existing FAUSTWP_SECRET_KEY.

## 0.8.1

### Patch Changes

- c016c9f: Update plugin title in changelog

## 0.8.0

### Minor Changes

- b59d6c0: Renamed plugin from `FaustWP` to `Faust`.
- b59d6c0: Updated settings menu text from _Headless_ to _Faust_.

## 0.7.11

### Patch Changes

- b3c70a4: Prevent WordPress RSS feeds from redirecting to the front-end application.

## 0.7.10

### Patch Changes

- 88ce018: Fix generate endpoint when WordPress is installed within a subdirectory. Props to @kermage for the fix!
- 0c757a2: Remove unnecessary config from wordpress.org zip.

## 0.7.9

### Patch Changes

- 4ab6cdf: Fix menu paths when activated within a multisite using subdirectories.
- ccb7ff3: Fix page preview links
- bb59263: The plugin's default settings are now working when activated within a multisite installation.
- 6c04567: Fixes a conflict between public route redirects and the full site editor
- d12f938: Updates an icon on the settings page

## 0.7.8

### Patch Changes

- 8942b83: Adds warning when known incompatible plugins are active.
- 6d3f5de: Fix conflict with PublishPress that caused preview links to fail

## 0.7.7

### Patch Changes

- 6a75593: Fixes a PHP 8 warning that occured on post types not registered with WP GraphQL [#812](https://github.com/wpengine/faustjs/pull/812)

## 0.7.6

### Patch Changes

- 420d0b4: Remove trailing slash from frontend uri.
- 037b57b: Ensure sitemap URLs use the WordPress domain and not the headless frontend domain. Fixes a conflict with Yoast SEO that prevented post links from being added to the posts sitemap.

## 0.7.5

### Patch Changes

- b7af359: Simplify generation of preview links. Fixes an issue where preview links were missing slashes with certain permalink structures. Thanks @torounit!
- 662c377: Plugin settings are now validated and sanitized before saving.
- c730348: Disables access to the site editor when themes are disabled

## 0.7.4

### Patch Changes

- 1dcd987: Removes unused event callbacks for rewrite rule and post status changes. The `is_events_enabled()` function has also been removed.
- 5c69b68: ConditionalTags has been deprecated as it was introduced in an older version of the framework when routing was done from the NextTemplateLoader. Now that we are using Next.js pages for routing, conditionalTags are no longer needed.
- 7d156ba: Add a documentation link that explains "Features" checkbox settings in more detail

## 0.7.3

### Patch Changes

- ab4a661: Fixed issue where file editor was unable to save

## 0.7.2

### Patch Changes

- 4cff9dc: feat: add link to Settings page on Installed Plugins list page
- 3c1280b: Adds the GraphQL `Type` name to the preview URL to avoid making a request to get the content type in the Faust.js packages

## 0.7.1

### Patch Changes

- f948c04: Fixed plugin icon SVG display issue in Chrome [#683](https://github.com/wpengine/faustjs/pull/683)

## 0.7.0

### Minor Changes

- Changed the plugin name to FaustWP.
- Changed all internal PHP function names to use namespaces.
- Changed the WP_HEADLESS_SECRET_KEY constant to FAUSTWP_SECRET_KEY.
- Changed the authentication endpoint namespace from `wpac/v1` to `faustwp/v1`
- Changed settings option name from `wpe_headless` to `faustwp_settings`
- Changed the following filter names:
  - `wpe_headless_setting` to `faustwp_setting`
  - `wpe_headless_settings` to `faustwp_settings`
  - `wpe_headless_domain_replacement_enabled` to `faustwp_domain_replacement_enabled`
- Changed the text domain to `faustwp`.
- Changed minimum required PHP version to 7.2.
- Changed minimum required WordPress version to 5.7.
- Changed the hook used for public route redirection.
- Fixed the "headless post preview" link on the FaustWP settings page.
- Fixed "unexpected output" error during plugin activation.
- Fixed skipped domain replacement in GraphQL responses that include `generalSettings`.
- Added LICENSE file.

## 0.6.1

- Fixed the headless options page sidebar links to new Faust.js documentation site.

## 0.6.0

- [Breaking Change] Added support for access/refresh token based auth flow in the authorize endpoint.
- Added `page_id` query param to preview pages when the content type is `page`

## 0.5.8

- Lowering link filter priority to allow other plugins to run prior to swapping the domain

## 0.5.7

- Updated settings page docs links
- Added an admin notice on the Headless settings page to prompt users to configure permalinks if they are not set

## 0.5.6

- Fixes an issue where the templates hierarchy from the templates hierarchy filter was not being returned.

## 0.5.5

- Prevents the frontend site URL being prepended to post URI paths in GraphQL responses if “Enable Post and Category URL rewrites” is checked.

## 0.5.4

- Prevents authentication failures when using an authorization header to authenticate with WPGraphQL JWT Authentication or similar.

## 0.5.3

Requires the @wpengine/headless package 0.6.3+ for features such as post previews. https://www.npmjs.com/package/@wpengine/headless

- Fixes post previews for frontend apps running from a subfolder.

## 0.5.2

Requires the @wpengine/headless package 0.6.2+ for features such as post previews. https://www.npmjs.com/package/@wpengine/headless

- Fixes an issue that could cause a 404 response for post previews.

## 0.5.1

Requires the @wpengine/headless package 0.6.1+ for features such as post previews. https://www.npmjs.com/package/@wpengine/headless

- The site URL is longer rewritten as the app URL in WPGraphQL responses for general settings queries.

## 0.5.0

- WPE_HEADLESS_SECRET_KEY has been renamed to WP_HEADLESS_SECRET_KEY.

## 0.4.1

- Fixed potential authentication issue with WP GraphQL

## 0.4.0

- Redesigned settings page.

## 0.1.0

- Proof of concept
