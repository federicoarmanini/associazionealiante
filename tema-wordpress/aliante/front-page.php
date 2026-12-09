<?php
/**
 * Homepage.
 */
get_header();

$cat_home = aliante_opt( 'categoria_home' );
$evidenza = new WP_Query( array(
	'category_name'       => $cat_home,
	'posts_per_page'      => 6,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
) );

// Diapositive del carosello: articoli in evidenza con immagine + banner 5x1000.
$slides = array();
foreach ( $evidenza->posts as $p ) {
	if ( has_post_thumbnail( $p ) && count( $slides ) < 4 ) {
		$slides[] = array(
			'titolo' => get_the_title( $p ),
			'url'    => get_permalink( $p ),
			'img'    => get_the_post_thumbnail( $p, 'aliante-banner', array( 'alt' => get_the_title( $p ), 'sizes' => '(max-width: 72rem) 100vw, 1170px' ) ),
		);
	}
}
if ( aliante_opt( 'banner_5x1000' ) ) {
	array_splice( $slides, min( 2, count( $slides ) ), 0, array( array(
		'titolo' => __( "Dona il tuo 5x1000 all'Aliante", 'aliante' ),
		'url'    => aliante_pagina( 'sostienici-2' ),
		'img'    => '<img src="' . esc_url( aliante_url( aliante_opt( 'banner_5x1000' ) ) ) . '" width="1170" height="399" loading="lazy" alt="' . esc_attr__( "Dona il tuo 5x1000 all'associazione L'Aliante", 'aliante' ) . '">',
	) ) );
}

$pilastri = array(
	array( 'chi-siamo', __( 'Chi siamo', 'aliante' ), '/wp-content/uploads/2018/11/evidenza.jpg', __( 'Leggi chi siamo', 'aliante' ) ),
	array( 'attivita', __( 'Le attività', 'aliante' ), '/wp-content/uploads/2018/11/attivita-home.jpg', __( 'Tutte le attività', 'aliante' ) ),
	array( 'insieme-a-noi-per-il-dopo-di-noi', __( 'Il sogno', 'aliante' ), '/wp-content/uploads/2018/11/sogno-home.jpg', __( 'Scopri il progetto', 'aliante' ) ),
);
?>
<main id="contenuto">
	<div class="hero">
		<svg class="volo" viewBox="0 0 1200 500" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<path class="scia" d="M-200 470 C 120 440, 330 330, 520 300 S 760 230, 840 150"/>
			<g transform="translate(840 150) rotate(-38)">
				<path class="ala" d="M-34 0 L 30 -3 L 38 0 L 30 3 Z"/>
				<path class="ala" d="M-4 -2 L 6 -2 L 2 -44 L -6 -44 Z"/>
				<path class="ala" d="M-4 2 L 6 2 L 2 44 L -6 44 Z"/>
				<path class="ala" d="M-34 0 L -30 -12 L -26 -12 L -28 0 Z"/>
			</g>
		</svg>
		<div class="wrap">
			<h1><?php echo esc_html( aliante_opt( 'hero_titolo' ) ); ?></h1>
			<p><?php echo esc_html( aliante_opt( 'hero_testo' ) ); ?></p>
			<div class="azioni">
				<a class="btn btn-rosso" href="<?php echo esc_url( aliante_pagina( 'sostienici-2/dona-ora' ) ); ?>"><?php esc_html_e( 'Fai una donazione', 'aliante' ); ?></a>
				<a class="btn btn-linea" href="<?php echo esc_url( aliante_pagina( 'chi-siamo/il-volontariato' ) ); ?>"><?php esc_html_e( 'Diventa volontario', 'aliante' ); ?></a>
			</div>
		</div>
	</div>

	<?php if ( $slides ) : ?>
	<div class="wrap evidenza">
		<h2 class="sr-only" id="evidenza-titolo"><?php esc_html_e( 'In evidenza', 'aliante' ); ?></h2>
		<div class="giostra" role="region" aria-roledescription="carosello" aria-labelledby="evidenza-titolo">
			<ul id="slides">
				<?php foreach ( $slides as $s ) : ?>
				<li data-titolo="<?php echo esc_attr( $s['titolo'] ); ?>" data-href="<?php echo esc_url( $s['url'] ); ?>">
					<a href="<?php echo esc_url( $s['url'] ); ?>"><?php echo $s['img']; // phpcs:ignore -- generato da WordPress. ?></a>
				</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div class="giostra-ctrl">
			<p class="giostra-titolo" aria-live="polite"><a id="slide-titolo" href="<?php echo esc_url( $slides[0]['url'] ); ?>"><?php echo esc_html( $slides[0]['titolo'] ); ?></a></p>
			<?php if ( count( $slides ) > 1 ) : ?>
			<div class="frecce">
				<span class="conta" id="slide-conta">1 di <?php echo count( $slides ); ?></span>
				<button type="button" id="prec" aria-label="<?php esc_attr_e( 'Notizia precedente', 'aliante' ); ?>"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="M10 3L5 8l5 5" fill="none" stroke="currentColor" stroke-width="2"/></svg></button>
				<button type="button" id="succ" aria-label="<?php esc_attr_e( 'Notizia successiva', 'aliante' ); ?>"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="M6 3l5 5-5 5" fill="none" stroke="currentColor" stroke-width="2"/></svg></button>
			</div>
			<?php endif; ?>
		</div>
	</div>
	<?php endif; ?>

	<?php if ( $evidenza->have_posts() ) : ?>
	<section aria-labelledby="news-titolo">
		<div class="wrap">
			<div class="intesta">
				<h2 id="news-titolo"><?php esc_html_e( "News dall'Aliante", 'aliante' ); ?></h2>
				<a class="leggi" href="<?php echo esc_url( get_category_link( get_category_by_slug( 'news' ) ) ); ?>"><?php esc_html_e( 'Tutte le news', 'aliante' ); ?></a>
			</div>
			<div class="news">
				<?php
				$n = 0;
				while ( $evidenza->have_posts() && $n < 2 ) :
					$evidenza->the_post();
					$n++;
					?>
				<article class="notizia">
					<?php
					if ( has_post_thumbnail() ) {
						the_post_thumbnail( 'medium', array( 'alt' => '', 'loading' => 'lazy' ) );
					}
					?>
					<div>
						<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<p><?php echo esc_html( aliante_estratto( null, 26 ) ); ?></p>
					</div>
				</article>
				<?php endwhile; wp_reset_postdata(); ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<section class="tre" aria-label="<?php esc_attr_e( "L'associazione", 'aliante' ); ?>">
		<div class="wrap tre-griglia">
			<?php
			foreach ( $pilastri as $pil ) :
				$pagina = get_page_by_path( $pil[0] );
				$img    = ( $pagina && has_post_thumbnail( $pagina ) ) ? get_the_post_thumbnail( $pagina, 'medium_large', array( 'alt' => '', 'loading' => 'lazy' ) ) : '<img loading="lazy" src="' . esc_url( home_url( $pil[2] ) ) . '" width="309" height="104" alt="">';
				$figli  = ( $pagina && 'attivita' === $pil[0] ) ? get_pages( array( 'parent' => $pagina->ID, 'sort_column' => 'menu_order' ) ) : array();
				?>
			<div class="pilastro">
				<?php echo $img; // phpcs:ignore ?>
				<h2><?php echo esc_html( $pil[1] ); ?></h2>
				<?php if ( $pagina ) : ?>
				<p><?php echo esc_html( aliante_estratto( $pagina, $figli ? 22 : 32 ) ); ?></p>
				<?php endif; ?>
				<?php if ( $figli ) : ?>
				<ul class="attivita">
					<?php foreach ( $figli as $f ) : ?>
					<li><a href="<?php echo esc_url( get_permalink( $f ) ); ?>"><?php echo esc_html( aliante_titolo_pagina( $f ) ); ?></a></li>
					<?php endforeach; ?>
				</ul>
				<?php endif; ?>
				<a class="leggi" href="<?php echo esc_url( aliante_pagina( $pil[0] ) ); ?>"><?php echo esc_html( $pil[3] ); ?></a>
			</div>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="sostieni" id="sostienici" aria-labelledby="sost-titolo">
		<div class="wrap sostieni-griglia">
			<div>
				<h2 id="sost-titolo"><?php esc_html_e( 'Ogni gita, ogni prova di teatro, ogni weekend parte da qui.', 'aliante' ); ?></h2>
				<p class="lead"><?php esc_html_e( "L'Aliante vive grazie a volontari, famiglie e sostenitori. Puoi aiutarci con il 5x1000, con un bonifico o con una donazione online.", 'aliante' ); ?></p>
				<a class="btn btn-rosso" href="<?php echo esc_url( aliante_pagina( 'sostienici-2/dona-ora' ) ); ?>"><?php esc_html_e( 'Dona ora', 'aliante' ); ?></a>
				<p class="altri"><a href="<?php echo esc_url( aliante_pagina( 'sostienici-2' ) ); ?>"><?php esc_html_e( 'Tutti i modi per sostenerci', 'aliante' ); ?></a></p>
			</div>
			<div class="cinque">
				<h3><?php esc_html_e( "Il tuo 5x1000 all'Aliante", 'aliante' ); ?></h3>
				<p><?php esc_html_e( 'Nella dichiarazione dei redditi firma nel riquadro del volontariato e scrivi il nostro codice fiscale.', 'aliante' ); ?></p>
				<dl>
					<div class="dato">
						<dt><?php esc_html_e( 'Codice fiscale', 'aliante' ); ?></dt>
						<dd><span class="cf" id="cf-home"><?php echo esc_html( aliante_opt( 'cf' ) ); ?></span>
						<button class="copia" type="button" data-copia="cf-home"><?php esc_html_e( 'Copia', 'aliante' ); ?></button></dd>
					</div>
					<?php
					foreach ( array( 1, 2 ) as $i ) :
						if ( ! aliante_opt( 'iban' . $i ) ) {
							continue;
						}
						?>
					<div class="dato">
						<dt><?php echo esc_html( 'IBAN ' . aliante_opt( 'iban' . $i . '_banca' ) ); ?></dt>
						<dd><span id="iban-home-<?php echo intval( $i ); ?>"><?php echo esc_html( aliante_opt( 'iban' . $i ) ); ?></span>
						<button class="copia" type="button" data-copia="iban-home-<?php echo intval( $i ); ?>"><?php esc_html_e( 'Copia', 'aliante' ); ?></button></dd>
					</div>
					<?php endforeach; ?>
				</dl>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
