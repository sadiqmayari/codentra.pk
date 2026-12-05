<?php
declare(strict_types=1);

namespace Models;

/**
 * Guides — evergreen, file-based articles (no database). Each guide's body
 * lives in views/pages/guides/articles/<slug>.php. Add a guide = add an entry
 * here + its body file; the sitemap and /guides index pick it up.
 * A future 'date' schedules it (see isLive). Calendar: docs/content-calendar.md.
 */
class Guide
{
    private const GUIDES = [
        [
            'slug'    => 'mnp-vs-tcs-nationwide-delivery',
            'title'   => 'M&P vs TCS for nationwide delivery: what online stores should know',
            'excerpt' => 'Two long-established national couriers compared on city booking, failed-delivery decisions and COD statements.',
            'date'    => '2026-12-23',
            'topic'   => 'Shipping',
        ],
        [
            'slug'    => 'courier-tracking-statuses-decoded',
            'title'   => 'Courier tracking statuses decoded: what TCS, Leopards, PostEx, M&P and Trax mean',
            'excerpt' => 'Hold for advice, delivery under review, returned to origin — which statuses need you today and which just mean progress.',
            'date'    => '2026-12-26',
            'topic'   => 'Shipping',
        ],
        [
            'slug'    => 'courier-aggregators-pakistan',
            'title'   => 'Courier aggregators in Pakistan: one account, many couriers',
            'excerpt' => 'How aggregators like Rocket work, what you gain and give up, and when booking couriers directly makes more sense.',
            'date'    => '2026-12-30',
            'topic'   => 'Shipping',
        ],
        [
            'slug'    => 'dex-daraz-express-for-sellers',
            'title'   => 'Shipping with DEX (Daraz Express) from your own online store',
            'excerpt' => 'How DEX works for stores outside the Daraz marketplace: linking, booking, ready-to-ship, labels and failed deliveries.',
            'date'    => '2027-01-02',
            'topic'   => 'Shipping',
        ],
        [
            'slug'    => 'couriers-in-pakistan-compared',
            'title'   => 'Courier companies in Pakistan compared for online stores (2026)',
            'excerpt' => 'TCS, Leopards, PostEx, Trax, M&P, Rocket, RapidXpk and DEX side by side: booking, tracking updates, failed attempts and COD statements.',
            'date'    => '2026-12-06',
            'topic'   => 'Shipping',
        ],
        [
            'slug'    => 'tcs-vs-leopards-for-online-stores',
            'title'   => 'TCS vs Leopards for online stores: which fits your business?',
            'excerpt' => 'Coverage, cash-on-delivery limits, tracking, failed attempts and COD statements compared — and when using both makes sense.',
            'date'    => '2026-12-06',
            'topic'   => 'Shipping',
        ],
        [
            'slug'    => 'postex-vs-trax-for-cod-sellers',
            'title'   => 'PostEx vs Trax for cash-on-delivery sellers',
            'excerpt' => 'Two e-commerce couriers compared on dispatch, exchanges, failed deliveries and statements, with a fair way to test both.',
            'date'    => '2026-12-06',
            'topic'   => 'Shipping',
        ],
        [
            'slug'    => 'measure-courier-performance-scorecard',
            'title'   => 'How to measure courier performance: a fair scorecard from your own parcels',
            'excerpt' => 'Delivery rate, days to deliver, cost per delivered parcel and cash speed — worked out per city without misleading yourself.',
            'date'    => '2026-12-06',
            'topic'   => 'Shipping',
        ],
        [
            'slug'    => 'courier-load-sheets-explained',
            'title'   => 'Courier load sheets explained: handing parcels over without losing any',
            'excerpt' => 'What a load sheet should show, a dispatch routine that works, and the common problems that make parcels go missing.',
            'date'    => '2026-12-09',
            'topic'   => 'Shipping',
        ],
        [
            'slug'    => 'cod-vs-prepaid-advance-payments',
            'title'   => 'Cash on delivery, partial advance or prepaid: getting paid with fewer returns',
            'excerpt' => 'How a small advance cuts refusals without losing sales, ways to encourage prepaid, and when to require it.',
            'date'    => '2026-12-12',
            'topic'   => 'E-commerce operations',
        ],
        [
            'slug'    => 'whatsapp-broadcast-rules',
            'title'   => 'WhatsApp broadcasts that sell without getting your number restricted',
            'excerpt' => 'Templates, consent, opt-outs and quality rating — plus how to write and target broadcasts customers actually want.',
            'date'    => '2026-12-16',
            'topic'   => 'WhatsApp commerce',
        ],
        [
            'slug'    => 'handling-repeat-refusals-fairly',
            'title'   => 'Handling customers who keep refusing COD parcels — fairly',
            'excerpt' => 'Tell real refusals from courier and address problems, apply a simple three-step policy, and spot repeat refusers before you ship.',
            'date'    => '2026-12-19',
            'topic'   => 'E-commerce operations',
        ],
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
        $list = array_values(array_filter(self::GUIDES, [self::class, 'isLive']));
        usort($list, fn($a, $b) => strcmp($b['date'], $a['date']));
        return $list;
    }

    public static function find(string $slug): ?array
    {
        foreach (self::GUIDES as $g) {
            if ($g['slug'] === $slug) return self::isLive($g) ? $g : null;
        }
        return null;
    }

    /**
     * Scheduled publishing: a guide whose date is in the future (Pakistan
     * time) stays hidden — off the index, sitemap, llms.txt, and 404 on its
     * own URL — until that day. So guides can be written ahead and go live
     * on their own without a deploy.
     */
    public static function isLive(array $g): bool
    {
        $today = (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Karachi')))->format('Y-m-d');
        return $g['date'] <= $today;
    }

    public static function bodyPath(string $slug): string
    {
        return VIEW_PATH . '/pages/guides/articles/' . basename($slug) . '.php';
    }
}
