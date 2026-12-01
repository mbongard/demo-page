<?php
/**
 * Plugin Name: wp-console Statistik
 * Description: Bindet die Besucherzählung mit Matomo ein. Die Einstellung setzt wp-console in der Option «wpc_statistik»: ohne Cookies, mit Cookies, oder mit Cookies und Cookie-Banner. Der Shortcode [wpc_statistik_auswahl] gehört in die Datenschutzerklärung: Dort können Besucher die Zählung ablehnen. Dieses Plugin nimmt keine Befehle an.
 * Version: 1.0.1
 */

/** Die Einstellung, wenn sie vollständig ist. */
function wpc_statistik_einstellung(): ?array
{
    $einstellung = get_option('wpc_statistik');

    if (! is_array($einstellung) || empty($einstellung['url']) || empty($einstellung['site_id'])) {
        return null;
    }

    return [
        'url' => trailingslashit((string) $einstellung['url']),
        'site_id' => (int) $einstellung['site_id'],
        'cookies' => ! empty($einstellung['cookies']),
        'banner' => ! empty($einstellung['cookies']) && ! empty($einstellung['banner']),
    ];
}

/** Wer die Website bearbeitet, wird nicht gezählt. Vorschauen auch nicht. */
function wpc_statistik_zaehlt(): bool
{
    return wpc_statistik_einstellung() !== null && ! is_preview() && ! (is_user_logged_in() && current_user_can('edit_posts'));
}

add_action('wp_head', function () {
    if (! wpc_statistik_zaehlt()) {
        return;
    }

    $einstellung = wpc_statistik_einstellung();
    ?>
<script>
var _paq = window._paq = window._paq || [];
// Wer die Zählung abgelehnt hat, bekommt auch kein Cookie mehr.
if (document.cookie.indexOf('mtm_consent_removed=') !== -1) { _paq.push(['disableCookies']); }
<?php if (! $einstellung['cookies']) { ?>
_paq.push(['disableCookies']);
<?php } elseif ($einstellung['banner']) { ?>
_paq.push(['requireCookieConsent']);
<?php } ?>
_paq.push(['trackPageView']);
_paq.push(['enableLinkTracking']);
(function () {
    var u = <?php echo wp_json_encode($einstellung['url']); ?>;
    _paq.push(['setTrackerUrl', u + 'matomo.php']);
    _paq.push(['setSiteId', <?php echo (int) $einstellung['site_id']; ?>]);
    var d = document, g = d.createElement('script'), s = d.getElementsByTagName('script')[0];
    g.async = true; g.src = u + 'matomo.js'; s.parentNode.insertBefore(g, s);
})();
</script>
    <?php
}, 20);

// Der Cookie-Banner: nur in der Einstellung «mit Cookies und Cookie-Banner». Bis zur
// Zustimmung zählt Matomo ohne Cookies.
add_action('wp_footer', function () {
    $einstellung = wpc_statistik_einstellung();

    if (! wpc_statistik_zaehlt() || ! $einstellung['banner']) {
        return;
    }
    ?>
<div id="wpc-statistik-banner" role="dialog" aria-label="Cookies für die Statistik" hidden
     style="position:fixed;left:16px;right:16px;bottom:16px;z-index:99999;max-width:560px;margin:0 auto;padding:16px 18px;background:#fff;color:#0f172a;border:1px solid #cbd5e1;border-radius:10px;box-shadow:0 8px 30px rgba(15,23,42,.18);font:15px/1.45 system-ui,sans-serif">
    <p style="margin:0 0 12px">Wir zählen die Besuche auf dieser Website mit Matomo. Dürfen wir dafür ein Cookie setzen? Die Daten bleiben bei uns und gehen an niemanden weiter.</p>
    <button type="button" data-wpc-statistik="ja" style="margin:0 8px 0 0;padding:8px 16px;border:0;border-radius:6px;background:#0f172a;color:#fff;font:inherit;cursor:pointer">Einverstanden</button>
    <button type="button" data-wpc-statistik="nein" style="padding:8px 16px;border:1px solid #94a3b8;border-radius:6px;background:#fff;color:#0f172a;font:inherit;cursor:pointer">Ablehnen</button>
</div>
<script>
(function () {
    var banner = document.getElementById('wpc-statistik-banner');
    var merken = function (wert) { try { localStorage.setItem('wpc_statistik', wert); } catch (e) {} };
    var gemerkt = function () { try { return localStorage.getItem('wpc_statistik'); } catch (e) { return null; } };

    window.wpcStatistikBanner = function () { banner.hidden = false; };

    banner.addEventListener('click', function (ereignis) {
        var wahl = ereignis.target.getAttribute('data-wpc-statistik');
        if (! wahl) { return; }
        _paq.push([wahl === 'ja' ? 'rememberCookieConsentGiven' : 'forgetCookieConsentGiven']);
        merken(wahl);
        banner.hidden = true;
    });

    if (! gemerkt()) { banner.hidden = false; }
})();
</script>
    <?php
}, 20);

// [wpc_statistik_auswahl] für die Datenschutzerklärung: die Zählung ablehnen oder wieder zulassen.
add_shortcode('wpc_statistik_auswahl', function () {
    $einstellung = wpc_statistik_einstellung();

    if ($einstellung === null) {
        return '';
    }

    $id = wp_unique_id('wpc-statistik-auswahl-');

    ob_start();
    ?>
<p class="wpc-statistik-auswahl">
    <label><input type="checkbox" id="<?php echo esc_attr($id); ?>" checked> Meine Besuche auf dieser Website dürfen gezählt werden.</label>
    <?php if ($einstellung['banner']) { ?>
    <br><button type="button" onclick="window.wpcStatistikBanner && window.wpcStatistikBanner()">Auswahl zu den Cookies ändern</button>
    <?php } ?>
</p>
<script>
(function () {
    var feld = document.getElementById(<?php echo wp_json_encode($id); ?>);
    var _paq = window._paq = window._paq || [];
    _paq.push([function () { feld.checked = ! this.isUserOptedOut(); }]);
    feld.addEventListener('change', function () { _paq.push([feld.checked ? 'forgetUserOptOut' : 'optUserOut']); });
})();
</script>
    <?php

    return (string) ob_get_clean();
});
