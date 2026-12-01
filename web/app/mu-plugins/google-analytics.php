<?php
/**
 * Plugin Name: Google Analytics
 * Description: Bindet den Tracking-Code von Google Analytics (GA4) ein. Wer die Website bearbeitet, wird nicht gezählt, Vorschauen auch nicht.
 * Version: 1.0.0
 */

const DEMO_GA_MESS_ID = 'G-3LT23FNS7Y';

add_action('wp_head', function () {
    if (is_preview() || (is_user_logged_in() && current_user_can('edit_posts'))) {
        return;
    }

    $id = DEMO_GA_MESS_ID;
    ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr(rawurlencode($id)); ?>"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', <?php echo wp_json_encode($id); ?>);
</script>
    <?php
}, 20);
