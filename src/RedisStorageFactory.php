<?php

declare(strict_types=1);

namespace Rasuvaeff\Yii3IdempotencyRedis;

use Psr\Clock\ClockInterface;
use Rasuvaeff\IdempotencyRedis\IdempotencyScriptRunner;
use Rasuvaeff\IdempotencyRedis\RedisIdempotencyStorage;

/**
 * Builds the storage `config/di.php` binds, from the package params.
 *
 * @internal
 */
final readonly class RedisStorageFactory
{
    private const string DEFAULT_KEY_PREFIX = 'idempotency:';

    private const int DEFAULT_CLAIM_TTL_SECONDS = 3600;

    private function __construct() {}

    /**
     * @param array<array-key, mixed> $config the `rasuvaeff/yii3-idempotency-redis` params
     */
    public static function fromConfig(
        IdempotencyScriptRunner $runner,
        ClockInterface $clock,
        array $config,
    ): RedisIdempotencyStorage {
        /** @var mixed $keyPrefix */
        $keyPrefix = $config['keyPrefix'] ?? self::DEFAULT_KEY_PREFIX;
        /** @var mixed $claimTtlSeconds */
        $claimTtlSeconds = $config['claimTtlSeconds'] ?? self::DEFAULT_CLAIM_TTL_SECONDS;

        if (!\is_string($keyPrefix) || $keyPrefix === '') {
            throw new \InvalidArgumentException(
                'rasuvaeff/yii3-idempotency-redis: params key "keyPrefix" must be a non-empty string',
            );
        }

        if (!\is_int($claimTtlSeconds)) {
            throw new \InvalidArgumentException(
                'rasuvaeff/yii3-idempotency-redis: params key "claimTtlSeconds" must be an integer',
            );
        }

        return new RedisIdempotencyStorage(
            runner: $runner,
            clock: $clock,
            keyPrefix: $keyPrefix,
            claimTtlSeconds: $claimTtlSeconds,
        );
    }
}
