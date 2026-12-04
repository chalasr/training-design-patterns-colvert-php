<?php

namespace Colvert\Ringing;

final class RingingRecord
{
    private RingingState $state;
    private ?string $ring = null;

    public function __construct(
        public readonly string $bird,
    ) {
        $this->state = new Observed();
    }

    public function status(): string
    {
        return $this->state->name();
    }

    public function ring(): ?string
    {
        return $this->ring;
    }

    public function capture(): void
    {
        $this->state = $this->state->capture($this);
    }

    public function attachRing(string $ring): void
    {
        $this->state = $this->state->attachRing($this);
        $this->ring = $ring;
    }

    public function release(): void
    {
        $this->state = $this->state->release($this);
    }

    public function treat(): void
    {
        $this->state = $this->state->treat($this);
    }
}
