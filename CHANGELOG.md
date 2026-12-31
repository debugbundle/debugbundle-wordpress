# Changelog

All notable changes to this project will be documented in this file.

The format is based on Keep a Changelog and this project follows Semantic Versioning.

## [Unreleased]

## [2.6.0] - 2026-12-31

- Bundle Browser SDK 3.8.1 (with PHP SDK 2.4.4) for unload-safe `pagehide`/bfcache/`visibilitychange` analytics session summaries, first-touch referrer and UTM attribution, country normalization, `document.prerendering` deferral, and enhanced automated-browser/crawler bot filtering.

## [2.5.4] - 2026-12-30

- Bundle Browser SDK 3.7.5 and PHP SDK 2.4.4 (Laravel/Symfony 4xx client-error handling and exception-evidence hardening).

## [2.5.3] - 2026-12-28

- Bundle Browser SDK 3.7.3 (with PHP SDK 2.4.2) to scope browser `/v1/sdk/config` `sessionStorage` cache keys with a non-reversible digest of `projectToken`.

## [2.5.2] - 2026-12-25

- Bundle Browser SDK 3.7.2 (with PHP SDK 2.4.2) to fix cross-realm `beforeSend` replacement handling.

## [2.5.1] - 2026-12-25

- Fix `scripts/browser-asset-config.php` `wp_register_script` stub signature to accept WordPress 6.3+ `bool|array $args` and verify deferred browser script registration.

## [2.5.0] - 2026-12-25

- Bundle PHP SDK 2.4.2 and Browser SDK 3.7.0.
- Minify and tree-shake the bundled browser asset (`assets/dist/debugbundle-browser.js`) and enqueue it with WordPress `strategy: 'defer'`.
- Bound synchronous browser relay forwarding to 1.5s (leaving slow upstream deliveries in the WP-Cron spool) and skip routine non-5xx noise on `/xmlrpc.php`, `/wp-login.php`, and `/wp-cron.php` (configurable via `debugbundle_skip_routine_wp_noise`).

## [2.4.0] - 2026-12-22

- Bundle Browser SDK 3.6.0 (retaining PHP SDK 2.3.1) for tab-scoped standard analytics sessions, manual SPA `routeChange()`, expanded browser/OS User-Agent detection, client-side bot filtering, and sanitized flow attribution helpers.

## [2.3.1] - 2026-12-14

- Bundle PHP SDK 2.3.1 and Browser SDK 3.5.0 to improve noise filtering for routine 4xx responses, extension/third-party noise, and unactionable browser telemetry.

## [2.3.0] - 2026-12-13

- Add optional failed sign-in reporting through the WordPress login hook. Bundle PHP SDK 2.3.0 and Browser SDK 3.4.0 to protect security credentials in telemetry.

## [2.2.0] - 2026-11-25

- Bundle published PHP SDK 2.2.0 and Browser SDK 3.3.0. Exact-key redaction preserves validated protocol fields and still removes sensitive application data.
- Record browser teardown visibility and approved PHP rate-limit evidence where the integration supports it.

## [2.1.4] - 2026-11-15

- Sanitise and bound local admin diagnostics, including the same WordPress/WooCommerce nonce fields used by native capture, and contain failed or recursive transient writes inside SDK error handlers. Protect legacy diagnostic values on read without rewriting them, and contain storage read failures. Keep existing status keys, TTL and delivery semantics.

- Add exact-ZIP PHP and Browser hook budget regressions. The staged candidate uses the corrected local SDK archives; published dependency pins remain unchanged until the coordinated SDK/plugin patch release.

## [2.1.3] - 2026-11-15

- Bundle the qualified PHP SDK 2.1.3 and Browser SDK 3.2.3 documentation patches.

- Align installation, initialization, integrations, first-event verification and configuration documentation with the shared SDK pattern. Keep credentials, delivery modes and runtime lifecycle requirements explicit.
- Runtime APIs and capture behavior are unchanged; this patch updates distributed documentation and package version metadata.


## [2.1.2] - 2026-11-09

- Redact standalone organisation invitation and ownership-transfer credentials from free text before retention or transport, using the shared 27-case privacy corpus. Preserve capture APIs, event schemas and supported platform floors.
- Existing installations adopt this protection when explicitly upgraded.
- Bundle PHP SDK 2.1.2 and Browser SDK 3.2.2; retain existing plugin settings.

## [2.1.1] - 2026-11-06

- Qualify the staged ZIP with the corrected PHP archive and exact Browser pins; permit an explicit published-core dependency mode without requiring an unrelated core-package upgrade. Staged artifacts remain marked as unpublished.

- Compatibility note: the next plugin distribution must bundle the corrected PHP logger exception capture. Plugin source and existing installations are unchanged; local tests qualify the corrected PHP checkout.
- Not published. Existing event schemas remain compatible; complete exception inputs may create new future fingerprints. Consumer upgrades require a separately authorised release and installation.

## [2.1.0] - 2026-11-01

- Add inherited PHP/browser structured evidence and explicit recovery integration through restricted `debugbundle_evidence_options`, `debugbundle_sdk_ready` and the existing browser SDK global.
- Negotiate complete-path relay capabilities without changing legacy responses. Refresh local policy through cron for frontend-only installs; acknowledgement proof cannot renew expired capture permission.
- Protect legacy spool context, partition actual JSON bytes before retention/forwarding, recheck current proof/policy on retries and bound config/acknowledgement response reads.
- Bundle the published PHP 2.1.0 and Browser 3.2.0 artifacts with registry-resolved locks. Exact ZIP and installed-runtime checks gate publication.

## [2.0.3] - 2026-10-20

### Fixed

- Bundle published PHP SDK 2.0.2 so empty exception messages use the throwable class before WordPress filters and duplicate suppression, and absent exception request headers/query serialize as JSON objects. Nonempty messages, stack/class/handled evidence, privacy protection and filter outcomes retain their behavior. Browser SDK remains 3.0.3.
- Verify empty-message delivery from the assembled plugin ZIP in disposable WordPress, alongside existing backend capture, browser relay, remote policy, suppression and spool retry checks.

## [2.0.2] - 2026-09-26

### Fixed

- Adopt published PHP SDK 2.0.1 and Browser SDK 3.0.3 for canonical HTTP acknowledgements, bounded retry hints and response-relative PHP backoff. Preserve existing settings, relay routes and durable spool behavior.

## [2.0.1] - 2026-09-26

### Fixed

- Bundle Browser SDK 3.0.2 to preserve overlapping send ownership, prevent acknowledged-event resurrection, respect lifecycle retry/flush deadlines, and share the browser lifecycle quota across debug and analytics. PHP capture, settings, and relay routes are unchanged.

## [2.0.0] - 2026-09-25

### Changed

- PHP 2.0 integration no longer sends when a capture batch fills. The plugin asks the PHP SDK for one priority-selected best-effort request-end attempt. It may briefly occupy a PHP worker and may lose data during an outage; no added collector is required.
- Visitor requests read remote capture policy from a local WordPress transient scoped to the endpoint and project-token hash. WP-Cron authenticates its refresh with the project token and uses a short advisory HTTP timeout; a missing or expired cache falls back to the minimal policy. WP-Cron must run for remote policy changes to arrive.
- Bundle published PHP 2.0 and Browser 3.0 SDKs, while retaining the existing settings and relay interfaces.

## [1.5.0] - 2026-09-21

### Security

- Protect PHP and browser relay events before forwarding and before retry storage with the mandatory privacy baseline.
- Move the relay retry spool outside public uploads with restrictive permissions, bounded migration of old files, and safe deletion only after successful delivery.

### Changed

- Bundle `debugbundle/sdk-php` 1.5.0 and `@debugbundle/sdk-browser` 2.0.0 while preserving the existing settings and relay interfaces.

## [1.4.5] - 2026-09-16

### Fixed

- Bundle browser SDK 1.8.0 for page-origin-aware resource rules and correct protocol-relative external targets. PHP capture and relay contracts are unchanged.

## [1.4.4] - 2026-09-15

### Fixed

- Bundle PHP SDK 1.4.1 so warnings, notices and deprecations suppressed by `@` or `error_reporting()` do not produce events. Enabled errors, explicit capture and fatal shutdown handling remain available.
- Align the embedded browser SDK with published 1.7.2; browser behavior and relay credentials are unchanged.

## [1.4.3] - 2026-09-14

### Fixed

- Rebuild the embedded browser SDK from published `@debugbundle/sdk-browser@1.7.1` for native error/rejection capture, bounded structural breadcrumbs and safe stack URLs.
- Preserve the existing PHP SDK, relay route and server-side credential boundary.

## [1.4.2] - 2026-09-12

- Refresh bundled DebugBundle SDK dependencies to Apache 2.0. The WordPress plugin retains GPL-2.0-or-later.

## [1.4.1] - 2026-08-25

### Changed

- Confirmed compatibility with WordPress 7.1 and updated the WordPress.org `Tested up to` declaration.
- Pinned the packaged-plugin smoke environment to WordPress 7.1.0 and made local smoke use the locked published PHP SDK by default, so the compatibility claim is exercised against the same dependency set shipped in the ZIP.

## [1.4.0] - 2026-07-28

### Added

- Added a WordPress backend `debugbundle_before_send` surface backed by the PHP SDK universal hook.

### Changed

- Release smoke now installs the assembled plugin ZIP and exercises backend/frontend delivery, credential isolation, outage spooling, and retry flush against the packaged artifact.
- Release assembly fails closed if the coordinated PHP SDK does not expose the required backend hook.
- CI now enforces at least 80% line coverage for every production plugin PHP source file.
- Rebuilt the shipped browser bundle on `@debugbundle/sdk-browser` `1.6.0` and raised the PHP SDK requirement to `debugbundle/sdk-php` `^1.3.0`.

## [1.3.0] - 2026-07-17

### Added

- Corrected the semantic release line for the AnalyticsBundle WordPress integration, including the credential-free REST relay and the shipped `@debugbundle/sdk-browser` `1.5.0` browser capability.

## [1.2.6] - 2026-07-17

### Added

- Accepted opt-in AnalyticsBundle browser events through the credential-free WordPress REST relay, with the configured server-side project token attached only for forwarding.

### Changed

- Rebuilt the shipped browser bundle on `@debugbundle/sdk-browser` `1.4.1` and raised the PHP SDK requirement to `debugbundle/sdk-php` `^1.1.3`.

## [1.2.5] - 2026-06-25

### Fixed

- Added the WordPress.org submitter to plugin contributors and documented DebugBundle external service usage with service, terms, and privacy links for WordPress.org review.
- Replaced raw WordPress input collection with typed sanitization for request headers, query metadata, admin notices, saved settings, and SDK remote configuration fetches.

## [1.2.4] - 2026-06-20

### Changed

- Rebuilt the shipped browser bundle on `@debugbundle/sdk-browser` `1.4.0` so WordPress inherits the latest capture-rule suggestion contract and bundle metadata updates from the stable JS SDK line.

## [1.2.3] - 2026-06-19

### Changed

- Rebuilt the shipped browser bundle on `@debugbundle/sdk-browser` `1.3.1` and raised the PHP SDK requirement to `debugbundle/sdk-php` `^1.1.2` so WordPress inherits the canonical event-envelope fixes across both runtime surfaces.

## [1.2.2] - 2026-06-17

### Changed

- Rebuilt the shipped browser bundle on `@debugbundle/sdk-browser` `1.3.0` so WordPress inherits the browser fetch-header preservation fix and the aligned trace-propagation documentation on the current stable JS SDK line.

## [1.2.1] - 2026-06-16

### Fixed

- Replaced the remaining raw `parse_url()` relay-origin parsing calls with `wp_parse_url()` so the WordPress REST browser relay satisfies current WordPress Plugin Check URL-parsing guidance consistently.

## [1.2.0] - 2026-06-09

### Changed

- Rebuilt the shipped browser bundle on `@debugbundle/sdk-browser` `1.2.0` so WordPress inherits the browser `beforeSend` hook, bounded rejection-reason capture, and bot-aware browser-noise controls on the stable JS SDK line.
- Synchronized plugin metadata, smoke fixtures, and release documentation with the `1.2.0` browser SDK line while keeping the PHP SDK requirement on `debugbundle/sdk-php` `^1.1.0`.

## [1.1.0] - 2026-06-08

### Changed

- Rebuilt the shipped browser bundle on `@debugbundle/sdk-browser` `1.1.0` and raised the PHP SDK requirement to `debugbundle/sdk-php` `^1.1.0` so WordPress inherits the path-scoped client-error capture policy updates on both runtime surfaces.
- Synchronized plugin metadata, smoke fixtures, and release documentation with the `1.1.0` SDK line.

## [1.0.1] - 2026-06-03

### Changed

- Rebuilt the shipped browser bundle on `@debugbundle/sdk-browser` `1.0.1` so WordPress release artifacts inherit the opaque browser-native error enrichment used for improved bundle diagnostics.
- Enabled document-head browser SDK loading by default for new installs while preserving footer loading on upgraded installs until an administrator changes the setting.

## [1.0.0] - 2026-05-31

### Changed

- Marked the first stable WordPress plugin release after the relay, spool, and diagnostics flow settled across live smoke coverage.
- Rebuilt the shipped browser bundle on `@debugbundle/sdk-browser` `1.0.0`, raised the PHP SDK requirement to `debugbundle/sdk-php` `^1.0.0`, and synchronized plugin release metadata for the stable SDK line.

## [0.1.11] - 2026-05-29

### Fixed

- Added browser relay preflight handling and matching CORS headers for the WordPress REST relay so split-host frontend deployments can post through the plugin safely.

### Changed

- Rebuilt the shipped browser bundle on `@debugbundle/sdk-browser` `0.1.11`, raised the PHP SDK requirement to `debugbundle/sdk-php` `^0.1.10`, and synchronized plugin release metadata for the new SDK release set.

## [0.1.10] - 2026-05-26

### Changed

- Rebuilt the shipped browser bundle on `@debugbundle/sdk-browser` `0.1.10`, raised the PHP SDK requirement to `debugbundle/sdk-php` `^0.1.9`, and synchronized release metadata files used by the automated plugin packaging checks.

## [0.1.7] - 2026-05-22

### Fixed

- Rebuilt the shipped browser bundle on `@debugbundle/sdk-browser` `0.1.8` so WordPress release artifacts inherit the browser trace-allowlist hardening that removes caller-provided regex execution.

## [0.1.6] - 2026-05-19

### Fixed

- Switched the remaining `ConfigFetcher` WP error path to a stable plugin-owned exception message so WordPress Plugin Check no longer flags raw exception output handling.

## [0.1.5] - 2026-05-19

### Fixed

- Addressed WordPress Plugin Check issues across plugin metadata, direct-file-access protection, WordPress-safe input handling, URL parsing, and filesystem operations used by relay spooling and uninstall cleanup.

## [0.1.4] - 2026-05-19

### Changed

- Broke long admin helper copy for sampling, browser session limits, and log levels into stacked description lines so the settings page reads more cleanly in the standard WordPress form layout.

## [0.1.3] - 2026-05-19

### Fixed

- Completed browser relay correlation fields after the bundled PHP relay sanitizer so forwarded frontend events satisfy the current DebugBundle ingestion schema.

## [0.1.2] - 2026-05-19

### Fixed

- Relay forwarding now parses DebugBundle ingestion response bodies and treats `accepted: 0`, partial acceptance, or rejected events as setup-test failures instead of false successful relay flushes.
- The admin Status block now shows the last relay ingestion result so frontend relay tests expose accepted/rejected counts and rejection reasons.

## [0.1.1] - 2026-05-19

### Fixed

- Hid the saved project token in a password field on the settings page so it no longer renders in plain text.
- Expanded the sample-rate, frontend session sampling, frontend per-session event cap, and log-level descriptions with concrete behavior guidance.
- Corrected the admin frontend relay test event payload to match the browser event contract and report relay forwarding failures instead of showing a false success.

### Changed

- Switched top-level plugin packaging metadata to GPLv2-or-later for WordPress distribution.
- Aligned the REST browser relay route with the shared PHP relay behavior and vendored relay compliance fixtures while keeping WordPress-specific persistent limiting and spool handling.

### Added

- Reusable release assembly script, local release packaging target, and WordPress.org deployment workflow scaffolding.

## [0.1.0] - 2026-05-19

### Added

- Initial standalone WordPress plugin scaffold with backend capture, browser asset build, relay route, spool handling, settings page, and Docker-friendly CI/release workflows.
- Admin backend/frontend test-event actions for setup verification.
- Mock-ingestion WordPress smoke coverage for backend and frontend delivery.
- Admin diagnostics for bundled SDK versions, PHP compatibility, flush status, relay errors, and spool size.
- Mock-ingestion outage coverage for relay spool creation and retry flush.
