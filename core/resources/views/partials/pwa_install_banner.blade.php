@php
    $general = gs();
    $pwaEnabled = ($general->pwa_install_prompt ?? 1) == 1;
    $appName = $general->pwa_app_name ?? 'PixelGo HMS';
    $appIcon = !empty($general->pwa_icon) ? asset($general->pwa_icon) : asset('assets/images/logoIcon/favicon.png');
@endphp

@if($pwaEnabled)
<!-- PWA Install Popup Banner -->
<div id="pwaInstallBanner" style="display: none; position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%); width: calc(100% - 32px); max-width: 460px; z-index: 999999; background: rgba(8, 12, 25, 0.92) !important; backdrop-filter: blur(20px) !important; -webkit-backdrop-filter: blur(20px) !important; border: 1px solid rgba(76, 111, 255, 0.3) !important; border-radius: 20px; padding: 16px 20px; box-shadow: 0 20px 50px rgba(0, 0, 0, 0.8), 0 0 30px rgba(76, 111, 255, 0.25); color: #ffffff; font-family: 'Onest', sans-serif; transition: all 0.3s ease;">
    <div style="display: flex; align-items: center; justify-content: space-between; gap: 14px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <img src="{{ $appIcon }}" alt="{{ $appName }}" style="width: 48px; height: 48px; border-radius: 12px; border: 1px solid rgba(255, 255, 255, 0.15); object-fit: cover; flex-shrink: 0;">
            <div>
                <h6 style="color: #ffffff; font-weight: 700; font-size: 0.95rem; margin: 0 0 2px 0; letter-spacing: -0.01em;">Install {{ $appName }}</h6>
                <p style="color: rgba(255, 255, 255, 0.7); font-size: 0.78rem; margin: 0; line-height: 1.2;">Add to Home Screen for fast access &amp; instant notifications</p>
            </div>
        </div>
        <div style="display: flex; align-items: center; gap: 8px; flex-shrink: 0;">
            <button id="pwaInstallBtn" type="button" style="background: linear-gradient(135deg, #4C6FFF 0%, #3b5bdb 100%) !important; color: #ffffff !important; border: none; padding: 8px 16px; border-radius: 10px; font-weight: 700; font-size: 0.85rem; cursor: pointer; box-shadow: 0 4px 15px rgba(76, 111, 255, 0.4); transition: transform 0.2s ease;">
                Install
            </button>
            <button id="pwaCloseBtn" type="button" style="background: rgba(255, 255, 255, 0.1); color: rgba(255, 255, 255, 0.6); border: none; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 0.9rem;">
                ✕
            </button>
        </div>
    </div>
</div>

<script>
(function() {
    'use strict';
    let deferredPrompt;
    const banner = document.getElementById('pwaInstallBanner');
    const installBtn = document.getElementById('pwaInstallBtn');
    const closeBtn = document.getElementById('pwaCloseBtn');

    // Register Service Worker
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function() {
            navigator.serviceWorker.register("{{ route('global.sw') }}").then(function(reg) {
                console.log('PixelGo PWA ServiceWorker registered with scope:', reg.scope);
            }).catch(function(err) {
                console.warn('PWA ServiceWorker registration failed:', err);
            });
        });
    }

    // Capture beforeinstallprompt event
    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;
        if (!sessionStorage.getItem('pwa_banner_dismissed')) {
            if (banner) banner.style.display = 'block';
        }
    });

    if (installBtn) {
        installBtn.addEventListener('click', async () => {
            if (deferredPrompt) {
                deferredPrompt.prompt();
                const { outcome } = await deferredPrompt.userChoice;
                if (outcome === 'accepted') {
                    console.log('User accepted PWA installation');
                }
                deferredPrompt = null;
                if (banner) banner.style.display = 'none';
            }
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', () => {
            if (banner) banner.style.display = 'none';
            sessionStorage.setItem('pwa_banner_dismissed', '1');
        });
    }
})();
</script>
@endif
