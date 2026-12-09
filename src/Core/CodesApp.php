<?php
declare(strict_types=1);

namespace Core;

/**
 * Bridge to the CodesApp product (apps.codentra.pk). Two jobs, both server-to-server
 * and both best-effort (never break a page or a lead):
 *
 *  - pricing():  live plans from GET {CODESAPP_URL}/api/public/pricing, file-cached
 *                10 minutes, so the /codesapp page shows exactly what the app bills.
 *  - pushLead(): copy a contact-form lead into Codentra's own CodesApp workspace via
 *                POST {CODESAPP_URL}/api/public/leads, signed with CODESAPP_LEADS_SECRET:
 *                  X-Codentra-Timestamp: <unix seconds>
 *                  X-Codentra-Signature: hex HMAC-SHA256(secret, "<timestamp>.<raw body>")
 *                No secret configured = push skipped (the lead is still saved here).
 */
final class CodesApp
{
    private const PRICING_TTL = 600;

    public static function baseUrl(): string
    {
        return rtrim($_ENV['CODESAPP_URL'] ?? 'https://apps.codentra.pk', '/');
    }

    /** Agency partner program application page. */
    public static function partnerUrl(string $medium = 'site'): string
    {
        return self::baseUrl() . '/partner/apply?' . http_build_query(['utm_source' => 'codentra.pk', 'utm_medium' => $medium]);
    }

    /** Signup link that carries the chosen plan + where the visitor came from. */
    public static function registerUrl(?int $planId = null, string $medium = 'site'): string
    {
        $q = ['utm_source' => 'codentra.pk', 'utm_medium' => $medium];
        if ($planId) $q = ['plan' => $planId] + $q;
        return self::baseUrl() . '/register?' . http_build_query($q);
    }

    /** @return array<int, array<string, mixed>>|null  null = couldn't load (show a contact fallback) */
    public static function pricing(): ?array
    {
        $file = ROOT_PATH . '/cache/codesapp-pricing.json';
        if (is_file($file) && (time() - (int) @filemtime($file)) < self::PRICING_TTL) {
            $cached = json_decode((string) @file_get_contents($file), true);
            if (is_array($cached)) return $cached;
        }
        $res = self::request('GET', '/api/public/pricing', null, 4);
        $plans = is_array($res) && isset($res['data']) && is_array($res['data']) ? $res['data'] : null;
        if ($plans !== null) {
            @file_put_contents($file, json_encode($plans, JSON_UNESCAPED_UNICODE), LOCK_EX);
            return $plans;
        }
        // Stale cache beats nothing.
        if (is_file($file)) {
            $stale = json_decode((string) @file_get_contents($file), true);
            if (is_array($stale)) return $stale;
        }
        return null;
    }

    /** Never throws. Returns true when CodesApp accepted the lead. */
    public static function pushLead(int $leadId, array $input): bool
    {
        $secret = $_ENV['CODESAPP_LEADS_SECRET'] ?? '';
        if ($secret === '') return false;
        try {
            $body = json_encode([
                'name'     => $input['name'] ?? '',
                'email'    => $input['email'] ?? '',
                'phone'    => $input['phone'] ?? '',
                'company'  => $input['company'] ?? '',
                'interest' => self::interestLabel((string) ($input['service'] ?? '')),
                'message'  => $input['message'] ?? '',
                'page'     => (string) ($input['source'] ?? 'contact-page') . ' #' . $leadId,
            ], JSON_UNESCAPED_UNICODE);
            $ts  = (string) time();
            $sig = hash_hmac('sha256', $ts . '.' . $body, $secret);
            $res = self::request('POST', '/api/public/leads', $body, 4, [
                'X-Codentra-Timestamp: ' . $ts,
                'X-Codentra-Signature: ' . $sig,
            ]);
            $ok = is_array($res) && !empty($res['data']['ok']);
            error_log('[LEAD] codesapp-push id=' . $leadId . ' ok=' . ($ok ? '1' : '0'));
            return $ok;
        } catch (\Throwable $e) {
            error_log('[LEAD] codesapp-push-failed id=' . $leadId . ' msg=' . $e->getMessage());
            return false;
        }
    }

    public static function interestLabel(string $service): string
    {
        return [
            'codesapp'       => 'WhatsApp CRM (CodesApp)',
            'web-dev'        => 'Web development',
            'shopify'        => 'Shopify',
            'ecommerce-mgmt' => 'E-commerce management',
            'automation'     => 'Business automation',
        ][$service] ?? 'Other';
    }

    /** "Rs 14,999" — mirrors the app's formatMoney. */
    public static function money(float|int|string $amount, ?string $currency): string
    {
        $symbols = ['PKR' => 'Rs', 'USD' => '$', 'GBP' => '£', 'EUR' => '€', 'INR' => '₹', 'BDT' => 'Tk'];
        $c   = strtoupper($currency ?: 'PKR');
        $sym = $symbols[$c] ?? $c;
        $n   = (float) $amount;
        $txt = abs($n - round($n)) < 0.005 ? number_format($n) : number_format($n, 2);
        return mb_strlen($sym) === 1 ? $sym . $txt : $sym . ' ' . $txt;
    }

    private static function request(string $method, string $path, ?string $body, int $timeout, array $headers = []): ?array
    {
        if (!function_exists('curl_init')) return null;
        $ch = curl_init(self::baseUrl() . $path);
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_HTTPHEADER     => array_merge(['Accept: application/json', 'Content-Type: application/json'], $headers),
            CURLOPT_USERAGENT      => 'codentra.pk/1.0',
        ]);
        if ($body !== null) curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        $raw  = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        if (!is_string($raw) || $code < 200 || $code >= 300) {
            error_log('[CODESAPP] ' . $method . ' ' . $path . ' failed http=' . $code);
            return null;
        }
        $json = json_decode($raw, true);
        return is_array($json) ? $json : null;
    }
}
