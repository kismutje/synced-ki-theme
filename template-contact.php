<?php
/**
 * Template Name: Kontaktformular
 * Zeigt nur das Kontaktformular – keine Seitenüberschrift, kein Block-Inhalt.
 *
 * @package Synced_KI_Theme
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>

<section class="synced-section synced-contact-page">
	<div class="synced-container">
		<?php echo do_shortcode( '[synced_contact_form]' ); ?>
	</div>
</section>

<?php get_footer(); ?>
