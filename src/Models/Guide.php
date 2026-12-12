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
            'slug'    => 'shopify-order-tags-for-teams',
            'title'   => 'Shopify order tags that keep a team organised',
            'excerpt' => 'A small fixed tag list, rules for clearing tags, saved views and which tags to automate when several people handle orders.',
            'date'    => '2027-01-05',
            'topic'   => 'Shopify',
        ],
        [
            'slug'    => 'click-to-whatsapp-ads-measuring-orders',
            'title'   => 'Click-to-WhatsApp ads: measuring the orders they really bring',
            'excerpt' => 'Track which ad each chat came from, link chats to orders, and judge these ads on delivered sales instead of conversations.',
            'date'    => '2027-01-08',
            'topic'   => 'Marketing',
        ],
        [
            'slug'    => 'whatsapp-team-inbox',
            'title'   => 'Running one WhatsApp number with a whole team',
            'excerpt' => 'Ownership models, avoiding double replies, response time, quick replies, the 24-hour window and handovers.',
            'date'    => '2027-01-12',
            'topic'   => 'WhatsApp commerce',
        ],
        [
            'slug'    => 'ai-chat-replies-what-to-automate',
            'title'   => 'AI chat replies for online stores: what to automate and what to keep human',
            'excerpt' => 'Good jobs for AI, what to leave to people, and the rules that stop confident wrong answers.',
            'date'    => '2027-01-15',
            'topic'   => 'WhatsApp commerce',
        ],
        [
            'slug'    => 'ramadan-eid-sale-preparation',
            'title'   => 'Preparing your online store for Ramadan and Eid',
            'excerpt' => 'Stock, courier cut-offs, team hours, offers and customer messaging for the busiest season of the year.',
            'date'    => '2027-01-19',
            'topic'   => 'E-commerce operations',
        ],
        [
            'slug'    => 'fifo-cost-of-goods-small-stores',
            'title'   => 'Cost of goods and FIFO for small online stores',
            'excerpt' => 'Why the cost of what you sold matters more than your purchase price, and how first-in-first-out keeps profit honest.',
            'date'    => '2027-01-22',
            'topic'   => 'Inventory',
        ],
        [
            'slug'    => 'reorder-points-best-sellers',
            'title'   => 'Reorder points: never run out of a best seller',
            'excerpt' => 'Work out daily demand, supplier lead time and safety stock, and know exactly when to reorder each product.',
            'date'    => '2027-01-26',
            'topic'   => 'Inventory',
        ],
        [
            'slug'    => 'woocommerce-setup-pakistan',
            'title'   => 'Setting up WooCommerce for customers in Pakistan',
            'excerpt' => 'Currency, cash on delivery, checkout fields, shipping zones, payments and plugins that fit how Pakistanis buy.',
            'date'    => '2027-01-29',
            'topic'   => 'E-commerce operations',
        ],
        [
            'slug'    => 'customer-segments-purchase-history',
            'title'   => 'Customer segments from purchase history: who to message and when',
            'excerpt' => 'VIP, repeat, one-time, at-risk and lost customers — how to define them and what to send each group.',
            'date'    => '2027-02-02',
            'topic'   => 'Marketing',
        ],
        [
            'slug'    => 'getting-reviews-after-delivery',
            'title'   => 'Getting more reviews after delivery',
            'excerpt' => 'When to ask, how to ask on WhatsApp, handling bad reviews, and using reviews to build trust.',
            'date'    => '2027-02-05',
            'topic'   => 'Marketing',
        ],
        [
            'slug'    => 'customer-service-during-ramadan',
            'title'   => 'Customer service during Ramadan: hours, staffing and replies',
            'excerpt' => 'Adjusting team hours around sehri and iftar, late-night demand, and keeping replies fast in the busiest month.',
            'date'    => '2027-02-09',
            'topic'   => 'WhatsApp commerce',
        ],
        [
            'slug'    => 'gross-vs-net-sales',
            'title'   => 'Gross vs net sales: the numbers an online store should actually watch',
            'excerpt' => 'Why order value is not revenue, how discounts, cancellations and returns turn gross into net, and what to track weekly.',
            'date'    => '2027-02-12',
            'topic'   => 'Finance',
        ],
        [
            'slug'    => 'sales-agent-commissions-targets',
            'title'   => 'Commissions and targets for chat sales agents',
            'excerpt' => 'Paying on delivered orders, fair targets, avoiding gaming, and keeping a sales team motivated.',
            'date'    => '2027-02-16',
            'topic'   => 'Team',
        ],
        [
            'slug'    => 'support-tickets-wrong-missing-damaged',
            'title'   => 'Handling wrong, missing and damaged item complaints',
            'excerpt' => 'A ticket process that collects proof, picks the right fix, ships replacements and learns from patterns.',
            'date'    => '2027-02-19',
            'topic'   => 'E-commerce operations',
        ],
        [
            'slug'    => 'payment-gateway-settlement-reconciliation',
            'title'   => 'Reconciling card and wallet payments with your gateway settlements',
            'excerpt' => 'Match every gateway payout to orders, account for fees, tax and refunds, and catch missing payments.',
            'date'    => '2027-02-23',
            'topic'   => 'Finance',
        ],
        [
            'slug'    => 'eid-rush-dispatch-planning',
            'title'   => 'Eid rush: dispatch planning so orders arrive before Eid',
            'excerpt' => 'Courier cut-off dates, extra packing capacity, honest delivery promises and what to do with late orders.',
            'date'    => '2027-02-26',
            'topic'   => 'Shipping',
        ],
        [
            'slug'    => 'facebook-instagram-dms-one-inbox',
            'title'   => 'Facebook and Instagram messages in one inbox with WhatsApp',
            'excerpt' => 'Why social DMs get missed, bringing them into one team inbox, and replying to ad comments in time.',
            'date'    => '2027-03-02',
            'topic'   => 'Social media',
        ],
        [
            'slug'    => 'whatsapp-calling-customers',
            'title'   => 'Calling customers on WhatsApp from your store\'s number',
            'excerpt' => 'When a call beats a message, how business calling works, and keeping call records with the chat.',
            'date'    => '2027-03-05',
            'topic'   => 'WhatsApp commerce',
        ],
        [
            'slug'    => 'quick-replies-library',
            'title'   => 'Building a quick-replies library your team will use',
            'excerpt' => 'Which answers to prepare, writing them well, keeping them short and personal, and reviewing them monthly.',
            'date'    => '2027-03-09',
            'topic'   => 'WhatsApp commerce',
        ],
        [
            'slug'    => 'after-eid-slow-week-plan',
            'title'   => 'After Eid: handling the slow week and the returns wave',
            'excerpt' => 'Returns and exchanges after Eid, cash collection, stock review and restarting sales.',
            'date'    => '2027-03-12',
            'topic'   => 'E-commerce operations',
        ],
        [
            'slug'    => 'monthly-profit-and-loss-online-store',
            'title'   => 'A monthly profit and loss for an online store',
            'excerpt' => 'From sales to net profit: product cost, delivery, ads, fees, salaries and running costs — counted in the right month.',
            'date'    => '2027-03-16',
            'topic'   => 'Finance',
        ],
        [
            'slug'    => 'ad-roas-delivered-sales',
            'title'   => 'Ad ROAS that tells the truth: measuring on delivered sales',
            'excerpt' => 'Why platform ROAS overstates cash-on-delivery stores and how to calculate return on ad spend on what was kept.',
            'date'    => '2027-03-19',
            'topic'   => 'Marketing',
        ],
        [
            'slug'    => 'meta-ads-for-cod-stores',
            'title'   => 'Meta ads for cash-on-delivery stores',
            'excerpt' => 'Campaign structure, creatives, the purchase-vs-delivered gap and sending delivered sales back to Meta.',
            'date'    => '2027-03-23',
            'topic'   => 'Marketing',
        ],
        [
            'slug'    => 'tiktok-ads-for-online-stores',
            'title'   => 'TikTok ads for Pakistani online stores',
            'excerpt' => 'Creative that works, campaign setup, tracking orders and managing comments on ads.',
            'date'    => '2027-03-26',
            'topic'   => 'Marketing',
        ],
        [
            'slug'    => 'google-ads-for-small-stores',
            'title'   => 'Google Ads for a small online store: Search, Performance Max and YouTube',
            'excerpt' => 'Which campaign type to start with, budgets, tracking and avoiding wasted spend.',
            'date'    => '2027-03-30',
            'topic'   => 'Marketing',
        ],
        [
            'slug'    => 'attendance-and-shifts-small-team',
            'title'   => 'Attendance and shifts for a small online-store team',
            'excerpt' => 'Shift times, grace periods, flexible staff, leave and fair rules that don\'t need policing.',
            'date'    => '2027-04-02',
            'topic'   => 'Team',
        ],
        [
            'slug'    => 'payroll-basics-small-business',
            'title'   => 'Payroll basics for a small business team',
            'excerpt' => 'Salaries, allowances, deductions for absence and lateness, overtime, and approving the month.',
            'date'    => '2027-04-06',
            'topic'   => 'Team',
        ],
        [
            'slug'    => 'hiring-first-support-agent',
            'title'   => 'Hiring and training your first customer support agent',
            'excerpt' => 'What to look for, a two-week training plan, the first metrics to watch and when to hire the next.',
            'date'    => '2027-04-09',
            'topic'   => 'Team',
        ],
        [
            'slug'    => 'warehouse-pick-pack-scanning',
            'title'   => 'Pick, pack and scan: fewer wrong items leaving the warehouse',
            'excerpt' => 'A pick list, shelf locations, scanning to check items and tracking who packed what.',
            'date'    => '2027-04-13',
            'topic'   => 'Inventory',
        ],
        [
            'slug'    => 'product-bundles-inventory',
            'title'   => 'Product bundles without stock headaches',
            'excerpt' => 'Selling bundles, counting their parts, pricing them, and avoiding overselling.',
            'date'    => '2027-04-16',
            'topic'   => 'Inventory',
        ],
        [
            'slug'    => 'multiple-stores-one-stock',
            'title'   => 'Running several online stores from one stock',
            'excerpt' => 'Shared stock across brands or platforms, linking products, avoiding overselling and reporting per store.',
            'date'    => '2027-04-20',
            'topic'   => 'Inventory',
        ],
        [
            'slug'    => 'dead-stock-clearance',
            'title'   => 'Dead stock: finding it and clearing it without hurting your brand',
            'excerpt' => 'How to spot slow stock, what it really costs, and ways to clear it.',
            'date'    => '2027-04-23',
            'topic'   => 'Inventory',
        ],
        [
            'slug'    => 'product-photos-that-sell',
            'title'   => 'Product photos and videos that sell on WhatsApp and social media',
            'excerpt' => 'Simple setups, what each product needs to show, and formats for chats, posts and ads.',
            'date'    => '2027-04-27',
            'topic'   => 'Marketing',
        ],
        [
            'slug'    => 'influencer-pr-packages',
            'title'   => 'Sending PR packages to influencers and tracking what you get back',
            'excerpt' => 'Choosing creators, agreeing deliverables, tracking parcels and videos, and judging results.',
            'date'    => '2027-04-30',
            'topic'   => 'Marketing',
        ],
        [
            'slug'    => 'eid-ul-adha-sale-planning',
            'title'   => 'Planning sales around Eid ul Adha',
            'excerpt' => 'What sells, delivery slowdowns around the holidays, team leave and messaging.',
            'date'    => '2027-05-04',
            'topic'   => 'E-commerce operations',
        ],
        [
            'slug'    => 'order-status-notifications-whatsapp',
            'title'   => 'Order status updates on WhatsApp: which ones to send',
            'excerpt' => 'Confirmation, dispatch, out for delivery and delivered messages — timing, wording and cost.',
            'date'    => '2027-05-07',
            'topic'   => 'WhatsApp commerce',
        ],
        [
            'slug'    => 'tracking-page-fewer-where-is-my-order',
            'title'   => 'A branded tracking page that cuts "where is my order?" messages',
            'excerpt' => 'What customers want to see, linking it in messages, and the questions it removes.',
            'date'    => '2027-05-11',
            'topic'   => 'Shipping',
        ],
        [
            'slug'    => 'summer-heat-shipping',
            'title'   => 'Shipping in summer heat: protecting cosmetics, food and electronics',
            'excerpt' => 'Which products suffer, packaging that helps, and delivery promises in extreme heat.',
            'date'    => '2027-05-14',
            'topic'   => 'Shipping',
        ],
        [
            'slug'    => 'customer-data-privacy-online-store',
            'title'   => 'Customer data and privacy for online stores',
            'excerpt' => 'What data to keep, who sees it, opt-outs, deleting data and protecting your team\'s logins.',
            'date'    => '2027-05-18',
            'topic'   => 'E-commerce operations',
        ],
        [
            'slug'    => 'whatsapp-quality-rating',
            'title'   => 'Your WhatsApp quality rating and messaging limits',
            'excerpt' => 'What the rating measures, why it drops, how limits grow and how to recover.',
            'date'    => '2027-05-21',
            'topic'   => 'WhatsApp commerce',
        ],
        [
            'slug'    => 'courier-charges-weight-disputes',
            'title'   => 'Courier charges and weight disputes: checking you\'re billed right',
            'excerpt' => 'Reading charges on statements, weight and dimension disputes, return charges and raising claims.',
            'date'    => '2027-05-25',
            'topic'   => 'Shipping',
        ],
        [
            'slug'    => 'cod-receivable-cash-flow',
            'title'   => 'Cash-on-delivery receivable: managing the money couriers hold',
            'excerpt' => 'How much cash couriers owe you, ageing, chasing, and planning cash flow around payouts.',
            'date'    => '2027-05-28',
            'topic'   => 'Finance',
        ],
        [
            'slug'    => 'communicating-price-changes',
            'title'   => 'Changing prices without losing customers',
            'excerpt' => 'When and how to raise prices, telling repeat customers, and handling old quotes.',
            'date'    => '2027-06-01',
            'topic'   => 'Marketing',
        ],
        [
            'slug'    => 'reducing-order-cancellations',
            'title'   => 'Why customers cancel orders — and how to cancel fewer',
            'excerpt' => 'The common reasons, fixing them at the source and recording cancellations properly.',
            'date'    => '2027-06-04',
            'topic'   => 'E-commerce operations',
        ],
        [
            'slug'    => 'confirming-orders-call-vs-whatsapp',
            'title'   => 'Confirming orders: phone call or WhatsApp?',
            'excerpt' => 'Strengths of each, a combined approach, and measuring which confirmations actually get delivered.',
            'date'    => '2027-06-08',
            'topic'   => 'WhatsApp commerce',
        ],
        [
            'slug'    => 'daily-dashboard-online-store',
            'title'   => 'A daily dashboard for an online store: ten numbers to check',
            'excerpt' => 'The few numbers worth checking every morning, and what to do when one moves.',
            'date'    => '2027-06-11',
            'topic'   => 'Finance',
        ],
        [
            'slug'    => 'repeat-customers-retention',
            'title'   => 'Turning first-time buyers into repeat customers',
            'excerpt' => 'The first-order experience, timing the second message, and measuring repeat rate.',
            'date'    => '2027-06-15',
            'topic'   => 'Marketing',
        ],
        [
            'slug'    => 'loyalty-and-referrals-whatsapp',
            'title'   => 'Simple loyalty and referral offers on WhatsApp',
            'excerpt' => 'Rewards that don\'t eat your margin, referral codes and keeping it easy to run.',
            'date'    => '2027-06-18',
            'topic'   => 'Marketing',
        ],
        [
            'slug'    => 'monsoon-delivery-delays',
            'title'   => 'Monsoon season: delivery delays and keeping customers informed',
            'excerpt' => 'Planning for rain disruption, packaging, honest delivery times and handling late parcels.',
            'date'    => '2027-06-22',
            'topic'   => 'Shipping',
        ],
        [
            'slug'    => 'social-media-content-calendar',
            'title'   => 'A social media content calendar for a small store',
            'excerpt' => 'What to post, how often, batching content and measuring what brings orders.',
            'date'    => '2027-06-25',
            'topic'   => 'Social media',
        ],
        [
            'slug'    => 'scaling-100-to-1000-orders',
            'title'   => 'From 100 to 1,000 orders a month: what has to change',
            'excerpt' => 'Systems, team roles, couriers, stock and cash that break as an online store grows.',
            'date'    => '2027-06-29',
            'topic'   => 'E-commerce operations',
        ],
        [
            'slug'    => 'mid-year-review-online-store',
            'title'   => 'A mid-year review for your online store',
            'excerpt' => 'Look back at sales, returns, couriers, ads and team — and set the plan for the rest of the year.',
            'date'    => '2027-07-02',
            'topic'   => 'E-commerce operations',
        ],
        [
            'slug'    => 'mnp-vs-tcs-nationwide-delivery',
            'title'   => 'M&P vs TCS for nationwide delivery: what online stores should know',
            'excerpt' => 'Two long-established national couriers compared on city booking, failed-delivery decisions and COD statements.',
            'date'    => '2026-12-22',
            'topic'   => 'Shipping',
        ],
        [
            'slug'    => 'courier-tracking-statuses-decoded',
            'title'   => 'Courier tracking statuses decoded: what TCS, Leopards, PostEx, M&P and Trax mean',
            'excerpt' => 'Hold for advice, delivery under review, returned to origin — which statuses need you today and which just mean progress.',
            'date'    => '2026-12-25',
            'topic'   => 'Shipping',
        ],
        [
            'slug'    => 'courier-aggregators-pakistan',
            'title'   => 'Courier aggregators in Pakistan: one account, many couriers',
            'excerpt' => 'How aggregators like Rocket work, what you gain and give up, and when booking couriers directly makes more sense.',
            'date'    => '2026-12-29',
            'topic'   => 'Shipping',
        ],
        [
            'slug'    => 'dex-daraz-express-for-sellers',
            'title'   => 'Shipping with DEX (Daraz Express) from your own online store',
            'excerpt' => 'How DEX works for stores outside the Daraz marketplace: linking, booking, ready-to-ship, labels and failed deliveries.',
            'date'    => '2027-01-01',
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
            'date'    => '2026-12-08',
            'topic'   => 'Shipping',
        ],
        [
            'slug'    => 'cod-vs-prepaid-advance-payments',
            'title'   => 'Cash on delivery, partial advance or prepaid: getting paid with fewer returns',
            'excerpt' => 'How a small advance cuts refusals without losing sales, ways to encourage prepaid, and when to require it.',
            'date'    => '2026-12-11',
            'topic'   => 'E-commerce operations',
        ],
        [
            'slug'    => 'whatsapp-broadcast-rules',
            'title'   => 'WhatsApp broadcasts that sell without getting your number restricted',
            'excerpt' => 'Templates, consent, opt-outs and quality rating — plus how to write and target broadcasts customers actually want.',
            'date'    => '2026-12-15',
            'topic'   => 'WhatsApp commerce',
        ],
        [
            'slug'    => 'handling-repeat-refusals-fairly',
            'title'   => 'Handling customers who keep refusing COD parcels — fairly',
            'excerpt' => 'Tell real refusals from courier and address problems, apply a simple three-step policy, and spot repeat refusers before you ship.',
            'date'    => '2026-12-18',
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

    /**
     * Every guide, live AND scheduled, for the admin list. Each row gains
     * 'live' (bool) and 'hasBody' (the article file exists). Sorted by date,
     * soonest scheduled first, then the newest live ones.
     * @return array<int, array<string,mixed>>
     */
    public static function allForAdmin(): array
    {
        $list = array_map(fn($g) => $g + [
            'live'    => self::isLive($g),
            'hasBody' => is_file(self::bodyPath($g['slug'])),
        ], self::GUIDES);
        usort($list, fn($a, $b) => strcmp($a['date'], $b['date']));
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
