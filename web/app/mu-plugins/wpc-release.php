<?php
/**
 * Plugin Name: wp-console Release
 * Description: Meldet in einem Antwort-Kopf eine Kennung des laufenden Release. Daran erkennt wp-console nach dem Ausrollen, ob die Website das neue Release ausliefert. Dieses Plugin nimmt keine Befehle an.
 * Version: 1.0.0
 */

// Die Kennung ist ein Hash des Verzeichnisnamens releases/<zeit>_<commit>. Der Name selbst bleibt innen.
if (PHP_SAPI !== 'cli' && ! headers_sent()) {
    header('X-WPC-Release: '.substr(hash('sha256', basename(dirname(__DIR__, 3))), 0, 16));
}
