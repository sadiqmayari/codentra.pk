<?php
declare(strict_types=1);

namespace Controllers;

/**
 * /llms.txt — plain-text map of the site for AI assistants and answer
 * engines (llmstxt.org format). Guides are listed from Models\Guide, so a new
 * guide shows up here automatically.
 */
class LlmsController extends \Core\Controller
{
    public function index(): void
    {
        $base = rtrim(SITE_URL, '/');
        $apps = rtrim(\Core\CodesApp::baseUrl(), '/');

        $out  = "# Codentra\n\n";
        $out .= "> Codentra is a web development and automation company in Pakistan. It builds websites and Shopify stores, manages e-commerce operations, automates business workflows, and makes CodesApp — a WhatsApp CRM and order-operations platform for online stores.\n\n";
        $out .= "## Main pages\n";
        $out .= "- [Home]({$base}/): what Codentra does, process and FAQ\n";
        $out .= "- [Services]({$base}/services): web development, Shopify, e-commerce management, business automation\n";
        $out .= "- [CodesApp]({$base}/codesapp): WhatsApp CRM for online stores — shared inbox, order confirmation, couriers, stock, profit\n";
        $out .= "- [About]({$base}/about)\n";
        $out .= "- [Contact]({$base}/contact)\n";
        $out .= "- [Track a parcel](https://track.codentra.pk/): look up a parcel booked through CodesApp by tracking number\n\n";

        $out .= "## Guides\n";
        foreach (\Models\Guide::all() as $g) {
            $out .= "- [{$g['title']}]({$base}/guides/{$g['slug']}): {$g['excerpt']}\n";
        }

        $out .= "\n## Optional\n";
        $out .= "- [Blog]({$base}/blog)\n";
        $out .= "- [CodesApp app and pricing]({$apps}/)\n";
        $out .= "- [Privacy policy]({$base}/privacy)\n";
        $out .= "- [Terms of service]({$base}/terms)\n";

        header('Content-Type: text/plain; charset=utf-8');
        header('Cache-Control: public, max-age=3600');
        echo $out;
        exit;
    }
}
