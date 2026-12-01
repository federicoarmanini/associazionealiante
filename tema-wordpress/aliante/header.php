<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#16324F">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php
aliante_gtm_body();
if ( function_exists( 'wp_body_open' ) ) {
	wp_body_open();
}
?>
<a class="salta" href="#contenuto"><?php esc_html_e( 'Vai al contenuto', 'aliante' ); ?></a>

<header class="testata">
	<div class="wrap">
		<a class="marchio" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php
			$logo = get_theme_mod( 'custom_logo' );
			if ( $logo ) {
				echo wp_get_attachment_image( $logo, 'medium', false, array( 'alt' => '' ) );
			} else {
				echo '<img src="' . esc_url( home_url( '/wp-content/uploads/2024/03/Aliante-25-logo.jpg' ) ) . '" alt="" height="48">';
			}
			?>
			<span><?php echo preg_replace( '/\s+/u', '<br>', esc_html( get_bloginfo( 'name' ) ), 1 ); // phpcs:ignore -- testo già sanificato. ?></span>
		</a>

		<button class="menu-btn" type="button" aria-expanded="false" aria-controls="menu">
			<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
			<?php esc_html_e( 'Menu', 'aliante' ); ?>
		</button>

		<nav class="nav" id="menu" aria-label="<?php esc_attr_e( 'Menu principale', 'aliante' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'main_nav',
				'container'      => false,
				'items_wrap'     => '<ul>%3$s</ul>',
				'depth'          => 2,
				'walker'         => new Aliante_Walker_Menu(),
				'fallback_cb'    => 'aliante_menu_di_riserva',
			) );
			?>
		</nav>
	</div>
</header>
