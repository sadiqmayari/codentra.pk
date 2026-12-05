<?php
/** @var array $services */
/** @var array $testimonials */

// Tech-stack marquee items. Inline SVG marks instead of bitmap logos to
// stay in the SVG icon contract from CLAUDE.md (no emoji-as-icon).
$marqueeItems = [
  ['Shopify',    '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M14.2 3.4c-.2-.2-.5-.2-.7-.1-.1.1-1.4.5-1.4.5l-1-1c-.1-.1-.3-.1-.4-.1-.1 0-2.5.7-2.5.7s-.7.2-1 .3c-.3.1-.4.1-.6.3-.2.2-1.3 1.5-1.3 1.5L2 6.8 4.6 21l9.5-2.1L19 7.1l-.8-.2-3.6-3.5h-.4zm-3 1.6c-.1 0-.3.1-.5.1l-.7.2s.1-.6-.3-1.3c.5.1 1 .4 1.5 1zm-1.5-.4c.2.4.3.9.3 1.3l-1.6.5c.3-1 .8-1.5 1.3-1.8zm.5-2c.1 0 .2 0 .3.1-.4.2-.9.7-1.2 1.5l-1.4.4c.3-.9 1-2 2.3-2zm.4 9.5l-.5-2.7c-.7.3-1.2.8-1.2 1.6 0 1 .8 1.3 1.4 1.6.4.2.7.4.7.7 0 .3-.2.5-.6.5-.7 0-1.3-.4-1.6-.6l-.2 1.5s.5.5 1.7.5c1.1 0 1.9-.6 1.9-1.8 0-1-.9-1.4-1.6-1.6z"/></svg>'],
  ['WordPress',  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3v18"/></svg>'],
  ['React',      '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><circle cx="12" cy="12" r="2"/><ellipse cx="12" cy="12" rx="10" ry="4"/><ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(60 12 12)"/><ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(120 12 12)"/></svg>'],
  ['Vue',        '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 18.2L3 4h4l5 8 5-8h4z"/></svg>'],
  ['Laravel',    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"><path d="M3 7l9 5 9-5-9-5-9 5zm0 5l9 5 9-5M3 17l9 5 9-5"/></svg>'],
  ['PHP 8',      '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><ellipse cx="12" cy="12" rx="10" ry="6"/><path d="M7 9v6M9 12h2M14 9v6M15 9h2a1 1 0 010 3h-2"/></svg>'],
  ['MySQL',      '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v6c0 1.7 4 3 9 3s9-1.3 9-3V5M3 11v6c0 1.7 4 3 9 3s9-1.3 9-3v-6"/></svg>'],
  ['Stripe',     '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 8c0-.7.6-1 1.5-1 1.3 0 2.7.4 3.5.9V5.4c-.9-.3-2-.4-3.5-.4C8 5 6 6.5 6 9c0 4 6 3.3 6 5.3 0 .8-.7 1.1-1.7 1.1-1.4 0-3.1-.6-4-1V17c1 .4 2.6.7 4 .7 2.7 0 4.7-1.3 4.7-3.8 0-4.3-6-3.6-6-5.4z"/></svg>'],
  ['Cloudflare', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M16 16H5a3 3 0 010-6 5 5 0 019.6-1.5A3.5 3.5 0 0118 16h-2"/></svg>'],
  ['Tailwind',   '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 6c-2.7 0-4.3 1.3-5 4 1-1.3 2.2-1.8 3.5-1.5.7.2 1.3.7 1.9 1.4.9 1.1 2 2.3 4.6 2.3 2.7 0 4.3-1.3 5-4-1 1.3-2.2 1.8-3.5 1.5-.7-.2-1.3-.7-1.9-1.4-1-1-2-2.3-4.6-2.3zm-5 6c-2.7 0-4.3 1.3-5 4 1-1.3 2.2-1.8 3.5-1.5.7.2 1.3.7 1.9 1.4 1 1.1 2 2.3 4.6 2.3 2.7 0 4.3-1.3 5-4-1 1.3-2.2 1.8-3.5 1.5-.7-.2-1.3-.7-1.9-1.4C10.6 13 9.6 12 7 12z"/></svg>'],
  ['GSAP',       '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12c0-5 4-9 9-9s9 4 9 9-4 9-9 9c-3 0-5.6-1.5-7.2-3.7"/><path d="M3 15h4v3"/></svg>'],
  ['Three.js',   '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"><path d="M12 3l9 5-9 5-9-5 9-5zm-9 5v8l9 5 9-5V8"/></svg>'],
];

$techStack = [
  ['Shopify Plus', 'cart'],
  ['Laravel',      'code'],
  ['WordPress',    'globe'],
  ['React',        'atom'],
  ['Vue',          'triangle'],
  ['Tailwind',     'wind'],
  ['MySQL',        'db'],
  ['PostgreSQL',   'db'],
  ['Stripe',       'card'],
  ['Cloudflare',   'cloud'],
  ['Make.com',     'bolt'],
  ['Zapier',       'plug'],
];

$techIcons = [
  'cart'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>',
  'code'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
  'globe'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 010 18M12 3a14 14 0 000 18"/></svg>',
  'atom'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><circle cx="12" cy="12" r="2"/><ellipse cx="12" cy="12" rx="10" ry="4"/><ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(60 12 12)"/></svg>',
  'triangle' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"><path d="M12 4l9 16H3z"/></svg>',
  'wind'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"><path d="M3 10h13a3 3 0 100-6M3 14h17a3 3 0 110 6"/></svg>',
  'db'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14c0 1.7 4 3 9 3s9-1.3 9-3V5M3 12c0 1.7 4 3 9 3s9-1.3 9-3"/></svg>',
  'card'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="13" rx="2"/><path d="M2 11h20M6 16h4"/></svg>',
  'cloud'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M16 16H5a3 3 0 010-6 5 5 0 019.6-1.5A3.5 3.5 0 0118 16h-2"/></svg>',
  'bolt'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
  'plug'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M9 2v6M15 2v6M6 8h12v4a6 6 0 11-12 0V8zM12 18v4"/></svg>',
];

// Case studies — PLACEHOLDER content. Swap when real case studies exist.
// Schema follows what a future `case_studies` table would store (see docs/schema.md).
$caseStudies = [
  [
    'tag'     => 'Shopify · DTC Apparel',
    'title'   => '2.3× conversion lift in six weeks',
    'desc'    => 'Replatform from a slow legacy theme to a custom Shopify build optimised for mobile checkout.',
    'metrics' => [['+131%', 'Conversion'], ['-58%', 'LCP'], ['6 wk', 'Time-to-launch']],
  ],
  [
    'tag'     => 'B2B Automation',
    'title'   => '12 hours/week reclaimed across ops',
    'desc'    => 'Order-to-fulfilment automation across Shopify, the WMS, and the team\'s Slack queue. Zero manual handoffs.',
    'metrics' => [['+12 hr', 'Per week'], ['-92%', 'Order errors'], ['4 wk', 'Build time']],
  ],
  [
    'tag'     => 'SaaS · Marketing site',
    'title'   => 'Lighthouse 99 on every public page',
    'desc'    => 'Static-first PHP architecture, edge-cached, three.js hero deferred past LCP. Sub-second loads worldwide.',
    'metrics' => [['99', 'Lighthouse'], ['0.7 s', 'LCP'], ['+38%', 'Trial signups']],
  ],
];

$faq = [
  ['How long does a typical project take?',           'Most marketing sites land in 3–5 weeks. Shopify storefronts and automation builds usually run 4–8 weeks. We send a fixed timeline after the discovery call so you can plan launch promos around it.'],
  ['What does pricing look like?',                    'Engagements start at PKR 350k for a marketing site, PKR 600k for a Shopify build, and from PKR 250k/month for ongoing e-commerce management or automation retainers. Every quote is fixed-scope — no surprises.'],
  ['Do you work with international teams?',           'Yes. Roughly half of our work is for clients in the US, UK, UAE, and AU. We overlap working hours via async-first comms (Slack/Loom), with a weekly live sync.'],
  ['Who owns the code and the accounts?',             'You do. Repositories, hosting, Shopify, payment processors — everything is set up in your name from day one. We are a partner, not a hostage situation.'],
  ['What happens after launch?',                      'We offer 30 days of post-launch support on every build, free. After that you can either take it in-house or stay on a monthly care plan. About 70% of our clients stay on.'],
  ['Can you fix or take over an existing project?',   'Most weeks, yes. We start with a paid 1-week audit so we both know what we are walking into before committing to a longer engagement.'],
];
?>

<!-- ── Hero ─────────────────────────────────────────────────────────────── -->
<section class="hero" aria-labelledby="hero-title">
  <canvas id="hero-canvas" class="hero__canvas" aria-hidden="true"></canvas>
  <canvas class="ar-aurora" aria-hidden="true"></canvas>

  <!-- Technical 3D-movie banner: data-viz SVG layer (bar/line/donut/network
       charts + floating store + cart + code icons). Pure SVG + CSS keyframes,
       no JS. Paused offscreen via .hero__tech-bg.is-paused (motion.js sets it
       through marqueePauseOffscreen — selector reused).                       -->
  <?php require VIEW_PATH . '/partials/hero-tech-bg.php'; ?>

  <div class="hero__grid" aria-hidden="true"></div>
  <div class="hero__blob hero__blob--1" aria-hidden="true"></div>
  <div class="hero__blob hero__blob--2" aria-hidden="true"></div>
  <div class="hero__overlay" aria-hidden="true"></div>

  <div class="container hero__inner">

    <?php
      // Per-letter reveal. Each char gets a CSS `--i` index so the inline
      // critical CSS can stagger animation-delay = .18s + i*55ms.
      // Total reveal time: ~ .18 + 16*0.055 + 1.05 ≈ 2.1s for the last letter.
      // The accessible label stays "Code · Automate · Scale" (sr-only span).
      $heroWords = ['Code', 'Automate', 'Scale'];
      $i = 0;
    ?>
    <h1 id="hero-title" class="hero__title hero__title--letters" data-scramble>
      <span class="visually-hidden">Code · Automate · Scale</span>
      <?php foreach ($heroWords as $wIdx => $word): ?>
        <span class="hero__word" aria-hidden="true">
          <?php
            $len = mb_strlen($word);
            for ($c = 0; $c < $len; $c++):
              $ch = mb_substr($word, $c, 1);
              $i++;
          ?><span class="hero__char" data-char="<?= htmlspecialchars($ch) ?>" style="--i:<?= $i ?>"><?= htmlspecialchars($ch) ?></span><?php endfor; ?>
        </span>
        <?php if ($wIdx < count($heroWords) - 1): $i++; ?>
          <span class="hero__dot" style="--i:<?= $i ?>" aria-hidden="true">·</span>
        <?php endif; ?>
      <?php endforeach; ?>
      <span class="hero__cursor" aria-hidden="true" style="--i:<?= $i + 1 ?>"></span>
    </h1>
    <p class="hero__tag-meta" aria-hidden="true">
      <span class="hero__tag-bracket">&lt;</span>
      <span class="hero__tag-status"><span class="hero__tag-pulse"></span>system.online</span>
      <span class="hero__tag-bracket">/&gt;</span>
    </p>

    <p class="hero__sub" data-reveal data-reveal-delay="200">
      We engineer premium websites, Shopify storefronts and business automation
      <span class="hero__sub-strong">that ship fast and scale further.</span>
    </p>

    <div class="hero__cta" data-reveal data-reveal-delay="300">
      <a class="btn btn--cta btn--icon" href="/contact" data-magnetic>
        Start a project
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
      </a>
      <a class="btn btn--ghost" href="/services" data-magnetic>Explore services</a>
    </div>

    <div class="hero__stats" data-reveal data-reveal-delay="420">
      <div class="hero__stat">
        <span class="hero__stat-value"><span data-counter="50" data-counter-suffix="+">50+</span></span>
        <span class="hero__stat-label">Projects shipped</span>
      </div>
      <div class="hero__stat">
        <span class="hero__stat-value"><span data-counter="95" data-counter-suffix="+">95+</span></span>
        <span class="hero__stat-label">Lighthouse score</span>
      </div>
      <div class="hero__stat">
        <span class="hero__stat-value">&lt; 1 day</span>
        <span class="hero__stat-label">Response time</span>
      </div>
    </div>
  </div>

  <div class="hero__scroll-cue" aria-hidden="true">
    <span></span>
  </div>
</section>


<!-- ── Marquee: trusted stack ───────────────────────────────────────────── -->
<section class="ar-marquee" aria-label="Stack we ship with" data-ar-marquee>
  <?php for ($r = 0; $r < 2; $r++): ?>
    <div class="ar-marquee__row" aria-hidden="<?= $r ? 'true' : 'false' ?>">
      <?php
        // Duplicate the list so the linear translate loop is seamless.
        for ($pass = 0; $pass < 2; $pass++):
          foreach ($marqueeItems as $i => [$label, $svg]):
            // Offset the second row so the two strips don't sync visually.
            if ($r === 1 && $pass === 0 && $i === 0) continue;
      ?>
        <span class="ar-marquee__item"><?= $svg ?><span><?= htmlspecialchars($label) ?></span></span>
      <?php endforeach; endfor; ?>
    </div>
  <?php endfor; ?>
</section>


<!-- ── Services Bento ───────────────────────────────────────────────────── -->
<section class="ar-section" aria-labelledby="services-title">
  <div class="container">
    <header class="ar-section__header" data-ar-reveal>
      <span class="ar-section__eyebrow">What we do</span>
      <h2 id="services-title" class="ar-section__title">Four services. One outcome — growth.</h2>
      <p class="ar-section__lead">Each engagement is built around measurable business results, not deliverable checklists.</p>
    </header>

    <?php
      // Per-card meta: a hero stat + a tag tag + a sparkline path. Keeps the
      // controller untouched (services array remains 4-keys: title/desc/href/icon).
      // Sparkline paths are normalized to a 100×30 viewBox — drawn by CSS keyframes.
      $serviceMeta = [
        ['stat' => '95+',  'unit' => 'Lighthouse', 'tag' => 'WEB · LCP < 1s',     'spark' => 'M0 24 L18 18 L32 22 L50 12 L66 14 L82 6 L100 4'],
        ['stat' => '2.3×', 'unit' => 'Conv. lift', 'tag' => 'SHOPIFY · DTC',      'spark' => 'M0 22 L14 20 L28 24 L44 16 L60 18 L76 10 L100 2'],
        ['stat' => '24/7', 'unit' => 'Operated',   'tag' => 'OPS · CATALOGUE',    'spark' => 'M0 18 L16 22 L30 12 L46 20 L62 8 L78 14 L100 6'],
        ['stat' => '12hr', 'unit' => 'Saved /wk',  'tag' => 'AUTO · INTEGRATIONS','spark' => 'M0 26 L12 18 L24 22 L40 10 L56 14 L72 6 L100 2'],
      ];
    ?>
    <div class="ar-bento" data-ar-bento>
      <?php foreach ($services as $i => $svc):
        $meta = $serviceMeta[$i] ?? ['stat'=>'—','unit'=>'','tag'=>'','spark'=>'M0 16 L100 16'];
      ?>
        <a class="ar-bento__item" href="<?= htmlspecialchars($svc['href']) ?>" data-tilt data-ar-reveal style="transition-delay: <?= $i * 60 ?>ms">
          <span class="ar-bento__border" aria-hidden="true"></span>
          <span class="ar-bento__grid" aria-hidden="true"></span>
          <span class="ar-bento__scan" aria-hidden="true"></span>

          <header class="ar-bento__head">
            <span class="ar-bento__icon" aria-hidden="true">
              <span class="ar-bento__icon-pulse"></span>
              <?= $svc['icon'] ?>
            </span>
            <span class="ar-bento__tag"><?= htmlspecialchars($meta['tag']) ?></span>
          </header>

          <h3 class="ar-bento__title"><?= htmlspecialchars($svc['title']) ?></h3>
          <p class="ar-bento__desc"><?= htmlspecialchars($svc['desc']) ?></p>

          <footer class="ar-bento__foot">
            <span class="ar-bento__stat">
              <span class="ar-bento__stat-val"><?= htmlspecialchars($meta['stat']) ?></span>
              <span class="ar-bento__stat-unit"><?= htmlspecialchars($meta['unit']) ?></span>
            </span>
            <svg class="ar-bento__spark" viewBox="0 0 100 30" aria-hidden="true" preserveAspectRatio="none">
              <defs>
                <linearGradient id="sparkfill-<?= $i ?>" x1="0" x2="0" y1="0" y2="1">
                  <stop offset="0%"  stop-color="#2A9D8F" stop-opacity=".45"/>
                  <stop offset="100%" stop-color="#2A9D8F" stop-opacity="0"/>
                </linearGradient>
              </defs>
              <path d="<?= $meta['spark'] ?> L100 30 L0 30 Z" fill="url(#sparkfill-<?= $i ?>)"/>
              <path d="<?= $meta['spark'] ?>" fill="none" stroke="#2A9D8F" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="ar-bento__spark-line"/>
            </svg>
            <span class="ar-bento__link">Learn more <span aria-hidden="true">→</span></span>
          </footer>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- ── Process — horizontal pin on desktop, stacked on mobile ───────────── -->
<section class="ar-section ar-process" aria-labelledby="process-title">
  <div class="container">
    <header class="ar-section__header" data-ar-reveal>
      <span class="ar-section__eyebrow">How it works</span>
      <h2 id="process-title" class="ar-section__title">A four-step path to launch.</h2>
      <p class="ar-section__lead">No 80-page proposals. We move from goals to a shipped product in four focused sprints.</p>
    </header>
  </div>

  <div class="ar-process__pin" data-ar-process>
    <div class="ar-process__track-wrap">
      <div class="ar-process__track">
        <article class="ar-process__step">
          <span class="ar-process__num">01 — Discover</span>
          <h3>Goals before features.</h3>
          <p>One workshop translates your business outcomes into a technical brief. Audience, success metrics, constraints — all on one page before a single line of code.</p>
        </article>
        <article class="ar-process__step">
          <span class="ar-process__num">02 — Design</span>
          <h3>Interactive prototypes.</h3>
          <p>Copy, layout, and motion reviewed in browser, not in static mockups. You see the real product on the real screen before we build it.</p>
        </article>
        <article class="ar-process__step">
          <span class="ar-process__num">03 — Build</span>
          <h3>Weekly demos. CI on every push.</h3>
          <p>Production-shaped staging from week one. No big-bang reveals — you watch your product take shape on a real domain with real data.</p>
        </article>
        <article class="ar-process__step">
          <span class="ar-process__num">04 — Scale</span>
          <h3>Launch is the start.</h3>
          <p>30 days of post-launch support included. Monitoring, iteration loops, and automation playbooks ready for whatever growth looks like next.</p>
        </article>
      </div>
    </div>
  </div>
</section>


<!-- ── Tech stack ───────────────────────────────────────────────────────── -->
<section class="ar-section" aria-labelledby="tech-title">
  <div class="container">
    <header class="ar-section__header" data-ar-reveal>
      <span class="ar-section__eyebrow">The toolbox</span>
      <h2 id="tech-title" class="ar-section__title">A stack picked for outcomes, not hype.</h2>
      <p class="ar-section__lead">Battle-tested defaults. We bring in new tools when they earn it, not because they're trending.</p>
    </header>

    <div class="ar-tech-grid">
      <?php foreach ($techStack as $i => [$label, $iconKey]): ?>
        <div class="ar-tech-cell" data-ar-reveal style="transition-delay: <?= ($i % 6) * 40 ?>ms">
          <?= $techIcons[$iconKey] ?? '' ?>
          <span><?= htmlspecialchars($label) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- ── Case studies (PLACEHOLDER) ───────────────────────────────────────── -->
<!-- TODO(case-studies): swap placeholder copy + gradient panels for real case
     study content. Schema in docs/schema.md anticipates a `case_studies` table
     when this content is ready to be DB-driven. -->
<section class="ar-section" aria-labelledby="cases-title">
  <div class="container">
    <header class="ar-section__header" data-ar-reveal>
      <span class="ar-section__eyebrow">Selected work</span>
      <h2 id="cases-title" class="ar-section__title">Outcomes, not screenshots.</h2>
      <p class="ar-section__lead">A few recent engagements and what they moved. Real case studies are being prepared — these are sketches in the meantime.</p>
    </header>

    <div class="ar-cases">
      <?php foreach ($caseStudies as $i => $case): ?>
        <article class="ar-case" data-ar-reveal style="transition-delay: <?= $i * 80 ?>ms">
          <div class="ar-case__media" aria-hidden="true"></div>
          <div class="ar-case__body">
            <span class="ar-case__tag"><?= htmlspecialchars($case['tag']) ?></span>
            <h3 class="ar-case__title"><?= htmlspecialchars($case['title']) ?></h3>
            <p class="ar-case__desc"><?= htmlspecialchars($case['desc']) ?></p>
            <div class="ar-case__metrics">
              <?php foreach ($case['metrics'] as [$val, $lbl]): ?>
                <div class="ar-case__metric">
                  <span class="ar-case__metric-val"><?= htmlspecialchars($val) ?></span>
                  <span class="ar-case__metric-lbl"><?= htmlspecialchars($lbl) ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- ── Testimonials (bento) ─────────────────────────────────────────────── -->
<section class="ar-section" aria-labelledby="testimonials-title">
  <div class="container">
    <header class="ar-section__header" data-ar-reveal>
      <span class="ar-section__eyebrow">Trusted by founders</span>
      <h2 id="testimonials-title" class="ar-section__title">Words from the people we work with.</h2>
    </header>

    <div class="ar-testimonials">
      <?php foreach ($testimonials as $i => $t):
        $initials = strtoupper(mb_substr(trim($t['name']), 0, 1));
      ?>
        <div class="ar-testimonial" data-ar-reveal style="transition-delay: <?= $i * 80 ?>ms">
          <div class="ar-testimonial__stars" aria-label="5 out of 5 stars">★★★★★</div>
          <p class="ar-testimonial__quote">"<?= htmlspecialchars($t['quote']) ?>"</p>
          <footer class="ar-testimonial__by">
            <span class="ar-testimonial__avatar" aria-hidden="true"><?= $initials ?></span>
            <span class="ar-testimonial__attribution">
              <strong><?= htmlspecialchars($t['name']) ?></strong>
              <span><?= htmlspecialchars($t['role']) ?></span>
            </span>
          </footer>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- ── FAQ ──────────────────────────────────────────────────────────────── -->
<section class="ar-section" aria-labelledby="faq-title">
  <div class="container">
    <header class="ar-section__header" data-ar-reveal>
      <span class="ar-section__eyebrow">Common questions</span>
      <h2 id="faq-title" class="ar-section__title">What you'd ask on a first call.</h2>
    </header>

    <div class="ar-faq">
      <?php foreach ($faq as $i => [$q, $a]): ?>
        <details class="ar-faq-item" data-ar-reveal style="transition-delay: <?= $i * 40 ?>ms"<?= $i === 0 ? ' open' : '' ?>>
          <summary><?= htmlspecialchars($q) ?></summary>
          <div class="ar-faq-item__body"><?= htmlspecialchars($a) ?></div>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
  <script type="application/ld+json"><?= json_encode([
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(fn($f) => [
      '@type'          => 'Question',
      'name'           => $f[0],
      'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
    ], $faq),
  ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
</section>


<!-- ── Mini Lead Form  (CONTRACT LOCKED — do not change endpoint / source) ─ -->
<section class="section lead-cta" aria-labelledby="lead-title">
  <div class="container">
    <div class="lead-cta__panel glass" data-ar-reveal>
      <div class="lead-cta__copy">
        <h2 id="lead-title" class="section__title">Have a project in mind?</h2>
        <p class="section__lead">Tell us a little about it and we'll reply within one business day.</p>
      </div>

      <form class="lead-form" action="/contact" method="POST" novalidate>
        <?= \Core\Csrf::field() ?>
        <input type="hidden" name="source" value="home-mini-form">

        <div class="form-row">
          <label class="form-field">
            <span class="form-field__label">Your name</span>
            <input type="text" name="name" required minlength="2" maxlength="120" autocomplete="name">
          </label>
          <label class="form-field">
            <span class="form-field__label">Email</span>
            <input type="email" name="email" required maxlength="160" autocomplete="email">
          </label>
        </div>

        <label class="form-field">
          <span class="form-field__label">Message</span>
          <textarea name="message" rows="3" required minlength="10" maxlength="2000"
                    placeholder="What are you trying to build?"></textarea>
        </label>

        <button type="submit" class="btn btn--cta" data-magnetic>Send message</button>
      </form>
    </div>
  </div>
</section>


<!-- ── Mega CTA band ────────────────────────────────────────────────────── -->
<section class="container" aria-labelledby="mega-cta-title">
  <div class="ar-mega-cta" data-ar-reveal>
    <h2 id="mega-cta-title">Let's build the thing your competitors will copy.</h2>
    <p>One short call to scope the work. No pitch deck, no commitment — you'll know within 30 minutes whether we're a fit.</p>
    <div class="ar-mega-cta__row">
      <a class="btn btn--cta btn--icon" href="/contact" data-magnetic>
        Book a call
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
      </a>
      <a class="btn btn--ghost" href="/services" data-magnetic>See services</a>
    </div>
  </div>
</section>
