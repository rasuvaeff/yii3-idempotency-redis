# AGENTS.md — yii3-idempotency-redis

Guidance for AI agents working on this package. Read before changing code.

## What this is

The Yii3 config-plugin wiring for `rasuvaeff/idempotency-redis`:
`config/di.php`, `config/params.php` and one internal class,
`RedisStorageFactory`, which builds the storage from the params. Since 2.0 the
storage, the Lua scripts and the script runners live in
`rasuvaeff/idempotency-redis` (`Rasuvaeff\IdempotencyRedis`); this package has
no public PHP API.

Namespace: `Rasuvaeff\Yii3IdempotencyRedis` (internal only).

## Golden rules

1. **Verification is mandatory.** Never claim "done" without a fresh green
   `composer build`. "Should work" does not count.
2. **No suppressions.** No `@psalm-suppress`, no baseline. Fix the root cause.
3. **Bind only `IdempotencyStorage`.** The middleware wiring
   (`rasuvaeff/yii3-idempotency`) never binds it, and exactly one of
   `-db` / `-redis` may be installed. `IdempotencyScriptRunner` stays unbound:
   the application owns the Redis client.
4. **Preserve the contract.** The contract of this package is the params key
   `rasuvaeff/yii3-idempotency-redis` with `keyPrefix` and `claimTtlSeconds`.
   Update README **and `README.ru.md`** + tests with any change to them.

## Commands

No PHP/Composer on the host — run in Docker via the `composer:2` image.

```bash
docker run --rm -v "$PWD":/app -w /app composer:2 composer build
docker run --rm -v "$PWD":/app -w /app composer:2 composer cs:fix
docker run --rm -v "$PWD":/app -w /app composer:2 composer psalm
docker run --rm -v "$PWD":/app -w /app composer:2 composer test
docker run --rm -v "$PWD":/app -w /app composer:2 composer release-check
```

Or with Make:

```bash
make build
make cs-fix
make psalm
make test
make test-coverage
make mutation
make release-check
```

`make test-coverage` and `make mutation` bootstrap `pcov` inside the
`composer:2` container because the base image has no coverage driver.

## Invariants & gotchas

- `config/di.php` and `config/params.php` are covered by neither cs, psalm nor
  mutation testing. Logic belongs in `RedisStorageFactory`;
  `tests/Integration/ConfigWiringTest.php` loads `config/di.php` for real.
- Params are validated, not cast: `keyPrefix` a non-empty string,
  `claimTtlSeconds` an integer. A silent cast would turn a typo into a
  different key space or a different deadline.
- No Redis is needed to test this package: the Lua scripts are exercised in
  `rasuvaeff/idempotency-redis`.
- Family check, whenever `config/` or a constraint between the family members
  changes: `bin/config-merge-harness yii3-idempotency yii3-idempotency-redis`
  from the monorepo root.
- Code: `declare(strict_types=1)`, `final readonly class`, `#[\Override]`,
  explicit types.
- `examples/` is part of the public contract: keep scripts runnable and update
  `examples/README.md` when example usage changes.
- **CI steps live in [`rasuvaeff/ci`](https://github.com/rasuvaeff/ci).** The
  workflows here keep the jobs, their names and the PHP matrix, and call
  `rasuvaeff/ci/<action>@v1`. Fix a step there, not here. Job names are
  required checks and `release.yml` looks them up: do not rename them. Any
  other `uses:` must reference a 40-char commit SHA with a `# vN` comment.
  Verify with `zizmor --persona=auditor .github/`.

## When you finish

- Update `README.md` **and `README.ru.md`** (and `examples/` if usage changed);
  update `CHANGELOG.md` when releasing.
- Re-run `composer build`; if the change affects the params or the release
  process, also run `make release-check`. Paste the output.
