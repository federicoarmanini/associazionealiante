<?php
/**
 * Modulo di contatto: shortcode [aliante_modulo].
 *
 * - Invia un'email all'indirizzo scelto in Personalizza (Reply-To: chi scrive).
 * - Salva una copia di ogni messaggio in Bacheca > Messaggi, così nulla va perso
 *   se l'email finisce nello spam o il server non riesce a spedirla.
 * - Antispam senza captcha: campo nascosto, tempo minimo di compilazione,
 *   massimo 5 invii all'ora dallo stesso indirizzo.
 * - Nessun nonce: con la cache delle pagine scadrebbe e bloccherebbe invii validi.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Archivio dei messaggi, visibile solo in Bacheca. */
function aliante_messaggi_tipo() {
	register_post_type( 'aliante_messaggio', array(
		'labels'          => array(
			'name'          => __( 'Messaggi', 'aliante' ),
			'singular_name' => __( 'Messaggio', 'aliante' ),
			'all_items'     => __( 'Tutti i messaggi', 'aliante' ),
			'edit_item'     => __( 'Messaggio', 'aliante' ),
			'not_found'     => __( 'Nessun messaggio.', 'aliante' ),
			'search_items'  => __( 'Cerca nei messaggi', 'aliante' ),
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_position'   => 26,
		'menu_icon'       => 'dashicons-email-alt',
		'supports'        => array( 'title', 'editor' ),
		'capability_type' => 'page',
		'map_meta_cap'    => true,
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
	) );
}
add_action( 'init', 'aliante_messaggi_tipo' );

/** Campi del modulo: nome => array( etichetta, tipo, obbligatorio, autocomplete ). */
function aliante_modulo_campi() {
	return array(
		'nome'      => array( __( 'Nome e cognome', 'aliante' ), 'text', true, 'name' ),
		'email'     => array( __( 'Email', 'aliante' ), 'email', true, 'email' ),
		'telefono'  => array( __( 'Telefono', 'aliante' ), 'tel', false, 'tel' ),
		'messaggio' => array( __( 'Messaggio', 'aliante' ), 'textarea', true, '' ),
	);
}

function aliante_modulo_ip() {
	return isset( $_SERVER['REMOTE_ADDR'] ) ? preg_replace( '/[^0-9a-fA-F:.]/', '', wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
}

/** Riceve il modulo, poi rimanda alla stessa pagina (niente doppio invio con "Aggiorna"). */
function aliante_modulo_ricevi() {
	if ( 'POST' !== ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ) || empty( $_POST['aliante_modulo'] ) ) {
		return;
	}
	$post   = wp_unslash( $_POST );
	if ( is_singular() ) {
		$torna = get_permalink( get_queried_object_id() );
	} else {
		$torna = wp_get_referer() ? remove_query_arg( 'modulo', wp_get_referer() ) : home_url( '/' );
	}
	$valori = array();
	$errori = array();

	foreach ( aliante_modulo_campi() as $k => $c ) {
		$v = isset( $post[ $k ] ) ? (string) $post[ $k ] : '';
		$v = ( 'textarea' === $c[1] ) ? aliante_testo_lungo( $v ) : sanitize_text_field( $v );
		$valori[ $k ] = mb_substr( $v, 0, 'textarea' === $c[1] ? 5000 : 200, 'UTF-8' );
		if ( $c[2] && '' === $valori[ $k ] ) {
			$errori[ $k ] = sprintf( __( 'Scrivi %s.', 'aliante' ), 'nome' === $k ? __( 'il tuo nome', 'aliante' ) : ( 'email' === $k ? __( 'la tua email', 'aliante' ) : __( 'il messaggio', 'aliante' ) ) );
		}
	}
	if ( $valori['email'] && ! is_email( $valori['email'] ) ) {
		$errori['email'] = __( "L'email non sembra corretta: controlla che sia scritta come nome@esempio.it.", 'aliante' );
	}
	$valori['privacy'] = ! empty( $post['privacy'] );
	if ( ! $valori['privacy'] ) {
		$errori['privacy'] = __( "Per poterti rispondere ci serve il consenso al trattamento dei dati.", 'aliante' );
	}

	// Antispam: chi compila il campo nascosto o invia in meno di 3 secondi è un programma.
	$t    = isset( $post['t'] ) ? (string) $post['t'] : '';
	$part = explode( '.', $t );
	$robot = ! empty( $post['sito_web'] )
		|| 2 !== count( $part )
		|| ! hash_equals( wp_hash( 'aliante_modulo' . $part[0] ), $part[1] )
		|| time() - (int) $part[0] < 3;

	$chiave_ip = 'aliante_mod_ip_' . md5( aliante_modulo_ip() );
	$invii     = (int) get_transient( $chiave_ip );
	if ( ! $errori && $invii >= 5 ) {
		$errori['generale'] = __( 'Hai già inviato diversi messaggi: riprova tra un\'ora oppure scrivici direttamente via email.', 'aliante' );
	}

	if ( $errori ) {
		$token = substr( md5( wp_generate_password( 20, false ) . microtime() ), 0, 16 );
		set_transient( 'aliante_mod_' . $token, array( 'valori' => $valori, 'errori' => $errori ), 15 * MINUTE_IN_SECONDS );
		wp_safe_redirect( add_query_arg( 'modulo', $token, $torna ) . '#modulo' );
		exit;
	}

	if ( ! $robot ) {
		set_transient( $chiave_ip, $invii + 1, HOUR_IN_SECONDS );
		aliante_modulo_consegna( $valori, $torna );
	}
	// Ai programmi rispondiamo come se fosse andato tutto bene.
	wp_safe_redirect( add_query_arg( 'modulo', 'inviato', $torna ) . '#modulo' );
	exit;
}
add_action( 'template_redirect', 'aliante_modulo_ricevi', 1 );

/** Come sanitize_textarea_field, che esiste solo da WordPress 4.7. */
function aliante_testo_lungo( $v ) {
	if ( function_exists( 'sanitize_textarea_field' ) ) {
		return sanitize_textarea_field( $v );
	}
	return trim( implode( "\n", array_map( 'sanitize_text_field', explode( "\n", $v ) ) ) );
}

function aliante_modulo_consegna( $v, $pagina ) {
	$nome = str_replace( array( "\r", "\n" ), ' ', $v['nome'] );
	$data = date_i18n( 'j F Y, H:i' );

	$id = wp_insert_post( array(
		'post_type'    => 'aliante_messaggio',
		'post_status'  => 'private',
		'post_title'   => sprintf( '%s – %s', $nome, $v['email'] ),
		'post_content' => $v['messaggio'] . "\n\n" . ( $v['telefono'] ? __( 'Telefono:', 'aliante' ) . ' ' . $v['telefono'] . "\n" : '' ) . __( 'Inviato da:', 'aliante' ) . ' ' . $pagina,
	) );

	$a = aliante_opt( 'email_modulo' );
	$a = is_email( $a ) ? $a : aliante_opt( 'email' );
	$corpo = sprintf(
		"%s\n\n%s\n\n---\n%s: %s\n%s: %s\n%s%s: %s\n%s: %s\n",
		__( 'Nuovo messaggio dal modulo di contatto del sito.', 'aliante' ),
		$v['messaggio'],
		__( 'Nome', 'aliante' ), $nome,
		__( 'Email', 'aliante' ), $v['email'],
		$v['telefono'] ? __( 'Telefono', 'aliante' ) . ': ' . $v['telefono'] . "\n" : '',
		__( 'Data', 'aliante' ), $data,
		__( 'Pagina', 'aliante' ), $pagina
	);
	$inviata = wp_mail(
		$a,
		sprintf( __( '[Sito] Messaggio da %s', 'aliante' ), $nome ),
		$corpo,
		array( 'Reply-To: ' . $nome . ' <' . $v['email'] . '>' )
	);
	if ( $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_aliante_email_inviata', $inviata ? 'si' : 'no' );
	}
}

/** Colonna "Email" nell'elenco dei messaggi: dice se l'avviso è partito. */
function aliante_messaggi_colonne( $c ) {
	$c['aliante_email'] = __( 'Avviso email', 'aliante' );
	return $c;
}
add_filter( 'manage_aliante_messaggio_posts_columns', 'aliante_messaggi_colonne' );

function aliante_messaggi_colonna( $col, $id ) {
	if ( 'aliante_email' === $col ) {
		echo 'no' === get_post_meta( $id, '_aliante_email_inviata', true ) ? esc_html__( 'Non partito: controlla qui', 'aliante' ) : esc_html__( 'Inviato', 'aliante' );
	}
}
add_action( 'manage_aliante_messaggio_posts_custom_column', 'aliante_messaggi_colonna', 10, 2 );

/** Il modulo. */
function aliante_sc_modulo() {
	$stato  = isset( $_GET['modulo'] ) ? sanitize_key( wp_unslash( $_GET['modulo'] ) ) : '';
	$dati   = ( $stato && 'inviato' !== $stato ) ? get_transient( 'aliante_mod_' . $stato ) : false;
	$valori = $dati ? $dati['valori'] : array();
	$errori = $dati ? $dati['errori'] : array();
	$campi  = aliante_modulo_campi();
	$ora    = time();

	ob_start();
	echo '<div class="modulo riquadro" id="modulo">';
	echo '<h2>' . esc_html__( 'Scrivici da qui', 'aliante' ) . '</h2>';

	if ( 'inviato' === $stato ) {
		echo '<div class="modulo-esito ok" role="status" tabindex="-1"><p><strong>' . esc_html__( 'Grazie, il tuo messaggio è arrivato.', 'aliante' ) . '</strong> '
			. esc_html__( 'Ti risponderemo il prima possibile, di solito entro qualche giorno.', 'aliante' ) . '</p></div>';
		echo '</div>';
		return aliante_compatta( ob_get_clean() );
	}

	echo '<p>' . esc_html__( 'Per informazioni sulle attività, per diventare volontario o per qualsiasi domanda. I campi con * sono obbligatori.', 'aliante' ) . '</p>';

	if ( $errori ) {
		echo '<div class="modulo-esito errore" role="alert" tabindex="-1"><p><strong>' . esc_html__( 'Il messaggio non è stato inviato.', 'aliante' ) . '</strong></p><ul>';
		foreach ( $errori as $k => $e ) {
			$dove = isset( $campi[ $k ] ) || 'privacy' === $k ? '#m-' . $k : '';
			echo '<li>' . ( $dove ? '<a href="' . esc_attr( $dove ) . '">' . esc_html( $e ) . '</a>' : esc_html( $e ) ) . '</li>';
		}
		echo '</ul></div>';
	}

	echo '<form method="post" action="' . esc_url( remove_query_arg( 'modulo' ) ) . '#modulo" novalidate>';
	echo '<input type="hidden" name="aliante_modulo" value="1">';
	echo '<input type="hidden" name="t" value="' . esc_attr( $ora . '.' . wp_hash( 'aliante_modulo' . $ora ) ) . '">';

	foreach ( $campi as $k => $c ) {
		$id  = 'm-' . $k;
		$val = isset( $valori[ $k ] ) ? $valori[ $k ] : '';
		$err = isset( $errori[ $k ] );
		$att = ' id="' . $id . '" name="' . $k . '"'
			. ( $c[2] ? ' required aria-required="true"' : '' )
			. ( $c[3] ? ' autocomplete="' . $c[3] . '"' : '' )
			. ( $err ? ' aria-invalid="true" aria-describedby="' . $id . '-err"' : '' );
		echo '<p class="campo' . ( 'textarea' === $c[1] ? ' largo' : '' ) . '"><label for="' . $id . '">' . esc_html( $c[0] ) . ( $c[2] ? ' <span aria-hidden="true">*</span>' : '' ) . '</label>';
		if ( $err ) {
			echo '<span class="campo-err" id="' . $id . '-err">' . esc_html( $errori[ $k ] ) . '</span>';
		}
		if ( 'textarea' === $c[1] ) {
			echo '<textarea' . $att . ' rows="6" maxlength="5000">' . esc_textarea( $val ) . '</textarea>';
		} else {
			echo '<input type="' . $c[1] . '"' . $att . ' maxlength="200" value="' . esc_attr( $val ) . '"' . ( 'email' === $k ? ' inputmode="email"' : '' ) . '>';
		}
		echo '</p>';
	}

	// Campo trappola: invisibile alle persone, i programmi lo compilano.
	echo '<p class="trappola" aria-hidden="true"><label for="m-sito">' . esc_html__( 'Non compilare questo campo', 'aliante' ) . '</label><input type="text" id="m-sito" name="sito_web" tabindex="-1" autocomplete="off"></p>';

	$err = isset( $errori['privacy'] );
	echo '<p class="campo largo scelta"><input type="checkbox" id="m-privacy" name="privacy" value="1" required aria-required="true"' . ( ! empty( $valori['privacy'] ) ? ' checked' : '' ) . ( $err ? ' aria-invalid="true" aria-describedby="m-privacy-err"' : '' ) . '>'
		. '<label for="m-privacy">' . sprintf(
			/* translators: %s: link alla privacy policy */
			esc_html__( 'Ho letto la %s e acconsento all\'uso dei miei dati per ricevere una risposta. *', 'aliante' ),
			'<a href="' . esc_url( aliante_url( aliante_opt( 'privacy' ) ) ) . '">' . esc_html__( 'privacy policy', 'aliante' ) . '</a>'
		) . '</label>'
		. ( $err ? '<span class="campo-err" id="m-privacy-err">' . esc_html( $errori['privacy'] ) . '</span>' : '' ) . '</p>';

	echo '<p class="largo"><button type="submit" class="btn btn-rosso">' . esc_html__( 'Invia il messaggio', 'aliante' ) . '</button></p>';
	echo '</form></div>';
	return aliante_compatta( ob_get_clean() );
}
add_shortcode( 'aliante_modulo', 'aliante_sc_modulo' );

/** Sulla pagina Contatti il modulo compare da solo, se non è già stato inserito. */
function aliante_modulo_in_contatti( $html ) {
	if ( is_page( 'contatti' ) && in_the_loop() && is_main_query() && false === strpos( $html, 'id="modulo"' ) && ! has_shortcode( get_post_field( 'post_content', get_the_ID() ), 'aliante_modulo' ) ) {
		$html .= aliante_sc_modulo();
	}
	return $html;
}
add_filter( 'the_content', 'aliante_modulo_in_contatti', 20 );
