<?php
/**
 * Site-specific SEO for ReviewGeekHub's editorial theme.
 *
 * Global development-mode noindex controls live in rgh-noindex-dev-mode.php
 * and are intentionally not changed here. This file prepares page metadata,
 * canonical URLs and the sitemap for the eventual indexing launch.
 */
defined( 'ABSPATH' ) || exit;

function rgh_seo_view() {
	if ( ! is_front_page() ) { return ''; }
	$view = sanitize_key( wp_unslash( $_GET['rgh'] ?? '' ) );
	return in_array( $view, array( 'compare', 'deals', 'wishlist' ), true ) ? $view : 'home';
}

function rgh_seo_title_for_request( $fallback = '' ) {
	$view = rgh_seo_view();
	if ( 'home' === $view ) { return 'ReviewGeekHub – Product Reviews & Owner Insights'; }
	if ( 'compare' === $view ) { return 'Compare Products – Owner Feedback & Scores | ReviewGeekHub'; }
	if ( 'deals' === $view ) { return 'Best Product Deals & Offers | ReviewGeekHub'; }
	if ( 'wishlist' === $view ) { return 'Your Product Wishlist | ReviewGeekHub'; }
	if ( is_category() ) { return single_cat_title( '', false ) . ' Reviews & Buying Guides | ReviewGeekHub'; }
	if ( is_singular( 'post' ) ) {
		$title = get_the_title( get_queried_object_id() );
		return $title ?: $fallback;
	}
	return $fallback;
}

function rgh_seo_description_for_request( $fallback = '' ) {
	$view = rgh_seo_view();
	if ( 'home' === $view ) {
		return 'Compare products using owner feedback, expert analysis and independent research. Explore common praise, complaints and trade-offs before you buy.';
	}
	if ( 'compare' === $view ) {
		return 'Compare product scores, owner feedback, common praise and complaints side by side to understand the trade-offs before you buy.';
	}
	if ( 'deals' === $view ) {
		return 'Browse product listings with merchant offers alongside ReviewGeekHub scores, review summaries and buying trade-offs.';
	}
	if ( 'wishlist' === $view ) {
		return 'View products you have saved to your ReviewGeekHub wishlist.';
	}
	if ( is_category() ) {
		$term = get_queried_object();
		$name = single_cat_title( '', false );
		$description = $term instanceof WP_Term ? wp_strip_all_tags( term_description( $term ) ) : '';
		if ( ! $description && function_exists( 'rgh_category_defs' ) && $term instanceof WP_Term ) {
			$defs = rgh_category_defs();
			$description = wp_strip_all_tags( $defs[ $term->term_id ]['desc'] ?? '' );
		}
		return $description
			? wp_trim_words( $description, 28, '' )
			: sprintf( 'Explore product reviews, owner feedback and buying advice for %s, including recurring strengths and complaints.', strtolower( $name ) );
	}
	if ( is_singular( 'post' ) ) {
		$post_id = get_queried_object_id();
		$excerpt = get_the_excerpt( $post_id );
		if ( $excerpt ) { return wp_trim_words( wp_strip_all_tags( $excerpt ), 28, '' ); }
		if ( function_exists( 'rgh_product' ) ) {
			$product = rgh_product( $post_id );
			if ( ! empty( $product['summary'] ) ) { return wp_trim_words( wp_strip_all_tags( $product['summary'] ), 28, '' ); }
		}
	}
	return $fallback;
}

// AIOSEO owns output of the document title and description on the live site.
add_filter( 'aioseo_title', function ( $title ) {
	return rgh_seo_title_for_request( $title );
}, 100 );
add_filter( 'aioseo_description', function ( $description ) {
	return rgh_seo_description_for_request( $description );
}, 100 );

// Open Graph and X cards should use the same intentional snippet as search.
add_filter( 'aioseo_facebook_tags', function ( $tags ) {
	$title = rgh_seo_title_for_request();
	$description = rgh_seo_description_for_request();
	if ( $title ) { $tags['og:title'] = $title; }
	if ( $description ) { $tags['og:description'] = $description; }
	$view = rgh_seo_view();
	if ( in_array( $view, array( 'compare', 'deals', 'wishlist' ), true ) ) {
		$tags['og:url'] = add_query_arg( 'rgh', $view, home_url( '/' ) );
	}
	return $tags;
}, 100 );
add_filter( 'aioseo_twitter_tags', function ( $tags ) {
	$title = rgh_seo_title_for_request();
	$description = rgh_seo_description_for_request();
	if ( $title ) { $tags['twitter:title'] = $title; }
	if ( $description ) { $tags['twitter:description'] = $description; }
	return $tags;
}, 100 );

// Keep the core title aligned when AIOSEO is disabled or bypassed.
add_filter( 'pre_get_document_title', function ( $title ) {
	return rgh_seo_title_for_request( $title );
}, 100 );

// Comparison/deals/wishlist are utility views on the front page. Give each
// view a stable canonical distinct from the homepage; ignore selected product,
// sort and pagination parameters so they do not create URL variants.
add_filter( 'aioseo_canonical_url', function ( $canonical ) {
	$view = rgh_seo_view();
	if ( in_array( $view, array( 'compare', 'deals', 'wishlist' ), true ) ) {
		return add_query_arg( 'rgh', $view, home_url( '/' ) );
	}
	if ( is_singular( 'post' ) && isset( $_GET['breakdown'] ) ) {
		return get_permalink( get_queried_object_id() );
	}
	return $canonical;
}, 100 );

// Personalised and parameter-driven views should stay out of search even
// after the sitewide development block is eventually removed. Deals and
// comparison search pages need dedicated editorial landing pages before they
// can be considered indexable destinations.
add_filter( 'aioseo_robots_meta', function ( $attributes ) {
	$view = rgh_seo_view();
	if ( in_array( $view, array( 'compare', 'deals', 'wishlist' ), true ) || ( is_singular( 'post' ) && isset( $_GET['breakdown'] ) ) ) {
		$attributes['noindex'] = 'noindex';
	}
	return $attributes;
}, 100 );

// These pages remain available in WordPress, but are not submitted as preferred
// search landing pages. This is reversible and does not delete or unpublish data.
add_filter( 'aioseo_sitemap_exclude_posts', function ( $excluded_ids, $type = '' ) {
	$excluded_slugs = array(
		'sample-page', 'home-page-rewise', 'home-page-first', 'home-second',
		'top-page-with-review-list', 'affiliate-frontend-search',
		'top-price-range-page', 'affiliate-egg-blocks', 'wishlist',
		'rs-300-off-on-first-order', 'deal-of-the-day-upto-90-off-on-various-products',
		'win-100-cashback-every-hour-on-delhi-metro-card-recharge',
		'jabong-get-flat-25-off-on-orders-of-rs-1499-above-on-paying-with-sbi-credit',
		'meizu-m3-note',
	);
	$ids = get_posts( array(
		'post_type'      => get_post_types( array( 'public' => true ) ),
		'post_status'    => 'publish',
		'post_name__in'  => $excluded_slugs,
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'no_found_rows'  => true,
	) );
	return array_values( array_unique( array_merge( (array) $excluded_ids, array_map( 'intval', $ids ) ) ) );
}, 10, 2 );

/** Link bare editorial source URLs in post copy while leaving existing markup intact. */
function rgh_linkify_source_urls( $html ) {
	if ( ! is_string( $html ) || false === stripos( $html, 'http' ) || ! class_exists( 'DOMDocument' ) ) { return $html; }
	$previous = libxml_use_internal_errors( true );
	$document = new DOMDocument( '1.0', 'UTF-8' );
	$loaded = $document->loadHTML( '<?xml encoding="utf-8" ?><div id="rgh-source-root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD );
	if ( ! $loaded ) { libxml_clear_errors(); libxml_use_internal_errors( $previous ); return $html; }
	$xpath = new DOMXPath( $document );
	$nodes = $xpath->query( '//text()[not(ancestor::a) and not(ancestor::code) and not(ancestor::pre) and not(ancestor::script) and contains(., "http")]' );
	foreach ( $nodes as $node ) {
		$text = $node->nodeValue;
		if ( ! preg_match( '~https?://[^\s<>"\']+~i', $text ) ) { continue; }
		$fragment = $document->createDocumentFragment();
		$parts = preg_split( '~(https?://[^\s<>"\']+)~i', $text, -1, PREG_SPLIT_DELIM_CAPTURE );
		foreach ( $parts as $part ) {
			if ( preg_match( '~^https?://~i', $part ) ) {
				$trailing = '';
				while ( $part && preg_match( '/[.,;:!?)\]]$/', $part ) ) { $trailing = substr( $part, -1 ) . $trailing; $part = substr( $part, 0, -1 ); }
				$host = wp_parse_url( $part, PHP_URL_HOST );
				if ( ! $host ) { $fragment->appendChild( $document->createTextNode( $part . $trailing ) ); continue; }
				$link = $document->createElement( 'a' );
				$link->setAttribute( 'href', esc_url_raw( $part ) );
				$link->setAttribute( 'rel', 'noopener' );
				$link->appendChild( $document->createTextNode( preg_replace( '/^www\./i', '', $host ) . ' source' ) );
				$fragment->appendChild( $link );
				if ( $trailing ) { $fragment->appendChild( $document->createTextNode( $trailing ) ); }
			} else {
				$fragment->appendChild( $document->createTextNode( $part ) );
			}
		}
		$node->parentNode->replaceChild( $fragment, $node );
	}
	$root = $document->getElementById( 'rgh-source-root' );
	$output = '';
	if ( $root ) { foreach ( $root->childNodes as $child ) { $output .= $document->saveHTML( $child ); } }
	libxml_clear_errors();
	libxml_use_internal_errors( $previous );
	return $output ?: $html;
}
