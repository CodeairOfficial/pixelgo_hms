@php
    $general = gs();
    $pwaEnabled = ($general->pwa_install_prompt ?? 1) == 1;
    $appName = $general->pwa_app_name ?? 'PixelGo HMS';
    $appIcon = !empty($general->pwa_icon) ? asset($general->pwa_icon) : url('assets/images/logo_icon/logo.png');
@endphp

@if($pwaEnabled)
<!-- Premium PWA Install Popup Banner Modal -->
<div id="pwaInstallModal" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(3, 7, 18, 0.85); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); z-index: 999999; align-items: center; justify-content: center; padding: 20px; font-family: 'Onest', sans-serif;">
    <div style="background: radial-gradient(circle at 50% 0%, rgba(76, 111, 255, 0.35), transparent 70%), #080c19; border: 1px solid rgba(76, 111, 255, 0.4); border-radius: 24px; max-width: 440px; width: 100%; overflow: hidden; box-shadow: 0 25px 60px rgba(0, 0, 0, 0.9), 0 0 40px rgba(76, 111, 255, 0.3); position: relative; animation: pwaPop 0.4s cubic-bezier(0.16, 1, 0.3, 1);">
        
        <!-- Top Background Banner Image with Gradient Overlay -->
        <div style="height: 140px; background: linear-gradient(180deg, rgba(8, 12, 25, 0.2) 0%, #080c19 100%), url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80') center/cover no-repeat; position: relative;">
            <button id="pwaModalCloseBtn" type="button" style="position: absolute; top: 14px; right: 14px; background: rgba(0, 0, 0, 0.6); color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.2); width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 1rem; backdrop-filter: blur(4px);">✕</button>
            <div style="position: absolute; bottom: -24px; left: 24px; width: 64px; height: 64px; border-radius: 16px; background: #080c19; border: 2px solid #4C6FFF; padding: 4px; box-shadow: 0 10px 25px rgba(0,0,0,0.5);">
                <img src="{{ $appIcon }}" alt="{{ $appName }}" style="width: 100%; height: 100%; border-radius: 12px; object-fit: cover;">
            </div>
        </div>

        <!-- Content Area -->
        <div style="padding: 36px 24px 24px 24px;">
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                <span style="background: rgba(76, 111, 255, 0.2); color: #4C6FFF; font-size: 0.75rem; font-weight: 700; padding: 3px 10px; border-radius: 20px; border: 1px solid rgba(76, 111, 255, 0.4); text-transform: uppercase; letter-spacing: 0.05em;">Staff &amp; Vendor App</span>
            </div>
            <h4 style="color: #ffffff; font-weight: 700; font-size: 1.35rem; margin: 0 0 6px 0; letter-spacing: -0.02em;">Install {{ $appName }} PWA</h4>
            <p style="color: rgba(255, 255, 255, 0.7); font-size: 0.88rem; margin: 0 0 18px 0; line-height: 1.45;">Install the official business app on your smartphone or desktop for 1-click access, instant KOT notifications &amp; offline staff sync.</p>

            <!-- Instructions Box -->
            <div id="pwaInstructions" style="background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 14px; padding: 12px 14px; margin-bottom: 20px; font-size: 0.82rem; color: rgba(255, 255, 255, 0.8);">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px; font-weight: 600; color: #4C6FFF;">
                    <i class="fa-solid fa-circle-info"></i> How to Install:
                </div>
                <div id="pwaAndroidText">Click the <strong>"Install App Now"</strong> button below to add to your Home Screen instantly.</div>
                <div id="pwaiOSText" style="display: none;">Tap the Share button <i class="fa-solid fa-share-nodes" style="color: #4C6FFF;"></i> in Safari and select <strong>"Add to Home Screen"</strong>.</div>
            </div>

            <!-- Action Buttons -->
            <div style="display: flex; gap: 10px;">
                <button id="pwaModalInstallBtn" type="button" style="flex: 1; background: linear-gradient(135deg, #4C6FFF 0%, #3b5bdb 100%) !important; color: #ffffff !important; border: none; padding: 13px; border-radius: 12px; font-weight: 700; font-size: 0.95rem; cursor: pointer; box-shadow: 0 8px 25px rgba(76, 111, 255, 0.4); display: flex; align-items: center; justify-content: center; gap: 6px; transition: transform 0.2s;">
                    <i class="fa-solid fa-download" style="color: #ffffff !important;"></i> <span style="color: #ffffff !important;">Install App Now</span>
                </button>
                <button id="pwaModalDismissBtn" type="button" style="background: rgba(255, 255, 255, 0.08); color: rgba(255, 255, 255, 0.9) !important; border: 1px solid rgba(255, 255, 255, 0.15); padding: 13px 18px; border-radius: 12px; font-weight: 600; font-size: 0.9rem; cursor: pointer;">
                    Later
                </button>
            </div>
        </div>
    </div>
</div>

<style>
#pwaModalInstallBtn, #pwaModalInstallBtn *, #pwaModalInstallBtn i, #pwaModalInstallBtn span {
    color: #ffffff !important;
    -webkit-text-fill-color: #ffffff !important;
}
</style>

<style>
@keyframes pwaPop {
    0% { opacity: 0; transform: scale(0.9) translateY(20px); }
    100% { opacity: 1; transform: scale(1) translateY(0); }
}
</style>

<script>
(function() {
    'use strict';
    let deferredPrompt;
    const modal = document.getElementById('pwaInstallModal');
    const installBtn = document.getElementById('pwaModalInstallBtn');
    const closeBtn = document.getElementById('pwaModalCloseBtn');
    const dismissBtn = document.getElementById('pwaModalDismissBtn');
    const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;

    // Detect iOS
    if (isIOS) {
        document.getElementById('pwaAndroidText').style.display = 'none';
        document.getElementById('pwaiOSText').style.display = 'block';
    }

    // Register Service Worker
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function() {
            navigator.serviceWorker.register("{{ route('global.sw') }}").then(function(reg) {
                console.log('PixelGo PWA ServiceWorker Scope:', reg.scope);
            }).catch(function(err) {
                console.warn('PWA SW Registration Error:', err);
            });
        });
    }

    // Show modal function
    function showPwaModal() {
        if (!sessionStorage.getItem('pwa_modal_dismissed') && modal) {
            modal.style.display = 'flex';
        }
    }

    // Capture beforeinstallprompt event
    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;
        showPwaModal();
    });

    // Auto-show modal for Vendors/Staff after 2 seconds if standalone app is not active
    const isStandalone = window.matchMedia('(display-mode: standalone)').matches || navigator.standalone;
    if (!isStandalone) {
        setTimeout(showPwaModal, 1500);
    }

    if (installBtn) {
        installBtn.addEventListener('click', async () => {
            if (deferredPrompt) {
                deferredPrompt.prompt();
                const { outcome } = await deferredPrompt.userChoice;
                if (outcome === 'accepted') {
                    console.log('User installed PixelGo PWA');
                }
                deferredPrompt = null;
                if (modal) modal.style.display = 'none';
            } else if (isIOS) {
                alert('To install on iPhone/iPad:\n1. Tap the Share button below\n2. Select "Add to Home Screen"');
            } else {
                alert('App is ready! Tap browser menu (⋮) and select "Install app" or "Add to Home Screen".');
            }
        });
    }

    function closeModal() {
        if (modal) modal.style.display = 'none';
        sessionStorage.setItem('pwa_modal_dismissed', '1');
    }

    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (dismissBtn) dismissBtn.addEventListener('click', closeModal);
})();
</script>
@endif
