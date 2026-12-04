<?php

namespace Colvert\Tests;

use BirdLib\Goose;
use Colvert\GooseAdapter;
use Colvert\Mallard;
use Colvert\QuackCounter;
use Colvert\Quackable;
use Colvert\Teal;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[Group('tp9')]
final class QuackCounterTest extends TestCase
{
    public function testTheCryGoesThroughUnchanged(): void
    {
        $this->assertSame('Coin-coin', (new QuackCounter(new Mallard()))->quack());
    }

    public function testACounterIsAQuackable(): void
    {
        $this->assertInstanceOf(Quackable::class, new QuackCounter(new Mallard()));
    }

    public function testANewCounterHasCountedNothing(): void
    {
        $this->assertSame(0, (new QuackCounter(new Mallard()))->quacks);
    }

    public function testEachCryIsCounted(): void
    {
        $counter = new QuackCounter(new Teal());

        $counter->quack();
        $counter->quack();
        $counter->quack();

        $this->assertSame(3, $counter->quacks);
    }

    public function testEachCounterCountsTheCriesOfItsOwnBird(): void
    {
        $gaston = new QuackCounter(new Mallard());
        $margot = new QuackCounter(new Teal());

        $gaston->quack();
        $gaston->quack();
        $margot->quack();

        $this->assertSame([2, 1], [$gaston->quacks, $margot->quacks]);
    }

    public function testAnAdaptedGooseCanBeCounted(): void
    {
        $counter = new QuackCounter(new GooseAdapter(new Goose()));

        $this->assertSame('Honk', $counter->quack());
        $this->assertSame(1, $counter->quacks);
    }

    public function testACounterCanWrapAnotherCounter(): void
    {
        $inner = new QuackCounter(new Mallard());
        $outer = new QuackCounter($inner);

        $outer->quack();

        $this->assertSame([1, 1], [$outer->quacks, $inner->quacks]);
    }
}
