<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use Database\Seeders\DemoDataSeeder;
class DemoDataCommand extends Command
{
    protected $signature = 'db:demo {action=seed : seed|clean}';
    protected $description = 'Seed or clean demo data';
    public function handle()
    {
        $seeder = new DemoDataSeeder();
        $seeder->setCommand($this);
        if ($this->argument('action') === 'clean') { $seeder->clean(); }
        else { $seeder->seed(); }
    }
}
