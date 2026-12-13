<?php
/**
 * Footer
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$pj_whatsapp_number  = pj_get_option( 'whatsapp_number' );
$pj_whatsapp_message = rawurlencode( pj_get_option( 'whatsapp_message' ) );
$pj_home             = pj_link( home_url( '/' ) );
?>
	<footer class="site-footer">
		<div class="container">
			<div class="footer-grid">
				<a class="footer-logo" href="<?php echo esc_url( $pj_home ); ?>" aria-label="<?php echo esc_attr( pj_t( 'Paul Jelden Laufcoaching – zur Startseite', 'Paul Jelden Running Coaching – to the homepage' ) ); ?>">
					<?php echo pj_logo_mark( 'pjqf' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- statisches Theme-SVG ?>
					<span class="logo-text">
						Paul Jelden
						<small><?php pj_e( 'Laufcoaching', 'Running Coaching' ); ?></small>
					</span>
				</a>
				<nav class="footer-nav">
					<ul>
						<li><a href="<?php echo esc_url( $pj_home ); ?>#ueber-mich"><?php pj_e( 'Über mich', 'About' ); ?></a></li>
						<li><a href="<?php echo esc_url( $pj_home ); ?>#philosophie"><?php pj_e( 'Philosophie', 'Philosophy' ); ?></a></li>
						<li><a href="<?php echo esc_url( $pj_home ); ?>#angebot"><?php pj_e( 'Angebot', 'Coaching' ); ?></a></li>
						<li><a href="<?php echo esc_url( $pj_home ); ?>#erfolge"><?php pj_e( 'Erfolge', 'Results' ); ?></a></li>
						<li><a href="<?php echo esc_url( $pj_home ); ?>#kontakt"><?php pj_e( 'Kontakt', 'Contact' ); ?></a></li>
						<li><a href="<?php echo esc_url( pj_link( home_url( '/impressum/' ) ) ); ?>"><?php pj_e( 'Impressum', 'Legal notice' ); ?></a></li>
						<li><a href="<?php echo esc_url( pj_link( home_url( '/datenschutzerklaerung/' ) ) ); ?>"><?php pj_e( 'Datenschutz', 'Privacy' ); ?></a></li>
					</ul>
				</nav>
			</div>
			<div class="footer-bottom">
				<span>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> Paul Jelden. <?php pj_e( 'Alle Rechte vorbehalten.', 'All rights reserved.' ); ?></span>
				<span class="mono"><?php pj_e( 'Individuell · erfahren · wissenschaftlich fundiert', 'Individual · experienced · science&#8209;based' ); ?></span>
			</div>
		</div>
	</footer>

	<a
		class="whatsapp-float"
		href="https://wa.me/<?php echo esc_attr( $pj_whatsapp_number ); ?>?text=<?php echo esc_attr( $pj_whatsapp_message ); ?>"
		target="_blank"
		rel="noopener noreferrer"
		aria-label="<?php echo esc_attr( pj_t( 'Kontakt per WhatsApp', 'Contact via WhatsApp' ) ); ?>"
	>
		<svg viewBox="0 0 24 24" fill="#fff" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
			<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
		</svg>
		<span class="wa-badge" aria-hidden="true">1</span>
	</a>
	<span class="whatsapp-tooltip"><?php pj_e( 'Schreib mir auf WhatsApp', 'Message me on WhatsApp' ); ?></span>

<?php wp_footer(); ?>
</body>
</html>
