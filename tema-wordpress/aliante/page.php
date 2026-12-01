<?php
/**
 * Pagine.
 *
 * Se la pagina ha sottopagine, le mostra come schede dopo il testo.
 * Se fa parte di una sezione (es. Attività), aggiunge una colonna con le
 * altre pagine della sezione.
 */
get_header();

while ( have_posts() ) :
	the_post();
	$pagina   = get_post();
	$antenati = array_reverse( get_post_ancestors( $pagina ) );
	$briciole = array();
	foreach ( $antenati as $a ) {
		$briciole[] = array( get_permalink( $a ), aliante_titolo_pagina( $a ) );
	}
	$figli   = get_pages( array( 'parent' => $pagina->ID, 'sort_column' => 'menu_order,post_title' ) );
	$radice  = $antenati ? get_post( $antenati[0] ) : ( $figli ? $pagina : null );
	$sezione = $radice ? get_pages( array( 'parent' => $radice->ID, 'sort_column' => 'menu_order,post_title' ) ) : array();
	// Pagine di servizio da non elencare (es. "Grazie per aver donato").
	$sezione = array_filter( $sezione, 'aliante_pagina_elencabile' );
	$figli   = array_filter( $figli, 'aliante_pagina_elencabile' );
	$laterale = ( $antenati && $sezione );
	?>
<main id="contenuto">
	<?php aliante_testata( aliante_titolo_pagina(), '', $briciole ); ?>
	<section>
		<div class="wrap <?php echo $laterale ? 'colonne' : 'stretta'; ?>">
			<div>
				<div class="prosa">
					<?php the_content(); ?>
				</div>
				<?php if ( $figli ) : ?>
				<ul class="schede">
					<?php foreach ( $figli as $f ) : ?>
					<li>
						<h3><a href="<?php echo esc_url( get_permalink( $f ) ); ?>"><?php echo esc_html( aliante_titolo_pagina( $f ) ); ?></a></h3>
						<p><?php echo esc_html( aliante_estratto( $f, 24 ) ); ?></p>
					</li>
					<?php endforeach; ?>
				</ul>
				<?php endif; ?>
			</div>
			<?php if ( $laterale ) : ?>
			<aside>
				<nav class="riquadro" aria-label="<?php echo esc_attr( aliante_titolo_pagina( $radice ) ); ?>">
					<h2><?php echo esc_html( aliante_titolo_pagina( $radice ) ); ?></h2>
					<ul>
						<li><a href="<?php echo esc_url( get_permalink( $radice ) ); ?>"><?php esc_html_e( 'Panoramica', 'aliante' ); ?></a></li>
						<?php foreach ( $sezione as $s ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $s ) ); ?>"<?php echo ( $s->ID === $pagina->ID ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( aliante_titolo_pagina( $s ) ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
				<?php aliante_riquadro_sostegno(); ?>
			</aside>
			<?php endif; ?>
		</div>
	</section>
</main>
	<?php
endwhile;

get_footer();
