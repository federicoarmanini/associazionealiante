<footer>
	<div class="wrap">
		<div class="piede">
			<div>
				<h2><?php esc_html_e( "Associazione di volontariato L'Aliante", 'aliante' ); ?></h2>
				<p>
					<?php echo esc_html__( 'Sede legale:', 'aliante' ) . ' ' . esc_html( str_replace( "\n", ', ', aliante_opt( 'sede_legale' ) ) ); ?><br>
					<?php echo esc_html__( 'Sede operativa:', 'aliante' ) . ' ' . esc_html( str_replace( "\n", ', ', aliante_opt( 'sede_operativa' ) ) ); ?><br>
					<?php echo esc_html( 'CF ' . aliante_opt( 'cf' ) ); ?>
				</p>
			</div>
			<div>
				<h2><?php esc_html_e( 'Contatti', 'aliante' ); ?></h2>
				<ul>
					<li><a href="mailto:<?php echo esc_attr( aliante_opt( 'email' ) ); ?>"><?php echo esc_html( aliante_opt( 'email' ) ); ?></a></li>
					<?php if ( aliante_opt( 'cellulare' ) ) : ?>
					<li><a href="<?php echo esc_attr( aliante_tel( aliante_opt( 'cellulare' ) ) ); ?>"><?php echo esc_html( aliante_opt( 'cellulare' ) ); ?></a></li>
					<?php endif; ?>
					<li><a href="<?php echo esc_url( aliante_pagina( 'contatti' ) ); ?>"><?php esc_html_e( 'Tutti i contatti', 'aliante' ); ?></a></li>
					<?php if ( aliante_opt( 'facebook' ) ) : ?>
					<li><a class="fb" href="<?php echo esc_url( aliante_opt( 'facebook' ) ); ?>" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13.5 21v-7.5h2.5l.4-3h-2.9V8.6c0-.9.3-1.4 1.5-1.4h1.5V4.5c-.3 0-1.2-.1-2.2-.1-2.2 0-3.7 1.3-3.7 3.8v2.3H8v3h2.6V21z"/></svg><?php esc_html_e( 'Seguici su Facebook', 'aliante' ); ?></a></li>
					<?php endif; ?>
				</ul>
			</div>
			<div>
				<h2><?php esc_html_e( 'Trasparenza', 'aliante' ); ?></h2>
				<ul>
					<li><a href="<?php echo esc_url( aliante_pagina( 'amministrazione-trasparente' ) ); ?>"><?php esc_html_e( 'Amministrazione trasparente', 'aliante' ); ?></a></li>
					<?php if ( aliante_opt( 'statuto' ) ) : ?>
					<li><a href="<?php echo esc_url( aliante_url( aliante_opt( 'statuto' ) ) ); ?>"><?php esc_html_e( 'Statuto (PDF)', 'aliante' ); ?></a></li>
					<?php endif; ?>
					<?php if ( aliante_opt( 'privacy' ) ) : ?>
					<li><a href="<?php echo esc_url( aliante_url( aliante_opt( 'privacy' ) ) ); ?>"><?php esc_html_e( 'Privacy policy', 'aliante' ); ?></a></li>
					<?php endif; ?>
				</ul>
			</div>
		</div>
		<p class="sottopiede">© <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php esc_html_e( "Associazione di volontariato L'Aliante", 'aliante' ); ?></p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
