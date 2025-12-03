<?php

namespace App\Console\Commands\Aoc\Y2025\D01;

use App\AocAbstract;

class Handle extends AocAbstract
{
    public function handle()
    {
        $input = $this->getFileContents();
        $isSecond = $this->isSecond();

        $matches = [];
        preg_match_all('/([LR]{1})(\d*)/', $input, $matches);
        $location = 50;

        $this->info("The dial starts by pointing at $location.");

        $counter = 0;

        foreach ($matches[0] as $key => $match) {
            $direction = $matches[1][$key];
            $distance = $matches[2][$key];

            if ($direction === 'L') {
                for ($i = 0; $i < $distance; $i++) {
                    $location--;
                    if ($location < 0) {
                        $location = 99;
                    }
                    if ($isSecond && $location === 0) {
                        $counter++;
                    }
                }
            }

            if ($direction === 'R') {
                for ($i = 0; $i < $distance; $i++) {
                    $location++;
                    if ($location > 99) {
                        $location = 0;
                    }
                    if ($isSecond && $location === 0) {
                        $counter++;
                    }
                }
            }

            if (!$isSecond && $location === 0) {
                $counter++;
            }

            $this->info("The dial is rotated $match to point at $location.");
        }

        $this->info("The answer to the question is $counter.");
    }
}
