# Changelog

## 2.1.0 — 2026-12-25

- Needs `rasuvaeff/idempotency` ^1.0, `rasuvaeff/idempotency-redis` ^0.2 and `rasuvaeff/yii3-idempotency` ^3.1. The `params` key and the binding are unchanged. See UPGRADE.md of `rasuvaeff/yii3-idempotency` for what changed in the middleware.

## 2.0.0 — 2026-12-24

- **Breaking: the storage moved to `rasuvaeff/idempotency-redis`.** `RedisIdempotencyStorage`, `IdempotencyScriptRunner`, both script runners and `UnexpectedRedisReplyException` now live in the framework-agnostic `rasuvaeff/idempotency-redis` under `Rasuvaeff\IdempotencyRedis` (was `Rasuvaeff\Yii3IdempotencyRedis`). This package keeps the Yii3 config-plugin wiring and requires the new one together with `rasuvaeff/yii3-idempotency` ^3.0. Replace the namespace where you bind the runner; there are no class aliases. The params key, the hash layout and the Lua scripts are unchanged: claims and records written before the upgrade are honoured after it. See `UPGRADE.md`.
- **Changed:** `keyPrefix` must be a non-empty string and `claimTtlSeconds` an integer. A value of another type used to be cast; it now throws `InvalidArgumentException` when the container builds the storage.
- **Changed (in the storage):** a handler that outlives `claimTtlSeconds` and loses its key to a duplicate request is answered `409 Conflict` instead of its own response.

## 1.0.1 — 2026-11-22

- **Changed:** dev tooling: `vimeo/psalm` floor raised `^7.0` → `^7.15`: psalm 7.15 introduced the `WeakHash` check and its issueHandlers schema entry, and the Redis `EVALSHA` script digests need a scoped suppression that older psalm versions cannot parse.
- **Changed:** PHP 8.6 is supported: the `php` constraint is widened to
  `8.3 - 8.6` (#4). CI runs PHP 8.6 as a regular matrix entry; the
  backward-compatibility job runs on PHP 8.5.
- **Fixed:** psalm 7.15's WeakHash security check flags the `sha1()` digests
  the Redis `EVALSHA` protocol mandates; the check is now suppressed for the
  two Redis script runners in `psalm.xml` (#4). The digest never covers user
  data — Redis matches loaded scripts by SHA1, so there is no stronger
  algorithm to switch to.

## 1.0.0 — 2026-10-26

- Initial release: `RedisIdempotencyStorage` over Redis/Valkey for
  `rasuvaeff/yii3-idempotency` — atomic Lua claim/store/release, a random
  ownership token fencing zombie handlers, server-side key TTL as the only
  expiry mechanism (no GC), both core capabilities
  (`ClaimedFingerprintProvider`, `ClaimedDeadlineProvider`) implemented.
  Client-agnostic via `IdempotencyScriptRunner` (`PhpRedisScriptRunner` for
  `ext-redis`, `PredisScriptRunner` for `predis/predis`).
