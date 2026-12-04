<?php

namespace Colvert\Ringing;

interface RingingState
{
    public function name(): string;

    public function capture(RingingRecord $record): RingingState;

    public function attachRing(RingingRecord $record): RingingState;

    public function release(RingingRecord $record): RingingState;

    public function treat(RingingRecord $record): RingingState;
}
