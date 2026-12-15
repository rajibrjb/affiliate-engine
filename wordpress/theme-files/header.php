<?php if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly ?>
<?php
/**
 * Custom header, replacing the parent ReHub theme's header entirely so the site matches the
 * user-supplied reference design (reviewgeekhub-v2.html) exactly: one sticky blurred-white bar,
 * icon search button + dark CTA, no leftover WooCommerce-style Login/Wishlist/Compare icons
 * (this is a content site with no cart, per the site's own documented positioning).
 *
 * Keeps wp_head()/wp_body_open()/body_class() and the parent theme's #top_ankor + .rh-outer-wrap
 * wrapper so plugin head output (AIOSEO, MonsterInsights, schema) and the "scroll to top" button
 * in footer.php keep working unchanged.
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="profile" href="http://gmpg.org/xfn/11" />
<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>" />
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php if ( function_exists( 'wp_body_open' ) ) { wp_body_open(); } ?>
<div class="rh-outer-wrap">
	<div id="top_ankor"></div>

	<header class="rgh-header">
		<div class="rgh-col rgh-nav">
			<a class="rgh-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php bloginfo( 'name' ); ?> home">
				<img src="<?php echo esc_url( home_url( '/wp-content/uploads/branding/reviewgeekhub-logo.svg' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>">
			</a>
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary-menu',
				'container'      => false,
				'items_wrap'     => '<ul class="rgh-navlinks">%3$s</ul>',
				'fallback_cb'    => false,
				'depth'          => 2,
			) );
			?>
			<div class="rgh-nav-actions">
				<button class="rgh-icon-btn" type="button" id="rghSearchOpen" aria-label="Search">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
				</button>
				<?php if ( function_exists( 're_compare_panel' ) ) : ?>
				<button type="button" class="rgh-compare-pill re-compare-icon-toggle">
					<span class="re-compare-notice rgh-compare-count"><?php echo (int) re_compare_panel( 'count' ); ?></span> Compare
				</button>
				<?php endif; ?>
				<button class="rgh-icon-btn rgh-menu-btn" type="button" id="rghMenuBtn" aria-label="Open menu" aria-expanded="false">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
				</button>
			</div>
		</div>
		<nav class="rgh-col rgh-mobile-nav" id="rghMobileNav" aria-label="Mobile">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary-menu',
				'container'      => false,
				'fallback_cb'    => false,
				'depth'          => 2,
			) );
			?>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Suggest a review</a>
		</nav>
	</header>

	<div class="rgh-modal" id="rghSearchModal" role="dialog" aria-modal="true" aria-labelledby="rghSearchModalTitle">
		<div class="rgh-modal-card">
			<button class="rgh-modal-close" type="button" id="rghSearchClose" aria-label="Close search">&times;</button>
			<h3 id="rghSearchModalTitle">What are you looking for?</h3>
			<form class="rgh-searchbar" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
				<input type="text" name="s" placeholder="Search a product review" aria-label="Search reviews" id="rghSearchInput">
				<button type="submit">Search</button>
			</form>
		</div>
	</div>

	<script>
	(function(){
		var menuBtn = document.getElementById('rghMenuBtn');
		var mobileNav = document.getElementById('rghMobileNav');
		if (menuBtn && mobileNav) {
			menuBtn.addEventListener('click', function(){
				var open = mobileNav.classList.toggle('rgh-open');
				menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
			});
			mobileNav.querySelectorAll('a').forEach(function(a){
				a.addEventListener('click', function(){ mobileNav.classList.remove('rgh-open'); menuBtn.setAttribute('aria-expanded', 'false'); });
			});
		}
		var searchOpen = document.getElementById('rghSearchOpen');
		var searchModal = document.getElementById('rghSearchModal');
		var searchClose = document.getElementById('rghSearchClose');
		var searchInput = document.getElementById('rghSearchInput');
		if (searchOpen && searchModal) {
			searchOpen.addEventListener('click', function(){
				searchModal.classList.add('rgh-open');
				setTimeout(function(){ searchInput && searchInput.focus(); }, 50);
			});
			var closeModal = function(){ searchModal.classList.remove('rgh-open'); };
			searchClose && searchClose.addEventListener('click', closeModal);
			searchModal.addEventListener('click', function(e){ if (e.target === searchModal) closeModal(); });
			document.addEventListener('keydown', function(e){ if (e.key === 'Escape') closeModal(); });
		}
	})();
	</script>
