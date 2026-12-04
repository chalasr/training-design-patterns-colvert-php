<?php

namespace Colvert\Ringing;

final class CachedRingRegistry implements RingRegistry
{
    /** @var array<string, string> */
    private array $birds = [];

    public function __construct(
        private readonly RingRegistry $registry,
    ) {
    }

    public function lookup(string $ring): string
    {
        return $this->birds[$ring] ??= $this->registry->lookup($ring);
    }
}
