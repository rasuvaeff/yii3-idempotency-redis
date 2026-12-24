<?php

declare(strict_types=1);

namespace Rasuvaeff\Yii3IdempotencyRedis\Tests;

use Psr\Clock\ClockInterface;
use Rasuvaeff\Idempotency\IdempotencyFingerprint;
use Rasuvaeff\Idempotency\IdempotencyKey;
use Rasuvaeff\IdempotencyRedis\IdempotencyScriptRunner;
use Rasuvaeff\Understudy\Arg;
use Rasuvaeff\Understudy\Understudy;
use Rasuvaeff\Yii3IdempotencyRedis\RedisStorageFactory;
use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Data\DataProvider;
use Testo\Test;

use function Rasuvaeff\Understudy\when;

#[Test]
#[Covers(RedisStorageFactory::class)]
final class RedisStorageFactoryTest
{
    public function usesThePackageDefaultsWhenParamsAreAbsent(): void
    {
        Assert::same($this->claimCall([]), ['idempotency:key-1', '3600']);
    }

    public function passesThePrefixAndTheClaimTtlThrough(): void
    {
        Assert::same(
            $this->claimCall(['keyPrefix' => 'payments:idem:', 'claimTtlSeconds' => 60]),
            ['payments:idem:key-1', '60'],
        );
    }

    #[DataProvider('invalidProvider')]
    public function rejectsAValueOfTheWrongType(array $config, string $message): void
    {
        try {
            RedisStorageFactory::fromConfig($this->runner(), $this->clock(), $config);
            Assert::fail('Expected InvalidArgumentException');
        } catch (\InvalidArgumentException $exception) {
            Assert::same($exception->getMessage(), $message);
        }
    }

    /** @return iterable<string, array{array<string, mixed>, string}> */
    public static function invalidProvider(): iterable
    {
        yield 'prefix is a number' => [
            ['keyPrefix' => 5],
            'rasuvaeff/yii3-idempotency-redis: params key "keyPrefix" must be a non-empty string',
        ];
        yield 'ttl is a string' => [
            ['claimTtlSeconds' => '60'],
            'rasuvaeff/yii3-idempotency-redis: params key "claimTtlSeconds" must be an integer',
        ];
        yield 'prefix is empty' => [
            ['keyPrefix' => ''],
            'rasuvaeff/yii3-idempotency-redis: params key "keyPrefix" must be a non-empty string',
        ];
        yield 'blank prefix reaches the storage' => [['keyPrefix' => '  '], 'keyPrefix must not be empty'];
        yield 'zero ttl reaches the storage' => [['claimTtlSeconds' => 0], 'Claim TTL seconds must be greater than 0'];
    }

    /**
     * The hash key and the claim TTL the storage sends to Redis on a claim.
     *
     * @param array<string, mixed> $config
     *
     * @return array{string, string}
     */
    private function claimCall(array $config): array
    {
        $runner = $this->runner();
        $storage = RedisStorageFactory::fromConfig($runner, $this->clock(), $config);
        $storage->claim(new IdempotencyKey('key-1'), new IdempotencyFingerprint('hash'));

        $call = Understudy::calls(fn() => $runner->run(Arg::any(), Arg::any(), Arg::any()))[0];

        return [$call->args[1][0], $call->args[2][3]];
    }

    private function runner(): IdempotencyScriptRunner
    {
        $runner = Understudy::for(IdempotencyScriptRunner::class);
        when(fn() => $runner->run(Arg::any(), Arg::any(), Arg::any()))->returns(1);

        return $runner;
    }

    private function clock(): ClockInterface
    {
        return new class implements ClockInterface {
            #[\Override]
            public function now(): \DateTimeImmutable
            {
                return new \DateTimeImmutable('2026-10-26 12:00:00');
            }
        };
    }
}
