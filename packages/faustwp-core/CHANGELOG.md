# @faustwp/core

## [4.1.3](https://github.com/wpengine/faustjs/compare/@faustwp/core@4.1.2...@faustwp/core@4.1.3) (2026-12-29)


### Bug Fixes

* **faustwp-core:** validate the sitemap path and escape sitemap XML ([5e85c93](https://github.com/wpengine/faustjs/commit/5e85c93d))
* **faustwp-core:** keep the refresh token out of the token response and stop caching it ([888c866](https://github.com/wpengine/faustjs/commit/888c8668))
* **faustwp-core:** return a 401 instead of a 500 for a malformed authorization code ([888c866](https://github.com/wpengine/faustjs/commit/888c8668))


### Dependencies

* bump js-sha256 from 1.0.0 to 1.1.0 in the production-dependencies group ([#2743](https://github.com/wpengine/faustjs/issues/2743)) ([bfbe4c7](https://github.com/wpengine/faustjs/commit/bfbe4c78818c34a259235c14241617aa1c526292))

## [4.1.2](https://github.com/wpengine/faustjs/compare/@faustwp/core@4.1.1...@faustwp/core@4.1.2) (2026-11-17)


### Dependencies

* bump fast-xml-parser from 5.11.2 to 5.12.0 ([#2729](https://github.com/wpengine/faustjs/issues/2729)) ([ddcc8dc](https://github.com/wpengine/faustjs/commit/ddcc8dc9d2946868c64cbb39cd65727230490ac7))
* bump next from 16.4.2 to 16.4.6 ([#2736](https://github.com/wpengine/faustjs/issues/2736)) ([b607363](https://github.com/wpengine/faustjs/commit/b6073636ec673b1354e2215b1d110ed3d3984ea6))
* bump the production-dependencies group across 1 directory with 4 updates ([#2737](https://github.com/wpengine/faustjs/issues/2737)) ([a12e51c](https://github.com/wpengine/faustjs/commit/a12e51c8d781c3fd922e76bbf0869cf7b9dac211))

## [4.1.1](https://github.com/wpengine/faustjs/compare/@faustwp/core@4.1.0...@faustwp/core@4.1.1) (2026-11-03)


### Bug Fixes

* **core:** merge server data into the Apollo cache without deepmerge ([#2714](https://github.com/wpengine/faustjs/issues/2714)) ([e12da6c](https://github.com/wpengine/faustjs/commit/e12da6c8af28dacfc2b276023330ee20bf1466e9))

## [4.1.0](https://github.com/wpengine/faustjs/compare/@faustwp/core@4.0.0...@faustwp/core@4.1.0) (2026-10-26)


### Features

* **core:** support Apollo Client 4 ([#2694](https://github.com/wpengine/faustjs/issues/2694)) ([4752023](https://github.com/wpengine/faustjs/commit/4752023fa1866afb9d5bf964e05200a46b086f41))
* **core:** support the same query with different variables in useFaustQuery ([#2695](https://github.com/wpengine/faustjs/issues/2695)) ([503dd16](https://github.com/wpengine/faustjs/commit/503dd168ea9b534476b17b3218bd7c06dfa0ca30))


### Bug Fixes

* **core:** bundle the Faust packages so pages rendered on demand work with Turbopack ([#2696](https://github.com/wpengine/faustjs/issues/2696)) ([3f5ff44](https://github.com/wpengine/faustjs/commit/3f5ff44f61a7a99f45236257e7872c0b6fd96de2))


### Dependencies

* bump next from 16.4.0 to 16.4.2 ([#2693](https://github.com/wpengine/faustjs/issues/2693)) ([d83bbe6](https://github.com/wpengine/faustjs/commit/d83bbe6fe4a72cbb2899474291556fdf2dbbfe6f))

## [4.0.0](https://github.com/wpengine/faustjs/compare/@faustwp/core@3.6.0...@faustwp/core@4.0.0) (2026-10-22)


### ⚠ BREAKING CHANGES

* @faustwp/core, @faustwp/cli and @faustwp/blocks now require Node.js 22 or newer. Sites that need to stay on Node.js 20 can keep using core and cli 3.x and blocks 6.x.

### Features

* connect Faust.js to WordPress with an Application Password ([#2676](https://github.com/wpengine/faustjs/issues/2676)) ([f34412c](https://github.com/wpengine/faustjs/commit/f34412ca683c6663a5176ffb590845721ff59f34))
* **core:** add WordPress-style body classes ([#2689](https://github.com/wpengine/faustjs/issues/2689)) ([8e87663](https://github.com/wpengine/faustjs/commit/8e87663907137e235b18045a92aaa357c0a69b8a))
* require Node.js 22 or newer ([#2670](https://github.com/wpengine/faustjs/issues/2670)) ([79e700c](https://github.com/wpengine/faustjs/commit/79e700c00313368573810af6bfeb0618d11f2f3b))


### Bug Fixes

* **core:** keep the login cookie in Safari on http://localhost ([#2675](https://github.com/wpengine/faustjs/issues/2675)) ([ad53311](https://github.com/wpengine/faustjs/commit/ad533112c2087cb4efc1f40473f27f091fe34891))
* **core:** stop the preview redirect loop when exchanging a code fails ([#2686](https://github.com/wpengine/faustjs/issues/2686)) ([9956251](https://github.com/wpengine/faustjs/commit/9956251dbb6f308ac29e5b726d9f44720a64bc6f))
* **core:** update useAuth after logging in with useLogin ([#2683](https://github.com/wpengine/faustjs/issues/2683)) ([03818f4](https://github.com/wpengine/faustjs/commit/03818f4dc1d647f7f94bf4391c34a5f2879f2e3a))
* end the WordPress session when logging out of the frontend ([#2684](https://github.com/wpengine/faustjs/issues/2684)) ([f32eb6b](https://github.com/wpengine/faustjs/commit/f32eb6b3295a812354d405028c8d97b2ead173b5))


### Dependencies

* Bump sass ([#2691](https://github.com/wpengine/faustjs/issues/2691)) ([4da280c](https://github.com/wpengine/faustjs/commit/4da280ced0253a827b260b5449db28e7f73484fb))

## [3.6.0](https://github.com/wpengine/faustjs/compare/@faustwp/core@3.5.2...@faustwp/core@3.6.0) (2026-10-20)


### Bug Fixes

* **core:** pass the locale to template queries that run in the browser ([#2662](https://github.com/wpengine/faustjs/issues/2662)) ([9ad4458](https://github.com/wpengine/faustjs/commit/9ad445866243d99efaa750734ae58b259c6775d2))
* **core:** stop accepting Apollo Client 4 as a peer dependency ([#2660](https://github.com/wpengine/faustjs/issues/2660)) ([039a5c2](https://github.com/wpengine/faustjs/commit/039a5c259e7932bcb0c3fa1391ee2645e2602f30))

## [3.5.2](https://github.com/wpengine/faustjs/compare/@faustwp/core@3.5.1...@faustwp/core@3.5.2) (2026-10-19)


### Bug Fixes

* restore the next peer ranges narrowed by dependabot ([#2650](https://github.com/wpengine/faustjs/issues/2650)) ([276bf75](https://github.com/wpengine/faustjs/commit/276bf75d5b0cb013cc61221485b4654e3b5edaf6))


### Dependencies

* bump the dev-dependencies group with 3 updates ([d0b819e](https://github.com/wpengine/faustjs/commit/d0b819e594ae96f6560e9181e2616e9c2ff59dd3))
* bump the production-dependencies group with 6 updates ([b53c5f6](https://github.com/wpengine/faustjs/commit/b53c5f62d2459bbe5854f297adcf388b6aa4c868))

## [3.5.1](https://github.com/wpengine/faustjs/compare/@faustwp/core@3.5.0...@faustwp/core@3.5.1) (2026-10-08)


### Bug Fixes

* **core:** use the front-page template when previewing the static front page ([#2637](https://github.com/wpengine/faustjs/issues/2637)) ([ac69326](https://github.com/wpengine/faustjs/commit/ac69326e2b1639c97692a6a95c3a52e9329af726))

## [3.5.0](https://github.com/wpengine/faustjs/compare/@faustwp/core@3.4.2...@faustwp/core@3.5.0) (2026-10-07)


### Features

* **core:** add a wpAdminUrl filter for the toolbar admin links ([#1897](https://github.com/wpengine/faustjs/issues/1897)) ([1ad7ebd](https://github.com/wpengine/faustjs/commit/1ad7ebd7ba50c33226a180d6777609fa70705b78))


### Bug Fixes

* **core:** expire the refresh token cookie on logout ([#2529](https://github.com/wpengine/faustjs/issues/2529)) ([056874c](https://github.com/wpengine/faustjs/commit/056874c6b0203305315f2f842a8780aa7c465ab0))
* **core:** link child sitemaps to the route serving the sitemap index ([#2591](https://github.com/wpengine/faustjs/issues/2591)) ([ad2dec6](https://github.com/wpengine/faustjs/commit/ad2dec6eeb029f733499f5edc5b739acfca0ae57))


### Reverts

* eslint 10 and @types/node 26 bumps ([#2587](https://github.com/wpengine/faustjs/issues/2587)) ([e1d4312](https://github.com/wpengine/faustjs/commit/e1d431207bab493e8043078c47e04f1429aaf583))
* react-dom 19 and fetch-mock 12 bumps, fix e2e install ([#2603](https://github.com/wpengine/faustjs/issues/2603)) ([d161eba](https://github.com/wpengine/faustjs/commit/d161eba6b64b395dbf74e7a9d2ad2c9e8e1d2334))

## 3.4.2

### Patch Changes

- 8727c96: Restored the `next` peer dependency ranges (`>=12.1.6` for `@faustwp/core`, `^15.5.5 || ^16.0.0` for `@faustwp/blocks`) that an automated dependency bump had narrowed to `^16.3.3`.

## 3.4.1

### Patch Changes

- 10ad814: fix[faustwp-core]: add path, sameSite, secure, and httpOnly flags to removeCookie() to match setCookie() attributes
- b087ac3: test[faustwp-core]: add test coverage for sitemapIndexPath option in createRootSitemapIndex

## 3.4.0

### Minor Changes

- ec26ac4: Feat: Added support `next/dynamic` imports for templates to reduce initial bundle size in a way that's backwards compatible with static imports.

  This solves a known issue in Faust where all defined templates are bundled together and loaded on every WordPress page. By enabling the use of dynamic importing of templates this issue is resolved. Now templates are only loaded as needed per route.

  It's recommended you migrate to dynamic imports by updating your template file. Here's an example:

  ```js title=src/wp-templates/index.js
  // Old Static Templates
  import category from './category';
  import tag from './tag';
  import frontPage from './front-page';
  import page from './page';
  import single from './single';

  export default {
  	category,
  	tag,
  	'front-page': frontPage,
  	page,
  	single,
  };

  // New Dynamic Templates
  import dynamic from 'next/dynamic';

  const category = dynamic(() => import('./category.js'));
  const tag = dynamic(() => import('./tag.js'));
  const frontPage = dynamic(() => import('./front-page.js'));
  const page = dynamic(() => import('./page.js'));

  // The above examples assume use of default exports. If you are using named exports you'll need to handle that:
  const single = dynamic(() => import('./single.js').then(mod => mod.Single));

  export default {
  	category,
  	tag,
  	'front-page': frontPage,
  	page,
  	single,
  };
  ```

  For further info see the Next.js docs on the use of [`next/dynamic`](https://nextjs.org/docs/pages/guides/lazy-loading#nextdynamic-1).

### Patch Changes

- 91886b1: Upgraded fast-xml-parser from v5.3.4 to v5.3.6 to incorporate the latest bug fixes, performance improvements, and minor stability enhancements.
- 95cacbe: Fixed an issue where dynamic template components were rendered via the next/dynamic wrapper directly, causing hydration mismatches and double renders, by resolving the dynamic component to its inner function and storing it in state before rendering.

## 3.3.6

### Patch Changes

- 97ec3e8: Publish release after NPM auth changes

## 3.3.5

### Patch Changes

- a726de7: Testing infrastructure improvements
  - Updated Jest configuration to use V8 coverage provider instead of Babel
  - Disabled coverage collection by default for better test performance
  - Added `transformIgnorePatterns` for improved ESM dependency handling
  - Enhanced Apollo error logging with explicit type annotations
  - Refactored test assertions to use direct array equality instead of inline snapshots
  - Added coverage directory to .eslintignore
  - Bump lodash from 4.17.21 to 4.17.23 to address security vulnerabilities
  - Bump fast-xml-parser from 4.5.0 to 5.3.4 to address security vulnerabilities

## 3.3.4

### Patch Changes

- f9d3ecf: Update glob

## 3.3.2

### Patch Changes

- b5c208f: #2181 - Sanitize URL in cookie key to make it RFC 6265 sec 4.1.1 compliant.

## 3.3.1

### Patch Changes

- afb25f4: Updated glob to version 10.4.5

## 3.3.0

### Minor Changes

- 5e1dfb4: Updated cookie package to 0.0.7

## 3.2.6

### Patch Changes

- 59953b9: chore: Updating next to version 15 to fix security issue

## 3.2.4

### Patch Changes

- a1fb6dd: chore: security update for packages brace-extension and form-data.

## 3.2.3

### Patch Changes

- 4ddf732: Fixed an issue with the `getWordPressProps` function where the resolved URL was not correctly set for non-SSR contexts.
- 709fe4a: chore: Forced an update for babel packages for security vulnerability - GHSA-968p-4wvh-cqc8
- 1ea9dc3: Changed the way the devtools option is configured for the Apollo Client

## 3.2.2

### Patch Changes

- f4c0abb: chore: Update various babel packages.

## 3.2.1

### Patch Changes

- 74e55bc: Updated code formatting config and switch to tabs. Configure your editor config settings for tab sizing preferences.

## 3.2.0

### Minor Changes

- 8f133f5: The Experimental Toolbar feature is being deprecated. You may continue using it but no further bug fixes will be provided.

## 3.1.0

### Minor Changes

- 2b7949bb: - Added support for configuring a custom sitemap index path via the `sitemapIndexPath` option in `getSitemapProps`, enhancing compatibility with plugins like RankMath that modify the default sitemap path.

  ```javascript
  import { getSitemapProps } from '@faustwp/core';

  export default function Sitemap() {}

  export function getServerSideProps(ctx) {
    return getSitemapProps(ctx, {
      sitemapIndexPath: '/sitemap_index.xml', // RankMath changes the default sitemap path to this
      frontendUrl: process.env.NEXT_PUBLIC_SITE_URL,
      sitemapPathsToIgnore: ['/wp-sitemap-users-*'],
    });
  }
  ```

### Patch Changes

- 031c2393: Fixes a bug where the WordPressTemplate component would return `null` on the server when `isPreview` was null.

## 3.0.3

### Patch Changes

- beb546a5: Bug: Fixes issue with review detection via query string is too greedy and catches non WP previews

## 3.0.1

### Patch Changes

- a54ce69: Fixed: FaustConfig no longer requires `plugins` or `experimentalPlugins` properties
- 50c30cb: Fixed issue where on a preview page the user could be stuck in a logout/login loop.
- 16b2384: Added `queries` property to FaustTemplate interface. Fixes an error when using multiple queries with TypeScript.
- 8e1b5db: Faust Toolbar will now respect the Show Avatars setting in WordPress. Requires WPGraphQL version 1.22.1 or higher.
- 9a43d50: Implemented ErrorLoggingLink class to capture GraphQL errors and server errors, providing enhanced error handling and logging capabilities.

## 3.0.0

### Major Changes

- aad3bbc: BREAKING CHANGE: With the deprecation of node version 16.x and it no longer being maintained we have updated our engines and workflows to only use 18+. Please update to use node version 18+.

### Minor Changes

- 0b0a88e: The Faust.js plugin system is no longer experimental. We have maintained backward compatibility as we move towards deprecating `experimentalPlugins` in favor of `plugins` in the Faust config file `faust.config.js`. We recommend moving over to using `plugins` instead of `experimentalPlugins` as soon as possible as a future version will remove the experimental config option.

## 2.1.2

### Patch Changes

- e7745b8: Exposes viewer data for use during the useAuth hook call.

## 2.1.1

### Patch Changes

- 1b495d7: Fixes a bug when navigating to a page client side that threw an error with multiple queries.

## 2.1.0

### Minor Changes

- 085c30d: Added a new `skip` config option to `useAuth` to conditionally invoke the hook

### Patch Changes

- 085c30d: Fixed a bug that made a request to the token endpoint on every page in `@faustwp/core@2.0.0`

## 2.0.0

### Minor Changes

- c79c8c2: Added the ability to provide multiple queries to a given Faust Template:

  ```js
  import {GET_POST, GET_LAYOUT} from './queries.js'

  export default function Component(props) {
  }

  Component.queries = [
    {
      query: GET_LAYOUT
    },
    {
      query: GET_POST,
      variables: (seedNode, ctx) {
        return {
          id: seedNode.databaseId,
          asPreview: ctx?.asPreview
        }
      }
    }
  ]
  ```

  **Note:** Your Faust template can use either `Component.queries` or `Component.query`, but not both.

## 1.2.0

### Patch Changes

- 3722ab3: Fix `x-using` header not appearing when i18n options are set in `next.config.js`

## 1.1.2

### Patch Changes

- a419252: Fixed an issue where persisted queries were not being enabled properly when setting the `usePersistedQueries` flag.
- cf887d3: Fixed bug where the "Edit Post" link was missing in the Faust Toolbar
- 795d956: Improved keyboard navigation within Toolbar menus, allowing for dropdowns to be toggled open with "enter"

  Note that the `ToolbarItem` component no longer uses the prop `handleClick`, instead relying on pass-through props in order to separate the click event from the the key event.

  ```jsx
  <ToolbarItem onKeyDown={handleKeyDown} onClick={handleClick}>
    Log Out
  </ToolbarItem>
  ```

## 1.1.1

### Patch Changes

- 176bc82: Chore: Fixes import order style lint error.
- 3f5cee8: Prefix all api routes with the basePath from faust config when available. Fixes issue with preview tokens and logout with the toolbar.
- 3810bbb: Fixes an issue where previews would get stuck in an endless loop when basePath was set.

## 1.1.0

### Minor Changes

- f308cc5: Allow passing extra parameters in Page.variables(). This is allowed in `getNextStaticProps`, `getServerSideProps` and `getWordPressProps`:

  Ex:

  ```
  export function getStaticProps(ctx) {
    return getWordPressProps({ ctx, extra: {hello: 'world'} }); // extra parameter will be forwarded to the Template `variables` callback
  }

  Component.variables = ({ databaseId }, ctx, extra) => {
    console.log(extra) // {hello: 'world'}
    ...
  }
  ```

## 1.0.3

### Patch Changes

- 790b485: Bug Fix: `useLogin` and `fetchAccessToken` access token `code` parameter is now properly escaped. Fixes bug with authentication not workin on Vercel.

## 1.0.2

### Patch Changes

- 80e5605: Fixed a bug in the seed query when persisted queries are enabled. Thanks @justlevine!

## 1.0.1

### Patch Changes

- c79d881: Bump to 1.0.1 since 1.0.0 release already existed in NPM from initial setup

## 1.0.0

### Major Changes

- 7952ebe: Transitioned to [Semantic Versioning](https://semver.org).

### Minor Changes

- 442c834: **BREAKING:** By default, Faust is now using GET for GraphQL requests in Apollo. If you would like to switch back to POST requests, you can do so by setting the `useGETForQueries` property to `false` in `faust.config.js`
- 4cae3d9: **BREAKING** - Fixed seed query failing when attempting to view an unpublished WordPress post with a draft status.

  Previously the seed query would only receive `data.node`. These changes update the seed query to now receive both `data.contentNode` & `data.nodeByUri`. Note that projects hooking into Faust's `seedQueryDocumentNode` filter will need to refactor in order to use the new nodeByUri/contentNode syntax.

### Patch Changes

- 442c834: Added first party support for persisted queries in Apollo. They can be enabled by setting the `usePersistedQueries` property in your `faust.config.js`
- 2934310: Added the ability to specify the base path for a site (ex. https://example.com/blog) with the `basePath` property in `faust.config.js`. Thanks @riderjensen!
- f5dac42: Updated `fast-xml-parser` dependency

## 0.2.13

### Patch Changes

- 8eec554: Added the WordPress template to the possible templates list
- 200bdb8: Add min engines declaration in package.json
- 0521fd3: Bug Fix: `getWordPressProps` resolves url when using `getServerSideProps`.

## 0.2.11

### Patch Changes

- 4a4ef79: Add `resolvedUrl` filter for modifying the resolved URL in the Faust template system

## 0.2.10

### Patch Changes

- d8b76ef: flatListToHierarchical is now in core instead of the projects.
- 0ad4567: - Requests to the connected WordPress site's GraphQL endpoint will now use `/index.php?graphql`.

## 0.2.9

### Patch Changes

- eddf4e2: Expose `hooks` in `@faustwp/core` so other packages can register their own filters and actions

## 0.2.8

### Patch Changes

- 67ae4fd: Return `data` in props from Next.js pages that use the `getNextStaticProps`/`getNextServerSideProps` Faust helper functions
- 67ae4fd: Create `FaustPage<Data, Props>` TypeScript type for Next.js pages that use Faust helpers:

  ```tsx
  import { FaustPage } from '@faustwp/core';

  type GetPageData = {
    generalSettings: {
      title: string;
    };
  };

  type PageProps = {
    myProp: string;
  };

  const Page: FaustPage<GetPageData, PageProps> = (props) => {
    const { myProp, data } = props;
    return <></>;
  };
  ```

## 0.2.7

### Patch Changes

- 1c8f79b: Type Definition fixes+improvements for Blocks and Core
- d775f47: Rectifies return type of getWordPressProps and getNextStaticProps for TypeScript

## 0.2.6

### Patch Changes

- 64e4227: Fixed issue "Cannot find module"

## 0.2.5

### Patch Changes

- 8c48faa: Remove `disableLogging` property from `FaustConfig` TypeScript type, as this was only a property in old Faust.
- 681197e: Added an experimental toolbar in order to create a familiar experience for WordPress publishers & developers. Faust users can opt-in to displaying the Toolbar by defining `experimentalToolbar: true` within their project's faust.config.js.
- fcc4c49: Introduced the `useLogin` hook to handle logging into your Faust app without being redirected to WordPress:

  ```js
  import { useLogin } from '@faustwp/core';

  const { login, loading, data, error } = useLogin();
  ```

  Please visit the [reference docs](https://faustjs.org/docs/reference/useLogin) for more information on the API.

- 8ad77cb: Bug fix: Fixes Hot Module Reload (HMR) issue within wp-templates
- 56b7a8f: Added a new skeleton component for toolbar nodes. Users can leverage this new component to handle loading states within custom toolbar nodes.
- f28f912: Exports `getNextServerSideProps` in `core` index.
- fcc4c49: Introduced the `useLogout` hook to handle logging out in your Faust app:

  ```js
  import { useLogout } from '@faustwp/core';

  const { error, logout, loading } = useLogin();
  ```

  Please visit the [reference docs](https://faustjs.org/docs/reference/useLogout) for more information on the API.

- fcc4c49: Re-introduced the `useAuth` hook to handle authentication in your Faust app:

  ```js
  import {useAuth} from '@faustwp/core'

  const {isAuthenticated, isReady, loginUrl} = useAuth(options?);
  ```

  Please visit the [reference docs](https://faustjs.org/docs/reference/useAuth) for more information on the API.

## 0.2.4

### Patch Changes

- 0da4e04: Add locale to context that is passed to template variables
- 9caf4dd: Implemented `getSitemapProps` from old Faust for sitemap supported! `getSitemapProps` in new Faust has less config that is required. To get started, create `pages/sitemap.xml.js` with the following content:

  ```jsx
  import { getSitemapProps } from '@faustwp/core';

  export default function Sitemap() {}

  export function getServerSideProps(context) {
    return getSitemapProps(context, {
      frontendUrl: process.env.FRONTEND_URL, // Set the FRONTEND_URL as an env var
    });
  }
  ```

  For more information, visit the [sitemaps guide](https://faustjs.org/docs/guides/sitemaps) or the [`getSitemapProps` reference doc](https://faustjs.org/docs/reference/getSitemapProps)

## 0.2.3

### Patch Changes

- f3a2d9e: Bug Fix: Propagate `revalidate` property in getNextStaticProps.

## 0.2.2

### Patch Changes

- 0fa846a: Added new header, `x-using: faust`. This replaces the previous header, `x-powered-by: Faust`, as it was being overwritten by various server hosts.
- c545b11: Added a debug mode by setting the `FAUST_DEBUG` environment variable to either `true` or `1`
- 4dce6dc: Added support for FAUST_SECRET_KEY in addition to the pre-existing FAUSTWP_SECRET_KEY.

## 0.2.1

### Patch Changes

- d0c1395: Created two new TypeScript types (`FaustPlugin` and `FaustHooks`) which can be used to type check Faust plugins:

  ```tsx
  import { FaustHooks, FaustPlugin } from '@faustwp/core';

  export class MyPlugin implements FaustPlugin {
    apply(hooks: FaustHooks) {}
  }
  ```

## 0.2.0

### Patch Changes

- be61b71: Added: Template variables are now being returned to the client via the `__TEMPLATE_VARIABLES__` prop.
- d1f5cc4: Added: `FaustTemplateProps<TemplateDataType, AdditionalProps>` TypeScript type so you can type your incoming props from Faust Templates
- be61b71: `getWordPressProps` now sets a smart default `revalidate` of `900` (15 minutes) when using `getStaticProps`
- be61b71: `getWordPressProps()` now accepts `props` and `revalidate` as apart of its `options` object parameter.

## 0.1.5

### Patch Changes

- 5990bb7: Added the following exports to `@faustwp/core`:

  - `getWpUrl()`
  - `getGraphqlEndpoint()`
  - `getApolloClient()`
  - `addApolloState()`

## 0.1.3

### Patch Changes

- c103fde: Pass props to getNextServerSideProps and getNextStaticProps
- 48a0715: Trim any leading/ending backslashes in `NEXT_PUBLIC_WORDPRESS_URL`

## 0.1.2

### Patch Changes

- 30b59d6: Reduce bundle size by using proper lodash import
- a17d980: Fixes incomplete Apollo Client Data merge

## 0.1.1

### Patch Changes

- 401ba91: Excluded unnecessary files in production release (src, config files, etc.)

## 0.1.0

### Minor Changes

- ddbd104: Initial Release
