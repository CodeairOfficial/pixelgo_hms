import re

landing2_path = r'F:\Codes\WIP\hotel\landing2.html'

print("Reading landing2.html...")
with open(landing2_path, 'rb') as f:
    content = f.read().decode('utf-8')

# ── 1. ADD CSS RULES FOR FACE SCANNER BOX ──
print("Adding face verification styles to stylesheet...")

face_scanner_css = """
    /* ── BENTO FACE VERIFICATION BOX ── */
    .bento-face-verify-box {
      width: 5.2rem;
      height: 5.2rem;
      border-radius: 50%;
      border: 2px dashed rgba(76, 111, 255, 0.3);
      background: rgba(76, 111, 255, 0.04);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0,0,0,0.03);
      transition: all 0.4s ease;
    }
    .bento-face-verify-box::after {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      width: 100%;
      height: 2px;
      background: var(--brand);
      box-shadow: 0 0 8px var(--brand);
      animation: face-scan-line-anim 2.5s infinite ease-in-out;
      opacity: 0;
      transition: opacity 0.3s ease;
    }
    .bento-face-verify-box.scanning {
      border-color: var(--brand) !important;
      background: rgba(76, 111, 255, 0.08) !important;
      box-shadow: 0 0 20px rgba(76, 111, 255, 0.15) !important;
    }
    .bento-face-verify-box.scanning::after {
      opacity: 1;
    }
    .bento-face-verify-box.verified {
      border-color: #10b981 !important;
      border-style: solid !important;
      background: rgba(16, 185, 129, 0.06) !important;
      box-shadow: 0 0 20px rgba(16, 185, 129, 0.15) !important;
    }
    @keyframes face-scan-line-anim {
      0%, 100% { top: 0%; }
      50% { top: 100%; }
    }
"""

content = content.replace(
    '/* ==========================================================================\n       TABLET & DESKTOP SCALE-UP OVERRIDES (1024px+)',
    face_scanner_css + '\n    /* ==========================================================================\n       TABLET & DESKTOP SCALE-UP OVERRIDES (1024px+)'
)


# ── 2. REPLACE AADHAAR CARD WIDGET HTML ──
print("Updating bento Aadhaar card HTML to 3-column layout...")

old_aadhaar_html = """            <div class="bento-visual" style="justify-content:space-between;padding:1.5rem">
              <div class="bento-aadhaar-widget" style="width: 100%;">
                <div class="bento-aadhaar-card">
                  <div class="bento-aadhaar-glow"></div>
                  <div class="bento-aadhaar-header">
                    <span style="font-size:0.6rem">🇮🇳 Aadhaar Card</span>
                  </div>
                  <div class="bento-aadhaar-body">
                    <strong>Anoop Sharma</strong><br>
                    DOB: 12/04/1993 · Male<br>
                    VID: <span style="font-family:monospace">XXXX XXXX 9012</span>
                  </div>
                </div>
                <div class="bento-aadhaar-status">
                  <div class="bento-kyc-step checked" id="kycStep1">Scan Aadhaar</div>
                  <div class="bento-kyc-step" id="kycStep2">Verify Face Photo</div>
                  <div class="bento-kyc-step" id="kycStep3">Approve Check-In</div>
                </div>
              </div>
            </div>"""

new_aadhaar_html = """            <div class="bento-visual" style="justify-content:space-between;padding:1.5rem">
              <div class="bento-aadhaar-widget" style="width: 100%; display: flex; justify-content: space-between; align-items: center; gap: 1.5rem; flex-wrap: wrap;">
                
                <!-- Col 1: Scanned ID Card -->
                <div style="flex: 1; min-width: 11rem;">
                  <div class="bento-aadhaar-card" style="width: 100%; max-width: 100%;">
                    <div class="bento-aadhaar-glow" id="aadhaarLaser"></div>
                    <div class="bento-aadhaar-header">
                      <span style="font-size:0.6rem; font-weight:700; color:var(--ink);">🇮🇳 Aadhaar ID Card</span>
                    </div>
                    <div style="display:flex; gap:10px; align-items:center; margin-top:8px;">
                      <div class="bento-aadhaar-avatar" style="width:34px; height:44px; background:rgba(76, 111, 255, 0.08); border:1px solid rgba(76, 111, 255, 0.15); border-radius:4px; display:flex; align-items:center; justify-content:center; font-size:1.1rem; flex-shrink:0;">👤</div>
                      <div class="bento-aadhaar-body" style="font-size: 0.52rem; color: var(--ink-soft); line-height: 1.4;">
                        <strong>Anoop Sharma</strong><br>
                        DOB: 12/04/1993 · Male<br>
                        VID: <span style="font-family:monospace">XXXX XXXX 9012</span>
                      </div>
                    </div>
                  </div>
                  <div style="font-size:0.55rem; color:var(--ink-soft); text-align:center; margin-top:6px; font-weight:600; letter-spacing: 0.05em; text-transform: uppercase;">1. ID Scan</div>
                </div>

                <!-- Col 2: Live Face verification -->
                <div style="display:flex; flex-direction:column; align-items:center; justify-content:center; min-width: 7rem;">
                  <div class="bento-face-verify-box" id="faceScannerBox">
                    <span style="font-size:1.8rem; position:relative; z-index: 2;">👨</span>
                    <div id="matchPill" style="position:absolute; bottom:6px; background:#10b981; color:#fff; font-size:0.48rem; padding:1px 5px; border-radius:10px; font-weight:700; border:1.5px solid #fff; z-index: 6; opacity: 0; transform: scale(0.8); transition: all 0.3s ease;">98.4% Match</div>
                  </div>
                  <div style="font-size:0.55rem; color:var(--ink-soft); text-align:center; margin-top:6px; font-weight:600; letter-spacing: 0.05em; text-transform: uppercase;">2. Face Match</div>
                </div>

                <!-- Col 3: KYC Steps -->
                <div class="bento-aadhaar-status" style="flex: 1.2; min-width: 12rem;">
                  <div class="bento-kyc-step checked" id="kycStep1">Scan Aadhaar</div>
                  <div class="bento-kyc-step" id="kycStep2">Verify Face Photo</div>
                  <div class="bento-kyc-step" id="kycStep3">Approve Check-In</div>
                </div>
                
              </div>
            </div>"""

content = content.replace(old_aadhaar_html, new_aadhaar_html)


# ── 3. REPLACE JAVASCRIPT ANIMATION LOGIC ──
print("Updating bento Aadhaar scan JS animation cycle...")

old_js_kyc_anim = """    let kycStep = 0;
    const kycStep2 = document.getElementById('kycStep2');
    const kycStep3 = document.getElementById('kycStep3');
    
    function animateBentoKYC() {
      if (!kycStep2 || !kycStep3) return;
      if (kycStep === 0) {
        kycStep2.className = 'bento-kyc-step';
        kycStep3.className = 'bento-kyc-step';
        kycStep2.classList.remove('checked');
        kycStep3.classList.remove('checked');
        kycStep = 1;
      } else if (kycStep === 1) {
        kycStep2.className = 'bento-kyc-step checked active';
        kycStep = 2;
      } else {
        kycStep3.className = 'bento-kyc-step checked active';
        kycStep = 0;
      }
    }
    setInterval(animateBentoKYC, 2000);"""

new_js_kyc_anim = """    let kycStep = 0;
    const kycStep2 = document.getElementById('kycStep2');
    const kycStep3 = document.getElementById('kycStep3');
    const faceScannerBox = document.getElementById('faceScannerBox');
    const matchPill = document.getElementById('matchPill');
    const aadhaarLaser = document.getElementById('aadhaarLaser');

    function animateBentoKYC() {
      if (!kycStep2 || !kycStep3 || !faceScannerBox || !matchPill || !aadhaarLaser) return;
      if (kycStep === 0) {
        // Step 1: Scanning Aadhaar
        kycStep2.className = 'bento-kyc-step';
        kycStep3.className = 'bento-kyc-step';
        kycStep2.classList.remove('checked');
        kycStep3.classList.remove('checked');
        
        aadhaarLaser.style.display = 'block';
        faceScannerBox.className = 'bento-face-verify-box';
        matchPill.style.opacity = '0';
        matchPill.style.transform = 'scale(0.8)';
        
        kycStep = 1;
      } else if (kycStep === 1) {
        // Step 2: Scanning Face (Webcam active, match percentage calculating)
        kycStep2.className = 'bento-kyc-step checked active';
        aadhaarLaser.style.display = 'none';
        faceScannerBox.className = 'bento-face-verify-box scanning';
        
        // Show match pill with delay to simulate scanning completed
        setTimeout(() => {
          if (kycStep === 2) {
            matchPill.style.opacity = '1';
            matchPill.style.transform = 'scale(1)';
            faceScannerBox.className = 'bento-face-verify-box verified';
          }
        }, 800);
        
        kycStep = 2;
      } else {
        // Step 3: Approved & Done
        kycStep3.className = 'bento-kyc-step checked active';
        aadhaarLaser.style.display = 'none';
        faceScannerBox.className = 'bento-face-verify-box verified';
        matchPill.style.opacity = '1';
        matchPill.style.transform = 'scale(1)';
        
        kycStep = 0;
      }
    }
    setInterval(animateBentoKYC, 2500);"""

content = content.replace(old_js_kyc_anim, new_js_kyc_anim)


# ── 4. SAVE CHANGES ──
print("Writing changes back to landing2.html...")
with open(landing2_path, 'wb') as f:
    f.write(content.encode('utf-8'))

print("SUCCESS: Aadhaar & KYC Gaps bento widget filled and detailed successfully!")
