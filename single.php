<?php
/**
 * Single post template
 *
 * @package Synced_KI_Theme
 */
get_header();
?>

<div class="synced-container synced-section">
	<?php while ( have_posts() ) : the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'synced-article' ); ?>>
			<header class="synced-article-header">
				<h1 class="synced-article-title"><?php the_title(); ?></h1>
				<p class="synced-article-meta">
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo get_the_date(); ?></time>
					<?php if ( get_the_author() ) : ?> · <?php the_author(); ?><?php endif; ?>
				</p>
			</header>
			<div class="synced-article-content">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</div>

<?php get_footer(); ?>
