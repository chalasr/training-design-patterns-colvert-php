<?php

namespace Colvert\Ringing;

final class NationalRegistry implements RingRegistry
{
    private const array BIRDS = [
        'FR-0001' => "Gaston, colvert mâle, bagué à l'étang nord le 12 mars 2025",
        'FR-0002' => "Margot, sarcelle d'hiver, baguée à l'étang nord le 3 octobre 2025",
        'FR-0003' => 'Gertrude, oie cendrée, baguée au marais le 21 novembre 2025',
    ];

    public private(set) int $requests = 0;

    public function lookup(string $ring): string
    {
        ++$this->requests;

        return self::BIRDS[$ring] ?? throw new \OutOfBoundsException("bague $ring inconnue du fichier national");
    }
}
