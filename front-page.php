<?php
/**
 * Front Page – Startseite für KI-Beratung & Schulung
 * Inhalte ähnlich synced-service.com, Layout modern wie Elinext/Novomind
 *
 * @package Synced_KI_Theme
 */
get_header();
?>

<!-- Hero -->
<section class="synced-hero">
	<div class="synced-container synced-hero-grid">
		<div class="synced-hero-inner">
			<span class="synced-hero-badge">KI-Beratung &amp; Schulung</span>
			<h1 class="synced-hero-title">
				<?php if ( get_theme_mod( 'synced_hero_title' ) ) : ?>
					<?php echo wp_kses_post( get_theme_mod( 'synced_hero_title' ) ); ?>
				<?php else : ?>
					KI-Tools entwickeln. <span>Unternehmen schulen.</span>
				<?php endif; ?>
			</h1>
			<p class="synced-hero-lead">
				<?php if ( get_theme_mod( 'synced_hero_lead' ) ) : ?>
					<?php echo esc_html( get_theme_mod( 'synced_hero_lead' ) ); ?>
				<?php else : ?>
					Sichere IT-Lösungen, KI-gestützte Automatisierung und zuverlässige Infrastruktur – von der Planung bis zum Betrieb. Wir verbinden KI mit Ihrer Systemlandschaft, schulen Ihre Teams im sicheren Umgang mit Künstlicher Intelligenz und machen aus technischer Komplexität stabile, effiziente Prozesse.
				<?php endif; ?>
			</p>
			<div class="synced-hero-actions">
				<a href="<?php echo esc_url( get_theme_mod( 'synced_hero_cta_url', home_url( '/kontakt' ) ) ); ?>" class="synced-btn synced-btn-primary">
					<?php echo esc_html( get_theme_mod( 'synced_hero_cta_text', __( 'Unverbindlich beraten lassen', 'synced-ki' ) ) ); ?>
				</a>
				<a href="<?php echo esc_url( home_url( '/#ki-im-einsatz' ) ); ?>" class="synced-btn synced-btn-secondary">
					<?php esc_html_e( 'Leistungen ansehen', 'synced-ki' ); ?>
				</a>
			</div>
		</div>
		<div class="synced-hero-visual" aria-hidden="true">
			<img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=720&amp;q=80" alt="<?php esc_attr_e( 'Vernetzte Technologie und digitale Infrastruktur', 'synced-ki' ); ?>" width="720" height="480" loading="eager" />
		</div>
	</div>
</section>

<!-- Leistungen / Services -->
<section class="synced-section synced-services" id="leistungen">
	<div class="synced-container">
		<header class="synced-section-header">
			<p class="synced-section-label"><?php esc_html_e( 'Unsere Leistungen', 'synced-ki' ); ?></p>
			<h2 class="synced-section-title"><?php esc_html_e( 'Von der KI-Strategie bis zur Umsetzung', 'synced-ki' ); ?></h2>
			<p class="synced-section-desc"><?php esc_html_e( 'Wir begleiten Unternehmen in jeder Phase – von der Beratung über die Entwicklung von KI-Tools bis hin zur Schulung Ihrer Mitarbeiter.', 'synced-ki' ); ?></p>
		</header>
		<div class="synced-services-grid">
			<div class="synced-card">
				<div class="synced-card-image">
					<img src="https://images.unsplash.com/photo-1555949963-aa79dcee981c?w=600&amp;q=80" alt="<?php esc_attr_e( 'Code und Software-Entwicklung', 'synced-ki' ); ?>" width="600" height="400" loading="lazy" />
				</div>
				<div class="synced-card-icon synced-card-icon--tool" aria-hidden="true"><svg class="synced-card-icon-svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1Z"/></svg></div>
				<h3 class="synced-card-title"><?php esc_html_e( 'KI-Tool-Entwicklung', 'synced-ki' ); ?></h3>
				<p class="synced-card-desc"><?php esc_html_e( 'Individuelle Software und Automatisierungslösungen auf Basis von Machine Learning und Natural Language Processing – passend zu Ihren Prozessen.', 'synced-ki' ); ?></p>
			</div>
			<div class="synced-card">
				<div class="synced-card-image">
					<img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=600&amp;q=80" alt="<?php esc_attr_e( 'Workshop und Team-Schulung', 'synced-ki' ); ?>" width="600" height="400" loading="lazy" />
				</div>
				<div class="synced-card-icon synced-card-icon--schulung" aria-hidden="true"><svg class="synced-card-icon-svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/></svg></div>
				<h3 class="synced-card-title"><?php esc_html_e( 'KI-Schulungen', 'synced-ki' ); ?></h3>
				<p class="synced-card-desc"><?php esc_html_e( 'Praktische Workshops und Trainings für Führungskräfte und Teams: verantwortungsvoller Umgang mit KI, Prompting, Integration in den Arbeitsalltag.', 'synced-ki' ); ?></p>
			</div>
			<div class="synced-card">
				<div class="synced-card-image">
					<img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=600&amp;q=80" alt="<?php esc_attr_e( 'Beratungsgespräch und Strategie', 'synced-ki' ); ?>" width="600" height="400" loading="lazy" />
				</div>
				<div class="synced-card-icon synced-card-icon--beratung" aria-hidden="true"><svg class="synced-card-icon-svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m7 14 4-4 4 2 6-6"/></svg></div>
				<h3 class="synced-card-title"><?php esc_html_e( 'KI-Beratung', 'synced-ki' ); ?></h3>
				<p class="synced-card-desc"><?php esc_html_e( 'Strategie, Use-Case-Identifikation und Roadmap: Wir helfen Ihnen, das passende Maß an KI in Ihrem Unternehmen zu finden.', 'synced-ki' ); ?></p>
			</div>
		</div>
	</div>
</section>

<!-- KI Lösungen – AI Nodes -->
<section class="synced-section synced-visual" id="ki-im-einsatz" aria-labelledby="ki-visual-heading">
	<div class="synced-container">
		<header class="synced-nodes-header">
			<p class="synced-section-label"><?php esc_html_e( 'AI Nodes', 'synced-ki' ); ?></p>
			<h2 id="ki-visual-heading" class="synced-visual-title"><?php esc_html_e( 'KI Lösungen', 'synced-ki' ); ?></h2>
			<p class="synced-visual-desc"><?php esc_html_e( 'Die Zukunft der Business-Automatisierung ist neural, adaptiv und intelligent. Synced-Service AI Nodes vereint moderne KI-Technologien in einem orchestrierten Agenten-Netzwerk – jeder Node spezialisiert sich auf einen Geschäftsbereich und tauscht Daten untereinander aus.', 'synced-ki' ); ?></p>
			<ul class="synced-nodes-features" aria-label="<?php esc_attr_e( 'Eigenschaften', 'synced-ki' ); ?>">
				<li><span class="synced-nodes-check" aria-hidden="true"></span><?php esc_html_e( 'Selbstlernend', 'synced-ki' ); ?></li>
				<li><span class="synced-nodes-check" aria-hidden="true"></span><?php esc_html_e( 'Skalierbar', 'synced-ki' ); ?></li>
				<li><span class="synced-nodes-check" aria-hidden="true"></span><?php esc_html_e( 'DSGVO-konform', 'synced-ki' ); ?></li>
				<li><span class="synced-nodes-check" aria-hidden="true"></span><?php esc_html_e( 'Integrierbar', 'synced-ki' ); ?></li>
			</ul>
		</header>
		<div class="synced-nodes-grid">
			<article class="synced-node-card">
				<div class="synced-node-head">
					<span class="synced-node-icon synced-node-icon--ai" aria-hidden="true"><svg class="synced-node-icon-svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1Z"/></svg></span>
					<span class="synced-node-status"><?php esc_html_e( 'Processing', 'synced-ki' ); ?></span>
				</div>
				<h3 class="synced-node-title"><?php esc_html_e( 'KI Node', 'synced-ki' ); ?></h3>
				<p class="synced-node-heading"><?php esc_html_e( 'Gehirn Ihrer digitalen Infrastruktur.', 'synced-ki' ); ?></p>
				<p class="synced-node-desc"><?php esc_html_e( 'Orchestriert Systeme, analysiert Daten und automatisiert Workflows mit Reinforcement Learning.', 'synced-ki' ); ?></p>
				<div class="synced-node-tags">
					<span>Deep Learning</span><span>AutoML</span><span>Neural Networks</span>
				</div>
			</article>
			<article class="synced-node-card">
				<div class="synced-node-head">
					<span class="synced-node-icon synced-node-icon--phone" aria-hidden="true"><svg class="synced-node-icon-svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92Z"/></svg></span>
					<span class="synced-node-status"><?php esc_html_e( 'Online', 'synced-ki' ); ?></span>
				</div>
				<h3 class="synced-node-title"><?php esc_html_e( 'Telephone Node', 'synced-ki' ); ?></h3>
				<p class="synced-node-heading"><?php esc_html_e( 'Intelligente Sprachdialoge rund um die Uhr.', 'synced-ki' ); ?></p>
				<p class="synced-node-desc"><?php esc_html_e( 'Call Center, natürliche Sprachsynthese und -erkennung, Terminbuchung, 24/7-Verfügbarkeit.', 'synced-ki' ); ?></p>
				<div class="synced-node-tags">
					<span>Whisper ASR</span><span>Neural TTS</span><span>SIP</span>
				</div>
			</article>
			<article class="synced-node-card">
				<div class="synced-node-head">
					<span class="synced-node-icon synced-node-icon--mail" aria-hidden="true"><svg class="synced-node-icon-svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/></svg></span>
					<span class="synced-node-status"><?php esc_html_e( 'Active', 'synced-ki' ); ?></span>
				</div>
				<h3 class="synced-node-title"><?php esc_html_e( 'Mail Node', 'synced-ki' ); ?></h3>
				<p class="synced-node-heading"><?php esc_html_e( 'Null Inbox. Maximale Relevanz.', 'synced-ki' ); ?></p>
				<p class="synced-node-desc"><?php esc_html_e( 'Sortiert, priorisiert und beantwortet E-Mails kontextbasiert, erkennt Dringlichkeiten.', 'synced-ki' ); ?></p>
				<div class="synced-node-tags">
					<span>NLP</span><span>Auto-Drafting</span><span>Sentiment</span>
				</div>
			</article>
			<article class="synced-node-card">
				<div class="synced-node-head">
					<span class="synced-node-icon synced-node-icon--crm" aria-hidden="true"><svg class="synced-node-icon-svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
					<span class="synced-node-status"><?php esc_html_e( 'Idle', 'synced-ki' ); ?></span>
				</div>
				<h3 class="synced-node-title"><?php esc_html_e( 'CRM Node', 'synced-ki' ); ?></h3>
				<p class="synced-node-heading"><?php esc_html_e( 'Kunden verstehen. Beziehungen stärken.', 'synced-ki' ); ?></p>
				<p class="synced-node-desc"><?php esc_html_e( 'Analysiert Kundeninteraktionen mit NLU, erkennt Kaufsignale und schlägt Next-Best-Actions vor.', 'synced-ki' ); ?></p>
				<div class="synced-node-tags">
					<span>Churn Prediction</span><span>Recommendation</span><span>CLV</span>
				</div>
			</article>
			<article class="synced-node-card">
				<div class="synced-node-head">
					<span class="synced-node-icon synced-node-icon--marketing" aria-hidden="true"><svg class="synced-node-icon-svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m7 14 4-4 4 2 6-6"/></svg></span>
					<span class="synced-node-status"><?php esc_html_e( 'Active', 'synced-ki' ); ?></span>
				</div>
				<h3 class="synced-node-title"><?php esc_html_e( 'Marketing Node', 'synced-ki' ); ?></h3>
				<p class="synced-node-heading"><?php esc_html_e( 'Automatisierte Kampagnen, die konvertieren.', 'synced-ki' ); ?></p>
				<p class="synced-node-desc"><?php esc_html_e( '24/7-Marketing, Trendanalyse, Content-Generierung, Anpassung von Ad-Budgets und A/B-Tests.', 'synced-ki' ); ?></p>
				<div class="synced-node-tags">
					<span>Generative Content</span><span>Ad-Optimization</span><span>SEO</span>
				</div>
			</article>
			<article class="synced-node-card">
				<div class="synced-node-head">
					<span class="synced-node-icon synced-node-icon--business" aria-hidden="true"><svg class="synced-node-icon-svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg></span>
					<span class="synced-node-status"><?php esc_html_e( 'Active', 'synced-ki' ); ?></span>
				</div>
				<h3 class="synced-node-title"><?php esc_html_e( 'Business Node', 'synced-ki' ); ?></h3>
				<p class="synced-node-heading"><?php esc_html_e( 'Strategische Intelligenz für Entscheidungen.', 'synced-ki' ); ?></p>
				<p class="synced-node-desc"><?php esc_html_e( 'Verwandelt Geschäftsdaten in strategische Insights, Prognosen und Risikoidentifikation.', 'synced-ki' ); ?></p>
				<div class="synced-node-tags">
					<span>Time Series</span><span>Monte Carlo</span><span>KPI</span>
				</div>
			</article>
		</div>
		<p class="synced-nodes-cta">
			<a href="<?php echo esc_url( get_theme_mod( 'synced_hero_cta_url', home_url( '/kontakt' ) ) ); ?>" class="synced-btn synced-btn-primary"><?php esc_html_e( 'Demo anfragen', 'synced-ki' ); ?></a>
		</p>
	</div>
</section>

<!-- Branchen -->
<section class="synced-section synced-section-branchen" id="branchen">
	<div class="synced-container">
		<header class="synced-section-header">
			<p class="synced-section-label"><?php esc_html_e( 'Branchen', 'synced-ki' ); ?></p>
			<h2 class="synced-section-title"><?php esc_html_e( 'KI-Lösungen für Ihre Branche', 'synced-ki' ); ?></h2>
			<p class="synced-section-desc"><?php esc_html_e( 'Ob Gesundheitswesen, Finanzen, Produktion oder Handel – wir bringen KI-Expertise und Branchenverständnis zusammen.', 'synced-ki' ); ?></p>
		</header>
		<ul class="synced-branchen-list">
			<li class="synced-branche-item">
				<span class="synced-branche-num">01</span>
				<div class="synced-branche-content">
					<h3><?php esc_html_e( 'Finanz & Versicherung', 'synced-ki' ); ?></h3>
					<p><?php esc_html_e( 'Compliance, Risikoanalyse, Kundenkommunikation und Prozessautomatisierung mit KI.', 'synced-ki' ); ?></p>
				</div>
			</li>
			<li class="synced-branche-item">
				<span class="synced-branche-num">02</span>
				<div class="synced-branche-content">
					<h3><?php esc_html_e( 'Gesundheitswesen', 'synced-ki' ); ?></h3>
					<p><?php esc_html_e( 'Unterstützung bei Dokumentation, Diagnostik, Patientenkommunikation und betrieblicher Effizienz.', 'synced-ki' ); ?></p>
				</div>
			</li>
			<li class="synced-branche-item">
				<span class="synced-branche-num">03</span>
				<div class="synced-branche-content">
					<h3><?php esc_html_e( 'Handel & E-Commerce', 'synced-ki' ); ?></h3>
					<p><?php esc_html_e( 'Personalisierung, Kundenservice, Bestandsoptimierung und intelligente Preisgestaltung.', 'synced-ki' ); ?></p>
				</div>
			</li>
			<li class="synced-branche-item">
				<span class="synced-branche-num">04</span>
				<div class="synced-branche-content">
					<h3><?php esc_html_e( 'Produktion & Logistik', 'synced-ki' ); ?></h3>
					<p><?php esc_html_e( 'Vorausschauende Wartung, Qualitätssicherung, Planung und Lieferketten-Optimierung.', 'synced-ki' ); ?></p>
				</div>
			</li>
		</ul>
	</div>
</section>

<!-- Vorteile -->
<section class="synced-section synced-vorteile" id="vorteile">
	<div class="synced-container">
		<header class="synced-section-header">
			<p class="synced-section-label"><?php esc_html_e( 'Vorteile', 'synced-ki' ); ?></p>
			<h2 class="synced-section-title"><?php esc_html_e( 'Warum mit uns arbeiten?', 'synced-ki' ); ?></h2>
			<p class="synced-section-desc"><?php esc_html_e( 'Pragmatisch, transparent und auf Ihren Nutzen ausgerichtet.', 'synced-ki' ); ?></p>
		</header>
		<div class="synced-vorteile-grid">
			<div class="synced-vorteil">
				<h3><?php esc_html_e( 'Praktische Umsetzung', 'synced-ki' ); ?></h3>
				<p><?php esc_html_e( 'Nicht nur Konzepte, sondern lauffähige KI-Tools und echte Schulungserfolge in Ihrem Team.', 'synced-ki' ); ?></p>
			</div>
			<div class="synced-vorteil">
				<h3><?php esc_html_e( 'Transparenz & Vertrauen', 'synced-ki' ); ?></h3>
				<p><?php esc_html_e( 'Klare Kommunikation zu Möglichkeiten, Grenzen und verantwortungsvollem Einsatz von KI.', 'synced-ki' ); ?></p>
			</div>
			<div class="synced-vorteil">
				<h3><?php esc_html_e( 'Maßgeschneidert', 'synced-ki' ); ?></h3>
				<p><?php esc_html_e( 'Lösungen, die zu Ihren Prozessen und Ihrer Unternehmensgröße passen – keine Standardpakete von der Stange.', 'synced-ki' ); ?></p>
			</div>
		</div>
	</div>
</section>

<!-- Certifications / Trust Badges -->
<section class="synced-section synced-certifications" aria-label="<?php esc_attr_e( 'Zertifizierungen', 'synced-ki' ); ?>">
	<div class="synced-container synced-certifications-inner">
		<?php
		$cert_file = file_exists( get_template_directory() . '/assets/certifications.svg' ) ? 'certifications.svg' : 'certifications.png';
		?>
		<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/' . $cert_file ); ?>" alt="<?php esc_attr_e( 'DSGVO konform, EU AI Act konform, Software made in Germany', 'synced-ki' ); ?>" width="520" height="90" loading="lazy" />
	</div>
</section>

<!-- CTA -->
<section class="synced-section synced-cta">
	<div class="synced-container">
		<div class="synced-cta-inner">
			<h2 class="synced-cta-title"><?php esc_html_e( 'Bereit für den nächsten Schritt?', 'synced-ki' ); ?></h2>
			<p class="synced-cta-desc"><?php esc_html_e( 'Wir freuen uns auf ein unverbindliches Gespräch zu Ihren Zielen und Möglichkeiten mit KI.', 'synced-ki' ); ?></p>
			<a href="<?php echo esc_url( home_url( '/kontakt' ) ); ?>" class="synced-btn synced-btn-primary">
				<?php esc_html_e( 'Kontakt aufnehmen', 'synced-ki' ); ?>
			</a>
		</div>
	</div>
</section>

<?php get_footer(); ?>
