<?php

namespace Colvert\Sighting;

final readonly class Sighting
{
    public function __construct(
        public string $species,
        public Rarity $rarity,
    ) {
    }
}
