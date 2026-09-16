{{--
  Store install badges. Update URLs via CHROME_STORE_URL / EDGE_STORE_URL in .env
--}}
@php
    $chromeStoreUrl = config('extension.chrome_store_url', '#');
    $edgeStoreUrl = config('extension.edge_store_url', '#');
    $showEdge = $showEdge ?? config('extension.show_edge_store', false);
    $underVerification = config('extension.under_verification', false);
    $size = $size ?? 'md'; // md | lg
    $isLg = $size === 'lg';
    $uid = 'sb' . substr(md5(uniqid((string) mt_rand(), true)), 0, 8);

    $badgeClass = $isLg
        ? 'h-[52px] min-w-[180px] px-3.5 gap-3'
        : 'h-[44px] min-w-[160px] px-3 gap-2.5';
    $iconClass = $isLg ? 'h-8 w-8' : 'h-7 w-7';
    $labelClass = $isLg ? 'text-[9px]' : 'text-[8px]';
    $titleClass = $isLg ? 'text-[15px]' : 'text-[13px]';
@endphp

<a href="{{ $underVerification ? '#' : $chromeStoreUrl }}"
   @if($underVerification)
       data-verification-modal-open
       role="button"
       onclick="event.preventDefault()"
   @elseif($chromeStoreUrl !== '#')
       target="_blank" rel="noopener"
   @endif
   class="store-badge inline-flex items-center {{ $badgeClass }} rounded-[10px] text-white no-underline shadow-md transition-all duration-200 hover:shadow-lg hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
   style="background-color:#000; border:1px solid rgba(255,255,255,.18); color:#fff;"
   aria-label="Available in the Chrome Web Store">
    <svg class="{{ $iconClass }} shrink-0" viewBox="0 0 48 48" aria-hidden="true">
        <circle cx="24" cy="24" r="21" fill="#fff"/>
        <path fill="#EA4335" d="M24 3a21 21 0 0 1 18.19 10.5H27.8A8.8 8.8 0 0 0 24 12.2V3z"/>
        <path fill="#FBBC05" d="M42.19 13.5A21 21 0 0 1 34.5 40.1l-6.35-11A8.8 8.8 0 0 0 31.8 24h10.39z"/>
        <path fill="#34A853" d="M34.5 40.1A21 21 0 0 1 5.81 35.5l11-6.35A8.8 8.8 0 0 0 28.15 29.1L34.5 40.1z"/>
        <path fill="#4285F4" d="M5.81 35.5A21 21 0 0 1 24 3v9.2a8.8 8.8 0 0 0-6.02 14.95L5.81 35.5z"/>
        <circle cx="24" cy="24" r="8.8" fill="#fff"/>
        <circle cx="24" cy="24" r="6.2" fill="#4285F4"/>
    </svg>
    <span class="flex flex-col justify-center leading-none text-left">
        <span class="{{ $labelClass }} uppercase tracking-[0.06em]" style="color:rgba(255,255,255,.78)">Available in the</span>
        <span class="{{ $titleClass }} font-semibold tracking-tight mt-1" style="color:#fff">Chrome Web Store</span>
    </span>
</a>

@if($showEdge)
<a href="{{ $underVerification ? '#' : $edgeStoreUrl }}"
   @if($underVerification)
       data-verification-modal-open
       role="button"
       onclick="event.preventDefault()"
   @elseif($edgeStoreUrl !== '#')
       target="_blank" rel="noopener"
   @endif
   class="store-badge inline-flex items-center {{ $badgeClass }} rounded-[10px] text-white no-underline shadow-md transition-all duration-200 hover:shadow-lg hover:brightness-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
   style="background-color:#000; border:1px solid rgba(255,255,255,.18); color:#fff;"
   aria-label="Get it from Edge Add-ons">
    <svg class="{{ $iconClass }} shrink-0" viewBox="0 0 48 48" aria-hidden="true">
        <defs>
            <linearGradient id="{{ $uid }}-a" x1="10%" y1="0%" x2="90%" y2="100%">
                <stop offset="0%" stop-color="#0C59A4"/>
                <stop offset="55%" stop-color="#1B9DE2"/>
                <stop offset="100%" stop-color="#5CC3F5"/>
            </linearGradient>
            <linearGradient id="{{ $uid }}-b" x1="0%" y1="100%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#0B5CAB"/>
                <stop offset="100%" stop-color="#2BB8F0"/>
            </linearGradient>
        </defs>
        <path fill="url(#{{ $uid }}-a)" d="M24 5C13.5 5 5 13.5 5 24c0 5.7 2.3 10.9 6 14.6C8.9 35.3 8 31.8 8 28c0-9.1 7.3-15.8 18-15.8 5.1 0 9.3 1.7 12.2 4.5C35.4 10.8 30.2 5 24 5z"/>
        <path fill="url(#{{ $uid }}-b)" d="M26 12.2C15.3 12.2 8 18.9 8 28c0 3.8.9 7.3 2.9 10.3C14.8 41.7 19.2 44 24 44c8.7 0 16.1-5.5 18.9-13.3H25.5c-5 0-8.5-2.7-8.5-7s3.7-7.2 7.9-7.2H44c-2.7-6.5-9.4-10.6-18-10.6z"/>
        <path fill="#36C752" d="M24.9 24.1c-4.2 0-7.9 2.9-7.9 7.2 0 4.3 3.5 7 8.5 7H41.5C38.7 43.1 31.8 48 24 48 12.4 48 3 38.6 3 27c0-1.4.1-2.7.4-4 3.4 6.2 11 10.4 20.5 10.4 5 0 8.5-2.7 8.5-7 0-4.3-4-6.3-7.5-6.3z"/>
    </svg>
    <span class="flex flex-col justify-center leading-none text-left">
        <span class="{{ $labelClass }} uppercase tracking-[0.06em]" style="color:rgba(255,255,255,.78)">Get it from</span>
        <span class="{{ $titleClass }} font-semibold tracking-tight mt-1" style="color:#fff">Edge Add-ons</span>
    </span>
</a>
@endif
