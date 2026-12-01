<?php
/**
 * lgll Analytics (analytics.lgll.dev, cookielos, ohne IP-Speicherung). Gezählt
 * wird nur auf der echten Domain — lokale Umgebungen und die Staging-Adresse
 * bleiben außen vor — und nicht für angemeldete Redakteure, damit deren eigene
 * Aufrufe die Statistik nicht verfälschen. Administratoren bekommen zusätzlich
 * den Opt-out-Schalter (localStorage "lgll-analytics-ignore") gesetzt, damit
 * ihr Browser auch nach dem Abmelden nicht mitgezählt wird. Eigene Events:
 * assets/js/analytics-events.js.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Die Website wird in analytics.lgll.dev über ihre Domain erkannt (kein data-site nötig).
define( 'ELFZWO_ANALYTICS_HOSTS', array( 'feuerwehr-greifenberg.info', 'www.feuerwehr-greifenberg.info' ) );

function elfzwo_analytics_enabled() {
	return in_array( wp_parse_url( home_url(), PHP_URL_HOST ), ELFZWO_ANALYTICS_HOSTS, true )
		&& ! is_admin() && ! is_user_logged_in() && ! is_customize_preview() && ! is_preview();
}

function elfzwo_enqueue_analytics() {
	if ( ! elfzwo_analytics_enabled() ) {
		return;
	}
	wp_enqueue_script( 'elfzwo-analytics', 'https://analytics.lgll.dev/script.js', array(), null, array( 'in_footer' => false, 'strategy' => 'defer' ) );
	wp_enqueue_script( 'elfzwo-analytics-events', get_template_directory_uri() . '/assets/js/analytics-events.js', array(), filemtime( get_template_directory() . '/assets/js/analytics-events.js' ), false );
}
add_action( 'wp_enqueue_scripts', 'elfzwo_enqueue_analytics' );

/** Merkt Admin-Browser dauerhaft als "nicht zählen" vor (gilt auch abgemeldet). */
function elfzwo_analytics_admin_optout() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	echo "<script>try{localStorage.setItem('lgll-analytics-ignore','1')}catch(e){}</script>\n";
}
add_action( 'wp_head', 'elfzwo_analytics_admin_optout', 1 );
add_action( 'admin_head', 'elfzwo_analytics_admin_optout' );
