<?php

namespace Colvert;

final class RubberDuck implements Quackable
{
    public function quack(): string
    {
        return 'Pouic';
    }
}
