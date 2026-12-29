=== Faust.js ===
Contributors: antpb, apmatthe, blakewpe, chriswiegman, claygriffiths, colin-murphy, jasonkonen, joefusco, markkelnar, matthewguywright, mindctrl, modernnerd, rfmeier, teresagobble, thdespou, wpengine
Tags: faustjs, faust, headless, decoupled, composable-architecture
Requires at least: 5.7
Tested up to: 7.2
Stable tag: 1.9.3
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Faust.js™ transforms your traditional WordPress installation into a flexible headless CMS.

== Description ==

In conjunction with the [Faust.js™ NPM packages](https://www.npmjs.com/search?q=%40faustwp), the Faust.js™ WordPress plugin enables a decoupled front-end to authenticate with WordPress through GraphQL mutations and REST API endpoints. It is the bridge between a Faust.js™ powered front-end application, and a WordPress backend.

The plugin also provides useful options for headless sites, such as the ability to:

- Hide “theme” admin pages.
- Redirect public route requests to the front-end application.
- Rewrite WordPress URLs to front-end URLs in queried content.

== Installation ==

1. Search for the plugin in WordPress under "Plugins -> Add New".
2. Click the “Install Now” button, followed by "Activate".

That's it! For more information on getting started with headless WordPress, see [Getting Started with Faust.js](https://faustjs.org/docs/tutorial/dev-env-setup).

== Frequently Asked Questions ==

= If I need more support, where should I ask questions? =
Use one of the channels below to contact the Faust.js team for support.
[GitHub](https://github.com/wpengine/faustjs) - Faust.js GitHub documentation and codebase.
[Discord](https://discord.gg/J2khkF9XYK) - Interactive chat support on Discord.

= Why the name “Faust.js”? =

Johann Faust was a German printer and was instrumental in the invention of the printing press, along with his partner Johann Gutenberg. In the same way the printing press democratized the spread of information, the mission of Faust.js is to support and further the vision of WordPress to democratize publishing on the web.

== Screenshots ==

1. The settings page
2. Portfolio, blog, and basic blueprints for headless sites built with Faust.js
3. A code snippet

== Upgrade Notice ==

= 1.8.10 =
Maintenance release. Sites still on 1.8.0 should update to address GHSA-q6pm-r77q-qcv3 / CVE-2026-54239.

== Changelog ==

= 1.9.3 =


### Bug Fixes

* **faustwp:** restrict blockset uploads to static block assets and stop uploaded blocks from running PHP ([85e3875](https://github.com/wpengine/faustjs/commit/85e38756))
* **faustwp:** require a super admin's Application Password to upload blocksets on Multisite ([85e3875](https://github.com/wpengine/faustjs/commit/85e38756))
* **faustwp:** return the same login error for unknown accounts and wrong passwords ([85e3875](https://github.com/wpengine/faustjs/commit/85e38756))
* **faustwp:** ignore redirect_uri on invalid logout URLs ([85e3875](https://github.com/wpengine/faustjs/commit/85e38756))
* **faustwp:** mark the plugin tested up to WordPress 7.2 ([#2755](https://github.com/wpengine/faustjs/issues/2755)) ([66586c1](https://github.com/wpengine/faustjs/commit/66586c1e9ebd7b26586250e38c0b9a724ded1fa5))

= 1.9.2 =


### Bug Fixes

* **faustwp:** stop the templates field from changing other nodes' content ([#2719](https://github.com/wpengine/faustjs/issues/2719)) ([9303677](https://github.com/wpengine/faustjs/commit/930367782173d1fb0cb0657102a8612d8855097f))

= 1.9.1 =


### Bug Fixes

* **faustwp:** stop passing null to preg_match when a front-end URL is missing ([#2701](https://github.com/wpengine/faustjs/issues/2701)) ([cc616f2](https://github.com/wpengine/faustjs/commit/cc616f2163683b20ea32bffca6b1e9567e0241cf))

[View the full changelog](https://github.com/wpengine/faustjs/blob/canary/plugins/faustwp/CHANGELOG.md)