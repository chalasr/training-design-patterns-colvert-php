<?php

namespace Colvert;

final class Report
{
    /**
     * @param array<string, Quackable> $reserve
     */
    public static function render(array $reserve): string
    {
        $counted = array_map(fn (Quackable $bird) => new QuackCounter($bird), $reserve);

        $text = "Recensement de la réserve de Colvert\n";
        foreach (Census::lines($counted) as $line) {
            $text .= "  $line\n";
        }
        $quacks = array_sum(array_map(fn (QuackCounter $counter) => $counter->quacks, $counted));

        return $text."Cris comptés : $quacks\n";
    }
}
