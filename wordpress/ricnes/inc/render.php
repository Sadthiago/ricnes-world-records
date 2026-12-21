<?php
/**
 * Partes dinámicas del sitio. En la página de inicio se ven como bloques «Código corto» ([ricnes_...]):
 * su contenido se edita en las fichas del menú lateral (Diapositivas, Récords, Certificaciones, Aliados COMBOS, Entradas).
 */

defined( 'ABSPATH' ) || exit;

function ricnes_icon( $name, $class = 'ico' ) {
	$i = array(
		'facebook'  => array( 'fill', '<path d="M14 8h3V4h-3a4 4 0 0 0-4 4v2H8v4h2v8h4v-8h3l1-4h-4V8.5c0-.3.2-.5.5-.5z"/>' ),
		'instagram' => array( '', '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".6" fill="currentColor"/>' ),
		'youtube'   => array( 'fill', '<path d="M22 8.2a3 3 0 0 0-2.1-2.1C18 5.6 12 5.6 12 5.6s-6 0-7.9.5A3 3 0 0 0 2 8.2 31 31 0 0 0 1.6 12 31 31 0 0 0 2 15.8a3 3 0 0 0 2.1 2.1c1.9.5 7.9.5 7.9.5s6 0 7.9-.5a3 3 0 0 0 2.1-2.1c.4-1.2.4-3.8.4-3.8s0-2.6-.4-3.8zM10 15V9l5.2 3z"/>' ),
		'tiktok'    => array( 'fill', '<path d="M16.5 3c.4 2.2 1.8 3.6 4 3.9v3.2a7.6 7.6 0 0 1-4-1.2v6.3A6 6 0 1 1 10.4 9.2v3.3a2.8 2.8 0 1 0 2.9 2.8V3z"/>' ),
		'pin'       => array( '', '<path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>' ),
		'doc'       => array( '', '<rect x="4" y="3" width="18" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/>' ),
		'mail'      => array( '', '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>' ),
		'user'      => array( '', '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/>' ),
		'gift'      => array( '', '<path d="M20 12v8H4v-8M2 7h20v5H2zM12 22V7M12 7H8a2.5 2.5 0 1 1 0-5c3 0 4 5 4 5zM12 7h4a2.5 2.5 0 1 0 0-5c-3 0-4 5-4 5z"/>' ),
		'menu'      => array( '', '<path d="M4 6h16M4 12h16M4 18h16"/>' ),
		'search'    => array( '', '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>' ),
		'prev'      => array( '', '<path d="m15 18-6-6 6-6"/>' ),
		'next'      => array( '', '<path d="m9 18 6-6-6-6"/>' ),
		'home'      => array( '', '<path d="M3 11l9-7 9 7v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>' ),
		'trophy'    => array( '', '<path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0zM7 6H4a3 3 0 0 0 3 4M17 6h3a3 3 0 0 1-3 4"/>' ),
	);
	if ( ! isset( $i[ $name ] ) ) {
		return '';
	}
	$cls = trim( $class . ( 'fill' === $i[ $name ][0] ? ' fill' : '' ) );
	return '<svg class="' . esc_attr( $cls ) . '" viewBox="0 0 24 24" aria-hidden="true">' . $i[ $name ][1] . '</svg>';
}

function ricnes_wa_svg() {
	return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8s-.4-.1-.6.1-.7.8-.8 1-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.3-.4.7-1.4.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6a2.7 2.7 0 0 0 1.8-1.3 2.2 2.2 0 0 0 .2-1.3c-.1-.1-.3-.2-.5-.3z"/></svg>';
}

/** Enlaces de las redes configuradas. */
function ricnes_social_links() {
	$out = '';
	$labels = array( 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'tiktok' => 'TikTok' );
	foreach ( $labels as $k => $label ) {
		$url = ricnes_opt( $k );
		if ( $url ) {
			$out .= '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener" title="' . esc_attr( $label ) . '" aria-label="' . esc_attr( $label ) . '">' . ricnes_icon( $k ) . '</a>';
		}
	}
	return $out;
}

/** Convierte "#ancla" en un enlace que funciona también fuera del inicio. */
function ricnes_link( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}
	if ( '#' === $url[0] ) {
		return is_front_page() ? $url : home_url( '/' ) . $url;
	}
	return $url;
}

function ricnes_img( $id, $size = 'large', $attr = array() ) {
	return $id ? wp_get_attachment_image( (int) $id, $size, false, $attr ) : '';
}

/* ---------- Diapositivas ---------- */
add_shortcode( 'ricnes_slider', function () {
	$slides = get_posts( array( 'post_type' => 'ricnes_slide', 'numberposts' => 12, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
	if ( ! $slides ) {
		return '';
	}
	ob_start();
	echo '<section class="slider" id="inicio" aria-roledescription="carrusel" aria-label="Destacados"><div class="slides">';
	foreach ( $slides as $n => $s ) {
		$m      = function ( $k ) use ( $s ) { return ricnes_meta( $s->ID, $k ); };
		$estilo = $m( 'estilo' ) ? $m( 'estilo' ) : 's1';
		$red    = in_array( $estilo, array( 's5' ), true );
		$tag    = 0 === $n ? 'h1' : 'h2';
		printf( '<div class="slide %s%s" aria-roledescription="diapositiva"%s><div class="wrap"><div class="slide-copy">', esc_attr( $estilo ), 0 === $n ? ' on' : '', 0 === $n ? '' : ' aria-hidden="true"' );
		if ( $m( 'eyebrow' ) ) {
			printf( '<p class="eyebrow"%s>%s</p>', $red ? ' style="color:var(--red)"' : '', esc_html( $m( 'eyebrow' ) ) );
		}
		printf( '<%1$s><span class="%2$s">%3$s</span>%4$s</%1$s>', $tag, $red ? 'red-text' : 'gold-text', esc_html( get_the_title( $s ) ), $m( 'sub' ) ? '<span class="sm">' . esc_html( $m( 'sub' ) ) . '</span>' : '' );
		if ( $m( 'texto' ) ) {
			printf( '<p class="%s">%s</p>', $m( 'sello' ) ? 'motto' : 'lead', esc_html( $m( 'texto' ) ) );
		}
		echo '<div class="slide-ctas">';
		if ( $m( 'b1_txt' ) ) {
			printf( '<a class="btn %s" href="%s">%s</a>', $red ? 'btn-red' : 'btn-gold', esc_url( ricnes_link( $m( 'b1_url' ) ) ), esc_html( $m( 'b1_txt' ) ) );
		}
		if ( $m( 'b2_txt' ) ) {
			printf( '<a class="btn btn-line" href="%s">%s</a>', esc_url( ricnes_link( $m( 'b2_url' ) ) ), esc_html( $m( 'b2_txt' ) ) );
		}
		echo '</div></div>';
		$thumb = get_post_thumbnail_id( $s );
		if ( $m( 'sello' ) ) {
			echo '<div class="slide-art" aria-hidden="true"><div class="seal"><div class="ring"></div><div class="ring r2"></div><svg viewBox="0 0 300 300"><defs><path id="circ' . (int) $s->ID . '" d="M150,150 m-132,0 a132,132 0 1,1 264,0 a132,132 0 1,1 -264,0"/></defs><text><textPath href="#circ' . (int) $s->ID . '">★ RÉCORDS MUNDIALES · NACIONALES · REGIONALES ★ TU HUELLA SOCIAL EN TU TIERRA NATAL </textPath></text></svg>' . ricnes_img( $thumb, 'large', array( 'alt' => '' ) ) . '</div></div>';
		} elseif ( $thumb ) {
			echo '<div class="slide-art">' . ricnes_img( $thumb, 'large', array( 'class' => 'poster' ) ) . '</div>';
		}
		echo '</div></div>';
	}
	echo '</div>';
	if ( count( $slides ) > 1 ) {
		echo '<button class="sl-arrow sl-prev" type="button" aria-label="Anterior">' . ricnes_icon( 'prev' ) . '</button><button class="sl-arrow sl-next" type="button" aria-label="Siguiente">' . ricnes_icon( 'next' ) . '</button><div class="sl-dots" role="tablist" aria-label="Elegir diapositiva"></div>';
	}
	echo '</section>';
	return ob_get_clean();
} );

/* ---------- Cinta roja ---------- */
add_shortcode( 'ricnes_cinta', function () {
	$items = array_filter( array_map( 'trim', explode( "\n", ricnes_opt( 'cinta' ) ) ) );
	if ( ! $items ) {
		return '';
	}
	$row = '';
	foreach ( $items as $t ) {
		$row .= '<span>' . esc_html( $t ) . '</span>';
	}
	return '<div class="ticker" aria-hidden="true"><div class="ticker-track">' . $row . $row . '</div></div>';
} );

/* ---------- Certificaciones ---------- */
add_shortcode( 'ricnes_certificaciones', function () {
	$groups = array(
		'participantes'  => array( 'Participantes', 'Tres categorías para quienes viven el reto. Cada una sube por niveles Plata, Oro y Platino.' ),
		'patrocinadores' => array( 'Patrocinadores', 'Van aparte. Tres alcances para marcas, empresas e instituciones que respaldan los récords.' ),
	);
	ob_start();
	echo '<div class="cert-groups">';
	foreach ( $groups as $g => $head ) {
		$certs = get_posts( array( 'post_type' => 'ricnes_cert', 'numberposts' => 30, 'orderby' => 'menu_order', 'order' => 'ASC', 'meta_key' => '_ricnes_grupo', 'meta_value' => $g ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( ! $certs ) {
			continue;
		}
		printf( '<div><div class="cg-head"><h3>%s</h3><p>%s</p></div><div class="prods prods-3">', esc_html( $head[0] ), esc_html( $head[1] ) );
		foreach ( $certs as $c ) {
			$m     = function ( $k ) use ( $c ) { return ricnes_meta( $c->ID, $k ); };
			$item  = get_the_title( $c ) . ( $m( 'precio' ) ? ' (' . $m( 'precio' ) . ' ' . $m( 'nota' ) . ')' : '' );
			$item  = ( 'patrocinadores' === $g ? 'Patrocinio ' : 'Certificación ' ) . trim( $item );
			$color = $m( 'color' );
			printf( '<article class="prod np%s"><div class="pb">', $color ? ' sponsor ' . esc_attr( $color ) : '' );
			printf( '<span class="kind">%s</span><h3>%s</h3><p>%s</p>', esc_html( $m( 'etiqueta' ) ), esc_html( get_the_title( $c ) ), esc_html( $m( 'texto' ) ) );
			if ( $m( 'precio' ) ) {
				printf( '<p class="price">%s<small>%s</small></p>', esc_html( $m( 'precio' ) ), esc_html( $m( 'nota' ) ) );
			} else {
				echo '<p class="price ask">Cotizar</p>';
			}
			echo '<div class="acts2">';
			if ( $m( 'enlace' ) ) {
				printf( '<a class="btn btn-gold btn-sm" href="%s" target="_blank" rel="noopener">Pagar</a>', esc_url( $m( 'enlace' ) ) );
			} else {
				printf( '<button class="btn btn-gold btn-sm" type="button" data-pay="%s">Pagar</button>', esc_attr( $item ) );
			}
			printf( '<button class="btn btn-line btn-sm" type="button" data-wa="%s">WhatsApp</button></div></div></article>', esc_attr( $item ) );
		}
		echo '</div></div>';
	}
	echo '</div>';
	return ob_get_clean();
} );

/* ---------- Récords insignia ---------- */
add_shortcode( 'ricnes_records', function () {
	$recs = get_posts( array( 'post_type' => 'ricnes_record', 'numberposts' => 20, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
	if ( ! $recs ) {
		return '';
	}
	ob_start();
	echo '<div class="records">';
	foreach ( $recs as $r ) {
		$m     = function ( $k ) use ( $r ) { return ricnes_meta( $r->ID, $k ); };
		$forma = array( 'cuadrada' => ' sq', 'natural' => ' nat' );
		$cls   = isset( $forma[ $m( 'forma' ) ] ) ? $forma[ $m( 'forma' ) ] : '';
		printf( '<article class="record"%s><div class="record-media">', $m( 'ancla' ) ? ' id="' . esc_attr( sanitize_title( $m( 'ancla' ) ) ) . '"' : '' );
		echo ricnes_img( get_post_thumbnail_id( $r ), 'large', array( 'class' => 'main' . $cls ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo ricnes_img( $m( 'insignia' ), 'medium', array( 'class' => 'badge' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo '</div><div class="record-copy">';
		if ( $m( 'numero' ) ) {
			printf( '<p class="reg-no">%s</p>', esc_html( $m( 'numero' ) ) );
		}
		printf( '<h3 class="gold-text">%s</h3>', esc_html( get_the_title( $r ) ) );
		if ( $m( 'sub' ) ) {
			printf( '<p class="sub">%s</p>', esc_html( $m( 'sub' ) ) );
		}
		if ( $m( 'texto' ) ) {
			printf( '<p class="lead">%s</p>', esc_html( $m( 'texto' ) ) );
		}
		$facts = '';
		for ( $i = 1; $i <= 3; $i++ ) {
			if ( $m( "d{$i}_v" ) ) {
				$facts .= sprintf( '<div><b>%s</b><span>%s</span></div>', esc_html( $m( "d{$i}_v" ) ), esc_html( $m( "d{$i}_t" ) ) );
			}
		}
		if ( $facts ) {
			echo '<div class="facts">' . $facts . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		$pts = array_filter( array_map( 'trim', explode( "\n", $m( 'puntos' ) ) ) );
		if ( $pts ) {
			echo '<ul>';
			foreach ( $pts as $p ) {
				echo '<li>' . esc_html( $p ) . '</li>';
			}
			echo '</ul>';
		}
		echo '</div></article>';
	}
	echo '</div>';
	return ob_get_clean();
} );

/* ---------- COMBOS: aliados ---------- */
add_shortcode( 'ricnes_combos', function ( $atts ) {
	$atts   = shortcode_atts( array( 'imagen' => '' ), $atts );
	$allies = get_posts( array( 'post_type' => 'ricnes_aliado', 'numberposts' => 200, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
	$terms  = get_terms( array( 'taxonomy' => 'ricnes_rubro', 'hide_empty' => true, 'orderby' => 'term_id' ) );
	$icons  = ricnes_ally_icons();
	ob_start();
	echo '<div class="combos-wrap"><aside class="side"><h4>Categorías</h4><ul id="ally-filter"><li><button type="button" class="on" data-f="all">Todos</button></li>';
	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $t ) {
			printf( '<li><button type="button" data-f="%s">%s</button></li>', esc_attr( $t->slug ), esc_html( $t->name ) );
		}
	}
	echo '</ul>';
	echo ricnes_img( (int) $atts['imagen'], 'medium', array( 'class' => 'side-logo', 'alt' => 'Escudo COMBOS RICNES, el regalo ideal' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	echo '</aside><div><div class="combo-grid" id="ally-grid">';
	foreach ( $allies as $a ) {
		$m     = function ( $k ) use ( $a ) { return ricnes_meta( $a->ID, $k ); };
		$slugs = wp_get_post_terms( $a->ID, 'ricnes_rubro', array( 'fields' => 'slugs' ) );
		$slugs = is_wp_error( $slugs ) ? array() : $slugs;
		printf( '<article class="ally" data-c="%s"><div class="ai">', esc_attr( implode( ' ', $slugs ) ) );
		if ( has_post_thumbnail( $a ) ) {
			echo get_the_post_thumbnail( $a, 'medium', array( 'class' => 'ally-logo', 'alt' => esc_attr( get_the_title( $a ) ) ) );
		} else {
			$ic = isset( $icons[ $m( 'icono' ) ] ) ? $icons[ $m( 'icono' ) ][1] : $icons['torta'][1];
			echo '<svg viewBox="0 0 48 48" aria-hidden="true">' . $ic . '</svg>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		printf( '</div><div class="ab"><small>%s</small><b>%s</b><span>%s</span></div>', esc_html( $m( 'etiqueta' ) . ( $m( 'ciudad' ) ? ' · ' . $m( 'ciudad' ) : '' ) ), esc_html( get_the_title( $a ) ), esc_html( $m( 'texto' ) ) );
		if ( $m( 'enlace' ) ) {
			printf( '<a href="%s" target="_blank" rel="noopener">Ver aliado <span>»</span></a>', esc_url( $m( 'enlace' ) ) );
		} else {
			printf( '<a href="%s">Ser aliado <span>»</span></a>', esc_url( ricnes_link( '#contacto' ) ) );
		}
		echo '</article>';
	}
	echo '</div><div class="combo-formula"><span>Tu torta</span><em>+</em><span>Tu membresía</span><em>+</em><span>Tu videoclip</span><em>=</em><span class="hl">Tu COMBO RICNES</span></div></div></div>';
	return ob_get_clean();
} );

/* ---------- Formulario de corresponsales ---------- */
add_shortcode( 'ricnes_inscripcion', function () {
	$wa = ricnes_opt( 'wa_principal' );
	ob_start();
	?>
	<form class="form" id="join" novalidate>
		<h4>Inscríbete como corresponsal</h4>
		<div class="row">
			<label for="f-name">Nombre<input id="f-name" name="name" autocomplete="name" required></label>
			<label for="f-cat">Categoría<select id="f-cat" name="cat"><option>Participante</option><option selected>Promotor</option><option>Protagonista</option><option>Patrocinador</option></select></label>
		</div>
		<div class="row">
			<label for="f-city">Ciudad natal<input id="f-city" name="city" autocomplete="address-level2" required></label>
			<label for="f-country">País<input id="f-country" name="country" autocomplete="country-name" required></label>
		</div>
		<label for="f-reto">Récord de interés<select id="f-reto" name="reto"><option>Reto 21 · Todo el año</option><option>TOGA'DOM · Grados</option><option>Rumba World Challenge</option><option>Mundial Multicolor · Dic 21–23</option><option>Certificar mi evento</option><option>COMBOS RICNES · Ser aliado</option></select></label>
		<p class="err" id="f-err" role="alert"></p>
		<button class="btn btn-red" type="submit">Enviar por WhatsApp</button>
		<p class="hint">Se abre WhatsApp con tu mensaje listo para enviar al <?php echo esc_html( $wa ); ?>.</p>
	</form>
	<?php
	return ob_get_clean();
} );

/* ---------- Noticias ---------- */
function ricnes_post_card( WP_Post $p ) {
	$cats = get_the_category( $p->ID );
	$cat  = $cats ? $cats[0]->name : '';
	$tag  = get_post_meta( $p->ID, '_ricnes_fecha', true );
	$tag  = $tag ? $tag : get_the_date( 'M j · Y', $p );
	ob_start();
	?>
	<article class="post">
		<a class="ph" href="<?php echo esc_url( get_permalink( $p ) ); ?>" tabindex="-1" aria-hidden="true">
			<?php echo get_the_post_thumbnail( $p, 'large' ); ?>
			<?php if ( $cat ) : ?><span class="cat-tag"><?php echo esc_html( $cat ); ?></span><?php endif; ?>
			<span class="date"><?php echo esc_html( function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $tag ) : strtoupper( $tag ) ); ?></span>
		</a>
		<div class="pb">
			<p class="by">Por <?php echo esc_html( get_post_meta( $p->ID, '_ricnes_por', true ) ? get_post_meta( $p->ID, '_ricnes_por', true ) : get_bloginfo( 'name' ) ); ?></p>
			<h3><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a></h3>
			<p><?php echo esc_html( wp_trim_words( get_the_excerpt( $p ), 34 ) ); ?></p>
		</div>
	</article>
	<?php
	return ob_get_clean();
}

add_shortcode( 'ricnes_noticias', function ( $atts ) {
	$atts  = shortcode_atts( array( 'cantidad' => 3 ), $atts );
	$posts = get_posts( array( 'numberposts' => max( 1, (int) $atts['cantidad'] ) ) );
	if ( ! $posts ) {
		return '<p class="mute">Pronto publicaremos las primeras noticias.</p>';
	}
	$out = '<div class="news">';
	foreach ( $posts as $p ) {
		$out .= ricnes_post_card( $p );
	}
	return $out . '</div>';
} );

/* ---------- Contacto ---------- */
add_shortcode( 'ricnes_contacto', function () {
	ob_start();
	echo '<div class="contact-grid"><div class="contact-info">';
	foreach ( ricnes_contacts() as $i => $c ) {
		printf(
			'<div class="ccard"><span class="k">%1$s</span><span class="v" id="c-wa%2$d">%3$s</span>%4$s<div class="acts"><a class="mini" href="https://wa.me/%5$s" target="_blank" rel="noopener">Abrir chat</a><button class="mini" data-copy="c-wa%2$d" type="button">Copiar</button></div></div>',
			esc_html( $c['titulo'] ),
			(int) $i,
			esc_html( $c['tel'] ),
			$c['nombre'] ? '<span class="who">' . esc_html( $c['nombre'] ) . '</span>' : '',
			esc_attr( $c['wa'] )
		);
	}
	foreach ( array( 'email' => 'Correo RICNES', 'email2' => 'Correo Familia Desafío 21USA' ) as $k => $label ) {
		if ( ricnes_opt( $k ) ) {
			printf( '<div class="ccard"><span class="k">%1$s</span><a class="v" id="c-%2$s" href="mailto:%3$s">%3$s</a><div class="acts"><button class="mini" data-copy="c-%2$s" type="button">Copiar</button></div></div>', esc_html( $label ), esc_attr( $k ), esc_html( ricnes_opt( $k ) ) );
		}
	}
	$redes = '';
	foreach ( array( 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'tiktok' => 'TikTok' ) as $k => $label ) {
		if ( ricnes_opt( $k ) ) {
			$redes .= '<a class="mini" href="' . esc_url( ricnes_opt( $k ) ) . '" target="_blank" rel="noopener">' . esc_html( $label ) . '</a>';
		}
	}
	if ( $redes ) {
		echo '<div class="ccard wide"><span class="k">Redes · Familia Desafío 21 USA</span><div class="acts">' . $redes . '</div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	?>
	</div>
	<form class="form" id="contact-form" novalidate>
		<h4>Escríbenos</h4>
		<label for="c-name">Tu nombre<input id="c-name" name="name" autocomplete="name" required></label>
		<label for="c-motive">Motivo<select id="c-motive" name="motive"><option>Certificar un récord</option><option>Ser aliado COMBOS RICNES</option><option>Patrocinar un récord</option><option>Ser corresponsal en mi ciudad</option><option>Postular al Ranking 21</option><option>Confirmar un pago</option><option>Prensa y alianzas institucionales</option><option>Otro</option></select></label>
		<label for="c-msg">Mensaje<textarea id="c-msg" name="msg" rows="4" required placeholder="Cuéntanos tu evento, ciudad y fecha"></textarea></label>
		<p class="err" id="c-err" role="alert"></p>
		<button class="btn btn-gold" type="submit">Enviar por WhatsApp</button>
		<p class="hint">Se abre WhatsApp con tu mensaje listo para enviar.</p>
	</form>
	</div>
	<?php
	return ob_get_clean();
} );

/* ---------- Videos: tarjetas de redes ---------- */
add_shortcode( 'ricnes_redes', function () {
	$cards = array(
		'youtube'   => array( 'yt', 'YouTube', 'Videos de los retos y récords.', 'Ver canal' ),
		'facebook'  => array( 'fb', 'Facebook', 'Transmisiones y eventos.', 'Ver página' ),
		'instagram' => array( 'ig', 'Instagram', 'Reels, retos y ofertas.', 'Ver perfil' ),
	);
	$out = '';
	foreach ( $cards as $k => $c ) {
		if ( ! ricnes_opt( $k ) ) {
			continue;
		}
		$out .= sprintf( '<a class="vid %s" href="%s" target="_blank" rel="noopener"><span class="vt">%s</span><span class="vb"><b>%s</b><span>%s</span><span class="link-more">%s</span></span></a>', esc_attr( $c[0] ), esc_url( ricnes_opt( $k ) ), ricnes_icon( $k ), esc_html( $c[1] ), esc_html( $c[2] ), esc_html( $c[3] ) );
	}
	return $out ? '<div class="vids">' . $out . '</div>' : '';
} );

/* ---------- Diálogo de pago (en el pie de todas las páginas) ---------- */
function ricnes_pay_dialog() {
	$rows = array(
		array( 'PayPal', 'Tarjeta o saldo PayPal · Estados Unidos y el mundo', ricnes_opt( 'pay_paypal' ), 'link' ),
		array( 'Wompi', 'Tarjeta, PSE, Nequi y Bancolombia · Colombia', ricnes_opt( 'pay_wompi' ), 'link' ),
		array( 'Zelle', 'Transferencia en Estados Unidos', ricnes_opt( 'pay_zelle' ), 'text' ),
		array( 'Nequi', 'Transferencia en Colombia', ricnes_opt( 'pay_nequi' ), 'text' ),
	);
	echo '<dialog class="pay" id="pay" aria-labelledby="pay-title"><div class="pay-in"><div class="pay-top"><div><p class="eyebrow">Pago en línea</p><h3 id="pay-title">Elige cómo pagar</h3></div><button class="x" type="button" data-close aria-label="Cerrar">✕</button></div><p class="pay-what" id="pay-what"></p><ul class="pay-list">';
	foreach ( $rows as $r ) {
		if ( 'link' === $r[3] ) {
			$right = $r[2] ? '<a class="btn btn-gold btn-sm r" href="' . esc_url( $r[2] ) . '" target="_blank" rel="noopener">Pagar</a>' : '<span class="r pending">Enlace por configurar</span>';
			$small = $r[1];
		} else {
			$right = $r[2] ? '' : '<span class="r pending">Datos por confirmar</span>';
			$small = $r[1] . ( $r[2] ? ' · ' . $r[2] : '' );
		}
		printf( '<li><b>%s</b><small>%s</small>%s</li>', esc_html( $r[0] ), esc_html( $small ), $right ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</ul><button class="btn btn-red" type="button" id="pay-wa">Enviar comprobante por WhatsApp</button><p class="pay-note">Los pagos se hacen en la página segura de cada pasarela. RICNES no ve ni guarda datos de tarjetas.</p></div></dialog>';
}

/* ---------- Menú: respaldo si aún no se ha creado ---------- */
function ricnes_menu_fallback() {
	$items = array( '#inicio' => 'Inicio', '#quienes' => 'Quiénes somos', '#records' => 'Récords', '#certificaciones' => 'Certificaciones', '#combos' => 'Combos RICNES', '#alianza' => 'Alianza internacional', '#corresponsales' => 'Corresponsales', '#noticias' => 'Noticias', '#contacto' => 'Contacto' );
	echo '<ul id="menu">';
	foreach ( $items as $h => $t ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( ricnes_link( $h ) ), esc_html( $t ) );
	}
	echo '</ul>';
}

/* En otras páginas, los enlaces del menú tipo #ancla apuntan al inicio. */
add_filter( 'nav_menu_link_attributes', function ( $atts ) {
	if ( ! empty( $atts['href'] ) && '#' === $atts['href'][0] && strlen( $atts['href'] ) > 1 ) {
		$atts['href'] = ricnes_link( $atts['href'] );
	}
	return $atts;
} );
