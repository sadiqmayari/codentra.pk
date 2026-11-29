<?php
declare(strict_types=1);

namespace Controllers;

/** /codesapp — the product page for CodesApp (pricing pulled live from the app). */
class CodesAppController extends \Core\Controller
{
    public function index(): void
    {
        $this->seo->set([
            'title'       => 'CodesApp — WhatsApp CRM for online stores | Codentra',
            'description' => 'CodesApp joins WhatsApp, Messenger and Instagram chats with your Shopify orders, couriers, stock and ads. Built by Codentra.',
            'canonical'   => SITE_URL . '/codesapp',
        ])
        ->addJsonLd(\Seo::organizationSchema())
        ->addJsonLd(\Seo::breadcrumbSchema([
            ['Home', '/'],
            ['CodesApp', '/codesapp'],
        ]));

        $plans    = \Core\CodesApp::pricing();
        $appUrl   = \Core\CodesApp::baseUrl();
        $features = [
            ['title' => 'Shared inbox',        'desc' => 'WhatsApp, Messenger and Instagram in one list — assignment, pins, notes, quick replies, voice notes.'],
            ['title' => 'AI agent',            'desc' => 'Answers from your products and policies, builds the cart, and hands over to a person when it should.'],
            ['title' => 'Order confirmation',  'desc' => 'Customers confirm by WhatsApp and the reply tags the Shopify order. Agents create orders from the chat.'],
            ['title' => 'Couriers',            'desc' => 'TCS, Leopards, M&P, PostEx, Trax, Rocket and RapidXpk: booking, labels, loadsheets, tracking, returns, COD statements.'],
            ['title' => 'Inventory',           'desc' => 'One stock count across your stores, purchase orders, stock counts and a scan-to-pack station.'],
            ['title' => 'Growth',              'desc' => 'Meta, Google and TikTok ad spend set against delivered sales, by campaign and creative.'],
        ];

        $this->render('codesapp', compact('plans', 'appUrl', 'features'));
    }
}
