<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<section class="sec page-sec">
		<div class="wrap narrow">
			<header class="sec-head"><h1><?php the_title(); ?></h1></header>
			<div class="entry rc"><?php the_content(); ?></div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
