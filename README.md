# Bedrock-Vorlage für Kundenwebsites

Grundlage jeder Kundenwebsite: WordPress mit [Bedrock](https://roots.io/bedrock/) und Composer.
Das Test-WordPress von wp-console wird aus dieser Vorlage gebaut.

Abweichungen von Bedrock:

- Fehler erscheinen nie im Browser (`WP_DEBUG_DISPLAY` aus, `display_errors` aus), auch wenn das Hosting sie anzeigen würde.
- Ist `WP_DEBUG_LOG` in der `.env` gesetzt, schreibt WordPress Fehler in diese Datei (`shared/logs/debug.log`).
- Standard für `WP_ENV` ist `production`.

Aufbau auf dem Hosting: siehe `docs/bauplan.md`, Abschnitt «Aufbau eines Kundenhostings».
