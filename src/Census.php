<?php

namespace Colvert;

final class Census
{
    /**
     * @param array<string, Quackable> $reserve
     *
     * @return list<string>
     */
    public static function lines(array $reserve): array
    {
        $lines = [];
        foreach ($reserve as $name => $bird) {
            $lines[] = "$name : {$bird->quack()}";
        }

        return $lines;
    }
}
