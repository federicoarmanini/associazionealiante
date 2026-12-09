<?php
/**
 * Shortcode da usare nel testo delle pagine.
 *
 * [aliante_5x1000]   riquadro con il codice fiscale da copiare
 * [aliante_iban]     coordinate bancarie da copiare
 * [aliante_paypal]   pulsante "Dona con PayPal" (codice=... per un altro pulsante)
 * [aliante_contatti] sedi, telefoni ed email
 * [aliante_vantaggi] riquadri con detrazione e deduzione fiscale
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function aliante_sc_5x1000() {
	ob_start();
	?>
	<div class="cinque bordo">
		<h2 class="h3"><?php esc_html_e( "Il tuo 5x1000 all'Aliante", 'aliante' ); ?></h2>
		<p><?php esc_html_e( 'Nella dichiarazione dei redditi firma nel riquadro del volontariato e scrivi il nostro codice fiscale. Non ti costa nulla.', 'aliante' ); ?></p>
		<dl>
			<div class="dato">
				<dt><?php esc_html_e( 'Codice fiscale', 'aliante' ); ?></dt>
				<dd><span class="cf" id="cf"><?php echo esc_html( aliante_opt( 'cf' ) ); ?></span>
				<button class="copia" type="button" data-copia="cf"><?php esc_html_e( 'Copia', 'aliante' ); ?></button></dd>
			</div>
		</dl>
	</div>
	<?php
	return aliante_compatta( ob_get_clean() );
}
add_shortcode( 'aliante_5x1000', 'aliante_sc_5x1000' );

function aliante_sc_iban() {
	static $n = 0;
	$n++;
	ob_start();
	echo '<div class="cinque bordo"><dl>';
	foreach ( array( 1, 2 ) as $i ) {
		$iban = aliante_opt( 'iban' . $i );
		if ( ! $iban ) {
			continue;
		}
		$id = 'iban' . $n . '-' . $i;
		echo '<div class="dato"><dt>' . esc_html( sprintf( __( 'IBAN %s', 'aliante' ), aliante_opt( 'iban' . $i . '_banca' ) ) ) . '</dt>'
			. '<dd><span id="' . esc_attr( $id ) . '">' . esc_html( $iban ) . '</span>'
			. '<button class="copia" type="button" data-copia="' . esc_attr( $id ) . '">' . esc_html__( 'Copia', 'aliante' ) . '</button></dd></div>';
	}
	echo '</dl></div>';
	return aliante_compatta( ob_get_clean() );
}
add_shortcode( 'aliante_iban', 'aliante_sc_iban' );

function aliante_sc_paypal( $atts ) {
	$a = shortcode_atts( array(
		'codice'   => aliante_opt( 'paypal_id' ),
		'etichetta' => __( 'Dona con PayPal', 'aliante' ),
	), $atts, 'aliante_paypal' );
	if ( ! $a['codice'] ) {
		return '';
	}
	return '<form class="paypal" action="https://www.paypal.com/cgi-bin/webscr" method="post" target="_top">'
		. '<input type="hidden" name="cmd" value="_s-xclick">'
		. '<input type="hidden" name="hosted_button_id" value="' . esc_attr( $a['codice'] ) . '">'
		. '<button class="btn btn-rosso" type="submit">' . esc_html( $a['etichetta'] ) . '</button></form>';
}
add_shortcode( 'aliante_paypal', 'aliante_sc_paypal' );

function aliante_sc_vantaggi() {
	ob_start();
	?>
	<div class="vantaggi">
		<div class="riquadro">
			<p class="cifra">35%</p>
			<h3><?php esc_html_e( 'Persone fisiche: detrazione', 'aliante' ); ?></h3>
			<p><?php esc_html_e( "Detrai il 35% della donazione dall'Irpef, fino a un massimo di 30.000 € donati. Conviene con un reddito fino a 28.000 €.", 'aliante' ); ?></p>
		</div>
		<div class="riquadro">
			<p class="cifra">10%</p>
			<h3><?php esc_html_e( 'Persone fisiche e imprese: deduzione', 'aliante' ); ?></h3>
			<p><?php esc_html_e( "Deduci la donazione dal reddito complessivo, fino al 10% del reddito. L'eccedenza si può recuperare nei 4 anni successivi. Conviene con redditi più alti.", 'aliante' ); ?></p>
		</div>
	</div>
	<?php
	return aliante_compatta( ob_get_clean() );
}
add_shortcode( 'aliante_vantaggi', 'aliante_sc_vantaggi' );

function aliante_righe( $testo ) {
	return implode( '<br>', array_map( 'esc_html', array_filter( array_map( 'trim', explode( "\n", $testo ) ) ) ) );
}

function aliante_sc_contatti() {
	$cell = aliante_opt( 'cellulare' );
	$tel  = aliante_opt( 'telefono' );
	$com  = array_filter( array_map( 'trim', explode( "\n", aliante_opt( 'comunicazione' ) ) ) );
	$mappa = 'https://www.openstreetmap.org/search?query=' . rawurlencode( str_replace( "\n", ', ', aliante_opt( 'sede_operativa' ) ) );
	ob_start();
	?>
	<div class="recapiti">
		<div class="riquadro">
			<h2><?php esc_html_e( 'Sede operativa', 'aliante' ); ?></h2>
			<address><?php echo aliante_righe( aliante_opt( 'sede_operativa' ) ); // phpcs:ignore -- già sanificato. ?></address>
			<?php if ( $cell ) : ?><p><a class="tel" href="<?php echo esc_attr( aliante_tel( $cell ) ); ?>"><?php echo esc_html( $cell ); ?></a></p><?php endif; ?>
			<?php if ( $tel ) : ?><p><?php esc_html_e( 'Telefono e fax:', 'aliante' ); ?> <a href="<?php echo esc_attr( aliante_tel( $tel ) ); ?>"><?php echo esc_html( $tel ); ?></a></p><?php endif; ?>
			<p><a href="<?php echo esc_url( $mappa ); ?>"><?php esc_html_e( 'Apri la mappa', 'aliante' ); ?></a></p>
		</div>
		<div class="riquadro">
			<h2><?php esc_html_e( 'Scrivici', 'aliante' ); ?></h2>
			<p><?php esc_html_e( 'Email', 'aliante' ); ?><br><a href="mailto:<?php echo esc_attr( aliante_opt( 'email' ) ); ?>"><strong><?php echo esc_html( aliante_opt( 'email' ) ); ?></strong></a></p>
			<?php if ( aliante_opt( 'pec' ) ) : ?><p><?php esc_html_e( 'PEC', 'aliante' ); ?><br><a href="mailto:<?php echo esc_attr( aliante_opt( 'pec' ) ); ?>"><?php echo esc_html( aliante_opt( 'pec' ) ); ?></a></p><?php endif; ?>
			<?php if ( aliante_opt( 'facebook' ) ) : ?><p><a href="<?php echo esc_url( aliante_opt( 'facebook' ) ); ?>" rel="noopener"><?php esc_html_e( 'Seguici su Facebook', 'aliante' ); ?></a></p><?php endif; ?>
		</div>
		<div class="riquadro">
			<h2><?php esc_html_e( 'Sede legale', 'aliante' ); ?></h2>
			<address><?php echo aliante_righe( aliante_opt( 'sede_legale' ) ); // phpcs:ignore ?></address>
			<p><?php echo esc_html( sprintf( __( 'Codice fiscale %s', 'aliante' ), aliante_opt( 'cf' ) ) ); ?></p>
		</div>
		<?php if ( $com ) : ?>
		<div class="riquadro">
			<h2><?php esc_html_e( 'Comunicazione, social e raccolta fondi', 'aliante' ); ?></h2>
			<p>
			<?php
			foreach ( $com as $i => $riga ) {
				echo $i ? '<br>' : '';
				echo is_email( $riga ) ? '<a href="mailto:' . esc_attr( $riga ) . '">' . esc_html( $riga ) . '</a>' : esc_html( $riga );
			}
			?>
			</p>
		</div>
		<?php endif; ?>
	</div>
	<?php
	return aliante_compatta( ob_get_clean() );
}
add_shortcode( 'aliante_contatti', 'aliante_sc_contatti' );

/** Toglie gli a capo tra i tag, così WordPress non aggiunge paragrafi vuoti. */
function aliante_compatta( $html ) {
	return trim( preg_replace( '/>\s+</', '><', $html ) );
}
