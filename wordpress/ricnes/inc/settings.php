<?php
/**
 * Ajustes generales del sitio: Apariencia → Personalizar → RICNES.
 * Todo lo que se repite en varias partes (WhatsApp, correos, redes, pagos) se cambia aquí una sola vez.
 */

defined( 'ABSPATH' ) || exit;

function ricnes_defaults() {
	return array(
		'promo'        => 'Reto 21 · Arranca el 21 de diciembre.|Se juega todo el año.|Acepta el reto|#reto21',
		'cinta'        => "Tu huella social en tu tierra natal\nReto 21 · desde el 21 de diciembre\nTOGA'DOM\nRumba World Challenge\nMundial Multicolor Anual de Ciudades\n21 países\nDesafío 21 USA",
		'wa_principal' => '+1 (201) 575-7451',
		'c1_titulo'    => 'WhatsApp · Estados Unidos',
		'c1_tel'       => '+1 (201) 575-7451',
		'c1_nombre'    => 'Jorge Palacio · New Jersey',
		'c2_titulo'    => 'WhatsApp · Bogotá, Colombia',
		'c2_tel'       => '+57 310 687 8665',
		'c2_nombre'    => 'Katherine Hernández Quintero',
		'c3_titulo'    => 'WhatsApp · Villavicencio, Colombia',
		'c3_tel'       => '+57 314 334 2241',
		'c3_nombre'    => 'Juan David Gaitán Palacio · Meta',
		'c4_titulo'    => '',
		'c4_tel'       => '',
		'c4_nombre'    => '',
		'email'        => 'ricnesworldrecords@gmail.com',
		'email2'       => 'desafio21usa@gmail.com',
		'facebook'     => 'https://www.facebook.com/share/1A2xQPNKBX/',
		'instagram'    => 'https://www.instagram.com/familiadesafio21usa',
		'youtube'      => 'https://www.youtube.com/@familiadesafio21usa',
		'tiktok'       => '',
		'pay_paypal'   => '',
		'pay_wompi'    => '',
		'pay_zelle'    => '',
		'pay_nequi'    => '',
		'ga_id'        => '',
		'pie_texto'    => 'Red Internacional de Corresponsales en Noticias de Eventos Solidarios. Una marca de RIC NOTIEVENTOS, empresa registrada en New Jersey, USA, en alianza con la Familia Desafío 21USA y la Fundación Proyecto Primero Patria.',
	);
}

function ricnes_opt( $key ) {
	$d = ricnes_defaults();
	return (string) get_theme_mod( 'ricnes_' . $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
}

function ricnes_digits( $phone ) {
	return preg_replace( '/\D+/', '', (string) $phone );
}

/** Contactos de WhatsApp con número, en el orden del panel. */
function ricnes_contacts() {
	$out = array();
	for ( $i = 1; $i <= 4; $i++ ) {
		$tel = ricnes_opt( "c{$i}_tel" );
		if ( '' === trim( $tel ) ) {
			continue;
		}
		$out[] = array(
			'titulo' => ricnes_opt( "c{$i}_titulo" ),
			'tel'    => $tel,
			'nombre' => ricnes_opt( "c{$i}_nombre" ),
			'wa'     => ricnes_digits( $tel ),
		);
	}
	return $out;
}

add_action( 'customize_register', function ( WP_Customize_Manager $c ) {
	$c->add_panel( 'ricnes', array( 'title' => 'RICNES', 'priority' => 25 ) );

	$sections = array(
		'ricnes_avisos'    => array( 'Barra superior y cinta', array(
			'promo' => array( 'Aviso de la barra superior', 'text', 'Cuatro partes separadas por |: texto en negrita | texto normal | texto del enlace | enlace (por ejemplo #reto21).' ),
			'cinta' => array( 'Frases de la cinta roja', 'textarea', 'Una frase por línea.' ),
		) ),
		'ricnes_contacto'  => array( 'WhatsApp y correos', array(
			'wa_principal' => array( 'WhatsApp principal', 'text', 'Recibe los mensajes de los formularios y del botón verde. Incluye el código del país.' ),
			'c1_titulo' => array( 'Contacto 1 · título', 'text', '' ), 'c1_tel' => array( 'Contacto 1 · teléfono', 'text', '' ), 'c1_nombre' => array( 'Contacto 1 · nombre', 'text', '' ),
			'c2_titulo' => array( 'Contacto 2 · título', 'text', '' ), 'c2_tel' => array( 'Contacto 2 · teléfono', 'text', '' ), 'c2_nombre' => array( 'Contacto 2 · nombre', 'text', '' ),
			'c3_titulo' => array( 'Contacto 3 · título', 'text', '' ), 'c3_tel' => array( 'Contacto 3 · teléfono', 'text', '' ), 'c3_nombre' => array( 'Contacto 3 · nombre', 'text', '' ),
			'c4_titulo' => array( 'Contacto 4 · título', 'text', 'Déjalo vacío si no hay cuarto contacto.' ), 'c4_tel' => array( 'Contacto 4 · teléfono', 'text', '' ), 'c4_nombre' => array( 'Contacto 4 · nombre', 'text', '' ),
			'email'  => array( 'Correo RICNES', 'email', '' ),
			'email2' => array( 'Correo Familia Desafío 21 USA', 'email', '' ),
		) ),
		'ricnes_redes'     => array( 'Redes sociales', array(
			'facebook'  => array( 'Facebook', 'url', '' ),
			'instagram' => array( 'Instagram', 'url', '' ),
			'youtube'   => array( 'YouTube', 'url', '' ),
			'tiktok'    => array( 'TikTok', 'url', 'Vacío: no se muestra.' ),
		) ),
		'ricnes_pagos'     => array( 'Pagos', array(
			'pay_paypal' => array( 'Enlace de pago PayPal', 'url', 'Enlace de PayPal (por ejemplo paypal.me o un botón de pago). Vacío: se muestra «Enlace por configurar».' ),
			'pay_wompi'  => array( 'Enlace de pago Wompi', 'url', 'Link de pago de Wompi (tarjeta, PSE, Nequi, Bancolombia).' ),
			'pay_zelle'  => array( 'Datos de Zelle', 'text', 'Correo o teléfono para transferir por Zelle.' ),
			'pay_nequi'  => array( 'Datos de Nequi', 'text', 'Número de Nequi y titular.' ),
		) ),
		'ricnes_analitica' => array( 'Google Analytics y pie', array(
			'ga_id'     => array( 'ID de Google Analytics', 'text', 'Formato G-XXXXXXXXXX. Vacío: no se carga. Si usas el plugin Site Kit de Google, déjalo vacío.' ),
			'pie_texto' => array( 'Texto del pie de página', 'textarea', '' ),
		) ),
	);

	$prio = 10;
	foreach ( $sections as $sid => $sec ) {
		$c->add_section( $sid, array( 'title' => $sec[0], 'panel' => 'ricnes', 'priority' => $prio += 10 ) );
		foreach ( $sec[1] as $key => $f ) {
			list( $label, $type, $desc ) = $f;
			$san = 'url' === $type ? 'esc_url_raw' : ( 'email' === $type ? 'sanitize_email' : ( 'textarea' === $type ? 'sanitize_textarea_field' : 'sanitize_text_field' ) );
			$c->add_setting( 'ricnes_' . $key, array( 'default' => ricnes_defaults()[ $key ], 'sanitize_callback' => $san ) );
			$c->add_control( 'ricnes_' . $key, array( 'label' => $label, 'type' => $type, 'section' => $sid, 'description' => $desc ) );
		}
	}
} );
