<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="sec page-sec">
	<div class="wrap narrow">
		<header class="sec-head"><p class="eyebrow">Error 404</p><h1>Esta página <span class="gold-text">no existe</span></h1></header>
		<p class="lead">Puede que el enlace haya cambiado. Vuelve al inicio para ver los récords y certificaciones.</p>
		<p style="margin-top:24px"><a class="btn btn-gold" href="<?php echo esc_url( home_url( '/' ) ); ?>">Ir al inicio</a></p>
	</div>
</section>
<?php
get_footer();
