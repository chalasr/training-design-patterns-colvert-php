<?php

namespace Colvert\Ringing;

final class Captured extends BaseState
{
    public function name(): string
    {
        return 'capturé';
    }

    public function attachRing(RingingRecord $record): RingingState
    {
        if (null !== $record->ring()) {
            throw new RingingRefused("$record->bird : impossible de baguer, l'oiseau porte déjà la bague {$record->ring()}");
        }

        return new Ringed();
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
