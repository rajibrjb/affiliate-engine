<?php if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly ?>
<?php
/**
 * Custom footer, replacing the parent ReHub theme's footer to match the reference design's
 * footer-grid layout exactly. Reuses the site's real existing widget areas (footerfirst/
 * footersecond/footerthird already hold real About/Explore/Company copy and links from
 * earlier passes - see CLAUDE.md) instead of hand-duplicating those links, so this is a visual
 * re-skin, not a content rewrite.
 */
$footer_text = function_exists( 'rehub_option' ) ? rehub_option( 'rehub_footer_text' ) : '';
?>
	<footer class="rgh-footer">
		<div class="rgh-footer-top">
			<div class="rgh-col rgh-footer-grid">
				<div class="rgh-footer-brand">
					<a class="rgh-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<img src="<?php echo esc_url( home_url( '/wp-content/uploads/branding/reviewgeekhub-logo.svg' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>">
					</a>
					<?php if ( is_active_sidebar( 'footerfirst' ) ) : ?>
						<?php dynamic_sidebar( 'footerfirst' ); ?>
					<?php endif; ?>
				</div>
				<div>
					<h4>Explore</h4>
					<a href="<?php echo esc_url( home_url( '/categories/' ) ); ?>">Categories</a>
					<a href="<?php echo esc_url( home_url( '/reviews/' ) ); ?>">Latest reviews</a>
					<a href="<?php echo esc_url( home_url( '/best-rated/' ) ); ?>">Best rated</a>
				</div>
				<div>
					<?php if ( is_active_sidebar( 'footersecond' ) ) : ?>
						<?php dynamic_sidebar( 'footersecond' ); ?>
					<?php endif; ?>
				</div>
				<div>
					<?php if ( is_active_sidebar( 'footerthird' ) ) : ?>
						<?php dynamic_sidebar( 'footerthird' ); ?>
					<?php endif; ?>
				</div>
			</div>
			<div class="rgh-col rgh-copyright">
				<?php if ( $footer_text ) : ?>
					<span><?php echo do_shortcode( $footer_text ); ?></span>
				<?php else : ?>
					<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.</span>
				<?php endif; ?>
			</div>
		</div>
	</footer>
	<span class="rehub_scroll" id="topcontrol" data-scrollto="#top_ankor"><i class="rhicon rhi-chevron-up"></i></span>
<?php wp_footer(); ?>
</div><!-- Outer End -->
</body>
</html>
