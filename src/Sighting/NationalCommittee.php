<?php

namespace Colvert\Sighting;

final class NationalCommittee extends Reviewer
{
    public function review(Sighting $sighting): string
    {
        return "validée par le comité national d'homologation";
    }
}
