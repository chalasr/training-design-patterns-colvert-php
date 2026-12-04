<?php

namespace Colvert;

final class Reserve
{
    /**
     * @return array<string, Quackable>
     */
    public static function build(): array
    {
        return [
            'Gaston, colvert' => new Mallard(),
            "Margot, sarcelle d'hiver" => new Teal(),
            'Bibi, leurre en plastique' => new RubberDuck(),
        ];
    }
}
