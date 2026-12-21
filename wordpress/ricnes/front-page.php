<?php
/* Inicio: el contenido es la página «Inicio» (Páginas → Inicio), hecha con bloques editables. */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) {
	the_post();
	echo '<div class="rc">';
	the_content();
	echo '</div>';
}
get_footer();
