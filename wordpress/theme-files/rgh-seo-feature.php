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

function rgh_seo_virtual_url( $view ) {
	$url = add_query_arg( 'rgh', $view, home_url( '/' ) );
	$page = absint( $_GET['review_page'] ?? 1 );
	return $page > 1 ? add_query_arg( 'review_page', $page, $url ) : $url;
}

function rgh_seo_title_for_request( $fallback = '' ) {
	$view = rgh_seo_view();
	if ( 'home' === $view ) { $title = 'ReviewGeekHub – Product Reviews & Owner Insights'; }
	elseif ( 'compare' === $view ) { $title = 'Compare Products – Owner Feedback & Scores | ReviewGeekHub'; }
	elseif ( 'deals' === $view ) { $title = 'Best Product Deals & Offers | ReviewGeekHub'; }
	elseif ( 'wishlist' === $view ) { $title = 'Your Product Wishlist | ReviewGeekHub'; }
	elseif ( is_category() ) { $title = single_cat_title( '', false ) . ' Reviews & Buying Guides | ReviewGeekHub'; }
	if ( is_singular( 'post' ) ) {
		$title = get_the_title( get_queried_object_id() );
	}
	if ( ! isset( $title ) ) { $title = $fallback; }
	$page = absint( $_GET['review_page'] ?? 1 );
	if ( $page > 1 && $title ) { $title .= ' – Page ' . $page; }
	return $title;
}

function rgh_category_seo_description( $term ) {
	$by_slug = array(
		'electronics' => 'Compare phones, laptops and electronics using owner feedback, expert reviews, performance insights and common complaints.',
		'headphones' => 'Discover headphones and earbuds with sound quality, comfort, battery life and noise cancellation insights from owners and expert reviews.',
		'fitness' => 'Compare fitness equipment and accessories using owner experiences, durability feedback and independent product research.',
		'outdoor' => 'Explore hiking, camping and outdoor equipment reviews, including durability, comfort and reported real-world performance.',
		'home-kitchen' => 'Compare appliances and kitchen products using owner feedback, reliability insights and everyday usability.',
	);
	if ( $term instanceof WP_Term && isset( $by_slug[ $term->slug ] ) ) { return $by_slug[ $term->slug ]; }
	return $term instanceof WP_Term ? wp_strip_all_tags( term_description( $term ) ) : '';
}

/** Return a complete first sentence, never a mid-sentence word-count excerpt. */
function rgh_seo_complete_sentence( $text, $limit = 160 ) {
	$text = trim( preg_replace( '/\\s+/u', ' ', wp_strip_all_tags( (string) $text ) ) );
	if ( ! $text ) { return ''; }
	if ( preg_match( '/^(.+?[.!?])(?:\\s|$)/u', $text, $match ) && mb_strlen( $match[1] ) <= $limit ) {
		return trim( $match[1] );
	}
	return '';
}

function rgh_seo_product_description( $post_id, $fallback = '' ) {
	$fallback = rgh_seo_complete_sentence( $fallback );
	if ( $fallback ) { return $fallback; }
	$product = get_post_meta( $post_id, '_rgh_product_name', true ) ?: rgh_clean_product_name( $post_id );
	$verdict = get_post_meta( $post_id, '_rgh_verdict', true );
	$sentence = rgh_seo_complete_sentence( $verdict );
	if ( $sentence ) {
		$description = $product . ': ' . $sentence;
		if ( mb_strlen( $description ) <= 160 ) { return $description; }
	}
	$count = (int) get_post_meta( $post_id, '_rgh_review_count', true );
	if ( ! $count && function_exists( 'rgh_review_count' ) ) { $count = (int) rgh_review_count( $post_id ); }
	$evidence = $count > 0 ? 'owner feedback and expert analysis' : 'expert analysis';
	return sprintf( 'Read our %s review for %s and the key trade-offs to consider before buying.', $product, $evidence );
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
		$description = rgh_category_seo_description( $term );
		return $description ? $description : sprintf( 'Explore product reviews, owner feedback and buying advice for %s, including recurring strengths and complaints.', strtolower( single_cat_title( '', false ) ) );
	}
	if ( is_singular( 'post' ) ) {
		$post_id = get_queried_object_id();
		return rgh_seo_product_description( $post_id, $fallback );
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
		$tags['og:url'] = rgh_seo_virtual_url( $view );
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
		return rgh_seo_virtual_url( $view );
	}
	$page = absint( $_GET['review_page'] ?? 1 );
	if ( $page > 1 ) {
		$canonical = $canonical ?: get_pagenum_link( 1 );
		return add_query_arg( 'review_page', $page, remove_query_arg( 'review_page', $canonical ) );
	}
	if ( is_singular( 'post' ) && isset( $_GET['breakdown'] ) ) {
		return get_permalink( get_queried_object_id() );
	}
	return $canonical;
}, 100 );

// AIOSEO's virtual front-page views share a WordPress page ID. Keep its
// WebPage node aligned with the route-specific HTML canonical and title.
function rgh_seo_rewrite_schema_urls( $value, $url, $title ) {
	if ( ! is_array( $value ) ) { return $value; }
	$is_webpage = isset( $value['@type'] ) && ( 'WebPage' === $value['@type'] || ( is_array( $value['@type'] ) && in_array( 'WebPage', $value['@type'], true ) ) );
	if ( $is_webpage ) {
		$value['url'] = $url;
		$value['@id'] = $url . '#webpage';
		$value['name'] = $title;
	}
	foreach ( $value as $key => $child ) { if ( is_array( $child ) ) { $value[ $key ] = rgh_seo_rewrite_schema_urls( $child, $url, $title ); } }
	return $value;
}
add_filter( 'aioseo_schema_output', function ( $graphs ) {
	$view = rgh_seo_view();
	if ( ! in_array( $view, array( 'compare', 'deals', 'wishlist' ), true ) ) { return $graphs; }
	$url = rgh_seo_virtual_url( $view );
	$graphs = rgh_seo_rewrite_schema_urls( $graphs, $url, rgh_seo_title_for_request() );
	return $graphs;
}, 100 );

// Personalised and parameter-driven views should stay out of search even
// after the sitewide development block is eventually removed. Deals and
// comparison search pages need dedicated editorial landing pages before they
// can be considered indexable destinations.
add_filter( 'aioseo_robots_meta', function ( $attributes ) {
	$view = rgh_seo_view();
	$private_slugs = array( 'sample-page', 'home-page-rewise', 'home-page-first', 'home-second', 'home-page-third', 'top-page-with-review-list', 'affiliate-frontend-search', 'top-price-range-page', 'affiliate-egg-blocks', 'features', 'list-example', 'top-offers-from-posts', 'register-disabled', 'favorites' );
	$is_preserved_demo = is_page() && in_array( get_post_field( 'post_name', get_queried_object_id() ), $private_slugs, true );
	if ( in_array( $view, array( 'compare', 'deals', 'wishlist' ), true ) || ( is_singular( 'post' ) && isset( $_GET['breakdown'] ) ) || $is_preserved_demo ) {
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
		'features', 'list-example', 'home-page-third', 'top-offers-from-posts',
		'register-disabled', 'favorites',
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
