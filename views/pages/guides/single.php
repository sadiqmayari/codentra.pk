<?php /** @var array $guide @var string $body @var array $related */ ?>

<article class="blog-post">
  <header class="page-hero blog-post__hero">
    <div class="container">
      <p class="section__eyebrow blog-post__cat"><a href="/guides"><?= htmlspecialchars($guide['topic']) ?></a></p>
      <h1 class="page-hero__title blog-post__title" data-reveal><?= htmlspecialchars($guide['title']) ?></h1>
      <p class="blog-post__meta" data-reveal data-reveal-delay="100">
        <span>Codentra</span>
        <span aria-hidden="true">·</span>
        <time datetime="<?= htmlspecialchars(date('c', strtotime($guide['date']))) ?>">
          <?= htmlspecialchars(date('F j, Y', strtotime($guide['date']))) ?>
        </time>
      </p>
    </div>
  </header>

  <div class="container blog-post__body" data-reveal>
    <div class="prose">
      <?php require $body; ?>
    </div>
  </div>

  <?php if (!empty($related)): ?>
    <section class="container blog-post__body">
      <div class="prose">
        <h2>More guides</h2>
        <ul>
          <?php foreach ($related as $r): ?>
            <li><a href="/guides/<?= htmlspecialchars($r['slug']) ?>"><?= htmlspecialchars($r['title']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </section>
  <?php endif; ?>

  <footer class="container blog-post__footer">
    <a class="btn btn--ghost" href="/guides" data-magnetic>&larr; All guides</a>
    <a class="btn btn--cta" href="/codesapp" data-magnetic>See how CodesApp automates this</a>
  </footer>
</article>
