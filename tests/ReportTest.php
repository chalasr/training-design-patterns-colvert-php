<?php

namespace Colvert\Tests;

use Colvert\Mallard;
use Colvert\Report;
use Colvert\Teal;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

final class ReportTest extends TestCase
{
    public function testTheReportListsEachBirdOfTheReserve(): void
    {
        $report = Report::render(['Gaston, colvert' => new Mallard(), "Margot, sarcelle d'hiver" => new Teal()]);

        $this->assertStringStartsWith(
            "Recensement de la réserve de Colvert\n  Gaston, colvert : Coin-coin\n  Margot, sarcelle d'hiver : Krik-krik\n",
            $report,
        );
    }

    #[Group('tp9')]
    public function testTheReportEndsWithTheNumberOfCriesCounted(): void
    {
        $report = Report::render(['Gaston, colvert' => new Mallard(), "Margot, sarcelle d'hiver" => new Teal()]);

        $this->assertStringEndsWith("Cris comptés : 2\n", $report);
    }
}
