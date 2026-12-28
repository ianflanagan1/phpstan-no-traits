<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoTraits\Tests\data;

use IanFlanagan\PhpstanRules\NoTraits\Tests\data\vendor\acme\Macros;

trait Logs // reported: Logs
{
}

trait Times // reported: Times
{
    use Logs; // reported: Logs
}

trait Unused // reported: Unused
{
}

final class Orders
{
    use Logs; // reported: Logs
    use Macros, // reported: Macros
        Times { // reported: Times
            Times::now as private clock;
        }
}

enum Suit
{
    use Times; // reported: Times

    case Hearts;
}

final class Factory
{
    public function build(): object
    {
        return new class () {
            use Logs; // reported: Logs
        };
    }
}
