<?php

namespace Colvert\Tests;

use BirdLib\Goose;
use Colvert\Census;
use Colvert\GooseAdapter;
use Colvert\Quackable;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[Group('tp8')]
final class GooseAdapterTest extends TestCase
{
    public function testAnAdaptedGooseQuacksByHonking(): void
    {
        $this->assertSame('Honk', (new GooseAdapter(new Goose()))->quack());
    }

    public function testAnAdaptedGooseAnswersTheCensus(): void
    {
        $reserve = ['Gertrude, oie cendrée' => new GooseAdapter(new Goose())];

        $this->assertSame(['Gertrude, oie cendrée : Honk'], Census::lines($reserve));
    }

    public function testTheAdapterOnlyOffersTheDuckInterface(): void
    {
        $adapter = new GooseAdapter(new Goose());

        $this->assertInstanceOf(Quackable::class, $adapter);
        $this->assertFalse(is_callable([$adapter, 'honk']));
    }
}
