import re
import os

# Define paths
landing2_path = r'F:\Codes\WIP\hotel\landing2.html'
landing_scratch_path = r'C:\Users\sunmu\.gemini\antigravity\brain\13abd113-5b12-4269-9555-c4d2f7c57da0\scratch\landing.html'

print("Reading files...")
with open(landing2_path, 'r', encoding='utf-8') as f:
    landing2_content = f.read()

with open(landing_scratch_path, 'r', encoding='utf-8') as f:
    landing_content = f.read()

# Let's extract the widgets style blocks from landing.html
# We want: marquee, dashboard-mock, booking-engine-vis, pos-sync-vis, vendor-vis, comp-table, phone-frame, etc.
# Rather than parsing, we will construct clean CSS styles in landing2.html that integrate nicely.
# We'll use Onest typography and match colors to landing2.html CSS variables:
# --brand, --brand-deep, --brand-light, --ink, --ink-soft, --hairline, --surface

additional_styles = """
    /* ==========================================================================
       WEBGL CANVAS
       ========================================================================== */
    #webgl-canvas {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      z-index: -10;
      pointer-events: none;
      opacity: 0.22;
      transition: opacity 1s ease;
    }
    
    /* ==========================================================================
       MARQUEE RIBBON
       ========================================================================== */
    .marquee-wrap {
      width: 100%;
      overflow: hidden;
      background: var(--brand-deep);
      color: #ffffff;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      padding: 1rem 0;
      position: relative;
      z-index: 5;
    }
    .marquee-track {
      display: flex;
      width: max-content;
      animation: marquee-scroll 32s linear infinite;
    }
    .marquee-track:hover {
      animation-play-state: paused;
    }
    .marquee-item {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 0 2rem;
      white-space: nowrap;
      font-size: 0.85rem;
      font-weight: 500;
      letter-spacing: 0.02em;
    }
    .marquee-item strong {
      color: var(--brand-light);
    }
    .marq-dot {
      width: 0.375rem;
      height: 0.375rem;
      border-radius: var(--radius-pill);
      background: var(--brand-light);
      box-shadow: 0 0 8px var(--brand-light);
    }
    @keyframes marquee-scroll {
      from { transform: translateX(0); }
      to { transform: translateX(-50%); }
    }

    /* ==========================================================================
       INTERACTIVE DASHBOARD WIDGET & SECTION
       ========================================================================== */
    .dashboard-section {
      background: var(--brand-deep);
      color: #ffffff;
      border-radius: var(--radius-card-lg);
      padding: 5rem 1.5rem;
      position: relative;
      overflow: hidden;
      z-index: 1;
      display: grid;
      grid-template-columns: 1fr;
      gap: 3rem;
    }
    @media (min-width: 1024px) {
      .dashboard-section {
        grid-template-columns: 1.1fr 1.3fr;
        padding: 6rem 2.5rem;
        align-items: center;
      }
    }
    
    .dashboard-intro {
      max-width: 28rem;
    }
    .dashboard-intro h2 {
      font-size: 3rem;
      font-weight: 500;
      line-height: 0.95;
      letter-spacing: -0.02em;
      margin-top: 1rem;
      margin-bottom: 1.5rem;
    }
    .dashboard-intro p {
      font-size: 0.875rem;
      color: rgba(255, 255, 255, 0.7);
      line-height: 1.6;
      margin-bottom: 2rem;
    }

    .dashboard-mock {
      background: rgba(15, 23, 51, 0.75);
      border: 1px solid rgba(76, 111, 255, 0.25);
      border-radius: var(--radius-card);
      padding: 1.25rem;
      width: 100%;
      max-width: 32.5rem;
      backdrop-filter: blur(12px);
      box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.05);
      justify-self: center;
    }
    .mock-topbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 1rem;
    }
    .mock-tabs {
      display: flex;
      gap: 0.375rem;
    }
    .mock-tab {
      padding: 0.375rem 0.75rem;
      border-radius: 0.375rem;
      font-size: 0.7rem;
      font-weight: 600;
      cursor: pointer;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      transition: background 0.3s, color 0.3s;
    }
    .mock-tab.active {
      background: var(--brand);
      color: #ffffff;
    }
    .mock-tab:not(.active) {
      background: rgba(255, 255, 255, 0.05);
      color: rgba(255, 255, 255, 0.6);
    }
    .mock-tab:not(.active):hover {
      background: rgba(255, 255, 255, 0.1);
      color: #ffffff;
    }
    
    .mock-switcher {
      position: relative;
      padding: 0.375rem 0.75rem;
      border: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 0.375rem;
      font-size: 0.68rem;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.7);
      background: rgba(255, 255, 255, 0.04);
      cursor: pointer;
      user-select: none;
    }
    .switcher-dropdown {
      display: none;
      position: absolute;
      right: 0;
      top: calc(100% + 6px);
      background: #0d1226;
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 0.5rem;
      width: 140px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
      z-index: 200;
      overflow: hidden;
    }
    .switcher-dropdown.show {
      display: block;
    }
    .switcher-item {
      padding: 0.5rem 0.75rem;
      font-size: 0.72rem;
      color: rgba(255, 255, 255, 0.6);
      text-align: left;
      cursor: pointer;
      transition: all 0.2s;
    }
    .switcher-item:hover {
      background: rgba(255, 255, 255, 0.05);
      color: #ffffff;
    }
    .switcher-item.active {
      color: var(--brand-light);
      background: rgba(255, 255, 255, 0.03);
      font-weight: 600;
    }

    .mock-metrics {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 0.5rem;
      margin-bottom: 0.875rem;
    }
    .mock-metric {
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid rgba(255, 255, 255, 0.06);
      border-radius: 0.625rem;
      padding: 0.625rem 0.5rem;
      text-align: center;
    }
    .mock-metric-num {
      font-size: 1.125rem;
      font-weight: 700;
      line-height: 1.1;
    }
    .mock-metric-lbl {
      font-size: 0.55rem;
      color: rgba(255, 255, 255, 0.5);
      margin-top: 0.25rem;
      line-height: 1.2;
    }
    .m-blue { color: var(--brand-light); }
    .m-green { color: #00d4a8; }
    .m-gold { color: #ffd700; }
    .m-red { color: #ff6b8a; }

    .mock-grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 0.625rem;
    }
    @media (min-width: 640px) {
      .mock-grid {
        grid-template-columns: 1.4fr 1fr;
      }
    }
    .mock-section-title {
      font-size: 0.6rem;
      color: rgba(255, 255, 255, 0.5);
      font-weight: 600;
      margin-bottom: 0.5rem;
      text-transform: uppercase;
      letter-spacing: 0.08em;
    }
    .mock-bookings {
      background: rgba(255, 255, 255, 0.02);
      border: 1px solid rgba(255, 255, 255, 0.06);
      border-radius: 0.625rem;
      padding: 0.75rem;
    }
    .mock-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0.375rem 0;
      border-bottom: 1px solid rgba(255, 255, 255, 0.04);
    }
    .mock-row:last-child {
      border: none;
    }
    .mock-row-name {
      font-size: 0.68rem;
      font-weight: 600;
      color: #ffffff;
    }
    .mock-row-sub {
      font-size: 0.58rem;
      color: rgba(255, 255, 255, 0.5);
    }
    .mock-tag {
      font-size: 0.52rem;
      padding: 1px 5px;
      border-radius: 3px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.02em;
      display: inline-block;
    }
    .tag-daily {
      background: rgba(76, 111, 255, 0.15);
      color: var(--brand-light);
      border: 1px solid rgba(76, 111, 255, 0.2);
    }
    .tag-monthly {
      background: rgba(0, 212, 168, 0.12);
      color: #00d4a8;
      border: 1px solid rgba(0, 212, 168, 0.2);
    }
    .tag-hourly {
      background: rgba(255, 215, 0, 0.12);
      color: #ffd700;
      border: 1px solid rgba(255, 215, 0, 0.2);
    }
    .mock-amount {
      font-size: 0.68rem;
      color: #ffffff;
      font-weight: 600;
    }

    .mock-chart-box {
      background: rgba(255, 255, 255, 0.02);
      border: 1px solid rgba(255, 255, 255, 0.06);
      border-radius: 0.625rem;
      padding: 0.75rem;
    }
    .mock-bars {
      display: flex;
      align-items: flex-end;
      gap: 0.375rem;
      height: 60px;
      margin-top: 0.5rem;
    }
    .mock-bar {
      flex: 1;
      border-radius: 2px 2px 0 0;
      min-height: 4px;
      transition: height 0.5s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .bar-1 { background: linear-gradient(180deg, var(--brand), rgba(76,111,255,0.2)); height: 70%; }
    .bar-2 { background: linear-gradient(180deg, var(--brand), rgba(76,111,255,0.2)); height: 50%; }
    .bar-3 { background: linear-gradient(180deg, var(--brand), rgba(76,111,255,0.2)); height: 85%; }
    .bar-4 { background: linear-gradient(180deg, #ffd700, rgba(255,215,0,0.2)); height: 60%; }
    .bar-5 { background: linear-gradient(180deg, var(--brand), rgba(76,111,255,0.2)); height: 90%; }
    .bar-6 { background: linear-gradient(180deg, #00d4a8, rgba(0,212,168,0.2)); height: 75%; }
    
    .mock-chart-labels {
      display: flex;
      gap: 0.375rem;
      margin-top: 0.375rem;
    }
    .mock-chart-labels span {
      flex: 1;
      text-align: center;
      font-size: 0.52rem;
      color: rgba(255, 255, 255, 0.4);
    }

    .mock-status-row {
      display: grid;
      grid-template-columns: 1fr;
      gap: 0.375rem;
      margin-top: 0.625rem;
    }
    @media (min-width: 480px) {
      .mock-status-row {
        grid-template-columns: repeat(3, 1fr);
      }
    }
    .mock-status {
      background: rgba(255, 255, 255, 0.02);
      border: 1px solid rgba(255, 255, 255, 0.06);
      border-radius: 0.5rem;
      padding: 0.5rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    .status-dot {
      width: 0.375rem;
      height: 0.375rem;
      border-radius: 50%;
      flex-shrink: 0;
    }
    .dot-green { background: #00d4a8; box-shadow: 0 0 6px #00d4a8; }
    .dot-blue { background: var(--brand-light); box-shadow: 0 0 6px var(--brand-light); }
    .dot-gold { background: #ffd700; box-shadow: 0 0 6px #ffd700; }
    
    .mock-status-text {
      font-size: 0.58rem;
      color: rgba(255, 255, 255, 0.5);
      line-height: 1.3;
    }
    .mock-status-text strong {
      color: #ffffff;
      display: block;
      font-size: 0.65rem;
      font-weight: 600;
    }

    /* ==========================================================================
       FRAGMENTATION PROBLEM SECTION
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
    .problem-grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 3.5rem;
      margin-top: 3.5rem;
    }
    @media (min-width: 1024px) {
      .problem-grid {
        grid-template-columns: 1.1fr 1.3fr;
        align-items: flex-start;
      }
    }
    .problem-left {
      max-width: 32rem;
    }
    .problem-left h2 {
      font-size: 3rem;
      font-weight: 500;
      line-height: 0.95;
      letter-spacing: -0.02em;
      margin-top: 1rem;
      margin-bottom: 1.5rem;
    }
    .problem-left p {
      font-size: 0.875rem;
      color: var(--ink-soft);
      line-height: 1.6;
      margin-bottom: 2rem;
    }
    .problem-stat {
      border: 1px solid var(--hairline);
      border-radius: var(--radius-card);
      padding: 1.5rem;
      background: var(--surface);
      display: flex;
      gap: 1.25rem;
      align-items: flex-start;
      box-shadow: 0 10px 30px rgba(0,0,0,0.02);
    }
    .problem-stat-num {
      font-size: 2rem;
      font-weight: 700;
      color: var(--brand);
      line-height: 1;
    }
    .problem-stat-text {
      font-size: 0.82rem;
      color: var(--ink-soft);
      line-height: 1.6;
    }
    .problem-stat-text strong {
      color: var(--ink);
      display: block;
      margin-bottom: 0.375rem;
      font-size: 0.875rem;
    }

    .problem-right {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }
    .pain-card {
      background: var(--surface);
      border: 1px solid var(--hairline);
      border-radius: var(--radius-card);
      padding: 1.5rem;
      display: flex;
      gap: 1.25rem;
      align-items: flex-start;
      transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s;
      cursor: pointer;
    }
    .pain-card:hover {
      transform: translateY(-4px) rotate(0.5deg);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.04);
      border-color: rgba(76, 111, 255, 0.2);
    }
    .pain-icon {
      width: 3rem;
      height: 3rem;
      border-radius: 0.75rem;
      display: grid;
      place-items: center;
      font-size: 1.25rem;
      flex-shrink: 0;
    }
    .pi-1 { background: rgba(76, 111, 255, 0.1); color: var(--brand); }
    .pi-2 { background: rgba(255, 215, 0, 0.1); color: #ffd700; }
    .pi-3 { background: rgba(0, 212, 168, 0.1); color: #00d4a8; }
    
    .pain-body h4 {
      font-size: 0.95rem;
      font-weight: 600;
      color: var(--ink);
      margin-bottom: 0.375rem;
    }
    .pain-body p {
      font-size: 0.78rem;
      color: var(--ink-soft);
      line-height: 1.55;
    }

    /* ==========================================================================
       INTERACTIVE FEATURES GRID SECTIONS
       ========================================================================== */
    .interactive-feature-section {
      background: var(--background);
      padding: 5rem 1.5rem;
      border-top: 1px solid var(--hairline);
      z-index: 1;
    }
    @media (min-width: 640px) {
      .interactive-feature-section {
        padding: 6rem 2.5rem;
      }
    }
    .interactive-feature-section.alt-bg {
      background: var(--surface);
    }
    .feature-grid {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr;
      gap: 3.5rem;
      align-items: center;
    }
    @media (min-width: 1024px) {
      .feature-grid {
        grid-template-columns: 1.1fr 1.3fr;
      }
      .interactive-feature-section.text-right .feature-grid {
        grid-template-columns: 1.3fr 1.1fr;
      }
    }

    .feature-content h2 {
      font-size: 3rem;
      font-weight: 500;
      line-height: 0.95;
      letter-spacing: -0.02em;
      margin-top: 1rem;
      margin-bottom: 1.5rem;
    }
    .feature-content p {
      font-size: 0.875rem;
      color: var(--ink-soft);
      line-height: 1.6;
      margin-bottom: 2rem;
    }
    .feature-points {
      display: flex;
      flex-direction: column;
      gap: 1.25rem;
    }
    .feature-point {
      display: flex;
      gap: 1rem;
      align-items: flex-start;
    }
    .feature-point-icon {
      width: 2.5rem;
      height: 2.5rem;
      border-radius: 0.625rem;
      background: var(--surface);
      border: 1px solid var(--hairline);
      display: grid;
      place-items: center;
      font-size: 1rem;
      flex-shrink: 0;
    }
    .feature-point-text h4 {
      font-size: 0.875rem;
      font-weight: 600;
      color: var(--ink);
      margin-bottom: 0.25rem;
    }
    .feature-point-text p {
      font-size: 0.78rem;
      color: var(--ink-soft);
      line-height: 1.5;
    }
    
    .feature-visual {
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
      width: 100%;
    }

    /* Feature 1: Calendar Widget */
    .booking-engine-vis {
      background: #0d1226;
      border: 1px solid rgba(76, 111, 255, 0.25);
      border-radius: var(--radius-card);
      padding: 1.5rem;
      width: 100%;
      max-width: 26rem;
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
      color: #ffffff;
    }
    .booking-types {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 0.5rem;
      margin-bottom: 1.25rem;
    }
    .booking-type-btn {
      background: rgba(255, 255, 255, 0.04);
      border: 1px solid rgba(255, 255, 255, 0.08);
      border-radius: 0.75rem;
      padding: 0.875rem 0.5rem;
      text-align: center;
      cursor: pointer;
      transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .booking-type-btn.active {
      background: rgba(76, 111, 255, 0.15) !important;
      border-color: var(--brand) !important;
      box-shadow: 0 0 12px rgba(76, 111, 255, 0.25);
    }
    .booking-type-btn.active .bt-name {
      color: var(--brand-light);
    }
    .booking-type-btn[data-type="hourly"].active {
      background: rgba(255, 215, 0, 0.12) !important;
      border-color: #ffd700 !important;
      box-shadow: 0 0 12px rgba(255, 215, 0, 0.2);
    }
    .booking-type-btn[data-type="hourly"].active .bt-name {
      color: #ffd700;
    }
    .booking-type-btn[data-type="monthly"].active {
      background: rgba(0, 212, 168, 0.12) !important;
      border-color: #00d4a8 !important;
      box-shadow: 0 0 12px rgba(0, 212, 168, 0.2);
    }
    .booking-type-btn[data-type="monthly"].active .bt-name {
      color: #00d4a8;
    }
    
    .bt-icon {
      font-size: 1.25rem;
      display: block;
      margin-bottom: 0.375rem;
    }
    .bt-name {
      font-size: 0.7rem;
      font-weight: 700;
      display: block;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }
    .bt-desc {
      font-size: 0.58rem;
      color: rgba(255, 255, 255, 0.5);
      margin-top: 2px;
      line-height: 1.2;
    }
    
    .calendar-strip {
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid rgba(255, 255, 255, 0.06);
      border-radius: 0.75rem;
      padding: 0.75rem;
      display: flex;
      gap: 0.375rem;
      width: 100%;
      min-height: 5.5rem;
      transition: opacity 0.25s ease;
    }
    .cal-day-cell {
      flex: 1;
      text-align: center;
      padding: 0.5rem 0.25rem;
      border-radius: 0.5rem;
      background: rgba(255, 255, 255, 0.02);
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }
    .cal-day-cell.booked {
      background: linear-gradient(180deg, var(--brand), rgba(76,111,255,0.4));
      border: 1px solid rgba(76, 111, 255, 0.2);
    }
    .cal-day-cell.booked-gold {
      background: linear-gradient(180deg, rgba(255, 215, 0, 0.4), rgba(255, 215, 0, 0.15));
      border: 1px solid rgba(255, 215, 0, 0.25);
    }
    .cal-day-cell.booked-mint {
      background: linear-gradient(180deg, rgba(0, 212, 168, 0.4), rgba(0, 212, 168, 0.15));
      border: 1px solid rgba(0, 212, 168, 0.25);
    }
    .cal-d {
      font-size: 0.55rem;
      color: rgba(255, 255, 255, 0.5);
    }
    .cal-n {
      font-size: 0.78rem;
      font-weight: 700;
      color: #ffffff;
      margin-top: 1px;
    }
    .cal-day-cell[class*="booked"] .cal-d,
    .cal-day-cell[class*="booked"] .cal-n {
      color: #ffffff;
    }
    .cal-label {
      font-size: 0.5rem;
      color: rgba(255, 255, 255, 0.8);
      margin-top: 4px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.02em;
    }

    /* Feature 2: POS Sync Widget */
    .pos-sync-vis {
      background: #0d1226;
      border: 1px solid rgba(0, 212, 168, 0.25);
      border-radius: var(--radius-card);
      padding: 1.5rem;
      width: 100%;
      max-width: 26rem;
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
      color: #ffffff;
    }
    .sync-nodes {
      display: flex;
      align-items: center;
      position: relative;
      margin-top: 0.5rem;
      margin-bottom: 1.25rem;
    }
    .sync-node {
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid rgba(255, 255, 255, 0.08);
      border-radius: 0.75rem;
      padding: 0.625rem 0.5rem;
      font-size: 0.7rem;
      text-align: center;
      flex: 1;
      position: relative;
      z-index: 1;
      transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .sync-node.active-glow {
      transform: translateY(-3px);
    }
    #nodeRestaurant.active-glow {
      background: rgba(255, 107, 138, 0.12);
      border-color: #ff6b8a;
      box-shadow: 0 0 15px rgba(255, 107, 138, 0.3);
    }
    #nodePOS.active-glow {
      background: rgba(255, 215, 0, 0.12);
      border-color: #ffd700;
      box-shadow: 0 0 15px rgba(255, 215, 0, 0.3);
    }
    #nodeRoom.active-glow {
      background: rgba(76, 111, 255, 0.12);
      border-color: var(--brand-light);
      box-shadow: 0 0 15px rgba(76, 111, 255, 0.3);
    }
    .sync-node-name {
      color: #ffffff;
      font-weight: 700;
      display: block;
    }
    .sync-node-sub {
      color: rgba(255, 255, 255, 0.4);
      font-size: 0.55rem;
      margin-top: 2px;
    }
    .sync-connector {
      flex: 0.4;
      height: 2px;
      background: rgba(255, 255, 255, 0.1);
      position: relative;
      z-index: 0;
    }
    .sync-connector::after {
      content: "▶";
      position: absolute;
      right: -3px;
      top: 50%;
      transform: translateY(-50%);
      font-size: 0.5rem;
      color: rgba(255, 255, 255, 0.15);
    }
    .sync-connector.pulsing::after {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      height: 100%;
      width: 20px;
      background: linear-gradient(90deg, transparent, #00d4a8, transparent);
      animation: sync-pulse-anim 0.8s linear 1;
    }
    @keyframes sync-pulse-anim {
      0% { left: -20px; }
      100% { left: 100%; }
    }
    
    .sync-receipt {
      background: rgba(255, 255, 255, 0.02);
      border: 1px solid rgba(255, 255, 255, 0.06);
      border-radius: 0.75rem;
      padding: 0.75rem;
    }
    .receipt-row {
      display: flex;
      justify-content: space-between;
      padding: 0.375rem 0;
      font-size: 0.72rem;
      border-bottom: 1px solid rgba(255, 255, 255, 0.04);
      animation: fade-row-in 0.3s ease-out;
    }
    @keyframes fade-row-in {
      from { opacity: 0; transform: translateY(4px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .receipt-row:last-child {
      border: none;
      font-weight: 700;
      border-top: 1px dashed rgba(255, 255, 255, 0.1);
      margin-top: 4px;
      padding-top: 0.5rem;
    }
    .receipt-row span:first-child { color: rgba(255, 255, 255, 0.5); }
    .receipt-row span:last-child { color: #ffffff; }
    .receipt-row.total span:last-child { color: #00d4a8; font-size: 0.85rem; }
    
    .sync-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: rgba(0, 212, 168, 0.08);
      border: 1px solid rgba(0, 212, 168, 0.25);
      border-radius: 20px;
      padding: 4px 10px;
      margin-top: 0.875rem;
      font-size: 0.65rem;
      color: #00d4a8;
      font-weight: 600;
    }
    .sync-dot-live {
      width: 5px;
      height: 5px;
      border-radius: 50%;
      background: #00d4a8;
      animation: live-dot-pulse 1.5s ease-in-out infinite;
    }
    @keyframes live-dot-pulse {
      0%, 100% { box-shadow: 0 0 0 0 rgba(0, 212, 168, 0.4); }
      50% { box-shadow: 0 0 0 5px rgba(0, 212, 168, 0); }
    }

    /* Feature 3: Multi-Vendor SaaS Widget */
    .vendor-vis {
      background: #0d1226;
      border: 1px solid rgba(201, 168, 76, 0.25);
      border-radius: var(--radius-card);
      padding: 1.5rem;
      width: 100%;
      max-width: 26rem;
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
      color: #ffffff;
    }
    .vendor-layers {
      display: flex;
      flex-direction: column;
      gap: 0.375rem;
    }
    .v-layer {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 0.625rem 0.875rem;
      border-radius: 0.75rem;
      position: relative;
      transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .vl-1 { background: linear-gradient(90deg, rgba(201, 168, 76, 0.15), rgba(201, 168, 76, 0.03)); border: 1px solid rgba(201, 168, 76, 0.2); }
    .vl-2 { background: linear-gradient(90deg, rgba(76, 111, 255, 0.15), rgba(76, 111, 255, 0.03)); border: 1px solid rgba(76, 111, 255, 0.2); }
    .vl-3 { background: linear-gradient(90deg, rgba(0, 212, 168, 0.12), rgba(0, 212, 168, 0.03)); border: 1px solid rgba(0, 212, 168, 0.15); }
    .vl-4 { background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.06); }
    
    .v-layer.layer-active {
      transform: scale(1.02) translateX(4px);
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
    }
    .vl-1.layer-active { border-color: #ffd700 !important; background: linear-gradient(90deg, rgba(201, 168, 76, 0.3), rgba(201, 168, 76, 0.08)) !important; }
    .vl-2.layer-active { border-color: var(--brand-light) !important; background: linear-gradient(90deg, rgba(76, 111, 255, 0.3), rgba(76, 111, 255, 0.08)) !important; }
    .vl-3.layer-active { border-color: #00d4a8 !important; background: linear-gradient(90deg, rgba(0, 212, 168, 0.25), rgba(0, 212, 168, 0.06)) !important; }
    .vl-4.layer-active { border-color: #ffffff !important; background: rgba(255, 255, 255, 0.08) !important; }
    
    .vl-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      flex-shrink: 0;
    }
    .vl-1 .vl-dot { background: #ffd700; box-shadow: 0 0 6px #ffd700; }
    .vl-2 .vl-dot { background: var(--brand-light); box-shadow: 0 0 6px var(--brand-light); }
    .vl-3 .vl-dot { background: #00d4a8; box-shadow: 0 0 6px #00d4a8; }
    .vl-4 .vl-dot { background: rgba(255, 255, 255, 0.4); }
    
    .vl-name {
      font-size: 0.75rem;
      font-weight: 700;
      color: #ffffff;
    }
    .vl-desc {
      font-size: 0.62rem;
      color: rgba(255, 255, 255, 0.5);
      margin-top: 1px;
    }
    .vl-tag {
      margin-left: auto;
      font-size: 0.55rem;
      padding: 2px 6px;
      border-radius: 4px;
      font-weight: 700;
      white-space: nowrap;
    }
    .vl-1 .vl-tag { background: rgba(251, 191, 36, 0.15); color: #ffd700; }
    .vl-2 .vl-tag { background: rgba(76, 111, 255, 0.15); color: var(--brand-light); }
    .vl-3 .vl-tag { background: rgba(0, 212, 168, 0.1); color: #00d4a8; }
    .vl-4 .vl-tag { background: rgba(255, 255, 255, 0.05); color: rgba(255, 255, 255, 0.4); }
    
    .vendor-biz-row {
      margin-top: 1rem;
      display: flex;
      gap: 0.375rem;
      flex-wrap: wrap;
    }
    .biz-pill {
      padding: 3px 8px;
      border-radius: 20px;
      font-size: 0.62rem;
      font-weight: 700;
    }
    .bp-hotel { background: rgba(76, 111, 255, 0.12); color: var(--brand-light); border: 1px solid rgba(76, 111, 255, 0.2); }
    .bp-rest { background: rgba(0, 212, 168, 0.1); color: #00d4a8; border: 1px solid rgba(0, 212, 168, 0.15); }
    .bp-bar { background: rgba(251, 191, 36, 0.1); color: #ffd700; border: 1px solid rgba(251, 191, 36, 0.15); }
    .bp-banquet { background: rgba(168, 85, 247, 0.1); color: #c084fc; border: 1px solid rgba(168, 85, 247, 0.15); }
    .bp-resort { background: rgba(14, 165, 233, 0.1); color: #38bdf8; border: 1px solid rgba(14, 165, 233, 0.15); }

    /* ==========================================================================
       MOBILE APP SECTION
       ========================================================================== */
    .mobile-section {
      background: var(--brand-deep);
      color: #ffffff;
      border-radius: var(--radius-card-lg);
      padding: 5rem 1.5rem;
      z-index: 1;
      position: relative;
      overflow: hidden;
      display: grid;
      grid-template-columns: 1fr;
      gap: 3.5rem;
    }
    @media (min-width: 1024px) {
      .mobile-section {
        grid-template-columns: 1.1fr 1.3fr;
        padding: 6rem 2.5rem;
        align-items: center;
      }
    }
    .mobile-content {
      max-width: 28rem;
    }
    .mobile-content h2 {
      font-size: 3rem;
      font-weight: 500;
      line-height: 0.95;
      letter-spacing: -0.02em;
      margin-top: 1rem;
      margin-bottom: 1.5rem;
    }
    .mobile-content p {
      font-size: 0.875rem;
      color: rgba(255, 255, 255, 0.7);
      line-height: 1.6;
      margin-bottom: 2rem;
    }
    .mobile-feats {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0.75rem;
    }
    .mob-feat-card {
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid rgba(255, 255, 255, 0.06);
      border-radius: 0.75rem;
      padding: 0.875rem 1rem;
      transition: background 0.3s;
    }
    .mob-feat-card:hover {
      background: rgba(255, 255, 255, 0.06);
    }
    .mob-feat-card-icon {
      font-size: 1.125rem;
      margin-bottom: 0.5rem;
      display: block;
    }
    .mob-feat-card-name {
      font-size: 0.8rem;
      font-weight: 700;
      color: #ffffff;
      margin-bottom: 0.25rem;
    }
    .mob-feat-card-desc {
      font-size: 0.7rem;
      color: rgba(255, 255, 255, 0.5);
      line-height: 1.4;
    }

    .mobile-phone-wrap {
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
      width: 100%;
    }
    .phone-glow {
      position: absolute;
      width: 260px;
      height: 320px;
      background: radial-gradient(circle, rgba(76, 111, 255, 0.22), transparent 70%);
      filter: blur(40px);
      z-index: -1;
    }
    .phone-frame {
      width: 240px;
      background: #080b18;
      border: 3px solid rgba(255, 255, 255, 0.12);
      border-radius: 36px;
      padding: 16px 14px;
      position: relative;
      box-shadow: 0 0 0 8px rgba(255, 255, 255, 0.03), 0 30px 80px rgba(0, 0, 0, 0.6);
      animation: phone-float-anim 7s ease-in-out infinite;
    }
    @keyframes phone-float-anim {
      0%, 100% { transform: translateY(0) rotate(-1.5deg); }
      50% { transform: translateY(-10px) rotate(1.5deg); }
    }
    .phone-notch {
      width: 70px;
      height: 5px;
      background: rgba(255, 255, 255, 0.15);
      border-radius: 4px;
      margin: 0 auto 12px;
    }
    .phone-screen {
      background: #0c1020;
      border-radius: 20px;
      padding: 12px;
      min-height: 380px;
      display: flex;
      flex-direction: column;
      position: relative;
      overflow: hidden;
    }
    .phone-screen-content {
      width: 100%;
      height: 100%;
      display: flex;
      flex-direction: column;
      flex-grow: 1;
    }
    .phone-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 10px;
    }
    .phone-logo {
      font-weight: 700;
      font-size: 0.75rem;
      color: var(--brand-light);
      letter-spacing: -0.01em;
    }
    .phone-notif {
      font-size: 0.7rem;
    }
    .phone-metrics {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 6px;
      margin-bottom: 8px;
    }
    .ph-metric {
      background: rgba(255, 255, 255, 0.04);
      border-radius: 6px;
      padding: 6px;
      text-align: center;
    }
    .ph-num {
      font-size: 0.95rem;
      font-weight: 700;
      line-height: 1;
    }
    .ph-lbl {
      font-size: 0.5rem;
      color: rgba(255, 255, 255, 0.4);
      margin-top: 2px;
    }
    .phone-actions {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 4px;
      margin-bottom: 8px;
    }
    .ph-action {
      background: rgba(255, 255, 255, 0.04);
      border-radius: 6px;
      padding: 6px 4px;
      text-align: center;
      font-size: 0.55rem;
      color: rgba(255, 255, 255, 0.7);
      font-weight: 600;
    }
    .ph-action-icon {
      font-size: 0.8rem;
      margin-bottom: 2px;
      display: block;
    }
    .phone-bookings {
      display: flex;
      flex-direction: column;
      gap: 4px;
    }
    .ph-book-row {
      background: rgba(255, 255, 255, 0.03);
      border-radius: 6px;
      padding: 5px 6px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .ph-book-name { font-size: 0.6rem; font-weight: 600; }
    .ph-book-sub { font-size: 0.5rem; color: rgba(255,255,255,0.4); }
    .ph-book-status {
      font-size: 0.52rem;
      padding: 1px 4px;
      border-radius: 3px;
      font-weight: 700;
    }
    .ph-book-status.status-in { background: rgba(0, 212, 168, 0.15); color: #00d4a8; }
    .ph-book-status.status-pending { background: rgba(251, 191, 36, 0.15); color: #ffd700; }

    /* ==========================================================================
       COMPARISON SECTION & TABLE
       ========================================================================== */
    .comparison-section {
      background: var(--background);
      padding: 6rem 1.5rem;
      z-index: 1;
      display: flex;
      flex-direction: column;
    }
    @media (min-width: 640px) {
      .comparison-section {
        padding: 7rem 2.5rem;
      }
    }
    .comparison-inner {
      max-width: 1100px;
      margin: 0 auto;
      width: 100%;
    }
    .comparison-header {
      text-align: center;
      max-width: 32rem;
      margin: 0 auto 3.5rem;
    }
    .comparison-header h2 {
      font-size: 3rem;
      font-weight: 500;
      line-height: 0.95;
      letter-spacing: -0.02em;
      margin-top: 1rem;
      margin-bottom: 1.5rem;
    }
    .comparison-header p {
      font-size: 0.875rem;
      color: var(--ink-soft);
      line-height: 1.6;
    }

    .table-container {
      width: 100%;
      overflow-x: auto;
      border-radius: var(--radius-card);
      border: 1px solid var(--hairline);
      box-shadow: 0 10px 40px rgba(0,0,0,0.02);
      background: var(--surface);
    }
    .comp-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.82rem;
      text-align: left;
    }
    .comp-table thead th {
      padding: 1rem 1.25rem;
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      border-bottom: 1px solid var(--hairline);
      background: var(--surface);
    }
    .th-feature {
      color: var(--ink-soft);
      width: 34%;
    }
    .th-legacy {
      color: var(--ink-soft);
      text-align: center;
    }
    .th-pixelgo {
      text-align: center;
      background: rgba(76, 111, 255, 0.04);
      color: var(--ink);
      border-left: 1px solid var(--hairline);
      border-right: 1px solid var(--hairline);
    }
    .th-pixelgo-badge {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      margin-top: 2px;
      background: rgba(251, 191, 36, 0.1);
      color: #b45309;
      padding: 1px 6px;
      border-radius: 4px;
      font-size: 0.55rem;
      font-weight: 700;
    }
    .comp-table tbody tr {
      border-bottom: 1px solid var(--hairline);
    }
    .comp-table tbody tr:last-child {
      border: none;
    }
    .comp-table td {
      padding: 0.875rem 1.25rem;
      vertical-align: middle;
    }
    .comp-feature {
      font-size: 0.85rem;
      font-weight: 600;
      color: var(--ink);
    }
    .comp-sub {
      font-size: 0.7rem;
      color: var(--ink-soft);
      margin-top: 1px;
    }
    .comp-legacy {
      text-align: center;
      color: var(--ink-soft);
    }
    .comp-pg {
      text-align: center;
      background: rgba(76, 111, 255, 0.02);
      border-left: 1px solid var(--hairline);
      border-right: 1px solid var(--hairline);
    }
    .check-yes { color: #00d4a8; font-weight: 700; font-size: 1rem; }
    .check-no { color: rgba(0,0,0,0.2); font-size: 0.95rem; }
    .check-partial { color: #ffd700; font-weight: 700; font-size: 0.95rem; }
    
    /* Alternating backgrounds for modules in landing2.html */
    .modules-grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 1.25rem;
      margin-top: 3.5rem;
      list-style: none;
    }
    @media (min-width: 768px) {
      .modules-grid {
        grid-template-columns: repeat(3, 1fr);
      }
    }
    .module-card {
      background: var(--surface);
      border: 1px solid var(--hairline);
      border-radius: var(--radius-card);
      padding: 1.75rem;
      display: flex;
      flex-direction: column;
      height: 100%;
      transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.3s, box-shadow 0.3s;
      cursor: pointer;
      position: relative;
    }
    .module-card:hover {
      transform: translateY(-6px);
      border-color: rgba(76, 111, 255, 0.25);
      box-shadow: 0 15px 35px rgba(0,0,0,0.03);
    }
    .module-card.core-module {
      background: rgba(76, 111, 255, 0.02);
      border-color: rgba(76, 111, 255, 0.15);
    }
    .module-card.core-module:hover {
      border-color: var(--brand);
    }
    .module-icon {
      width: 3rem;
      height: 3rem;
      border-radius: 0.75rem;
      background: var(--background);
      border: 1px solid var(--hairline);
      display: grid;
      place-items: center;
      font-size: 1.25rem;
      margin-bottom: 1.25rem;
    }
    .mod-name {
      font-size: 1.125rem;
      font-weight: 600;
      color: var(--ink);
      margin-bottom: 0.5rem;
    }
    .mod-desc {
      font-size: 0.8rem;
      color: var(--ink-soft);
      line-height: 1.5;
      margin-bottom: 1.25rem;
      flex-grow: 1;
    }
    .mod-features {
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
      border-top: 1px solid var(--hairline);
      padding-top: 1rem;
    }
    .mod-feat {
      font-size: 0.72rem;
      color: var(--ink-soft);
      display: flex;
      align-items: center;
      gap: 0.375rem;
    }
    .mod-feat::before {
      content: "✓";
      color: var(--brand);
      font-weight: 700;
    }
    .mod-badge {
      position: absolute;
      top: 1.75rem;
      right: 1.75rem;
      font-size: 0.58rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: var(--brand);
      background: rgba(76, 111, 255, 0.08);
      padding: 2px 6px;
      border-radius: 4px;
    }
"""

# Let's write the CSS replacement
# Find the style closing tag </style> and insert our additional styles before it
style_end_tag = '</style>'
if style_end_tag in landing2_content:
    print("Found </style> tag. Injecting widget styles...")
    landing2_content = landing2_content.replace(style_end_tag, additional_styles + "\n  " + style_end_tag)

# Let's insert the WebGL canvas tag at the start of the <body>
body_tag = '<body>'
webgl_canvas_html = '\n  <!-- Cinematic WebGL Fluid Canvas -->\n  <canvas id="webgl-canvas"></canvas>\n'
if body_tag in landing2_content:
    print("Found <body> tag. Injecting WebGL canvas...")
    landing2_content = landing2_content.replace(body_tag, body_tag + webgl_canvas_html)

# We want to replace the current sections in landing2.html to match the user request.
# Let's verify the order of sections under <main> inside landing2.html:
# 1) Hero Section
# 2) Trust Section
# 3) Business Modules Section -> We want to update it to show 6 cards in Onest editorial style.
# 4) Capabilities Section (Tilted Cards) -> We want to replace/expand this into 3 Detailed Feature Sections.
# 5) Stats Section
# 6) Testimonials Section
# 7) Footer

# Let's first construct the HTML for the new sections:
# 1. Dashboard Section (inserted right after the Hero Section)
dashboard_section_html = """
    <!-- 1.5) Operations Dashboard Section -->
    <section class="dashboard-section" id="live-dashboard">
      <div class="dashboard-intro">
        <div class="eyebrow tone-light">Interactive Command Center</div>
        <h2 class="clip-mask-wrapper" id="liveDashboardTitle">Live operations<br>command room</h2>
        <p>Click the tabs to toggle between Hotel Rooms, Restaurant POS, and Bar operations. Use the hotel dropdown to filter between property locations and watch the live data sync in real time.</p>
        <button class="btn-pill variant-light js-book-visit-btn">
          <span>Register Business</span>
          <svg class="js-hover-svg-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
            <path d="M5 12h14M13 6l6 6-6 6"/>
          </svg>
        </button>
      </div>

      <!-- Interactive Widget -->
      <div class="dashboard-mock">
        <div class="mock-topbar">
          <div class="mock-tabs">
            <button class="mock-tab active" data-tab="hotel">Hotel</button>
            <button class="mock-tab" data-tab="restaurant">Restaurant</button>
            <button class="mock-tab" data-tab="bar">Bar</button>
          </div>
          <div class="mock-switcher" id="switcherLabel" onclick="toggleHotelDropdown(event)">
            All Hotels ▾
            <div class="switcher-dropdown" id="hotelDropdown">
              <div class="switcher-item active" data-val="all">All Hotels</div>
              <div class="switcher-item" data-val="regency">Grand Regency</div>
              <div class="switcher-item" data-val="palace">Shiv Palace</div>
            </div>
          </div>
        </div>

        <div class="mock-metrics" id="heroMetrics">
          <div class="mock-metric"><div class="mock-metric-num m-blue">34</div><div class="mock-metric-lbl">Delayed<br>Checkout</div></div>
          <div class="mock-metric"><div class="mock-metric-num m-gold">30</div><div class="mock-metric-lbl">Pending<br>Check-In</div></div>
          <div class="mock-metric"><div class="mock-metric-num m-green">47</div><div class="mock-metric-lbl">Active<br>Bookings</div></div>
          <div class="mock-metric"><div class="mock-metric-num m-red">20</div><div class="mock-metric-lbl">Available<br>Rooms</div></div>
        </div>

        <div class="mock-grid" id="heroGrid">
          <div class="mock-bookings" id="bookingsBox">
            <div class="mock-section-title">Active Bookings</div>
            <div class="mock-row">
              <div><div class="mock-row-name">Nitesh Sharma</div><div class="mock-row-sub">Room 201 · Jan 18</div></div>
              <div style="text-align:right"><div class="mock-tag tag-daily">Daily</div><div class="mock-amount" style="margin-top:3px">₹1,121</div></div>
            </div>
            <div class="mock-row">
              <div><div class="mock-row-name">Ankit Verma</div><div class="mock-row-sub">Suite A · Jan 20</div></div>
              <div style="text-align:right"><div class="mock-tag tag-monthly">Monthly</div><div class="mock-amount" style="margin-top:3px">₹19,057</div></div>
            </div>
            <div class="mock-row">
              <div><div class="mock-row-name">Priya Mehta</div><div class="mock-row-sub">Room 105 · 14:00</div></div>
              <div style="text-align:right"><div class="mock-tag tag-hourly">2h Hourly</div><div class="mock-amount" style="margin-top:3px">₹446</div></div>
            </div>
          </div>

          <div class="mock-chart-box">
            <div class="mock-section-title">Revenue (INR)</div>
            <div class="mock-bars">
              <div class="mock-bar bar-1"></div>
              <div class="mock-bar bar-2"></div>
              <div class="mock-bar bar-3"></div>
              <div class="mock-bar bar-4"></div>
              <div class="mock-bar bar-5"></div>
              <div class="mock-bar bar-6"></div>
            </div>
            <div class="mock-chart-labels">
              <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
            </div>
          </div>
        </div>

        <div class="mock-status-row" id="statusBox">
          <div class="mock-status">
            <div class="status-dot dot-green"></div>
            <div class="mock-status-text"><strong>Restaurant POS</strong>3 live orders</div>
          </div>
          <div class="mock-status">
            <div class="status-dot dot-blue"></div>
            <div class="mock-status-text"><strong>Bar Operations</strong>Table 9 pending</div>
          </div>
          <div class="mock-status">
            <div class="status-dot dot-gold"></div>
            <div class="mock-status-text"><strong>Event BEO</strong>Hans Wedding</div>
          </div>
        </div>
      </div>
    </section>

    <!-- 1.8) Marquee Banner -->
    <div class="marquee-wrap">
      <div class="marquee-track">
        <div class="marquee-item"><span class="marq-dot"></span><span><strong>Daily / Hourly / Monthly Bookings</strong> — One Engine, Three Stays</span></div>
        <div class="marquee-item"><span class="marq-dot"></span><span><strong>Real-Time POS Sync</strong> — Restaurant charges directly to room folio</span></div>
        <div class="marquee-item"><span class="marq-dot"></span><span><strong>Multi-Vendor SaaS</strong> — Complete data isolation per owner</span></div>
        <div class="marquee-item"><span class="marq-dot"></span><span><strong>Flutter Mobile App</strong> — Manage hotel rooms, kitchen, and bar on the move</span></div>
        <div class="marquee-item"><span class="marq-dot"></span><span><strong>Banquet BEO Builder</strong> — Prevent double-booking venues in seconds</span></div>
        <div class="marquee-item"><span class="marq-dot"></span><span><strong>Preloaded Bar catalogue</strong> — Seed Indian liquor lists + pint/nip variants</span></div>
        
        <!-- Duplicate for loop -->
        <div class="marquee-item"><span class="marq-dot"></span><span><strong>Daily / Hourly / Monthly Bookings</strong> — One Engine, Three Stays</span></div>
        <div class="marquee-item"><span class="marq-dot"></span><span><strong>Real-Time POS Sync</strong> — Restaurant charges directly to room folio</span></div>
        <div class="marquee-item"><span class="marq-dot"></span><span><strong>Multi-Vendor SaaS</strong> — Complete data isolation per owner</span></div>
        <div class="marquee-item"><span class="marq-dot"></span><span><strong>Flutter Mobile App</strong> — Manage hotel rooms, kitchen, and bar on the move</span></div>
        <div class="marquee-item"><span class="marq-dot"></span><span><strong>Banquet BEO Builder</strong> — Prevent double-booking venues in seconds</span></div>
        <div class="marquee-item"><span class="marq-dot"></span><span><strong>Preloaded Bar catalogue</strong> — Seed Indian liquor lists + pint/nip variants</span></div>
      </div>
    </div>
"""

# Let's find the closing tag of Hero section and insert the dashboard + marquee after it
hero_section_end = '</section>\n\n    <!-- 2) Trust Section -->'
if hero_section_end in landing2_content:
    print("Found Hero Section end. Injecting Dashboard & Marquee...")
    landing2_content = landing2_content.replace(hero_section_end, '</section>\n' + dashboard_section_html + '\n\n    <!-- 2) Trust Section -->')

# 2. Business Modules Section Update
# Let's replace the current `#modules` programs-section list with a beautifully styled 6-card grid (since modules in current landing has 6 options)
# In landing2.html, the `#modules` starts at <section class="programs-section" id="modules">
modules_original_block = """    <section class="programs-section" id="modules">
      <div>
        <div class="eyebrow tone-dark">Business Modules</div>
        <h2 class="programs-title" id="programsTitle">Built for<br>every outlet</h2>
      </div>

      <ul class="programs-list">
        <!-- Module 1 -->
        <li>
          <a href="#hotel-pms" class="program-row reveal-inview js-program-hover">
            <span class="program-idx">01</span>
            <div class="program-main">
              <span class="program-name">Hotel PMS &amp; Rooms</span>
              <p class="program-desc">Housekeeping, guest self-service portals, hourly check-ins...</p>
            </div>
          </a>
        </li>
      </ul>
    </section>"""

modules_new_block = """    <section class="programs-section" id="modules" style="background: var(--background);">
      <div style="max-width:1200px; margin: 0 auto; width: 100%;">
        <div class="eyebrow tone-dark">Business Modules</div>
        <h2 class="programs-title" id="programsTitle" style="margin-bottom: 2rem;">Built for<br>every outlet</h2>
        
        <div class="modules-grid">
          <!-- Card 1: Hotel & Rooms -->
          <div class="module-card core-module reveal-inview">
            <div class="module-icon">🏨</div>
            <h3 class="mod-name">Hotel &amp; Rooms</h3>
            <p class="mod-desc">Full property management with native daily/hourly/monthly staying modules, Aadhaar KYC logs, automatic housekeeping lists, and Guest self-service QR portals.</p>
            <div class="mod-features">
              <div class="mod-feat">Daily / Hourly / Monthly stays</div>
              <div class="mod-feat">Self-service guest portal QR</div>
              <div class="mod-feat">Housekeeping &amp; laundry flows</div>
            </div>
            <div class="mod-badge">Core PMS</div>
          </div>
          
          <!-- Card 2: Restaurant & Cafe -->
          <div class="module-card reveal-inview" style="transition-delay: 80ms;">
            <div class="module-icon">🍽️</div>
            <h3 class="mod-name">Restaurant &amp; Café</h3>
            <p class="mod-desc">Speed-optimized POS featuring instant digital KOT generation, automated printer routing, menu customization, waste auditing, and instant charge-to-room syncing.</p>
            <div class="mod-features">
              <div class="mod-feat">KOT auto-routing to kitchen</div>
              <div class="mod-feat">Ingredient &amp; wastage logging</div>
              <div class="mod-feat">Folio charge-to-room sync</div>
            </div>
          </div>
          
          <!-- Card 3: Bar & Lounge -->
          <div class="module-card reveal-inview" style="transition-delay: 160ms;">
            <div class="module-icon">🍺</div>
            <h3 class="mod-name">Bar &amp; Lounge</h3>
            <p class="mod-desc">Alcohol inventory control featuring custom volume measurements (Pint/Nip/Peg), stock audit templates, excise compliance trackers, and a preloaded Indian liquor directory.</p>
            <div class="mod-features">
              <div class="mod-feat">Peg, pint, and bottle configurations</div>
              <div class="mod-feat">Preseeded Indian liquor index</div>
              <div class="mod-feat">Automatic stock deductions</div>
            </div>
          </div>
          
          <!-- Card 4: Banquet & Events -->
          <div class="module-card reveal-inview" style="transition-delay: 240ms;">
            <div class="module-icon">🎪</div>
            <h3 class="mod-name">Banquet &amp; Events</h3>
            <p class="mod-desc">Banquet Event Order (BEO) generator. Lock down halls or lawns, package catering menu items, preset decorations (Silver/Gold/Platinum), and auto-invoice with booking deposits.</p>
            <div class="mod-features">
              <div class="mod-feat">Prevent double-bookings calendar</div>
              <div class="mod-feat">Catering menu builders &amp; pricing</div>
              <div class="mod-feat">Banquet Event Order invoices</div>
            </div>
          </div>
          
          <!-- Card 5: Resort Operations -->
          <div class="module-card reveal-inview" style="transition-delay: 320ms;">
            <div class="module-icon">🌴</div>
            <h3 class="mod-name">Resort Operations</h3>
            <p class="mod-desc">Multi-zone facility management. Package pool passes, spa entries, and activity logs. Process entry tickets at the counter and push sales to room folios.</p>
            <div class="mod-features">
              <div class="mod-feat">Amenity pass and ticket management</div>
              <div class="mod-feat">Spa, pool, and activity bundling</div>
              <div class="mod-feat">Zone-wise POS revenue tracking</div>
            </div>
          </div>
          
          <!-- Card 6: Multi-Vendor SaaS -->
          <div class="module-card core-module reveal-inview" style="transition-delay: 400ms;">
            <div class="module-icon">⚡</div>
            <h3 class="mod-name">Multi-Vendor Platform</h3>
            <p class="mod-desc">SaaS platform layer. Give each property owner an isolated workspace with custom subdomains, distinct user groups, outlet parameters, and consolidated owner reports.</p>
            <div class="mod-features">
              <div class="mod-feat">100% database tenant isolation</div>
              <div class="mod-feat">Owner custom subdomains</div>
              <div class="mod-feat">Consolidated tenant reporting</div>
            </div>
            <div class="mod-badge">Platform Core</div>
          </div>
        </div>
      </div>
    </section>"""

if modules_original_block in landing2_content:
    print("Found original modules block. Replacing with updated 6-card modules grid...")
    landing2_content = landing2_content.replace(modules_original_block, modules_new_block)
else:
    # Try with line ending differences
    modules_original_block_clean = re.sub(r'\s+', ' ', modules_original_block).strip()
    landing2_content_clean = re.sub(r'\s+', ' ', landing2_content)
    if modules_original_block_clean in landing2_content_clean:
        print("Found modules block with white-space differences. Replacing...")
        start_idx = landing2_content.find('<section class="programs-section" id="modules">')
        end_idx = landing2_content.find('<!-- 4) Capabilities Section (Tilted Cards) -->')
        if start_idx != -1 and end_idx != -1:
            landing2_content = landing2_content[:start_idx] + modules_new_block + '\n\n    ' + landing2_content[end_idx:]

# 3. Problem Section Insertion
# We want to insert the Fragmentation Trap section BEFORE Section 4 `#capabilities` (which is now the Features section).
problem_section_html = """
    <!-- 3.5) The Fragmentation Trap Section -->
    <section class="problem-section" id="problem">
      <div class="problem-inner">
        <div>
          <div class="eyebrow tone-dark">The Problem We Solve</div>
        </div>
        <div class="problem-grid">
          <div class="problem-left">
            <h2 class="clip-mask-wrapper" id="problemTitle">The Fragmentation<br><em style="color:var(--brand);font-style:italic">Trap.</em></h2>
            <p>Indian hospitality businesses manage 4–5 separate tools — Excel for bookings, WhatsApp for orders, a standalone POS, a separate accounting system. The result is 25% of profit quietly disappearing between the cracks.</p>
            <div class="problem-stat reveal-inview">
              <div class="problem-stat-num">₹</div>
              <div class="problem-stat-text">
                <strong>Real money is disappearing every month.</strong>
                Restaurant orders not charged to rooms. Bar bills forgotten at checkout. Inventory untracked. Staff dependency creating operational fragility. PixelGo closes every one of these gaps.
              </div>
            </div>
          </div>

          <div class="problem-right">
            <div class="pain-card reveal-inview">
              <div class="pain-icon pi-1">💸</div>
              <div class="pain-body">
                <h4>Revenue Leakage Between Departments</h4>
                <p>Money disappears between restaurant POS and front desk. A guest orders food, it never gets added to their room bill. Multiplied across 30 guests — it's significant daily loss.</p>
              </div>
            </div>
            <div class="pain-card reveal-inview" style="transition-delay: 80ms;">
              <div class="pain-icon pi-2">🕳️</div>
              <div class="pain-body">
                <h4>Zero Real-Time Visibility</h4>
                <p>Owners ask "where am I losing money?" and get no answer. Legacy tools show total sales — not real profit, not waste, not pilferage. Every decision is a guess.</p>
              </div>
            </div>
            <div class="pain-card reveal-inview" style="transition-delay: 160ms;">
              <div class="pain-icon pi-3">👤</div>
              <div class="pain-body">
                <h4>Dangerous Staff Dependency</h4>
                <p>Operations collapse when a key staff member leaves. The process lives in people's heads — not in systems. PixelGo embeds the process in software, not in individuals.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
"""

capabilities_heading = '<!-- 4) Capabilities Section (Tilted Cards) -->'
if capabilities_heading in landing2_content:
    print("Found Capabilities Section. Injecting Problem Section before it...")
    landing2_content = landing2_content.replace(capabilities_heading, problem_section_html + '\n\n    ' + capabilities_heading)

# 4. Features/Capabilities Section Replacement
# The user wants to replace `#capabilities` section (the two tilted cards) with the 3 interactive feature sections
features_expanded_html = """
    <!-- 4) Detailed Capabilities Section -->
    
    <!-- Feature 1: Booking Engine -->
    <section class="interactive-feature-section" id="capabilities">
      <div class="feature-grid">
        <div class="feature-content">
          <div class="eyebrow tone-dark">Core Differentiator</div>
          <h2 class="clip-mask-wrapper" id="featBookingTitle"><em>Triple-Threat</em><br>Booking Engine</h2>
          <p>Unlike competitors that patch hourly logic on top of daily-only code, PixelGo was built from day one to handle all three booking modes natively in the same calendar — zero workarounds, zero edge cases.</p>
          <div class="feature-points">
            <div class="feature-point reveal-inview">
              <div class="feature-point-icon">🗓️</div>
              <div class="feature-point-text">
                <h4>Daily Booking</h4>
                <p>Standard check-in / checkout with auto-GST, full invoice, and guest portal access.</p>
              </div>
            </div>
            <div class="feature-point reveal-inview" style="transition-delay: 80ms;">
              <div class="feature-point-icon">⏱️</div>
              <div class="feature-point-text">
                <h4>Hourly Booking</h4>
                <p>Grace buffers, auto-pricing, room readiness tracking. Captures transit guests and day-use — pure new revenue.</p>
              </div>
            </div>
            <div class="feature-point reveal-inview" style="transition-delay: 160ms;">
              <div class="feature-point-icon">📅</div>
              <div class="feature-point-text">
                <h4>Monthly Booking</h4>
                <p>Long-stay logic for service apartments. Auto-rent cycles and monthly invoice generation built in.</p>
              </div>
            </div>
          </div>
        </div>

        <div class="feature-visual reveal-inview">
          <div class="booking-engine-vis">
            <div class="booking-types">
              <div class="booking-type-btn active" data-type="daily">
                <span class="bt-icon">🗓️</span>
                <span class="bt-name">Daily</span>
                <span class="bt-desc">Standard stays</span>
              </div>
              <div class="booking-type-btn" data-type="hourly">
                <span class="bt-icon">⏱️</span>
                <span class="bt-name">Hourly</span>
                <span class="bt-desc">Grace buffers</span>
              </div>
              <div class="booking-type-btn" data-type="monthly">
                <span class="bt-icon">📅</span>
                <span class="bt-name">Monthly</span>
                <span class="bt-desc">Long-stay lease</span>
              </div>
            </div>
            <div style="font-size:0.65rem;color:rgba(255,255,255,0.4);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.08em;font-weight:600">Smart Calendar — Week View</div>
            <div class="calendar-strip" id="calendarStrip">
              <div class="cal-day-cell booked">
                <span class="cal-d">Mon</span>
                <span class="cal-n">14</span>
                <span class="cal-label">Daily</span>
              </div>
              <div class="cal-day-cell">
                <span class="cal-d">Tue</span>
                <span class="cal-n">15</span>
              </div>
              <div class="cal-day-cell">
                <span class="cal-d">Wed</span>
                <span class="cal-n">16</span>
              </div>
              <div class="cal-day-cell booked">
                <span class="cal-d">Thu</span>
                <span class="cal-n">17</span>
                <span class="cal-label">Daily</span>
              </div>
              <div class="cal-day-cell booked">
                <span class="cal-d">Fri</span>
                <span class="cal-n">18</span>
                <span class="cal-label">Daily</span>
              </div>
            </div>
            <div style="margin-top:14px;display:flex;gap:8px;flex-wrap:wrap">
              <div style="background:rgba(76,111,255,0.12);border:1px solid rgba(76,111,255,0.25);border-radius:6px;padding:4px 8px;font-size:0.65rem;color:var(--brand-light);font-weight:600">Competitors: Daily Only ✗</div>
              <div style="background:rgba(0,212,168,0.1);border:1px solid rgba(0,212,168,0.25);border-radius:6px;padding:4px 8px;font-size:0.65rem;color:#00d4a8;font-weight:600">PixelGo: 3 Native ✓</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Feature 2: POS Sync -->
    <section class="interactive-feature-section alt-bg text-right">
      <div class="feature-grid">
        <div class="feature-visual reveal-inview">
          <div class="pos-sync-vis">
            <div style="font-size:0.65rem;color:rgba(255,255,255,0.4);margin-bottom:10px;text-transform:uppercase;letter-spacing:0.08em;font-weight:600">Live Sync Flow</div>
            <div class="sync-nodes">
              <div class="sync-node" id="nodeRestaurant">
                <span class="sync-node-name">🍽️ Restaurant</span>
                <span class="sync-node-sub">Order placed</span>
              </div>
              <div class="sync-connector" id="connector1"></div>
              <div class="sync-node" id="nodePOS">
                <span class="sync-node-name">⚡ POS</span>
                <span class="sync-node-sub">Bill created</span>
              </div>
              <div class="sync-connector" id="connector2"></div>
              <div class="sync-node" id="nodeRoom">
                <span class="sync-node-name">🏨 Room</span>
                <span class="sync-node-sub">Auto-charged</span>
              </div>
            </div>
            <div class="sync-receipt">
              <div style="font-size:0.65rem;color:rgba(255,255,255,0.4);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.08em;font-weight:600">Room Folio — Hans Ojha · Room 201</div>
              <div class="receipt-row"><span>Room Charges (2 nights)</span><span>₹2,242</span></div>
              <div class="receipt-row" id="receiptFood" style="display:none"><span>Restaurant — Butter Chicken, Naan</span><span>₹425</span></div>
              <div class="receipt-row" id="receiptDrink" style="display:none"><span>Bar — Kingfisher Pint x2</span><span>₹400</span></div>
              <div class="receipt-row"><span>Room Service — Breakfast</span><span>₹180</span></div>
              <div class="receipt-row"><span>GST (12%)</span><span>₹393</span></div>
              <div class="receipt-row total"><span>Total Folio Bill</span><span id="receiptTotal">₹2,815</span></div>
            </div>
            <div class="sync-badge">
              <span class="sync-dot-live"></span>
              Syncing in real-time
            </div>
          </div>
        </div>

        <div class="feature-content">
          <div class="eyebrow tone-dark">Zero Revenue Leakage</div>
          <h2 class="clip-mask-wrapper" id="featSyncTitle">POS ↔ Room<br><em>Perfect Sync</em></h2>
          <p>The moment a guest orders food at the restaurant, the charge automatically appears on their room invoice. Bar bills, room delivery, minibar — all flow to one final checkout bill. No manual entry. No forgotten charges.</p>
          <div class="feature-points">
            <div class="feature-point reveal-inview">
              <div class="feature-point-icon">🔗</div>
              <div class="feature-point-text">
                <h4>Real-Time Charge Push</h4>
                <p>Restaurant order → POS bill → Room invoice. Happens in milliseconds, not at checkout.</p>
              </div>
            </div>
            <div class="feature-point reveal-inview" style="transition-delay: 80ms;">
              <div class="feature-point-icon">🧾</div>
              <div class="feature-point-text">
                <h4>Single Final Invoice</h4>
                <p>Guests see one clean bill: Room + Restaurant + Bar + Room Service. No reconciliation needed.</p>
              </div>
            </div>
            <div class="feature-point reveal-inview" style="transition-delay: 160ms;">
              <div class="feature-point-icon">💰</div>
              <div class="feature-point-text">
                <h4>Split Payment Option</h4>
                <p>Guests can pay room bill separately or split across F&B items. Full flexibility, zero complexity for staff.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Feature 3: Multi-Vendor -->
    <section class="interactive-feature-section">
      <div class="feature-grid">
        <div class="feature-content">
          <div class="eyebrow tone-dark">Platform Architecture</div>
          <h2 class="clip-mask-wrapper" id="featVendorTitle">Multi-Vendor.<br><em>Infinitely</em> Scalable.</h2>
          <p>PixelGo is a true multi-tenant SaaS. Each vendor gets a completely isolated workspace — their own data, staff, inventory, websites, and analytics. No cross-contamination. No shared credentials.</p>
          <div class="feature-points">
            <div class="feature-point reveal-inview">
              <div class="feature-point-icon">🏢</div>
              <div class="feature-point-text">
                <h4>Isolated Vendor Workspaces</h4>
                <p>Hotel A staff can never see Hotel B data. 100% data isolation enforced at the database level.</p>
              </div>
            </div>
            <div class="feature-point reveal-inview" style="transition-delay: 80ms;">
              <div class="feature-point-icon">🌐</div>
              <div class="feature-point-text">
                <h4>White-Label Guest Portals</h4>
                <p>Each vendor gets booking.theirhotelname.com — their logo, their brand, their guest relationship.</p>
              </div>
            </div>
            <div class="feature-point reveal-inview" style="transition-delay: 160ms;">
              <div class="feature-point-icon">📊</div>
              <div class="feature-point-text">
                <h4>Super-Admin Overview</h4>
                <p>Platform owner sees aggregate analytics across all vendors. Revenue, occupancy, and growth — all in one view.</p>
              </div>
            </div>
          </div>
        </div>

        <div class="feature-visual reveal-inview">
          <div class="vendor-vis">
            <div style="font-size:0.65rem;color:rgba(255,255,255,0.4);margin-bottom:12px;text-transform:uppercase;letter-spacing:0.08em;font-weight:600">Platform Architecture Layers</div>
            <div class="vendor-layers">
              <div class="v-layer vl-1" id="layerSuper">
                <div class="vl-dot"></div>
                <div><div class="vl-name">Super Admin</div><div class="vl-desc">Platform owner — all vendors, aggregate analytics</div></div>
                <div class="vl-tag">L1</div>
              </div>
              <div class="v-layer vl-2" id="layerVendor">
                <div class="vl-dot"></div>
                <div><div class="vl-name">Vendor Admin</div><div class="vl-desc">Hotel owner — isolated workspace, all their modules</div></div>
                <div class="vl-tag">L2</div>
              </div>
              <div class="v-layer vl-3" id="layerModule">
                <div class="vl-dot"></div>
                <div><div class="vl-name">Business Modules</div><div class="vl-desc">Hotel / Restaurant / Bar / Resort / Banquet</div></div>
                <div class="vl-tag">L3</div>
              </div>
              <div class="v-layer vl-4" id="layerStaff">
                <div class="vl-dot"></div>
                <div><div class="vl-name">Role-Based Staff</div><div class="vl-desc">Reception / Kitchen / Housekeeping / Manager</div></div>
                <div class="vl-tag">L4</div>
              </div>
            </div>
            <div class="vendor-biz-row">
              <span class="biz-pill bp-hotel">🏨 Hotel</span>
              <span class="biz-pill bp-rest">🍽️ Restaurant</span>
              <span class="biz-pill bp-bar">🍺 Bar</span>
              <span class="biz-pill bp-banquet">🎪 Banquet</span>
              <span class="biz-pill bp-resort">🌴 Resort</span>
            </div>
          </div>
        </div>
      </div>
    </section>
"""

start_cap = landing2_content.find('<section class="facilities-section" id="capabilities">')
end_cap = landing2_content.find('<!-- 5) Stats Section -->')
if start_cap != -1 and end_cap != -1:
    print("Found facilities section. Replacing with detailed capabilities sections...")
    landing2_content = landing2_content[:start_cap] + features_expanded_html + '\n\n    ' + landing2_content[end_cap:]

# 5. Mobile App Section Insertion
# Insert after Capabilities/Features section, i.e. right before Stats section.
mobile_section_html = """
    <!-- 4.8) Mobile App Section -->
    <section class="mobile-section" id="mobile">
      <div class="mobile-content">
        <div class="eyebrow tone-light">Flutter Mobile App</div>
        <h2 class="clip-mask-wrapper" id="mobileTitle">Your Hotel in<br>your pocket</h2>
        <p>The PixelGo Flutter app brings full hotel operations to your smartphone. Not just a dashboard — real actions: take bookings, manage POS, check staff attendance, and track live analytics from anywhere.</p>
        
        <div class="mobile-feats">
          <div class="mob-feat-card">
            <span class="mob-feat-card-icon">📊</span>
            <div class="mob-feat-card-name">Live Dashboard</div>
            <div class="mob-feat-card-desc">Real-time occupancy, revenue, and booking counts at a glance.</div>
          </div>
          <div class="mob-feat-card">
            <span class="mob-feat-card-icon">🛎️</span>
            <div class="mob-feat-card-name">Booking Engine</div>
            <div class="mob-feat-card-desc">Create check-ins, assign rooms, and collect payments on the fly.</div>
          </div>
          <div class="mob-feat-card">
            <span class="mob-feat-card-icon">🍽️</span>
            <div class="mob-feat-card-name">POS Operations</div>
            <div class="mob-feat-card-desc">Order food/drinks at tables, print KOT via bluetooth printers.</div>
          </div>
          <div class="mob-feat-card">
            <span class="mob-feat-card-icon">👥</span>
            <div class="mob-feat-card-name">Staff Attendance</div>
            <div class="mob-feat-card-desc">Log biometric checkins, assign tasks, and monitor duty rosters.</div>
          </div>
        </div>
      </div>

      <div class="mobile-phone-wrap reveal-inview">
        <div class="phone-glow"></div>
        <div class="phone-frame">
          <div class="phone-notch"></div>
          <div class="phone-screen" id="phoneAppScreen">
            <div class="phone-screen-content" id="phoneAppContent">
              <div class="phone-header">
                <div class="phone-logo">PixelGo</div>
                <div class="phone-notif">🔔</div>
              </div>
              <div class="phone-metrics">
                <div class="ph-metric"><div class="ph-num" style="color:var(--brand-light)">47</div><div class="ph-lbl">Active Stays</div></div>
                <div class="ph-metric"><div class="ph-num" style="color:#00d4a8">20</div><div class="ph-lbl">Available</div></div>
                <div class="ph-metric"><div class="ph-num" style="color:#ffd700">₹3.2L</div><div class="ph-lbl">Revenue</div></div>
                <div class="ph-metric"><div class="ph-num" style="color:#ff6b8a">34</div><div class="ph-lbl">Delayed CO</div></div>
              </div>
              <div class="phone-actions">
                <div class="ph-action" style="border:1px solid rgba(76,111,255,0.3);background:rgba(76,111,255,0.1)"><span class="ph-action-icon">📋</span>Book Room</div>
                <div class="ph-action"><span class="ph-action-icon">🍽️</span>POS</div>
              </div>
              <div style="font-size:0.55rem;color:rgba(255,255,255,0.4);margin-bottom:4px;text-transform:uppercase;letter-spacing:0.08em;font-weight:600">Recent Bookings</div>
              <div class="phone-bookings">
                <div class="ph-book-row">
                  <div><div class="ph-book-name">Nitesh S.</div><div class="ph-book-sub">Room 201 · Daily</div></div>
                  <span class="ph-book-status status-in">Checked In</span>
                </div>
                <div class="ph-book-row">
                  <div><div class="ph-book-name">Ankit V.</div><div class="ph-book-sub">Suite A · Monthly</div></div>
                  <span class="ph-book-status status-pending">Pending CI</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
"""

stats_heading = '<!-- 5) Stats Section -->'
if stats_heading in landing2_content:
    print("Found Stats Section. Injecting Mobile App Section before it...")
    landing2_content = landing2_content.replace(stats_heading, mobile_section_html + '\n\n    ' + stats_heading)

# 6. Comparison Section Update
comparison_table_html = """
    <!-- 5.5) Legacy Comparison Table Section -->
    <section class="comparison-section" id="comparison-table">
      <div class="comparison-inner">
        <div class="comparison-header">
          <div class="eyebrow tone-dark">Why Operators Switch</div>
          <h2 class="clip-mask-wrapper" id="comparisonTableTitle">Legacy tools vs.<br>PixelGo HMS</h2>
          <p>eZee and Hotelogix were built 15 years ago for daily bookings only. They patch new features on old foundations. PixelGo was designed from scratch for how Indian hospitality actually works.</p>
        </div>

        <div class="table-container reveal-inview">
          <table class="comp-table">
            <thead>
              <tr>
                <th class="th-feature">Feature Matrix</th>
                <th class="th-legacy">eZee / Hotelogix</th>
                <th class="th-legacy">Little Hotelier</th>
                <th class="th-pixelgo">
                  <div style="font-size:0.85rem;font-weight:700">PixelGo HMS</div>
                  <div class="th-pixelgo-badge">★ India's #1</div>
                </th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><div class="comp-feature">Daily / Hourly / Monthly Booking</div><div class="comp-sub">Native in one engine</div></td>
                <td class="comp-legacy"><span class="check-partial">~</span></td>
                <td class="comp-legacy"><span class="check-no">✗</span></td>
                <td class="comp-pg"><span class="check-yes">✓</span></td>
              </tr>
              <tr>
                <td><div class="comp-feature">Native Restaurant POS</div><div class="comp-sub">KOT + room folio billing</div></td>
                <td class="comp-legacy"><span class="check-no">✗</span></td>
                <td class="comp-legacy"><span class="check-no">✗</span></td>
                <td class="comp-pg"><span class="check-yes">✓</span></td>
              </tr>
              <tr>
                <td><div class="comp-feature">Bar / Liquor Operations</div><div class="comp-sub">Alcohol inventory + peg sizes</div></td>
                <td class="comp-legacy"><span class="check-no">✗</span></td>
                <td class="comp-legacy"><span class="check-no">✗</span></td>
                <td class="comp-pg"><span class="check-yes">✓</span></td>
              </tr>
              <tr>
                <td><div class="comp-feature">Banquet &amp; Events BEO</div><div class="comp-sub">Venue booking, preset package catering</div></td>
                <td class="comp-legacy"><span class="check-partial">~</span></td>
                <td class="comp-legacy"><span class="check-no">✗</span></td>
                <td class="comp-pg"><span class="check-yes">✓</span></td>
              </tr>
              <tr>
                <td><div class="comp-feature">Resort Facility Module</div><div class="comp-sub">Activities, day-use passes, zone POS</div></td>
                <td class="comp-legacy"><span class="check-no">✗</span></td>
                <td class="comp-legacy"><span class="check-no">✗</span></td>
                <td class="comp-pg"><span class="check-yes">✓</span></td>
              </tr>
              <tr>
                <td><div class="comp-feature">Multi-Vendor tenant SaaS</div><div class="comp-sub">Isolated database workspaces</div></td>
                <td class="comp-legacy"><span class="check-no">✗</span></td>
                <td class="comp-legacy"><span class="check-no">✗</span></td>
                <td class="comp-pg"><span class="check-yes">✓</span></td>
              </tr>
              <tr>
                <td><div class="comp-feature">POS ↔ Room Invoice Sync</div><div class="comp-sub">Real-time, automatic charge push</div></td>
                <td class="comp-legacy"><span class="check-no">✗</span></td>
                <td class="comp-legacy"><span class="check-no">✗</span></td>
                <td class="comp-pg"><span class="check-yes">✓</span></td>
              </tr>
              <tr>
                <td><div class="comp-feature">Flutter Mobile App</div><div class="comp-sub">Full rooms, POS, reports operations</div></td>
                <td class="comp-legacy"><span class="check-no">✗</span></td>
                <td class="comp-legacy"><span class="check-partial">~</span></td>
                <td class="comp-pg"><span class="check-yes">✓</span></td>
              </tr>
              <tr>
                <td><div class="comp-feature">White-Label Guest Website</div><div class="comp-sub">Custom domain + branded themes</div></td>
                <td class="comp-legacy"><span class="check-no">✗</span></td>
                <td class="comp-legacy"><span class="check-no">✗</span></td>
                <td class="comp-pg"><span class="check-yes">✓</span></td>
              </tr>
              <tr>
                <td><div class="comp-feature">India-Specific Parameters</div><div class="comp-sub">GST, Aadhaar KYC, UPI QR, INR currency</div></td>
                <td class="comp-legacy"><span class="check-partial">~</span></td>
                <td class="comp-legacy"><span class="check-no">✗</span></td>
                <td class="comp-pg"><span class="check-yes">✓</span></td>
              </tr>
            </tbody>
          </table>
        </div>
        <div style="margin-top:1.5rem;font-size:0.72rem;color:var(--ink-soft);text-align:center;font-weight:500;">✓ Fully supported  ·  ~ Partial / requires add-on  ·  ✗ Not supported</div>
      </div>
    </section>
"""

testimonials_heading = '<!-- 6) Testimonials Section -->'
if testimonials_heading in landing2_content:
    print("Found Testimonials Section. Injecting Comparison Section before it...")
    landing2_content = landing2_content.replace(testimonials_heading, comparison_table_html + '\n\n    ' + testimonials_heading)


# Let's write the Javascript updates
additional_js_logic = """
    // ── WEBGL CINEMATIC FLUID GRADIENT BACKGROUND ──
    function initWebGLCinematic() {
      const canvas = document.getElementById('webgl-canvas');
      if (!canvas) return;

      const gl = canvas.getContext('webgl');
      if (!gl) {
        console.warn('WebGL not supported');
        canvas.style.display = 'none';
        return;
      }

      const vsSource = `
        attribute vec2 position;
        void main() {
          gl_Position = vec4(position, 0.0, 1.0);
        }
      `;

      const fsSource = `
        precision mediump float;
        uniform vec2 u_resolution;
        uniform float u_time;
        uniform vec2 u_mouse;

        vec3 permute(vec3 x) { return mod(((x*34.0)+1.0)*x, 289.0); }
        float snoise(vec2 v){
          const vec4 C = vec4(0.211324865405187, 0.366025403784439,
                   -0.577350269189626, 0.024390243902439);
          vec2 i  = floor(v + dot(v, C.yy) );
          vec2 x0 = v -   i + dot(i, C.xx);
          vec2 i1;
          i1 = (x0.x > x0.y) ? vec2(1.0, 0.0) : vec2(0.0, 1.0);
          vec4 x12 = x0.xyxy + C.xxzz;
          x12.xy -= i1;
          i = mod(i, 289.0);
          vec3 p = permute( permute( i.y + vec3(0.0, i1.y, 1.0 ))
          + i.x + vec3(0.0, i1.x, 1.0 ));
          vec3 m = max(0.5 - vec3(dot(x0,x0), dot(x12.xy,x12.xy),
            dot(x12.zw,x12.zw)), 0.0);
          m = m*m ;
          m = m*m ;
          vec3 x = 2.0 * fract(p * C.www) - 1.0;
          vec3 h = abs(x) - 0.5;
          vec3 a0 = x - floor(x + 0.5);
          vec3 g = sin(a0*2.0*3.14159) * (1.0 - abs(h)) + h;
          vec3 y = max(0.5 - vec3(dot(x0,x0), dot(x12.xy,x12.xy),
            dot(x12.zw,x12.zw)), 0.0);
          return 130.0 * dot(m, g);
        }

        void main() {
          vec2 uv = gl_FragCoord.xy / u_resolution.xy;
          vec2 uv1 = uv * 2.0 - 1.0;
          uv1.x *= u_resolution.x / u_resolution.y;

          float mDist = length(uv - u_mouse);
          float mouseInfluence = smoothstep(0.7, 0.0, mDist) * 0.15;

          float n1 = snoise(uv1 * 0.9 + vec2(u_time * 0.03, u_time * 0.015)) * 0.5 + 0.5;
          float n2 = snoise(uv1 * 1.3 - vec2(u_time * 0.02, -u_time * 0.01) + u_mouse * 0.05) * 0.5 + 0.5;
          float n3 = snoise(uv1 * 0.7 + vec2(sin(u_time * 0.01), cos(u_time * 0.02))) * 0.5 + 0.5;

          vec3 color1 = vec3(0.047, 0.063, 0.141); // #0c1020 Deep dark
          vec3 color2 = vec3(0.059, 0.184, 0.388); // #0f2f63 Navy base
          vec3 color3 = vec3(0.145, 0.388, 0.788); // #2563c9 Royal blue
          vec3 color4 = vec3(0.035, 0.431, 0.592); // #0b6e97 Teal highlight

          vec3 finalColor = mix(color1, color2, n1);
          finalColor = mix(finalColor, color3, n2 * 0.65);
          finalColor = mix(finalColor, color4, n3 * 0.3 + mouseInfluence);

          float vignette = uv.x * uv.y * (1.0 - uv.x) * (1.0 - uv.y);
          vignette = clamp(pow(16.0 * vignette, 0.25), 0.0, 1.0);
          finalColor *= mix(0.5, 1.0, vignette);

          gl_FragColor = vec4(finalColor, 1.0);
        }
      `;

      function createShader(gl, type, source) {
        const shader = gl.createShader(type);
        gl.shaderSource(shader, source);
        gl.compileShader(shader);
        if (!gl.getShaderParameter(shader, gl.COMPILE_STATUS)) {
          console.error(gl.getShaderInfoLog(shader));
          gl.deleteShader(shader);
          return null;
        }
        return shader;
      }

      const vs = createShader(gl, gl.VERTEX_SHADER, vsSource);
      const fs = createShader(gl, gl.FRAGMENT_SHADER, fsSource);
      if (!vs || !fs) return;

      const program = gl.createProgram();
      gl.attachShader(program, vs);
      gl.attachShader(program, fs);
      gl.linkProgram(program);
      if (!gl.getProgramParameter(program, gl.LINK_STATUS)) {
        console.error(gl.getProgramInfoLog(program));
        return;
      }

      const positionAttributeLocation = gl.getAttribLocation(program, 'position');
      const resolutionUniformLocation = gl.getUniformLocation(program, 'u_resolution');
      const timeUniformLocation = gl.getUniformLocation(program, 'u_time');
      const mouseUniformLocation = gl.getUniformLocation(program, 'u_mouse');

      const positionBuffer = gl.createBuffer();
      gl.bindBuffer(gl.ARRAY_BUFFER, positionBuffer);
      const positions = [
        -1, -1,
         1, -1,
        -1,  1,
        -1,  1,
         1, -1,
         1,  1,
      ];
      gl.bufferData(gl.ARRAY_BUFFER, new Float32Array(positions), gl.STATIC_DRAW);

      let mouseX = 0.5;
      let mouseY = 0.5;
      let targetMouseX = 0.5;
      let targetMouseY = 0.5;

      window.addEventListener('mousemove', (e) => {
        targetMouseX = e.clientX / window.innerWidth;
        targetMouseY = 1.0 - (e.clientY / window.innerHeight);
      });

      function resizeCanvas() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
        gl.viewport(0, 0, gl.canvas.width, gl.canvas.height);
      }
      window.addEventListener('resize', resizeCanvas);
      resizeCanvas();

      let startTime = performance.now();

      function render() {
        const time = (performance.now() - startTime) * 0.001;

        mouseX += (targetMouseX - mouseX) * 0.08;
        mouseY += (targetMouseY - mouseY) * 0.08;

        gl.useProgram(program);
        gl.enableVertexAttribArray(positionAttributeLocation);
        gl.bindBuffer(gl.ARRAY_BUFFER, positionBuffer);
        gl.vertexAttribPointer(positionAttributeLocation, 2, gl.FLOAT, false, 0, 0);

        gl.uniform2f(resolutionUniformLocation, gl.canvas.width, gl.canvas.height);
        gl.uniform1f(timeUniformLocation, time);
        gl.uniform2f(mouseUniformLocation, mouseX, mouseY);

        gl.drawArrays(gl.TRIANGLES, 0, 6);
        requestAnimationFrame(render);
      }
      requestAnimationFrame(render);
    }
    initWebGLCinematic();


    // ── INTERACTIVE DEMO DASHBOARD WIDGET ──
    const heroTabData = {
      hotel: {
        metrics: `
          <div class="mock-metric"><div class="mock-metric-num m-blue">34</div><div class="mock-metric-lbl">Delayed<br>Checkout</div></div>
          <div class="mock-metric"><div class="mock-metric-num m-gold">30</div><div class="mock-metric-lbl">Pending<br>Check-In</div></div>
          <div class="mock-metric"><div class="mock-metric-num m-green">47</div><div class="mock-metric-lbl">Active<br>Bookings</div></div>
          <div class="mock-metric"><div class="mock-metric-num m-red">20</div><div class="mock-metric-lbl">Available<br>Rooms</div></div>
        `,
        grid: `
          <div class="mock-bookings" id="bookingsBox">
            <div class="mock-section-title">Active Bookings</div>
            <div class="mock-row">
              <div><div class="mock-row-name">Nitesh Sharma</div><div class="mock-row-sub">Room 201 · Jan 18</div></div>
              <div style="text-align:right"><div class="mock-tag tag-daily">Daily</div><div class="mock-amount" style="margin-top:3px">₹1,121</div></div>
            </div>
            <div class="mock-row">
              <div><div class="mock-row-name">Ankit Verma</div><div class="mock-row-sub">Suite A · Jan 20</div></div>
              <div style="text-align:right"><div class="mock-tag tag-monthly">Monthly</div><div class="mock-amount" style="margin-top:3px">₹19,057</div></div>
            </div>
            <div class="mock-row">
              <div><div class="mock-row-name">Priya Mehta</div><div class="mock-row-sub">Room 105 · 14:00</div></div>
              <div style="text-align:right"><div class="mock-tag tag-hourly">2h Hourly</div><div class="mock-amount" style="margin-top:3px">₹446</div></div>
            </div>
          </div>
          <div class="mock-chart-box">
            <div class="mock-section-title">Revenue (INR)</div>
            <div class="mock-bars">
              <div class="mock-bar bar-1"></div>
              <div class="mock-bar bar-2"></div>
              <div class="mock-bar bar-3"></div>
              <div class="mock-bar bar-4"></div>
              <div class="mock-bar bar-5"></div>
              <div class="mock-bar bar-6"></div>
            </div>
            <div class="mock-chart-labels">
              <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
            </div>
          </div>
        `,
        status: `
          <div class="mock-status"><div class="status-dot dot-green"></div><div class="mock-status-text"><strong>Restaurant POS</strong>3 live orders</div></div>
          <div class="mock-status"><div class="status-dot dot-blue"></div><div class="mock-status-text"><strong>Bar Operations</strong>Table 9 pending</div></div>
          <div class="mock-status"><div class="status-dot dot-gold"></div><div class="mock-status-text"><strong>Event BEO</strong>Hans Wedding</div></div>
        `
      },
      restaurant: {
        metrics: `
          <div class="mock-metric"><div class="mock-metric-num m-blue">12</div><div class="mock-metric-lbl">Live<br>Orders</div></div>
          <div class="mock-metric"><div class="mock-metric-num m-gold">8</div><div class="mock-metric-lbl">KOT<br>Pending</div></div>
          <div class="mock-metric"><div class="mock-metric-num m-green">14</div><div class="mock-metric-lbl">Tables<br>Occupied</div></div>
          <div class="mock-metric"><div class="mock-metric-num m-red">95%</div><div class="mock-metric-lbl">Kitchen<br>Efficiency</div></div>
        `,
        grid: `
          <div class="mock-bookings" id="bookingsBox">
            <div class="mock-section-title">Live Kitchen Orders</div>
            <div class="mock-row">
              <div><div class="mock-row-name">Table 3 · KOT 244</div><div class="mock-row-sub">Butter Chicken, Naan</div></div>
              <div style="text-align:right"><div class="mock-tag tag-daily" style="background:rgba(0,212,168,0.2);color:#00d4a8;border-color:rgba(0,212,168,0.3)">KOT Live</div><div class="mock-amount" style="margin-top:3px">₹425</div></div>
            </div>
            <div class="mock-row">
              <div><div class="mock-row-name">Room 204 · Service</div><div class="mock-row-sub">Club Sandwich, Coffee</div></div>
              <div style="text-align:right"><div class="mock-tag tag-hourly">Room Push</div><div class="mock-amount" style="margin-top:3px">₹280</div></div>
            </div>
            <div class="mock-row">
              <div><div class="mock-row-name">Table 5 · KOT 245</div><div class="mock-row-sub">Dal Makhani, Roti x4</div></div>
              <div style="text-align:right"><div class="mock-tag tag-monthly" style="background:rgba(255,215,0,0.15);color:#ffd700;border-color:rgba(255,215,0,0.25)">KOT Prep</div><div class="mock-amount" style="margin-top:3px">₹310</div></div>
            </div>
          </div>
          <div class="mock-chart-box">
            <div class="mock-section-title">Orders by Hour</div>
            <div class="mock-bars">
              <div class="mock-bar bar-1" style="height:30%;background:linear-gradient(180deg,#00d4a8,rgba(0,212,168,0.2))"></div>
              <div class="mock-bar bar-2" style="height:55%;background:linear-gradient(180deg,#00d4a8,rgba(0,212,168,0.2))"></div>
              <div class="mock-bar bar-3" style="height:90%;background:linear-gradient(180deg,#00d4a8,rgba(0,212,168,0.2))"></div>
              <div class="mock-bar bar-4" style="height:80%;background:linear-gradient(180deg,#00d4a8,rgba(0,212,168,0.2))"></div>
              <div class="mock-bar bar-5" style="height:45%;background:linear-gradient(180deg,#00d4a8,rgba(0,212,168,0.2))"></div>
              <div class="mock-bar bar-6" style="height:25%;background:linear-gradient(180deg,#00d4a8,rgba(0,212,168,0.2))"></div>
            </div>
            <div class="mock-chart-labels">
              <span>12p</span><span>2p</span><span>4p</span><span>6p</span><span>8p</span><span>10p</span>
            </div>
          </div>
        `,
        status: `
          <div class="mock-status"><div class="status-dot dot-green"></div><div class="mock-status-text"><strong>Kitchen Status</strong>Online · Active</div></div>
          <div class="mock-status"><div class="status-dot dot-blue"></div><div class="mock-status-text"><strong>Auto Room Sync</strong>Connected</div></div>
          <div class="mock-status"><div class="status-dot dot-gold"></div><div class="mock-status-text"><strong>Thermal Printer</strong>Ready (Mum Kitchen)</div></div>
        `
      },
      bar: {
        metrics: `
          <div class="mock-metric"><div class="mock-metric-num m-blue">18</div><div class="mock-metric-lbl">Liquors<br>On Peg</div></div>
          <div class="mock-metric"><div class="mock-metric-num m-gold">5</div><div class="mock-metric-lbl">Tables<br>Active</div></div>
          <div class="mock-metric"><div class="mock-metric-num m-green">₹14,200</div><div class="mock-metric-lbl">Bar Sales<br>Today</div></div>
          <div class="mock-metric"><div class="mock-metric-num m-red">3</div><div class="mock-metric-lbl">Bartenders<br>Active</div></div>
        `,
        grid: `
          <div class="mock-bookings" id="bookingsBox">
            <div class="mock-section-title">Active Table Bills</div>
            <div class="mock-row">
              <div><div class="mock-row-name">Table 12 · Bill 102</div><div class="mock-row-sub">Kingfisher Pint x4</div></div>
              <div style="text-align:right"><div class="mock-tag tag-daily" style="background:rgba(255,215,0,0.15);color:#ffd700;border-color:rgba(255,215,0,0.25)">Drinks Served</div><div class="mock-amount" style="margin-top:3px">₹640</div></div>
            </div>
            <div class="mock-row">
              <div><div class="mock-row-name">Table 9 · Bill 103</div><div class="mock-row-sub">Old Monk Large x2</div></div>
              <div style="text-align:right"><div class="mock-tag tag-hourly" style="background:rgba(255,215,0,0.15);color:#ffd700;border-color:rgba(255,215,0,0.25)">New Pegs</div><div class="mock-amount" style="margin-top:3px">₹360</div></div>
            </div>
            <div class="mock-row">
              <div><div class="mock-row-name">Table 2 · Bill 104</div><div class="mock-row-sub">Sula Shiraz Bottle</div></div>
              <div style="text-align:right"><div class="mock-tag tag-monthly" style="background:rgba(255,215,0,0.15);color:#ffd700;border-color:rgba(255,215,0,0.25)">Billed</div><div class="mock-amount" style="margin-top:3px">₹1,800</div></div>
            </div>
          </div>
          <div class="mock-chart-box">
            <div class="mock-section-title">Bar Hourly Sales</div>
            <div class="mock-bars">
              <div class="mock-bar bar-1" style="height:15%;background:linear-gradient(180deg,#ffd700,rgba(255,215,0,0.2))"></div>
              <div class="mock-bar bar-2" style="height:35%;background:linear-gradient(180deg,#ffd700,rgba(255,215,0,0.2))"></div>
              <div class="mock-bar bar-3" style="height:60%;background:linear-gradient(180deg,#ffd700,rgba(255,215,0,0.2))"></div>
              <div class="mock-bar bar-4" style="height:90%;background:linear-gradient(180deg,#ffd700,rgba(255,215,0,0.2))"></div>
              <div class="mock-bar bar-5" style="height:95%;background:linear-gradient(180deg,#ffd700,rgba(255,215,0,0.2))"></div>
              <div class="mock-bar bar-6" style="height:70%;background:linear-gradient(180deg,#ffd700,rgba(255,215,0,0.2))"></div>
            </div>
            <div class="mock-chart-labels">
              <span>6p</span><span>7p</span><span>8p</span><span>9p</span><span>10p</span><span>11p</span>
            </div>
          </div>
        `,
        status: `
          <div class="mock-status"><div class="status-dot dot-green"></div><div class="mock-status-text"><strong>Inventory Status</strong>Excise Synced</div></div>
          <div class="mock-status"><div class="status-dot dot-blue"></div><div class="mock-status-text"><strong>Liquor Catalogue</strong>Indian Preset (Active)</div></div>
          <div class="mock-status"><div class="status-dot dot-gold"></div><div class="mock-status-text"><strong>Printer Status</strong>Connected (Bar counter)</div></div>
        `
      }
    };

    const hotelData = {
      all: {
        metrics: `
          <div class="mock-metric"><div class="mock-metric-num m-blue">34</div><div class="mock-metric-lbl">Delayed<br>Checkout</div></div>
          <div class="mock-metric"><div class="mock-metric-num m-gold">30</div><div class="mock-metric-lbl">Pending<br>Check-In</div></div>
          <div class="mock-metric"><div class="mock-metric-num m-green">47</div><div class="mock-metric-lbl">Active<br>Bookings</div></div>
          <div class="mock-metric"><div class="mock-metric-num m-red">20</div><div class="mock-metric-lbl">Available<br>Rooms</div></div>
        `,
        grid: `
          <div class="mock-bookings" id="bookingsBox">
            <div class="mock-section-title">Active Bookings (All Hotels)</div>
            <div class="mock-row">
              <div><div class="mock-row-name">Nitesh Sharma</div><div class="mock-row-sub">Room 201 · Jan 18</div></div>
              <div style="text-align:right"><div class="mock-tag tag-daily">Daily</div><div class="mock-amount" style="margin-top:3px">₹1,121</div></div>
            </div>
            <div class="mock-row">
              <div><div class="mock-row-name">Ankit Verma</div><div class="mock-row-sub">Suite A · Jan 20</div></div>
              <div style="text-align:right"><div class="mock-tag tag-monthly">Monthly</div><div class="mock-amount" style="margin-top:3px">₹19,057</div></div>
            </div>
            <div class="mock-row">
              <div><div class="mock-row-name">Priya Mehta</div><div class="mock-row-sub">Room 105 · 14:00</div></div>
              <div style="text-align:right"><div class="mock-tag tag-hourly">2h Hourly</div><div class="mock-amount" style="margin-top:3px">₹446</div></div>
            </div>
          </div>
          <div class="mock-chart-box">
            <div class="mock-section-title">Revenue (INR)</div>
            <div class="mock-bars">
              <div class="mock-bar bar-1"></div>
              <div class="mock-bar bar-2"></div>
              <div class="mock-bar bar-3"></div>
              <div class="mock-bar bar-4"></div>
              <div class="mock-bar bar-5"></div>
              <div class="mock-bar bar-6"></div>
            </div>
            <div class="mock-chart-labels">
              <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
            </div>
          </div>
        `,
        status: `
          <div class="mock-status"><div class="status-dot dot-green"></div><div class="mock-status-text"><strong>Restaurant POS</strong>3 live orders</div></div>
          <div class="mock-status"><div class="status-dot dot-blue"></div><div class="mock-status-text"><strong>Bar Operations</strong>Table 9 pending</div></div>
          <div class="mock-status"><div class="status-dot dot-gold"></div><div class="mock-status-text"><strong>Event BEO</strong>Hans Wedding</div></div>
        `
      },
      regency: {
        metrics: `
          <div class="mock-metric"><div class="mock-metric-num m-blue">12</div><div class="mock-metric-lbl">Delayed<br>Checkout</div></div>
          <div class="mock-metric"><div class="mock-metric-num m-gold">8</div><div class="mock-metric-lbl">Pending<br>Check-In</div></div>
          <div class="mock-metric"><div class="mock-metric-num m-green">22</div><div class="mock-metric-lbl">Active<br>Bookings</div></div>
          <div class="mock-metric"><div class="mock-metric-num m-red">10</div><div class="mock-metric-lbl">Available<br>Rooms</div></div>
        `,
        grid: `
          <div class="mock-bookings" id="bookingsBox">
            <div class="mock-section-title">Active Bookings (Grand Regency)</div>
            <div class="mock-row">
              <div><div class="mock-row-name">Rajesh Sharma</div><div class="mock-row-sub">Suite A · Jan 18</div></div>
              <div style="text-align:right"><div class="mock-tag tag-daily">Daily</div><div class="mock-amount" style="margin-top:3px">₹2,500</div></div>
            </div>
            <div class="mock-row">
              <div><div class="mock-row-name">Hans Ojha</div><div class="mock-row-sub">Room 102 · Jan 19</div></div>
              <div style="text-align:right"><div class="mock-tag tag-daily" style="background:rgba(0,212,168,0.2);color:#00d4a8;border-color:rgba(0,212,168,0.3)">Daily</div><div class="mock-amount" style="margin-top:3px">₹1,800</div></div>
            </div>
            <div class="mock-row">
              <div><div class="mock-row-name">Vikram Aditya</div><div class="mock-row-sub">Room 203 · Jan 20</div></div>
              <div style="text-align:right"><div class="mock-tag tag-monthly">Monthly</div><div class="mock-amount" style="margin-top:3px">₹22,000</div></div>
            </div>
          </div>
          <div class="mock-chart-box">
            <div class="mock-section-title">Revenue (INR)</div>
            <div class="mock-bars">
              <div class="mock-bar bar-1" style="height:40%"></div>
              <div class="mock-bar bar-2" style="height:60%"></div>
              <div class="mock-bar bar-3" style="height:80%"></div>
              <div class="mock-bar bar-4" style="height:50%"></div>
              <div class="mock-bar bar-5" style="height:70%"></div>
              <div class="mock-bar bar-6" style="height:90%"></div>
            </div>
            <div class="mock-chart-labels">
              <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
            </div>
          </div>
        `,
        status: `
          <div class="mock-status"><div class="status-dot dot-green"></div><div class="mock-status-text"><strong>Laundry</strong>2 baskets pending</div></div>
          <div class="mock-status"><div class="status-dot dot-blue"></div><div class="mock-status-text"><strong>Room Service</strong>Room 102 KOT</div></div>
          <div class="mock-status"><div class="status-dot dot-gold"></div><div class="mock-status-text"><strong>Banquets</strong>Ready for Evening</div></div>
        `
      },
      palace: {
        metrics: `
          <div class="mock-metric"><div class="mock-metric-num m-blue">15</div><div class="mock-metric-lbl">Delayed<br>Checkout</div></div>
          <div class="mock-metric"><div class="mock-metric-num m-gold">14</div><div class="mock-metric-lbl">Pending<br>Check-In</div></div>
          <div class="mock-metric"><div class="mock-metric-num m-green">16</div><div class="mock-metric-lbl">Active<br>Bookings</div></div>
          <div class="mock-metric"><div class="mock-metric-num m-red">6</div><div class="mock-metric-lbl">Available<br>Rooms</div></div>
        `,
        grid: `
          <div class="mock-bookings" id="bookingsBox">
            <div class="mock-section-title">Active Bookings (Shiv Palace)</div>
            <div class="mock-row">
              <div><div class="mock-row-name">Pankaj Kumar</div><div class="mock-row-sub">Room 205 · Jan 18</div></div>
              <div style="text-align:right"><div class="mock-tag tag-monthly">Monthly</div><div class="mock-amount" style="margin-top:3px">₹15,000</div></div>
            </div>
            <div class="mock-row">
              <div><div class="mock-row-name">Priya Mehta</div><div class="mock-row-sub">Room 101 · 15:00</div></div>
              <div style="text-align:right"><div class="mock-tag tag-hourly">3h Hourly</div><div class="mock-amount" style="margin-top:3px">₹500</div></div>
            </div>
            <div class="mock-row">
              <div><div class="mock-row-name">Neeraj Soni</div><div class="mock-row-sub">Room 103 · Jan 19</div></div>
              <div style="text-align:right"><div class="mock-tag tag-daily">Daily</div><div class="mock-amount" style="margin-top:3px">₹1,200</div></div>
            </div>
          </div>
          <div class="mock-chart-box">
            <div class="mock-section-title">Revenue (INR)</div>
            <div class="mock-bars">
              <div class="mock-bar bar-1" style="height:30%"></div>
              <div class="mock-bar bar-2" style="height:45%"></div>
              <div class="mock-bar bar-3" style="height:70%"></div>
              <div class="mock-bar bar-4" style="height:85%"></div>
              <div class="mock-bar bar-5" style="height:60%"></div>
              <div class="mock-bar bar-6" style="height:75%"></div>
            </div>
            <div class="mock-chart-labels">
              <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
            </div>
          </div>
        `,
        status: `
          <div class="mock-status"><div class="status-dot dot-green"></div><div class="mock-status-text"><strong>Bar Sync</strong>Excise compliant</div></div>
          <div class="mock-status"><div class="status-dot dot-blue"></div><div class="mock-status-text"><strong>Main Gate</strong>Camera online</div></div>
          <div class="mock-status"><div class="status-dot dot-gold"></div><div class="mock-status-text"><strong>Staff Duty</strong>Night shift assigned</div></div>
        `
      }
    };

    let selectedHotel = 'all';

    function toggleHotelDropdown(event) {
      event.stopPropagation();
      const dropdown = document.getElementById('hotelDropdown');
      dropdown.classList.toggle('show');
    }

    document.addEventListener('click', () => {
      const dropdown = document.getElementById('hotelDropdown');
      if (dropdown) dropdown.classList.remove('show');
    });

    const switcherLabel = document.getElementById('switcherLabel');
    const tabButtons = document.querySelectorAll('.mock-tab');
    const metricBox = document.getElementById('heroMetrics');
    const gridBox = document.getElementById('heroGrid');
    const statusBox = document.getElementById('statusBox');

    function updateMockDashboard() {
      metricBox.style.opacity = 0;
      gridBox.style.opacity = 0;
      statusBox.style.opacity = 0;

      setTimeout(() => {
        const activeTab = document.querySelector('.mock-tab.active').getAttribute('data-tab');
        
        if (activeTab === 'hotel') {
          metricBox.innerHTML = hotelData[selectedHotel].metrics;
          gridBox.innerHTML = hotelData[selectedHotel].grid;
          statusBox.innerHTML = hotelData[selectedHotel].status;
        } else {
          metricBox.innerHTML = heroTabData[activeTab].metrics;
          gridBox.innerHTML = heroTabData[activeTab].grid;
          statusBox.innerHTML = heroTabData[activeTab].status;
        }

        metricBox.style.opacity = 1;
        gridBox.style.opacity = 1;
        statusBox.style.opacity = 1;
      }, 200);
    }

    tabButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        tabButtons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        updateMockDashboard();
      });
    });

    document.querySelectorAll('.switcher-item').forEach(item => {
      item.addEventListener('click', (e) => {
        e.stopPropagation();
        selectedHotel = item.getAttribute('data-val');
        
        document.querySelectorAll('.switcher-item').forEach(x => x.classList.remove('active'));
        item.classList.add('active');
        
        switcherLabel.innerHTML = item.textContent + ' ▾';
        document.getElementById('hotelDropdown').classList.remove('show');
        
        const activeTab = document.querySelector('.mock-tab.active').getAttribute('data-tab');
        if (activeTab === 'hotel') {
          updateMockDashboard();
        }
      });
    });


    // ── SMART CALENDAR MODULE SELECTOR ──
    const calendarDaysData = {
      daily: `
        <div class="cal-day-cell booked"><span class="cal-d">Mon</span><span class="cal-n">14</span><span class="cal-label">Daily</span></div>
        <div class="cal-day-cell"><span class="cal-d">Tue</span><span class="cal-n">15</span></div>
        <div class="cal-day-cell"><span class="cal-d">Wed</span><span class="cal-n">16</span></div>
        <div class="cal-day-cell booked"><span class="cal-d">Thu</span><span class="cal-n">17</span><span class="cal-label">Daily</span></div>
        <div class="cal-day-cell booked"><span class="cal-d">Fri</span><span class="cal-n">18</span><span class="cal-label">Daily</span></div>
      `,
      hourly: `
        <div class="cal-day-cell booked-gold"><span class="cal-d">Mon</span><span class="cal-n">14</span><span class="cal-label">2h Slot</span></div>
        <div class="cal-day-cell booked-gold"><span class="cal-d">Tue</span><span class="cal-n">15</span><span class="cal-label">4h Slot</span></div>
        <div class="cal-day-cell"><span class="cal-d">Wed</span><span class="cal-n">16</span></div>
        <div class="cal-day-cell"><span class="cal-d">Thu</span><span class="cal-n">17</span></div>
        <div class="cal-day-cell booked-gold"><span class="cal-d">Fri</span><span class="cal-n">18</span><span class="cal-label">3h Slot</span></div>
      `,
      monthly: `
        <div class="cal-day-cell booked-mint"><span class="cal-d">Mon</span><span class="cal-n">14</span><span class="cal-label">Monthly</span></div>
        <div class="cal-day-cell booked-mint"><span class="cal-d">Tue</span><span class="cal-n">15</span><span class="cal-label">Monthly</span></div>
        <div class="cal-day-cell booked-mint"><span class="cal-d">Wed</span><span class="cal-n">16</span><span class="cal-label">Monthly</span></div>
        <div class="cal-day-cell booked-mint"><span class="cal-d">Thu</span><span class="cal-n">17</span><span class="cal-label">Monthly</span></div>
        <div class="cal-day-cell booked-mint"><span class="cal-d">Fri</span><span class="cal-n">18</span><span class="cal-label">Monthly</span></div>
      `
    };

    const calendarBtnRow = document.querySelectorAll('.booking-type-btn');
    const calendarStrip = document.getElementById('calendarStrip');

    calendarBtnRow.forEach(btn => {
      btn.addEventListener('click', () => {
        calendarBtnRow.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const type = btn.getAttribute('data-type');
        calendarStrip.style.opacity = 0;
        setTimeout(() => {
          calendarStrip.innerHTML = calendarDaysData[type];
          calendarStrip.style.opacity = 1;
        }, 200);
      });
    });


    // ── POS SYNC REAL-TIME VISUAL LOOP ──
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
    }

    setInterval(runSyncVisualAnimation, 3000);
    runSyncVisualAnimation();


    // ── MULTI-VENDOR ARCHITECTURE HIGHLIGHTER ──
    let activeLayerIdx = 0;
    const layers = ['layerSuper', 'layerVendor', 'layerModule', 'layerStaff'];

    function rotateLayerHighlight() {
      layers.forEach(id => {
        const el = document.getElementById(id);
        if (el) el.classList.remove('layer-active');
      });

      const activeEl = document.getElementById(layers[activeLayerIdx]);
      if (activeEl) activeEl.classList.add('layer-active');

      activeLayerIdx = (activeLayerIdx + 1) % layers.length;
    }

    setInterval(rotateLayerHighlight, 3000);
    rotateLayerHighlight();


    // ── FLUTTER MOBILE APP LOOP ──
    const phoneScreenStates = [
      `
      <div class="phone-screen-content" id="phoneAppContent">
        <div class="phone-header">
          <div class="phone-logo">PixelGo</div>
          <div class="phone-notif">🔔</div>
        </div>
        <div class="phone-metrics">
          <div class="ph-metric"><div class="ph-num" style="color:var(--brand)">47</div><div class="ph-lbl">Active Stays</div></div>
          <div class="ph-metric"><div class="ph-num" style="color:var(--brand-light)">20</div><div class="ph-lbl">Available</div></div>
          <div class="ph-metric"><div class="ph-num" style="color:var(--accent-gold)">₹3.2L</div><div class="ph-lbl">Month Revenue</div></div>
          <div class="ph-metric"><div class="ph-num" style="color:#ff6b8a">34</div><div class="ph-lbl">Delayed CO</div></div>
        </div>
        <div class="phone-actions">
          <div class="ph-action" style="border:1px solid rgba(76,111,255,0.3);background:rgba(76,111,255,0.1)"><span class="ph-action-icon">📋</span>Book Room</div>
          <div class="ph-action"><span class="ph-action-icon">🍽️</span>POS</div>
        </div>
        <div style="font-size:0.55rem;color:var(--ink-soft);margin-bottom:2px;text-transform:uppercase;letter-spacing:0.08em;font-weight:600">Recent Bookings</div>
        <div class="phone-bookings">
          <div class="ph-book-row">
            <div><div class="ph-book-name">Nitesh S.</div><div class="ph-book-sub">Room 201 · Daily</div></div>
            <span class="ph-book-status status-in">Checked In</span>
          </div>
          <div class="ph-book-row">
            <div><div class="ph-book-name">Ankit V.</div><div class="ph-book-sub">Suite A · Monthly</div></div>
            <span class="ph-book-status status-pending">Pending CI</span>
          </div>
        </div>
      </div>
      `,
      `
      <div class="phone-screen-content" id="phoneAppContent">
        <div class="phone-header" style="border-bottom:1px solid rgba(255,255,255,0.05);padding-bottom:6px;margin-bottom:8px">
          <div class="phone-logo" style="color:#fff;font-size:0.75rem">← Check In Guest</div>
          <div style="font-size:0.6rem;color:var(--brand-light)">Step 2 of 2</div>
        </div>
        <div style="flex-grow:1;display:flex;flex-direction:column;gap:8px;margin-top:4px">
          <div>
            <label style="font-size:0.5rem;color:var(--ink-soft);display:block;margin-bottom:2px">GUEST NAME</label>
            <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:6px;padding:6px 8px;font-size:0.65rem;color:#fff;font-weight:600">Hans Ojha</div>
          </div>
          <div>
            <label style="font-size:0.5rem;color:var(--ink-soft);display:block;margin-bottom:2px">ASSIGNED ROOM</label>
            <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:6px;padding:6px 8px;font-size:0.65rem;color:#fff;display:flex;justify-content:space-between;align-items:center">
              <span>Room 102 (Deluxe)</span>
              <span style="color:var(--brand-light);font-size:0.55rem">● Clean</span>
            </div>
          </div>
          <button style="background:var(--brand-light);color:#080b18;border:none;border-radius:8px;padding:8px;font-size:0.65rem;font-weight:700;margin-top:auto;cursor:pointer;box-shadow:0 4px 10px rgba(0,212,168,0.25)">✓ Confirm Check-In</button>
        </div>
      </div>
      `,
      `
      <div class="phone-screen-content" id="phoneAppContent">
        <div class="phone-header" style="border-bottom:1px solid rgba(255,255,255,0.05);padding-bottom:6px;margin-bottom:8px">
          <div class="phone-logo" style="color:#fff;font-size:0.75rem">← Restaurant POS</div>
          <div style="font-size:0.6rem;color:var(--accent-gold)">Table 5</div>
        </div>
        <div style="flex-grow:1;display:flex;flex-direction:column;gap:8px;margin-top:4px">
          <div style="font-size:0.55rem;color:var(--ink-soft);text-transform:uppercase;letter-spacing:0.08em">Ordered Items</div>
          <div style="display:flex;flex-direction:column;gap:6px">
            <div style="display:flex;justify-content:space-between;font-size:0.65rem;color:#fff">
              <span>Butter Chicken x1</span>
              <span>₹425</span>
            </div>
            <div style="display:flex;justify-content:space-between;font-size:0.65rem;color:#fff">
              <span>Garlic Naan x3</span>
              <span>₹120</span>
            </div>
            <div style="border-top:1px dashed rgba(255,255,255,0.1);padding-top:6px;margin-top:2px;display:flex;justify-content:space-between;font-size:0.7rem;font-weight:700;color:var(--brand-light)">
              <span>Total Bill</span>
              <span>₹545</span>
            </div>
          </div>
          <button style="background:var(--brand);color:#fff;border:none;border-radius:8px;padding:8px;font-size:0.65rem;font-weight:700;margin-top:auto;cursor:pointer;box-shadow:0 4px 10px rgba(76,111,255,0.25)">⚡ Push to Room Invoice</button>
        </div>
      </div>
      `
    ];

    let phoneStateIdx = 0;
    function rotatePhoneScreen() {
      const screen = document.getElementById('phoneAppScreen');
      if(!screen) return;
      const content = screen.querySelector('.phone-screen-content');
      if(!content) return;

      content.style.opacity = 0;
      content.style.transform = 'translateX(-15px)';
      content.style.transition = 'opacity 0.25s, transform 0.25s';

      setTimeout(() => {
        phoneStateIdx = (phoneStateIdx + 1) % phoneScreenStates.length;
        screen.innerHTML = phoneScreenStates[phoneStateIdx];
        
        const newContent = screen.querySelector('.phone-screen-content');
        newContent.style.opacity = 0;
        newContent.style.transform = 'translateX(15px)';
        
        newContent.offsetHeight;

        newContent.style.transition = 'opacity 0.25s, transform 0.25s';
        newContent.style.opacity = 1;
        newContent.style.transform = 'translateX(0)';
      }, 250);
    }
    
    // Auto loop screen rotate
    setInterval(rotatePhoneScreen, 4000);
"""

script_end_tag = 'document.querySelectorAll(\'a[href^="#"]\').forEach(anchor => {'
if script_end_tag in landing2_content:
    print("Found script end triggers. Injecting additional JS handlers...")
    landing2_content = landing2_content.replace(script_end_tag, additional_js_logic + "\n\n    " + script_end_tag)

# Let's also register title reveals in the IntersectionObserver in landing2.html
reveal_titles_js = """
          if (id === 'programsTitle') {
            revealLines(entry.target, ["Built for", "every outlet"], 950, 0, 120);
          } else if (id === 'liveDashboardTitle') {
            revealLines(entry.target, ["Live operations", "command room"], 950, 0, 120);
          } else if (id === 'problemTitle') {
            revealLines(entry.target, ["The Fragmentation", "Trap."], 950, 0, 120);
          } else if (id === 'featBookingTitle') {
            revealLines(entry.target, ["Triple-Threat", "Booking Engine"], 950, 0, 120);
          } else if (id === 'featSyncTitle') {
            revealLines(entry.target, ["POS ↔ Room", "Perfect Sync"], 950, 0, 120);
          } else if (id === 'featVendorTitle') {
            revealLines(entry.target, ["Multi-Vendor.", "Infinitely Scalable."], 950, 0, 120);
          } else if (id === 'mobileTitle') {
            revealLines(entry.target, ["Your Hotel in", "your pocket"], 950, 0, 120);
          } else if (id === 'comparisonTableTitle') {
            revealLines(entry.target, ["Legacy tools vs.", "PixelGo HMS"], 950, 0, 120);
"""

original_reveal_titles_js = """          if (id === 'programsTitle') {
            revealLines(entry.target, ["Built for", "every outlet"], 950, 0, 120);"""

if original_reveal_titles_js in landing2_content:
    print("Found original reveal titles trigger. Injecting new ones...")
    landing2_content = landing2_content.replace(original_reveal_titles_js, reveal_titles_js)

original_trigger_list = "['programsTitle', 'facilitiesTitle', 'statsTitle', 'testimonialsTitle', 'footerCtaTitle']"
new_trigger_list = "['programsTitle', 'liveDashboardTitle', 'problemTitle', 'featBookingTitle', 'featSyncTitle', 'featVendorTitle', 'mobileTitle', 'comparisonTableTitle', 'statsTitle', 'testimonialsTitle', 'footerCtaTitle']"

if original_trigger_list in landing2_content:
    print("Found original titleObserver trigger list. Updating it...")
    landing2_content = landing2_content.replace(original_trigger_list, new_trigger_list)

# Write the result back to landing2.html
print("Writing result back to landing2.html...")
with open(landing2_path, 'w', encoding='utf-8') as f:
    f.write(landing2_content)

print("SUCCESS: landing2.html merged successfully!")
