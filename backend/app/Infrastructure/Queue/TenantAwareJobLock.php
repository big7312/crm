<?php

namespace App\Infrastructure\Queue;

use App\Support\Tenant\TenantContext;
use Closure;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;

class TenantAwareJobLock
{
    public function __construct(
        private readonly TenantContext $tenantContext,
    ) {}

    /**
     * @template TReturn
     *
     * @param  Closure(): TReturn  $callback
     * @return TReturn
     *
     * @throws LockTimeoutException
     */
    public function block(string $purpose, string $idempotencyKey, Closure $callback, int $ttlSeconds = 300): mixed
    {
        return Cache::lock(
            $this->key($purpose, $idempotencyKey),
            $ttlSeconds,
        )->block(0, $callback);
    }

    public function key(string $purpose, string $idempotencyKey): string
    {
        return implode(':', [
            'tenant',
            $this->tenantContext->tenantId(),
            'job',
            $purpose,
            $idempotencyKey,
        ]);
    }
}
