<?php

namespace Colvert\Tests;

use BirdLib\ElectronicCall;
use Colvert\ElectronicCallAdapter;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[Group('tp8')]
final class ElectronicCallAdapterTest extends TestCase
{
    public function testAnAdaptedCallEmitsAtTheFrequencyGivenToTheAdapter(): void
    {
        $this->assertSame(
            'Coin-coin électronique (440 Hz)',
            (new ElectronicCallAdapter(new ElectronicCall(), 440))->quack(),
        );
    }

    public function testEachAdapterKeepsItsOwnFrequency(): void
    {
        $low = new ElectronicCallAdapter(new ElectronicCall(), 300);
        $high = new ElectronicCallAdapter(new ElectronicCall(), 1200);

        $this->assertSame(
            ['Coin-coin électronique (300 Hz)', 'Coin-coin électronique (1200 Hz)'],
            [$low->quack(), $high->quack()],
        );
    }
}
