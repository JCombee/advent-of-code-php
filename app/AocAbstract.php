<?php

namespace App;

use Illuminate\Console\Command;

abstract class AocAbstract extends Command
{
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Advent of Code';

    public function __construct()
    {
        if (empty($this->getYear()) || empty($this->getDay())) {
            throw new \Exception('YEAR and DAY must be set');
        }

        $this->signature = 'aoc:' . $this->getYear() . ':' . $this->getDay() . ' {input} {--second}';
        $this->description = 'Advent of Code Year ' . $this->getYear() . ' Day ' . $this->getDay() . '.';

        parent::__construct();
    }

    public function getFileContents(): string
    {
        return file_get_contents(
            base_path('/input/' . $this->getYear() . '/' . $this->getDay() . '/' . $this->argument('input'))
        );
    }

    public function isSecond(): bool
    {
        return $this->option('second');
    }

    public function getYear(): string
    {
        preg_match_all('/Y(\d{4})/', static::CLASS, $arr);
        return array_shift($arr[1]);
    }

    public function getDay(): string
    {
        preg_match_all('/D(\d{2})/', static::CLASS, $arr);
        return array_shift($arr[1]);
    }
}
