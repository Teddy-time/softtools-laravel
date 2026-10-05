<?php

namespace App\Analytics\Enums;

/**
 * Platform-neutral conversion event names. Values are shared with the
 * frontend SoftTrack helper (SoftTrack.track('purchase', ...)).
 */
enum EventType: string
{
    case Purchase = 'purchase';
    case Lead = 'lead';
    case SignUp = 'sign_up';
    case PageView = 'page_view';
    case ViewContent = 'view_content';
    case AddToCart = 'add_to_cart';
}
