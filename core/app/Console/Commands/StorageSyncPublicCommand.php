<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

/**
 * Symlink-free storage sync for shared hosting environments where symlink()
 * is disabled or restricted. Mirrors storage/app/public into public/storage.
 */
class StorageSyncPublicCommand extends Command
{
    protected $signature = 'storage:sync-public';
    protected $description = 'Copy public storage files without requiring OS symlinks (shared-hosting fallback).';

    public function handle(): int
    {
        $source = storage_path('app/public');
        if (!File::isDirectory($source)) {
            File::makeDirectory($source, 0755, true);
        }

        $targets = [public_path('storage')];
        $rootStorage = base_path('../storage');
        if (File::isDirectory(dirname($rootStorage)) && !is_link($rootStorage)) {
            $targets[] = $rootStorage;
        }

        $copied = 0;
        foreach ($targets as $target) {
            if (is_link($target)) {
                continue;
            }
            if (!File::isDirectory($target)) {
                File::makeDirectory($target, 0755, true);
            }
            File::copyDirectory($source, $target);
            $copied++;
        }

        $this->info("Synced storage/app/public to {$copied} target(s).");
        return self::SUCCESS;
    }
}
