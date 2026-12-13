<?php
/**
 * Header
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" id="site-header">
	<div class="container">
		<a href="<?php echo esc_url( pj_link( home_url( '/' ) ) ); ?>" class="site-logo" aria-label="<?php echo esc_attr( pj_t( 'Paul Jelden Laufcoaching – zur Startseite', 'Paul Jelden Running Coaching – to the homepage' ) ); ?>">
			<?php echo pj_logo_mark( 'pjqh' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- statisches Theme-SVG ?>
			<span class="logo-text">
				Paul Jelden
				<small><?php pj_e( 'Laufcoaching', 'Running Coaching' ); ?></small>
			</span>
		</a>

		<div class="header-right">
			<nav class="main-nav" id="main-nav">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'primary',
						'container'      => false,
						'items_wrap'     => '<ul>%3$s</ul>',
					) );
				} else {
					pj_fallback_menu();
				}
				?>
			</nav>

			<?php pj_language_switch(); ?>

			<button class="nav-toggle" id="nav-toggle" aria-label="<?php echo esc_attr( pj_t( 'Menü öffnen', 'Open menu' ) ); ?>" aria-expanded="false">
				<span></span>
			</button>
		</div>
	</div>
</header>
