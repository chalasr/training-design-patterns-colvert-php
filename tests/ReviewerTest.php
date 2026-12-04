<?php

namespace Colvert\Tests;

use Colvert\Sighting\NationalCommittee;
use Colvert\Sighting\Ornithologist;
use Colvert\Sighting\Rarity;
use Colvert\Sighting\Sighting;
use Colvert\Sighting\Volunteer;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[Group('tp12')]
final class ReviewerTest extends TestCase
{
    public function testTheVolunteerValidatesACommonSighting(): void
    {
        $this->assertSame('validée par le bénévole de garde', (new Volunteer())->review(new Sighting('Colvert', Rarity::Common)));
    }

    public function testTheOrnithologistValidatesARareSighting(): void
    {
        $this->assertSame("validée par l'ornithologue de la réserve", (new Ornithologist())->review(new Sighting('Sarcelle marbrée', Rarity::Rare)));
    }

    public function testTheNationalCommitteeValidatesAVeryRareSighting(): void
    {
        $this->assertSame("validée par le comité national d'homologation", (new NationalCommittee())->review(new Sighting('Érismature à tête blanche', Rarity::VeryRare)));
    }

    public function testAReviewerPassesWhatItCannotValidateToTheNextOne(): void
    {
        $volunteer = new Volunteer();
        $volunteer->then(new Ornithologist());

        $this->assertSame("validée par l'ornithologue de la réserve", $volunteer->review(new Sighting('Sarcelle marbrée', Rarity::Rare)));
    }

    public function testEachSightingStopsAtTheFirstReviewerWhoCanValidateIt(): void
    {
        $chain = new Volunteer();
        $chain->then(new Ornithologist())->then(new NationalCommittee());

        $this->assertSame([
            'validée par le bénévole de garde',
            "validée par l'ornithologue de la réserve",
            "validée par le comité national d'homologation",
        ], [
            $chain->review(new Sighting('Colvert', Rarity::Common)),
            $chain->review(new Sighting('Sarcelle marbrée', Rarity::Rare)),
            $chain->review(new Sighting('Érismature à tête blanche', Rarity::VeryRare)),
        ]);
    }

    public function testALoneVolunteerValidatesNothingElse(): void
    {
        $this->assertSame('personne ne peut la valider', (new Volunteer())->review(new Sighting('Sarcelle marbrée', Rarity::Rare)));
    }

    public function testASightingCanFallOffTheEndOfTheChain(): void
    {
        $chain = new Volunteer();
        $chain->then(new Ornithologist());

        $this->assertSame('personne ne peut la valider', $chain->review(new Sighting('Érismature à tête blanche', Rarity::VeryRare)));
    }
}
