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
        [
            'slug'    => 'courier-cod-settlement-reconciliation',
            'title'   => 'Reconciling courier COD payments: making sure every delivered parcel is paid',
            'excerpt' => 'How to check courier settlement statements line by line — missing parcels, short payments, wrong charges — and keep an honest courier receivable.',
            'date'    => '2026-12-06',
            'topic'   => 'E-commerce operations',
        ],
        [
            'slug'    => 'ecommerce-packaging-guide',
            'title'   => 'Packaging that survives the courier: a practical guide for online stores',
            'excerpt' => 'How to pack clothing, glass, liquids and electronics so they arrive intact, with labels riders can scan and costs you can control.',
            'date'    => '2026-12-06',
            'topic'   => 'Shipping',
        ],
        [
            'slug'    => 'shopify-store-setup-pakistan',
            'title'   => 'Setting up a Shopify store for customers in Pakistan',
            'excerpt' => 'Currency, cash on delivery, checkout fields, shipping zones and policies — the settings that make Shopify fit how Pakistani customers buy.',
            'date'    => '2026-12-06',
            'topic'   => 'Shopify',
        ],
        [
            'slug'    => 'whatsapp-business-app-vs-api',
            'title'   => 'WhatsApp Business app vs. the WhatsApp Business API: which one your store needs',
            'excerpt' => 'What each option can and cannot do, how the 24-hour window works, and the signs it is time to move to the official platform.',
            'date'    => '2026-12-06',
            'topic'   => 'WhatsApp commerce',
        ],
        [
            'slug'    => 'sale-season-preparation-checklist',
            'title'   => 'Preparing your online store for Eid and big sale days',
            'excerpt' => 'A checklist for stock, offers, couriers, team and customer messages two to three weeks before a big sale — and what to do after it.',
            'date'    => '2026-12-06',
            'topic'   => 'E-commerce operations',
        ],
        [
            'slug'    => 'writing-a-delivery-address-pakistan',
            'title'   => 'How to write a delivery address couriers can actually find',
            'excerpt' => 'House number, street, block, area and a landmark: what a complete address looks like in Pakistan and why the phone number matters too.',
            'date'    => '2026-12-06',
            'topic'   => 'Shipping',
        ],
        [
            'slug'    => 'whatsapp-template-approval-tips',
            'title'   => 'Getting WhatsApp message templates approved first time',
            'excerpt' => 'Template categories, wording rules, buttons and media headers — and how to keep template quality high after approval.',
            'date'    => '2026-12-06',
            'topic'   => 'WhatsApp commerce',
        ],
        [
            'slug'    => 'handling-exchanges-and-replacements',
            'title'   => 'Handling exchanges and replacements without losing money or stock',
            'excerpt' => 'A simple process for wrong, damaged and missing items: clear policy, tickets, replacement parcels that collect the old item, and monthly review.',
            'date'    => '2026-12-06',
            'topic'   => 'E-commerce operations',
        ],
        [
            'slug'    => 'stock-counting-for-small-stores',
            'title'   => 'Stock counting for small online stores: stop overselling',
            'excerpt' => 'Opening counts, item codes and locations, weekly cycle counts, recording every movement and holding stock for open orders.',
            'date'    => '2026-12-06',
            'topic'   => 'Inventory',
        ],
        [
            'slug'    => 'measuring-real-profit-online-store',
            'title'   => 'Measuring real profit in a cash-on-delivery online store',
            'excerpt' => 'From gross sales to net sales, contribution profit and net profit — the costs COD stores often forget and the ratios worth watching.',
            'date'    => '2026-12-06',
            'topic'   => 'Finance',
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
