<?php /**
 * Hero technical-3D-movie background.
 *
 * Pure SVG + CSS animations. No JS. Positioned absolute inside .hero (sits
 * BEHIND the Three.js particle canvas + aurora canvas via CSS z-index).
 *
 * Six floating widgets:
 *   1. line/area chart       (revenue uptrend)
 *   2. bar chart              (sessions / period)
 *   3. donut + KPI gauge      (conversion ring)
 *   4. network node graph     (integrations / clients)
 *   5. store/cart cluster     (e-commerce)
 *   6. code-block + cursor    (engineering)
 *
 * Each widget has a slow drift/float (CSS keyframes) + an internal animation
 * (line draws, bars grow, donut fills, nodes pulse). All gated by
 * prefers-reduced-motion in aurora-sections.css.
 */ ?>
<div class="hero__tech-bg" aria-hidden="true" data-ar-marquee>

  <!-- Top-left: line / area chart ── revenue uptrend -->
  <div class="ht-widget ht-widget--line" style="--top:14%;--left:4%;--delay:0s">
    <div class="ht-label"><span class="ht-dot ht-dot--accent"></span>REV  ▲ 38%</div>
    <svg viewBox="0 0 200 90" preserveAspectRatio="none">
      <defs>
        <linearGradient id="ht-line-fill" x1="0" x2="0" y1="0" y2="1">
          <stop offset="0%"  stop-color="#2A9D8F" stop-opacity=".5"/>
          <stop offset="100%" stop-color="#2A9D8F" stop-opacity="0"/>
        </linearGradient>
      </defs>
      <path class="ht-grid-h" d="M0 22 H200 M0 45 H200 M0 68 H200" stroke="rgba(255,255,255,.08)" stroke-width=".5"/>
      <path class="ht-line-area" d="M0 70 Q25 60 50 56 T100 38 T150 28 T200 14 L200 90 L0 90 Z" fill="url(#ht-line-fill)"/>
      <path class="ht-line-stroke" d="M0 70 Q25 60 50 56 T100 38 T150 28 T200 14" fill="none" stroke="#2A9D8F" stroke-width="1.5" stroke-linecap="round"/>
      <circle class="ht-line-dot" cx="200" cy="14" r="2.5" fill="#2A9D8F"/>
    </svg>
  </div>

  <!-- Top-right: bar chart ── orders per day -->
  <div class="ht-widget ht-widget--bars" style="--top:18%;--right:5%;--delay:.6s">
    <div class="ht-label"><span class="ht-dot ht-dot--gold"></span>ORDERS / DAY</div>
    <svg viewBox="0 0 200 90">
      <g class="ht-bars">
        <rect class="ht-bar" x="6"   y="56" width="14" height="30" style="--h:30"/>
        <rect class="ht-bar" x="26"  y="40" width="14" height="46" style="--h:46"/>
        <rect class="ht-bar" x="46"  y="48" width="14" height="38" style="--h:38"/>
        <rect class="ht-bar" x="66"  y="24" width="14" height="62" style="--h:62"/>
        <rect class="ht-bar" x="86"  y="34" width="14" height="52" style="--h:52"/>
        <rect class="ht-bar" x="106" y="14" width="14" height="72" style="--h:72"/>
        <rect class="ht-bar" x="126" y="28" width="14" height="58" style="--h:58"/>
        <rect class="ht-bar" x="146" y="10" width="14" height="76" style="--h:76"/>
        <rect class="ht-bar" x="166" y="20" width="14" height="66" style="--h:66"/>
        <rect class="ht-bar" x="186" y="6"  width="14" height="80" style="--h:80"/>
      </g>
    </svg>
  </div>

  <!-- Mid-left: donut / KPI gauge ── conversion -->
  <div class="ht-widget ht-widget--donut" style="--top:60%;--left:7%;--delay:1.1s">
    <div class="ht-label"><span class="ht-dot ht-dot--accent"></span>CONV. 12.4%</div>
    <svg viewBox="0 0 100 100">
      <circle cx="50" cy="50" r="38" fill="none" stroke="rgba(255,255,255,.07)" stroke-width="6"/>
      <circle class="ht-donut-arc" cx="50" cy="50" r="38" fill="none" stroke="#2A9D8F" stroke-width="6"
              stroke-linecap="round" stroke-dasharray="238.7" stroke-dashoffset="60"
              transform="rotate(-90 50 50)"/>
      <text x="50" y="48" text-anchor="middle" font-family="Ubuntu, sans-serif" font-size="18" font-weight="700" fill="#fff">75%</text>
      <text x="50" y="63" text-anchor="middle" font-family="Ubuntu, sans-serif" font-size="7"  fill="rgba(255,255,255,.6)" letter-spacing="1.2">UPTIME</text>
    </svg>
  </div>

  <!-- Mid-right: network nodes ── integrations / clients -->
  <div class="ht-widget ht-widget--net" style="--top:55%;--right:6%;--delay:.3s">
    <div class="ht-label"><span class="ht-dot ht-dot--accent"></span>INTEGRATIONS  ●  9</div>
    <svg viewBox="0 0 160 110">
      <g class="ht-net-edges" stroke="rgba(42,157,143,.45)" stroke-width="1" fill="none">
        <line class="ht-edge" x1="80" y1="55" x2="20" y2="20"/>
        <line class="ht-edge" x1="80" y1="55" x2="140" y2="22"/>
        <line class="ht-edge" x1="80" y1="55" x2="22" y2="90"/>
        <line class="ht-edge" x1="80" y1="55" x2="140" y2="92"/>
        <line class="ht-edge" x1="80" y1="55" x2="60" y2="14"/>
        <line class="ht-edge" x1="80" y1="55" x2="105" y2="100"/>
      </g>
      <g class="ht-net-nodes" fill="#0A1C28" stroke="#2A9D8F" stroke-width="1.4">
        <circle class="ht-node ht-node--center" cx="80"  cy="55" r="6"/>
        <circle class="ht-node" cx="20"  cy="20" r="3.5"/>
        <circle class="ht-node" cx="140" cy="22" r="3.5"/>
        <circle class="ht-node" cx="22"  cy="90" r="3.5"/>
        <circle class="ht-node" cx="140" cy="92" r="3.5"/>
        <circle class="ht-node" cx="60"  cy="14" r="3"/>
        <circle class="ht-node" cx="105" cy="100" r="3"/>
      </g>
    </svg>
  </div>

  <!-- Floating store / cart / code icons (small, scattered) -->
  <div class="ht-icon ht-icon--store" style="--top:42%;--left:38%;--delay:.4s">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
      <path d="M3 7l1-4h16l1 4M3 7v13h18V7M3 7h18M9 11v4M15 11v4"/>
    </svg>
  </div>
  <div class="ht-icon ht-icon--cart" style="--top:68%;--left:42%;--delay:1.8s">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
      <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
      <path d="M1 1h4l2.7 13.4a2 2 0 002 1.6h9.7a2 2 0 002-1.6L23 6H6"/>
    </svg>
  </div>
  <div class="ht-icon ht-icon--code" style="--top:30%;--right:36%;--delay:1.2s">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
      <polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>
    </svg>
  </div>
  <div class="ht-icon ht-icon--gear" style="--top:72%;--right:35%;--delay:.9s">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
      <circle cx="12" cy="12" r="3"/>
      <path d="M19.4 15a1.7 1.7 0 00.3 1.8l.1.1a2 2 0 11-2.8 2.8l-.1-.1a1.7 1.7 0 00-1.8-.3 1.7 1.7 0 00-1 1.5V21a2 2 0 11-4 0v-.1a1.7 1.7 0 00-1-1.5 1.7 1.7 0 00-1.8.3l-.1.1a2 2 0 11-2.8-2.8l.1-.1a1.7 1.7 0 00.3-1.8 1.7 1.7 0 00-1.5-1H3a2 2 0 110-4h.1a1.7 1.7 0 001.5-1 1.7 1.7 0 00-.3-1.8l-.1-.1a2 2 0 112.8-2.8l.1.1a1.7 1.7 0 001.8.3h0a1.7 1.7 0 001-1.5V3a2 2 0 114 0v.1a1.7 1.7 0 001 1.5h0a1.7 1.7 0 001.8-.3l.1-.1a2 2 0 112.8 2.8l-.1.1a1.7 1.7 0 00-.3 1.8v0a1.7 1.7 0 001.5 1H21a2 2 0 110 4h-.1a1.7 1.7 0 00-1.5 1z"/>
    </svg>
  </div>

  <!-- HUD-style corner frames + cross-hair (decorative) -->
  <span class="ht-frame ht-frame--tl"></span>
  <span class="ht-frame ht-frame--tr"></span>
  <span class="ht-frame ht-frame--bl"></span>
  <span class="ht-frame ht-frame--br"></span>
</div>
