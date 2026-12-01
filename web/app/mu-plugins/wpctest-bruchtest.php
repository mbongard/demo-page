<?php
/**
 * Plugin Name: wpctest Bruchtest
 * Description: Nur für die Nachtprüfung von wp-console. Lässt die Website mit Status 500 antworten, sobald Hello Dolly 1.7 oder neuer installiert ist. So lässt sich prüfen, ob ein Update-Lauf ein kaputtes Update erkennt und zurücksetzt. Wird nach dem Test wieder entfernt.
 */
add_action('plugins_loaded', function () {
    if ((defined('WP_CLI') && WP_CLI) || is_admin()) {
        return;
    }
    $file = WP_PLUGIN_DIR.'/hello-dolly/hello.php';
    if (! is_readable($file)) {
        return;
    }
    $data = get_file_data($file, ['version' => 'Version']);
    if (version_compare($data['version'], '1.7', '>=')) {
        wp_die('Bruchtest: Hello Dolly '.esc_html($data['version']), 'Bruchtest', ['response' => 500]);
    }
});
