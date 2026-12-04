<?php

namespace Colvert\Tests;

use Colvert\Census;
use Colvert\Reserve;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

final class ReserveTest extends TestCase
{
    public function testTheReserveStartsWithItsThreeDucks(): void
    {
        $this->assertSame([
            'Gaston, colvert : Coin-coin',
            "Margot, sarcelle d'hiver : Krik-krik",
            'Bibi, leurre en plastique : Pouic',
        ], array_slice(Census::lines(Reserve::build()), 0, 3));
    }

    #[Group('tp8')]
    public function testTheGooseAndTheElectronicCallJoinTheReserve(): void
    {
        $this->assertSame([
            'Gertrude, oie cendrée : Honk',
            'Appeau électronique : Coin-coin électronique (440 Hz)',
        ], array_slice(Census::lines(Reserve::build()), 3, 2));
    }

    #[Group('tp10')]
    public function testTwoFlocksJoinTheReserve(): void
    {
        $this->assertSame([
            "Volée de l'étang nord : Coin-coin, Coin-coin, Krik-krik",
            'Volée de passage : Honk, Honk, Coin-coin, Krik-krik',
        ], array_slice(Census::lines(Reserve::build()), 5, 2));
    }
}
