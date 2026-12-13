<?php
/**
 * Generic page template
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<section class="legal-page">
	<div class="container">
		<?php while ( have_posts() ) : the_post(); ?>
			<h1><?php the_title(); ?></h1>
			<div><?php the_content(); ?></div>
		<?php endwhile; ?>
	</div>
</section>
<?php get_footer(); ?>
