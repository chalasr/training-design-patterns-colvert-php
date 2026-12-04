<?php

namespace Colvert\Ringing;

abstract class BaseState implements RingingState
{
    public function capture(RingingRecord $record): RingingState
    {
        throw $this->refuse($record, 'capturer');
    }

    public function attachRing(RingingRecord $record): RingingState
    {
        throw $this->refuse($record, 'baguer');
    }

    public function release(RingingRecord $record): RingingState
    {
        throw $this->refuse($record, 'relâcher');
    }

    public function treat(RingingRecord $record): RingingState
    {
        throw $this->refuse($record, 'soigner');
    }

    protected function refuse(RingingRecord $record, string $action): RingingRefused
    {
        return new RingingRefused("$record->bird : impossible de $action, l'oiseau est {$this->name()}");
    }
}
