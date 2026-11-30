<?php
/**
 * Plugin Name: wp-console Login
 * Description: Meldet das Wartungskonto mit einem Einmal-Token an. Das Token hinterlegt wp-console über SSH, es gilt 60 Sekunden und genau einmal. Dieses Plugin nimmt keine Befehle an.
 * Version: 1.0.0
 */

add_action('init', function () {
    if (! isset($_GET['wpc_login']) || ! is_string($_GET['wpc_login'])) {
        return;
    }

    $token = $_GET['wpc_login'];

    // Jeder Versuch verbraucht das hinterlegte Token, auch ein falscher.
    $entry = get_transient('wpc_login');
    delete_transient('wpc_login');

    nocache_headers();
    header('Referrer-Policy: no-referrer');

    $valid = is_array($entry)
        && isset($entry['hash'], $entry['user'], $entry['expires'])
        && is_string($entry['hash'])
        && (int) $entry['expires'] >= time()
        && hash_equals($entry['hash'], hash('sha256', $token));

    $user = $valid ? get_user_by('login', (string) $entry['user']) : false;

    if (! $user) {
        wp_die('Der Anmeldelink ist ungültig oder abgelaufen.', 'Anmeldung', ['response' => 403]);
    }

    wp_set_current_user($user->ID);
    wp_set_auth_cookie($user->ID, false);
    wp_safe_redirect(admin_url());
    exit;
}, 1);
