<?php
/**
 * Menu principale accessibile.
 *
 * Le voci con sottovoci diventano pulsanti che aprono un sottomenu (da mouse,
 * tastiera e touch). La prima voce del sottomenu porta alla pagina principale.
 * La voce che porta a "Sostienici" (o che ha la classe CSS "dona") diventa il
 * pulsante rosso.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Aliante_Walker_Menu extends Walker_Nav_Menu {

	private $genitore = null;

	private static function e_dona( $item ) {
		$classi = is_array( $item->classes ) ? $item->classes : array();
		return in_array( 'dona', $classi, true ) || false !== strpos( $item->url, '/sostienici' );
	}

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$p       = $this->genitore;
		$output .= '<ul class="sotto" id="sm-' . intval( $p->ID ) . '" hidden>';
		$output .= '<li><a href="' . esc_url( $p->url ) . '"' . ( $this->corrente( $p ) ? ' aria-current="page"' : '' ) . '>'
			. esc_html( aliante_maiuscola( wp_strip_all_tags( $p->title ) ) ) . '</a></li>';
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	private function corrente( $item ) {
		$classi = is_array( $item->classes ) ? $item->classes : array();
		return in_array( 'current-menu-item', $classi, true ) || in_array( 'current_page_item', $classi, true );
	}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classi    = is_array( $item->classes ) ? $item->classes : array();
		$figli     = in_array( 'menu-item-has-children', $classi, true );
		$titolo    = esc_html( aliante_maiuscola( wp_strip_all_tags( apply_filters( 'the_title', $item->title, $item->ID ) ) ) );
		$titolo    = rtrim( $titolo, '!' );
		$attuale   = $this->corrente( $item ) ? ' aria-current="page"' : '';
		$classe    = ( 0 === $depth && self::e_dona( $item ) ) ? ' class="dona"' : '';
		$freccia   = '<svg viewBox="0 0 12 12" aria-hidden="true"><path d="M2 4l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>';

		$output .= '<li>';
		if ( 0 === $depth && $figli ) {
			$this->genitore = $item;
			$output        .= '<button type="button" class="voce' . ( $classe ? ' dona' : '' ) . '" aria-expanded="false" aria-controls="sm-' . intval( $item->ID ) . '">'
				. $titolo . ' ' . $freccia . '</button>';
			return;
		}
		$target  = $item->target ? ' target="' . esc_attr( $item->target ) . '" rel="noopener"' : '';
		$output .= '<a href="' . esc_url( $item->url ) . '"' . $classe . $attuale . $target . '>' . $titolo . '</a>';
	}

	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}

/** Se non è ancora assegnato un menu, mostra le pagine principali. */
function aliante_menu_di_riserva() {
	echo '<ul>';
	$pagine = get_pages( array( 'parent' => 0, 'sort_column' => 'menu_order,post_title' ) );
	foreach ( $pagine as $p ) {
		if ( (int) get_option( 'page_on_front' ) === (int) $p->ID ) {
			continue;
		}
		echo '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( aliante_maiuscola( $p->post_title ) ) . '</a></li>';
	}
	echo '</ul>';
}
