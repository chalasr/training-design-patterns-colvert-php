<?php

namespace Colvert\Ringing;

final class Ringed extends BaseState
{
    public function name(): string
    {
        return 'bagué';
    }

    public function release(RingingRecord $record): RingingState
    {
        return new Released();
    }

    public function treat(RingingRecord $record): RingingState
    {
        return new InCare();
    }
}
