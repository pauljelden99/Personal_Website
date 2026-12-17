<?php
/**
 * PJ Laufcoaching – Theme Functions
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'PJ_THEME_VERSION', '1.5.0' );

/**
 * Theme setup
 */
function pj_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
	add_theme_support( 'custom-logo' );

	register_nav_menus( array(
		'primary' => __( 'Hauptmenü', 'pj-laufcoaching' ),
	) );
}
add_action( 'after_setup_theme', 'pj_theme_setup' );

/**
 * Styles & Scripts
 */
function pj_theme_assets() {
	wp_enqueue_style( 'pj-style', get_stylesheet_uri(), array(), PJ_THEME_VERSION );
	wp_enqueue_script( 'pj-main', get_template_directory_uri() . '/assets/js/main.js', array(), PJ_THEME_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'pj_theme_assets' );

/**
 * Preload der wichtigsten Schriften (lokal gehostet)
 */
function pj_preload_fonts() {
	$fonts = array( 'inter.woff2', 'space-grotesk-latin-700-normal.woff2' );
	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_template_directory_uri() . '/assets/fonts/' . $font )
		);
	}
}
add_action( 'wp_head', 'pj_preload_fonts', 1 );

/**
 * Favicon / App-Icon aus dem Logo (nur, wenn im Customizer kein Website-Icon gesetzt ist)
 */
function pj_favicons() {
	if ( has_site_icon() ) {
		return;
	}
	$img = get_template_directory_uri() . '/assets/img/';
	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( $img . 'favicon.svg' ) );
	printf( '<link rel="icon" href="%s" type="image/png" sizes="32x32">' . "\n", esc_url( $img . 'favicon-32.png' ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( $img . 'apple-touch-icon.png' ) );
	echo '<meta name="theme-color" content="#0b1530">' . "\n";
}
add_action( 'wp_head', 'pj_favicons', 2 );

/**
 * Logo-Bildmarke als Inline-SVG.
 * Läufer & Bahnen übernehmen die Textfarbe (currentColor), die "Elektronen" die Akzentfarbe.
 * $prefix macht die internen IDs (Masken/Verläufe) pro Instanz eindeutig.
 */
function pj_logo_mark( $prefix = 'pjq' ) {
	static $svg = null;
	if ( null === $svg ) {
		$file = get_template_directory() . '/assets/img/logo-mark.svg';
		$svg  = file_exists( $file ) ? file_get_contents( $file ) : '';
	}
	if ( '' === $svg ) {
		return '';
	}
	$prefix = preg_replace( '/[^a-z0-9_-]/i', '', $prefix );
	$out    = str_replace( '#0B1530', 'currentColor', $svg );
	$out    = str_replace( 'pjq', $prefix, $out );
	// Klasse für die Elektronen bleibt einheitlich, damit CSS sie einfärben kann.
	$out = str_replace( 'class="' . $prefix . '-e"', 'class="pjq-e"', $out );
	$out = str_replace( 'role="img" aria-label="Paul Jelden Laufcoaching Logo"', 'class="logo-mark" aria-hidden="true" focusable="false"', $out );
	return $out;
}

/* ==========================================================================
   Sprache (Deutsch / Englisch)
   Deutsch ist Standard, Englisch wird über ?lang=en aufgerufen.
   Texte stehen direkt nebeneinander im Template:
     <?php pj_e( 'Deutscher Text', 'English text' ); ?>   → ausgeben
     pj_t( 'Deutscher Text', 'English text' )             → als Wert verwenden
   ========================================================================== */

/**
 * Aktuelle Sprache: 'de' oder 'en'
 */
function pj_lang() {
	static $lang = null;
	if ( null === $lang ) {
		$lang = ( isset( $_GET['lang'] ) && 'en' === $_GET['lang'] ) ? 'en' : 'de'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}
	return $lang;
}

/**
 * Text in der aktuellen Sprache zurückgeben
 */
function pj_t( $de, $en ) {
	return 'en' === pj_lang() ? $en : $de;
}

/**
 * Text in der aktuellen Sprache ausgeben (Theme-eigene Texte, dürfen einfaches HTML enthalten)
 */
function pj_e( $de, $en ) {
	echo pj_t( $de, $en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- feste Theme-Texte
}

/**
 * Interner Link, der die aktuelle Sprache beibehält
 */
function pj_link( $url ) {
	return 'en' === pj_lang() ? add_query_arg( 'lang', 'en', $url ) : $url;
}

/**
 * Aktuelle Seite in der gewünschten Sprache
 */
function pj_switch_url( $lang ) {
	$url = remove_query_arg( array( 'lang', 'pj_contact' ), home_url( add_query_arg( array() ) ) );
	return 'en' === $lang ? add_query_arg( 'lang', 'en', $url ) : $url;
}

/**
 * Sprachumschalter DE | EN
 */
function pj_language_switch() {
	$flags = array(
		'de' => array(
			'label' => 'Deutsch',
			'svg'   => '<svg viewBox="0 0 5 3" aria-hidden="true" focusable="false"><rect width="5" height="1" fill="#000"/><rect y="1" width="5" height="1" fill="#DD0000"/><rect y="2" width="5" height="1" fill="#FFCE00"/></svg>',
		),
		'en' => array(
			'label' => 'English',
			'svg'   => '<svg viewBox="0 0 60 30" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false"><clipPath id="pjuk-t"><path d="M30,15h30v15zv15h-30zh-30v-15zv-15h30z"/></clipPath><rect width="60" height="30" fill="#012169"/><path d="M0,0L60,30M60,0L0,30" stroke="#fff" stroke-width="6"/><path d="M0,0L60,30M60,0L0,30" clip-path="url(#pjuk-t)" stroke="#C8102E" stroke-width="4"/><path d="M30,0v30M0,15h60" stroke="#fff" stroke-width="10"/><path d="M30,0v30M0,15h60" stroke="#C8102E" stroke-width="6"/></svg>',
		),
	);
	echo '<div class="lang-switch" role="group" aria-label="Sprache / Language">';
	foreach ( $flags as $code => $flag ) {
		$active = pj_lang() === $code;
		printf(
			'<a href="%1$s" hreflang="%2$s" lang="%2$s" aria-label="%3$s" title="%3$s"%4$s>%5$s</a>',
			esc_url( pj_switch_url( $code ) ),
			esc_attr( $code ),
			esc_attr( $flag['label'] ),
			$active ? ' class="is-active" aria-current="true"' : '',
			$flag['svg'] // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- statisches SVG
		);
	}
	echo '</div>';
}

/**
 * lang-Attribut im <html>-Tag passend zur angezeigten Sprache
 */
function pj_language_attributes( $output ) {
	$code = 'en' === pj_lang() ? 'en' : 'de-DE';
	return preg_match( '/lang="[^"]*"/', $output ) ? preg_replace( '/lang="[^"]*"/', 'lang="' . $code . '"', $output ) : trim( $output . ' lang="' . $code . '"' );
}
add_filter( 'language_attributes', 'pj_language_attributes' );

/**
 * Untertitel im Browser-Tab auf Englisch
 */
function pj_document_title_parts( $parts ) {
	if ( 'en' === pj_lang() && isset( $parts['tagline'] ) ) {
		$parts['tagline'] = 'Individual, data-driven running coaching';
	}
	return $parts;
}
add_filter( 'document_title_parts', 'pj_document_title_parts' );

/**
 * Suchmaschinen-Hinweis auf die zweite Sprachversion
 */
function pj_hreflang_links() {
	if ( ! is_front_page() ) {
		return;
	}
	$de = home_url( '/' );
	printf( '<link rel="alternate" hreflang="de" href="%s">' . "\n", esc_url( $de ) );
	printf( '<link rel="alternate" hreflang="en" href="%s">' . "\n", esc_url( add_query_arg( 'lang', 'en', $de ) ) );
	printf( '<link rel="alternate" hreflang="x-default" href="%s">' . "\n", esc_url( $de ) );
}
add_action( 'wp_head', 'pj_hreflang_links', 3 );

/**
 * Hinweis auf den Rechtsseiten, dass diese nur auf Deutsch vorliegen
 */
function pj_legal_lang_note() {
	if ( 'en' === pj_lang() ) {
		echo '<p class="lang-note" lang="en">This page is only available in German.</p>';
	}
}

/**
 * Site options with sensible defaults (edit here or move to Theme Customizer later)
 * Ein Eintrag mit Endung _en wird auf der englischen Seite automatisch verwendet.
 */
function pj_get_option( $key ) {
	$defaults = array(
		'phone_display'       => '+49 157 37013392',
		'whatsapp_number'     => '4915737013392',
		'whatsapp_message'    => 'Hallo Paul, ich interessiere mich für individuelles Lauftraining und hätte gerne ein kostenloses Erstgespräch.',
		'whatsapp_message_en' => 'Hi Paul, I’m interested in individual running coaching and would like to book a free initial call.',
		'email'               => 'paul.jelden.coaching@gmail.com',
		'instagram'           => '',
		// Trainingsanalyse- und Planungsplattform – URL hier eintragen (z. B. https://…)
		'planning_url'        => 'https://www.traqqed.de',
		'planning_name'       => 'Lauftrainer',
	);
	if ( 'en' === pj_lang() && isset( $defaults[ $key . '_en' ] ) ) {
		return $defaults[ $key . '_en' ];
	}
	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
}

/**
 * Contact form handler (native wp_mail, no plugin dependency)
 */
function pj_handle_contact_form() {
	if ( ! isset( $_POST['pj_contact_nonce'] ) || ! wp_verify_nonce( $_POST['pj_contact_nonce'], 'pj_contact_form' ) ) {
		wp_safe_redirect( add_query_arg( 'pj_contact', 'error', wp_get_referer() . '#kontakt' ) );
		exit;
	}

	// Honeypot spam trap
	if ( ! empty( $_POST['pj_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'pj_contact', 'success', wp_get_referer() . '#kontakt' ) );
		exit;
	}

	$name    = isset( $_POST['pj_name'] ) ? sanitize_text_field( wp_unslash( $_POST['pj_name'] ) ) : '';
	$email   = isset( $_POST['pj_email'] ) ? sanitize_email( wp_unslash( $_POST['pj_email'] ) ) : '';
	$goal    = isset( $_POST['pj_goal'] ) ? sanitize_text_field( wp_unslash( $_POST['pj_goal'] ) ) : '';
	$message = isset( $_POST['pj_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['pj_message'] ) ) : '';
	$form_en = isset( $_POST['pj_lang'] ) && 'en' === $_POST['pj_lang'];

	if ( empty( $name ) || ! is_email( $email ) || empty( $message ) ) {
		wp_safe_redirect( add_query_arg( 'pj_contact', 'error', wp_get_referer() . '#kontakt' ) );
		exit;
	}

	$to      = pj_get_option( 'email' );
	$subject = sprintf( '[Laufcoaching-Anfrage] Neue Nachricht von %s', $name );
	$body    = "Neue Kontaktanfrage über die Website:\n\n";
	$body   .= "Name: {$name}\n";
	$body   .= "E-Mail: {$email}\n";
	$body   .= 'Ziel: ' . ( '' !== $goal ? $goal : '–' ) . "\n";
	$body   .= 'Sprache: ' . ( $form_en ? 'Englisch' : 'Deutsch' ) . "\n\n";
	$body   .= "Nachricht:\n{$message}\n";

	$headers = array( 'Content-Type: text/plain; charset=UTF-8', "Reply-To: {$name} <{$email}>" );

	$sent = wp_mail( $to, $subject, $body, $headers );

	wp_safe_redirect( add_query_arg( 'pj_contact', $sent ? 'success' : 'error', wp_get_referer() . '#kontakt' ) );
	exit;
}
add_action( 'admin_post_pj_contact_form', 'pj_handle_contact_form' );
add_action( 'admin_post_nopriv_pj_contact_form', 'pj_handle_contact_form' );

/**
 * "m:ss" oder "h:mm:ss" in Sekunden umrechnen (für die Bestzeiten-Tabelle)
 */
function pj_time_to_seconds( $time ) {
	$seconds = 0;
	foreach ( array_map( 'intval', explode( ':', $time ) ) as $part ) {
		$seconds = $seconds * 60 + $part;
	}
	return $seconds;
}

/**
 * Einheitlicher Abschnitts-Kopf: Bezeichnung mit Akzentlinie.
 * Sorgt dafür, dass jeder neue Abschnitt klar erkennbar beginnt.
 */
function pj_section_marker( $label ) {
	printf( '<div class="section-marker"><span class="sm-label">%s</span></div>', esc_html( $label ) );
}

/**
 * Bild-Collage: Bilder zeilenweise, jedes in seinem vollen Seitenverhältnis.
 * $photos: array( array( 'dateiname', 'umbruch' ), ... ) – siehe front-page.php.
 */
function pj_collage( $photos ) {
	$dir = get_template_directory() . '/assets/img/';
	$uri = get_template_directory_uri() . '/assets/img/';
	foreach ( $photos as $photo ) {
		list( $file, $break ) = $photo;
		$size = @getimagesize( $dir . $file . '.jpg' );
		if ( ! $size ) {
			continue;
		}
		printf(
			'<img src="%1$s" width="%2$d" height="%3$d" style="--ar: %4$s" alt="" loading="lazy" decoding="async">',
			esc_url( $uri . $file . '.jpg' ),
			(int) $size[0],
			(int) $size[1],
			esc_attr( (string) round( $size[0] / $size[1], 4 ) )
		);
		if ( '' !== $break ) {
			$class = 'cl-break';
			if ( 'd' === $break ) {
				$class .= ' cl-break-d';
			} elseif ( 'm' === $break ) {
				$class .= ' cl-break-m';
			}
			printf( '<span class="%s" aria-hidden="true"></span>', esc_attr( $class ) );
		}
	}
}

/**
 * Fallback menu if no menu is assigned in Customizer
 */
function pj_fallback_menu() {
	// Auf Unterseiten (Impressum, Datenschutz) zurück zur Startseite verlinken.
	$base  = is_front_page() ? '' : pj_link( home_url( '/' ) );
	$items = array(
		'ueber-mich'  => pj_t( 'Über mich', 'About' ),
		'philosophie' => pj_t( 'Philosophie', 'Philosophy' ),
		'angebot'     => pj_t( 'Angebot', 'Coaching' ),
		'erfolge'     => pj_t( 'Erfolge', 'Results' ),
		'kontakt'     => pj_t( 'Kontakt', 'Contact' ),
	);
	echo '<ul>';
	foreach ( $items as $anchor => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $base . '#' . $anchor ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Excerpt-free clean-up
 */
remove_action( 'wp_head', 'wp_generator' );
