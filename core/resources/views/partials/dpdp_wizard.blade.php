<!-- Digital Personal Data Protection Act (DPDP 2023, India) Consent Banner & Wizard -->
<div id="dpdpBanner" class="dpdp-banner-wrap" style="display: none; position: fixed; bottom: 20px; left: 20px; right: 20px; max-width: 580px; margin: 0 auto; z-index: 999999; background: #080c19; border: 1px solid rgba(76,111,255,0.3); border-radius: 20px; padding: 1.5rem; box-shadow: 0 20px 50px rgba(0,0,0,0.8); color: #ffffff; font-family: var(--sans, sans-serif);">
    <div style="display: flex; align-items: flex-start; gap: 12px; margin-bottom: 12px;">
        <span style="font-size: 1.8rem; line-height: 1; display: inline-block;">🇮🇳</span>
        <div>
            <h4 style="font-size: 0.95rem; font-weight: 700; color: #ffffff; margin: 0 0 4px 0;">India DPDP Act 2023 Privacy Notice</h4>
            <p style="font-size: 0.78rem; color: #9CA3AF; margin: 0; line-height: 1.45;">
                PixelGo HMS collects data solely for hotel check-ins, POS billing, and security. Under the Digital Personal Data Protection Act 2023, you have full control over your data.
            </p>
        </div>
    </div>

    <!-- Toggles (Accordion/Expanded) -->
    <div id="dpdpDetails" style="display: none; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); border-radius: 12px; padding: 12px; margin-bottom: 14px; font-size: 0.78rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
            <span>🔒 <strong>Essential Operations</strong> (Check-in, POS, Security)</span>
            <span style="color: #10B981; font-weight: 700;">Mandatory</span>
        </div>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
            <span>📊 <strong>Performance &amp; Analytics Logs</strong></span>
            <input type="checkbox" id="dpdpAnalytics" checked style="accent-color: #4C6FFF; cursor: pointer;">
        </div>
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <span>🔔 <strong>Stay Updates &amp; Communications</strong></span>
            <input type="checkbox" id="dpdpMarketing" checked style="accent-color: #4C6FFF; cursor: pointer;">
        </div>
    </div>

    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
        <button type="button" onclick="submitDpdpConsent(true, true)" style="flex: 1; background: #4C6FFF; color: #fff; border: none; border-radius: 99px; padding: 9px 16px; font-size: 0.8rem; font-weight: 700; cursor: pointer; transition: background 0.2s;">Accept All</button>
        <button type="button" onclick="toggleDpdpDetails()" style="background: rgba(255,255,255,0.08); color: #fff; border: 1px solid rgba(255,255,255,0.15); border-radius: 99px; padding: 9px 14px; font-size: 0.8rem; font-weight: 600; cursor: pointer;">Preferences</button>
        <button type="button" onclick="submitDpdpConsent(false, false)" style="background: transparent; color: #9CA3AF; border: none; border-radius: 99px; padding: 9px 12px; font-size: 0.8rem; cursor: pointer;">Reject Optional</button>
    </div>
</div>

<script>
    // Generate Browser Fingerprint Hash (Canvas + Screen + Timezone + UserAgent)
    function generateBrowserFingerprint() {
        try {
            var canvas = document.createElement('canvas');
            var ctx = canvas.getContext('2d');
            ctx.textBaseline = "top";
            ctx.font = "14px 'Arial'";
            ctx.fillStyle = "#f60";
            ctx.fillRect(125,1,62,20);
            ctx.fillStyle = "#069";
            ctx.fillText("PixelGoDPDP,180", 2, 15);
            ctx.fillStyle = "rgba(102, 204, 0, 0.7)";
            ctx.fillText("PixelGoDPDP,180", 4, 17);
            var str = canvas.toDataURL();
            var hash = 0;
            for (var i = 0; i < str.length; i++) {
                hash = ((hash << 5) - hash) + str.charCodeAt(i);
                hash |= 0;
            }
            var fp = 'fp_' + Math.abs(hash) + '_' + screen.width + 'x' + screen.height + '_' + (new Date().getTimezoneOffset());
            localStorage.setItem("dpdp_user_fingerprint", fp);
            sessionStorage.setItem("dpdp_user_fingerprint", fp);
            return fp;
        } catch(e) {
            return "fp_default_" + Date.now();
        }
    }

    function checkConsentStatus() {
        try {
            if (localStorage.getItem("dpdp_consent_granted_v2") === "true") return true;
            if (sessionStorage.getItem("dpdp_consent_granted_v2") === "true") return true;
            if (document.cookie.indexOf("dpdp_consent=") !== -1) return true;
        } catch(e) {}
        return false;
    }

    document.addEventListener("DOMContentLoaded", function() {
        generateBrowserFingerprint();
        if (!checkConsentStatus()) {
            setTimeout(function() {
                var el = document.getElementById("dpdpBanner");
                if (el) el.style.display = "block";
            }, 800);
        } else {
            var el = document.getElementById("dpdpBanner");
            if (el) el.style.display = "none";
        }
    });

    function toggleDpdpDetails() {
        var el = document.getElementById("dpdpDetails");
        if (el) el.style.display = el.style.display === "none" ? "block" : "none";
    }

    function saveLocalConsent() {
        try {
            localStorage.setItem("dpdp_consent_granted_v2", "true");
            sessionStorage.setItem("dpdp_consent_granted_v2", "true");
            document.cookie = "dpdp_consent=accepted; max-age=31536000; path=/; SameSite=Lax";
        } catch(e) {}
    }

    function submitDpdpConsent(analytics, marketing) {
        var aVal = analytics;
        var mVal = marketing;
        if (document.getElementById("dpdpDetails").style.display !== "none") {
            aVal = document.getElementById("dpdpAnalytics").checked;
            mVal = document.getElementById("dpdpMarketing").checked;
        }

        saveLocalConsent();

        var el = document.getElementById("dpdpBanner");
        if (el) el.style.display = "none";

        var fp = localStorage.getItem("dpdp_user_fingerprint") || generateBrowserFingerprint();

        fetch("{{ route('dpdp.consent.save') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                essential: true,
                analytics: aVal,
                marketing: mVal,
                fingerprint: fp
            })
        }).catch(function(err) {
            console.log("Consent saved locally with fingerprint:", fp);
        });
    }
</script>
