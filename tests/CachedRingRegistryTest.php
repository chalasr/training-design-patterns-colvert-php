<?php

namespace Colvert\Tests;

use Colvert\Ringing\CachedRingRegistry;
use Colvert\Ringing\NationalRegistry;
use Colvert\Ringing\RingRegistry;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[Group('tp-proxy')]
final class CachedRingRegistryTest extends TestCase
{
    public function testTheAnswerIsTheOneOfTheNationalRegistry(): void
    {
        $registry = new CachedRingRegistry(new NationalRegistry());

        $this->assertSame("Gaston, colvert mâle, bagué à l'étang nord le 12 mars 2025", $registry->lookup('FR-0001'));
    }

    public function testACachedRegistryIsARingRegistry(): void
    {
        $this->assertInstanceOf(RingRegistry::class, new CachedRingRegistry(new NationalRegistry()));
    }

    public function testTheSameRingIsRequestedOnlyOnce(): void
    {
        $national = new NationalRegistry();
        $registry = new CachedRingRegistry($national);

        $registry->lookup('FR-0001');
        $registry->lookup('FR-0001');
        $registry->lookup('FR-0001');

        $this->assertSame(1, $national->requests);
    }

    public function testEachNewRingIsRequested(): void
    {
        $national = new NationalRegistry();
        $registry = new CachedRingRegistry($national);

        $registry->lookup('FR-0001');
        $registry->lookup('FR-0002');
        $registry->lookup('FR-0001');

        $this->assertSame(2, $national->requests);
        $this->assertSame("Margot, sarcelle d'hiver, baguée à l'étang nord le 3 octobre 2025", $registry->lookup('FR-0002'));
    }

    public function testAnyRingRegistryCanBeCached(): void
    {
        $registry = new CachedRingRegistry(new class implements RingRegistry {
            public function lookup(string $ring): string
            {
                return "fiche $ring";
            }
        });

        $this->assertSame('fiche FR-9999', $registry->lookup('FR-9999'));
    }
}
