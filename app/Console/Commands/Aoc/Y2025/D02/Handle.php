<?php

namespace App\Console\Commands\Aoc\Y2025\D02;

use Illuminate\Console\Command;

class Handle extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'aoc:2025:02 {input} {--second}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Advent of Code Y2025 Day 02';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $fileName = $this->argument('input');
        $isSecond = $this->option('second');

        $input = file_get_contents(base_path('/input/2025/02/' . $fileName));

        $matches = [];
        preg_match_all('/(\d*)-(\d*)/', $input, $matches);

        $invalidIds = [];

        foreach ($matches[0] as $key => $match) {
            $start = (int)$matches[1][$key];
            $end = (int)$matches[2][$key];

            for ($i = $start; $i <= $end; $i++) {
                if ($i <= 9) {
                    continue;
                }
                $strLen = strlen(strval($i));
                if ($isSecond) {
                    for ($iii = 1; $iii <= ceil($strLen / 2); $iii++) {
                        if ($strLen % $iii !== 0) {
                            continue;
                        }
                        $arr = str_split(strval($i), $iii);
                        if (count(array_unique($arr)) === 1) {
                            $invalidIds[] = $i;
                            $iii = $strLen;
                        }
                    }
                } else {
                    $arr = str_split(strval($i), ceil($strLen / 2));
                    if (count(array_unique($arr)) === 1) {
                        $invalidIds[] = $i;
                    }
                }
            }
        }

        $counter = array_reduce($invalidIds, static fn ($carry, $item) => $carry + $item, 0);
        $this->info("The answer to the question is $counter.");
    }
}
