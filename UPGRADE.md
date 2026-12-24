# Upgrade to 2.0

The storage moved to the framework-agnostic package `rasuvaeff/idempotency-redis`.
This package now holds only the Yii3 configuration.

1. Raise the family in one update: `rasuvaeff/yii3-idempotency` `^3.0` and
   `rasuvaeff/yii3-idempotency-redis` `^2.0`.
2. Replace the namespaces. There are no class aliases.

   | Before | After |
   |---|---|
   | `Rasuvaeff\Yii3IdempotencyRedis\*` | `Rasuvaeff\IdempotencyRedis\*` |
   | `Rasuvaeff\Yii3Idempotency\*` | `Rasuvaeff\Idempotency\*` |

   In a typical application this touches the file that binds
   `IdempotencyScriptRunner` and the middleware list.
3. Check the params: `keyPrefix` must be a non-empty string, `claimTtlSeconds`
   an integer (not a numeric string).

No data migration: the hash layout, the Lua scripts and the key prefix are the
same, and a rolling deploy may run both versions against one Redis.
