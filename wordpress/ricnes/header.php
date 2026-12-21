<?php defined( 'ABSPATH' ) || exit; ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#contenido">Saltar al contenido</a>
<?php
$ricnes_promo = array_pad( array_map( 'trim', explode( '|', ricnes_opt( 'promo' ) ) ), 4, '' );
?>
<div class="topbar">
	<div class="wrap">
		<div class="tb-links">
			<a href="<?php echo esc_url( ricnes_link( '#corresponsales' ) ); ?>"><?php echo ricnes_icon( 'pin' ); // phpcs:ignore ?>Encuentra un corresponsal</a>
			<a href="<?php echo esc_url( ricnes_link( '#certificaciones' ) ); ?>"><?php echo ricnes_icon( 'doc' ); // phpcs:ignore ?>Registra tu evento</a>
			<a href="<?php echo esc_url( ricnes_link( '#contacto' ) ); ?>"><?php echo ricnes_icon( 'mail' ); // phpcs:ignore ?>Enviar mensaje</a>
		</div>
		<?php if ( $ricnes_promo[0] || $ricnes_promo[1] ) : ?>
		<p class="tb-promo"><span class="star">★</span><b><?php echo esc_html( $ricnes_promo[0] ); ?></b> <span class="mute"><?php echo esc_html( $ricnes_promo[1] ); ?></span>
			<?php if ( $ricnes_promo[2] ) : ?><a href="<?php echo esc_url( ricnes_link( $ricnes_promo[3] ? $ricnes_promo[3] : '#inicio' ) ); ?>"><?php echo esc_html( $ricnes_promo[2] ); ?></a><?php endif; ?>
		</p>
		<?php endif; ?>
		<div class="tb-social" aria-label="Redes sociales"><?php echo ricnes_social_links(); // phpcs:ignore ?></div>
	</div>
</div>

<header class="site-head" id="site-head">
	<div class="head-main">
		<div class="wrap">
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php
				$ricnes_logo = get_theme_mod( 'custom_logo' );
				echo $ricnes_logo ? wp_get_attachment_image( $ricnes_logo, 'medium', false, array( 'alt' => '' ) ) : '<img src="' . esc_url( RICNES_URI . '/assets/img/escudo.webp' ) . '" alt="" width="58" height="48">';
				?>
				<span>RICNES<small>World Records</small></span>
			</a>
			<div class="head-actions">
				<a class="btn btn-gold btn-sm" href="<?php echo esc_url( ricnes_link( '#certificaciones' ) ); ?>">Certifica tu récord</a>
				<a class="acc" href="<?php echo esc_url( ricnes_link( '#corresponsales' ) ); ?>"><?php echo ricnes_icon( 'user' ); // phpcs:ignore ?><u>Soy corresponsal / Registrarme</u></a>
				<a class="icon-btn" href="<?php echo esc_url( ricnes_link( '#combos' ) ); ?>" title="COMBOS RICNES"><?php echo ricnes_icon( 'gift' ); // phpcs:ignore ?><span class="badge">21</span></a>
			</div>
		</div>
	</div>
	<nav class="head-menu" aria-label="Principal">
		<div class="wrap">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'principal',
				'container'      => false,
				'items_wrap'     => '<ul id="menu">%3$s</ul>',
				'depth'          => 1,
				'fallback_cb'    => 'ricnes_menu_fallback',
			) );
			?>
		</div>
	</nav>
	<div class="head-tools">
		<div class="wrap">
			<?php if ( has_nav_menu( 'explorar' ) ) : ?>
			<details class="cat-drop" id="cat-drop">
				<summary><?php echo ricnes_icon( 'menu' ); // phpcs:ignore ?>Explorar por récord</summary>
				<?php wp_nav_menu( array( 'theme_location' => 'explorar', 'container' => false, 'depth' => 1 ) ); ?>
			</details>
			<?php endif; ?>
			<form class="search" id="search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<input id="q" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Buscar récords, certificaciones, combos…" aria-label="Buscar en el sitio">
				<button type="submit" aria-label="Buscar"><?php echo ricnes_icon( 'search' ); // phpcs:ignore ?></button>
			</form>
			<p class="call">Llámanos: <b><?php echo esc_html( ricnes_opt( 'wa_principal' ) ); ?></b></p>
			<span class="cur">$ USD</span>
		</div>
	</div>
</header>
<main id="contenido">
