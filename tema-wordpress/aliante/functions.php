<?php
/**
 * Tema L'Aliante: funzioni principali.
 *
 * Compatibile con WordPress 4.9+ e PHP 5.6+.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ALIANTE_VERSIONE', '1.2.0' );

/* -------------------------------------------------------------------------
 * Impostazioni del tema
 * ---------------------------------------------------------------------- */
function aliante_setup() {
	load_theme_textdomain( 'aliante', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 96,
		'width'       => 288,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'responsive-embeds' );

	// Editor a blocchi: stessi colori, caratteri e larghezze del sito.
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'editor-style.css' );
	add_theme_support( 'disable-custom-colors' );
	add_theme_support( 'editor-color-palette', array(
		array( 'name' => __( 'Blu notte', 'aliante' ), 'slug' => 'notte', 'color' => '#16324F' ),
		array( 'name' => __( 'Rosso', 'aliante' ), 'slug' => 'rosso', 'color' => '#B23A2E' ),
		array( 'name' => __( 'Grigio', 'aliante' ), 'slug' => 'grigio', 'color' => '#4A5B6C' ),
		array( 'name' => __( 'Cielo', 'aliante' ), 'slug' => 'cielo', 'color' => '#DCEBF2' ),
		array( 'name' => __( 'Cielo chiaro', 'aliante' ), 'slug' => 'cielo-2', 'color' => '#EEF5F9' ),
		array( 'name' => __( 'Sole', 'aliante' ), 'slug' => 'sole', 'color' => '#F2B83B' ),
		array( 'name' => __( 'Bianco', 'aliante' ), 'slug' => 'bianco', 'color' => '#FFFFFF' ),
	) );

	// "main_nav" è lo stesso nome usato dal vecchio tema: il menu resta assegnato.
	register_nav_menus( array(
		'main_nav' => __( 'Menu principale', 'aliante' ),
	) );

	add_image_size( 'aliante-banner', 1170, 399, true );
	add_image_size( 'aliante-scheda', 400, 300, true );
}
add_action( 'after_setup_theme', 'aliante_setup' );

function aliante_content_width() {
	$GLOBALS['content_width'] = 736;
}
add_action( 'after_setup_theme', 'aliante_content_width', 0 );

/* -------------------------------------------------------------------------
 * Stili e script
 * ---------------------------------------------------------------------- */
function aliante_risorse() {
	$dir = get_template_directory_uri();
	wp_enqueue_style( 'aliante', get_stylesheet_uri(), array(), ALIANTE_VERSIONE );
	wp_enqueue_script( 'aliante', $dir . '/js/sito.js', array(), ALIANTE_VERSIONE, true );
}
add_action( 'wp_enqueue_scripts', 'aliante_risorse' );

function aliante_precarica_font() {
	$dir = get_template_directory_uri() . '/fonts/';
	foreach ( array( 'atkinson-hyperlegible-400.woff2', 'corben-700.woff2' ) as $f ) {
		echo '<link rel="preload" href="' . esc_url( $dir . $f ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	}
}
add_action( 'wp_head', 'aliante_precarica_font', 1 );

/** Icona del sito di riserva, finché non se ne carica una da Personalizza > Identità del sito. */
function aliante_favicon() {
	if ( function_exists( 'has_site_icon' ) && has_site_icon() ) {
		return;
	}
	echo '<link rel="icon" href="' . esc_url( get_template_directory_uri() . '/favicon.svg' ) . '" type="image/svg+xml">' . "\n";
}
add_action( 'wp_head', 'aliante_favicon', 3 );

/**
 * Descrizione e anteprima per i social, solo se non c'è un plugin SEO
 * (Yoast, Rank Math, SEOPress, All in One SEO) che lo fa già.
 */
function aliante_meta_social() {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) {
		return;
	}
	if ( is_singular() && ! is_front_page() ) {
		$titolo = aliante_titolo_pagina();
		$testo  = aliante_estratto( null, 30 );
		$url    = get_permalink();
		$img    = has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'large' ) : '';
	} else {
		$titolo = get_bloginfo( 'name' );
		$testo  = aliante_opt( 'hero_testo' );
		$url    = is_front_page() ? home_url( '/' ) : '';
		$img    = '';
	}
	if ( ! $testo ) {
		$testo = get_bloginfo( 'description' );
	}
	if ( ! $img ) {
		$img = home_url( aliante_opt( 'banner_5x1000' ) );
	}
	$tag = array(
		'description'    => $testo,
		'og:type'        => is_singular( 'post' ) ? 'article' : 'website',
		'og:site_name'   => get_bloginfo( 'name' ),
		'og:locale'      => 'it_IT',
		'og:title'       => $titolo,
		'og:description' => $testo,
		'og:url'         => $url,
		'og:image'       => $img,
		'twitter:card'   => 'summary_large_image',
	);
	foreach ( $tag as $nome => $valore ) {
		if ( ! $valore ) {
			continue;
		}
		$attr = ( 0 === strpos( $nome, 'og:' ) ) ? 'property' : 'name';
		echo '<meta ' . $attr . '="' . esc_attr( $nome ) . '" content="' . esc_attr( $valore ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'aliante_meta_social', 4 );

// Niente script delle emoji: il sito non ne ha bisogno.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

// Le gallerie di WordPress usano lo stile del tema, non quello incorporato.
add_filter( 'use_default_gallery_style', '__return_false' );

/* -------------------------------------------------------------------------
 * Opzioni modificabili da Aspetto > Personalizza > Dati dell'associazione
 * ---------------------------------------------------------------------- */
function aliante_predefiniti() {
	return array(
		'hero_titolo'      => 'Tempo libero, musica, movimento e teatro, insieme.',
		'hero_testo'       => "L'Aliante è un'associazione di volontariato nata da genitori di giovani con disabilità. Da Bologna lavoriamo per la loro autonomia e la loro dignità, ogni settimana.",
		'categoria_home'   => 'home',
		'banner_5x1000'    => '/wp-content/uploads/2021/03/5xmille-banner.jpg',
		'cf'               => '91188510373',
		'iban1_banca'      => 'Emil Banca',
		'iban1'            => 'IT76 X070 7202 4030 0000 0082 085',
		'iban2_banca'      => 'Banca Prossima',
		'iban2'            => 'IT47 Q030 6909 6061 0000 0147 020',
		'paypal_id'        => 'B4BG6FTJV6H4G',
		'quota'            => '25',
		'email'            => 'ass.aliante@libero.it',
		'email_modulo'     => '',
		'pec'              => 'aliantebologna@pec.it',
		'cellulare'        => '328 878 5956',
		'telefono'         => '051 633 5079',
		'sede_operativa'   => "Via Andreini 27/b\n40127 Bologna",
		'sede_legale'      => "Casa della Solidarietà\nVia del Fanciullo 6\n40033 Casalecchio di Reno (BO)",
		'comunicazione'    => "Pia Di Cesare\npia.dicesare@gmail.com",
		'facebook'         => 'https://www.facebook.com/associazionealiante',
		'statuto'          => '/wp-content/uploads/2025/01/ALIANTE-STATUTO-PDF-FIRMATO.pdf',
		'privacy'          => 'https://www.iubenda.com/privacy-policy/98669370',
		'gtm'              => 'GTM-MTRC3BJ',
	);
}

function aliante_opt( $chiave ) {
	$pred = aliante_predefiniti();
	$val  = get_theme_mod( 'aliante_' . $chiave, isset( $pred[ $chiave ] ) ? $pred[ $chiave ] : '' );
	return is_string( $val ) ? trim( $val ) : $val;
}

/** Trasforma un percorso che inizia con "/" in un indirizzo completo del sito. */
function aliante_url( $u ) {
	if ( '' === $u ) {
		return '';
	}
	return ( 0 === strpos( $u, '/' ) ) ? home_url( $u ) : $u;
}

/** Indirizzo di una pagina dal suo percorso (es. "chi-siamo/il-volontariato"). */
function aliante_pagina( $percorso ) {
	$p = get_page_by_path( $percorso );
	return $p ? get_permalink( $p ) : home_url( '/' . trim( $percorso, '/' ) . '/' );
}

function aliante_tel( $numero ) {
	$n = preg_replace( '/[^0-9+]/', '', $numero );
	if ( 0 !== strpos( $n, '+' ) ) {
		$n = '+39' . $n;
	}
	return 'tel:' . $n;
}

function aliante_customizer( $wpc ) {
	$wpc->add_section( 'aliante_dati', array(
		'title'       => __( "Dati dell'associazione", 'aliante' ),
		'description' => __( 'Testi e recapiti usati in homepage, nel piè di pagina e negli shortcode [aliante_iban], [aliante_5x1000], [aliante_paypal], [aliante_contatti] e [aliante_modulo].', 'aliante' ),
		'priority'    => 30,
	) );
	$campi = array(
		'hero_titolo'    => array( 'Homepage: titolo grande', 'text' ),
		'hero_testo'     => array( 'Homepage: testo sotto il titolo', 'textarea' ),
		'categoria_home' => array( 'Homepage: categoria degli articoli in evidenza (slug)', 'text' ),
		'banner_5x1000'  => array( 'Homepage: immagine del banner 5x1000 nel carosello (vuoto = nessun banner)', 'text' ),
		'cf'             => array( 'Codice fiscale', 'text' ),
		'iban1_banca'    => array( 'Prima banca', 'text' ),
		'iban1'          => array( 'Primo IBAN', 'text' ),
		'iban2_banca'    => array( 'Seconda banca', 'text' ),
		'iban2'          => array( 'Secondo IBAN', 'text' ),
		'paypal_id'      => array( 'PayPal: codice del pulsante (hosted_button_id)', 'text' ),
		'quota'          => array( 'Quota associativa annuale (euro)', 'text' ),
		'email'          => array( 'Email', 'text' ),
		'email_modulo'   => array( 'Modulo di contatto: email che riceve i messaggi (vuoto = la email qui sopra)', 'text' ),
		'pec'            => array( 'PEC', 'text' ),
		'cellulare'      => array( 'Cellulare', 'text' ),
		'telefono'       => array( 'Telefono e fax', 'text' ),
		'sede_operativa' => array( 'Sede operativa', 'textarea' ),
		'sede_legale'    => array( 'Sede legale', 'textarea' ),
		'comunicazione'  => array( 'Responsabile comunicazione (nome ed email, su due righe)', 'textarea' ),
		'facebook'       => array( 'Pagina Facebook', 'url' ),
		'statuto'        => array( 'Statuto (PDF)', 'text' ),
		'privacy'        => array( 'Privacy policy', 'text' ),
		'gtm'            => array( 'Google Tag Manager: ID (vuoto = disattivato)', 'text' ),
	);
	$pred = aliante_predefiniti();
	foreach ( $campi as $k => $c ) {
		$wpc->add_setting( 'aliante_' . $k, array(
			'default'           => $pred[ $k ],
			'sanitize_callback' => ( 'textarea' === $c[1] ) ? 'sanitize_textarea_field' : 'sanitize_text_field',
		) );
		$wpc->add_control( 'aliante_' . $k, array(
			'label'   => $c[0],
			'section' => 'aliante_dati',
			'type'    => $c[1],
		) );
	}
}
add_action( 'customize_register', 'aliante_customizer' );

// sanitize_textarea_field esiste da WordPress 4.7.
if ( ! function_exists( 'sanitize_textarea_field' ) ) {
	function sanitize_textarea_field( $s ) {
		return implode( "\n", array_map( 'sanitize_text_field', explode( "\n", $s ) ) );
	}
}

/* -------------------------------------------------------------------------
 * Google Tag Manager
 * ---------------------------------------------------------------------- */
function aliante_gtm_head() {
	$id = aliante_opt( 'gtm' );
	if ( ! $id || ! preg_match( '/^GTM-[A-Z0-9]+$/', $id ) ) {
		return;
	}
	?>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','<?php echo esc_js( $id ); ?>');</script>
<!-- End Google Tag Manager -->
	<?php
}
add_action( 'wp_head', 'aliante_gtm_head', 2 );

function aliante_gtm_body() {
	$id = aliante_opt( 'gtm' );
	if ( ! $id || ! preg_match( '/^GTM-[A-Z0-9]+$/', $id ) ) {
		return;
	}
	echo '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=' . esc_attr( $id ) . '" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>' . "\n";
}

/* -------------------------------------------------------------------------
 * Menu principale
 * ---------------------------------------------------------------------- */
require get_template_directory() . '/inc/menu.php';

/* -------------------------------------------------------------------------
 * Shortcode per le pagine Sostienici, Dona ora e Contatti
 * ---------------------------------------------------------------------- */
require get_template_directory() . '/inc/shortcode.php';
require get_template_directory() . '/inc/modulo.php';

/* -------------------------------------------------------------------------
 * Elenchi di articoli: tutti in una pagina, divisi per anno
 * ---------------------------------------------------------------------- */
function aliante_elenchi( $q ) {
	if ( ! is_admin() && $q->is_main_query() && ( $q->is_category() || $q->is_tag() || $q->is_date() ) ) {
		$q->set( 'posts_per_page', 200 );
	}
}
add_action( 'pre_get_posts', 'aliante_elenchi' );

/* -------------------------------------------------------------------------
 * Funzioni di supporto per i template
 * ---------------------------------------------------------------------- */
function aliante_data_it( $post = null ) {
	$mesi = array( 'gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno', 'luglio', 'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre' );
	$t    = get_post_time( 'U', false, $post );
	return intval( date( 'j', $t ) ) . ' ' . $mesi[ intval( date( 'n', $t ) ) - 1 ] . ' ' . date( 'Y', $t );
}

function aliante_estratto( $post = null, $parole = 28 ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	$testo = has_excerpt( $post ) ? $post->post_excerpt : strip_shortcodes( $post->post_content );
	// Uno spazio dove finisce ogni elemento, così i blocchi non si incollano tra loro.
	$testo = wp_strip_all_tags( str_replace( '</', ' </', $testo ) );
	$testo = html_entity_decode( $testo, ENT_QUOTES, 'UTF-8' );
	$testo = preg_replace( '/\s+/u', ' ', str_replace( "\xc2\xa0", ' ', $testo ) );
	$testo = preg_replace( '/ ([,.;:!?)])/u', '$1', $testo );
	return wp_trim_words( $testo, $parole, '…' );
}

/** Sezione (Eventi, News…) a cui appartiene un articolo, per le briciole. */
function aliante_sezione( $post = null ) {
	foreach ( array( 'eventi', 'news', 'fratelli' ) as $slug ) {
		if ( has_category( $slug, $post ) ) {
			return get_category_by_slug( $slug );
		}
	}
	$cats = get_the_category( $post ? $post->ID : 0 );
	return $cats ? $cats[0] : null;
}

/** Titolo di una pagina con l'iniziale maiuscola ("chi siamo" -> "Chi siamo"). */
function aliante_maiuscola( $t ) {
	$t = trim( $t );
	if ( function_exists( 'mb_strtoupper' ) ) {
		return mb_strtoupper( mb_substr( $t, 0, 1, 'UTF-8' ), 'UTF-8' ) . mb_substr( $t, 1, null, 'UTF-8' );
	}
	return ucfirst( $t );
}

function aliante_titolo_pagina( $post = null ) {
	return aliante_maiuscola( wp_strip_all_tags( html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ) ) );
}

/** Testata delle pagine interne. */
function aliante_testata( $titolo, $sottotitolo = '', $briciole = array(), $extra = '' ) {
	echo '<div class="pagina-testa"><div class="wrap">';
	if ( $briciole ) {
		echo '<nav class="briciole" aria-label="' . esc_attr__( 'Sei qui', 'aliante' ) . '"><a href="' . esc_url( home_url( '/' ) ) . '">Home</a>';
		foreach ( $briciole as $b ) {
			echo ' / <a href="' . esc_url( $b[0] ) . '">' . esc_html( $b[1] ) . '</a>';
		}
		echo '</nav>';
	}
	echo '<h1>' . esc_html( $titolo ) . '</h1>';
	if ( $sottotitolo ) {
		echo '<p>' . esc_html( $sottotitolo ) . '</p>';
	}
	echo $extra; // phpcs:ignore -- markup già preparato dal template.
	echo '</div></div>';
}

/** Riquadro "Vuoi darci una mano?" usato nelle colonne laterali. */
function aliante_riquadro_sostegno() {
	?>
	<div class="riquadro">
		<h2><?php esc_html_e( 'Vuoi darci una mano?', 'aliante' ); ?></h2>
		<p><?php esc_html_e( "Diventa volontario, associati o sostienici con una donazione.", 'aliante' ); ?></p>
		<a class="btn btn-rosso" href="<?php echo esc_url( aliante_pagina( 'sostienici-2' ) ); ?>"><?php esc_html_e( 'Sostienici', 'aliante' ); ?></a>
	</div>
	<?php
}

/** Scheda di un articolo negli elenchi. */
function aliante_scheda_articolo( $livello = 3 ) {
	$h = 'h' . ( 2 === $livello ? 2 : 3 );
	?>
	<li class="scheda-art">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'aliante-scheda', array( 'alt' => '', 'loading' => 'lazy' ) );
		} else {
			echo '<span class="segnaposto" aria-hidden="true"></span>';
		}
		?>
		<div>
			<<?php echo $h; ?>><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></<?php echo $h; ?>>
			<p class="data"><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( aliante_data_it() ); ?></time></p>
			<p><?php echo esc_html( aliante_estratto( null, 30 ) ); ?></p>
		</div>
	</li>
	<?php
}

/** True se l'immagine in evidenza compare già nel testo dell'articolo. */
function aliante_copertina_nel_testo( $post = null ) {
	$post = get_post( $post );
	$id   = get_post_thumbnail_id( $post );
	if ( ! $id ) {
		return true;
	}
	$file = get_post_meta( $id, '_wp_attached_file', true );
	if ( ! $file ) {
		return false;
	}
	$base = preg_replace( '/\.\w+$/', '', basename( $file ) );
	return false !== strpos( $post->post_content, $base );
}

/** Dati strutturati per i motori di ricerca. */
function aliante_schema() {
	if ( ! is_front_page() ) {
		return;
	}
	$dati = array(
		'@context' => 'https://schema.org',
		'@type'    => 'NGO',
		'name'     => get_bloginfo( 'name' ),
		'url'      => home_url( '/' ),
		'email'    => aliante_opt( 'email' ),
		'taxID'    => aliante_opt( 'cf' ),
		'sameAs'   => array( aliante_opt( 'facebook' ) ),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $dati ) . "</script>\n";
}
add_action( 'wp_head', 'aliante_schema' );

/** Pagine di servizio da non mostrare negli elenchi di sottopagine. */
function aliante_pagina_elencabile( $p ) {
	return 'publish' === $p->post_status
		&& ! in_array( $p->post_name, array( 'grazie-per-aver-donato', 'prova', 'pagina-di-esempio' ), true );
}
