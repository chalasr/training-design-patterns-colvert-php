<?php

namespace Colvert;

use BirdLib\ElectronicCall;
use BirdLib\Goose;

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
            'Gertrude, oie cendrée' => new GooseAdapter(new Goose()),
            'Appeau électronique' => new ElectronicCallAdapter(new ElectronicCall(), 440),
            "Volée de l'étang nord" => new Flock(new Mallard(), new Mallard(), new Teal()),
            'Volée de passage' => new Flock(
                new GooseAdapter(new Goose()),
                new GooseAdapter(new Goose()),
                new Flock(new Mallard(), new Teal()),
            ),
        ];
    }
}
