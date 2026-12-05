# Guides content calendar

Two guides a week, published **Tuesday and Friday**. A guide goes live on its own on its
`date` (Pakistan time): `Models\Guide::isLive()` hides future-dated guides from /guides,
the sitemap and /llms.txt, and returns 404 on their URL until that day. So guides can be
written ahead in batches and pushed without waiting for the publish date.

To add one: write `views/pages/guides/articles/<slug>.php`, add its entry to
`src/Models/Guide.php` with the publish date, push. Each guide should answer one real
question a Pakistani online seller searches for, end with a short "How CodesApp helps",
and link 1–2 related guides.

Rules for courier content: compare what couriers offer, not delivery rates. CodesApp's
courier data comes from too few stores to publish fairly (each courier was used by one
store as of 2026-12-06), so no per-courier numbers until at least 3 stores and 200
finished parcels per courier.

## Live

| Date | Slug | Topic |
|---|---|---|
| 2026-12-06 | couriers-in-pakistan-compared | Courier hub: 8 couriers side by side |
| 2026-12-06 | tcs-vs-leopards-for-online-stores | Courier comparison |
| 2026-12-06 | postex-vs-trax-for-cod-sellers | Courier comparison |
| 2026-12-06 | measure-courier-performance-scorecard | Courier scorecard method |

## Written, scheduled

| Date | Slug | Topic |
|---|---|---|
| 2026-12-09 (Tue) | courier-load-sheets-explained | Shipping |
| 2026-12-12 (Fri) | cod-vs-prepaid-advance-payments | Payments |
| 2026-12-16 (Tue) | whatsapp-broadcast-rules | WhatsApp |
| 2026-12-19 (Fri) | handling-repeat-refusals-fairly | Operations |

## To write (weeks 3–12)

| Date | Working title | Target search |
|---|---|---|
| 2026-12-23 (Tue) | M&P vs TCS for nationwide delivery | m&p vs tcs |
| 2026-12-26 (Fri) | Courier tracking statuses decoded: TCS, Leopards, PostEx, Trax | tcs tracking status meaning |
| 2026-12-30 (Tue) | Rocket and courier aggregators: one account, many couriers | courier aggregator pakistan |
| 2027-01-02 (Fri) | Sending parcels with DEX (Daraz Express) outside Daraz | daraz express for sellers |
| 2027-01-06 (Tue) | Shopify order tags that keep a team organised | shopify order tags |
| 2027-01-09 (Fri) | WhatsApp click-to-chat ads: measuring the orders they bring | click to whatsapp ads pakistan |
| 2027-01-13 (Tue) | Running a WhatsApp inbox with a team | whatsapp team inbox |
| 2027-01-16 (Fri) | AI chat replies for online stores: what to automate and what not | ai whatsapp chatbot pakistan |
| 2027-01-20 (Tue) | Ramadan and Eid sale preparation (Ramadan ~8 Feb 2027) | ramadan sale preparation |
| 2027-01-23 (Fri) | Cost of goods and FIFO for small online stores | fifo inventory small business |
| 2027-01-27 (Tue) | Reorder points: never run out of a best seller | reorder point calculation |
| 2027-01-30 (Fri) | WooCommerce store setup for Pakistan | woocommerce pakistan cod |
| 2027-02-03 (Tue) | Customer segments from purchase history | customer segmentation ecommerce |
| 2027-02-06 (Fri) | Getting more 5-star reviews after delivery | ecommerce reviews whatsapp |
| 2027-02-10 (Tue) | Gross vs net sales: the numbers an online store should watch | net sales ecommerce |
| 2027-02-13 (Fri) | Agent commissions and targets for sales teams | sales agent commission |
| 2027-02-17 (Tue) | Support tickets for wrong, missing and damaged items | ecommerce complaint handling |
| 2027-02-20 (Fri) | Payment gateway settlements (PayFast) reconciled | payfast settlement |
| 2027-02-24 (Tue) | Facebook and Instagram DMs in one inbox | instagram dm management |
| 2027-02-27 (Fri) | Calling customers on WhatsApp from the browser | whatsapp calling business |

Review every 4 weeks in Search Console: pages showing at positions 8–20 get an update
(more detail, an FAQ, internal links) before writing new topics.
