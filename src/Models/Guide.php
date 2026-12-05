<?php
declare(strict_types=1);

namespace Models;

/**
 * Guides — evergreen, file-based articles (no database). Each guide's body
 * lives in views/pages/guides/articles/<slug>.php. Add a guide = add an entry
 * here + its body file; the sitemap and /guides index pick it up.
 */
class Guide
{
    private const GUIDES = [
        [
            'slug'    => 'how-to-track-a-parcel-in-pakistan',
            'title'   => 'How to track a parcel in Pakistan — and what each status really means',
            'excerpt' => 'Booked, picked up, in transit, out for delivery, attempted, returned: a plain guide to courier statuses and what to do at each step.',
            'date'    => '2026-12-06',
            'topic'   => 'Shipping',
        ],
        [
            'slug'    => 'reduce-cod-returns-rto',
            'title'   => 'Reducing cash-on-delivery returns (RTO): a practical checklist for online stores',
            'excerpt' => 'Why COD parcels come back, where the money leaks, and the order-confirmation, address and courier habits that bring return rates down.',
            'date'    => '2026-12-06',
            'topic'   => 'E-commerce operations',
        ],
        [
            'slug'    => 'whatsapp-order-confirmation-playbook',
            'title'   => 'The WhatsApp order-confirmation playbook',
            'excerpt' => 'How to confirm cash-on-delivery orders on WhatsApp before you ship: message templates, timing, follow-ups and what to do when nobody answers.',
            'date'    => '2026-12-06',
            'topic'   => 'WhatsApp commerce',
        ],
        [
            'slug'    => 'choosing-a-courier-by-city',
            'title'   => 'Choosing a courier city by city instead of one for everything',
            'excerpt' => 'Delivery performance differs by city and courier. How to measure it from your own parcels and route each order to the courier that delivers best there.',
            'date'    => '2026-12-06',
            'topic'   => 'Shipping',
        ],
        [
            'slug'    => 'failed-delivery-shipper-advice',
            'title'   => 'Failed delivery attempts and shipper advice: what to do in the first 24 hours',
            'excerpt' => 'When a courier says "customer not available" or asks for shipper advice, the next day decides whether the parcel is delivered or returned.',
            'date'    => '2026-12-06',
            'topic'   => 'Shipping',
        ],
        [
            'slug'    => 'abandoned-cart-recovery-whatsapp',
            'title'   => 'Recovering abandoned carts on WhatsApp without annoying customers',
            'excerpt' => 'When to message, what to say, how many reminders to send, and how to measure whether cart recovery is actually earning money.',
            'date'    => '2026-12-06',
            'topic'   => 'WhatsApp commerce',
        ],
    ];

    /** @return array<int, array<string,string>> newest first */
    public static function all(): array
    {
        $list = self::GUIDES;
        usort($list, fn($a, $b) => strcmp($b['date'], $a['date']));
        return $list;
    }

    public static function find(string $slug): ?array
    {
        foreach (self::GUIDES as $g) {
            if ($g['slug'] === $slug) return $g;
        }
        return null;
    }

    public static function bodyPath(string $slug): string
    {
        return VIEW_PATH . '/pages/guides/articles/' . basename($slug) . '.php';
    }
}
