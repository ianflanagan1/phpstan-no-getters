# phpstan-no-getters

A PHPStan rule that reports a getter: a method that takes nothing and only returns one of its object's properties. Since a property can be `readonly`, or `private(set)` from PHP 8.4, reading it directly can't change it, and the getter is a second way to do the same thing.

## Installation

```sh
composer require --dev ianflanagan1/phpstan-no-getters
```

With [phpstan/extension-installer](https://github.com/phpstan/extension-installer) the package is enabled automatically. Otherwise, include it in your `phpstan.neon`:

```neon
includes:
    - vendor/ianflanagan1/phpstan-no-getters/rules.neon
```

Requires PHP 8.3+ and PHPStan 2.4+.

## What it reports

An instance method with no parameters whose whole body is `return $this->property;`, whatever it is called. The identifier is `noGetters.getter`, and the tip depends on the property:

| Property | Tip |
|---|---|
| Public | Take the method off, and read the property where it is called |
| Readonly, not public | Make it public |
| Neither | Make it `public readonly`, or `public private(set)` where the class changes it |

```php
final readonly class Order
{
    public function __construct(private int $id, private array $lines) {}

    public function id(): int           // reported
    {
        return $this->id;
    }

    public function size(): int         // allowed: it works something out
    {
        return count($this->lines);
    }
}
```

A method that a parent class or an interface declares is allowed, since callers may know the object only by that type. `__toString()` is one, by `Stringable`.

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # PHP-CS-Fixer, PHPStan and PHPUnit, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with PHP-CS-Fixer, then runs PHPStan and PHPUnit. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The test in `tests/` is built on PHPStan's `RuleTestCase`, with fixture files in `tests/data/`. The fixtures break the rule on purpose, so PHPStan and PHP-CS-Fixer skip them.

## License

MIT
