<?php

namespace Colvert\Ringing;

final class RingingRecord
{
    private string $status = 'observé';
    private ?string $ring = null;

    public function __construct(
        public readonly string $bird,
    ) {
    }

    public function status(): string
    {
        return $this->status;
    }

    public function ring(): ?string
    {
        return $this->ring;
    }

    public function capture(): void
    {
        if ('observé' === $this->status) {
            $this->status = 'capturé';
        } elseif ('capturé' === $this->status) {
            throw new RingingRefused("$this->bird : impossible de capturer, l'oiseau est capturé");
        } elseif ('bagué' === $this->status) {
            throw new RingingRefused("$this->bird : impossible de capturer, l'oiseau est bagué");
        } elseif ('relâché' === $this->status) {
            $this->status = 'capturé';
        }
    }

    public function attachRing(string $ring): void
    {
        if ('observé' === $this->status) {
            throw new RingingRefused("$this->bird : impossible de baguer, l'oiseau est observé");
        } elseif ('capturé' === $this->status) {
            if (null !== $this->ring) {
                throw new RingingRefused("$this->bird : impossible de baguer, l'oiseau porte déjà la bague $this->ring");
            }
            $this->ring = $ring;
            $this->status = 'bagué';
        } elseif ('bagué' === $this->status) {
            throw new RingingRefused("$this->bird : impossible de baguer, l'oiseau est bagué");
        } elseif ('relâché' === $this->status) {
            throw new RingingRefused("$this->bird : impossible de baguer, l'oiseau est relâché");
        }
    }

    public function release(): void
    {
        if ('observé' === $this->status) {
            throw new RingingRefused("$this->bird : impossible de relâcher, l'oiseau est observé");
        } elseif ('capturé' === $this->status) {
            $this->status = 'relâché';
        } elseif ('bagué' === $this->status) {
            $this->status = 'relâché';
        } elseif ('relâché' === $this->status) {
            throw new RingingRefused("$this->bird : impossible de relâcher, l'oiseau est relâché");
        }
    }
}
