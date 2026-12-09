<?php
/**
 * Modello di riserva: elenco degli articoli (blog, ricerca).
 */
get_header();

if ( is_search() ) {
	/* translators: %s: testo cercato */
	$titolo = sprintf( __( 'Risultati per “%s”', 'aliante' ), get_search_query() );
} elseif ( is_home() && get_option( 'page_for_posts' ) ) {
	$titolo = aliante_titolo_pagina( get_option( 'page_for_posts' ) );
} else {
	$titolo = __( 'Articoli', 'aliante' );
}
?>
<main id="contenuto">
	<?php aliante_testata( $titolo ); ?>
	<section>
		<div class="wrap">
			<?php if ( is_search() ) : ?>
				<div class="cerca"><?php get_search_form(); ?></div>
			<?php endif; ?>
			<?php if ( have_posts() ) : ?>
			<ul class="elenco-art">
				<?php
				while ( have_posts() ) {
					the_post();
					aliante_scheda_articolo( 2 );
				}
				?>
			</ul>
			<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
			<?php else : ?>
			<p><?php esc_html_e( 'Nessun risultato. Prova con parole diverse.', 'aliante' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
