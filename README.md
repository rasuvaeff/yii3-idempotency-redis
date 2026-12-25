# rasuvaeff/yii3-idempotency-redis

[![Stable Version](https://img.shields.io/packagist/v/rasuvaeff/yii3-idempotency-redis.svg?label=stable)](https://packagist.org/packages/rasuvaeff/yii3-idempotency-redis)
[![Total Downloads](https://img.shields.io/packagist/dt/rasuvaeff/yii3-idempotency-redis.svg)](https://packagist.org/packages/rasuvaeff/yii3-idempotency-redis)
[![Build](https://img.shields.io/github/actions/workflow/status/rasuvaeff/yii3-idempotency-redis/build.yml?branch=master)](https://github.com/rasuvaeff/yii3-idempotency-redis/actions)
[![Static analysis](https://img.shields.io/badge/psalm-level-1-blue)](https://psalm.dev)
[![Coverage](https://img.shields.io/badge/coverage-100%25-brightgreen)](https://github.com/rasuvaeff/yii3-idempotency-redis)
[![PHP](https://img.shields.io/packagist/dependency-v/rasuvaeff/yii3-idempotency-redis/php)](https://packagist.org/packages/rasuvaeff/yii3-idempotency-redis)
[![License](https://img.shields.io/packagist/l/rasuvaeff/yii3-idempotency-redis.svg)](https://github.com/rasuvaeff/yii3-idempotency-redis/blob/master/LICENSE.md)
[Русская версия](README.ru.md)

Yii3 config-plugin wiring for [`rasuvaeff/idempotency-redis`](https://github.com/rasuvaeff/idempotency-redis): binds the Redis/Valkey idempotency storage from `params`, next to the middleware wiring of [`rasuvaeff/yii3-idempotency`](https://github.com/rasuvaeff/yii3-idempotency). The storage itself and its script runners live in `rasuvaeff/idempotency-redis` (namespace `Rasuvaeff\IdempotencyRedis`).

> Using an AI coding assistant? [llms.txt](llms.txt) contains a compact API reference you can feed to the LLM.

## Requirements

- PHP 8.3 – 8.6
- `rasuvaeff/yii3-idempotency` ^3.1
- `rasuvaeff/idempotency-redis` ^0.2
- A Redis client in the application: `ext-redis` or `predis/predis`

## Installation

```bash
composer require rasuvaeff/yii3-idempotency-redis
```

## Usage

Bind the runner over your application's own Redis client; the package binds
the storage:

```php
// config/common/di/idempotency-redis.php
use Predis\ClientInterface;
use Rasuvaeff\IdempotencyRedis\IdempotencyScriptRunner;
use Rasuvaeff\IdempotencyRedis\Redis\PredisScriptRunner;

return [
    IdempotencyScriptRunner::class => static fn (ClientInterface $client): IdempotencyScriptRunner
        => new PredisScriptRunner($client),
];
```

With `ext-redis` instead:

```php
use Rasuvaeff\IdempotencyRedis\Redis\PhpRedisScriptRunner;

IdempotencyScriptRunner::class => static fn (\Redis $redis): IdempotencyScriptRunner
    => new PhpRedisScriptRunner($redis),
```

The runner belongs to the application: it already owns the client, its
connection settings and its failover. The package never binds it.

### Configuration

```php
// config/params.php
'rasuvaeff/yii3-idempotency-redis' => [
    'keyPrefix' => 'idempotency:',
    'claimTtlSeconds' => 3600,
],
```

| Param | Default | Meaning |
|---|---|---|
| `keyPrefix` | `idempotency:` | Namespaces the hashes, so several applications can share one Redis. A non-empty string |
| `claimTtlSeconds` | `3600` | Deadline for an in-flight claim, an integer. A handler must finish well within it — past it the key frees, a concurrent duplicate may run the effect a second time, and the late handler is answered 409 |

Exactly one backend may sit next to the middleware wiring — this package or
`rasuvaeff/yii3-idempotency-db`. Installing both makes `yiisoft/config` fail
on the duplicate `IdempotencyStorage` key, which is the designed error.

## Security

Redis must not evict or lose these keys: see the
[operations notes of `rasuvaeff/idempotency-redis`](https://github.com/rasuvaeff/idempotency-redis#security--operations)
(`maxmemory-policy noeviction`, AOF persistence, the meaning of `claimTtlSeconds`).

## Examples

See [examples/](examples/) for a runnable script.

## Development

```bash
make install
make build
make cs-fix
make test
make test-coverage
make mutation
make release-check
```

`make test-coverage` and `make mutation` bootstrap `pcov` inside the
`composer:2` container because the base image has no coverage driver.

## License

BSD-3-Clause. See [LICENSE.md](LICENSE.md).
