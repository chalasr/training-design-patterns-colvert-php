<?php

namespace Colvert\Sighting;

final class Volunteer extends Reviewer
{
    public function review(Sighting $sighting): string
    {
        if (Rarity::Common === $sighting->rarity) {
            return "validée par le bénévole de garde";
        }

        return $this->next?->review($sighting) ?? 'personne ne peut la valider';
    }
}
