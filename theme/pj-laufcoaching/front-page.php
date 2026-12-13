<?php
/**
 * Front page – one-page layout
 *
 * Roter Faden: Versprechen (Hero) → Wer (Über mich) → Wie (Meine Philosophie)
 * → Was (Angebot) → Beweis (Bestzeiten & Erfolge) → Nächster Schritt (Kontakt)
 *
 * Zweisprachig: pj_e( 'Deutsch', 'English' ) gibt den Text in der gewählten Sprache aus,
 * pj_t( 'Deutsch', 'English' ) liefert ihn als Wert (z. B. in den Datensätzen unten).
 * Im englischen Text ’ statt ' als Apostroph verwenden.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();

$theme_uri      = get_template_directory_uri();
$contact_status = isset( $_GET['pj_contact'] ) ? sanitize_text_field( wp_unslash( $_GET['pj_contact'] ) ) : '';
$planning_url   = pj_get_option( 'planning_url' );
$planning_name  = pj_get_option( 'planning_name' );
$is_en          = 'en' === pj_lang();

/*
 * Bestzeiten als Datensatz: Distanz in Metern, Zeit als m:ss.
 * Pace und Tempo werden daraus berechnet, damit Tabelle und Balken immer konsistent sind.
 */
$pj_pbs = array(
	array( 'label' => '1500 m',                                   'meters' => 1500,    'time' => '4:05',  'year' => 2022 ),
	array( 'label' => '3000 m',                                   'meters' => 3000,    'time' => '8:37',  'year' => 2025 ),
	array( 'label' => '5000 m',                                   'meters' => 5000,    'time' => '14:45', 'year' => 2022 ),
	array( 'label' => '10 km',                                    'meters' => 10000,   'time' => '31:15', 'year' => 2022 ),
	array( 'label' => pj_t( 'Halbmarathon', 'Half marathon' ),    'meters' => 21097.5, 'time' => '68:55', 'year' => 2022 ),
);
$pj_speed_scale_max = 24; // km/h – Balken starten bei 0 km/h

/*
 * Leistungsdiagnostik: Wert, Einheit.
 */
$pj_diagnostics = array(
	array( 'label' => 'VO2max',                                    'value' => pj_t( '62,2', '62.2' ), 'unit' => 'ml/kg/min' ),
	array( 'label' => 'vVO2max',                                   'value' => pj_t( '20,0', '20.0' ), 'unit' => 'km/h' ),
	array( 'label' => 'VLamax',                                    'value' => pj_t( '0,48', '0.48' ), 'unit' => 'mmol/l/s' ),
	array( 'label' => 'vL3',                                       'value' => '3:20',                 'unit' => 'min/km' ),
	array( 'label' => 'Critical Speed',                            'value' => '3:11',                 'unit' => 'min/km' ),
	array( 'label' => pj_t( 'Anaerobe Reserve', 'Anaerobic reserve' ), 'value' => '107',             'unit' => 'm' ),
	array( 'label' => pj_t( 'Laufökonomie', 'Running economy' ),  'value' => '182',                  'unit' => 'ml/kg/km' ),
);

/*
 * Bild-Cluster: Dateiname in assets/img/ (ohne .jpg) und Zeilenumbruch danach.
 * Jedes Bild wird vollständig gezeigt (keine Beschnitte); die Bilder einer Zeile
 * werden automatisch auf gleiche Höhe skaliert.
 * Umbruch: 'd' = nur Desktop, 'm' = nur Handy, 'dm' = immer, '' = kein Umbruch.
 */
$pj_about_photos = array(
	array( 'about-main',      '' ),
	array( 'race-cross',      'm' ),
	array( 'about-portrait',  'd' ),
	array( 'race-b2run',      'm' ),
	array( 'about-rad-tal',   '' ),
	array( 'race-livestream', 'dm' ),
	array( 'about-accent',    '' ),
	array( 'race-wettkampf',  '' ),
);
$pj_race_photos = array(
	array( 'race-strassenlauf', '' ),
	array( 'race-bahn',         'm' ),
	array( 'about-accent',      '' ),
	array( 'race-zielgerade',   'm' ),
	array( 'about-rad-pass',    'd' ),
	array( 'race-berlin-hm',    '' ),
	array( 'about-rad-strasse', 'm' ),
	array( 'about-gipfel',      '' ),
	array( 'philosophie',       '' ),
);

/*
 * Werdegang. Weitere Einträge einfach hier ergänzen.
 * - $cv_items: Karten; 'to' => null bedeutet "bis heute", 'to' == 'from' ein einzelnes Jahr.
 *   'mark' => true setzt zusätzlich einen Ring auf die Zeitachse (einzelnes Ereignis).
 * - $cv_bars:  Zeitraum-Balken neben der Achse; 'lane' 1 = direkt an der Achse, 2 = außen;
 *   'style' => 'pause' zeichnet den Balken schraffiert (z. B. Verletzungspause).
 */
$cv_first_year = 2018;
$cv_last_year  = 2027;
$cv_items      = array(
	'sport' => array(
		array( 'from' => 2018, 'to' => 2018, 'mark' => true, 'title' => pj_t( 'Einstieg in das leistungsorientierte Laufen', 'Start of competitive running' ), 'text' => '' ),
		array( 'from' => 2021, 'to' => 2021, 'mark' => true, 'title' => pj_t( 'DM U23-Mannschaft', 'German U23 Championships (team)' ), 'text' => pj_t( '🥈 2. Platz Crosslauf · 🥉 3. Platz 10 km Straße', '🥈 2nd place cross country · 🥉 3rd place 10 km road' ) ),
		array( 'from' => 2022, 'to' => 2022, 'mark' => true, 'title' => pj_t( 'Bestzeiten', 'Personal bests' ), 'text' => pj_t( '1500 m · 5000 m · 10 km · Halbmarathon', '1500 m · 5000 m · 10 km · half marathon' ) ),
		array( 'from' => 2023, 'to' => 2024, 'mark' => false, 'title' => pj_t( 'Verletzungspause und Wiedereinstieg', 'Injury break and comeback' ), 'text' => '' ),
		array( 'from' => 2025, 'to' => 2025, 'mark' => true, 'title' => pj_t( 'Rückkehr auf die Bahn', 'Return to the track' ), 'text' => pj_t( '🥇 Sieg B2Run Karlsruhe · Bestzeit 3000 m', '🥇 Win at B2Run Karlsruhe · 3000 m personal best' ) ),
	),
	'work'  => array(
		array( 'from' => 2019, 'to' => 2019, 'mark' => true, 'title' => pj_t( 'WLV C-Trainerlizenz', 'WLV C coaching licence' ), 'text' => pj_t( 'Württembergischer Leichtathletik-Verband', 'Württemberg Athletics Association' ) ),
		array( 'from' => 2020, 'to' => 2023, 'mark' => false, 'title' => pj_t( 'B.Sc. Physik', 'B.Sc. Physics' ), 'text' => pj_t( 'Karlsruher Institut für Technologie (KIT)', 'Karlsruhe Institute of Technology (KIT)' ) ),
		array( 'from' => 2023, 'to' => 2025, 'mark' => false, 'title' => pj_t( 'M.Sc. Physik', 'M.Sc. Physics' ), 'text' => pj_t( 'Karlsruher Institut für Technologie (KIT)', 'Karlsruhe Institute of Technology (KIT)' ) ),
		array( 'from' => 2026, 'to' => null, 'mark' => false, 'title' => pj_t( 'Promotion im Quantencomputing für die Hochenergiephysik', 'PhD in quantum computing for high-energy physics' ), 'text' => pj_t( 'Doktorand am KIT / Universität Tübingen', 'PhD student at KIT / University of Tübingen' ) ),
		array( 'from' => 2027, 'to' => 2027, 'mark' => true, 'title' => pj_t( 'DLV B-Trainerlizenz', 'DLV B coaching licence' ), 'text' => pj_t( 'Deutscher Leichtathletik-Verband', 'German Athletics Association' ) ),
	),
);
$cv_bars = array(
	'sport' => array(
		array( 'from' => 2018, 'to' => 2022, 'lane' => 1, 'style' => '' ),
		array( 'from' => 2023, 'to' => 2024, 'lane' => 1, 'style' => 'pause' ),
		array( 'from' => 2025, 'to' => null, 'lane' => 1, 'style' => '' ),
	),
	'work'  => array(
		array( 'from' => 2020, 'to' => 2023, 'lane' => 1, 'style' => '' ),
		array( 'from' => 2023, 'to' => 2025, 'lane' => 2, 'style' => '' ),
		array( 'from' => 2026, 'to' => null, 'lane' => 1, 'style' => '' ),
	),
);
?>

<!-- HERO -->
<section class="hero">
	<div class="hero-media"></div>
	<div class="hero-grid" aria-hidden="true"></div>
	<div class="container hero-content">
		<div class="hero-copy">
			<div class="eyebrow"><span class="eyebrow-idx"><?php pj_e( 'Laufcoaching', 'Running coaching' ); ?></span><?php pj_e( 'Individuell &middot; erfahren &middot; wissenschaftlich fundiert', 'Individual &middot; experienced &middot; science&#8209;based' ); ?></div>
			<h1><span class="h1-top"><?php pj_e( 'Lauftraining ist keine Quantenphysik:', 'Running is no quantum physics:' ); ?></span> <em><?php pj_e( 'Mit individuellem Trainingsplan zu deinem persönlichen Ziel. Immer angepasst an deinen Alltag und deine aktuelle Situation', 'Reach your personal goal with an individual training plan adjusted to your current situation' ); ?></em></h1>
			<div class="hero-actions">
				<a href="#kontakt" class="btn btn-primary"><?php pj_e( 'Kostenloses Erstgespräch sichern', 'Book your free initial call' ); ?></a>
				<a href="#philosophie" class="btn btn-ghost"><?php pj_e( 'So arbeite ich', 'How I work' ); ?></a>
			</div>
		</div>

		<div class="hero-stats">
			<span class="hero-wave" aria-hidden="true"></span>
			<div><span class="k">5 km</span><strong>14:45</strong><span><?php pj_e( 'Bestzeit', 'Personal best' ); ?></span></div>
			<div><span class="k"><?php pj_e( 'Erfahrung', 'Experience' ); ?></span><strong><?php pj_e( '9 Jahre', '9 years' ); ?></strong><span><?php pj_e( 'im Leistungssport', 'in running' ); ?></span></div>
			<div><span class="k"><?php pj_e( 'Trainerlizenz', 'Coaching licence' ); ?></span><strong>DLV B</strong><span><?php pj_e( 'lizenziert seit 2019', 'licensed since 2019' ); ?></span></div>
			<div><span class="k"><?php pj_e( 'Beruflich', 'Profession' ); ?></span><strong><?php pj_e( 'Doktorand', 'PhD student' ); ?></strong><span><?php pj_e( 'Quantencomputing &middot; Karlsruhe / Tübingen', 'Quantum computing &middot; Karlsruhe / Tübingen' ); ?></span></div>
		</div>
	</div>
</section>

<!-- ÜBER MICH -->
<section id="ueber-mich" class="section">
	<div class="container">
		<?php pj_section_marker( pj_t( 'Über mich', 'About me' ) ); ?>

		<div class="about-grid">
			<div class="reveal">
				<h2><?php pj_e( 'Vom Läufer zum Trainer – mit dem Blick eines Physikers', 'From runner to coach – with a physicist’s eye' ); ?></h2>
				<p class="lead"><?php pj_e(
					'Seit 2018 laufe ich leistungsorientiert, laufe dabei bis zu 140 km in der Woche und habe bereits Medaillen bei Deutschen Meisterschaften gewinnen können. Gleichzeitig kenne ich die Geduld und die Tricks, die es benötigt, um Verletzungspausen zu überstehen, sowie die Herausforderung, um 4:50 Uhr die Laufschuhe zu schnüren, zu trainieren und danach 10 h zu arbeiten.',
					'I’ve been running competitively since 2018, covering up to 140 km a week, and have won medals at German national championships. At the same time, I know the patience and the tricks it takes to get through injury breaks – and the challenge of lacing up at 4:50 am, training, and then working a 10-hour day.'
				); ?></p>
				<p><?php pj_e(
					'Gepaart mit meiner B-Lizenz des Deutschen Leichtathletik-Verbands und dem Studium zahlreicher sportwissenschaftlicher Literatur gebe ich dieses Wissen strukturiert weiter und helfe dir zusätzlich, die Zeichen deines Körpers zu interpretieren. Meine wissenschaftliche Arbeit in der Quantenphysik nutze ich dazu, um aus deinen Trainingsdaten statistisch signifikante Informationen zu ziehen und dein Training präzise daran anzupassen. Ein solches an deinen Körper, Alltag und Leistungsstand angepasstes Training bekommst du mit einem KI-erstellten oder starren Plan nicht.',
					'Combined with my B licence from the German Athletics Association (DLV) and the study of a wide range of sports science literature, I pass this knowledge on in a structured way and help you take your body’s signals into account. I use my scientific work in quantum physics to extract statistically significant information from your training data and to adapt your training precisely. Training tailored like this to your body, your everyday life and your current level is something an AI-generated or fixed plan can’t give you.'
				); ?></p>
			</div>

			<div class="collage collage-about reveal">
				<?php pj_collage( $pj_about_photos ); ?>
			</div>
		</div>

		<div class="cv reveal">
			<div class="cv-head">
				<h3><?php pj_e( 'Werdegang', 'Career' ); ?></h3>
			</div>

			<div class="cv-columns" aria-hidden="true">
				<span class="is-sport"><?php pj_e( 'Sportlicher Werdegang', 'Athletic career' ); ?></span>
				<span class="is-axis"><?php pj_e( 'Jahr', 'Year' ); ?></span>
				<span class="is-work"><?php pj_e( 'Beruflicher Werdegang', 'Professional career' ); ?></span>
			</div>

			<div class="cv-timeline" style="--rows: <?php echo (int) ( $cv_last_year - $cv_first_year + 1 ); ?>">
				<span class="cv-axis" aria-hidden="true"></span>
				<?php for ( $y = $cv_first_year; $y <= $cv_last_year; $y++ ) : ?>
					<span class="cv-year" style="--row: <?php echo (int) ( $y - $cv_first_year + 1 ); ?>" aria-hidden="true"><?php echo (int) $y; ?></span>
				<?php endfor; ?>

				<?php foreach ( $cv_bars as $side => $bars ) :
					foreach ( $bars as $bar ) :
						$is_open = null === $bar['to'];
						$row_to  = ( $is_open ? $cv_last_year : $bar['to'] ) - $cv_first_year + 2;
						$classes = 'cv-bar is-' . $side . ' lane-' . (int) $bar['lane'] . ( $is_open ? ' is-open' : '' ) . ( 'pause' === $bar['style'] ? ' is-pause' : '' );
						?>
						<span class="<?php echo esc_attr( $classes ); ?>" style="--from: <?php echo (int) ( $bar['from'] - $cv_first_year + 1 ); ?>; --to: <?php echo (int) $row_to; ?>" aria-hidden="true"></span>
					<?php endforeach;
				endforeach; ?>

				<?php foreach ( $cv_items as $side => $entries ) :
					foreach ( $entries as $entry ) :
						$row_from = $entry['from'] - $cv_first_year + 1;
						if ( $entry['from'] === $entry['to'] ) {
							$when = (string) $entry['from'];
						} else {
							$when = $entry['from'] . ' – ' . ( null === $entry['to'] ? pj_t( 'heute', 'today' ) : $entry['to'] );
						}
						if ( $entry['mark'] ) : ?>
							<span class="cv-point is-<?php echo esc_attr( $side ); ?>" style="--row: <?php echo (int) $row_from; ?>" aria-hidden="true"></span>
						<?php endif; ?>
						<div class="cv-item is-<?php echo esc_attr( $side ); ?>" style="--row: <?php echo (int) $row_from; ?>; order: <?php echo (int) ( $entry['from'] * 10 + ( 'sport' === $side ? 1 : 2 ) ); ?>">
							<span class="cv-when"><?php echo esc_html( $when ); ?></span>
							<h4><?php echo esc_html( $entry['title'] ); ?></h4>
							<?php if ( '' !== $entry['text'] ) : ?>
								<p><?php echo esc_html( $entry['text'] ); ?></p>
							<?php endif; ?>
						</div>
					<?php endforeach;
				endforeach; ?>
			</div>
		</div>
	</div>
</section>

<!-- MEINE PHILOSOPHIE -->
<section id="philosophie" class="section section-photo photo-philosophie">
	<div class="photo-media" aria-hidden="true"></div>
	<div class="photo-deco deco-fit" aria-hidden="true"></div>
	<div class="container">
		<?php pj_section_marker( pj_t( 'Meine Philosophie', 'My philosophy' ) ); ?>
		<div class="section-head reveal">
			<h2><?php pj_e( 'Training ist kein Zufall, sondern Wissenschaft, Leidenschaft, Konstanz und Disziplin.', 'Training is no coincidence – it’s science, passion, consistency and discipline.' ); ?></h2>
		</div>

		<div class="principles reveal">
			<div class="principle">
				<span class="num">A</span>
				<h4><?php pj_e( 'Konstanz ist der Schlüssel', 'Consistency is key' ); ?></h4>
				<p><?php pj_e(
					'Verbesserungen und Erfolge erreichst du nicht durch die eine, perfekte Einheit, sondern durch konstantes Training über Wochen, Monate und Jahre. Deine langfristige, nachhaltige Entwicklung steht klar im Vordergrund.',
					'Progress and success don’t come from one perfect session, but from consistent training over weeks, months and years. Your long-term, sustainable development clearly comes first.'
				); ?></p>
			</div>
			<div class="principle">
				<span class="num">B</span>
				<h4><?php pj_e( 'Präzision', 'Precision' ); ?></h4>
				<p><?php pj_e(
					'Laufen ist ein einfacher Sport, erfordert jedoch eine hohe Präzision. Jede geplante Einheit verfolgt ein genau formuliertes Ziel. Um dieses verlässlich zu erreichen, ermittle ich anhand deiner Daten die optimale Intensität, um den gewünschten Effekt zu erzielen.',
					'Running is a simple sport, but it demands a high level of precision. Every planned session has a clearly defined goal. To reach it reliably, I use your data to determine the optimal intensity for the desired effect.'
				); ?></p>
			</div>
			<div class="principle">
				<span class="num">C</span>
				<h4><?php pj_e( 'Flexibilität', 'Flexibility' ); ?></h4>
				<p><?php pj_e(
					'Die Herausforderungen des Alltags erschweren ein zielführendes Training. Damit du diese Herausforderungen erfolgreich meistern kannst, erhältst du genügend Flexibilität und Freiheiten in deinem Trainingsplan; immer an die wöchentliche Situation angepasst.',
					'The challenges of everyday life make goal-oriented training harder. To help you master them, your training plan gives you plenty of flexibility and freedom – always adapted to the situation of the week.'
				); ?></p>
			</div>
		</div>

		<blockquote class="pj-quote reveal">
			<p><?php pj_e( 'Arbeite mit deinem Körper, nicht gegen ihn.', 'Work with your body, not against it.' ); ?></p>
		</blockquote>
	</div>
</section>

<!-- MEINE PHILOSOPHIE: Methode & Plattform -->
<section class="section section-continued grid-bg" aria-label="<?php echo esc_attr( pj_t( 'So entsteht dein Trainingsplan', 'How your training plan is created' ) ); ?>">
	<div class="container">
		<div class="method-head reveal">
			<h3 class="sub-head"><?php pj_e( 'So entsteht dein Trainingsplan', 'How your training plan is created' ); ?></h3>
			<img class="head-deco deco-bloch" src="<?php echo esc_url( $theme_uri ); ?>/assets/img/deco-bloch.svg" alt="" aria-hidden="true" width="300" height="320">
		</div>
		<ol class="method-steps reveal">
			<li class="method-step">
				<div class="step-top">
					<span class="step-no">01</span>
					<svg viewBox="0 0 36 36" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><circle cx="18" cy="20" r="11"/><path d="M15 4h6M18 4v5"/><path class="hl" d="M18 20l5-5"/><path d="M28 10l2-2"/></svg>
				</div>
				<h4><?php pj_e( 'Messen', 'Measure' ); ?></h4>
				<p><?php pj_e(
					'Im Erstgespräch spreche ich mit dir über deine Trainingshistorie, deine Ziele, deinen Alltag, meine Trainingsphilosophie und mögliche Ansatzpunkte für dein zukünftiges Training.',
					'In our initial call, we talk about your training history, your goals, your everyday life, my training philosophy and possible starting points for your future training.'
				); ?></p>
			</li>
			<li class="method-step">
				<div class="step-top">
					<span class="step-no">02</span>
					<svg viewBox="0 0 36 36" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 5v26h26"/><path class="hl" d="M8 26c4-1 6-12 10-12s5 7 8 7 3-6 5-8"/><circle cx="12" cy="22" r="1.2" fill="currentColor"/><circle cx="18" cy="15" r="1.2" fill="currentColor"/><circle cx="25" cy="20" r="1.2" fill="currentColor"/></svg>
				</div>
				<h4><?php pj_e( 'Modellieren', 'Model' ); ?></h4>
				<p><?php pj_e(
					'Aus deinen Daten leite ich mithilfe sportwissenschaftlicher Modelle deine individuellen Trainingsbereiche ab und überlege mir eine Blaupause für deine Woche.',
					'Using sports science models, I derive your individual training zones from your data and draft a blueprint for your week.'
				); ?></p>
			</li>
			<li class="method-step">
				<div class="step-top">
					<span class="step-no">03</span>
					<svg viewBox="0 0 36 36" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="7" width="26" height="24" rx="3"/><path d="M5 14h26M12 4v6M24 4v6"/><path class="hl" d="M10 20h4M17 20h4M24 20h2M10 25h4M17 25h6"/></svg>
				</div>
				<h4><?php pj_e( 'Planen', 'Plan' ); ?></h4>
				<p><?php pj_e(
					'Ausgehend von deinem Ziel stelle ich einen Jahresplan auf. Die Details der einzelnen Wochen lege ich in Absprache mit dir immer 1–2 Wochen im Voraus und an deinen Alltag angepasst fest.',
					'Starting from your goal, I set up an annual plan. I work out the details of each week together with you, always 1–2 weeks in advance and adapted to your everyday life.'
				); ?></p>
			</li>
			<li class="method-step">
				<div class="step-top">
					<span class="step-no">04</span>
					<svg viewBox="0 0 36 36" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M29 15a11 11 0 0 0-20-5"/><path d="M8 4v6h6"/><path class="hl" d="M7 21a11 11 0 0 0 20 5"/><path class="hl" d="M28 32v-6h-6"/></svg>
				</div>
				<h4><?php pj_e( 'Anpassen', 'Adapt' ); ?></h4>
				<p><?php pj_e(
					'Ich werte deine Trainingsdaten laufend aus und bleibe in engem Austausch mit dir. Auf dieser Basis aus Daten und Körpergefühl steuere ich die Feinheiten deines Trainings und nehme nötige Anpassungen vor.',
					'I continuously analyse your training data and stay in close contact with you. Based on both data and how your body feels, I fine-tune your training and make any necessary adjustments.'
				); ?></p>
			</li>
		</ol>
		<div class="method-loop reveal">
			<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a9 9 0 1 1-3-6.7"/><path d="M21 4v5h-5"/></svg>
			<span><?php pj_e( 'Planung &middot; Auswertung &middot; Anpassung &middot; Wiederholen', 'Plan &middot; Analyse &middot; Adapt &middot; Repeat' ); ?></span>
		</div>

		<div class="platform-card reveal">
			<div class="platform-icon" aria-hidden="true">
				<svg viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="6" width="32" height="24" rx="3"/><path d="M14 35h12M20 30v5"/><path class="hl" d="M9 24l6-7 5 4 6-9 5 5"/></svg>
			</div>
			<div class="platform-text">
				<span class="k"><?php pj_e( 'Mein eigenes Werkzeug für Trainingsanalyse und Planung', 'My own tool for training analysis and planning' ); ?></span>
				<h3><?php echo esc_html( $planning_name ); ?></h3>
				<p><?php pj_e(
					'Hier kannst du dein Training protokollieren und analysieren sowie deinen Plan einsehen. Hiermit berechne ich die ideale Trainingsintensität für jede deiner Einheiten. Außerdem kannst du deinen inneren Datenfreak ausleben und viele verschiedene Analysen und Graphen (wie Umfänge, Intensitätsverteilung, Verletzungsrisiko und viele mehr) ansehen.',
					'Here you can log and analyse your training and view your plan. I use it to calculate the ideal intensity for each of your sessions. And you can unleash your inner data geek with lots of different analyses and charts (such as volume, intensity distribution, injury risk and many more).'
				); ?></p>
			</div>
			<?php if ( $planning_url ) : ?>
				<a class="btn btn-dark" href="<?php echo esc_url( $planning_url ); ?>" target="_blank" rel="noopener"><?php pj_e( 'Zur Plattform', 'Open platform' ); ?> <span aria-hidden="true">↗</span></a>
			<?php else : ?>
				<span class="btn btn-dark is-disabled" data-placeholder title="URL in functions.php unter planning_url eintragen"><?php pj_e( 'Link folgt', 'Link coming soon' ); ?></span>
			<?php endif; ?>
		</div>

	</div>

	<?php
	// Ausschnitte aus der Plattform (Beispieldaten), laufen periodisch von links nach rechts durch.
	$platform_shots = array(
		array( 'kpi-fitness',    671,  400, pj_t( 'Kennzahl Fitness (CTL)', 'Fitness metric (CTL)' ), '' ),
		array( 'form',           1116, 520, pj_t( 'Verlauf von Fitness, Ermüdung und Form über zwölf Wochen', 'Fitness, fatigue and form over twelve weeks' ), '' ),
		array( 'aufbauwoche',    2331, 520, pj_t( 'Wochenplan einer Aufbauwoche', 'Weekly plan of a build-up week' ), '' ),
		array( 'kpi-umfang',     671,  400, pj_t( 'Kennzahl Wochenumfang', 'Weekly volume metric' ), '' ),
		array( 'umfang',         1107, 520, pj_t( 'Wochenumfang nach Trainingszonen', 'Weekly volume by training zone' ), '' ),
		array( 'kpi-acwr',       671,  400, pj_t( 'Kennzahl A:C-Ratio', 'A:C ratio metric' ), '' ),
		array( 'acwr',           1037, 520, pj_t( 'A:C-Ratio mit Sweet Spot und Gefahrenzone', 'A:C ratio with sweet spot and danger zone' ), '' ),
		array( 'wettkampfwoche', 2385, 520, pj_t( 'Wochenplan einer Wettkampfwoche', 'Weekly plan of a race week' ), '' ),
		array( 'kpi-vo2max',     671,  400, pj_t( 'Kennzahl VO2max', 'VO2max metric' ), '' ),
		array( 'zonen',          961,  520, pj_t( 'Zonenverteilung über zwölf Wochen', 'Zone distribution over twelve weeks' ), '' ),
		array( 'vo2max',         1355, 520, pj_t( 'Verlauf der effektiven VO2max', 'Effective VO2max over time' ), '' ),
	);
	?>
	<div class="platform-marquee reveal" role="region" aria-label="<?php echo esc_attr( sprintf( pj_t( 'Ausschnitte aus der Plattform %s mit Beispieldaten', 'Screenshots of the %s platform with sample data' ), $planning_name ) ); ?>">
		<div class="marquee-track">
			<?php for ( $copy = 0; $copy < 2; $copy++ ) : ?>
				<div class="marquee-set"<?php echo $copy ? ' aria-hidden="true"' : ''; ?>>
					<?php foreach ( $platform_shots as $shot ) : ?>
						<div class="pm-item<?php echo $shot[4] ? ' has-label' : ''; ?>">
							<?php if ( $shot[4] ) : ?><span class="pm-label" aria-hidden="true"><?php echo esc_html( $shot[4] ); ?></span><?php endif; ?>
							<img src="<?php echo esc_url( $theme_uri . '/assets/img/platform/' . $shot[0] . '.webp' ); ?>" width="<?php echo (int) $shot[1]; ?>" height="<?php echo (int) $shot[2]; ?>" alt="<?php echo $copy ? '' : esc_attr( $shot[3] ); ?>" decoding="async">
						</div>
					<?php endforeach; ?>
				</div>
			<?php endfor; ?>
		</div>
	</div>
</section>

<!-- ANGEBOT -->
<section id="angebot" class="section">
	<div class="container">
		<?php pj_section_marker( pj_t( 'Angebot', 'Coaching' ) ); ?>
		<div class="section-head reveal">
			<h2><?php pj_e( 'Online-Laufcoaching', 'Online running coaching' ); ?></h2>
			<p><?php pj_e(
				'Du bekommst einen individuell auf dich abgestimmten Trainingsplan, basierend auf jahrelanger Erfahrung und datengetriebenen, wissenschaftlichen Methoden, sowie wöchentliche Absprachen und Tipps zu deinem Training. Und das alles egal, wo du dich befindest: Ganz einfach remote auf deinem Laptop oder Handy. Langeweile ist damit Geschichte!',
				'You get a training plan tailored individually to you, based on years of experience and data-driven, scientific methods, plus weekly check-ins and tips for your training. And all of that wherever you are: simply remotely on your laptop or phone. Boredom is history!'
			); ?></p>
		</div>

		<div class="offer-grid">
			<div class="price-card reveal">
				<div class="k"><?php pj_e( 'Online-Laufcoaching &middot; 1:1', 'Online running coaching &middot; 1:1' ); ?></div>
				<div class="price"><?php pj_e( '150&nbsp;€ <small>/ Monat</small>', '€150 <small>/ month</small>' ); ?></div>
				<p><?php pj_e( 'Individuell angepasste Trainingspläne, persönliche Betreuung &amp; Auswertung.', 'Individually tailored training plans, personal support &amp; analysis.' ); ?></p>
				<ul class="offer-perks">
					<li><?php pj_e( 'Individueller, datenbasierter Trainingsplan', 'Individual, data-based training plan' ); ?></li>
					<li><?php pj_e( 'Gezieltes Kraft- und Athletiktraining', 'Targeted strength and conditioning' ); ?></li>
					<li><?php pj_e( 'Laufende Auswertung deiner Trainingsdaten', 'Ongoing analysis of your training data' ); ?></li>
					<li><?php pj_e( 'Wöchentliche Anpassung anhand deiner Umstände', 'Weekly adjustments based on your circumstances' ); ?></li>
					<li><?php pj_e( 'Persönlicher Austausch per WhatsApp/E-Mail', 'Personal exchange via WhatsApp/email' ); ?></li>
				</ul>
				<a href="#kontakt" class="btn btn-primary btn-block"><?php pj_e( 'Jetzt starten', 'Get started' ); ?></a>
			</div>

			<div class="offer-copy reveal">
				<h3><?php pj_e( 'Für wen ist das Coaching gedacht?', 'Who is the coaching for?' ); ?></h3>
				<p><?php pj_e( 'Wenn eine der folgenden Situationen bei dir zutrifft, bist du bei mir genau richtig aufgehoben:', 'If any of the following applies to you, you’re in exactly the right place:' ); ?></p>

				<div class="target-grid">
					<div class="target-chip"><?php pj_e( '"Ich will mit dem Laufen anfangen."', '“I want to start running.”' ); ?></div>
					<div class="target-chip"><?php pj_e( '"Ich will meine Bestzeiten verbessern."', '“I want to improve my personal bests.”' ); ?></div>
					<div class="target-chip"><?php pj_e( '"Ich will an nationalen Meisterschaften teilnehmen und vorne mitlaufen."', '“I want to compete at national championships and run at the front.”' ); ?></div>
					<div class="target-chip"><?php pj_e( '"Ich arbeite Vollzeit und habe Schwierigkeiten, ein strukturiertes Training in meinen Alltag zu integrieren."', '“I work full-time and struggle to fit structured training into my everyday life.”' ); ?></div>
					<div class="target-chip"><?php pj_e( '"Ich möchte meinen ersten Marathon/Halbmarathon laufen."', '“I want to run my first marathon/half marathon.”' ); ?></div>
					<div class="target-chip"><?php pj_e( '"Meine Leistung stagniert seit einiger Zeit und ich weiß nicht, wie ich mich weiter verbessern kann."', '“My performance has plateaued for a while and I don’t know how to keep improving.”' ); ?></div>
					<div class="target-chip"><?php pj_e( '"Ich habe immer mit Verletzungen zu kämpfen und werde durch diese am Training gehindert."', '“I keep struggling with injuries that stop me from training.”' ); ?></div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- BESTZEITEN & ERFOLGE -->
<section id="erfolge" class="section section-photo photo-erfolge">
	<div class="photo-media" aria-hidden="true"></div>
	<div class="photo-deco deco-gauss" aria-hidden="true"></div>
	<div class="container">
		<?php pj_section_marker( pj_t( 'Bestzeiten & Zahlen', 'Personal bests & numbers' ) ); ?>
		<div class="section-head reveal">
			<h2><?php pj_e( 'Ich als Athlet', 'Me as an athlete' ); ?></h2>
			<p><?php pj_e(
				'Bestzeiten sind der Lohn von erfolgreichem Training und harter Arbeit über Monate hinweg. Gestützt wird dieses Training durch physiologische Observablen.',
				'Personal bests are the reward for successful training and hard work, week after week. This training is supported by physiological observables.'
			); ?></p>
		</div>

		<div class="results-grid">
			<div class="results-main">
				<div class="pb-wrap reveal">
					<table class="pb-table">
						<thead>
							<tr>
								<th scope="col"><?php pj_e( 'Distanz', 'Distance' ); ?></th>
								<th scope="col"><?php pj_e( 'Bestzeit', 'Personal best' ); ?></th>
								<th scope="col" class="col-year"><?php pj_e( 'Jahr', 'Year' ); ?></th>
								<th scope="col" class="col-pace"><?php pj_e( 'Ø Pace', 'Avg. pace' ); ?></th>
								<th scope="col" class="col-bar"><?php pj_e( 'Ø Tempo', 'Avg. speed' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $pj_pbs as $pb ) :
								$seconds   = pj_time_to_seconds( $pb['time'] );
								$km        = $pb['meters'] / 1000;
								$pace      = (int) round( $seconds / $km );
								$speed     = $km / ( $seconds / 3600 );
								$bar_width = min( 100, $speed / $pj_speed_scale_max * 100 );
								?>
								<tr>
									<td><?php echo esc_html( $pb['label'] ); ?></td>
									<td class="time"><?php echo esc_html( $pb['time'] ); ?></td>
									<td class="year col-year"><?php echo (int) $pb['year']; ?></td>
									<td class="pace col-pace"><?php echo esc_html( sprintf( '%d:%02d', intdiv( $pace, 60 ), $pace % 60 ) ); ?> <span class="unit">/km</span></td>
									<td class="col-bar">
										<div class="speed-bar">
											<span class="track" aria-hidden="true"><span class="fill" style="--v: <?php echo esc_attr( number_format( $bar_width, 1, '.', '' ) ); ?>%"></span></span>
											<span class="speed"><?php echo esc_html( number_format( $speed, 1, $is_en ? '.' : ',', '' ) ); ?> <span class="unit">km/h</span></span>
										</div>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
				<p class="wa-link reveal">
					<a class="btn btn-ghost" href="https://worldathletics.org/athletes/germany/paul-jelden-14983456" target="_blank" rel="noopener noreferrer"><?php pj_e( 'Mein Profil bei World Athletics', 'My World Athletics profile' ); ?> <span aria-hidden="true">↗</span></a>
				</p>
			</div>

			<div class="diag reveal">
				<h3 class="diag-head"><?php pj_e( 'Leistungsdiagnostik', 'Performance diagnostics' ); ?></h3>
				<dl class="diag-grid">
					<?php foreach ( $pj_diagnostics as $d ) : ?>
						<div class="diag-item">
							<dt><?php echo esc_html( $d['label'] ); ?></dt>
							<dd class="diag-value"><?php echo esc_html( $d['value'] ); ?> <span class="unit"><?php echo esc_html( $d['unit'] ); ?></span></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			</div>

		</div>

		<div class="collage collage-race reveal">
			<?php pj_collage( $pj_race_photos ); ?>
		</div>
	</div>
</section>

<!-- KONTAKT -->
<section id="kontakt" class="section section-bg-alt">
	<div class="container">
		<?php pj_section_marker( pj_t( 'Kontakt', 'Contact' ) ); ?>
		<div class="section-head has-deco reveal">
			<div>
				<h2><?php pj_e( 'Lass uns über dein Training sprechen.', 'Let’s talk about your training.' ); ?></h2>
				<p><?php pj_e(
					'Schreib mir kurz, wo du aktuell stehst und was dein Ziel ist – ich melde mich zeitnah für dein kostenloses Erstgespräch. Dort können wir mehr ins Detail gehen und überlegen, wie wir bestmöglich ein erfolgversprechendes Training in deinen Alltag integrieren können, wo du unausgeschöpftes Potenzial hast und allgemein, wie du dein persönliches Ziel erreichen kannst.',
					'Send me a short message about where you stand and what your goal is – I’ll get back to you promptly to arrange your free initial call. There we can go into more detail and work out how best to fit effective training into your everyday life, where you have untapped potential and, in general, how you can reach your personal goal.'
				); ?></p>
			</div>
			<img class="head-deco deco-acwr" src="<?php echo esc_url( $theme_uri ); ?>/assets/img/deco-acwr.svg" alt="" aria-hidden="true" width="440" height="230">
		</div>

		<div class="contact-grid">
			<div class="contact-side reveal">
			<div class="contact-info-card">
				<h3><?php pj_e( 'Direkt erreichbar', 'Reach me directly' ); ?></h3>
				<p><?php pj_e( 'Am schnellsten erreichst du mich per WhatsApp oder E-Mail.', 'The quickest way to reach me is via WhatsApp or email.' ); ?></p>

				<a class="contact-channel" href="https://wa.me/<?php echo esc_attr( pj_get_option( 'whatsapp_number' ) ); ?>?text=<?php echo esc_attr( rawurlencode( pj_get_option( 'whatsapp_message' ) ) ); ?>" target="_blank" rel="noopener noreferrer">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="#25D366" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
					<span>WhatsApp<small><?php pj_e( 'Direkt chatten', 'Chat directly' ); ?></small></span>
				</a>
				<a class="contact-channel" href="mailto:<?php echo esc_attr( pj_get_option( 'email' ) ); ?>">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
					<span><?php echo str_replace( '@', '@<wbr>', esc_html( pj_get_option( 'email' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- bereits escaped, nur Umbruchhilfe ergänzt ?><small><?php pj_e( 'E-Mail', 'Email' ); ?></small></span>
				</a>
			</div>
			</div>

			<div class="reveal">
				<div class="contact-form">
					<?php if ( 'success' === $contact_status ) : ?>
						<div class="form-feedback success"><?php pj_e( 'Danke für deine Nachricht! Ich melde mich schnellstmöglich bei dir.', 'Thanks for your message! I’ll get back to you as soon as possible.' ); ?></div>
					<?php elseif ( 'error' === $contact_status ) : ?>
						<div class="form-feedback error"><?php pj_e( 'Da ist etwas schiefgelaufen. Bitte versuch es erneut oder schreib mir direkt per WhatsApp/E-Mail.', 'Something went wrong. Please try again or message me directly via WhatsApp/email.' ); ?></div>
					<?php endif; ?>

					<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
						<input type="hidden" name="action" value="pj_contact_form">
						<input type="hidden" name="pj_lang" value="<?php echo esc_attr( pj_lang() ); ?>">
						<?php wp_nonce_field( 'pj_contact_form', 'pj_contact_nonce' ); ?>
						<input class="form-hp" type="text" name="pj_website" tabindex="-1" autocomplete="off">

						<div class="form-row">
							<div class="form-group">
								<label for="pj_name">Name</label>
								<input type="text" id="pj_name" name="pj_name" required>
							</div>
							<div class="form-group">
								<label for="pj_email"><?php pj_e( 'E-Mail', 'Email' ); ?></label>
								<input type="email" id="pj_email" name="pj_email" required>
							</div>
						</div>

						<div class="form-group">
							<label for="pj_goal"><?php pj_e( 'Dein Ziel', 'Your goal' ); ?></label>
							<input type="text" id="pj_goal" name="pj_goal" maxlength="200" placeholder="<?php echo esc_attr( pj_t( 'z. B. Halbmarathon unter 1:45 im Herbst', 'e.g. half marathon under 1:45 this autumn' ) ); ?>">
						</div>

						<div class="form-group">
							<label for="pj_message"><?php pj_e( 'Deine Nachricht', 'Your message' ); ?></label>
							<textarea id="pj_message" name="pj_message" required placeholder="<?php echo esc_attr( pj_t( 'Erzähl mir kurz von deinem aktuellen Training: Umfang pro Woche, letzte Wettkämpfe, Verletzungen …', 'Tell me briefly about your current training: weekly volume, recent races, injuries …' ) ); ?>"></textarea>
						</div>

						<button type="submit" class="btn btn-primary btn-block"><?php pj_e( 'Nachricht senden', 'Send message' ); ?></button>
						<p class="form-note"><?php
						printf(
							pj_t( 'Mit dem Absenden stimmst du der Verarbeitung deiner Daten gemäß %s zu.', 'By submitting, you agree to the processing of your data in accordance with the %s (in German).' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							'<a href="' . esc_url( pj_link( home_url( '/datenschutzerklaerung/' ) ) ) . '">' . esc_html( pj_t( 'Datenschutzerklärung', 'privacy policy' ) ) . '</a>'
						);
						?></p>
					</form>
				</div>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
