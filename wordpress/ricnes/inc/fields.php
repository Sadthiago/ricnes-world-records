<?php
/**
 * Campos fijos de las fichas. Cada tipo de ficha declara sus campos en inc/cpt.php
 * y aquí se dibuja la caja «Datos de la ficha» y se guardan los valores.
 */

defined( 'ABSPATH' ) || exit;

$GLOBALS['ricnes_fields'] = array();

/**
 * @param string $type   Tipo de ficha.
 * @param array  $fields clave => [ etiqueta, tipo (text|textarea|url|select|image|check), opciones o ayuda ].
 */
function ricnes_fields( $type, array $fields ) {
	$GLOBALS['ricnes_fields'][ $type ] = $fields;
}

function ricnes_meta( $post_id, $key ) {
	return (string) get_post_meta( $post_id, '_ricnes_' . $key, true );
}

add_action( 'add_meta_boxes', function ( $post_type ) {
	if ( empty( $GLOBALS['ricnes_fields'][ $post_type ] ) ) {
		return;
	}
	add_meta_box( 'ricnes_datos', __( 'Datos de la ficha', 'ricnes' ), 'ricnes_fields_box', $post_type, 'normal', 'high' );
} );

function ricnes_fields_box( WP_Post $post ) {
	wp_nonce_field( 'ricnes_save', 'ricnes_nonce' );
	echo '<table class="form-table ricnes-fields"><tbody>';
	foreach ( $GLOBALS['ricnes_fields'][ $post->post_type ] as $key => $f ) {
		$label = $f[0];
		$type  = $f[1];
		$extra = isset( $f[2] ) ? $f[2] : '';
		$id    = 'ricnes_' . $key;
		$val   = ricnes_meta( $post->ID, $key );
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label></th><td>';
		switch ( $type ) {
			case 'textarea':
				echo '<textarea class="large-text" rows="4" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '">' . esc_textarea( $val ) . '</textarea>';
				break;
			case 'select':
				echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '">';
				foreach ( $extra as $ov => $ol ) {
					echo '<option value="' . esc_attr( $ov ) . '"' . selected( $val, (string) $ov, false ) . '>' . esc_html( $ol ) . '</option>';
				}
				echo '</select>';
				$extra = '';
				break;
			case 'check':
				echo '<label><input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" value="1"' . checked( $val, '1', false ) . '> ' . esc_html__( 'Sí', 'ricnes' ) . '</label>';
				break;
			case 'image':
				$src = $val ? wp_get_attachment_image_url( (int) $val, 'thumbnail' ) : '';
				echo '<div class="ricnes-img"><img src="' . esc_url( $src ) . '" alt="" style="max-width:90px;max-height:90px;display:' . ( $src ? 'block' : 'none' ) . ';margin-bottom:6px">';
				echo '<input type="hidden" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" value="' . esc_attr( $val ) . '">';
				echo '<button type="button" class="button ricnes-pick">' . esc_html__( 'Elegir imagen', 'ricnes' ) . '</button> <button type="button" class="button-link ricnes-clear">' . esc_html__( 'Quitar', 'ricnes' ) . '</button></div>';
				break;
			default:
				echo '<input class="regular-text" type="' . ( 'url' === $type ? 'url' : 'text' ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" value="' . esc_attr( $val ) . '">';
		}
		if ( $extra && is_string( $extra ) ) {
			echo '<p class="description">' . esc_html( $extra ) . '</p>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

add_action( 'save_post', function ( $post_id, $post ) {
	if ( empty( $GLOBALS['ricnes_fields'][ $post->post_type ] ) || wp_is_post_revision( $post_id ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) ) {
		return;
	}
	if ( ! isset( $_POST['ricnes_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ricnes_nonce'] ) ), 'ricnes_save' ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( $GLOBALS['ricnes_fields'][ $post->post_type ] as $key => $f ) {
		$name = 'ricnes_' . $key;
		$raw  = isset( $_POST[ $name ] ) ? wp_unslash( $_POST[ $name ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		switch ( $f[1] ) {
			case 'textarea':
				$v = sanitize_textarea_field( $raw );
				break;
			case 'url':
				$v = esc_url_raw( $raw );
				break;
			case 'image':
				$v = $raw ? (string) absint( $raw ) : '';
				break;
			case 'check':
				$v = $raw ? '1' : '';
				break;
			case 'select':
				$v = array_key_exists( $raw, $f[2] ) ? $raw : '';
				break;
			default:
				$v = sanitize_text_field( $raw );
		}
		update_post_meta( $post_id, '_' . $name, $v );
	}
}, 10, 2 );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || empty( $GLOBALS['ricnes_fields'][ $screen->post_type ] ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'ricnes-admin', RICNES_URI . '/assets/js/admin.js', array( 'jquery' ), RICNES_VER, true );
} );
