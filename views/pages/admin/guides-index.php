<?php
/**
 * @var array<int, array<string,mixed>> $rows
 * @var array<string,int> $counts
 * @var string $status
 * @var string $q
 * @var array<string,mixed>|null $next
 * @var string $today
 */
$qs = function (array $overrides = []) use ($status, $q): string {
    $merged = array_filter(array_merge(['q' => $q, 'status' => $status], $overrides), fn($v) => $v !== '' && $v !== null);
    return $merged ? '?' . http_build_query($merged) : '';
};
$fmtDate = function (string $ymd): string {
    $d = \DateTimeImmutable::createFromFormat('Y-m-d', $ymd);
    return $d ? $d->format('D, j M Y') : $ymd;
};
$daysUntil = function (string $ymd) use ($today): int {
    $a = new \DateTimeImmutable($today);
    $b = new \DateTimeImmutable($ymd);
    return (int) $a->diff($b)->format('%r%a');
};
?>

<header class="leads-header">
  <div>
    <h2 class="dash-header__title">Guides <span class="leads-header__count">(<?= number_format($counts['']) ?> total)</span></h2>
    <p class="posts-table__slug" style="margin-top:.35rem">
      Guides are stored in the site's code (<code>src/Models/Guide.php</code>), not in Blog Posts.
      A scheduled guide goes live by itself on its date (Pakistan time) — no deploy needed.
      <?php if ($next): ?>
        Next: <strong><?= htmlspecialchars((string) $next['title']) ?></strong> on <?= htmlspecialchars($fmtDate((string) $next['date'])) ?>.
      <?php endif; ?>
    </p>
  </div>
  <a class="btn btn--ghost btn--small" href="/guides" target="_blank" rel="noopener">View /guides &nearr;</a>
</header>

<form class="leads-filter" method="GET" action="/admin/guides">
  <input
    class="leads-filter__search"
    type="search" name="q"
    placeholder="Search title, slug or topic…"
    value="<?= htmlspecialchars($q) ?>"
    autocomplete="off">
  <input type="hidden" name="status" value="<?= htmlspecialchars($status) ?>">
  <button type="submit" class="btn btn--ghost btn--small">Search</button>
</form>

<div class="leads-pills" role="tablist" aria-label="Filter by status">
  <?php
    $options = ['' => 'All', 'live' => 'Live', 'scheduled' => 'Scheduled'];
    foreach ($options as $val => $label):
      $isActive = $status === $val;
      $cls = 'leads-pill' . ($isActive ? ' is-active' : '');
  ?>
    <a class="<?= $cls ?>" href="<?= htmlspecialchars($qs(['status' => $val]), ENT_QUOTES) ?>" role="tab" aria-selected="<?= $isActive ? 'true' : 'false' ?>">
      <span><?= htmlspecialchars($label) ?></span>
      <span class="leads-pill__count"><?= number_format($counts[$val]) ?></span>
    </a>
  <?php endforeach; ?>
</div>

<?php if (empty($rows)): ?>
  <div class="dash-empty leads-empty glass">No guides match.</div>
<?php else: ?>
  <div class="leads-table-wrap glass">
    <table class="dash-table leads-table">
      <thead>
        <tr>
          <th scope="col">Title</th>
          <th scope="col">Status</th>
          <th scope="col">Topic</th>
          <th scope="col">Publish date</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $g):
          $date = (string) $g['date'];
          $days = $daysUntil($date);
        ?>
          <tr class="dash-table__row">
            <td>
              <?php if ($g['live']): ?>
                <a href="/guides/<?= htmlspecialchars((string) $g['slug']) ?>" target="_blank" rel="noopener"><strong><?= htmlspecialchars((string) $g['title']) ?></strong></a>
              <?php else: ?>
                <strong><?= htmlspecialchars((string) $g['title']) ?></strong>
              <?php endif; ?>
              <span class="posts-table__slug">/guides/<?= htmlspecialchars((string) $g['slug']) ?></span>
              <?php if (!$g['hasBody']): ?>
                <span class="badge badge--contacted">article file missing</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if ($g['live']): ?>
                <span class="badge badge--published">live</span>
              <?php else: ?>
                <span class="badge badge--draft">scheduled</span>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars((string) $g['topic']) ?></td>
            <td>
              <time datetime="<?= htmlspecialchars($date) ?>"><?= htmlspecialchars($fmtDate($date)) ?></time>
              <?php if (!$g['live']): ?>
                <span class="posts-table__slug">in <?= $days ?> day<?= $days === 1 ? '' : 's' ?></span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
