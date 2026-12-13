<?php

declare(strict_types=1);

namespace DebugBundle;

// PHPStan only. Older supported SDK locks omit this optional type. The current SDK takes precedence.
if (!class_exists(SecurityEvents::class)) {
    final class SecurityEvents
    {
        public function isReady(): bool { return false; }
        public function signInFailed(?string $accountRef = null): ?string { return null; }
        public function accessDenied(string $actorRef, string $action): ?string { return null; }
        public function credentialRevokedUse(string $credentialRef): ?string { return null; }
        public function frameworkDecision(string $action): ?string { return null; }
    }
}
