@php
    $adTrackers = app(\App\Analytics\AnalyticsManager::class)->clientTrackers();
@endphp
@if ($adTrackers !== [])
<script>
(function (w, d) {
    if (w.SoftTrack) return;

    var consentRequired = @json((bool) config('analytics.consent.required', false));
    var consentCookie = @json((string) config('analytics.consent.cookie', 'st_consent'));
    var adapters = {};
    var history = [];
    var seen = {};
    var consentCallbacks = [];

    function hasConsent() {
        if (!consentRequired || w.SoftTrackConsent === true) return true;
        return ('; ' + d.cookie).indexOf('; ' + consentCookie + '=1') !== -1;
    }

    function send(adapter, type, payload) {
        try { adapter.track(type, payload); } catch (e) {}
    }

    w.SoftTrack = {
        hasConsent: hasConsent,

        // Pixels load only after consent (immediately when consent is not required).
        onConsent: function (callback) {
            if (hasConsent()) { callback(); } else { consentCallbacks.push(callback); }
        },

        grantConsent: function () {
            d.cookie = consentCookie + '=1; path=/; max-age=31536000; SameSite=Lax';
            w.SoftTrackConsent = true;
            consentCallbacks.splice(0).forEach(function (cb) { cb(); });
        },

        // Adapters registered late still receive events tracked earlier.
        register: function (name, adapter) {
            adapters[name] = adapter;
            history.forEach(function (e) { send(adapter, e[0], e[1]); });
        },

        // Uniform payload: { eventId, value, currency, itemCount, ... }.
        // eventId must match the server-side event for deduplication.
        track: function (type, payload) {
            payload = payload || {};
            if (payload.eventId) {
                var key = type + ':' + payload.eventId;
                if (seen[key]) return;
                seen[key] = true;
            }
            history.push([type, payload]);
            Object.keys(adapters).forEach(function (name) { send(adapters[name], type, payload); });
        }
    };
})(window, document);
</script>
@foreach ($adTrackers as $adTracker)
@include($adTracker->clientView(), $adTracker->clientConfig())
@endforeach
@endif
