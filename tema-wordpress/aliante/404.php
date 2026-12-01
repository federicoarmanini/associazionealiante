<?php
/**
 * Pagina non trovata.
 */
get_header();
?>
<main id="contenuto">
	<?php aliante_testata( __( 'Pagina non trovata', 'aliante' ), __( "L'indirizzo potrebbe essere cambiato o la pagina potrebbe essere stata rimossa.", 'aliante' ) ); ?>
	<section>
		<div class="wrap stretta">
			<div class="prosa">
				<p><?php esc_html_e( 'Puoi cercare quello che ti serve qui sotto, oppure partire da una di queste pagine:', 'aliante' ); ?></p>
				<div class="cerca"><?php get_search_form(); ?></div>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Homepage', 'aliante' ); ?></a></li>
					<li><a href="<?php echo esc_url( aliante_pagina( 'attivita' ) ); ?>"><?php esc_html_e( 'Le nostre attività', 'aliante' ); ?></a></li>
					<li><a href="<?php echo esc_url( aliante_pagina( 'sostienici-2' ) ); ?>"><?php esc_html_e( 'Sostienici', 'aliante' ); ?></a></li>
					<li><a href="<?php echo esc_url( aliante_pagina( 'contatti' ) ); ?>"><?php esc_html_e( 'Contatti', 'aliante' ); ?></a></li>
				</ul>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
