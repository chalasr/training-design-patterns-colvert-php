<?php

namespace Colvert\Sighting;

abstract class Reviewer
{
    protected ?Reviewer $next = null;

    public function then(Reviewer $next): Reviewer
    {
        $this->next = $next;

        return $next;
    }

    abstract public function review(Sighting $sighting): string;
}
