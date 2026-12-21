<?php
/* Lista de noticias, resultados de búsqueda y archivos. */
defined( 'ABSPATH' ) || exit;
get_header();
if ( is_search() ) {
	/* translators: %s: término buscado */
	$ricnes_title = sprintf( 'Resultados para «%s»', get_search_query() );
} elseif ( is_home() ) {
	$ricnes_title = get_option( 'page_for_posts' ) ? get_the_title( get_option( 'page_for_posts' ) ) : 'Noticias de eventos';
} else {
	$ricnes_title = wp_strip_all_tags( get_the_archive_title() );
}
?>
<section class="sec page-sec">
	<div class="wrap">
		<header class="sec-head"><h1><?php echo esc_html( $ricnes_title ); ?></h1></header>
		<?php if ( have_posts() ) : ?>
			<div class="news">
				<?php
				while ( have_posts() ) {
					the_post();
					if ( 'post' === get_post_type() ) {
						echo ricnes_post_card( get_post() ); // phpcs:ignore
					} else {
						printf( '<article class="post"><div class="pb"><p class="by">%s</p><h3><a href="%s">%s</a></h3><p>%s</p></div></article>', esc_html( get_post_type_object( get_post_type() )->labels->singular_name ), esc_url( get_permalink() ), esc_html( get_the_title() ), esc_html( wp_trim_words( get_the_excerpt(), 30 ) ) );
					}
				}
				?>
			</div>
			<div class="pager"><?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => '«', 'next_text' => '»' ) ); ?></div>
		<?php else : ?>
			<p class="lead">No encontramos resultados. Prueba con «récord», «combo» o «certificación».</p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
