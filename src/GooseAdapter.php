<?php

namespace Colvert;

use BirdLib\Goose;

final class GooseAdapter implements Quackable
{
    public function __construct(
        private readonly Goose $goose,
    ) {
    }

    public function quack(): string
    {
        return $this->goose->honk();
    }
}
