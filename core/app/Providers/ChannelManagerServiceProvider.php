<?php

namespace App\Providers;

use App\Contracts\ChannelManagerProvider;
use App\Services\ChannelManager\NullChannelManagerProvider;
use App\Services\ChannelManager\Providers\SiteMinderChannelManager;
use Illuminate\Support\ServiceProvider;

/**
 * Sprint 8.1 — bind the active OTA channel-manager provider.
 *
 * Selection precedence:
 *   1. env('CHANNEL_MANAGER') ∈ {'siteminder', 'null'}
 *   2. SiteMinder if its credentials are present in config/services.php
 *   3. NullChannelManagerProvider as the safe default
 */
class ChannelManagerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ChannelManagerProvider::class, function () {
            $key = strtolower((string) env('CHANNEL_MANAGER', ''));
            switch ($key) {
                case 'siteminder':
                    return new SiteMinderChannelManager();
                case 'null':
                    return new NullChannelManagerProvider();
                default:
                    $candidate = new SiteMinderChannelManager();
                    return $candidate->isConfigured() ? $candidate : new NullChannelManagerProvider();
            }
        });
    }
}
