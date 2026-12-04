<?php

namespace Colvert\Tests;

use BirdLib\ElectronicCall;
use BirdLib\Goose;
use Colvert\ElectronicCallAdapter;
use Colvert\Flock;
use Colvert\GooseAdapter;
use Colvert\Mallard;
use Colvert\QuackCounter;
use Colvert\Quackable;
use Colvert\RubberDuck;
use Colvert\Teal;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[Group('tp10')]
final class FlockTest extends TestCase
{
    public function testAFlockQuacksWithTheCriesOfAllItsMembers(): void
    {
        $this->assertSame('Coin-coin, Krik-krik', (new Flock(new Mallard(), new Teal()))->quack());
    }

    public function testAFlockIsAQuackable(): void
    {
        $this->assertInstanceOf(Quackable::class, new Flock());
    }

    public function testAnEmptyFlockIsSilent(): void
    {
        $this->assertSame('', (new Flock())->quack());
    }

    public function testABirdCanJoinAFlock(): void
    {
        $pond = new Flock(new Mallard());

        $pond->add(new RubberDuck());

        $this->assertSame('Coin-coin, Pouic', $pond->quack());
    }

    public function testAFlockCanContainAnotherFlock(): void
    {
        $family = new Flock(new Mallard(), new Mallard());

        $this->assertSame('Coin-coin, Coin-coin, Krik-krik', (new Flock($family, new Teal()))->quack());
    }

    public function testAFlockMixesAdaptedAndCountedBirds(): void
    {
        $gaston = new QuackCounter(new Mallard());
        $mixed = new Flock($gaston, new GooseAdapter(new Goose()), new ElectronicCallAdapter(new ElectronicCall(), 440));

        $this->assertSame('Coin-coin, Honk, Coin-coin électronique (440 Hz)', $mixed->quack());
        $this->assertSame(1, $gaston->quacks);
    }

    public function testIteratingOverAFlockGivesItsMembers(): void
    {
        $gaston = new Mallard();
        $margot = new Teal();

        $this->assertSame([$gaston, $margot], iterator_to_array(new Flock($gaston, $margot), false));
    }

    public function testAFlockNeverAsksWhatItsMembersAre(): void
    {
        $source = file_get_contents(dirname(__DIR__).'/src/Flock.php');

        $this->assertDoesNotMatchRegularExpression('/instanceof|get_class|::class/', $source);
    }
}
