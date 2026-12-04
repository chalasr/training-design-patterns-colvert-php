<?php

namespace Colvert\Ringing;

interface RingRegistry
{
    public function lookup(string $ring): string;
}
