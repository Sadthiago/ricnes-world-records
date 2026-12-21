<?php
/**
 * Fichas con campos fijos: el cliente llena el formulario y la ficha aparece con el diseño del sitio.
 */

defined( 'ABSPATH' ) || exit;

function ricnes_ally_icons() {
	return array(
		'torta'      => array( 'Torta', '<path d="M8 40h32M10 40V26h28v14M14 26v-6h20v6M24 20v-6M24 10c-2 0-2-4 0-4s2 4 0 4"/>' ),
		'cubiertos'  => array( 'Cubiertos', '<path d="M14 6v14a4 4 0 0 0 8 0V6M18 6v36M34 6c-4 2-6 8-6 14h6v22"/>' ),
		'disco'      => array( 'Disco / DJ', '<circle cx="24" cy="24" r="16"/><circle cx="24" cy="24" r="4"/><path d="M36 8l4-4M40 4v8"/>' ),
		'baile'      => array( 'Baile', '<circle cx="20" cy="8" r="4"/><path d="M20 12l-4 14 8 4 2 12M16 26l-6 8M26 18l10-4M22 20l8 8"/>' ),
		'carpa'      => array( 'Show / artistas', '<path d="M10 40l14-28 14 28zM24 12V6M18 28h12"/>' ),
		'tijeras'    => array( 'Belleza', '<circle cx="14" cy="34" r="6"/><circle cx="34" cy="34" r="6"/><path d="M18 30L34 6M30 30L14 6"/>' ),
		'diamante'   => array( 'Joyería y trajes', '<path d="M12 18l6-10h12l6 10-12 24z"/><path d="M12 18h24M20 8l4 10 4-10"/>' ),
		'flor'       => array( 'Flores', '<path d="M24 42V24M24 24c-6 0-10-4-10-10 6 0 10 4 10 10zM24 24c6 0 10-4 10-10-6 0-10 4-10 10zM24 20c-3-3-3-9 0-12 3 3 3 9 0 12z"/>' ),
		'casa'       => array( 'Salones y lugares', '<path d="M6 42h36M10 42V18l14-10 14 10v24M20 42V30h8v12"/>' ),
		'carro'      => array( 'Transporte', '<path d="M6 30l4-10h28l4 10v8H6z"/><circle cx="14" cy="38" r="4"/><circle cx="34" cy="38" r="4"/>' ),
		'camara'     => array( 'Foto y video', '<rect x="6" y="14" width="36" height="24" rx="3"/><circle cx="24" cy="26" r="7"/><path d="M16 14l3-6h10l3 6"/>' ),
		'institucion'=> array( 'Instituciones', '<path d="M6 42h36M8 18h32L24 6zM12 18v20M20 18v20M28 18v20M36 18v20"/>' ),
	);
}

add_action( 'init', function () {
	$common = array(
		'public'             => false,
		'show_ui'            => true,
		'show_in_rest'       => false,
		'exclude_from_search'=> true,
		'publicly_queryable' => false,
		'has_archive'        => false,
		'hierarchical'       => false,
	);

	register_post_type( 'ricnes_slide', $common + array(
		'labels'        => array( 'name' => 'Diapositivas', 'singular_name' => 'Diapositiva', 'add_new_item' => 'Añadir diapositiva', 'edit_item' => 'Editar diapositiva', 'menu_name' => 'Diapositivas' ),
		'menu_icon'     => 'dashicons-images-alt2',
		'menu_position' => 20,
		'supports'      => array( 'title', 'thumbnail', 'page-attributes' ),
	) );
	register_post_type( 'ricnes_record', $common + array(
		'labels'        => array( 'name' => 'Récords', 'singular_name' => 'Récord', 'add_new_item' => 'Añadir récord', 'edit_item' => 'Editar récord', 'menu_name' => 'Récords' ),
		'menu_icon'     => 'dashicons-awards',
		'menu_position' => 21,
		'supports'      => array( 'title', 'thumbnail', 'page-attributes' ),
	) );
	register_post_type( 'ricnes_cert', $common + array(
		'labels'        => array( 'name' => 'Certificaciones', 'singular_name' => 'Certificación', 'add_new_item' => 'Añadir certificación', 'edit_item' => 'Editar certificación', 'menu_name' => 'Certificaciones' ),
		'menu_icon'     => 'dashicons-id-alt',
		'menu_position' => 22,
		'supports'      => array( 'title', 'page-attributes' ),
	) );
	register_post_type( 'ricnes_aliado', $common + array(
		'labels'        => array( 'name' => 'Aliados COMBOS', 'singular_name' => 'Aliado', 'add_new_item' => 'Añadir aliado', 'edit_item' => 'Editar aliado', 'menu_name' => 'Aliados COMBOS' ),
		'menu_icon'     => 'dashicons-groups',
		'menu_position' => 23,
		'supports'      => array( 'title', 'thumbnail', 'page-attributes' ),
	) );
	register_taxonomy( 'ricnes_rubro', 'ricnes_aliado', array(
		'labels'            => array( 'name' => 'Categorías de aliados', 'singular_name' => 'Categoría', 'menu_name' => 'Categorías' ),
		'public'            => false,
		'show_ui'           => true,
		'show_admin_column' => true,
		'hierarchical'      => true,
		'rewrite'           => false,
	) );

	ricnes_fields( 'ricnes_slide', array(
		'eyebrow' => array( 'Texto pequeño de arriba', 'text', 'Ej.: Récord Nº 01 · Graduaciones' ),
		'sub'     => array( 'Segunda línea del título', 'text', 'Ej.: World Challenge' ),
		'texto'   => array( 'Texto', 'textarea' ),
		'b1_txt'  => array( 'Botón 1 · texto', 'text' ),
		'b1_url'  => array( 'Botón 1 · enlace', 'text', 'Ej.: #reto21 o una dirección completa.' ),
		'b2_txt'  => array( 'Botón 2 · texto', 'text' ),
		'b2_url'  => array( 'Botón 2 · enlace', 'text' ),
		'estilo'  => array( 'Color de fondo', 'select', array( 's1' => 'Dorado RICNES', 's5' => 'Rojo Desafío 21', 's3' => 'Rojo y dorado', 's2' => 'Azul', 's4' => 'Azul claro' ) ),
		'sello'   => array( 'Mostrar el sello giratorio en vez de la imagen', 'check' ),
	) );
	ricnes_fields( 'ricnes_record', array(
		'ancla'   => array( 'Ancla', 'text', 'Palabra sin espacios para enlazar al récord, ej.: togadom (el enlace queda #togadom).' ),
		'numero'  => array( 'Texto pequeño', 'text', 'Ej.: Récord Nº 01 · Graduaciones' ),
		'sub'     => array( 'Subtítulo rojo', 'text' ),
		'texto'   => array( 'Descripción', 'textarea' ),
		'insignia'=> array( 'Logo pequeño (insignia)', 'image' ),
		'forma'   => array( 'Forma de la imagen principal', 'select', array( 'vertical' => 'Vertical (afiche)', 'cuadrada' => 'Cuadrada (logo)', 'natural' => 'Tamaño natural' ) ),
		'd1_v'    => array( 'Dato 1 · cifra', 'text' ), 'd1_t' => array( 'Dato 1 · texto', 'text' ),
		'd2_v'    => array( 'Dato 2 · cifra', 'text' ), 'd2_t' => array( 'Dato 2 · texto', 'text' ),
		'd3_v'    => array( 'Dato 3 · cifra', 'text' ), 'd3_t' => array( 'Dato 3 · texto', 'text' ),
		'puntos'  => array( 'Puntos destacados', 'textarea', 'Uno por línea.' ),
	) );
	ricnes_fields( 'ricnes_cert', array(
		'grupo'    => array( 'Grupo', 'select', array( 'participantes' => 'Participantes', 'patrocinadores' => 'Patrocinadores' ) ),
		'etiqueta' => array( 'Texto pequeño', 'text', 'Ej.: Categoría 1 o Patrocinador.' ),
		'texto'    => array( 'Descripción', 'textarea' ),
		'precio'   => array( 'Precio', 'text', 'Ej.: $21. Vacío: muestra «Cotizar».' ),
		'nota'     => array( 'Nota del precio', 'text', 'Ej.: USD o USD · desde.' ),
		'color'    => array( 'Franja de color', 'select', array( '' => 'Ninguna', 'reg' => 'Plata', 'oro' => 'Dorada', 'mun' => 'Azul' ) ),
		'enlace'   => array( 'Enlace de pago directo', 'url', 'Opcional. Si lo llenas (por ejemplo el producto de WooCommerce o un link de pago), el botón Pagar va directo ahí. Vacío: abre las opciones de pago generales.' ),
	) );
	$icons = array();
	foreach ( ricnes_ally_icons() as $k => $v ) {
		$icons[ $k ] = $v[0];
	}
	ricnes_fields( 'ricnes_aliado', array(
		'etiqueta' => array( 'Texto pequeño', 'text', 'Ej.: Comida' ),
		'texto'    => array( 'Descripción corta', 'text' ),
		'ciudad'   => array( 'Ciudad', 'text', 'Opcional.' ),
		'icono'    => array( 'Ícono (si no hay logo)', 'select', $icons ),
		'enlace'   => array( 'Enlace del aliado', 'url', 'Opcional: página o red social del aliado. Vacío: el botón invita a ser aliado.' ),
	) );
} );

/* Columna de orden en las listas de fichas */
foreach ( array( 'ricnes_slide', 'ricnes_record', 'ricnes_cert', 'ricnes_aliado' ) as $ricnes_pt ) {
	add_filter( "manage_{$ricnes_pt}_posts_columns", function ( $cols ) {
		$cols['menu_order'] = 'Orden';
		return $cols;
	} );
	add_action( "manage_{$ricnes_pt}_posts_custom_column", function ( $col, $id ) {
		if ( 'menu_order' === $col ) {
			echo (int) get_post_field( 'menu_order', $id );
		}
	}, 10, 2 );
}

add_action( 'pre_get_posts', function ( WP_Query $q ) {
	if ( is_admin() && $q->is_main_query() && in_array( $q->get( 'post_type' ), array( 'ricnes_slide', 'ricnes_record', 'ricnes_cert', 'ricnes_aliado' ), true ) && ! $q->get( 'orderby' ) ) {
		$q->set( 'orderby', 'menu_order' );
		$q->set( 'order', 'ASC' );
	}
} );
