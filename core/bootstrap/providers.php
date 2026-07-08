<?php

return [
    App\Providers\AppServiceProvider::class,
    // Sprint 7.1 / 8.1 — bind India-compliance + OTA provider contracts.
    App\Providers\EInvoiceServiceProvider::class,
    App\Providers\ChannelManagerServiceProvider::class,
];
