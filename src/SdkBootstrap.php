<?php

declare(strict_types=1);

namespace DebugBundleWp;

if (!defined('ABSPATH')) {
    exit;
}

use DebugBundle\DebugBundleSdk;

final class SdkBootstrap
{
    public const CONFIG_REFRESH_HOOK = 'debugbundle_refresh_sdk_config';

    private ?DebugBundleSdk $sdk = null;
    private readonly CachedConfigFetcher $configCache;
    private float $requestStartedAt;

    public function __construct(private readonly Settings $settings)
    {
        $this->requestStartedAt = microtime(true);
        $this->configCache = new CachedConfigFetcher();
    }

    public function register(): void
    {
        if ($this->settings->isBackendCaptureEnabled() || $this->settings->isFrontendCaptureEnabled()) {
            $this->scheduleConfigRefresh();
        }
        if (!$this->settings->isBackendCaptureEnabled()) {
            return;
        }

        try {
            $evidence = $this->settings->evidenceOptions();
            $this->sdk = new DebugBundleSdk();
            $this->sdk->init([
                'captureExceptionEvidence' => $evidence['captureExceptionEvidence'],
                'captureRecoveryObservations' => $evidence['captureRecoveryObservations'],
                'projectToken' => $this->settings->getProjectToken(),
                'endpoint' => $this->settings->getEndpoint(),
                'service' => $this->settings->getService(),
                'environment' => $this->settings->getEnvironment(),
                'sampleRate' => $this->settings->getSampleRate(),
                'logLevel' => $this->settings->getLogLevel(),
                'configFetcher' => $this->configCache,
                'redactFields' => Sanitization::REDACT_FIELDS,
                'beforeSend' => static function (array $event): mixed {
                    return function_exists('apply_filters')
                        ? \apply_filters('debugbundle_before_send', $event)
                        : $event;
                },
            ]);
            $this->sdk->refreshRemoteConfig(true);
        } catch (\Throwable $throwable) {
            $this->sdk = null;
            $this->recordBackendDiagnostic($throwable);
            return;
        }

        if (function_exists('add_action')) {
            \add_action('init', [$this, 'onInit'], 0);
            \add_action('shutdown', [$this, 'onShutdown'], 0);
        }
        // The SDK's PHP shutdown hook must run after WordPress captures the request,
        // so a fatal error during a later WordPress shutdown callback can join the batch.
        register_shutdown_function([$this, 'recordBackendFlush']);
        $this->scheduleConfigRefresh();
        try {
            if (function_exists('do_action')) \do_action('debugbundle_sdk_ready', $this->sdk);
        } catch (\Throwable) {
            // Application integrations cannot disable the already-registered capture lifecycle.
        }
    }

    public function refreshConfig(): void
    {
        if ($this->settings->isBackendCaptureEnabled() || $this->settings->isFrontendCaptureEnabled()) {
            $this->configCache->refresh($this->settings->getEndpoint(), $this->settings->getProjectToken());
            $this->scheduleConfigRefresh();
        }
    }

    private function scheduleConfigRefresh(): void
    {
        if (function_exists('wp_next_scheduled') && function_exists('wp_schedule_single_event')
            && !\wp_next_scheduled(self::CONFIG_REFRESH_HOOK)) {
            \wp_schedule_single_event(time() + 60, self::CONFIG_REFRESH_HOOK);
        }
    }

    public function onInit(): void
    {
        if ($this->sdk === null) {
            return;
        }

        try {
            $this->sdk->beginRequest($this->buildRequestPayload());
        } catch (\Throwable $throwable) {
            $this->recordBackendDiagnostic($throwable);
        }
    }

    public function onShutdown(): void
    {
        if ($this->sdk === null) {
            return;
        }

        try {
            $statusCode = http_response_code() ?: 200;
            $path = $this->requestPath();
            if ($this->shouldSkipRoutineWordPressNoise($path, $statusCode)) {
                return;
            }
            $this->attachContext();
            // Avoid building full query/header snapshots for routine 200 OK requests when no exception occurred.
            $responsePayload = $this->buildResponsePayload($statusCode);
            $requestPayload = ($statusCode >= 400 || $statusCode === 0)
                ? $this->buildRequestPayload()
                : [
                    'method' => Sanitization::requestMethod('GET'),
                    'path' => $path,
                    'query' => [],
                    'headers' => [],
                ];
            $this->sdk->captureRequest($requestPayload, $responsePayload);
        } catch (\Throwable $throwable) {
            $this->recordBackendDiagnostic($throwable);
        }
    }

    public function recordBackendFlush(): void
    {
        if ($this->sdk === null) {
            return;
        }
        try {
            // Release the PHP-FPM client connection before flushing telemetry over the network.
            if (function_exists('fastcgi_finish_request')) {
                @\fastcgi_finish_request();
            }
            if ($this->sdk->getLastEventAt() !== null) {
                Diagnostics::recordBackendFlush($this->sdk->getLastEventAt());
            }
            $this->sdk->endRequest();
        } catch (\Throwable $throwable) {
            $this->recordBackendDiagnostic($throwable);
        }
    }

    private function shouldSkipRoutineWordPressNoise(string $path, int $statusCode): bool
    {
        // Always capture server errors (5xx) and fatal failures regardless of endpoint.
        if ($statusCode >= 500 || $statusCode === 0) {
            return false;
        }
        $normalized = strtolower($path);
        $isRoutineNoisyEndpoint = str_ends_with($normalized, '/xmlrpc.php')
            || str_ends_with($normalized, '/wp-login.php')
            || str_ends_with($normalized, '/wp-cron.php');
        if (!$isRoutineNoisyEndpoint) {
            return false;
        }
        $isRoutineStatus = in_array($statusCode, [200, 403, 404, 405], true);
        if (!$isRoutineStatus) {
            return false;
        }
        if (function_exists('apply_filters')) {
            return (bool) \apply_filters('debugbundle_skip_routine_wp_noise', true);
        }
        return true;
    }

    private function attachContext(): void
    {
        if ($this->sdk === null) {
            return;
        }

        $this->sdk->setContext('wordpress', [
            'version' => function_exists('get_bloginfo') ? (string) \get_bloginfo('version') : null,
            'multisite' => function_exists('is_multisite') ? (bool) \is_multisite() : false,
            'theme' => $this->buildThemeContext(),
        ]);

        $userHash = $this->currentUserHash();
        if ($userHash !== null) {
            $this->sdk->setContext('user_id_hash', $userHash);
        }
    }

    /** @return array<string, mixed> */
    private function buildRequestPayload(): array
    {
        return [
            'method' => Sanitization::requestMethod('GET'),
            'path' => $this->requestPath(),
            'query' => $this->requestQuery(),
            'headers' => Sanitization::requestHeadersFromServer(Sanitization::serverInputArray()),
        ];
    }

    /** @return array<string, mixed> */
    private function buildResponsePayload(?int $statusCode = null): array
    {
        return [
            'status_code' => $statusCode ?? (http_response_code() ?: 200),
            'duration_ms' => (int) round((microtime(true) - $this->requestStartedAt) * 1000),
        ];
    }

    private function requestPath(): string
    {
        $requestUri = Sanitization::requestUri('/');
        $path = \wp_parse_url($requestUri, PHP_URL_PATH);
        return is_string($path) && $path !== '' ? $path : '/';
    }

    /** @return array<string, mixed> */
    private function requestQuery(): array
    {
        $query = filter_input_array(INPUT_GET, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        if (!is_array($query)) {
            return [];
        }

        $normalized = [];
        foreach ($query as $name => $value) {
            if (!is_string($name)) {
                continue;
            }

            $sanitizedName = $this->sanitizeQueryKey($name);
            if ($sanitizedName === '') {
                continue;
            }

            $normalized[$sanitizedName] = $this->sanitizeQueryValue($value);
        }

        return $normalized;
    }

    private function sanitizeQueryKey(string $key): string
    {
        if (function_exists('sanitize_key')) {
            return \sanitize_key($key);
        }

        return preg_replace('/[^a-z0-9_\-]/', '', strtolower($key)) ?? '';
    }

    /** @return string|array<string, mixed> */
    private function sanitizeQueryValue(mixed $value): string|array
    {
        if (is_array($value)) {
            $sanitized = [];
            foreach ($value as $nestedKey => $nestedValue) {
                if (!is_string($nestedKey) && !is_int($nestedKey)) {
                    continue;
                }

                $sanitizedKey = is_int($nestedKey) ? (string) $nestedKey : $this->sanitizeQueryKey($nestedKey);
                if ($sanitizedKey === '') {
                    continue;
                }

                $sanitized[$sanitizedKey] = $this->sanitizeQueryValue($nestedValue);
            }

            return $sanitized;
        }

        if (!is_scalar($value)) {
            return '';
        }

        $text = (string) $value;
        if (function_exists('wp_unslash')) {
            $text = (string) \wp_unslash($text);
        }

        if (function_exists('sanitize_text_field')) {
            return (string) \sanitize_text_field($text);
        }

        $withoutHtml = preg_replace('/<[^>]*>/', '', $text);
        return trim(is_string($withoutHtml) ? $withoutHtml : $text);
    }

    /** @return array<string, mixed>|null */
    private function buildThemeContext(): ?array
    {
        if (!function_exists('wp_get_theme')) {
            return null;
        }

        $theme = \wp_get_theme();
        if (!is_object($theme) || !method_exists($theme, 'get')) {
            return null;
        }

        return [
            'name' => (string) $theme->get('Name'),
            'stylesheet' => method_exists($theme, 'get_stylesheet') ? (string) $theme->get_stylesheet() : null,
            'version' => (string) $theme->get('Version'),
        ];
    }

    private function currentUserHash(): ?string
    {
        if (!function_exists('get_current_user_id')) {
            return null;
        }

        $userId = (int) \get_current_user_id();
        if ($userId <= 0) {
            return null;
        }

        $salt = function_exists('wp_salt') ? (string) \wp_salt('auth') : 'debugbundle-wordpress';
        return hash_hmac('sha256', (string) $userId, $salt);
    }

    private function recordBackendDiagnostic(\Throwable $throwable): void
    {
        Diagnostics::recordBackendError($throwable->getMessage());
    }
}
