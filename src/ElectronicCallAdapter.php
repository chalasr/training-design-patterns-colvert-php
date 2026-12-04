<?php

namespace Colvert;

use BirdLib\ElectronicCall;

final class ElectronicCallAdapter implements Quackable
{
    public function __construct(
        private readonly ElectronicCall $call,
        private readonly int $frequency,
    ) {
    }

    public function quack(): string
    {
        return $this->call->emit($this->frequency);
    }
}
