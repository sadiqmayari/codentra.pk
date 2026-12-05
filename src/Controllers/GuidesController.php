<?php
declare(strict_types=1);

namespace Controllers;

class GuidesController extends \Core\Controller
{
    public function index(): void
    {
        $this->seo->set([
            'title'       => 'Guides — parcel tracking, COD and WhatsApp commerce | Codentra',
            'description' => 'Practical guides for online sellers and shoppers in Pakistan: tracking parcels, reducing COD returns, confirming orders on WhatsApp and choosing couriers.',
            'canonical'   => SITE_URL . '/guides',
        ])->addJsonLd(\Seo::breadcrumbSchema([
            ['Home', '/'],
            ['Guides', '/guides'],
        ]));

        $this->render('guides/index', ['guides' => \Models\Guide::all()]);
    }

    public function single(string $slug): void
    {
        $guide = \Models\Guide::find($slug);
        $body  = $guide ? \Models\Guide::bodyPath($guide['slug']) : null;
        if (!$guide || !is_file($body)) {
            $this->abort(404);
        }

        $url = SITE_URL . '/guides/' . $guide['slug'];
        $this->seo->set([
            'title'       => $guide['title'] . ' | Codentra',
            'description' => $guide['excerpt'],
            'canonical'   => $url,
            'ogType'      => 'article',
        ])
        ->addJsonLd([
            '@context'         => 'https://schema.org',
            '@type'            => 'Article',
            'headline'         => $guide['title'],
            'description'      => $guide['excerpt'],
            'datePublished'    => date('c', strtotime($guide['date'])),
            'dateModified'     => date('c', strtotime($guide['date'])),
            'author'           => ['@type' => 'Organization', 'name' => 'Codentra'],
            'publisher'        => \Seo::organizationSchema(),
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $url],
        ])
        ->addJsonLd(\Seo::breadcrumbSchema([
            ['Home', '/'],
            ['Guides', '/guides'],
            [$guide['title'], '/guides/' . $guide['slug']],
        ]));

        $related = array_values(array_filter(
            \Models\Guide::all(),
            fn($g) => $g['slug'] !== $guide['slug']
        ));

        $this->render('guides/single', [
            'guide'   => $guide,
            'body'    => $body,
            'related' => array_slice($related, 0, 3),
        ]);
    }
}
