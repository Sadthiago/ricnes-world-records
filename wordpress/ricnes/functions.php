<?php
/**
 * Tema RICNES World Records.
 *
 * inc/settings.php  Ajustes del sitio (WhatsApp, redes, pagos, Analytics) en Apariencia → Personalizar → RICNES.
 * inc/fields.php    Campos de las fichas (cajas bajo el editor).
 * inc/cpt.php       Fichas: Diapositivas, Récords, Certificaciones, Aliados COMBOS.
 * inc/render.php    Bloques dinámicos del inicio (shortcodes) y piezas de plantilla.
 * inc/starter.php   Contenido inicial que se carga al activar el tema por primera vez.
 */

defined( 'ABSPATH' ) || exit;

define( 'RICNES_VER', '2.0.0' );
define( 'RICNES_DIR', get_template_directory() );
define( 'RICNES_URI', get_template_directory_uri() );

require RICNES_DIR . '/inc/settings.php';
require RICNES_DIR . '/inc/fields.php';
require RICNES_DIR . '/inc/cpt.php';
require RICNES_DIR . '/inc/render.php';
require RICNES_DIR . '/inc/starter.php';

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'ricnes', RICNES_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 96, 'width' => 116, 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( array( ricnes_fonts_url(), 'assets/css/ricnes.css', 'assets/css/wp.css', 'assets/css/editor.css' ) );
	register_nav_menus( array(
		'principal' => __( 'Menú principal', 'ricnes' ),
		'explorar'  => __( 'Explorar por récord (desplegable)', 'ricnes' ),
	) );
} );

function ricnes_fonts_url() {
	return 'https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@700;800;900&family=Archivo:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500&display=swap';
}

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'ricnes-fonts', ricnes_fonts_url(), array(), null );
	wp_enqueue_style( 'ricnes', RICNES_URI . '/assets/css/ricnes.css', array( 'ricnes-fonts' ), RICNES_VER );
	wp_enqueue_style( 'ricnes-wp', RICNES_URI . '/assets/css/wp.css', array( 'ricnes' ), RICNES_VER );
	wp_enqueue_script( 'ricnes', RICNES_URI . '/assets/js/ricnes.js', array(), RICNES_VER, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_localize_script( 'ricnes', 'RICNES', array(
		'wa'    => ricnes_digits( ricnes_opt( 'wa_principal' ) ),
		'home'  => home_url( '/' ),
		'front' => is_front_page(),
	) );
} );

add_action( 'wp_head', function () {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	$ga = strtoupper( trim( ricnes_opt( 'ga_id' ) ) );
	if ( preg_match( '/^G-[A-Z0-9]{4,}$/', $ga ) ) {
		printf(
			"<script async src=\"https://www.googletagmanager.com/gtag/js?id=%1\$s\"></script>\n<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','%1\$s');</script>\n",
			esc_attr( $ga )
		);
	}
}, 5 );

/* Editor: colores de texto de la marca y estilos de botón */
add_action( 'enqueue_block_editor_assets', function () {
	wp_enqueue_script( 'ricnes-editor', RICNES_URI . '/assets/js/editor.js', array( 'wp-rich-text', 'wp-block-editor', 'wp-element', 'wp-dom-ready' ), RICNES_VER, true );
} );

add_action( 'init', function () {
	foreach ( array( 'oro' => 'Dorado', 'rojo' => 'Rojo', 'contorno' => 'Contorno' ) as $name => $label ) {
		register_block_style( 'core/button', array( 'name' => $name, 'label' => $label ) );
	}
} );

/* sizes="auto" hace que las imágenes diferidas reserven 3000×1500 px y descuadra los afiches. */
add_filter( 'wp_img_tag_add_auto_sizes', '__return_false' );

add_filter( 'body_class', function ( $classes ) {
	$classes[] = 'ricnes';
	/* WordPress pone «search» en el body de los resultados, y el diseño usa .search para la barra de búsqueda. */
	return array_values( array_diff( $classes, array( 'search' ) ) );
} );

/* El sitio no usa comentarios */
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
