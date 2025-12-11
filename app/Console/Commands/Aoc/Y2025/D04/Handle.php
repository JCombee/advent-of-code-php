<?php

namespace App\Console\Commands\Aoc\Y2025\D04;

use App\AocAbstract;

class Handle extends AocAbstract
{
    private const string SLOT_PAPER = '@';

    private const string SLOT_EMPTY = '.';

    public function handle()
    {
        $input = $this->getFileContents();
        $isSecond = $this->isSecond();

        $grid = array_map(
            static fn($row) => array_map(
                static fn($slot) => [
                    self::SLOT_EMPTY => 0,
                    self::SLOT_PAPER => 1,
                ][$slot],
                $row,
            ),
            array_map(
                static fn($str) => str_split($str, 1),
                array_filter(
                    explode("\n", $input),
                    static fn($str) => !empty($str)
                ),
            ),
        );

        $slots = 0;
        if ($isSecond) {
            $lastSlots = -1;
            while ($slots > $lastSlots) {
                $lastSlots = $slots;
                $slots += $this->calculateGrid($grid, true);
            }
        } else {
            $slots = $this->calculateGrid($grid, false);
        }

        $this->info('The total slots: ' . $slots);
    }

    private function calculateGrid(array &$grid, bool $shouldRemove)
    {
        $slots = 0;

        $secondGrid = $grid;

        for ($x = 0; $x < count($secondGrid); $x++) {
            for ($y = 0; $y < count($secondGrid[$x]); $y++) {
                $total = ($secondGrid[$x - 1][$y - 1] ?? 0) +
                    ($secondGrid[$x][$y - 1] ?? 0) +
                    ($secondGrid[$x + 1][$y - 1] ?? 0) +
                    ($secondGrid[$x + 1][$y] ?? 0) +
                    ($secondGrid[$x + 1][$y + 1] ?? 0) +
                    ($secondGrid[$x][$y + 1] ?? 0) +
                    ($secondGrid[$x - 1][$y + 1] ?? 0) +
                    ($secondGrid[$x - 1][$y] ?? 0);

                if ($secondGrid[$x][$y] === 1 && $total < 4) {
                    $slots++;

                    if (!$shouldRemove) {
                        continue;
                    }

                    $grid[$x][$y] = 0;
                }
            }
        }

        return $slots;
    }
}
