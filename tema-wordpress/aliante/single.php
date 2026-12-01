<?php
/**
 * Articolo singolo.
 */
get_header();

while ( have_posts() ) :
	the_post();
	$sez      = aliante_sezione( get_post() );
	$briciole = $sez ? array( array( get_category_link( $sez ), aliante_maiuscola( $sez->name ) ) ) : array();
	$data     = '<p class="data"><time datetime="' . esc_attr( get_the_date( 'Y-m-d' ) ) . '">' . esc_html( aliante_data_it() ) . '</time></p>';
	$prec     = get_previous_post();
	$succ     = get_next_post();
	?>
<main id="contenuto">
	<?php aliante_testata( get_the_title(), '', $briciole, $data ); ?>
	<article class="wrap articolo">
		<?php
		if ( has_post_thumbnail() && ! aliante_copertina_nel_testo() ) {
			the_post_thumbnail( 'large', array( 'class' => 'copertina', 'alt' => '' ) );
		}
		?>
		<div class="prosa">
			<?php the_content(); ?>
		</div>
		<?php if ( $prec || $succ ) : ?>
		<nav class="vicini" aria-label="<?php esc_attr_e( 'Altri articoli', 'aliante' ); ?>">
			<?php if ( $prec ) : ?>
			<a class="prec" href="<?php echo esc_url( get_permalink( $prec ) ); ?>"><span><?php esc_html_e( 'Articolo precedente', 'aliante' ); ?></span><?php echo esc_html( get_the_title( $prec ) ); ?></a>
			<?php endif; ?>
			<?php if ( $succ ) : ?>
			<a class="succ" href="<?php echo esc_url( get_permalink( $succ ) ); ?>"><span><?php esc_html_e( 'Articolo successivo', 'aliante' ); ?></span><?php echo esc_html( get_the_title( $succ ) ); ?></a>
			<?php endif; ?>
		</nav>
		<?php endif; ?>
	</article>
</main>
	<?php
endwhile;

get_footer();
