<?php
/**
 * Header
 *
 * @package Synced_KI_Theme
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'synced-body' ); ?>>
<?php wp_body_open(); ?>

<header class="synced-header" role="banner">
	<div class="synced-header-inner">
		<a class="synced-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php
			$logo_url   = '';
			$logo_alt  = esc_attr( get_bloginfo( 'name' ) );
			if ( has_custom_logo() ) {
				$logo_id = get_theme_mod( 'custom_logo' );
				$logo_url = wp_get_attachment_image_url( $logo_id, 'full' );
			}
			if ( ! $logo_url && file_exists( get_template_directory() . '/assets/logo.png' ) ) {
				$logo_url = get_template_directory_uri() . '/assets/logo.png';
			}
			if ( ! $logo_url && file_exists( get_template_directory() . '/assets/logo.svg' ) ) {
				$logo_url = get_template_directory_uri() . '/assets/logo.svg';
			}
			if ( $logo_url ) :
				?>
				<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo $logo_alt; ?> Logo" width="120" height="32" class="synced-logo-img" loading="eager">
			<?php endif; ?>
			<span class="synced-logo-text-wrap">
				<span class="synced-logo-text"><?php bloginfo( 'name' ); ?></span>
				<span class="synced-logo-tagline"><?php echo esc_html( get_bloginfo( 'description' ) ? get_bloginfo( 'description' ) : __( 'Perfekt Synchronisiert', 'synced-ki' ) ); ?></span>
			</span>
		</a>

		<div class="synced-header-nav-group">
			<nav class="synced-nav" aria-label="<?php esc_attr_e( 'Hauptmenü', 'synced-ki' ); ?>">
				<?php
				$synced_fallback_nav = function() {
					echo '<ul class="synced-nav-list">';
					echo '<li><a href="' . esc_url( home_url( '/#leistungen' ) ) . '">' . esc_html__( 'Leistungen', 'synced-ki' ) . '</a></li>';
					echo '<li><a href="' . esc_url( home_url( '/#ki-im-einsatz' ) ) . '">' . esc_html__( 'KI Lösungen', 'synced-ki' ) . '</a></li>';
					echo '<li><a href="' . esc_url( home_url( '/#branchen' ) ) . '">' . esc_html__( 'Branchen', 'synced-ki' ) . '</a></li>';
					echo '<li><a href="' . esc_url( home_url( '/#vorteile' ) ) . '">' . esc_html__( 'Vorteile', 'synced-ki' ) . '</a></li>';
					echo '</ul>';
				};
				$synced_remove_contact_from_nav = function( $items, $args ) {
					if ( isset( $args->theme_location ) && $args->theme_location === 'primary' ) {
						$items = preg_replace( '/<li[^>]*>.*?Kontakt.*?<\/li>/is', '', $items );
					}
					return $items;
				};
				add_filter( 'wp_nav_menu_items', $synced_remove_contact_from_nav, 10, 2 );
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'synced-nav-list',
						'items_wrap'     => '<ul class="synced-nav-list">%3$s</ul>',
						'fallback_cb'    => $synced_fallback_nav,
					) );
				} else {
					$synced_fallback_nav();
				}
				remove_filter( 'wp_nav_menu_items', $synced_remove_contact_from_nav, 10 );
				?>
			</nav>

			<a class="synced-header-cta" href="<?php echo esc_url( home_url( '/kontakt' ) ); ?>">
				<?php esc_html_e( 'Kontakt', 'synced-ki' ); ?>
			</a>
		</div>

		<button class="synced-menu-toggle" type="button" aria-label="<?php esc_attr_e( 'Menü öffnen', 'synced-ki' ); ?>">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
		</button>
	</div>
</header>

<main id="main" class="synced-main" role="main">
