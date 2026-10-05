<!-- Reddit Pixel -->
<script>
SoftTrack.onConsent(function () {
    var pixelId = @json($pixelId);
    !function(w,d){if(!w.rdt){var p=w.rdt=function(){p.sendEvent?p.sendEvent.apply(p,arguments):p.callQueue.push(arguments)};p.callQueue=[];var t=d.createElement("script");t.src="https://www.redditstatic.com/ads/pixel.js?pixel_id="+encodeURIComponent(pixelId),t.async=!0;var s=d.getElementsByTagName("script")[0];s.parentNode.insertBefore(t,s)}}(window,document);
    rdt('init', pixelId, { optOut: false, useDecimalCurrencyValues: true });
    rdt('track', 'PageVisit');

    var events = {
        purchase: 'Purchase',
        lead: 'Lead',
        sign_up: 'SignUp',
        page_view: 'PageVisit',
        view_content: 'ViewContent',
        add_to_cart: 'AddToCart'
    };

    SoftTrack.register('reddit', {
        track: function (type, p) {
            var name = events[type];
            if (!name) return;

            var data = {};
            if (p.eventId) data.conversionId = String(p.eventId);
            if (p.value != null) data.value = Number(p.value);
            if (p.currency) data.currency = String(p.currency);
            if (p.itemCount != null) data.itemCount = Number(p.itemCount);

            rdt('track', name, data);
        }
    });
});
</script>
