<?php

declare(strict_types=1);

namespace DebugBundleWp;

if (!defined('ABSPATH')) {
    exit;
}

final class Plugin
{
    private const CRON_HOOK = 'debugbundle_flush_relay_spool';

    private static ?self $instance = null;

    /** Server decisions only. Never expose the reference key through WordPress options or browser configuration. */
    public static function security(#[\SensitiveParameter] ?string $key = null, ?int $version = null, ?string $tenant = null): ?\DebugBundle\SecurityEvents
    {
        try {
            // Separate Composer loaders can expose the encoder alongside an older PHP facade.
            if (!class_exists(\DebugBundle\SecurityEvents::class)
                || !method_exists(\DebugBundle\DebugBundle::class, 'security')) {
                return null;
            }
            return \DebugBundle\DebugBundle::security($key, $version, $tenant);
        } catch (\Throwable) {
            return null;
        }
    }

    private static ?\Closure $loginFailure = null;

    /** @param callable(string): void $enqueue */
    public static function monitorLoginFailures(\DebugBundle\SecurityEvents $client, callable $enqueue): ?\Closure
    {
        if (self::$loginFailure !== null
            || !method_exists($client, 'frameworkDecision')
            || (method_exists($client, 'isReady') && !$client->isReady())) {
            return null;
        }
        // WordPress supplies a username and error. Register with zero accepted arguments.
        $active = true;
        $listener = static function () use (&$active, $client, $enqueue): void {
            if (!$active) {
                return;
            }
            try {
                $body = $client->frameworkDecision('sign_in_failed');
                if ($body !== null) {
                    $enqueue($body);
                }
            } catch (\Throwable) {
                // Keep queue failures out of the host authentication flow.
            }
        };
        try {
            \add_action('wp_login_failed', $listener, 10, 0);
            self::$loginFailure = $listener;
        } catch (\Throwable) {
            return null;
        }
        return static function () use (&$active, $listener): void {
            if (!$active) {
                return;
            }
            $active = false;
            self::$loginFailure = null;
            try {
                \remove_action('wp_login_failed', $listener, 10);
            } catch (\Throwable) {
                // The inactive listener cannot send further events.
            }
        };
    }

    private readonly Settings $settings;
    private readonly AdminPage $adminPage;
    private readonly BrowserAssets $browserAssets;
    private readonly BrowserRelayRoute $browserRelayRoute;
    private readonly SdkBootstrap $sdkBootstrap;

    private function __construct(private readonly string $pluginFile)
    {
        $this->settings = new Settings();
        $this->adminPage = new AdminPage($this->settings);
        $this->browserAssets = new BrowserAssets($this->settings, $pluginFile);
        $this->browserRelayRoute = new BrowserRelayRoute($this->settings, self::CRON_HOOK);
        $this->sdkBootstrap = new SdkBootstrap($this->settings);
    }

    public static function boot(string $pluginFile): void
    {
        if (self::$instance !== null) {
            return;
        }

        self::$instance = new self($pluginFile);
        self::$instance->register();
    }

    private function register(): void
    {
        \register_activation_hook($this->pluginFile, [$this, 'activate']);
        \register_deactivation_hook($this->pluginFile, [$this, 'deactivate']);
        \add_action('plugins_loaded', [$this, 'onPluginsLoaded']);
        \add_action(self::CRON_HOOK, [$this->browserRelayRoute, 'flushSpool']);
        \add_action(SdkBootstrap::CONFIG_REFRESH_HOOK, [$this->sdkBootstrap, 'refreshConfig']);
    }

    public function activate(): void
    {
        if (!Compatibility::isRuntimeSupported()) {
            \wp_die(\esc_html(Compatibility::failureMessage()));
        }

        $this->browserRelayRoute->ensureSpoolDirectory();
    }

    public function deactivate(): void
    {
        if (function_exists('wp_clear_scheduled_hook')) {
            \wp_clear_scheduled_hook(self::CRON_HOOK);
            \wp_clear_scheduled_hook(SdkBootstrap::CONFIG_REFRESH_HOOK);
        }
    }

    public function onPluginsLoaded(): void
    {
        if (!Compatibility::isRuntimeSupported()) {
            return;
        }

        $this->adminPage->register();
        $this->sdkBootstrap->register();
        $this->browserAssets->register();
        $this->browserRelayRoute->register();
    }
}
