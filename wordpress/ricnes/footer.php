<?php
defined( 'ABSPATH' ) || exit;
$ricnes_terms   = get_page_by_path( 'terminos-y-condiciones' );
$ricnes_privacy = (int) get_option( 'wp_page_for_privacy_policy' );
?>
</main>

<footer>
	<div class="wrap">
		<div class="newsletter">
			<div><h3>Recibe las convocatorias</h3><p>Entérate de los próximos récords, convocatorias del 21 de cada mes y beneficios COMBOS.</p></div>
			<form class="nl-form" id="nl-form" novalidate>
				<input id="nl-email" type="email" placeholder="Tu correo electrónico" aria-label="Tu correo electrónico" autocomplete="email">
				<button class="btn btn-red btn-sm" type="submit">Suscribirme</button>
				<p class="nl-msg" id="nl-msg" role="status"></p>
			</form>
			<div class="follow"><b>Síguenos en:</b><div class="tb-social"><?php echo ricnes_social_links(); // phpcs:ignore ?></div></div>
		</div>
		<div class="foot">
			<div class="addr"><h5>Contáctenos</h5>
				<?php foreach ( ricnes_contacts() as $c ) : ?>
					<span><?php echo esc_html( $c['tel'] ); ?></span>
				<?php endforeach; ?>
				<span><?php echo esc_html( ricnes_opt( 'email' ) ); ?></span>
			</div>
			<div><h5>Corresponsales</h5><ul>
				<li><a href="<?php echo esc_url( ricnes_link( '#alianza' ) ); ?>">Alianza internacional</a></li>
				<li><a href="<?php echo esc_url( ricnes_link( '#corresponsales' ) ); ?>">Inscribirme</a></li>
				<li><a href="<?php echo esc_url( ricnes_link( '#certificaciones' ) ); ?>">Certificaciones</a></li>
			</ul></div>
			<div><h5>Sobre nosotros</h5><ul>
				<li><a href="<?php echo esc_url( ricnes_link( '#quienes' ) ); ?>">Quiénes somos</a></li>
				<li><a href="<?php echo esc_url( ricnes_link( '#mision' ) ); ?>">Misión y visión</a></li>
				<li><a href="<?php echo esc_url( ricnes_link( '#historia' ) ); ?>">Historia</a></li>
			</ul></div>
			<div><h5>Récords</h5><ul>
				<li><a href="<?php echo esc_url( ricnes_link( '#reto21' ) ); ?>">Reto 21</a></li>
				<?php foreach ( get_posts( array( 'post_type' => 'ricnes_record', 'numberposts' => 6, 'orderby' => 'menu_order', 'order' => 'ASC' ) ) as $r ) : ?>
					<?php $a = ricnes_meta( $r->ID, 'ancla' ); ?>
					<li><a href="<?php echo esc_url( ricnes_link( $a ? '#' . sanitize_title( $a ) : '#records' ) ); ?>"><?php echo esc_html( get_the_title( $r ) ); ?></a></li>
				<?php endforeach; ?>
				<li><a href="<?php echo esc_url( ricnes_link( '#combos' ) ); ?>">COMBOS RICNES</a></li>
			</ul></div>
			<div><h5>Enlaces rápidos</h5><ul>
				<li><a href="<?php echo esc_url( ricnes_link( '#videos' ) ); ?>">Videos y ofertas</a></li>
				<?php if ( get_option( 'page_for_posts' ) ) : ?><li><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>">Todas las noticias</a></li><?php endif; ?>
				<?php if ( $ricnes_terms ) : ?><li><a href="<?php echo esc_url( get_permalink( $ricnes_terms ) ); ?>">Términos y condiciones</a></li><?php endif; ?>
				<?php if ( $ricnes_privacy && 'publish' === get_post_status( $ricnes_privacy ) ) : ?><li><a href="<?php echo esc_url( get_permalink( $ricnes_privacy ) ); ?>">Política de tratamiento de datos</a></li><?php endif; ?>
			</ul></div>
			<p class="about-f"><?php echo esc_html( ricnes_opt( 'pie_texto' ) ); ?></p>
		</div>
		<div class="legal-line">
			<span>Copyright © <?php echo esc_html( gmdate( 'Y' ) ); ?> <span class="em"><?php bloginfo( 'name' ); ?></span>. Todos los derechos reservados.</span>
			<a class="to-top" href="#site-head">Ir arriba</a>
			<span class="r"><?php if ( $ricnes_privacy && 'publish' === get_post_status( $ricnes_privacy ) ) : ?><a href="<?php echo esc_url( get_permalink( $ricnes_privacy ) ); ?>">Política de privacidad</a><?php endif; ?></span>
		</div>
	</div>
</footer>

<?php if ( ricnes_opt( 'wa_principal' ) ) : ?>
<a class="wa-float" href="https://wa.me/<?php echo esc_attr( ricnes_digits( ricnes_opt( 'wa_principal' ) ) ); ?>" target="_blank" rel="noopener" aria-label="Escríbenos por WhatsApp"><?php echo ricnes_wa_svg(); // phpcs:ignore ?></a>
<?php endif; ?>

<?php ricnes_pay_dialog(); ?>

<nav class="mob-bar" aria-label="Accesos rápidos">
	<a href="<?php echo esc_url( ricnes_link( '#inicio' ) ); ?>"><?php echo ricnes_icon( 'home' ); // phpcs:ignore ?>Inicio</a>
	<a href="<?php echo esc_url( ricnes_link( '#records' ) ); ?>"><?php echo ricnes_icon( 'trophy' ); // phpcs:ignore ?>Récords</a>
	<a href="<?php echo esc_url( ricnes_link( '#certificaciones' ) ); ?>"><?php echo ricnes_icon( 'doc' ); // phpcs:ignore ?>Certificar</a>
	<a href="<?php echo esc_url( ricnes_link( '#contacto' ) ); ?>"><?php echo ricnes_icon( 'mail' ); // phpcs:ignore ?>Contacto</a>
</nav>
<?php wp_footer(); ?>
</body>
</html>
