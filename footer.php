<?php
/**
 * Footer
 *
 * @package Synced_KI_Theme
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

</main><!-- .synced-main -->

<footer class="synced-footer">
	<div class="synced-container synced-footer-inner">
		<div class="synced-footer-links">
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'footer',
					'container'      => false,
					'items_wrap'     => '%3$s',
				) );
			} else {
				?>
				<a href="<?php echo esc_url( home_url( '/impressum' ) ); ?>"><?php esc_html_e( 'Impressum', 'synced-ki' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/datenschutz' ) ); ?>"><?php esc_html_e( 'Datenschutz', 'synced-ki' ); ?></a>
				<?php
			}
			?>
		</div>
		<p class="synced-footer-copy">
			&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'Alle Rechte vorbehalten.', 'synced-ki' ); ?>
		</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
