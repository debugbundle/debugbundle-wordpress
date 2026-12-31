=== DebugBundle ===
Contributors: owenfar, debugbundle
Tags: debugging, error-tracking, monitoring, ai, observability
Requires at least: 6.5
Tested up to: 7.2
Stable tag: 2.6.0
Requires PHP: 8.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html

Turn WordPress PHP errors and browser exceptions into DebugBundle reports for developers and AI agents.

== Description ==

DebugBundle helps you understand what went wrong when a WordPress site breaks. Instead of piecing together PHP logs, browser errors, request details, and plugin or theme context by hand, the plugin sends the important debugging evidence to your DebugBundle project.

Use it when you want a clearer answer than "something broke." DebugBundle gives the developer or AI agent fixing the site the backend and visitor-side context around an incident, so they can see what happened, where it happened, and what evidence is available.

DebugBundle is built for agent-first debugging workflows. If you use an AI coding agent, DebugBundle reports give the agent structured incident evidence instead of a vague error message or copied log snippet. That helps the agent investigate plugin, theme, integration, and frontend failures with the same context a developer would need.

Setup stays simple: install the plugin, paste your DebugBundle project token, and run the built-in test buttons. You do not need Composer, npm, shell access, CDN scripts, or a custom relay setup.

Useful for:

- production PHP errors, fatal errors, and uncaught exceptions
- browser exceptions that visitors hit on public pages
- failed or slow first-party requests seen by the browser
- recent visitor actions and page changes that help explain a frontend error
- WordPress, PHP, service, environment, and SDK version context for developers or AI coding agents
- AI-assisted debugging workflows where an agent needs structured incident evidence instead of copied logs

What gets captured:

- PHP errors allowed by error_reporting(), uncaught exceptions, fatal shutdown errors, request metadata, and logs at or above the configured level
- frontend browser exceptions from public pages
- error-only browser breadcrumbs such as clicks, route changes, and first-party request failures
- service, environment, WordPress, PHP, and SDK version context useful for debugging

How delivery works:

- backend events are sent server-side through `debugbundle/sdk-php`
- backend batches do not send during capture; one small best-effort request-end attempt prioritizes exceptions and may briefly occupy a PHP worker or lose events during an outage
- browser events are posted to `/wp-json/debugbundle/v1/browser` and forwarded server-side
- transient browser relay delivery failures are retried through a bounded local spool
- the browser SDK is served from this plugin package, not from a third-party CDN

What it does not do:

- it does not contact DebugBundle until an administrator saves a project token or defines `DEBUGBUNDLE_PROJECT_TOKEN`
- it does not expose the project token to page JavaScript
- it does not capture `wp-admin` traffic by default
- it does not add incident browsing, billing, account management, or dashboard features inside WordPress
- it does not let an agent change WordPress settings, content, users, plugins, or themes

== Installation ==

1. In WordPress, go to Plugins -> Add New.
2. Search for DebugBundle, then install and activate the plugin.
3. Open Settings -> DebugBundle.
4. Paste your DebugBundle project token and save.
5. Use the backend and frontend test-event buttons to verify delivery.

If you cannot install from the WordPress.org plugin directory, download the ZIP from the [DebugBundle WordPress plugin GitHub releases page](https://github.com/debugbundle/debugbundle-wordpress/releases) and upload it under Plugins -> Add New -> Upload Plugin.

== External services ==

This plugin connects to the DebugBundle service at `https://api.debugbundle.com` to send production incident telemetry and to fetch SDK capture configuration for the connected DebugBundle project.

The plugin only sends data after a site administrator enters a DebugBundle project token in the plugin settings and saves it. Backend PHP/WordPress incidents may include sanitized exception, request, response, environment, service, log, and WordPress context needed for debugging. Browser incidents are posted to a same-origin WordPress REST route first and then forwarded server-side to DebugBundle, so the project token stays server-side and is never exposed to page JavaScript. Browser JavaScript is served from this plugin package, not from a third-party CDN.

The service is provided by DebugBundle:

- Service: https://debugbundle.com
- Terms of Service: https://debugbundle.com/terms
- Privacy Policy: https://debugbundle.com/privacy

== Screenshots ==

1. The standard WordPress settings form for connecting a site to a DebugBundle project and choosing capture options.
2. The status and test delivery section with SDK versions, relay details, spool size, and backend/frontend test buttons.

== Frequently Asked Questions ==

= Do I need a DebugBundle project? =

Yes. The plugin needs a DebugBundle project token before it can send backend or browser incidents.

= Does the browser SDK get my project token? =

No. The plugin keeps the project token on the server and receives browser events through a same-origin relay route.

= Does this capture wp-admin by default? =

No. The first release is focused on public-site capture.

= Does the plugin contact DebugBundle before I configure it? =

No. The plugin requires a saved project token before it can forward backend or browser incidents to DebugBundle.

= Can I use this instead of installing the PHP or browser SDK manually? =

Yes for normal WordPress sites. The plugin vendors the PHP SDK, bundles the browser SDK, and registers the WordPress REST browser relay for you.

== Changelog ==

= 2.6.0 =
* Bundle Browser SDK 3.8.1 (with PHP SDK 2.4.4) for unload-safe analytics session summaries, first-touch referrer/UTM attribution, `document.prerendering` deferral, and enhanced automated-browser/crawler bot filtering.

= 2.5.4 =
* Bundle Browser SDK 3.7.5 and PHP SDK 2.4.4 (Laravel/Symfony 4xx client-error handling and exception-evidence hardening).

= 2.5.3 =
* Bundle Browser SDK 3.7.3 (with PHP SDK 2.4.2) scoping browser sdk/config cache keys with a non-reversible projectToken digest.

= 2.5.2 =
* Bundle Browser SDK 3.7.2 (with PHP SDK 2.4.2) fixing cross-realm `beforeSend` replacement handling.

= 2.5.1 =
* Fix WordPress 6.3+ `wp_register_script` `array|bool` `$args` signature in release smoke verification helper.

= 2.5.0 =
* Bundle PHP SDK 2.4.2 and Browser SDK 3.7.0 with minified/tree-shaken browser bundle, deferred script loading, 1.5s bounded synchronous relay forwarding, and routine WordPress endpoint noise filtering (preserving 5xx errors).

= 2.3.1 =
* Bundle PHP SDK 2.3.1 and Browser SDK 3.5.0 to improve noise filtering for routine 4xx responses, extension/third-party noise, and unactionable browser telemetry.

= 2.3.0 =
* Add optional failed sign-in reporting through the WordPress login hook. Bundle PHP SDK 2.3.0 and Browser SDK 3.4.0 to protect security credentials in telemetry.

= 2.2.0 =
* Bundle PHP SDK 2.2.0 and Browser SDK 3.3.0 for exact-key redaction, safer PHP rate-limit context, and browser teardown evidence.

= 2.1.4 =
* Align SDK setup documentation and bundle PHP SDK 2.1.4 with Browser SDK 3.2.3.

= 2.1.2 =
* Protect organisation invitation and transfer credentials before retention or transport. Bundle PHP SDK 2.1.2 and Browser SDK 3.2.2.

= 2.1.1 =
* Bundle PHP SDK 2.1.1 and Browser SDK 3.2.1, preserving native Monolog causes and accepted-capture identity while retaining existing plugin settings.

= 2.1.0 =
* Bundle PHP 2.1.0 and Browser 3.2.0 with bounded structured evidence, passive browser diagnostics, complete-path relay negotiation and explicit recovery. Existing settings and spool state remain compatible.

= 2.0.3 =
* Bundle PHP SDK 2.0.2 so empty exception messages use the throwable class and missing request maps remain valid JSON objects. Existing nonempty messages, filters, privacy protection and browser capture are preserved.

= 2.0.2 =
* Bundle PHP SDK 2.0.1 and Browser SDK 3.0.3 with confirmed HTTP delivery and bounded retry handling. Existing settings, relay and spool behavior are preserved.

= 2.0.1 =
* Bundle Browser SDK 3.0.2 with corrected lifecycle memory bounds, shared send quotas, and retry/flush handling. PHP capture, settings, and relay routes are unchanged.

= 2.0.0 =
* Bundle PHP SDK 2.0.0 and Browser SDK 3.0.0 while keeping the existing settings and relay route.
* Prioritize backend exceptions and make one bounded best-effort request-end delivery attempt instead of sending when a batch fills.
* Refresh remote backend capture policy through WP-Cron and a local visitor-request cache.

= 1.5.0 =
* Protect PHP and browser relay telemetry before forwarding and before retry storage with the mandatory privacy baseline.
* Move retry files to a private bounded spool and safely migrate old uploads-spool files in limited batches.
* Bundle PHP SDK 1.5.0 and Browser SDK 2.0.0 while preserving the existing WordPress settings and relay flow.

= 1.4.5 =
* Update the bundled browser SDK to 1.8.0 for correct same-origin resource rules and preserved external resource hosts.
* Existing captures remain compatible with Bundle v1.

= 1.4.4 =
* Respect PHP error_reporting() and @ suppression through bundled PHP SDK 1.4.1.
* Align the bundled browser SDK at 1.7.2; preserve enabled errors, explicit capture and fatal shutdown handling.

= 1.4.3 =
* Update the bundled browser SDK to 1.7.1 to preserve native JavaScript errors, promise rejection reasons and structural breadcrumbs.
* Sanitize browser stack URLs while retaining useful source coordinates and keeping project credentials server-side.

= 1.4.2 =

* Refresh the bundled PHP and browser SDKs to their Apache 2.0 releases. The WordPress plugin remains GPL-2.0-or-later.

= 1.4.1 =

* Confirm compatibility with WordPress 7.1 and pin the packaged-plugin smoke test to WordPress 7.1.0.

= 1.4.0 =

* Add the `debugbundle_before_send` filter for final backend event filtering or redaction without bypassing the PHP SDK safety contract.
* Rebuild the bundled browser SDK on `@debugbundle/sdk-browser` `1.6.0` and raise the PHP SDK requirement to `debugbundle/sdk-php` `^1.3.0`.
* Enforce per-file backend coverage and validate the assembled plugin ZIP through the full WordPress delivery and relay-spool smoke path.

= 1.3.0 =

* Add opt-in AnalyticsBundle browser events to the WordPress REST relay while keeping browser requests credential-free.
* Rebuild the bundled browser SDK on `@debugbundle/sdk-browser` `1.5.0` and raise the PHP SDK requirement to `debugbundle/sdk-php` `^1.1.3`.


= 1.2.5 =

* Add the WordPress.org submitter to plugin contributors, document the DebugBundle external service with terms and privacy links, and tighten WordPress-native sanitization around request metadata, settings, and remote configuration fetches.

= 1.2.4 =

* Rebuild the bundled browser SDK on `@debugbundle/sdk-browser` `1.4.0` so the plugin ships the latest capture-rule suggestion contract and bundle metadata updates across the stable browser SDK line.

= 1.2.2 =

* Rebuild the bundled browser SDK on `@debugbundle/sdk-browser` `1.3.0` so the plugin ships the browser fetch-header preservation fix on the current stable JS SDK line.

= 1.2.1 =

* Replace the remaining `parse_url()` relay-origin parsing calls with `wp_parse_url()` so the plugin passes current WordPress Plugin Check URL-parsing guidance consistently.

= 1.2.0 =

* Rebuild the bundled browser SDK on `@debugbundle/sdk-browser` `1.2.0` so the plugin ships the browser `beforeSend` hook, bounded rejection-reason capture, and bot-aware browser noise controls on the stable SDK line.

= 1.1.0 =

* Rebuild the bundled browser SDK on `@debugbundle/sdk-browser` `1.1.0` and require `debugbundle/sdk-php` `^1.1.0` so the plugin ships the path-scoped client-error capture updates across the stable PHP and browser SDK line.

= 1.0.1 =

* Rebuild the bundled browser SDK on `@debugbundle/sdk-browser` `1.0.1` so the plugin ships the opaque browser-error enrichment and head-loading defaults together on the stable SDK line.

= 1.0.0 =

* Mark the first stable WordPress plugin release after the browser relay, spool, and diagnostics model settled across live smoke coverage.
* Rebuild the bundled browser SDK on `@debugbundle/sdk-browser` `1.0.0` and require `debugbundle/sdk-php` `^1.0.0` so the plugin ships on the stable SDK line.


= 0.1.7 =

* Rebuild the bundled browser SDK on `@debugbundle/sdk-browser` `0.1.8` so the shipped WordPress asset includes the trace-allowlist hardening fix.

= 0.1.6 =

* Replace the remaining raw config-fetch error propagation with a stable plugin-owned failure message so WordPress Plugin Check no longer flags the exception path.

= 0.1.5 =

* Address WordPress Plugin Check compliance issues around metadata, direct-access guards, WordPress-safe request handling, and filesystem APIs.

= 0.1.4 =

* Break long sampling and log-level helper text into stacked description lines so the settings page reads more cleanly.

= 0.1.3 =

* Complete browser relay correlation fields before forwarding so frontend events satisfy the current ingestion schema.

= 0.1.2 =

* Report the DebugBundle ingestion response for frontend relay deliveries, including accepted and rejected counts.
* Treat ingestion-level rejected events as relay test failures even when the HTTP request itself returned 202.

= 0.1.1 =

* Hide the saved project token in a password field on the settings page.
* Clarify sampling and log-level settings with concrete explanations.
* Send a schema-valid frontend relay test event and report relay forwarding errors instead of showing a false success.

= 0.1.0 =

* Initial pre-release plugin scaffold.
