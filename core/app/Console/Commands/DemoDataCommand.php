<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Database\Seeders\DemoDataSeeder;

class DemoDataCommand extends Command
{
    protected $signature = 'db:demo {action=seed : seed|clean}';
    protected $description = 'Seed or clean demo data for testing';

    public function handle()
    {
        $action = $this->argument('action');
        $seeder = new DemoDataSeeder();
        $seeder->setCommand($this);
        $seeder->runWithAction($action);
    }
}
