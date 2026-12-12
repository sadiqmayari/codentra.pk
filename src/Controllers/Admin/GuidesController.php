<?php
declare(strict_types=1);

namespace Controllers\Admin;

/**
 * Read-only list of the file-based guides (Models\Guide). Guides are not
 * stored in the database, so they never show under Blog Posts; this page
 * shows every guide with its publish date and whether it is live yet.
 * To add or reschedule a guide, edit src/Models/Guide.php.
 */
class GuidesController extends \Core\Controller
{
    // ── GET /admin/guides ────────────────────────────────────────────────────

    public function index(): void
    {
        $status = (string) ($_GET['status'] ?? '');
        if (!in_array($status, ['', 'live', 'scheduled'], true)) $status = '';
        $q = trim((string) ($_GET['q'] ?? ''));

        $all    = \Models\Guide::allForAdmin();
        $counts = [
            ''          => count($all),
            'live'      => count(array_filter($all, fn($g) => $g['live'])),
            'scheduled' => count(array_filter($all, fn($g) => !$g['live'])),
        ];

        $rows = array_values(array_filter($all, function ($g) use ($status, $q) {
            if ($status === 'live' && !$g['live']) return false;
            if ($status === 'scheduled' && $g['live']) return false;
            if ($q !== '') {
                $hay = mb_strtolower($g['title'] . ' ' . $g['slug'] . ' ' . $g['topic']);
                if (!str_contains($hay, mb_strtolower($q))) return false;
            }
            return true;
        }));

        // Live list reads newest first; scheduled reads soonest first.
        if ($status === 'live') {
            $rows = array_reverse($rows);
        }

        $next = null;
        foreach ($all as $g) {
            if (!$g['live']) { $next = $g; break; }
        }

        $this->seo->set([
            'title'   => 'Guides | Codentra Admin',
            'noindex' => true,
        ]);

        $this->render('admin/guides-index', [
            'pageTitle' => 'Guides',
            'rows'      => $rows,
            'counts'    => $counts,
            'status'    => $status,
            'q'         => $q,
            'next'      => $next,
            'today'     => (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Karachi')))->format('Y-m-d'),
        ], 'admin');
    }
}
