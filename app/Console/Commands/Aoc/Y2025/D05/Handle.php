<?php

namespace App\Console\Commands\Aoc\Y2025\D05;

use App\AocAbstract;

class Handle extends AocAbstract
{
    public function handle()
    {
        $input = explode("\n\n", $this->getFileContents());
        $isSecond = $this->isSecond();


        if ($isSecond) {
            $this->secondTask($input);
        } else {
            $this->firstTask($input);
        }

    }

    private function firstTask(array $input): void
    {
        $freshIngredientRanges = array_map(
            static fn($str) => array_map(static fn($str) => intval($str), explode('-', $str)),
            explode("\n", $input[0]),
        );
        $ingredientIDs = array_map(
            static fn($str) => intval($str),
            array_filter(
                explode("\n", $input[1]),
                static fn($str) => !empty($str),
            ),
        );

        $freshIngedientCount = count(
            array_filter($ingredientIDs, static function ($id) use ($freshIngredientRanges) {
                foreach ($freshIngredientRanges as $freshIngredientRange) {
                    if ($id >= $freshIngredientRange[0] && $id <= $freshIngredientRange[1]) {
                        return true;
                    }
                }

                return false;
            }),
        );

        $this->info('The total of fresh ingredients: ' . $freshIngedientCount);
    }

    private function secondTask(array $input): void
    {
        $freshIngredientRanges = array_map(
            static fn($str) => array_map(static fn($str) => intval($str), explode('-', $str)),
            explode("\n", $input[0]),
        );

        $ranges = [];
        while (true) {
            usort($freshIngredientRanges, static fn($a, $b) => $a[0] <=> $b[0]);
            $used = [];

            foreach ($freshIngredientRanges as $freshKey => $freshIngredientRange) {
                $a = $freshIngredientRange[0];
                $b = $freshIngredientRange[1];

                foreach ($ranges as $key => $range) {
                    if ($a < $range[0] && $b >= $range[0]) {
                        $ranges[$key][0] = $a;
                        $used[$freshKey] = true;
                    }
                }
            }

            foreach ($freshIngredientRanges as $freshKey => $freshIngredientRange) {
                $a = $freshIngredientRange[0];
                $b = $freshIngredientRange[1];

                foreach ($ranges as $key => $range) {
                    if ($a <= $range[1] && $b > $range[1]) {
                        $ranges[$key][1] = $b;
                        $used[$freshKey] = true;
                    }
                }
            }

            foreach ($freshIngredientRanges as $freshKey => $freshIngredientRange) {
                if (!isset($used[$freshKey])) {
                    $ranges[] = $freshIngredientRange;
                }
            }

            $unsetRanges = [];
            usort($ranges, static fn($a, $b) => $a[0] <=> $b[0]);
            $ranges = array_values($ranges);
            dump($ranges);
            foreach ($ranges as $keyX => $rangeX) {
                foreach ($ranges as $keyY => $rangeY) {
                    if ($keyX >= $keyY) {
                        continue;
                    }

                    if ($rangeX[0] <= $rangeY[0] && $rangeX[1] >= $rangeY[1]) {
                        $unsetRanges[] = $keyY;
                    }
                }
            }

            dump(array_unique($unsetRanges));
            foreach (array_unique($unsetRanges) as $unsetRange) {
                unset($ranges[$unsetRange]);
            }

            $shouldBreak = true;
            foreach ($ranges as $key => $range) {
                if ($range[0] > $range[1]) {
                    new \Exception('WTF!');
                }

                if (isset($ranges[$key + 1][0]) && $ranges[$key + 1][0] <= $range[1]) {
                    $shouldBreak = false;
                }
            }

            if ($shouldBreak) {
                break;
            }

            $freshIngredientCount = 0;
            foreach ($ranges as $range) {
                $freshIngredientCount += $range[1] - $range[0] + 1;
            }
            dump($ranges);

            $this->info('The total of fresh ingredients: ' . $freshIngredientCount);

            $freshIngredientRanges = $ranges;
        }

        dump($ranges);
        $freshIngredientCount = 0;
        foreach ($ranges as $range) {
            $freshIngredientCount += $range[1] - $range[0] + 1;
        }

        $this->info('The total of fresh ingredients: ' . $freshIngredientCount);
    }
}
