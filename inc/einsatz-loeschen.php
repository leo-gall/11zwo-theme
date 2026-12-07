<?php
/**
 * Backend-Liste der Einsätze: alle Einsätze eines Zeitraums (nach Einsatzdatum)
 * auf einmal in den Papierkorb verschieben. Gelöschte Einsätze lassen sich
 * dort wiederherstellen; die Nummerierung passt sich über trashed_post an.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** IDs aller Einsätze, deren Einsatzdatum zwischen $von und $bis (je Y-m-d, inklusive) liegt. */
function elfzwo_einsaetze_im_zeitraum( $von, $bis ) {
	$ids = get_posts(
		array(
			'post_type'        => 'einsatz',
			'post_status'      => elfzwo_einsatz_nummer_statuses(),
			'posts_per_page'   => -1,
			'fields'           => 'ids',
			'suppress_filters' => true,
		)
	);
	return array_values(
		array_filter(
			$ids,
			function ( $id ) use ( $von, $bis ) {
				$tag = substr( elfzwo_einsatz_zeitpunkt( $id ), 0, 10 );
				return $tag >= $von && $tag <= $bis;
			}
		)
	);
}

/** Formular über der Liste (nicht in der Papierkorb-Ansicht) und Ergebnis-Hinweis. */
function elfzwo_einsatz_loeschen_formular() {
	$screen = get_current_screen();
	if ( ! $screen || 'edit-einsatz' !== $screen->id || ! current_user_can( get_post_type_object( 'einsatz' )->cap->delete_posts ) ) {
		return;
	}

	if ( isset( $_GET['elfzwo_geloescht'] ) ) {
		$anzahl = (int) $_GET['elfzwo_geloescht'];
		printf(
			'<div class="notice notice-success is-dismissible"><p>%s</p></div>',
			esc_html( 1 === $anzahl ? '1 Einsatz wurde in den Papierkorb verschoben.' : $anzahl . ' Einsätze wurden in den Papierkorb verschoben.' )
		);
	}

	if ( isset( $_GET['post_status'] ) && 'trash' === $_GET['post_status'] ) {
		return;
	}
	?>
	<div class="notice notice-info">
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('Alle Einsätze in diesem Zeitraum in den Papierkorb verschieben?');">
			<p>
				<strong>Einsätze nach Datum löschen:</strong>
				<label>von <input type="date" name="von" required></label>
				<label>bis <input type="date" name="bis" required></label>
				<input type="hidden" name="action" value="elfzwo_einsaetze_loeschen">
				<?php wp_nonce_field( 'elfzwo_einsaetze_loeschen' ); ?>
				<button type="submit" class="button">In den Papierkorb</button>
			</p>
		</form>
	</div>
	<?php
}
add_action( 'admin_notices', 'elfzwo_einsatz_loeschen_formular' );

function elfzwo_einsaetze_loeschen() {
	check_admin_referer( 'elfzwo_einsaetze_loeschen' );
	if ( ! current_user_can( get_post_type_object( 'einsatz' )->cap->delete_posts ) ) {
		wp_die( 'Keine Berechtigung.', 403 );
	}

	$von = isset( $_POST['von'] ) ? sanitize_text_field( wp_unslash( $_POST['von'] ) ) : '';
	$bis = isset( $_POST['bis'] ) ? sanitize_text_field( wp_unslash( $_POST['bis'] ) ) : '';
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $von ) || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $bis ) || $von > $bis ) {
		wp_die( 'Bitte einen gültigen Zeitraum angeben („von“ vor „bis“).', 400, array( 'back_link' => true ) );
	}

	$anzahl = 0;
	foreach ( elfzwo_einsaetze_im_zeitraum( $von, $bis ) as $id ) {
		if ( current_user_can( 'delete_post', $id ) && wp_trash_post( $id ) ) {
			$anzahl++;
		}
	}

	wp_safe_redirect( add_query_arg( 'elfzwo_geloescht', $anzahl, admin_url( 'edit.php?post_type=einsatz' ) ) );
	exit;
}
add_action( 'admin_post_elfzwo_einsaetze_loeschen', 'elfzwo_einsaetze_loeschen' );

/** Hinweis-Parameter nach dem Anzeigen wieder aus der Adresszeile entfernen. */
function elfzwo_einsatz_loeschen_query_args( $args ) {
	$args[] = 'elfzwo_geloescht';
	return $args;
}
add_filter( 'removable_query_args', 'elfzwo_einsatz_loeschen_query_args' );
