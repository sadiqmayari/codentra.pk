<?php /** @var array $guides */ ?>

<header class="page-hero">
  <div class="container">
    <p class="section__eyebrow" data-reveal>Guides</p>
    <h1 class="page-hero__title" data-reveal data-reveal-delay="100">
      Practical guides for selling and shipping online.
    </h1>
    <p class="page-hero__sub" data-reveal data-reveal-delay="200">
      Parcel tracking, cash-on-delivery returns, WhatsApp order confirmation and courier choice —
      written from the day-to-day work of running order operations for online stores in Pakistan.
    </p>
  </div>
</header>

<section class="section blog-index" aria-labelledby="guide-list">
  <div class="container">
    <h2 id="guide-list" class="visually-hidden">Guides</h2>
    <ul class="blog-grid">
      <?php foreach ($guides as $i => $g): ?>
        <li class="blog-card glass" data-reveal data-reveal-delay="<?= ($i % 3) * 80 ?>">
          <div class="blog-card__body">
            <p class="blog-card__cat"><?= htmlspecialchars($g['topic']) ?></p>
            <h3 class="blog-card__title">
              <a href="/guides/<?= htmlspecialchars($g['slug']) ?>"><?= htmlspecialchars($g['title']) ?></a>
            </h3>
            <p class="blog-card__excerpt"><?= htmlspecialchars($g['excerpt']) ?></p>
            <p class="blog-card__meta">
              <time datetime="<?= htmlspecialchars(date('c', strtotime($g['date']))) ?>">
                <?= htmlspecialchars(date('M j, Y', strtotime($g['date']))) ?>
              </time>
            </p>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
