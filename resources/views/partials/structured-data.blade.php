@php
    $sdBaseUrl = $seo->baseUrl();
    $sdStoreUrls = array_values(array_filter(
        [config('extension.chrome_store_url'), config('extension.edge_store_url')],
        fn ($url) => is_string($url) && str_starts_with($url, 'http')
    ));

    $sdGraph = [
        array_filter([
            '@type' => 'Organization',
            '@id' => $sdBaseUrl.'/#organization',
            'name' => config('seo.publisher'),
            'url' => $sdBaseUrl.'/',
            'logo' => $seo->logo() ?: null,
            'email' => config('contact.email'),
            'sameAs' => $sdStoreUrls ?: null,
        ]),
        [
            '@type' => 'WebSite',
            '@id' => $sdBaseUrl.'/#website',
            'url' => $sdBaseUrl.'/',
            'name' => config('seo.site_name'),
            'inLanguage' => $seo->language(),
            'publisher' => ['@id' => $sdBaseUrl.'/#organization'],
        ],
    ];

    $sdBreadcrumb = html_entity_decode(trim($__env->yieldContent('breadcrumb')), ENT_QUOTES | ENT_HTML5);
    if ($sdBreadcrumb !== '') {
        $sdGraph[] = [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $sdBaseUrl.'/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $sdBreadcrumb, 'item' => $seo->canonical()],
            ],
        ];
    }

    $sdData = ['@context' => 'https://schema.org', '@graph' => $sdGraph];
@endphp
<script type="application/ld+json">{!! json_encode($sdData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@stack('structured-data')
