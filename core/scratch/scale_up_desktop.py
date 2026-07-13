import os

landing2_path = r'F:\Codes\WIP\hotel\landing2.html'

print("Reading landing2.html...")
with open(landing2_path, 'rb') as f:
    content = f.read().decode('utf-8')

scale_override_css = """
    /* ==========================================================================
       TABLET & DESKTOP SCALE-UP OVERRIDES (1024px+)
       ========================================================================== */
    @media (min-width: 1024px) {
      /* Typography scale-up */
      .eyebrow {
        font-size: 0.85rem !important;
        letter-spacing: 0.12em !important;
      }
      
      /* Dashboard Section scaling */
      .dashboard-intro h2 {
        font-size: 3.8rem !important;
        margin-bottom: 2rem !important;
      }
      .dashboard-intro p {
        font-size: 1rem !important;
        line-height: 1.65 !important;
        margin-bottom: 2.5rem !important;
      }
      .dashboard-mock {
        max-width: 44rem !important; /* Larger mock on desktop */
        padding: 2rem !important;
        border-radius: 1.25rem !important;
      }
      .mock-tab {
        padding: 0.5rem 1rem !important;
        font-size: 0.8rem !important;
      }
      .mock-switcher {
        padding: 0.5rem 1rem !important;
        font-size: 0.78rem !important;
      }
      .mock-metrics {
        gap: 0.75rem !important;
        margin-bottom: 1.5rem !important;
      }
      .mock-metric {
        padding: 1rem 0.75rem !important;
        border-radius: 0.75rem !important;
      }
      .mock-metric-num {
        font-size: 1.5rem !important;
      }
      .mock-metric-lbl {
        font-size: 0.65rem !important;
        margin-top: 0.375rem !important;
      }
      .mock-section-title {
        font-size: 0.72rem !important;
        margin-bottom: 0.75rem !important;
      }
      .mock-bookings {
        padding: 1.25rem !important;
        border-radius: 0.875rem !important;
      }
      .mock-row {
        padding: 0.625rem 0 !important;
      }
      .mock-row-name {
        font-size: 0.82rem !important;
      }
      .mock-row-sub {
        font-size: 0.72rem !important;
      }
      .mock-tag {
        font-size: 0.62rem !important;
        padding: 3px 7px !important;
      }
      .mock-amount {
        font-size: 0.82rem !important;
      }
      .mock-chart-box {
        padding: 1.25rem !important;
        border-radius: 0.875rem !important;
      }
      .mock-bars {
        height: 100px !important;
        gap: 0.5rem !important;
      }
      .mock-chart-labels {
        margin-top: 0.625rem !important;
        gap: 0.5rem !important;
      }
      .mock-chart-labels span {
        font-size: 0.65rem !important;
      }
      .mock-status-row {
        gap: 0.75rem !important;
        margin-top: 1rem !important;
      }
      .mock-status {
        padding: 0.75rem !important;
        border-radius: 0.75rem !important;
      }
      .status-dot {
        width: 0.5rem !important;
        height: 0.5rem !important;
      }
      .mock-status-text {
        font-size: 0.7rem !important;
      }
      .mock-status-text strong {
        font-size: 0.78rem !important;
      }

      /* Problem Section scaling */
      .problem-header h2 {
        font-size: 4.2rem !important;
      }
      .problem-header p {
        font-size: 1rem !important;
      }
      .bento-card {
        height: 420px !important; /* Taller bento cards */
        padding: 2rem !important;
      }
      .bento-title {
        font-size: 1.15rem !important;
        margin-bottom: 0.5rem !important;
      }
      .bento-desc {
        font-size: 0.875rem !important;
        margin-bottom: 1.5rem !important;
      }
      
      /* Bento Visuals */
      .bento-flow-row {
        padding: 0.75rem 1rem !important;
        font-size: 0.82rem !important;
      }
      .bento-flow-arrow {
        font-size: 1.1rem !important;
      }
      .bento-metric-val {
        font-size: 2rem !important;
      }
      .bento-chart-bars {
        height: 65px !important;
      }
      .bento-cal-grid {
        gap: 0.5rem !important;
        max-width: 14rem !important;
      }
      .bento-cal-cell {
        font-size: 0.82rem !important;
      }
      .bento-cal-badge {
        font-size: 0.55rem !important;
        padding: 2px 4px !important;
      }
      .bento-aadhaar-card {
        padding: 1.125rem !important;
        max-width: 19rem !important;
      }
      .bento-aadhaar-header span {
        font-size: 0.8rem !important;
      }
      .bento-aadhaar-body {
        font-size: 0.72rem !important;
        line-height: 1.5 !important;
      }
      .bento-kyc-step {
        font-size: 0.82rem !important;
        gap: 0.5rem !important;
      }
      .bento-task-row {
        font-size: 0.78rem !important;
        padding: 0.625rem 0.75rem !important;
      }
      .bento-task-dot {
        width: 8px !important;
        height: 8px !important;
      }

      /* Capabilities Feature Grid scaling */
      .feature-content h2 {
        font-size: 3.8rem !important;
        margin-bottom: 2rem !important;
      }
      .feature-content p {
        font-size: 1rem !important;
        line-height: 1.65 !important;
        margin-bottom: 2.5rem !important;
      }
      .feature-point-icon {
        width: 3.2rem !important;
        height: 3.2rem !important;
        font-size: 1.35rem !important;
        border-radius: 0.875rem !important;
      }
      .feature-point-text h4 {
        font-size: 1.05rem !important;
      }
      .feature-point-text p {
        font-size: 0.875rem !important;
      }
      
      /* Detailed Capability visual widgets */
      .booking-engine-vis {
        max-width: 34rem !important; /* Larger visual card */
        padding: 2rem !important;
        border-radius: 1.25rem !important;
      }
      .booking-type-btn {
        padding: 1.25rem 0.75rem !important;
        border-radius: 1rem !important;
      }
      .bt-icon {
        font-size: 1.75rem !important;
      }
      .bt-name {
        font-size: 0.82rem !important;
      }
      .bt-desc {
        font-size: 0.68rem !important;
      }
      .calendar-strip {
        padding: 1.125rem !important;
        border-radius: 1rem !important;
        min-height: 7.5rem !important;
      }
      .cal-day-cell {
        padding: 0.75rem 0.375rem !important;
        border-radius: 0.75rem !important;
      }
      .cal-d {
        font-size: 0.72rem !important;
      }
      .cal-n {
        font-size: 1.05rem !important;
      }
      .cal-label {
        font-size: 0.62rem !important;
        margin-top: 6px !important;
      }
      
      /* POS Sync visual */
      .pos-sync-vis {
        max-width: 34rem !important;
        padding: 2rem !important;
        border-radius: 1.25rem !important;
      }
      .sync-node {
        padding: 0.875rem 0.75rem !important;
        border-radius: 1rem !important;
      }
      .sync-node-name {
        font-size: 0.875rem !important;
      }
      .sync-node-sub {
        font-size: 0.68rem !important;
      }
      .sync-receipt {
        padding: 1.125rem !important;
        border-radius: 1rem !important;
      }
      .receipt-row {
        font-size: 0.875rem !important;
        padding: 0.5rem 0 !important;
      }
      .receipt-row.total span:last-child {
        font-size: 1.05rem !important;
      }
      .sync-badge {
        font-size: 0.78rem !important;
        padding: 6px 14px !important;
      }

      /* Multi-Vendor visual */
      .vendor-vis {
        max-width: 34rem !important;
        padding: 2rem !important;
        border-radius: 1.25rem !important;
      }
      .v-layer {
        padding: 0.875rem 1.25rem !important;
        border-radius: 1rem !important;
      }
      .vl-dot {
        width: 10px !important;
        height: 10px !important;
      }
      .vl-name {
        font-size: 0.95rem !important;
      }
      .vl-desc {
        font-size: 0.78rem !important;
      }
      .vl-tag {
        font-size: 0.68rem !important;
        padding: 3px 8px !important;
      }
      .biz-pill {
        padding: 5px 12px !important;
        font-size: 0.72rem !important;
      }

      /* Mobile App Section scaling */
      .mobile-content h2 {
        font-size: 3.8rem !important;
        margin-bottom: 2rem !important;
      }
      .mobile-content p {
        font-size: 1rem !important;
        line-height: 1.65 !important;
        margin-bottom: 2.5rem !important;
      }
      .mob-feat-card {
        padding: 1.25rem 1.5rem !important;
        border-radius: 1rem !important;
      }
      .mob-feat-card-icon {
        font-size: 1.5rem !important;
      }
      .mob-feat-card-name {
        font-size: 0.95rem !important;
      }
      .mob-feat-card-desc {
        font-size: 0.78rem !important;
      }
      .phone-frame {
        width: 300px !important; /* Scale up phone frame */
        padding: 20px 18px !important;
        border-radius: 44px !important;
      }
      .phone-screen {
        min-height: 480px !important;
        border-radius: 26px !important;
      }

      /* Comparison Section scaling */
      .comparison-header h2 {
        font-size: 3.8rem !important;
        margin-bottom: 2rem !important;
      }
      .comparison-header p {
        font-size: 1rem !important;
      }
      .comp-table {
        font-size: 0.95rem !important;
      }
      .comp-table thead th {
        font-size: 0.85rem !important;
        padding: 1.25rem 1.75rem !important;
      }
      .comp-table td {
        padding: 1.25rem 1.75rem !important;
      }
      .comp-feature {
        font-size: 0.98rem !important;
      }
      .comp-sub {
        font-size: 0.78rem !important;
      }
      .check-yes {
        font-size: 1.2rem !important;
      }
      
      /* Modules grid spacing */
      .module-card {
        padding: 2.25rem !important;
      }
      .module-icon {
        width: 3.8rem !important;
        height: 3.8rem !important;
        font-size: 1.6rem !important;
        border-radius: 1rem !important;
      }
      .mod-name {
        font-size: 1.35rem !important;
      }
      .mod-desc {
        font-size: 0.875rem !important;
      }
      .mod-feat {
        font-size: 0.8rem !important;
      }
    }

    /* ==========================================================================
       LARGE DESKTOP SCALE-UP OVERRIDES (1440px+)
       ========================================================================== */
    @media (min-width: 1440px) {
      .dashboard-intro h2, .feature-content h2, .mobile-content h2, .comparison-header h2 {
        font-size: 4.6rem !important;
      }
      .problem-header h2 {
        font-size: 5rem !important;
      }
      
      .dashboard-mock {
        max-width: 50rem !important; /* Even larger on wide screens */
      }
      .booking-engine-vis, .pos-sync-vis, .vendor-vis {
        max-width: 38rem !important;
      }
      .phone-frame {
        width: 340px !important;
        padding: 22px 20px !important;
      }
      .phone-screen {
        min-height: 550px !important;
      }
    }
"""

style_tag = '</style>'
if style_tag in content:
    print("Found </style> tag. Injecting scale overrides...")
    content = content.replace(style_tag, scale_override_css + "\n" + style_tag)

print("Writing modifications to landing2.html...")
with open(landing2_path, 'wb') as f:
    f.write(content.encode('utf-8'))

print("SUCCESS: Scaling overrides completed!")
