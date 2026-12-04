<?php

namespace Colvert;

final class Report
{
    /**
     * @param array<string, Quackable> $reserve
     */
    public static function render(array $reserve): string
    {
        $text = "Recensement de la réserve de Colvert\n";
        foreach (Census::lines($reserve) as $line) {
            $text .= "  $line\n";
        }

        return $text;
    }
}
