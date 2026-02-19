<?php
/**
 * Main template
 *
 * @package Synced_KI_Theme
 */
get_header();
?>

<div class="synced-container synced-section">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'synced-article' ); ?>>
				<header class="synced-article-header">
					<h1 class="synced-article-title"><?php the_title(); ?></h1>
				</header>
				<div class="synced-article-content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Keine Beiträge gefunden.', 'synced-ki' ); ?></p>
	<?php endif; ?>
</div>

<?php get_footer(); ?>
