<?php

namespace App\Console\Commands\Aoc\Y2025\D03;

use App\AocAbstract;

class Handle extends AocAbstract
{
    public function handle()
    {
        $input = $this->getFileContents();
        $isSecond = $this->isSecond();

        $arr = array_map(
            static fn($str) => str_split($str, 1),
            explode("\n", $input),
        );

        $joltage = array_reduce(
            $arr,
            fn($carry, $item) => $carry + $this->calculateJoltage($item),
            0,
        );

        $this->info('The total joltage: ' . $joltage);
    }

    private function calculateJoltage(array $digits): int
    {
        return $this->reduceJoltage('', $digits, $this->isSecond() ? 12 : 2);
    }

    private function reduceJoltage(string $largestJolt, array $digits, int $depth): int
    {
        if ($depth === 0) {
            return $largestJolt;
        }

        $max = count($digits) - $depth;
        $largestDigit = 0;
        $largestDigitKey = 0;

        for ($i = 0; $i <= $max; $i++) {
            if ($digits[$i] > $largestDigit) {
                $largestDigit = $digits[$i];
                $largestDigitKey = $i;
            }
        }

        for ($i = 0; $i <= $largestDigitKey; $i++) {
            array_shift($digits);
        }

        return $this->reduceJoltage($largestJolt . $largestDigit, $digits, $depth - 1);
    }
}
