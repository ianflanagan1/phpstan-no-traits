<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoTraits\Tests\data;

use IanFlanagan\PhpstanRules\NoTraits\Tests\data\vendor\acme\Macros;

interface Clock
{
    public function now(): int;
}

interface Timer extends Clock
{
}

final class FixedClock implements Timer
{
    public function __construct(private int $time)
    {
    }

    public function now(): int
    {
        return $this->time;
    }
}

final class Meeting
{
    public function __construct(private Clock $clock)
    {
    }

    /**
     * @return callable(): int
     */
    public function start(): callable
    {
        $clock = $this->clock;

        return function () use ($clock): int {
            return $clock->now();
        };
    }

    public function macros(): string
    {
        return Macros::class;
    }
}

enum Colour
{
    case Red;
}
