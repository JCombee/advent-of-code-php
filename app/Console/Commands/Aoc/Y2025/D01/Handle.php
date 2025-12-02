<?php

namespace App\Console\Commands\Aoc\Y2025\D01;

use Illuminate\Console\Command;

class Handle extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'aoc:2025:01 {input} {--second}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Advent of Code Y2025 Day 01';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $fileName = $this->argument('input');
        $isSecond = $this->option('second');

        $input = file_get_contents(base_path('/input/2025/01/' . $fileName));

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
