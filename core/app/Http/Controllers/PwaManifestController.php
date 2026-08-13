<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PwaManifestController extends Controller
{
    public function manifest()
    {
        $general = gs();
        $appName = $general->pwa_app_name ?? 'PixelGo HMS';
        $shortName = $general->pwa_short_name ?? 'PixelGo';
        $description = $general->pwa_description ?? 'PixelGo HMS - Operating System for Hospitality Properties';
        $themeColor = $general->pwa_theme_color ?? '#4C6FFF';
        $bgColor = $general->pwa_bg_color ?? '#080c19';
        $iconUrl = !empty($general->pwa_icon) ? asset($general->pwa_icon) : asset('assets/images/logoIcon/favicon.png');

        $manifest = [
            'name' => $appName,
            'short_name' => $shortName,
            'description' => $description,
            'start_url' => url('/'),
            'display' => 'standalone',
            'background_color' => $bgColor,
            'theme_color' => $themeColor,
            'orientation' => 'any',
            'icons' => [
                [
                    'src' => $iconUrl,
                    'sizes' => '512x512',
                    'type' => 'image/png',
                    'purpose' => 'any maskable'
                ],
                [
                    'src' => $iconUrl,
                    'sizes' => '192x192',
                    'type' => 'image/png',
                    'purpose' => 'any maskable'
                ]
            ]
        ];

        return response()->json($manifest);
    }

    public function serviceWorker()
    {
        $general = gs();
        $apiKey = $general->pwa_fcm_apiKey ?? '';
        $projectId = $general->pwa_fcm_projectId ?? '';
        $messagingSenderId = $general->pwa_fcm_messagingSenderId ?? '';
        $appId = $general->pwa_fcm_appId ?? '';

        $content = "
const CACHE_NAME = 'pixelgo-hms-pwa-v2';
const PRECACHE_ASSETS = [
    '/',
    '/assets/templates/basic/new_landing/style.css',
    '/assets/global/css/bootstrap.min.css',
    '/assets/global/css/all.min.css'
];

self.addEventListener('install', (e) => {
    e.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll(PRECACHE_ASSETS).catch(() => {});
        })
    );
    self.skipWaiting();
});

self.addEventListener('activate', (e) => {
    e.waitUntil(
        caches.keys().then((keys) => {
            return Promise.all(
                keys.map((key) => {
                    if (key !== CACHE_NAME) {
                        return caches.delete(key);
                    }
                })
            );
        })
    );
    self.clients.claim();
});

self.addEventListener('fetch', (e) => {
    if (e.request.method !== 'GET') return;
    
    e.respondWith(
        fetch(e.request).catch(() => {
            return caches.match(e.request).then((res) => {
                return res || caches.match('/');
            });
        })
    );
});

// Push Notification Listener
self.addEventListener('push', (e) => {
    let payload = { title: 'PixelGo HMS Alert', body: 'New notification received' };
    try {
        if (e.data) {
            payload = e.data.json();
        }
    } catch(err) {
        if (e.data) {
            payload.body = e.data.text();
        }
    }

    const options = {
        body: payload.body || 'You have a new update.',
        icon: '/assets/images/logoIcon/favicon.png',
        badge: '/assets/images/logoIcon/favicon.png',
        vibrate: [200, 100, 200],
        data: {
            url: payload.url || '/'
        }
    };

    e.waitUntil(
        self.registration.showNotification(payload.title || 'PixelGo HMS', options)
    );
});

self.addEventListener('notificationclick', (e) => {
    e.notification.close();
    const urlToOpen = e.notification.data ? e.notification.data.url : '/';
    e.waitUntil(
        clients.openWindow(urlToOpen)
    );
});
";

        return response($content)->header('Content-Type', 'application/javascript');
    }
}
