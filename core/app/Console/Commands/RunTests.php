<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RunTests extends Command
{
    protected $signature = 'test';
    protected $description = 'Run PHPUnit tests';

    public function handle()
    {
        passthru('vendor\bin\phpunit');
    }
}
