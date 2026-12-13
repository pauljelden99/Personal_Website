<?php
/**
 * Fallback template
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<section class="legal-page">
	<div class="container">
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
			<h1><?php the_title(); ?></h1>
			<div><?php the_content(); ?></div>
		<?php endwhile; else : ?>
			<h1>Nichts gefunden</h1>
			<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Zurück zur Startseite</a></p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
