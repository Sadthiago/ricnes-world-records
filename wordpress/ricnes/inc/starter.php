<?php
/**
 * Contenido inicial. Al activar el tema en un WordPress nuevo se crea todo el sitio de la muestra:
 * imágenes en la Biblioteca de medios, páginas (Inicio, Noticias, legales), fichas, noticias y menús.
 * Si el sitio ya tenía una portada, no se toca nada y aparece un aviso con un botón para cargarlo a mano.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_switch_theme', function () {
	if ( ! get_option( 'ricnes_starter_done' ) && 'posts' === get_option( 'show_on_front' ) ) {
		ricnes_starter_run();
	}
} );

add_action( 'admin_notices', function () {
	if ( get_option( 'ricnes_starter_done' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$url = wp_nonce_url( admin_url( 'admin-post.php?action=ricnes_starter' ), 'ricnes_starter' );
	echo '<div class="notice notice-info"><p><strong>RICNES:</strong> el contenido de muestra (inicio, récords, certificaciones, aliados y noticias) aún no está cargado. <a class="button button-primary" href="' . esc_url( $url ) . '">Cargar contenido de muestra</a></p></div>';
} );

add_action( 'admin_post_ricnes_starter', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'ricnes_starter' ) ) {
		wp_die( 'No permitido.' );
	}
	ricnes_starter_run();
	wp_safe_redirect( admin_url( 'edit.php?post_type=page' ) );
	exit;
} );

/** Sube las imágenes del tema a la Biblioteca de medios (una sola vez) y devuelve archivo => ID. */
function ricnes_starter_images() {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$ids = get_option( 'ricnes_starter_images', array() );
	foreach ( glob( RICNES_DIR . '/assets/img/*.webp' ) as $path ) {
		$file = basename( $path );
		if ( ! empty( $ids[ $file ] ) && get_post( $ids[ $file ] ) ) {
			continue;
		}
		$tmp = wp_tempnam( $file );
		copy( $path, $tmp );
		$id = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), 0, ucfirst( str_replace( array( '-', '.webp' ), array( ' ', '' ), $file ) ) );
		if ( is_wp_error( $id ) ) {
			wp_delete_file( $tmp );
			continue;
		}
		$ids[ $file ] = $id;
	}
	update_option( 'ricnes_starter_images', $ids, false );
	return $ids;
}

function ricnes_starter_image_block( array $p, array $ids ) {
	list( $file, $alt, $cls, $link, $caption ) = array_pad( $p, 5, '' );
	$id  = isset( $ids[ $file ] ) ? (int) $ids[ $file ] : 0;
	$url = $id ? wp_get_attachment_url( $id ) : RICNES_URI . '/assets/img/' . $file;
	$a   = array( 'id' => $id, 'sizeSlug' => 'full', 'linkDestination' => $link ? 'custom' : 'none' );
	if ( $cls ) {
		$a['className'] = $cls;
	}
	$img = '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '" class="wp-image-' . $id . '"/>';
	if ( $link ) {
		$img = '<a href="' . esc_url( $link ) . '">' . $img . '</a>';
	}
	$cap = $caption ? '<figcaption class="wp-element-caption">' . $caption . '</figcaption>' : '';
	return '<!-- wp:image ' . wp_json_encode( $a, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . " -->\n" . '<figure class="' . esc_attr( trim( 'wp-block-image size-full ' . $cls ) ) . '">' . $img . $cap . "</figure>\n<!-- /wp:image -->";
}

function ricnes_starter_fill( $html, array $ids, array $urls ) {
	$html = preg_replace_callback( '/\{\{img:([^}]*)\}\}/', function ( $m ) use ( $ids ) {
		return ricnes_starter_image_block( explode( '|', $m[1] ), $ids );
	}, $html );
	$html = preg_replace_callback( '/\{\{id:([^}]*)\}\}/', function ( $m ) use ( $ids ) {
		return isset( $ids[ $m[1] ] ) ? (string) $ids[ $m[1] ] : '';
	}, $html );
	return preg_replace_callback( '/\{\{url:([^}]*)\}\}/', function ( $m ) use ( $urls ) {
		return isset( $urls[ $m[1] ] ) ? $urls[ $m[1] ] : '#';
	}, $html );
}

/** Convierte HTML de párrafos (uno por línea) en bloques de párrafo editables. */
function ricnes_starter_paragraphs( $html ) {
	$out = array();
	foreach ( preg_split( '/\R+/', trim( $html ) ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$attr = '';
		if ( preg_match( '/^<p class="([^"]+)">/', $line, $m ) ) {
			$attr = ' ' . wp_json_encode( array( 'className' => $m[1] ) );
		}
		$out[] = '<!-- wp:paragraph' . $attr . " -->\n" . $line . "\n<!-- /wp:paragraph -->";
	}
	return implode( "\n\n", $out );
}

function ricnes_starter_post( array $args, array $meta = array(), $thumb = 0 ) {
	$args += array( 'post_status' => 'publish' );
	$id    = wp_insert_post( wp_slash( $args ), true );
	if ( is_wp_error( $id ) ) {
		return 0;
	}
	foreach ( $meta as $k => $v ) {
		update_post_meta( $id, '_ricnes_' . $k, $v );
	}
	if ( $thumb ) {
		set_post_thumbnail( $id, $thumb );
	}
	return $id;
}

function ricnes_starter_run() {
	if ( get_option( 'ricnes_starter_done' ) ) {
		return;
	}
	$ids = ricnes_starter_images();
	$img = function ( $f ) use ( $ids ) { return isset( $ids[ $f ] ) ? (int) $ids[ $f ] : 0; };

	/* Diapositivas */
	$slides = array(
		array( 'RICNES', 'escudo.webp', array( 'eyebrow' => 'Red Internacional de Corresponsales en Noticias de Eventos Solidarios', 'sub' => 'World Records', 'texto' => 'Registra tu huella social en tu tierra natal', 'b1_txt' => 'Certifica tu récord', 'b1_url' => '#certificaciones', 'b2_txt' => 'Únete como corresponsal', 'b2_url' => '#corresponsales', 'estilo' => 's1', 'sello' => '1' ) ),
		array( 'Reto 21', 'reto21.webp', array( 'eyebrow' => 'Desde el 21 de diciembre · Todo el año', 'sub' => 'Con el balón', 'texto' => 'Tres maneras de jugarlo: individual, en pareja o en equipo. Cumple el reto y consigue tu membresía de corresponsal RICNES.', 'b1_txt' => 'Acepto el reto', 'b1_url' => '#reto21', 'b2_txt' => 'La alianza', 'b2_url' => '#alianza', 'estilo' => 's5' ) ),
		array( "TOGA'DOM", 'togadom-flyer.webp', array( 'eyebrow' => 'Récord Nº 01 · Graduaciones', 'sub' => 'Festival PROM-GRADO 21', 'texto' => 'Grados 10 + 11 = 21. Los bachilleres lanzan sus togas al cielo en el mismo récord mundial.', 'b1_txt' => 'Ver el récord', 'b1_url' => '#togadom', 'b2_txt' => 'Inscribir mi colegio', 'b2_url' => '#contacto', 'estilo' => 's2' ) ),
		array( 'Rumba', 'rumba.webp', array( 'eyebrow' => 'Récord Nº 02 · Baile popular', 'sub' => 'World Challenge', 'texto' => 'El récord mundial de bailarines en fiestas patrias, ferias y carnavales. La meta: 21 millones de bailarines en 21 países.', 'b1_txt' => 'Ver el récord', 'b1_url' => '#rumba', 'b2_txt' => 'Academias aliadas', 'b2_url' => '#combos', 'estilo' => 's3' ) ),
		array( 'Mundial', 'alianza-flyer.webp', array( 'eyebrow' => 'Récord Nº 03 · Diciembre 21–23', 'sub' => 'Multicolor Anual', 'texto' => '21 deportes en simultánea mundial de ciudades. Ponte la camiseta de tu selección, tu club o tu colegio.', 'b1_txt' => 'Ver el récord', 'b1_url' => '#mundial', 'b2_txt' => 'Inscribir mi equipo', 'b2_url' => '#corresponsales', 'estilo' => 's4' ) ),
	);
	foreach ( $slides as $i => $s ) {
		ricnes_starter_post( array( 'post_type' => 'ricnes_slide', 'post_title' => $s[0], 'menu_order' => $i + 1 ), $s[2], $img( $s[1] ) );
	}

	/* Récords */
	$records = array(
		array( "TOGA'DOM", 'togadom-flyer.webp', array( 'ancla' => 'togadom', 'numero' => 'Récord Nº 01 · Graduaciones', 'sub' => 'Festival Mundial Estudiantil PROM-GRADO 21', 'texto' => 'Grados 10 + 11 = 21. Los bachilleres lanzan sus togas al cielo en el mismo récord mundial, y los grados 10 reciben la bandera para continuar la misión el año siguiente.', 'insignia' => (string) $img( 'togadom.webp' ), 'forma' => 'natural', 'd1_v' => '10+11', 'd1_t' => 'Grados participantes', 'd2_v' => 'Pronto', 'd2_t' => 'Nueva fecha por anunciar', 'd3_v' => '1', 'd3_t' => 'Comité por colegio', 'puntos' => "Personeros y representantes de grados 10 y 11 conforman el comité de cada colegio.\nLos recursos se destinan a la primera sede educativa TIC-IA en Armenia.\nIncluye registro de eventos sociales, institucionales, fiestas patrias y escenarios." ) ),
		array( 'Rumba World Challenge', 'rumba.webp', array( 'ancla' => 'rumba', 'numero' => 'Récord Nº 02 · Baile popular', 'sub' => 'El récord mundial de bailarines', 'texto' => 'Aficionados, avanzados y profesionales bailan en fiestas patrias, ferias y carnavales. El récord es la suma de todos los escenarios y eventos registrados.', 'insignia' => (string) $img( 'dj.webp' ), 'forma' => 'cuadrada', 'd1_v' => '21M', 'd1_t' => 'Bailarines, la meta', 'd2_v' => '21', 'd2_t' => 'Países', 'd3_v' => '21', 'd3_t' => "DJ's Rumba Mundial", 'puntos' => "Categorías regional, nacional y mundial.\n21 DJ's: ritmos, fiestas patrias y shows en simultánea de ciudades, en homenaje a la economía informal.\nAcademias aliadas como Latin Dance House, Bergenfield NJ." ) ),
		array( 'Mundial Multicolor Anual', 'alianza-flyer.webp', array( 'ancla' => 'mundial', 'numero' => 'Récord Nº 03 · Deportes', 'sub' => '21 deportes en simultánea mundial de ciudades', 'texto' => 'Ponte la camiseta de tu pasión: tu selección, tu club, tu colegio, tu empresa. Fútbol, béisbol, baloncesto, voleibol, tenis, billar y más, todos en las mismas fechas.', 'insignia' => (string) $img( 'mundial.webp' ), 'forma' => 'vertical', 'd1_v' => 'Dic 21–23', 'd1_t' => 'Cada año', 'd2_v' => '3+', 'd2_t' => 'Deportes por ciudad', 'd3_v' => '5–100', 'd3_t' => 'Años de edad', 'puntos' => "Individual, parejas y equipos de 3, 5 y 11 jugadores.\nRegla #1: completar 21 toques sin dejar caer el balón, la pelota o el globo.\nEscala al TOP 21 regional, nacional y mundial: Plata, Oro y Platino." ) ),
	);
	foreach ( $records as $i => $r ) {
		ricnes_starter_post( array( 'post_type' => 'ricnes_record', 'post_title' => $r[0], 'menu_order' => $i + 1 ), $r[2], $img( $r[1] ) );
	}

	/* Certificaciones */
	$certs = array(
		array( 'Participante', array( 'grupo' => 'participantes', 'etiqueta' => 'Categoría 1', 'texto' => 'Invitado por 21 días para vivir el reto.', 'precio' => '$1', 'nota' => 'USD · desde' ) ),
		array( 'Promotor', array( 'grupo' => 'participantes', 'etiqueta' => 'Categoría 2', 'texto' => 'Registra y certifica tu reto o evento.', 'precio' => '$21', 'nota' => 'USD' ) ),
		array( 'Protagonista', array( 'grupo' => 'participantes', 'etiqueta' => 'Categoría 3', 'texto' => 'Recauda y registra los eventos de tu comunidad.', 'precio' => '$121', 'nota' => 'USD' ) ),
		array( 'Regional', array( 'grupo' => 'patrocinadores', 'etiqueta' => 'Patrocinador', 'texto' => 'Tu marca en los récords de tu región.', 'color' => 'reg' ) ),
		array( 'Nacional', array( 'grupo' => 'patrocinadores', 'etiqueta' => 'Patrocinador', 'texto' => 'Tu marca en los récords de todo el país.', 'color' => 'oro' ) ),
		array( 'Mundial', array( 'grupo' => 'patrocinadores', 'etiqueta' => 'Patrocinador', 'texto' => 'Tu marca en la simultánea mundial de ciudades.', 'color' => 'mun' ) ),
	);
	foreach ( $certs as $i => $c ) {
		ricnes_starter_post( array( 'post_type' => 'ricnes_cert', 'post_title' => $c[0], 'menu_order' => $i + 1 ), $c[1] );
	}

	/* Aliados COMBOS */
	$rubros = array( 'comida' => 'Comida y tortas', 'show' => 'Música y show', 'imagen' => 'Imagen y estilo', 'lugar' => 'Lugares y transporte', 'media' => 'Foto, video y publicidad', 'inst' => 'Instituciones' );
	$term   = array();
	foreach ( $rubros as $slug => $name ) {
		$t             = term_exists( $slug, 'ricnes_rubro' );
		$t             = $t ? $t : wp_insert_term( $name, 'ricnes_rubro', array( 'slug' => $slug ) );
		$term[ $slug ] = is_wp_error( $t ) ? 0 : (int) $t['term_id'];
	}
	$allies = array(
		array( 'Pastelerías', 'comida', 'Comida', 'Tu torta del combo.', 'torta' ),
		array( 'Restaurantes y chefs', 'comida', 'Comida', 'Alimentos, bebidas y meseros.', 'cubiertos' ),
		array( "DJ's", 'show', 'Música', "21 DJ's · DJ Rumba Mundial.", 'disco' ),
		array( 'Academias de baile', 'show', 'Show', 'Coreografías para tu evento.', 'baile' ),
		array( 'Magos y artistas', 'show', 'Show', 'Recreacionistas y presentadores.', 'carpa' ),
		array( 'Salones de belleza', 'imagen', 'Imagen', 'Estilistas para el gran día.', 'tijeras' ),
		array( 'Joyería y trajes', 'imagen', 'Imagen', 'Confección y Fashion 21.', 'diamante' ),
		array( 'Floristerías', 'imagen', 'Decoración', 'Flores y decoración del evento.', 'flor' ),
		array( 'Salones y discotecas', 'lugar', 'Lugares', 'Renta de espacios para tu fiesta.', 'casa' ),
		array( 'Vehículos y turismo', 'lugar', 'Transporte', 'Renta, excursiones y viajes.', 'carro' ),
		array( 'Fotógrafos y videoclips', 'media', 'Medios', 'Tu videoclip del combo.', 'camara' ),
		array( 'Alcaldías y colegios', 'inst', 'Instituciones', 'Fiestas patrias y grados.', 'institucion' ),
	);
	foreach ( $allies as $i => $a ) {
		$id = ricnes_starter_post( array( 'post_type' => 'ricnes_aliado', 'post_title' => $a[0], 'menu_order' => $i + 1 ), array( 'etiqueta' => $a[2], 'texto' => $a[3], 'icono' => $a[4] ) );
		if ( $id && $term[ $a[1] ] ) {
			wp_set_object_terms( $id, array( $term[ $a[1] ] ), 'ricnes_rubro' );
		}
	}

	/* Noticias */
	$cat = function ( $name ) {
		$t = term_exists( $name, 'category' );
		$t = $t ? $t : wp_insert_term( $name, 'category' );
		return is_wp_error( $t ) ? array() : array( (int) $t['term_id'] );
	};
	$para = function ( $text ) {
		return "<!-- wp:paragraph -->\n<p>" . $text . "</p>\n<!-- /wp:paragraph -->";
	};
	$news = array(
		array( 'Echa tus monedas en una alcancía', 'Fundación', 'alcancia.webp', 'Programa Propinas', 'Fundación Proyecto Primero Patria', 'El reto RICNES 21USA de impacto social: completa tus $21, deposítalos al corresponsal que te invitó y reclama a tu retador tu certificación.', '-2 days' ),
		array( "TOGA'DOM: inscribe a tu colegio", 'Récords', 'togadom-flyer.webp', 'Próximamente', 'RICNES World Records', "Los bachilleres de grados 10 y 11 son los protagonistas del récord mundial estudiantil RICNES. Personeros y representantes conforman el comité de cada colegio. Nueva fecha por anunciar.", '-1 days' ),
		array( 'Comunicado #021: invitación al Quindío', 'Comunicado', 'comunicado.webp', 'Oct 21 · 2026', 'Familia Desafío 21USA', "Invitamos al gobernador y a los alcaldes del Quindío a la apertura del TOGA'DOM de graduación de los grados 11 y a la entrega de la bandera a los grados 10.", '-3 days' ),
	);
	foreach ( $news as $n ) {
		ricnes_starter_post(
			array( 'post_type' => 'post', 'post_title' => $n[0], 'post_content' => $para( $n[5] ), 'post_excerpt' => $n[5], 'post_category' => $cat( $n[1] ), 'post_date' => wp_date( 'Y-m-d H:i:s', strtotime( $n[6] ) ) ),
			array( 'fecha' => $n[3], 'por' => $n[4] ),
			$img( $n[2] )
		);
	}

	/* Páginas */
	$blog  = ricnes_starter_post( array( 'post_type' => 'page', 'post_title' => 'Noticias', 'post_name' => 'noticias' ) );
	$terms = ricnes_starter_post( array( 'post_type' => 'page', 'post_title' => 'Términos y condiciones', 'post_name' => 'terminos-y-condiciones', 'post_content' => ricnes_starter_paragraphs( file_get_contents( RICNES_DIR . '/inc/content/terminos.html' ) ) ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$priv  = ricnes_starter_post( array( 'post_type' => 'page', 'post_title' => 'Política de tratamiento de datos personales', 'post_name' => 'politica-de-datos', 'post_content' => ricnes_starter_paragraphs( file_get_contents( RICNES_DIR . '/inc/content/privacidad.html' ) ) ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$home_html = ricnes_starter_fill( file_get_contents( RICNES_DIR . '/inc/content/inicio.html' ), $ids, array( 'noticias' => get_permalink( $blog ) ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$home  = ricnes_starter_post( array( 'post_type' => 'page', 'post_title' => 'Inicio', 'post_name' => 'inicio', 'post_content' => $home_html ) );

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home );
	update_option( 'page_for_posts', $blog );
	update_option( 'wp_page_for_privacy_policy', $priv );
	update_option( 'blogname', 'RICNES World Records' );
	update_option( 'blogdescription', 'Red Internacional de Corresponsales en Noticias de Eventos Solidarios' );
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}

	/* Contenido de ejemplo de WordPress que ya no se necesita */
	foreach ( array( array( 'hello-world', 'post' ), array( 'sample-page', 'page' ), array( 'privacy-policy', 'page' ) ) as $d ) {
		$old = get_page_by_path( $d[0], OBJECT, $d[1] );
		if ( $old && $old->ID !== $priv ) {
			wp_delete_post( $old->ID, true );
		}
	}

	/* Menús */
	$menus = array(
		'principal' => array( 'Menú principal', array( '#inicio' => 'Inicio', '#quienes' => 'Quiénes somos', '#records' => 'Récords', '#certificaciones' => 'Certificaciones', '#combos' => 'Combos RICNES', '#alianza' => 'Alianza internacional', '#corresponsales' => 'Corresponsales', '#noticias' => 'Noticias', '#contacto' => 'Contacto' ) ),
		'explorar'  => array( 'Explorar por récord', array( '#reto21' => 'Reto 21 · Todo el año', '#togadom' => "TOGA'DOM · Grados", '#rumba' => 'Rumba World Challenge', '#mundial' => 'Mundial Multicolor Anual', '#certificaciones' => 'Certificaciones', '#combos' => 'COMBOS RICNES', '#alianza' => 'Alianza internacional de corresponsales', '#corresponsales' => 'Red de corresponsales', '#videos' => 'Videos y ofertas', '#mision' => 'Misión y visión', '#historia' => 'Nuestra historia' ) ),
	);
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	foreach ( $menus as $loc => $m ) {
		$exists = wp_get_nav_menu_object( $m[0] );
		$menu   = $exists ? $exists->term_id : wp_create_nav_menu( $m[0] );
		if ( is_wp_error( $menu ) ) {
			continue;
		}
		if ( ! $exists ) {
			foreach ( $m[1] as $href => $label ) {
				wp_update_nav_menu_item( $menu, 0, array( 'menu-item-title' => $label, 'menu-item-url' => $href, 'menu-item-type' => 'custom', 'menu-item-status' => 'publish' ) );
			}
		}
		$locations[ $loc ] = $menu;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
	if ( ! get_theme_mod( 'custom_logo' ) && $img( 'escudo.webp' ) ) {
		set_theme_mod( 'custom_logo', $img( 'escudo.webp' ) );
	}

	update_option( 'ricnes_starter_done', 1 );
	flush_rewrite_rules();
}
