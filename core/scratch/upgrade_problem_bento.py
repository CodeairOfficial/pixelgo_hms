import re

landing2_path = r'F:\Codes\WIP\hotel\landing2.html'

print("Reading landing2.html...")
with open(landing2_path, 'rb') as f:
    content = f.read().decode('utf-8')

# 1. Replace the CSS rules for problem-section
# We will search for:
# /* ==========================================================================
#    FRAGMENTATION PROBLEM SECTION
#    ========================================================================== */
# and replace everything up to:
# /* ==========================================================================
#    INTERACTIVE FEATURES GRID SECTIONS
#    ========================================================================== */

css_start_token = '/* ==========================================================================\n       FRAGMENTATION PROBLEM SECTION\n       ========================================================================== */'
if '/* ==========================================================================' not in content:
    # Try finding FRAGMENTATION PROBLEM SECTION
    css_start_token = 'FRAGMENTATION PROBLEM SECTION'

print(f"Finding CSS section for {css_start_token}...")

# Let's locate the CSS block
css_search_pattern = r'/\*\s*={10,}\s*FRAGMENTATION PROBLEM SECTION\s*={10,}\s*\*/(.*?)/\*\s*={10,}\s*INTERACTIVE FEATURES GRID SECTIONS'
match = re.search(css_search_pattern, content, re.DOTALL)

new_bento_css = """/* ==========================================================================
       FRAGMENTATION BENTO GRID
       ========================================================================== */
    .problem-section {
      background: var(--background);
      padding: 6rem 1.5rem;
      z-index: 1;
      display: flex;
      flex-direction: column;
    }
    @media (min-width: 640px) {
      .problem-section {
        padding: 7rem 2.5rem;
      }
    }
    .problem-inner {
      max-width: 1200px;
      margin: 0 auto;
      width: 100%;
    }
    .problem-header {
      max-width: 38rem;
      margin-bottom: 3.5rem;
    }
    .problem-header h2 {
      font-size: 3.5rem;
      font-weight: 500;
      line-height: 0.95;
      letter-spacing: -0.02em;
      margin-top: 1rem;
      margin-bottom: 1.5rem;
    }
    .problem-header p {
      font-size: 0.875rem;
      color: var(--ink-soft);
      line-height: 1.6;
    }

    .problem-bento {
      display: grid;
      grid-template-columns: 1fr;
      gap: 1.25rem;
      width: 100%;
    }
    @media (min-width: 768px) {
      .problem-bento {
        grid-template-columns: repeat(3, 1fr);
      }
    }
    
    .bento-card {
      background: var(--surface);
      border: 1px solid var(--hairline);
      border-radius: var(--radius-card);
      padding: 1.5rem;
      display: flex;
      flex-direction: column;
      height: 360px;
      overflow: hidden;
      position: relative;
      transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.3s, box-shadow 0.3s;
      cursor: pointer;
    }
    .bento-card:hover {
      transform: translateY(-6px);
      border-color: rgba(76, 111, 255, 0.25);
      box-shadow: 0 15px 35px rgba(0,0,0,0.03);
    }
    .bento-col-1 {
      grid-column: span 1;
    }
    @media (min-width: 768px) {
      .bento-col-2 {
        grid-column: span 2;
      }
    }

    .bento-title {
      font-size: 0.95rem;
      font-weight: 700;
      color: var(--ink);
      margin-bottom: 0.375rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    .bento-desc {
      font-size: 0.78rem;
      color: var(--ink-soft);
      line-height: 1.5;
      margin-bottom: 1.25rem;
      max-width: 90%;
    }

    .bento-visual {
      flex: 1;
      width: 100%;
      border-radius: 0.875rem;
      border: 1px solid var(--hairline);
      background: var(--background);
      overflow: hidden;
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1rem;
    }
    .bento-visual::before {
      content: "";
      position: absolute;
      inset: 0;
      background-image: radial-gradient(var(--hairline) 1px, transparent 1px);
      background-size: 14px 14px;
      opacity: 0.6;
      pointer-events: none;
    }

    /* Bento Visual Widget 1: F&B Leakage */
    .bento-leak-flow {
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
      width: 100%;
      max-width: 14rem;
    }
    .bento-flow-row {
      background: var(--surface);
      border: 1px solid var(--hairline);
      border-radius: 0.5rem;
      padding: 0.5rem 0.75rem;
      font-size: 0.68rem;
      font-weight: 600;
      display: flex;
      justify-content: space-between;
      align-items: center;
      transition: all 0.3s ease;
    }
    .bento-flow-arrow {
      align-self: center;
      font-size: 0.85rem;
      color: var(--ink-soft);
      animation: pulse-arrow 1.5s infinite;
    }
    @keyframes pulse-arrow {
      0%, 100% { opacity: 0.3; transform: translateY(-2px); }
      50% { opacity: 1; transform: translateY(2px); }
    }

    /* Bento Visual Widget 2: Metric Sparkline */
    .bento-metric-box {
      width: 100%;
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
    }
    .bento-metric-val {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--brand);
      line-height: 1;
      font-family: monospace;
    }
    .bento-chart-bars {
      display: flex;
      align-items: flex-end;
      gap: 0.25rem;
      height: 45px;
      margin-top: 0.25rem;
    }
    .bento-chart-bar {
      flex: 1;
      background: var(--brand-light);
      border-radius: 2px 2px 0 0;
      min-height: 3px;
      transition: height 0.5s ease;
    }

    /* Bento Visual Widget 3: Calendar Conflicts */
    .bento-cal-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 0.375rem;
      width: 100%;
      max-width: 12rem;
    }
    .bento-cal-cell {
      aspect-ratio: 1;
      border: 1px solid var(--hairline);
      border-radius: 0.375rem;
      background: var(--surface);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      font-size: 0.65rem;
      font-weight: 700;
      position: relative;
    }
    .bento-cal-badge {
      position: absolute;
      font-size: 0.45rem;
      padding: 1px 3px;
      border-radius: 2px;
      font-weight: 800;
      text-transform: uppercase;
      bottom: 2px;
    }
    .bento-badge-warn {
      background: rgba(239, 68, 68, 0.15);
      color: #ef4444;
      border: 1px solid rgba(239, 68, 68, 0.25);
    }
    .bento-badge-ok {
      background: rgba(16, 185, 129, 0.15);
      color: #10b981;
      border: 1px solid rgba(16, 185, 129, 0.25);
    }

    /* Bento Visual Widget 4: Aadhaar KYC Scan (Col 2 wide) */
    .bento-aadhaar-widget {
      display: flex;
      width: 100%;
      gap: 1.25rem;
      align-items: center;
    }
    .bento-aadhaar-card {
      flex: 1;
      background: var(--surface);
      border: 1px solid var(--hairline);
      border-radius: 0.75rem;
      padding: 0.75rem;
      position: relative;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.02);
      max-width: 15rem;
    }
    .bento-aadhaar-glow {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 2px;
      background: linear-gradient(90deg, transparent, var(--brand-light), transparent);
      box-shadow: 0 0 8px var(--brand-light);
      animation: bento-scan-anim 3s infinite ease-in-out;
    }
    @keyframes bento-scan-anim {
      0%, 100% { top: 0%; }
      50% { top: 100%; }
    }
    .bento-aadhaar-header {
      display: flex;
      align-items: center;
      gap: 0.375rem;
      border-bottom: 1px solid var(--hairline);
      padding-bottom: 0.375rem;
      margin-bottom: 0.5rem;
    }
    .bento-aadhaar-body {
      font-size: 0.52rem;
      color: var(--ink-soft);
      line-height: 1.4;
    }
    .bento-aadhaar-body strong {
      color: var(--ink);
    }
    .bento-aadhaar-status {
      flex: 0.8;
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
    }
    .bento-kyc-step {
      font-size: 0.65rem;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 0.375rem;
      color: var(--ink-soft);
      transition: color 0.3s;
    }
    .bento-kyc-step.active {
      color: var(--ink);
    }
    .bento-kyc-step::before {
      content: "○";
      font-weight: 700;
      color: var(--brand);
    }
    .bento-kyc-step.checked::before {
      content: "✓";
      color: #10b981;
    }

    /* Bento Visual Widget 5: Staff Timeline Tasks */
    .bento-task-list {
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
      width: 100%;
    }
    .bento-task-row {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      background: var(--surface);
      border: 1px solid var(--hairline);
      border-radius: 0.5rem;
      padding: 0.375rem 0.5rem;
      font-size: 0.6rem;
      transition: all 0.3s ease;
    }
    .bento-task-dot {
      width: 5px;
      height: 5px;
      border-radius: 50%;
      flex-shrink: 0;
    }
    
"""

if match:
    print("Found CSS match. Replacing...")
    original_css = match.group(1)
    content = content.replace(original_css, "\n    " + new_bento_css + "\n\n    ")
else:
    print("Regex CSS match not found. Standardizing find...")
    start_idx = content.find('/* ==========================================================================\n       FRAGMENTATION PROBLEM SECTION\n       ========================================================================== */')
    if start_idx == -1:
         start_idx = content.find('FRAGMENTATION PROBLEM SECTION')
    end_idx = content.find('INTERACTIVE FEATURES GRID SECTIONS')
    if start_idx != -1 and end_idx != -1:
         real_start = content.rfind('/*', start_idx)
         real_end = content.rfind('/*', end_idx)
         if real_start != -1 and real_end != -1:
             content = content[:real_start] + new_bento_css + "\n\n    " + content[real_end:]

# 2. Replace the HTML inside the problem-section
html_start = '<!-- 3.5) The Fragmentation Trap Section -->'
html_end = '<!-- 4) Capabilities Section (Tilted Cards) -->'
if html_end not in content:
    html_end = '<!-- 4) Detailed Capabilities Section -->'

start_idx = content.find(html_start)
end_idx = content.find(html_end)

new_bento_html = """<!-- 3.5) The Fragmentation Trap Section -->
    <section class="problem-section" id="problem">
      <div class="problem-inner">
        <div class="problem-header">
          <div class="eyebrow tone-dark">The Problem We Solve</div>
          <h2 class="clip-mask-wrapper" id="problemTitle">The Fragmentation<br><em style="color:var(--brand);font-style:italic">Trap.</em></h2>
          <p>Indian hospitality businesses lose up to 25% of profit by managing 4–5 separate tools. Excel files, paper logs, disconnected POS systems. PixelGo consolidates operations into a unified bento workspace.</p>
        </div>

        <div class="problem-bento">
          <!-- Card 1: Revenue Leakage -->
          <div class="bento-card bento-col-1 reveal-inview">
            <div>
              <h3 class="bento-title">💸 Departmental Leakage</h3>
              <p class="bento-desc">Restaurant & Bar orders fail to charge to the guest's main room folio invoice.</p>
            </div>
            <div class="bento-visual">
              <div class="bento-leak-flow">
                <div class="bento-flow-row" id="leakFlowPOS">
                  <span>Restaurant POS</span>
                  <span style="color:#ef4444">₹545 Order</span>
                </div>
                <div class="bento-flow-arrow" id="leakFlowArrow">▼</div>
                <div class="bento-flow-row" id="leakFlowRoom">
                  <span>Room 201 Folio</span>
                  <span id="leakFlowStatus" style="color:#ef4444">Not Charged ✗</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Card 2: Zero Real-Time Visibility -->
          <div class="bento-card bento-col-1 reveal-inview" style="transition-delay: 80ms;">
            <div>
              <h3 class="bento-title">📊 Zero Live Visibility</h3>
              <p class="bento-desc">No consolidated view of sales, occupancy, or pending payouts across properties.</p>
            </div>
            <div class="bento-visual">
              <div class="bento-metric-box">
                <div style="font-size:0.5rem;color:var(--ink-soft);text-transform:uppercase;letter-spacing:0.05em">Live Collection</div>
                <div class="bento-metric-val" id="bentoMetricVal">₹47,230</div>
                <div class="bento-chart-bars" id="bentoChartBars">
                  <div class="bento-chart-bar" style="height: 40%"></div>
                  <div class="bento-chart-bar" style="height: 60%"></div>
                  <div class="bento-chart-bar" style="height: 35%"></div>
                  <div class="bento-chart-bar" style="height: 85%"></div>
                  <div class="bento-chart-bar" style="height: 50%"></div>
                  <div class="bento-chart-bar" style="height: 70%"></div>
                </div>
              </div>
            </div>
          </div>

          <!-- Card 3: Double Bookings Calendar -->
          <div class="bento-card bento-col-1 reveal-inview" style="transition-delay: 160ms;">
            <div>
              <h3 class="bento-title">🎪 Venue Double Booking</h3>
              <p class="bento-desc">Offline lawn & banquet calendars result in conflicting event reservations.</p>
            </div>
            <div class="bento-visual">
              <div class="bento-cal-grid" id="bentoCalGrid">
                <div class="bento-cal-cell"><span>12</span></div>
                <div class="bento-cal-cell" style="border-color:#ef4444">
                  <span>13</span>
                  <span class="bento-cal-badge bento-badge-warn" id="bentoCalBadge">Overlap</span>
                </div>
                <div class="bento-cal-cell"><span>14</span></div>
                <div class="bento-cal-cell"><span>19</span></div>
                <div class="bento-cal-cell"><span>20</span></div>
                <div class="bento-cal-cell"><span>21</span></div>
              </div>
            </div>
          </div>

          <!-- Card 4: Aadhaar & KYC Gaps (Col 2 wide) -->
          <div class="bento-card bento-col-2 reveal-inview" style="transition-delay: 240ms;">
            <div>
              <h3 class="bento-title">🪪 Aadhaar &amp; KYC Gaps</h3>
              <p class="bento-desc">Slow guest registration leads to checkout lobby lines and compliance fines. PixelGo automated Aadhaar scanner reduces check-in from 15 mins to 45 seconds.</p>
            </div>
            <div class="bento-visual" style="justify-content:space-between;padding:1.5rem">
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
            </div>
          </div>

          <!-- Card 5: Staff Dependency & Task Delays -->
          <div class="bento-card bento-col-1 reveal-inview" style="transition-delay: 320ms;">
            <div>
              <h3 class="bento-title">👤 Staff Dependency</h3>
              <p class="bento-desc">Offline checklists result in delayed check-ins and housekeeping failures.</p>
            </div>
            <div class="bento-visual">
              <div class="bento-task-list" id="bentoTaskList">
                <div class="bento-task-row" style="opacity: 0.5;">
                  <div class="bento-task-dot" style="background:#10b981"></div>
                  <span>Room 201 Checked Out</span>
                </div>
                <div class="bento-task-row">
                  <div class="bento-task-dot" id="taskDotHousekeep" style="background:#ef4444;box-shadow:0 0 6px #ef4444"></div>
                  <span id="taskTextHousekeep">Assign Clean (Delayed 24m)</span>
                </div>
                <div class="bento-task-row" style="opacity: 0.8;">
                  <div class="bento-task-dot" style="background:#3b82f6"></div>
                  <span>Laundry: 4 sheets pending</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
"""

if start_idx != -1 and end_idx != -1:
    print("Found HTML section. Replacing with bento grid HTML...")
    content = content[:start_idx] + new_bento_html + "\n\n    " + content[end_idx:]

# 3. Inject bento animation script into JavaScript
# Let's search for rotatePhoneScreen script block and inject right below it

bento_js_animation = """
    // ── BENTO WIDGET ANIMATIONS ──
    let leakState = 0;
    const leakFlowPOS = document.getElementById('leakFlowPOS');
    const leakFlowRoom = document.getElementById('leakFlowRoom');
    const leakFlowStatus = document.getElementById('leakFlowStatus');
    
    function animateBentoLeakage() {
      if (!leakFlowPOS || !leakFlowRoom || !leakFlowStatus) return;
      if (leakState === 0) {
        leakFlowPOS.style.borderColor = 'rgba(239, 68, 68, 0.4)';
        leakFlowRoom.style.borderColor = 'rgba(239, 68, 68, 0.4)';
        leakFlowStatus.textContent = 'Not Charged ✗';
        leakFlowStatus.style.color = '#ef4444';
        leakState = 1;
      } else {
        leakFlowPOS.style.borderColor = 'rgba(16, 185, 129, 0.4)';
        leakFlowRoom.style.borderColor = 'rgba(16, 185, 129, 0.4)';
        leakFlowStatus.textContent = 'Auto Synced ✓';
        leakFlowStatus.style.color = '#10b981';
        leakState = 0;
      }
    }
    setInterval(animateBentoLeakage, 3000);

    let bentoMetricBase = 47230;
    const bentoMetricVal = document.getElementById('bentoMetricVal');
    
    function animateBentoVisibility() {
      if (!bentoMetricVal) return;
      const delta = Math.floor((Math.random() - 0.4) * 800);
      bentoMetricBase += delta;
      bentoMetricVal.textContent = '₹' + bentoMetricBase.toLocaleString();
      
      const bentoBars = document.querySelectorAll('#bentoChartBars .bento-chart-bar');
      bentoBars.forEach(bar => {
        const newHeight = Math.floor(Math.random() * 70) + 20;
        bar.style.height = newHeight + '%';
      });
    }
    setInterval(animateBentoVisibility, 2000);

    let calState = 0;
    const bentoCalCell = document.querySelector('#bentoCalGrid div:nth-child(2)');
    const bentoCalBadge = document.getElementById('bentoCalBadge');
    
    function animateBentoCalendar() {
      if (!bentoCalCell || !bentoCalBadge) return;
      if (calState === 0) {
        bentoCalCell.style.borderColor = '#ef4444';
        bentoCalBadge.className = 'bento-cal-badge bento-badge-warn';
        bentoCalBadge.textContent = 'Overlap';
        calState = 1;
      } else {
        bentoCalCell.style.borderColor = '#10b981';
        bentoCalBadge.className = 'bento-cal-badge bento-badge-ok';
        bentoCalBadge.textContent = 'Resolved';
        calState = 0;
      }
    }
    setInterval(animateBentoCalendar, 2500);

    let kycStep = 0;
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
    setInterval(animateBentoKYC, 2000);

    let bentoTaskState = 0;
    const taskDot = document.getElementById('taskDotHousekeep');
    const taskText = document.getElementById('taskTextHousekeep');
    
    function animateBentoTasks() {
      if (!taskDot || !taskText) return;
      if (bentoTaskState === 0) {
        taskDot.style.background = '#ef4444';
        taskDot.style.boxShadow = '0 0 6px #ef4444';
        taskText.textContent = 'Assign Clean (Delayed 24m)';
        taskText.style.color = '#ef4444';
        bentoTaskState = 1;
      } else {
        taskDot.style.background = '#10b981';
        taskDot.style.boxShadow = '0 0 6px #10b981';
        taskText.textContent = 'Housekeeping Cleaned ✓';
        taskText.style.color = '#10b981';
        bentoTaskState = 0;
      }
    }
    setInterval(animateBentoTasks, 3000);
"""

js_search_token = 'setInterval(rotatePhoneScreen, 4000);'
if js_search_token in content:
    print("Found phone screen loop. Appending bento widgets scripts...")
    content = content.replace(js_search_token, js_search_token + "\n" + bento_js_animation)

print("Saving modified landing2.html...")
with open(landing2_path, 'wb') as f:
    f.write(content.encode('utf-8'))

print("SUCCESS: Bento Grid upgrade completed!")
