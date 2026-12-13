<?php

declare(strict_types=1);

namespace DebugBundleWp\Tests;

use PHPUnit\Framework\TestCase;

final class SecurityTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\RunInSeparateProcess]
    #[\PHPUnit\Framework\Attributes\PreserveGlobalState(false)]
    public function testOlderPhpFacadeLoadedByAnotherPlugin(): void
    {
        // A newer Composer loader can provide the encoder even though the old facade is already loaded.
        class_alias(self::class, \DebugBundle\DebugBundle::class);
        self::assertNull(\DebugBundleWp\Plugin::security(str_repeat('2', 64), 1, 'acme'));
    }

    public function testServerDecisions(): void
    {
        $client = \DebugBundleWp\Plugin::security(str_repeat('2', 64), 1, 'acme');
        if (!class_exists(\DebugBundle\SecurityEvents::class)) {
            self::assertNull($client);
            return;
        }
        self::assertNotNull($client);
        $bodies = [];
        $enqueue = static function (string $body) use (&$bodies): void {
            $bodies[] = $body;
            throw new \RuntimeException('queue unavailable');
        };
        $stop = \DebugBundleWp\Plugin::monitorLoginFailures($client, $enqueue);
        self::assertNotNull($stop);
        self::assertNull(\DebugBundleWp\Plugin::monitorLoginFailures($client, $enqueue));
        \do_action('wp_login_failed', 'sensitive@example.org', new \RuntimeException('do not capture'));
        $stop();
        self::assertEmpty($GLOBALS['debugbundle_wp_test_actions']['wp_login_failed'][10]);
        \do_action('wp_login_failed', 'user');
        self::assertCount(1, $bodies);
        self::assertStringContainsString('sign_in_failed', $bodies[0]);
        self::assertStringNotContainsString('sensitive', $bodies[0]);
        $body = $client->signInFailed('opaque-7');
        self::assertStringContainsString('384daec88bf9ab16f35e05ca7b50954529d67e194db4d0cf6458c12c045a0da5', (string) $body);
        self::assertStringNotContainsString('opaque-7', (string) $body);
        self::assertStringNotContainsString('account_ref', (string) $client->signInFailed());
        self::assertNull($client->accessDenied('actor', 'other'));
        self::assertNotNull($client->accessDenied('actor', 'data_export'));
        self::assertNotNull($client->credentialRevokedUse('id'));
        self::assertNull($client->signInFailed('person@example.org'));

        $invalid = \DebugBundleWp\Plugin::security('bad', 1, 'acme');
        if ($invalid !== null && method_exists($invalid, 'isReady')) {
            self::assertNull(\DebugBundleWp\Plugin::monitorLoginFailures($invalid, $enqueue));
        }
        $frameworkOnly = \DebugBundleWp\Plugin::security();
        if ($frameworkOnly !== null && method_exists($frameworkOnly, 'isReady')) {
            $stopFramework = \DebugBundleWp\Plugin::monitorLoginFailures($frameworkOnly, $enqueue);
            self::assertNotNull($stopFramework);
            $stopFramework();
        }
    }
}
