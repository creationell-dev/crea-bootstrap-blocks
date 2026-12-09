<?php
/**
 * Uninstall routine for CreaBootstrapBlocks.
 *
 * Läuft ohne geladenes Plugin: Jeder Name steht hier ausgeschrieben statt aus
 * einer Konstante zu kommen, und keine Funktion des Plugins wird aufgerufen.
 *
 * @package Creationell\BootstrapBlocks
 */

declare(strict_types=1);

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

/**
 * Removes the plugin's data from the site that is currently switched to.
 *
 * Das Plugin besitzt genau eine Option. Blockinhalte, Attribute und das
 * generierte CSS stehen im `post_content` und gehören dem Inhalt, nicht dem
 * Plugin — sie werden hier NICHT angefasst. Eine Deinstallation, die Seiten
 * inhaltlich verändert, wäre Datenverlust, und die Migration zurück auf
 * `areoi/*` ist Sache der WP-CLI mit einem Menschen davor.
 */
function crea_bootstrap_blocks_uninstall_site(): void {
    delete_option( 'crea_bootstrap_blocks_settings' );
}

/*
 * Optionen sind Site-Daten. Ohne den Rundgang bliebe die Option auf jeder Site
 * außer der gerade aktuellen stehen — beim Löschen des Plugin-Ordners über FTP
 * oder beim Deinstallieren aus dem Netzwerk-Backend heraus ist das die
 * Hauptsite, und alle anderen behielten ihre Zeile.
 */
if ( is_multisite() ) {
    $crea_bootstrap_blocks_batch  = 100;
    $crea_bootstrap_blocks_offset = 0;

    do {
        $crea_bootstrap_blocks_site_ids = get_sites(
            [
                'fields'  => 'ids',
                'number'  => $crea_bootstrap_blocks_batch,
                'offset'  => $crea_bootstrap_blocks_offset,
                'orderby' => 'id',
            ]
        );

        foreach ( $crea_bootstrap_blocks_site_ids as $crea_bootstrap_blocks_site_id ) {
            switch_to_blog( (int) $crea_bootstrap_blocks_site_id );
            crea_bootstrap_blocks_uninstall_site();
            restore_current_blog();
        }

        $crea_bootstrap_blocks_offset += $crea_bootstrap_blocks_batch;
    } while ( count( $crea_bootstrap_blocks_site_ids ) === $crea_bootstrap_blocks_batch );
} else {
    crea_bootstrap_blocks_uninstall_site();
}

/*
 * Der Self-Hosted-Updater haelt je Plugin drei Site-Transients: das gecachte
 * Manifest, die Fehlermarke eines gescheiterten Abrufs und die Abrufsperre.
 * Site-Transients gehoeren dem ganzen Netzwerk (auf Multisite `wp_sitemeta`),
 * sie werden deshalb EINMAL geloescht und nicht im Rundgang oben.
 *
 * Der Updater 2.0.0 (Creationell-Familie) bildet den Schluessel als
 * `creationell_git_update_` plus md5 des Plugin-SLUGS — das ist der Name der
 * Hauptdatei; auch eine Kopie in einem umbenannten Ordner cacht unter ihrem
 * Slug. Bis 1.0.5 hiess er `crea_bootstrap_blocks_git_update_` plus md5 des
 * ORDNERnamens; diese Eintraege koennen von vor dem Update noch dastehen und
 * gehen mit. Beide folgen `includes/class-plugin-updater.php`.
 *
 * Keiner wird allein aus WP_UNINSTALL_PLUGIN abgeleitet: Der Kern definiert
 * die Konstante in uninstall_plugin() fuer jedes Plugin, das er entfernt;
 * werden mehrere Plugins in einem Request deinstalliert (`wp plugin uninstall
 * a b`, die Sammelaktion ohne JavaScript), nennt sie weiter das ERSTE. Der
 * Slug ist der eigene; der Ordner kommt aus der Konstante nur, wenn sie die
 * eigene Hauptdatei nennt (dort steht der Ordner so, wie WordPress ihn sieht,
 * auch durch einen Symlink), sonst aus dem Verzeichnis dieser Datei.
 */
$crea_bootstrap_blocks_folder = basename( (string) WP_UNINSTALL_PLUGIN, '.php' ) === 'crea-bootstrap-blocks'
    ? dirname( (string) WP_UNINSTALL_PLUGIN )
    : basename( __DIR__ );

$crea_bootstrap_blocks_update_keys = [
    'creationell_git_update_' . md5( 'crea-bootstrap-blocks' ),
    'crea_bootstrap_blocks_git_update_' . md5( $crea_bootstrap_blocks_folder ),
];
foreach ( $crea_bootstrap_blocks_update_keys as $crea_bootstrap_blocks_update_key ) {
    delete_site_transient( $crea_bootstrap_blocks_update_key );
    delete_site_transient( $crea_bootstrap_blocks_update_key . '_fail' );
    delete_site_transient( $crea_bootstrap_blocks_update_key . '_lock' );
}

/*
 * Die Host-Sperre (`creationell_git_update_host_fail`, hoechstens 15 Minuten)
 * teilen sich alle Creationell-Plugins: Sie haelt weitere Manifest-Abrufe an,
 * nachdem der Manifest-Host versagt oder langsam geantwortet hat. Sie wird nur
 * geloescht, wenn kein anderes Creationell-Plugin installiert ist. Solange
 * eines da ist, arbeitet sie fuer dessen Updater weiter (der die ganze Familie
 * bedienen kann): Sie zu loeschen kostete die uebrigen Plugins einen weiteren
 * blockierenden Abruf gegen einen Host, von dem bekannt ist, dass er
 * versagt. Stehen gelassen laeuft sie binnen 15 Minuten von selbst ab. Ein
 * Plugin zaehlt ueber seine Plugin-URI zur Familie — dieselbe Identitaet, die
 * der Updater benutzt. Laesst sich die Plugin-Liste nicht lesen, bleibt die
 * Sperre aus demselben Grund stehen. Dieses Plugin selbst erkennt die Schleife
 * am oben bestimmten Ordner, nicht an WP_UNINSTALL_PLUGIN (siehe dort).
 */
if ( ! function_exists( 'get_plugins' ) && is_readable( ABSPATH . 'wp-admin/includes/plugin.php' ) ) {
    require_once ABSPATH . 'wp-admin/includes/plugin.php';
}
$crea_bootstrap_blocks_family_left = true;
if ( function_exists( 'get_plugins' ) ) {
    $crea_bootstrap_blocks_family_left = false;
    foreach ( get_plugins() as $crea_bootstrap_blocks_plugin_file => $crea_bootstrap_blocks_plugin_data ) {
        if ( $crea_bootstrap_blocks_folder . '/crea-bootstrap-blocks.php' === $crea_bootstrap_blocks_plugin_file || ! is_array( $crea_bootstrap_blocks_plugin_data ) ) {
            continue;
        }
        $crea_bootstrap_blocks_plugin_uri = $crea_bootstrap_blocks_plugin_data['PluginURI'] ?? '';
        if ( is_string( $crea_bootstrap_blocks_plugin_uri ) && str_starts_with( $crea_bootstrap_blocks_plugin_uri, 'https://github.com/creationell-dev/' ) ) {
            $crea_bootstrap_blocks_family_left = true;
            break;
        }
    }
}
if ( ! $crea_bootstrap_blocks_family_left ) {
    delete_site_transient( 'creationell_git_update_host_fail' );
}
