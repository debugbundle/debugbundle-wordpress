# DebugBundle WordPress Plugin

Version 2.6.0 bundles PHP SDK 2.4.4 and Browser SDK 3.8.1. It ships a minified, tree-shaken deferred browser bundle, 1.5s bounded synchronous relay forwarding, and routine non-5xx WordPress endpoint noise filtering while retaining unload-safe analytics sessions, first-touch attribution, bot filtering, failed sign-in reporting, and security credential redaction.

WordPress plugin for DebugBundle.

Version 2.1.0 evidence is documented in [MIGRATION-2.1.md](MIGRATION-2.1.md), including explicit recovery, capability negotiation and compatible spool retries.

![CI](https://img.shields.io/github/actions/workflow/status/debugbundle/debugbundle-wordpress/ci.yml?branch=main&label=ci)
![Version](https://img.shields.io/badge/version-2.6.0-blue)
![License](https://img.shields.io/badge/license-GPL--2.0--or--later-blue)

Use this plugin to capture backend PHP/WordPress incidents and user-facing browser incidents from a WordPress site. Browser events are sent through a same-origin WordPress REST relay so the DebugBundle project token stays server-side.

Automatic PHP error capture respects `@` and the current `error_reporting()` severity mask. Ordinary enabled errors, explicit capture and fatal shutdown handling remain available.

Version 2.1.0 bundles PHP SDK 2.1.0 and Browser SDK 3.2.0 for bounded structured
evidence, passive resource diagnostics and explicit recovery. Existing capture,
settings and relay/spool interfaces remain compatible. See [the migration notes](MIGRATION-2.1.md)
for activation and runtime limits.

## Installation

<a id="requirements"></a>

<a id="install"></a>

- WordPress 6.5 or newer (WordPress 7.2 compatibility tested against 7.2-RC3)
- PHP 8.2 or newer

1. Install **DebugBundle** from the [WordPress.org plugin directory](https://wordpress.org/plugins/debugbundle/).

Manual ZIP installs are available from the [`debugbundle-wordpress` GitHub releases](https://github.com/debugbundle/debugbundle-wordpress/releases) page when a host or deployment process cannot install from WordPress.org.

## Initialize

Activate the plugin, then open **Settings -> DebugBundle**, save your project token, environment and service, and enable the capture paths you need. The plugin initializes its bundled PHP and browser SDKs; no application `init()` call is required.

## Integrations

### What It Captures

- Backend PHP errors, exceptions, shutdown failures, request context, logs, runtime facts, and probes through `debugbundle/sdk-php`
- Frontend exceptions, breadcrumbs, first-party request failures, device context, and probes through `@debugbundle/sdk-browser`
- Browser events through the WordPress REST relay at `/wp-json/debugbundle/v1/browser`
- Delivery diagnostics, last flush status, and relay spool size in the settings screen

The first release focuses on public-site capture. It does not capture `wp-admin` traffic by default.

## First-event verification

Use the backend and frontend test-event buttons in **Settings -> DebugBundle** from an administrator session. Confirm both service identities in received events or incidents in DebugBundle. Saving settings or an empty relay spool is not a delivery receipt; check the delivery diagnostics and inspect the matching incident.

## Configuration

<a id="settings"></a>

| Setting | Default | Purpose |
| --- | --- | --- |
| Project token | none | Server-side write-only DebugBundle project token. |
| Environment | WordPress environment type or `production` | Runtime environment shown on incidents and bundles. |
| Service | site host with `-wordpress` suffix | Service name for backend capture. Browser service uses the same value with `-browser`. |
| Ingestion endpoint | `https://api.debugbundle.com/v1/events` | Hosted or self-hosted DebugBundle ingestion endpoint. |
| Enable plugin | enabled | Master capture toggle. |
| Enable backend capture | enabled | Capture PHP/WordPress backend events. |
| Enable frontend capture | enabled | Capture browser events. |
| Capture browser console warnings/errors | disabled | Include frontend console breadcrumbs. |
| Load browser SDK in document head | enabled for new installs | Load the browser SDK earlier for page-load and early-script failures. Upgraded installs keep footer loading until this setting is explicitly changed. |
| Sample rate | `1.0` | Backend event sampling rate. |
| Browser session sample rate | `1.0` | Fraction of browser sessions with frontend capture enabled. |
| Browser max events per session | `100` | Limit non-exception browser events per session. |
| Log level | `warning` | Minimum backend log severity. |
| Delete settings on uninstall | disabled | Remove saved settings when the plugin is uninstalled. |

The plugin can also read the project token from `wp-config.php`:

```php
define('DEBUGBUNDLE_PROJECT_TOKEN', 'dbundle_proj_xxxxxxxxxxxx');
```

Version 2.0 reads remote capture policy from a local cache on visitor requests. WP-Cron refreshes it using the project token; the cache is scoped by endpoint and token hash, and an unavailable cache falls back to the minimal capture policy. WP-Cron must run for remote policy changes to arrive.

## External Service Behavior

- The plugin does not send incident data until an administrator saves a project token or defines `DEBUGBUNDLE_PROJECT_TOKEN`.
- Browser JavaScript is bundled into the plugin and served locally from WordPress.
- New installs load the browser SDK in the document head by default. Upgraded installs that predate this setting continue to load it in the footer until an administrator explicitly changes the option.
- Browser incidents are posted to the same-origin REST route first, then forwarded server-side to DebugBundle.
- A bounded relay spool retries delivery after transient ingestion failures.
- DebugBundle service terms: <https://debugbundle.com/terms>
- DebugBundle privacy policy: <https://debugbundle.com/privacy>

## Privacy Notes

- The project token is stored server-side and is never exposed to browser JavaScript.
- Captured data is operational incident and request telemetry used for debugging.
- Site owners should review their DebugBundle configuration and privacy disclosures before enabling production capture.

### Privacy protection and upgrade preparation

Version 1.5.0 protects PHP and browser relay events before forwarding and before writing retry files. It moves the retry spool from public uploads into a private temporary directory with restrictive file permissions and ships the protected PHP 1.5 and Browser 2.0 SDK lines. An installed older plugin remains on its previous capture behavior until upgraded.

WordPress 2.0 keeps one-plugin installation. Backend capture never sends when a batch fills. At request end it selects one small best-effort PHP SDK batch, prioritizing exceptions, and may occupy a PHP worker briefly or lose unsent events during an outage. Visitor requests load cached capture policy locally; WP-Cron refreshes remote policy separately, so WP-Cron must run for policy changes to arrive. Installed 1.5 sites retain their existing behavior until upgraded.

See [the 2.0 migration guide](MIGRATION-2.0.md) for upgrade checks and the request-end delivery limit.

An upgrade does not erase old retry files automatically at install time. Activation and scheduled flushes sanitize and move at most 25 old files per run. Before returning an upgraded site to public traffic, an operator should restrict HTTP access to the old `wp-content/uploads/debugbundle-spool/` path at the web server (including nginx, where `.htaccess` has no effect), keep PHP's temporary directory outside the document root, and repeatedly invoke the plugin's flush hook until no `*.events.json` files remain in the old uploads directory. Verify the new private spool contains no synthetic credential canary, then restore traffic. If a file cannot be removed, keep the old uploads path blocked and investigate it without printing its contents. Already-sent data, backups, and old AI conversations require separate retention and credential-response decisions.

The release gate pins the published PHP and browser packages, rebuilds the locally served browser asset, and exercises backend capture, browser relay, outage/retry, and old-spool migration with synthetic canaries. An installed ZIP check remains the final acceptance for the packaged plugin.

## Local Development

Install PHP dependencies:

```bash
composer install
```

Build browser assets:

```bash
corepack enable
pnpm install
pnpm build
```

Run validation:

```bash
composer test
composer typecheck
make smoke-wordpress
```

`make smoke-wordpress` boots WordPress, MariaDB, and a mock DebugBundle ingestion service in Docker. It activates the plugin, verifies disabled relay behavior, sends backend and frontend test events, proves server-side token forwarding, simulates an ingestion outage, and validates relay spool recovery.

The local smoke uses the published PHP SDK version pinned in `composer.lock`. CI may additionally set `DEBUGBUNDLE_PHP_SDK_CHECKOUT` to exercise a coordinated PHP SDK checkout before that dependency is published.

To test an exact WordPress release candidate without waiting for an official
Docker tag, set `WORDPRESS_SMOKE_DOWNLOAD_CORE=1`. Core is downloaded into the
disposable volume and its exact version is verified before plugin activation:

```bash
WORDPRESS_SMOKE_DOWNLOAD_CORE=1 WORDPRESS_SMOKE_VERSION=7.2-RC3 \
  WORDPRESS_SMOKE_PLUGIN_CHECK=1 make smoke-wordpress
```

Plugin Check is optional and runs its default static WP-CLI checks after the
installed-plugin smoke. Its version and report remain under `.smoke/`; warnings
need review even when the command succeeds. This does not run Plugin Check's
separate runtime checks or any AI review.

For PHP 8.6, also set `WORDPRESS_SMOKE_IMAGE=wordpress:php8.6-apache` and
`WORDPRESS_SMOKE_CLI_IMAGE=wordpress:cli-php8.6`. After `make verify-docker`
installs locked development dependencies, run the unit and static-analysis suite
on that runtime with `make verify-runtime-docker PHP_RUNTIME_IMAGE=wordpress:cli-php8.6`.
To qualify an existing release ZIP, place it and its matching checksum in `.dist/`
and set `DEBUGBUNDLE_USE_ASSEMBLED_ARTIFACT=1 VERSION=2.6.0`; no source overlay is
permitted in that mode. See [the compatibility record](https://github.com/debugbundle/debugbundle-wordpress/blob/main/WORDPRESS-7.2-COMPATIBILITY.md).

For local evidence qualification, first qualify the exact ZIP, then run
`make evidence-performance WP_VERSION=7.1.1 PHP_VERSION=8.5`. It reuses that exact
checksum-verified ZIP in a disposable WordPress installation. The wrapper creates
the SDK and applies its real settings, filters, cached capability proof and request
lifecycle. Only the transport is replaced for timing; no external ingestion occurs.
Twenty native two-node errors and recovery calls are compared with evidence off/on
and empty/full queues, after one warm-up and across three measured repetitions.
Caller time and PHP live/peak allocation are reported separately from request-end
flush time, retained wire bytes and pending diagnostic ownership. Live/peak values
are not cumulative allocation counts. The harness requires all twelve output rows,
explicit success and preserved original errors; five-minute failure-window metadata
may remain after queued observations are released. This proves staged local behavior,
not final registry locks, publication or installation on an existing site.

## Packaging

Build a local release ZIP:

```bash
make release-artifact VERSION=1.5.0
```

This writes `.dist/debugbundle-wordpress-<version>.zip` and a matching SHA-256 checksum. The packaged plugin directory inside the archive remains `debugbundle/` for WordPress compatibility.

Regenerate WordPress.org assets with:

```bash
make wordpress-org-assets
```

## Release Automation

- `.github/workflows/release.yml` runs tests, builds the browser asset, assembles the ZIP, and attaches it to a GitHub release.
- `.github/workflows/deploy-wordpress-org.yml` publishes the built plugin to WordPress.org SVN after a GitHub release is published or via manual dispatch.
- `.github/workflows/update-wordpress-compatibility.yml` is a manual readme-only
  publication for the qualified WordPress 7.2 update. It checks the existing stable
  tag and previous tested version, changes only the compatibility line in trunk
  and tag 2.2.0, and verifies both published readmes. It succeeds without a commit
  if both already show 7.2. It does not rebuild the plugin or create a release.

Required WordPress.org workflow setup:

- GitHub Actions secret `WORDPRESS_ORG_USERNAME`
- GitHub Actions secret `WORDPRESS_ORG_PASSWORD`
- GitHub Actions variable `WORDPRESS_PLUGIN_SLUG`

## Documentation

- WordPress.org plugin directory: <https://wordpress.org/plugins/debugbundle/>
- WordPress plugin docs: <https://debugbundle.com/docs/integrations/wordpress>
- SDK overview: <https://debugbundle.com/docs/sdks>
- Browser relay: <https://debugbundle.com/docs/sdks/browser-relay>
- Repository: <https://github.com/debugbundle/debugbundle-wordpress>

## Security

Report vulnerabilities through GitHub private vulnerability reporting for the plugin repository once it is public. If the repository is not yet public, use the main DebugBundle security reporting process.

## License

GPL-2.0-or-later. See `LICENSE`.

## Probe checkpoint guidance

Application instrumentation supplies probe labels and bounded data. Deploy a new
checkpoint before activating it. Remote activation affects future matching calls
when policy permits; it does not inject code or recover unretained measurements.
Built-in runtime/error/device collectors keep their documented SDK settings.

Use fixed labels and allowlisted technical states: `media.preview.checkpoint`
(stage/input kind/attempt), `auth.session.checkpoint` (observed session presence
and result), `job.dependency.checkpoint` (named dependency/attempt/result), or
`cache.preview.checkpoint` (hit/miss/coarse age bucket). Omit customer identifiers,
tokens/cookies, cache keys, URLs and raw payloads. HTTP 200 or attempt completion
alone does not establish semantic recovery.

Empty probe data means no matching retained observation for the selected sample
window. It does not confirm activation delivery to every SDK or execution of a
label. Check the deployed SDK/wrapper version, instrumentation, scope, expiry,
policy, sampling and delivery receipts. See the [probe recipes](https://debugbundle.com/docs/probes#bounded-checkpoint-recipes).


<a id="unreleased-acceptance-credential-privacy"></a>

### Acceptance-credential privacy

The SDK scrubs standalone `dbundle_invite_`,
`dbundle_org_invite_` and `dbundle_org_transfer_` acceptance secrets before
SDK-owned retention or transmission. See the [shared qualification record](https://github.com/debugbundle/debugbundle/blob/main/spec/business-credential-redaction.md).
Existing installations receive this protection when upgraded to a version that includes it.

### Hook size limits (staged correction)

The PHP and Browser SDK candidates preserve owner hook replacements when optional
exception evidence exceeds 32 KiB. The staged ZIP verifies both paths, including
privacy after hooks. Delivering this correction requires new PHP/Browser SDK
releases followed by a plugin release with those versions bundled. Installed
WordPress sites are not changed by preparing or publishing that plugin.

### Internal SDK diagnostics

Internal plugin diagnostics stay in the existing local admin status transients, with the same seven-day TTL. They apply mandatory sanitisation and the native capture WordPress/WooCommerce nonce fields before a 500-byte UTF-8 limit; detail over 4 KiB is withheld. Existing diagnostics from earlier versions receive the same read protection without rewriting stored data. Failed reads return an empty status. Failed or recursive diagnostic storage is best effort and cannot escape an SDK error handler. The plugin adds no separate maintainer-reporting request. Its PHP request-end delivery exception and normal configured ingestion/configuration/relay behaviour remain as documented.

## Server security decisions

[Application Security](https://debugbundle.com/docs/application-security/) checks eligible request events automatically and routes qualifying medium, high, and critical findings through your existing project alert rules. This requires no new SDK call or source secret. To add backend decisions, check that your installed SDK provides the security helper below and create a server source under **Project → Security**. For identity-free framework decisions or anonymous failed sign-ins only, call `DebugBundleWp\Plugin::security()` with no arguments.

Use `frameworkDecision(action)` on the server security helper for a final `sign_in_failed`, `access_denied`, `account_locked` or `csrf_rejected` decision without an identity. Report each decision once. Do not infer identity or lockouts from an HTTP status.

Register `$stop = DebugBundleWp\Plugin::monitorLoginFailures($client, $enqueue)` once on the server after loading the matching PHP SDK. This binds `wp_login_failed` with zero accepted arguments. Your nonblocking enqueue callback receives only a JSON body. When registration succeeds, call `$stop()` to detach. An unavailable or duplicate binding returns `null`. Never put source credentials in WordPress options or browser configuration.

Create a server encoder with `DebugBundleWp\Plugin::security(referenceKeyHex, version, tenant)`. Use an independent random 32-byte key encoded as lowercase hex, a positive integer version and a tenant namespace. Its methods `signInFailed(accountRef)`, `accessDenied(actorRef, action)` and `credentialRevokedUse(credentialRef)` return a single-event JSON request body for a trusted background queue. Skip an absent or empty result. The encoder performs no network I/O. Have your worker POST the unchanged body to the HTTPS API path `/v1/security/events` with the separate source bearer secret from **Project → Security**. Check every indexed receipt, including on HTTP 202. Preserve the body and event ID on a bounded retry. The factory returns null when the bundled PHP SDK lacks this feature. Never put secrets in WordPress options or browser configuration.

Use only opaque internal record IDs after an authoritative backend decision. Supported privileged actions are `data_export`, `role_change` and `api_key_create`. Never pass a credential, submitted username, email or IP address. A revoked credential must already have been recognised by the verifier. Instrument each decision once.
