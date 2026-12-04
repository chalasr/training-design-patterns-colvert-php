<?php

namespace Colvert\Ringing;

final class Observed extends BaseState
{
    public function name(): string
    {
        return 'observé';
    }

    public function capture(RingingRecord $record): RingingState
    {
        return new Captured();
    }
}
