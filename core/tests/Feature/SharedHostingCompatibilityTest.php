<?php

namespace Tests\Feature;

use App\Services\RedisCacheService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class SharedHostingCompatibilityTest extends TestCase
{
    public function test_redis_cache_service_degrades_gracefully_with_file_driver(): void
    {
        Config::set('cache.default', 'file');
        Cache::put('shared_hosting_probe', 'ok', 60);
        $this->assertEquals('ok', Cache::get('shared_hosting_probe'));

        $stats = app(RedisCacheService::class)->getStats();
        $this->assertEquals('file', $stats['driver']);
        $this->assertFalse($stats['redis_connected']);
    }

    public function test_storage_sync_public_command_succeeds_without_symlinks(): void
    {
        $exitCode = Artisan::call('storage:sync-public');
        $this->assertEquals(0, $exitCode);
    }
}
