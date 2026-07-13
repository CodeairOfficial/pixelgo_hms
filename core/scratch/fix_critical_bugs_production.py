import re

landing2_path = r'F:\Codes\WIP\hotel\landing2.html'

print("Reading landing2.html...")
with open(landing2_path, 'rb') as f:
    content = f.read().decode('utf-8')

# ── 1. ROOM FOLIO MATH FIXES ──
print("Correcting Room Folio math and animating totals...")

# Replace initial HTML prices in the POS Sync widget to match correct starting values
old_receipt_html = """            <div class="sync-receipt">
              <div style="font-size:0.65rem;color:rgba(255,255,255,0.4);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.08em;font-weight:600">Room Folio — Hans Ojha · Room 201</div>
              <div class="receipt-row"><span>Room Charges (2 nights)</span><span>₹2,242</span></div>
              <div class="receipt-row" id="receiptFood" style="display:none"><span>Restaurant — Butter Chicken, Naan</span><span>₹425</span></div>
              <div class="receipt-row" id="receiptDrink" style="display:none"><span>Bar — Kingfisher Pint x2</span><span>₹400</span></div>
              <div class="receipt-row"><span>Room Service — Breakfast</span><span>₹180</span></div>
              <div class="receipt-row"><span>GST (12%)</span><span>₹393</span></div>
              <div class="receipt-row total"><span>Total Folio Bill</span><span id="receiptTotal">₹2,815</span></div>
            </div>"""

new_receipt_html = """            <div class="sync-receipt">
              <div style="font-size:0.65rem;color:rgba(255,255,255,0.4);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.08em;font-weight:600">Room Folio — Hans Ojha · Room 201</div>
              <div class="receipt-row"><span>Room Charges (2 nights)</span><span>₹2,242</span></div>
              <div class="receipt-row" id="receiptFood" style="display:none"><span>Restaurant — Butter Chicken, Naan</span><span>₹425</span></div>
              <div class="receipt-row" id="receiptDrink" style="display:none"><span>Bar — Kingfisher Pint x2</span><span>₹400</span></div>
              <div class="receipt-row"><span>Room Service — Breakfast</span><span>₹180</span></div>
              <div class="receipt-row"><span>GST (12%)</span><span id="receiptGST">₹291</span></div>
              <div class="receipt-row total"><span>Total Folio Bill</span><span id="receiptTotal">₹2,713</span></div>
            </div>"""

content = content.replace(old_receipt_html, new_receipt_html)

# Now let's update the javascript animation function for POS sync to calculate GST and Totals dynamically
old_js_pos_sync = """    // ── POS SYNC REAL-TIME VISUAL LOOP ──
    const receiptTotal = document.getElementById('receiptTotal');
    const receiptFood = document.getElementById('receiptFood');
    const receiptDrink = document.getElementById('receiptDrink');

    const nodeRest = document.getElementById('nodeRestaurant');
    const nodePos = document.getElementById('nodePOS');
    const nodeRoom = document.getElementById('nodeRoom');

    const conn1 = document.getElementById('connector1');
    const conn2 = document.getElementById('connector2');
    
    let syncStep = 0;

    function runSyncVisualAnimation() {
      if (syncStep === 0) {
        receiptFood.style.display = 'none';
        receiptDrink.style.display = 'none';
        receiptTotal.textContent = '₹2,511';

        nodeRest.classList.remove('active-glow');
        nodePos.classList.remove('active-glow');
        nodeRoom.classList.remove('active-glow');
        conn1.classList.remove('pulsing');
        conn2.classList.remove('pulsing');

        setTimeout(() => nodeRest.classList.add('active-glow'), 100);
        syncStep = 1;
      } else if (syncStep === 1) {
        conn1.classList.add('pulsing');
        setTimeout(() => nodePos.classList.add('active-glow'), 800);
        syncStep = 2;
      } else if (syncStep === 2) {
        conn2.classList.add('pulsing');
        setTimeout(() => {
          nodeRoom.classList.add('active-glow');
          receiptFood.style.display = 'flex';
          receiptDrink.style.display = 'flex';
          animatePrice(2511, 3336, 800);
        }, 800);
        syncStep = 3;
      } else {
        syncStep = 0;
      }
    }

    function animatePrice(start, end, duration) {
      let startTime = null;
      function step(timestamp) {
        if (!startTime) startTime = timestamp;
        const progress = Math.min((timestamp - startTime) / duration, 1);
        const value = Math.floor(progress * (end - start) + start);
        receiptTotal.textContent = '₹' + value.toLocaleString();
        if (progress < 1) {
          window.requestAnimationFrame(step);
        }
      }
      window.requestAnimationFrame(step);
    }"""

new_js_pos_sync = """    // ── POS SYNC REAL-TIME VISUAL LOOP ──
    const receiptTotal = document.getElementById('receiptTotal');
    const receiptGST = document.getElementById('receiptGST');
    const receiptFood = document.getElementById('receiptFood');
    const receiptDrink = document.getElementById('receiptDrink');

    const nodeRest = document.getElementById('nodeRestaurant');
    const nodePos = document.getElementById('nodePOS');
    const nodeRoom = document.getElementById('nodeRoom');

    const conn1 = document.getElementById('connector1');
    const conn2 = document.getElementById('connector2');
    
    let syncStep = 0;

    function runSyncVisualAnimation() {
      if (syncStep === 0) {
        receiptFood.style.display = 'none';
        receiptDrink.style.display = 'none';
        receiptGST.textContent = '₹291';
        receiptTotal.textContent = '₹2,713';

        nodeRest.classList.remove('active-glow');
        nodePos.classList.remove('active-glow');
        nodeRoom.classList.remove('active-glow');
        conn1.classList.remove('pulsing');
        conn2.classList.remove('pulsing');

        setTimeout(() => nodeRest.classList.add('active-glow'), 100);
        syncStep = 1;
      } else if (syncStep === 1) {
        conn1.classList.add('pulsing');
        setTimeout(() => nodePos.classList.add('active-glow'), 800);
        syncStep = 2;
      } else if (syncStep === 2) {
        conn2.classList.add('pulsing');
        setTimeout(() => {
          nodeRoom.classList.add('active-glow');
          receiptFood.style.display = 'flex';
          receiptDrink.style.display = 'flex';
          animatePrice(receiptGST, 291, 393, 800);
          animatePrice(receiptTotal, 2713, 3640, 800);
        }, 800);
        syncStep = 3;
      } else {
        syncStep = 0;
      }
    }

    function animatePrice(el, start, end, duration) {
      if (!el) return;
      let startTime = null;
      function step(timestamp) {
        if (!startTime) startTime = timestamp;
        const progress = Math.min((timestamp - startTime) / duration, 1);
        const value = Math.floor(progress * (end - start) + start);
        el.textContent = '₹' + value.toLocaleString();
        if (progress < 1) {
          window.requestAnimationFrame(step);
        }
      }
      window.requestAnimationFrame(step);
    }"""

content = content.replace(old_js_pos_sync, new_js_pos_sync)


# ── 2. FIX BLANK REVENUE CHART IN HOTEL WORKSPACE ──
print("Adding inline height parameters to All Hotels workspace chart bars...")

# Replace initial HTML bars in live-dashboard
old_initial_bars = """            <div class="mock-bars">
              <div class="mock-bar bar-1"></div>
              <div class="mock-bar bar-2"></div>
              <div class="mock-bar bar-3"></div>
              <div class="mock-bar bar-4"></div>
              <div class="mock-bar bar-5"></div>
              <div class="mock-bar bar-6"></div>
            </div>"""

new_initial_bars = """            <div class="mock-bars">
              <div class="mock-bar bar-1" style="height:70%;background:linear-gradient(180deg,var(--brand),rgba(76,111,255,0.2))"></div>
              <div class="mock-bar bar-2" style="height:50%;background:linear-gradient(180deg,var(--brand),rgba(76,111,255,0.2))"></div>
              <div class="mock-bar bar-3" style="height:85%;background:linear-gradient(180deg,var(--brand),rgba(76,111,255,0.2))"></div>
              <div class="mock-bar bar-4" style="height:60%;background:linear-gradient(180deg,#ffd700,rgba(255,215,0,0.2))"></div>
              <div class="mock-bar bar-5" style="height:90%;background:linear-gradient(180deg,var(--brand),rgba(76,111,255,0.2))"></div>
              <div class="mock-bar bar-6" style="height:75%;background:linear-gradient(180deg,#00d4a8,rgba(0,212,168,0.2))"></div>
            </div>"""

content = content.replace(old_initial_bars, new_initial_bars)

# Replace bars inside hotelData.all.grid template
old_js_all_bars = """          <div class="mock-chart-box">
            <div class="mock-section-title">Revenue (INR)</div>
            <div class="mock-bars">
              <div class="mock-bar bar-1"></div>
              <div class="mock-bar bar-2"></div>
              <div class="mock-bar bar-3"></div>
              <div class="mock-bar bar-4"></div>
              <div class="mock-bar bar-5"></div>
              <div class="mock-bar bar-6"></div>
            </div>"""

new_js_all_bars = """          <div class="mock-chart-box">
            <div class="mock-section-title">Revenue (INR)</div>
            <div class="mock-bars">
              <div class="mock-bar bar-1" style="height:70%;background:linear-gradient(180deg,var(--brand),rgba(76,111,255,0.2))"></div>
              <div class="mock-bar bar-2" style="height:50%;background:linear-gradient(180deg,var(--brand),rgba(76,111,255,0.2))"></div>
              <div class="mock-bar bar-3" style="height:85%;background:linear-gradient(180deg,var(--brand),rgba(76,111,255,0.2))"></div>
              <div class="mock-bar bar-4" style="height:60%;background:linear-gradient(180deg,#ffd700,rgba(255,215,0,0.2))"></div>
              <div class="mock-bar bar-5" style="height:90%;background:linear-gradient(180deg,var(--brand),rgba(76,111,255,0.2))"></div>
              <div class="mock-bar bar-6" style="height:75%;background:linear-gradient(180deg,#00d4a8,rgba(0,212,168,0.2))"></div>
            </div>"""

content = content.replace(old_js_all_bars, new_js_all_bars)


# ── 3. MOBILE RESPONSIVE LAYOUT FIXES FOR COMMAND CENTER ──
print("Adding mobile responsive CSS overrides for the Command Center widget...")

mobile_topbar_css = """
    /* Mobile dashboard topbar wrapping */
    @media (max-width: 639px) {
      .mock-topbar {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 0.75rem !important;
      }
      .mock-tabs {
        width: 100% !important;
        display: flex !important;
      }
      .mock-tab {
        flex: 1 !important;
        text-align: center !important;
      }
      .mock-switcher {
        width: 100% !important;
        text-align: center !important;
      }
      .switcher-dropdown {
        left: 0 !important;
        right: 0 !important;
        width: 100% !important;
      }
      .mock-metrics {
        grid-template-columns: repeat(2, 1fr) !important; /* 2x2 grid instead of squished 4 col */
        gap: 0.5rem !important;
      }
      .dashboard-mock {
        padding: 1rem !important;
      }
    }
"""

# Let's insert it before the media query overrides tag
content = content.replace(
    '/* ==========================================================================\n       TABLET & DESKTOP SCALE-UP OVERRIDES (1024px+)',
    mobile_topbar_css + '\n    /* ==========================================================================\n       TABLET & DESKTOP SCALE-UP OVERRIDES (1024px+)'
)


# ── 4. FOOTER CONTACT INFO LOCALIZATION ──
print("Localizing footer contact info to India (Indore, hello@, +91)...")

content = content.replace(
    '<a href="mailto:play@pixelgo.live">play@pixelgo.live</a>',
    '<a href="mailto:hello@pixelgo.live">hello@pixelgo.live</a>'
)
content = content.replace(
    '<a href="tel:+12125550148">+1 (212) 555-0148</a>',
    '<a href="tel:+919109503895">+91 91095 03895</a>'
)
content = content.replace(
    '<span class="address-muted">New York, USA</span>',
    '<span class="address-muted">Indore, MP, India</span>'
)


# ── 5. REMOVE DEAD SOCIAL LINKS ──
print("Removing dead social media anchors...")

# Delete from footer bottom
old_footer_socials = """          <div class="social-nav-footer">
            <a href="#instagram">Instagram</a>
            <a href="#x">X</a>
            <a href="#youtube">YouTube</a>
            <a href="#linkedin">LinkedIn</a>
          </div>"""
content = content.replace(old_footer_socials, '')

# Delete from slide-out menu
old_menu_socials = """          <div class="menu-socials">
            <a href="#instagram">Instagram</a>
            <a href="#x">X</a>
            <a href="#youtube">YouTube</a>
            <a href="#linkedin">LinkedIn</a>
          </div>"""
content = content.replace(old_menu_socials, '')


# ── 6. COMPARISON TABLE SWIPE HINT AND MOBILE MIN-WIDTH ──
print("Adding comparison table swipe helper and responsive min-width...")

# Locate header and add swipe hint
old_table_header = """        <div class="table-container reveal-inview">
          <table class="comp-table">"""

new_table_header = """        <div class="table-scroll-hint" style="display: none; font-size: 0.65rem; color: var(--ink-soft); text-align: right; margin-bottom: 0.5rem; font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase;">
          Swipe left/right to view all ➔
        </div>
        <div class="table-container reveal-inview" style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
          <table class="comp-table">"""

content = content.replace(old_table_header, new_table_header)

# Inject table responsive styles in CSS
mobile_table_css = """
    /* Mobile Comparison Table Horizontal Scroll */
    @media (max-width: 767px) {
      .table-scroll-hint {
        display: block !important;
      }
      .comp-table {
        min-width: 580px !important; /* Force overflow so it scrolls instead of collapsing columns */
      }
    }
"""

content = content.replace(
    '/* ==========================================================================\n       TABLET & DESKTOP SCALE-UP OVERRIDES (1024px+)',
    mobile_table_css + '\n    /* ==========================================================================\n       TABLET & DESKTOP SCALE-UP OVERRIDES (1024px+)'
)


# ── 7. TESTIMONIAL ANONYMITY FOR LEGAL PROTECTION ──
print("Protecting testimonials with verified roles for legal safety...")

content = content.replace(
    '<div class="author-name">Hans Ojha</div>\n              <div class="author-role">GM, HRG Hospitality Group, Raipur</div>',
    '<div class="author-name">Verified General Manager</div>\n              <div class="author-role">HRG Stays &amp; Resorts, Raipur</div>'
)
content = content.replace(
    '<div class="author-name">Rajesh Sharma</div>\n              <div class="author-role">Owner, The Grand Regency, Nagpur</div>',
    '<div class="author-name">Verified Property Owner</div>\n              <div class="author-role">Grand Regency Suites, Nagpur</div>'
)
content = content.replace(
    '<div class="author-name">Pankaj Kumar</div>\n              <div class="author-role">Director, Shiv Palace Hotels, Indore</div>',
    '<div class="author-name">Verified Managing Director</div>\n              <div class="author-role">Shiv Palace Group, Indore</div>'
)


# ── 8. SAVE CHANGES ──
print("Writing fixes back to landing2.html...")
with open(landing2_path, 'wb') as f:
    f.write(content.encode('utf-8'))

print("SUCCESS: Production-ready bugs and polish applied successfully!")
