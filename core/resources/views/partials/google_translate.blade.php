<!-- Real-Time Multilingual Google Translator Widget (Indian Languages Supported) -->
<div id="pixelgo_translate_element" style="display: none;"></div>

<style>
    /* Hide ugly Google Translate top iframe banners and default branding */
    .goog-te-banner-frame.skiptranslate,
    iframe.goog-te-banner-frame,
    .goog-te-banner-frame {
        display: none !important;
        visibility: hidden !important;
        height: 0 !important;
    }
    body {
        top: 0px !important;
        position: static !important;
    }
    .goog-te-gadget {
        font-family: inherit !important;
        font-size: 0 !important;
        color: transparent !important;
    }
    .goog-te-gadget .goog-te-combo {
        background: rgba(255, 255, 255, 0.08) !important;
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
        border-radius: 10px !important;
        padding: 6px 12px !important;
        font-size: 0.85rem !important;
        font-weight: 600 !important;
        outline: none !important;
        cursor: pointer !important;
    }
    .goog-te-gadget .goog-te-combo option {
        background: #080c19 !important;
        color: #ffffff !important;
    }
    .skiptranslate > iframe {
        display: none !important;
    }
</style>

<script type="text/javascript">
function googleTranslateElementInit() {
    new google.translate.TranslateElement({
        pageLanguage: 'en',
        includedLanguages: 'en,hi,bn,mr,te,ta,gu,kn,ml,pa,or,ur',
        layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
        autoDisplay: false
    }, 'pixelgo_translate_element');
}
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<script>
window.changePixelGoLanguage = function(langCode) {
    const select = document.querySelector('.goog-te-combo');
    if (select) {
        select.value = langCode;
        select.dispatchEvent(new Event('change'));
        localStorage.setItem('pixelgo_selected_lang', langCode);
    } else {
        // Fallback cookie for Google Translate widget
        document.cookie = `googtrans=/en/${langCode}; path=/; domain=${window.location.hostname}`;
        document.cookie = `googtrans=/en/${langCode}; path=/;`;
        location.reload();
    }

    // Update active visual pills if present
    document.querySelectorAll('.pwa-lang-pill').forEach(btn => {
        if (btn.getAttribute('data-lang') === langCode) {
            btn.classList.add('active');
        } else {
            btn.classList.remove('active');
        }
    });
};

document.addEventListener('DOMContentLoaded', () => {
    const savedLang = localStorage.getItem('pixelgo_selected_lang');
    if (savedLang) {
        setTimeout(() => {
            const select = document.querySelector('.goog-te-combo');
            if (select && select.value !== savedLang) {
                select.value = savedLang;
                select.dispatchEvent(new Event('change'));
            }
        }, 1000);
    }
});
</script>
