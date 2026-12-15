<?php

add_action( 'wp_enqueue_scripts', 'enqueue_parent_theme_style' );
function enqueue_parent_theme_style() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri().'/style.css' );
	if (is_rtl()) {
		 wp_enqueue_style( 'parent-rtl', get_template_directory_uri().'/rtl.css', array(), RH_MAIN_THEME_VERSION);
	}
}

add_action( 'wp_enqueue_scripts', 'rgh_enqueue_brand_assets' );
function rgh_enqueue_brand_assets() {
	wp_enqueue_style( 'rgh-fonts', 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'rgh-site', get_stylesheet_directory_uri() . '/rgh-site.css', array(), filemtime( get_stylesheet_directory() . '/rgh-site.css' ) );
}

// Site favicon - a plain static file reference (not run through the media library / site_icon
// attachment pipeline, which would need PNG rasterization at multiple sizes); the browser tab
// icon just needs one crisp SVG, matching the header wordmark's icon mark.
add_action( 'wp_head', function () {
	echo '<link rel="icon" href="' . esc_url( home_url( '/wp-content/uploads/branding/reviewgeekhub-icon.svg' ) ) . '" type="image/svg+xml">' . "\n";
}, 1 );

require_once get_stylesheet_directory() . '/rgh-shortcodes.php';
require_once get_stylesheet_directory() . '/rgh-review-feature.php';
require_once get_stylesheet_directory() . '/rgh-pages-feature.php';
require_once get_stylesheet_directory() . '/rgh-schema-feature.php';
require_once get_stylesheet_directory() . '/rgh-seo-feature.php';
require_once __DIR__ . "/editorial.php";

?>
