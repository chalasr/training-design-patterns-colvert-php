<?php

namespace Colvert\Tests;

use Colvert\Census;
use Colvert\Mallard;
use Colvert\RubberDuck;
use Colvert\Teal;
use PHPUnit\Framework\TestCase;

/**
 * Le filet de sécurité : ce fichier ne change à aucune étape.
 */
final class CensusJourneyTest extends TestCase
{
    public function testEachBirdAnswersTheCensusWithItsCry(): void
    {
        $reserve = [
            'Gaston, colvert' => new Mallard(),
            "Margot, sarcelle d'hiver" => new Teal(),
            'Bibi, leurre en plastique' => new RubberDuck(),
        ];

        $this->assertSame([
            'Gaston, colvert : Coin-coin',
            "Margot, sarcelle d'hiver : Krik-krik",
            'Bibi, leurre en plastique : Pouic',
        ], Census::lines($reserve));
    }

    public function testAnEmptyReserveGivesAnEmptyCensus(): void
    {
        $this->assertSame([], Census::lines([]));
    }
}
