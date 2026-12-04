<?php

namespace BirdLib;

final class ElectronicCall
{
    public function emit(int $frequency): string
    {
        return "Coin-coin électronique ($frequency Hz)";
    }
}
