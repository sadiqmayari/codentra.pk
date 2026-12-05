<p>
  Pakistan has more courier choices for online stores than ever: long-standing networks like TCS, Leopards and M&amp;P,
  e-commerce specialists like PostEx and Trax, aggregators like Rocket, newer players like RapidXpk, and DEX (Daraz Express).
  Tariff cards are easy to compare. What is harder to see from outside is how each courier works <em>day to day</em> for a
  seller: how you book, how tracking updates arrive, what happens after a failed attempt, and how cash on delivery comes back.
</p>
<p>
  This page compares exactly that, based on what we learned connecting each of these couriers to
  <a href="/codesapp">CodesApp</a>. It does not rank couriers by delivery rate — that depends far more on your products,
  customers and cities than on the courier's name, and we explain how to measure it for your own store in
  <a href="/guides/measure-courier-performance-scorecard">our courier scorecard guide</a>.
</p>
<p class="note">
  Last checked December 2026. Couriers change their systems and terms; confirm anything important with the courier before
  you sign.
</p>

<h2>At a glance</h2>
<div class="table-wrap">
<table>
  <thead>
    <tr><th>Courier</th><th>Type</th><th>Booking</th><th>Tracking updates</th><th>Failed attempts</th><th>COD statements</th></tr>
  </thead>
  <tbody>
    <tr><th>TCS</th><td>Nationwide network</td><td>Portal or API</td><td>Webhook (set up in TCS's portal) or status lookups</td><td>Re-forward or return requests through TCS</td><td>Weekly spreadsheet by email, also available by invoice number</td></tr>
    <tr><th>Leopards</th><td>Nationwide network</td><td>Portal or API</td><td>Status lookups</td><td>Shipper advice requests with return-attempt codes</td><td>Settlement statements</td></tr>
    <tr><th>PostEx</th><td>E-commerce / COD focused</td><td>Portal or API</td><td>Status lookups</td><td>"Delivery under review" and shipper advice</td><td>Settlement statements</td></tr>
    <tr><th>Trax</th><td>E-commerce focused</td><td>Portal or API</td><td>Status lookups</td><td>Shipper advice / re-attempt requests</td><td>Settlement statements</td></tr>
    <tr><th>M&amp;P</th><td>Nationwide network</td><td>Portal or API</td><td>Status lookups</td><td>"Hold for advice" with re-attempt or return</td><td>Statements; a bank transfer fee per payout in the ones we have seen</td></tr>
    <tr><th>Rocket</th><td>Aggregator (books with partner couriers)</td><td>Portal or API</td><td>Status lookups</td><td>Advice is filed as a complaint, handled separately</td><td>Settlement statements</td></tr>
    <tr><th>RapidXpk</th><td>Newer courier</td><td>API</td><td>Signed webhooks plus a change feed</td><td>No shipper-advice system — call them</td><td>Settled directly</td></tr>
    <tr><th>DEX (Daraz Express)</th><td>Marketplace logistics arm</td><td>Through Daraz's logistics platform</td><td>Push updates</td><td>Re-attempt or return requests</td><td>Settled through Daraz's system</td></tr>
  </tbody>
</table>
</div>

<h2>What each one is like to work with</h2>

<h3>TCS</h3>
<p>
  The most recognised name, with very wide coverage including smaller towns. For sellers, the practical details are that
  tracking pushes are configured inside TCS's own portal, a single parcel's cash on delivery has an upper limit, and COD
  statements arrive weekly as a spreadsheet. TCS's system does not let a store look up a parcel by its own order number, so
  keep the consignment number safe. See <a href="/guides/tcs-vs-leopards-for-online-stores">TCS vs Leopards</a>.
</p>

<h3>Leopards</h3>
<p>
  A long-standing nationwide courier popular with online stores. Failed attempts come with clear codes, and return-attempt
  codes tell you when Leopards is waiting for your decision. Load sheets are created first and the printable sheet follows,
  so plan your dispatch routine around that.
</p>

<h3>PostEx</h3>
<p>
  Built around cash-on-delivery e-commerce. Parcels needing your attention show as &quot;delivery under review&quot;. One
  practical limit: a single load sheet holds only a few hundred parcels, so very large dispatch days need more than one
  sheet. See <a href="/guides/postex-vs-trax-for-cod-sellers">PostEx vs Trax</a>.
</p>

<h3>Trax</h3>
<p>
  E-commerce focused, with a useful replacement option: one parcel can deliver the new item and collect the old one, which
  makes exchanges for wrong or damaged items much simpler. Re-attempt requests are well supported.
</p>

<h3>M&amp;P</h3>
<p>
  An established network. Parcels waiting for you are marked &quot;hold for advice&quot;. When reconciling, note that
  statements we have processed carried a flat bank transfer fee per payout, and some delivered prepaid parcels appear with no
  cash to collect — match those against your own records.
</p>

<h3>Rocket</h3>
<p>
  An aggregator that books parcels with partner couriers under one account. Convenient for a single integration, but a
  shipper-advice request is logged as a complaint and handled separately, so it will not show on the parcel itself — keep
  the complaint number.
</p>

<h3>RapidXpk</h3>
<p>
  A newer courier with a modern API and signed tracking webhooks. Unusually, RapidXpk confirms orders with the customer
  itself and may cancel a parcel before pickup — your order then needs booking again or cancelling. There is no shipper-advice
  system yet, so failed attempts are handled by phone.
</p>

<h3>DEX (Daraz Express)</h3>
<p>
  Daraz's logistics arm, now open to stores outside the marketplace through Daraz's logistics platform. Linking an account
  uses a one-time code from DEX. Status updates are pushed, and re-attempts or returns are requested through the same system.
</p>

<h2>How to choose</h2>
<ol>
  <li><strong>Start with coverage.</strong> List your top 20 cities by orders and check which couriers serve each one well.</li>
  <li><strong>Test, don't guess.</strong> Send a share of parcels with two or three couriers for a month and compare finished parcels.</li>
  <li><strong>Count the whole cost.</strong> Delivery charge, return charge, fuel surcharge, taxes and payout fees — per <em>delivered</em> parcel.</li>
  <li><strong>Check cash flow.</strong> How often COD is paid out and how easy statements are to reconcile.</li>
  <li><strong>Use more than one.</strong> Most growing stores route each city to the courier that delivers best there —
    see <a href="/guides/choosing-a-courier-by-city">choosing a courier city by city</a>.</li>
</ol>

<h2>How CodesApp helps</h2>
<p>
  CodesApp connects all eight couriers above to one order board: book in bulk, print labels and load sheets, get tracking
  updates in one place, catch parcels waiting for shipper advice, and reconcile every COD statement against your orders.
  <a href="/codesapp">See CodesApp</a>.
</p>
