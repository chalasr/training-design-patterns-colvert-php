<?php

namespace Colvert;

/**
 * @implements \IteratorAggregate<int, Quackable>
 */
final class Flock implements Quackable, \IteratorAggregate
{
    /** @var list<Quackable> */
    private array $birds;

    public function __construct(Quackable ...$birds)
    {
        $this->birds = array_values($birds);
    }

    public function add(Quackable $bird): void
    {
        $this->birds[] = $bird;
    }

    public function quack(): string
    {
        return implode(', ', array_map(fn (Quackable $bird) => $bird->quack(), $this->birds));
    }

    public function getIterator(): \Iterator
    {
        yield from $this->birds;
    }
}
