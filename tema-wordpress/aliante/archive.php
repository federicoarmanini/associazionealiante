<?php
/**
 * Elenchi di articoli (categorie, tag, date): tutti in una pagina, divisi per anno.
 */
get_header();

$intro = array(
	'eventi'   => __( "Feste, mercatini, spettacoli e mostre: gli appuntamenti dell'Aliante, dal più recente.", 'aliante' ),
	'news'     => __( "Le notizie dall'associazione, dalla più recente.", 'aliante' ),
	'fratelli' => __( 'Le storie dei fratelli e delle sorelle dei nostri ragazzi.', 'aliante' ),
);
$titolo = aliante_maiuscola( wp_strip_all_tags( is_category() ? single_cat_title( '', false ) : get_the_archive_title() ) );
$sotto  = '';
if ( is_category() ) {
	$cat   = get_queried_object();
	$sotto = $cat->description ? wp_strip_all_tags( $cat->description ) : ( isset( $intro[ $cat->slug ] ) ? $intro[ $cat->slug ] : '' );
}

// Raggruppa gli articoli per anno.
$anni = array();
while ( have_posts() ) {
	the_post();
	$anni[ get_the_date( 'Y' ) ][] = get_post();
}
?>
<main id="contenuto">
	<?php aliante_testata( $titolo, $sotto ); ?>
	<section>
		<div class="wrap">
			<?php if ( ! $anni ) : ?>
				<p><?php esc_html_e( 'Non ci sono ancora articoli in questa sezione.', 'aliante' ); ?></p>
			<?php else : ?>
				<?php if ( count( $anni ) > 2 ) : ?>
				<nav class="anni" aria-label="<?php esc_attr_e( "Vai all'anno", 'aliante' ); ?>">
					<?php foreach ( array_keys( $anni ) as $a ) : ?>
					<a href="#anno-<?php echo esc_attr( $a ); ?>"><?php echo esc_html( $a ); ?></a>
					<?php endforeach; ?>
				</nav>
				<?php endif; ?>
				<?php foreach ( $anni as $anno => $lista ) : ?>
				<h2 id="anno-<?php echo esc_attr( $anno ); ?>" class="anno"><?php echo esc_html( $anno ); ?></h2>
				<ul class="elenco-art">
					<?php
					foreach ( $lista as $post ) { // phpcs:ignore WordPress.WP.GlobalVariablesOverride
						setup_postdata( $post );
						aliante_scheda_articolo();
					}
					wp_reset_postdata();
					?>
				</ul>
				<?php endforeach; ?>
				<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
