<?php
/**
 * Theme Functions
 *
 * @package Synced_KI_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SYNCED_KI_VERSION', '1.0.2' );

/**
 * Stylesheet enqueuen + kritisches Inline-CSS (Icons & Branchen)
 * So sieht die Live-Seite wie die index.html-Vorschau aus.
 */
function synced_ki_enqueue_styles() {
	wp_enqueue_style(
		'synced-ki-style',
		get_stylesheet_uri(),
		array(),
		SYNCED_KI_VERSION
	);
	$critical_css = '
		/* Header: Nav + Kontakt-Button rechts nebeneinander */
		.synced-header-nav-group { display: flex !important; align-items: center !important; flex-wrap: nowrap !important; gap: 2rem; margin-left: auto !important; }
		.synced-header .synced-nav { order: 1; flex-shrink: 1; }
		.synced-header .synced-header-cta { order: 2 !important; display: inline-flex !important; flex-shrink: 0; margin-left: 0.5rem; }
		/* Icons + Branchen (wie index.html) */
		.synced-services-grid .synced-card .synced-card-icon--tool,
		.synced-card-icon.synced-card-icon--tool { color: #38bdf8 !important; filter: drop-shadow(0 0 12px rgba(56,189,248,0.7)) drop-shadow(0 0 24px rgba(56,189,248,0.35)); }
		.synced-services-grid .synced-card .synced-card-icon--schulung,
		.synced-card-icon.synced-card-icon--schulung { color: #a78bfa !important; filter: drop-shadow(0 0 12px rgba(167,139,250,0.7)) drop-shadow(0 0 24px rgba(167,139,250,0.35)); }
		.synced-services-grid .synced-card .synced-card-icon--beratung,
		.synced-card-icon.synced-card-icon--beratung { color: #2dd4bf !important; filter: drop-shadow(0 0 12px rgba(45,212,191,0.7)) drop-shadow(0 0 24px rgba(45,212,191,0.35)); }
		.synced-node-icon.synced-node-icon--ai { color: #38bdf8 !important; filter: drop-shadow(0 0 10px rgba(56,189,248,0.7)) drop-shadow(0 0 20px rgba(56,189,248,0.35)); }
		.synced-node-icon.synced-node-icon--phone { color: #a78bfa !important; filter: drop-shadow(0 0 10px rgba(167,139,250,0.7)) drop-shadow(0 0 20px rgba(167,139,250,0.35)); }
		.synced-node-icon.synced-node-icon--mail { color: #818cf8 !important; filter: drop-shadow(0 0 10px rgba(129,140,248,0.7)) drop-shadow(0 0 20px rgba(129,140,248,0.35)); }
		.synced-node-icon.synced-node-icon--crm { color: #c084fc !important; filter: drop-shadow(0 0 10px rgba(192,132,252,0.7)) drop-shadow(0 0 20px rgba(192,132,252,0.35)); }
		.synced-node-icon.synced-node-icon--marketing { color: #2dd4bf !important; filter: drop-shadow(0 0 10px rgba(45,212,191,0.7)) drop-shadow(0 0 20px rgba(45,212,191,0.35)); }
		.synced-node-icon.synced-node-icon--business { color: #fb923c !important; filter: drop-shadow(0 0 10px rgba(251,146,60,0.6)) drop-shadow(0 0 20px rgba(251,146,60,0.3)); }
		.synced-card-icon-svg, .synced-node-icon-svg { stroke: currentColor; }
		.synced-section-branchen .synced-branchen-list { display: flex; flex-direction: column; gap: 1rem; list-style: none; margin: 0; padding: 0; }
		.synced-branche-item { display: grid; grid-template-columns: auto 1fr; gap: 0 2rem; padding: 1.5rem 1.75rem; background: var(--color-bg-card); border-radius: var(--radius-lg); border: 1px solid var(--color-border); }
		.synced-branche-num { font-size: var(--text-4xl); font-weight: 700; color: var(--color-accent); grid-row: 1 / -1; }
		.synced-branche-content h3 { font-size: var(--text-xl); font-weight: 700; margin: 0 0 0.5rem; color: var(--color-text); }
		.synced-branche-content p { margin: 0; color: var(--color-text); opacity: 0.95; }
		/* Kontaktformular: sichtbar und klickbar */
		.synced-contact-wrap { max-width: 560px; margin: 0 auto; }
		.synced-contact-form label { display: block; margin-bottom: 0.35rem; color: var(--color-text); }
		.synced-contact-form input[type="text"],
		.synced-contact-form input[type="email"],
		.synced-contact-form input[type="tel"],
		.synced-contact-form textarea { width: 100%; padding: 0.75rem 1rem; margin-bottom: 1rem; box-sizing: border-box; background: var(--color-bg-card); border: 1px solid var(--color-border); border-radius: var(--radius-md); color: var(--color-text); }
		.synced-contact-form .synced-btn { display: inline-flex; padding: 0.75rem 1.5rem; cursor: pointer; border: none; border-radius: var(--radius-lg); font-weight: 600; background: var(--color-accent); color: #fff !important; }
	';
	wp_add_inline_style( 'synced-ki-style', $critical_css );
}
add_action( 'wp_enqueue_scripts', 'synced_ki_enqueue_styles' );

/**
 * Theme Setup
 */
function synced_ki_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'customize-selective-refresh-widgets' );

	register_nav_menus( array(
		'primary' => __( 'Hauptmenü', 'synced-ki' ),
		'footer'  => __( 'Footer', 'synced-ki' ),
	) );
}
add_action( 'after_setup_theme', 'synced_ki_setup' );

/**
 * Kontaktformular per Shortcode [synced_contact_form]
 */
function synced_ki_contact_form_shortcode() {
	if ( isset( $_POST['synced_contact_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['synced_contact_nonce'] ) ), 'synced_contact_form' ) ) {
		$name    = isset( $_POST['synced_name'] ) ? sanitize_text_field( wp_unslash( $_POST['synced_name'] ) ) : '';
		$email   = isset( $_POST['synced_email'] ) ? sanitize_email( wp_unslash( $_POST['synced_email'] ) ) : '';
		$phone   = isset( $_POST['synced_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['synced_phone'] ) ) : '';
		$message = isset( $_POST['synced_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['synced_message'] ) ) : '';

		$errors = array();
		if ( strlen( $name ) < 2 ) {
			$errors[] = __( 'Bitte geben Sie einen Namen ein (mind. 2 Zeichen).', 'synced-ki' );
		}
		if ( ! is_email( $email ) ) {
			$errors[] = __( 'Bitte geben Sie eine gültige E-Mail-Adresse ein.', 'synced-ki' );
		}
		if ( strlen( $message ) < 10 ) {
			$errors[] = __( 'Bitte geben Sie eine Nachricht ein (mind. 10 Zeichen).', 'synced-ki' );
		}

		if ( empty( $errors ) ) {
			$to      = 'info@synced-service.com';
			$subject = sprintf( '[%s] %s', get_bloginfo( 'name' ), __( 'Kontaktanfrage', 'synced-ki' ) );
			$body    = sprintf(
				"%s: %s\n%s: %s\n%s: %s\n\n%s:\n%s",
				__( 'Name', 'synced-ki' ),
				$name,
				__( 'E-Mail', 'synced-ki' ),
				$email,
				__( 'Telefon', 'synced-ki' ),
				$phone,
				__( 'Nachricht', 'synced-ki' ),
				$message
			);
			$headers = array(
				'Content-Type: text/plain; charset=UTF-8',
				'From: ' . get_bloginfo( 'name' ) . ' <wordpress@' . ( isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : 'synced-service.com' ) . '>',
				'Reply-To: ' . $name . ' <' . $email . '>',
			);

			$sent = wp_mail( $to, $subject, $body, $headers );
			if ( $sent ) {
				echo '<div class="synced-contact-wrap"><div class="synced-alert synced-alert-success">' . esc_html__( 'Vielen Dank. Ihre Nachricht wurde gesendet.', 'synced-ki' ) . '</div></div>';
				return;
			}
			$errors[] = __( 'Beim Senden ist ein Fehler aufgetreten. Bitte versuchen Sie es später erneut.', 'synced-ki' );
		}
	}

	$name_val    = isset( $_POST['synced_name'] ) ? sanitize_text_field( wp_unslash( $_POST['synced_name'] ) ) : '';
	$email_val   = isset( $_POST['synced_email'] ) ? sanitize_email( wp_unslash( $_POST['synced_email'] ) ) : '';
	$phone_val   = isset( $_POST['synced_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['synced_phone'] ) ) : '';
	$message_val = isset( $_POST['synced_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['synced_message'] ) ) : '';

	ob_start();
	?>
	<div class="synced-contact-wrap">
		<h2 class="synced-contact-title"><?php esc_html_e( 'Kontaktformular', 'synced-ki' ); ?></h2>
		<p><?php esc_html_e( 'Schreiben Sie uns – wir melden uns zeitnah bei Ihnen.', 'synced-ki' ); ?></p>
		<?php if ( ! empty( $errors ) ) : ?>
			<div class="synced-alert synced-alert-error">
				<?php echo esc_html( implode( ' ', $errors ) ); ?>
			</div>
		<?php endif; ?>
		<form class="synced-contact-form" method="post" action="<?php echo esc_url( get_permalink() ); ?>">
			<?php wp_nonce_field( 'synced_contact_form', 'synced_contact_nonce' ); ?>
			<label for="synced_name"><?php esc_html_e( 'Name', 'synced-ki' ); ?> <span style="color:var(--color-accent)">*</span></label>
			<input type="text" id="synced_name" name="synced_name" value="<?php echo esc_attr( $name_val ); ?>" required>
			<label for="synced_email"><?php esc_html_e( 'E-Mail', 'synced-ki' ); ?> <span style="color:var(--color-accent)">*</span></label>
			<input type="email" id="synced_email" name="synced_email" value="<?php echo esc_attr( $email_val ); ?>" required>
			<label for="synced_phone"><?php esc_html_e( 'Telefon', 'synced-ki' ); ?></label>
			<input type="tel" id="synced_phone" name="synced_phone" value="<?php echo esc_attr( $phone_val ); ?>">
			<label for="synced_message"><?php esc_html_e( 'Nachricht', 'synced-ki' ); ?> <span style="color:var(--color-accent)">*</span></label>
			<textarea id="synced_message" name="synced_message" required><?php echo esc_textarea( $message_val ); ?></textarea>
			<button type="submit" class="synced-btn synced-btn-primary"><?php esc_html_e( 'Nachricht senden', 'synced-ki' ); ?></button>
		</form>
	</div>
	<?php
	return ob_get_clean();
}
	add_shortcode( 'synced_contact_form', 'synced_ki_contact_form_shortcode' );

/**
 * SVG in Theme-Output erlauben (Icons in Leistungen + KI-Nodes)
 * Verhindert, dass Plugins oder KSES die Inline-SVGs aus front-page.php entfernen.
 */
function synced_ki_allow_svg_in_templates( $allowed_tags ) {
	$allowed_tags['svg'] = array(
		'class' => true, 'viewbox' => true, 'xmlns' => true, 'width' => true, 'height' => true,
		'fill' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true,
		'aria-hidden' => true, 'role' => true,
	);
	$allowed_tags['path'] = array( 'd' => true, 'fill' => true, 'stroke' => true );
	$allowed_tags['rect'] = array( 'x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true );
	$allowed_tags['circle'] = array( 'cx' => true, 'cy' => true, 'r' => true );
	$allowed_tags['line'] = array( 'x1' => true, 'y1' => true, 'x2' => true, 'y2' => true );
	return $allowed_tags;
}
add_filter( 'wp_kses_allowed_html', 'synced_ki_allow_svg_in_templates', 10, 1 );
