<?php
/** @var array|null $plans  @var string $appUrl  @var array $features */
use Core\CodesApp;

$h = fn($s): string => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
$limitLine = function ($n, string $one, string $many): string {
    $n = (int) $n;
    if ($n <= 0) return 'Unlimited ' . $many;
    return number_format($n) . ' ' . ($n === 1 ? $one : $many);
};
?>

<header class="page-hero">
  <div class="container">
    <p class="section__eyebrow" data-reveal>Our product</p>
    <h1 class="page-hero__title" data-reveal data-reveal-delay="100">
      CodesApp: the WhatsApp CRM we built for online stores
    </h1>
    <p class="page-hero__sub" data-reveal data-reveal-delay="200">
      The team that builds your Shopify store now runs your chats, order confirmations,
      couriers and stock in one app.
    </p>
    <div class="codesapp-hero__ctas" data-reveal data-reveal-delay="300">
      <a class="btn btn--cta" href="<?= $h(CodesApp::registerUrl(null, 'hero')) ?>" data-magnetic>Get CodesApp</a>
      <a class="btn btn--ghost" href="<?= $h($appUrl . '/login') ?>">Log in</a>
      <a class="btn btn--ghost" href="/contact?service=codesapp#contact-form">Book a demo</a>
    </div>
  </div>
</header>

<section class="section" aria-labelledby="codesapp-features-title">
  <div class="container">
    <header class="section__header" data-reveal>
      <p class="section__eyebrow">What it does</p>
      <h2 id="codesapp-features-title" class="section__title">One workspace from first message to delivered parcel.</h2>
    </header>
    <ul class="codesapp-grid">
      <?php foreach ($features as $i => $f): ?>
        <li class="glass codesapp-card" data-reveal data-reveal-delay="<?= 100 + $i * 50 ?>">
          <h3 class="codesapp-card__title"><?= $h($f['title']) ?></h3>
          <p><?= $h($f['desc']) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="section" id="pricing" aria-labelledby="codesapp-pricing-title">
  <div class="container">
    <header class="section__header" data-reveal>
      <p class="section__eyebrow">Plans</p>
      <h2 id="codesapp-pricing-title" class="section__title">CodesApp plans</h2>
      <p class="codesapp-note">The same prices the app bills — loaded live from apps.codentra.pk.</p>
    </header>

    <?php if (empty($plans)): ?>
      <div class="glass codesapp-card codesapp-empty" data-reveal>
        <p>Plans are set up per business. Tell us about yours and we'll send a price.</p>
        <a class="btn btn--primary" href="/contact?service=codesapp#contact-form">Ask for pricing</a>
      </div>
    <?php else: ?>
      <ul class="codesapp-grid codesapp-plans">
        <?php foreach ($plans as $p):
          $limits = is_array($p['limits'] ?? null) ? $p['limits'] : [];
          $lines  = [];
          if ($limits) {
            $lines[] = $limitLine($limits['contacts'] ?? 0, 'contact', 'contacts');
            $lines[] = $limitLine($limits['users'] ?? 0, 'team member', 'team members');
          }
          foreach (array_merge((array) ($p['included'] ?? []), (array) ($p['features'] ?? [])) as $f) {
            if (is_string($f) && $f !== '' && !in_array($f, $lines, true)) $lines[] = $f;
          }
        ?>
          <li class="glass codesapp-card codesapp-plan<?= !empty($p['is_highlighted']) ? ' is-highlighted' : '' ?>" data-reveal>
            <?php if (!empty($p['is_highlighted'])): ?><span class="codesapp-plan__badge">Most picked</span><?php endif; ?>
            <h3 class="codesapp-card__title"><?= $h($p['plan_name'] ?? '') ?></h3>
            <?php if (!empty($p['tagline'])): ?><p><?= $h($p['tagline']) ?></p><?php endif; ?>
            <p class="codesapp-plan__price">
              <?= $h(CodesApp::money($p['monthly_price'] ?? 0, $p['currency'] ?? 'PKR')) ?>
              <span>/ <?= $h(str_starts_with(strtolower((string) ($p['billing_period'] ?? 'month')), 'y') ? 'year' : 'month') ?></span>
            </p>
            <p class="codesapp-note">
              <?= (float) ($p['setup_fee'] ?? 0) > 0
                ? '+ ' . $h(CodesApp::money($p['setup_fee'], $p['currency'] ?? 'PKR')) . ' one-time setup'
                : 'No setup fee' ?>
            </p>
            <ul class="codesapp-plan__list">
              <?php foreach ($lines as $line): ?><li><?= $h($line) ?></li><?php endforeach; ?>
            </ul>
            <a class="btn <?= !empty($p['is_highlighted']) ? 'btn--cta' : 'btn--primary' ?> codesapp-plan__cta"
               href="<?= $h(CodesApp::registerUrl((int) ($p['id'] ?? 0), 'pricing')) ?>">
              <?= $h(trim((string) ($p['cta_label'] ?? '')) ?: 'Choose ' . ($p['plan_name'] ?? 'plan')) ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</section>

<section class="section" id="partners" aria-labelledby="codesapp-partners-title">
  <div class="container">
    <div class="glass codesapp-card codesapp-demo" data-reveal>
      <div>
        <h2 id="codesapp-partners-title" class="section__title">Run an agency? Become a CodesApp partner.</h2>
        <p>Bring your clients to CodesApp with your own signup link, manage all of them from one partner portal, and earn a commission on every invoice they pay. Your clients pay CodesApp directly, so you never handle their billing.</p>
      </div>
      <a class="btn btn--primary" href="<?= $h(CodesApp::partnerUrl('codesapp-page')) ?>">Apply to become a partner</a>
    </div>
  </div>
</section>

<section class="section" aria-labelledby="codesapp-demo-title">
  <div class="container">
    <div class="glass codesapp-card codesapp-demo" data-reveal>
      <div>
        <h2 id="codesapp-demo-title" class="section__title">See it with your own store</h2>
        <p>Book a short walkthrough. Your request goes straight to our CodesApp team.</p>
      </div>
      <a class="btn btn--cta" href="/contact?service=codesapp#contact-form" data-magnetic>Book a demo</a>
    </div>
  </div>
</section>
