@php
    $saBaseUrl = rtrim(config('app.url'), '/');
    $saChromeUrl = config('extension.chrome_store_url');

    $saData = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'SoftwareApplication',
        'name' => config('seo.site_name'),
        'description' => config('seo.default_description'),
        'url' => $saBaseUrl.'/',
        'image' => $saBaseUrl.config('seo.default_image'),
        'screenshot' => $saBaseUrl.'/images/product/sidebar-panel.png',
        'applicationCategory' => 'BrowserApplication',
        'operatingSystem' => 'Google Chrome, Microsoft Edge',
        'downloadUrl' => is_string($saChromeUrl) && str_starts_with($saChromeUrl, 'http') ? $saChromeUrl : null,
        'publisher' => ['@id' => $saBaseUrl.'/#organization'],
        'offers' => array_map(fn ($offer) => [
            '@type' => 'Offer',
            'name' => $offer['name'],
            'description' => $offer['description'],
            'price' => isset($offer['plan']) ? (string) \App\Support\PlanPrices::amount($offer['plan']) : $offer['price'],
            'priceCurrency' => config('seo.currency'),
            'url' => $saBaseUrl.'/pricing',
        ], config('seo.offers', [])),
    ]);
@endphp
<script type="application/ld+json">{!! json_encode($saData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
