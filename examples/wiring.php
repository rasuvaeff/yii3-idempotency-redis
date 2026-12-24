<?php

declare(strict_types=1);

use Psr\Clock\ClockInterface;
use Rasuvaeff\Idempotency\IdempotencyStorage;
use Rasuvaeff\IdempotencyRedis\IdempotencyScriptRunner;

require dirname(__DIR__) . '/vendor/autoload.php';

// What the Yii3 container does with this package: load `config/di.php` with
// the merged params and call the definition with the application's runner.
$params = ['rasuvaeff/yii3-idempotency-redis' => ['keyPrefix' => 'payments:idem:', 'claimTtlSeconds' => 600]];
$definitions = require dirname(__DIR__) . '/config/di.php';

// The application binds the runner over its own client:
//   new PredisScriptRunner($predis) or new PhpRedisScriptRunner($redis).
// A stand-in keeps this script runnable without a server.
$runner = new class implements IdempotencyScriptRunner {
    public function run(string $script, array $keys, array $args): mixed
    {
        return 0;
    }
};
$clock = new class implements ClockInterface {
    public function now(): DateTimeImmutable
    {
        return new DateTimeImmutable();
    }
};

$storage = $definitions[IdempotencyStorage::class]($runner, $clock);

echo 'bound keys: ', implode(', ', array_keys($definitions)), "\n";
echo 'storage: ', $storage::class, "\n";
