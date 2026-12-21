<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$ricnes_cats = get_the_category();
	?>
	<article class="sec page-sec">
		<div class="wrap narrow">
			<header class="sec-head">
				<p class="eyebrow"><?php echo esc_html( $ricnes_cats ? $ricnes_cats[0]->name . ' · ' : '' ); ?><?php echo esc_html( get_the_date() ); ?></p>
				<h1><?php the_title(); ?></h1>
			</header>
			<?php if ( has_post_thumbnail() ) : ?><figure class="post-hero"><?php the_post_thumbnail( 'large' ); ?></figure><?php endif; ?>
			<div class="entry rc"><?php the_content(); ?></div>
			<p class="back-link"><a class="link-more" href="<?php echo esc_url( get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/#noticias' ) ); ?>">Más noticias</a></p>
		</div>
	</article>
	<?php
endwhile;
get_footer();
