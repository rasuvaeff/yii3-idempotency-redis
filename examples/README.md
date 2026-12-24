# Examples

| Script | Shows | Needs server? |
|---|---|---|
| `wiring.php` | Loading the package `config/di.php` with application params and building the storage over a runner | No (no command runs) |

```bash
docker run --rm -v "$PWD":/app -w /app composer:2 composer install
docker run --rm -v "$PWD":/app -w /app composer:2 php examples/wiring.php
```
