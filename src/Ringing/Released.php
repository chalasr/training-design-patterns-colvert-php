<?php

namespace Colvert\Ringing;

final class Released extends BaseState
{
    public function name(): string
    {
        return 'relâché';
    }

    public function capture(RingingRecord $record): RingingState
    {
        return new Captured();
    }
}
