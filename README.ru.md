# rasuvaeff/yii3-idempotency-redis

[![Stable Version](https://img.shields.io/packagist/v/rasuvaeff/yii3-idempotency-redis.svg?label=stable)](https://packagist.org/packages/rasuvaeff/yii3-idempotency-redis)
[![Total Downloads](https://img.shields.io/packagist/dt/rasuvaeff/yii3-idempotency-redis.svg)](https://packagist.org/packages/rasuvaeff/yii3-idempotency-redis)
[![Build](https://img.shields.io/github/actions/workflow/status/rasuvaeff/yii3-idempotency-redis/build.yml?branch=master)](https://github.com/rasuvaeff/yii3-idempotency-redis/actions)
[![Static analysis](https://img.shields.io/badge/psalm-level-1-blue)](https://psalm.dev)
[![Coverage](https://img.shields.io/badge/coverage-100%25-brightgreen)](https://github.com/rasuvaeff/yii3-idempotency-redis)
[![PHP](https://img.shields.io/packagist/dependency-v/rasuvaeff/yii3-idempotency-redis/php)](https://packagist.org/packages/rasuvaeff/yii3-idempotency-redis)
[![License](https://img.shields.io/packagist/l/rasuvaeff/yii3-idempotency-redis.svg)](https://github.com/rasuvaeff/yii3-idempotency-redis/blob/master/LICENSE.md)
[English version](README.md)

Подключение [`rasuvaeff/idempotency-redis`](https://github.com/rasuvaeff/idempotency-redis) через config-plugin Yii3: биндит хранилище идемпотентности на Redis/Valkey из `params`, рядом с подключением middleware из [`rasuvaeff/yii3-idempotency`](https://github.com/rasuvaeff/yii3-idempotency). Само хранилище и исполнители скриптов живут в `rasuvaeff/idempotency-redis` (пространство имён `Rasuvaeff\IdempotencyRedis`).

> Using an AI coding assistant? [llms.txt](llms.txt) contains a compact API reference you can feed to the LLM.

## Требования

- PHP 8.3 – 8.6
- `rasuvaeff/yii3-idempotency` ^3.1
- `rasuvaeff/idempotency-redis` ^0.2
- Клиент Redis в приложении: `ext-redis` или `predis/predis`

## Установка

```bash
composer require rasuvaeff/yii3-idempotency-redis
```

## Использование

Забиндите исполнитель поверх клиента Redis вашего приложения; хранилище
биндит пакет:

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

С `ext-redis`:

```php
use Rasuvaeff\IdempotencyRedis\Redis\PhpRedisScriptRunner;

IdempotencyScriptRunner::class => static fn (\Redis $redis): IdempotencyScriptRunner
    => new PhpRedisScriptRunner($redis),
```

Исполнитель принадлежит приложению: у него уже есть клиент, настройки
соединения и отказоустойчивость. Пакет его не биндит.

### Конфигурация

```php
// config/params.php
'rasuvaeff/yii3-idempotency-redis' => [
    'keyPrefix' => 'idempotency:',
    'claimTtlSeconds' => 3600,
],
```

| Параметр | По умолчанию | Значение |
|---|---|---|
| `keyPrefix` | `idempotency:` | Пространство имён hash: несколько приложений могут делить один Redis. Непустая строка |
| `claimTtlSeconds` | `3600` | Срок незавершённого захвата, целое число. Обработчик обязан завершиться с запасом — после срока ключ освобождается, параллельный дубликат может выполнить эффект второй раз, а опоздавший обработчик получает 409 |

Рядом с подключением middleware может стоять ровно один бэкенд — этот пакет
или `rasuvaeff/yii3-idempotency-db`. Установка обоих валит `yiisoft/config`
на дублирующемся ключе `IdempotencyStorage`, и это задуманная ошибка.

## Безопасность

Redis не должен вытеснять или терять эти ключи: см.
[эксплуатационные заметки `rasuvaeff/idempotency-redis`](https://github.com/rasuvaeff/idempotency-redis#security--operations)
(`maxmemory-policy noeviction`, AOF, смысл `claimTtlSeconds`).

## Примеры

В [examples/](examples/) лежит исполняемый скрипт.

## Разработка

```bash
make install
make build
make cs-fix
make test
make test-coverage
make mutation
make release-check
```

`make test-coverage` и `make mutation` поднимают `pcov` внутри контейнера
`composer:2`: в базовом образе нет драйвера покрытия.

## Лицензия

BSD-3-Clause. См. [LICENSE.md](LICENSE.md).
