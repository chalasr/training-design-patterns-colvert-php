<?php

namespace Colvert\Sighting;

final class Ornithologist extends Reviewer
{
    public function review(Sighting $sighting): string
    {
        if (Rarity::Rare === $sighting->rarity) {
            return "validée par l'ornithologue de la réserve";
        }

        return $this->next?->review($sighting) ?? 'personne ne peut la valider';
    }
}
