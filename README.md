# phpstan-no-traits

Two PHPStan rules that report a trait: each use of one, and each declaration. A trait gives a class methods and properties that the class has and doesn't declare, and can't be replaced in a test. A collaborator taken in the constructor shares the same code, and the class says that it uses it.

## Installation

```sh
composer require --dev ianflanagan1/phpstan-no-traits
```

With [phpstan/extension-installer](https://github.com/phpstan/extension-installer) the package is enabled automatically. Otherwise, include it in your `phpstan.neon`:

```neon
includes:
    - vendor/ianflanagan1/phpstan-no-traits/rules.neon
```

Requires PHP 8.3+ and PHPStan 2.4+.

## What it reports

Each trait that a class, anonymous class, enum or trait uses is reported as `noTraits.use`, a package's trait too:

```php
final class Orders
{
    use Logs;                             // reported

    public function __construct(private Log $log)   // instead
```

Each trait that is declared is reported as `noTraits.declaration`, whether or not anything uses it, since a trait that nothing may use is dead code:

```php
trait Logs                                // reported: make it a final class
{
```

## What it allows

- a class that implements an interface, and an interface that extends another
- a call to a static method, or a read of a constant, of another class
- a trait declared in a package: only the use of it is reported

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # PHP-CS-Fixer, PHPStan, PHPUnit and Infection, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with PHP-CS-Fixer, then runs PHPStan and PHPUnit. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The tests in `tests/` are built on PHPStan's `RuleTestCase`, with fixture files in `tests/data/`. The fixtures break the rule on purpose, so PHPStan and PHP-CS-Fixer skip them.

## License

MIT
