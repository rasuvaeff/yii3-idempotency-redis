<?php

declare(strict_types=1);

use Psr\Clock\ClockInterface;
use Rasuvaeff\Idempotency\IdempotencyStorage;
use Rasuvaeff\IdempotencyRedis\IdempotencyScriptRunner;
use Rasuvaeff\IdempotencyRedis\RedisIdempotencyStorage;
use Rasuvaeff\Yii3IdempotencyRedis\RedisStorageFactory;

/** @var array $params */

return [
    // Binds the backend, not the facade: exactly one of yii3-idempotency-db /
    // yii3-idempotency-redis may sit next to the core — one vendor per DI key
    // is a yiisoft/config rule, and installing both is the documented error.
    // The runner is deliberately not bound here: it belongs to the
    // application, which already owns the Redis client (see README).
    IdempotencyStorage::class => static fn (
        IdempotencyScriptRunner $runner,
        ClockInterface $clock,
    ): RedisIdempotencyStorage => RedisStorageFactory::fromConfig(
        $runner,
        $clock,
        (array) ($params['rasuvaeff/yii3-idempotency-redis'] ?? []),
    ),
];
