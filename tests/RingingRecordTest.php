<?php

namespace Colvert\Tests;

use Colvert\Ringing\RingingRecord;
use Colvert\Ringing\RingingRefused;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

final class RingingRecordTest extends TestCase
{
    public function testANewRecordStartsObserved(): void
    {
        $this->assertSame('observé', (new RingingRecord('Gaston'))->status());
    }

    public function testACapturedBirdCanBeRinged(): void
    {
        $record = new RingingRecord('Gaston');

        $record->capture();
        $record->attachRing('FR-0001');

        $this->assertSame('bagué', $record->status());
        $this->assertSame('FR-0001', $record->ring());
    }

    public function testARingedBirdCanBeReleased(): void
    {
        $record = $this->ringed('Gaston', 'FR-0001');

        $record->release();

        $this->assertSame('relâché', $record->status());
    }

    public function testACapturedBirdCanBeReleasedWithoutARing(): void
    {
        $record = new RingingRecord('Gaston');
        $record->capture();

        $record->release();

        $this->assertSame('relâché', $record->status());
        $this->assertNull($record->ring());
    }

    public function testAReleasedBirdCanBeCapturedAgainAndKeepsItsRing(): void
    {
        $record = $this->ringed('Gaston', 'FR-0001');
        $record->release();

        $record->capture();

        $this->assertSame('capturé', $record->status());
        $this->assertSame('FR-0001', $record->ring());
    }

    public function testABirdIsNeverRingedTwice(): void
    {
        $record = $this->ringed('Gaston', 'FR-0001');
        $record->release();
        $record->capture();

        $this->expectException(RingingRefused::class);
        $this->expectExceptionMessage("Gaston : impossible de baguer, l'oiseau porte déjà la bague FR-0001");

        $record->attachRing('FR-0002');
    }

    public function testAnObservedBirdCannotBeRinged(): void
    {
        $this->expectException(RingingRefused::class);
        $this->expectExceptionMessage("Gaston : impossible de baguer, l'oiseau est observé");

        (new RingingRecord('Gaston'))->attachRing('FR-0001');
    }

    public function testAnObservedBirdCannotBeReleased(): void
    {
        $this->expectException(RingingRefused::class);
        $this->expectExceptionMessage("Gaston : impossible de relâcher, l'oiseau est observé");

        (new RingingRecord('Gaston'))->release();
    }

    public function testARingedBirdCannotBeCapturedAgain(): void
    {
        $record = $this->ringed('Gaston', 'FR-0001');

        $this->expectException(RingingRefused::class);
        $this->expectExceptionMessage("Gaston : impossible de capturer, l'oiseau est bagué");

        $record->capture();
    }

    public function testAReleasedBirdCannotBeReleasedAgain(): void
    {
        $record = $this->ringed('Gaston', 'FR-0001');
        $record->release();

        $this->expectException(RingingRefused::class);
        $this->expectExceptionMessage("Gaston : impossible de relâcher, l'oiseau est relâché");

        $record->release();
    }

    #[Group('tp11')]
    public function testTheRecordDelegatesToItsStateInsteadOfTestingIt(): void
    {
        $source = file_get_contents(dirname(__DIR__).'/src/Ringing/RingingRecord.php');

        $this->assertDoesNotMatchRegularExpression('/\b(if|match|switch)\s*\(/', $source);
    }

    #[Group('tp11')]
    public function testACapturedBirdCanBeTakenIntoCare(): void
    {
        $record = new RingingRecord('Gaston');
        $record->capture();

        $record->treat();

        $this->assertSame('en soins', $record->status());
    }

    #[Group('tp11')]
    public function testARingedBirdCanBeTakenIntoCare(): void
    {
        $record = $this->ringed('Gaston', 'FR-0001');

        $record->treat();

        $this->assertSame('en soins', $record->status());
    }

    #[Group('tp11')]
    public function testABirdInCareIsReleasedOnceHealed(): void
    {
        $record = $this->ringed('Gaston', 'FR-0001');
        $record->treat();

        $record->release();

        $this->assertSame('relâché', $record->status());
    }

    #[Group('tp11')]
    public function testABirdInCareCannotBeRinged(): void
    {
        $record = new RingingRecord('Gaston');
        $record->capture();
        $record->treat();

        $this->expectException(RingingRefused::class);
        $this->expectExceptionMessage("Gaston : impossible de baguer, l'oiseau est en soins");

        $record->attachRing('FR-0001');
    }

    #[Group('tp11')]
    public function testAnObservedBirdCannotBeTakenIntoCare(): void
    {
        $this->expectException(RingingRefused::class);
        $this->expectExceptionMessage("Gaston : impossible de soigner, l'oiseau est observé");

        (new RingingRecord('Gaston'))->treat();
    }

    private function ringed(string $bird, string $ring): RingingRecord
    {
        $record = new RingingRecord($bird);
        $record->capture();
        $record->attachRing($ring);

        return $record;
    }
}
