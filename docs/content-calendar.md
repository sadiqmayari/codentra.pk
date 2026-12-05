# Guides content calendar

Two guides a week, published **Tuesday and Friday**. A guide goes live on its own on its
`date` (Pakistan time): `Models\Guide::isLive()` hides future-dated guides from /guides,
the sitemap and /llms.txt, and returns 404 on their URL until that day. Guides are written
ahead in batches and pushed; no deploy is needed on the publish date.

To add one: write `views/pages/guides/articles/<slug>.php`, add its entry to
`src/Models/Guide.php` with the publish date, push. Each guide answers one real question a
Pakistani online seller searches for, ends with a short "How CodesApp helps" that only
claims features that exist, and links 1–2 related guides that are ALREADY live on its date
(a link to a later guide 404s until that guide publishes).

Rules for courier content: compare what couriers offer, not delivery rates. CodesApp's
courier data came from one store per courier as of 2026-12-06 — publish per-courier numbers
only at ≥3 stores and ≥200 finished parcels per courier.

Scheduled through 2027-07-02. Next batch starts the following Tuesday.

## Live (20)

| Date | Slug | Topic |
|---|---|---|
| 2026-12-06 | writing-a-delivery-address-pakistan | Shipping |
| 2026-12-06 | whatsapp-template-approval-tips | WhatsApp commerce |
| 2026-12-06 | whatsapp-order-confirmation-playbook | WhatsApp commerce |
| 2026-12-06 | whatsapp-business-app-vs-api | WhatsApp commerce |
| 2026-12-06 | tcs-vs-leopards-for-online-stores | Shipping |
| 2026-12-06 | stock-counting-for-small-stores | Inventory |
| 2026-12-06 | shopify-store-setup-pakistan | Shopify |
| 2026-12-06 | sale-season-preparation-checklist | E-commerce operations |
| 2026-12-06 | reduce-cod-returns-rto | E-commerce operations |
| 2026-12-06 | postex-vs-trax-for-cod-sellers | Shipping |
| 2026-12-06 | measuring-real-profit-online-store | Finance |
| 2026-12-06 | measure-courier-performance-scorecard | Shipping |
| 2026-12-06 | how-to-track-a-parcel-in-pakistan | Shipping |
| 2026-12-06 | handling-exchanges-and-replacements | E-commerce operations |
| 2026-12-06 | failed-delivery-shipper-advice | Shipping |
| 2026-12-06 | ecommerce-packaging-guide | Shipping |
| 2026-12-06 | couriers-in-pakistan-compared | Shipping |
| 2026-12-06 | courier-cod-settlement-reconciliation | E-commerce operations |
| 2026-12-06 | choosing-a-courier-by-city | Shipping |
| 2026-12-06 | abandoned-cart-recovery-whatsapp | WhatsApp commerce |

## Written, scheduled (60)

| Date | Day | Slug | Topic |
|---|---|---|---|
| 2026-12-08 | Tue | courier-load-sheets-explained | Shipping |
| 2026-12-11 | Fri | cod-vs-prepaid-advance-payments | E-commerce operations |
| 2026-12-15 | Tue | whatsapp-broadcast-rules | WhatsApp commerce |
| 2026-12-18 | Fri | handling-repeat-refusals-fairly | E-commerce operations |
| 2026-12-22 | Tue | mnp-vs-tcs-nationwide-delivery | Shipping |
| 2026-12-25 | Fri | courier-tracking-statuses-decoded | Shipping |
| 2026-12-29 | Tue | courier-aggregators-pakistan | Shipping |
| 2027-01-01 | Fri | dex-daraz-express-for-sellers | Shipping |
| 2027-01-05 | Tue | shopify-order-tags-for-teams | Shopify |
| 2027-01-08 | Fri | click-to-whatsapp-ads-measuring-orders | Marketing |
| 2027-01-12 | Tue | whatsapp-team-inbox | WhatsApp commerce |
| 2027-01-15 | Fri | ai-chat-replies-what-to-automate | WhatsApp commerce |
| 2027-01-19 | Tue | ramadan-eid-sale-preparation | E-commerce operations |
| 2027-01-22 | Fri | fifo-cost-of-goods-small-stores | Inventory |
| 2027-01-26 | Tue | reorder-points-best-sellers | Inventory |
| 2027-01-29 | Fri | woocommerce-setup-pakistan | E-commerce operations |
| 2027-02-02 | Tue | customer-segments-purchase-history | Marketing |
| 2027-02-05 | Fri | getting-reviews-after-delivery | Marketing |
| 2027-02-09 | Tue | customer-service-during-ramadan | WhatsApp commerce |
| 2027-02-12 | Fri | gross-vs-net-sales | Finance |
| 2027-02-16 | Tue | sales-agent-commissions-targets | Team |
| 2027-02-19 | Fri | support-tickets-wrong-missing-damaged | E-commerce operations |
| 2027-02-23 | Tue | payment-gateway-settlement-reconciliation | Finance |
| 2027-02-26 | Fri | eid-rush-dispatch-planning | Shipping |
| 2027-03-02 | Tue | facebook-instagram-dms-one-inbox | Social media |
| 2027-03-05 | Fri | whatsapp-calling-customers | WhatsApp commerce |
| 2027-03-09 | Tue | quick-replies-library | WhatsApp commerce |
| 2027-03-12 | Fri | after-eid-slow-week-plan | E-commerce operations |
| 2027-03-16 | Tue | monthly-profit-and-loss-online-store | Finance |
| 2027-03-19 | Fri | ad-roas-delivered-sales | Marketing |
| 2027-03-23 | Tue | meta-ads-for-cod-stores | Marketing |
| 2027-03-26 | Fri | tiktok-ads-for-online-stores | Marketing |
| 2027-03-30 | Tue | google-ads-for-small-stores | Marketing |
| 2027-04-02 | Fri | attendance-and-shifts-small-team | Team |
| 2027-04-06 | Tue | payroll-basics-small-business | Team |
| 2027-04-09 | Fri | hiring-first-support-agent | Team |
| 2027-04-13 | Tue | warehouse-pick-pack-scanning | Inventory |
| 2027-04-16 | Fri | product-bundles-inventory | Inventory |
| 2027-04-20 | Tue | multiple-stores-one-stock | Inventory |
| 2027-04-23 | Fri | dead-stock-clearance | Inventory |
| 2027-04-27 | Tue | product-photos-that-sell | Marketing |
| 2027-04-30 | Fri | influencer-pr-packages | Marketing |
| 2027-05-04 | Tue | eid-ul-adha-sale-planning | E-commerce operations |
| 2027-05-07 | Fri | order-status-notifications-whatsapp | WhatsApp commerce |
| 2027-05-11 | Tue | tracking-page-fewer-where-is-my-order | Shipping |
| 2027-05-14 | Fri | summer-heat-shipping | Shipping |
| 2027-05-18 | Tue | customer-data-privacy-online-store | E-commerce operations |
| 2027-05-21 | Fri | whatsapp-quality-rating | WhatsApp commerce |
| 2027-05-25 | Tue | courier-charges-weight-disputes | Shipping |
| 2027-05-28 | Fri | cod-receivable-cash-flow | Finance |
| 2027-06-01 | Tue | communicating-price-changes | Marketing |
| 2027-06-04 | Fri | reducing-order-cancellations | E-commerce operations |
| 2027-06-08 | Tue | confirming-orders-call-vs-whatsapp | WhatsApp commerce |
| 2027-06-11 | Fri | daily-dashboard-online-store | Finance |
| 2027-06-15 | Tue | repeat-customers-retention | Marketing |
| 2027-06-18 | Fri | loyalty-and-referrals-whatsapp | Marketing |
| 2027-06-22 | Tue | monsoon-delivery-delays | Shipping |
| 2027-06-25 | Fri | social-media-content-calendar | Social media |
| 2027-06-29 | Tue | scaling-100-to-1000-orders | E-commerce operations |
| 2027-07-02 | Fri | mid-year-review-online-store | E-commerce operations |

Review every 4 weeks in Search Console: pages showing at positions 8–20 get an update
(more detail, an FAQ, internal links) before writing new topics.
