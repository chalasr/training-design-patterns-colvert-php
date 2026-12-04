<?php

namespace Colvert;

final class QuackCounter implements Quackable
{
    public private(set) int $quacks = 0;

    public function __construct(
        private readonly Quackable $bird,
    ) {
    }

    public function quack(): string
    {
        ++$this->quacks;

        return $this->bird->quack();
    }
}
