<?php

namespace Colvert\Ringing;

final class InCare extends BaseState
{
    public function name(): string
    {
        return 'en soins';
    }

    public function release(RingingRecord $record): RingingState
    {
        return new Released();
    }
}
