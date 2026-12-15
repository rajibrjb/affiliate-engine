<?php
defined( 'ABSPATH' ) || exit;
define( "RGH_EDITORIAL", true );
$view = 'reviews';
if ( is_front_page() ) {
	$view = in_array( $_GET['rgh'] ?? '', array( 'deals', 'compare', 'wishlist' ), true ) ? $_GET['rgh'] : 'home';
} elseif ( is_page( 'categories' ) || is_page( 'compare' ) ) {
	$view = get_post_field( 'post_name', get_queried_object_id() );
} elseif ( is_page( 'best-rated' ) ) {
	$view = 'top';
} elseif ( is_singular( 'post' ) && ! post_password_required() && ( is_numeric( get_post_meta( get_queried_object_id(), '_rgh_score', true ) ) || str_contains( get_post_field( 'post_content', get_queried_object_id() ), 'consensus-callout' ) ) ) {
	$view = 'review';
} elseif ( is_singular() || is_404() ) {
	$view = 'page';
}
include __DIR__ . '/editorial-header.php';

if ( 'categories' === $view ) {
	include __DIR__ . '/editorial-categories.php';
} elseif ( 'compare' === $view ) {
	$options = rgh_reviews( 'best', -1 );
	$requested = $_GET['products'] ?? array();
	if ( ! $requested && $options ) {
		$requested = array_merge( array( $options[0] ), rgh_related_post_ids( $options[0], 2 ) );
	}
	$selected = is_array( $requested ) ? $requested : explode( ',', $requested );
	$ids = array_values( array_slice( array_intersect( wp_parse_id_list( $selected ), $options ), 0, 3 ) );
	$products = array_map( 'rgh_product', $ids );
	include __DIR__ . '/editorial-compare.php';
} elseif ( 'review' === $view ) {
	the_post();
	$id = get_the_ID();
	$p = rgh_product( $id );
	$related = rgh_related_post_ids( $id, 2 );
	$breakdown = isset( $_GET['breakdown'] ) ? ! empty( $_GET['breakdown'] ) : ! empty( $p['original'] );
	// Render the article through WordPress without the old review wrapper.
	$article = $p['original']['article'] ?? apply_filters( 'the_content', get_the_content() );
	foreach ( (array) get_post_meta( $id, '_rgh_gallery', true ) as $attachment ) {
		if ( $attachment && (int) $attachment !== (int) get_post_thumbnail_id( $id ) ) {
			$article .= wp_get_attachment_image( $attachment, 'large' );
		}
	}
	$video = rgh_youtube_id( get_post_meta( $id, '_rgh_video_url', true ) );
	if ( $video ) {
		$article .= '<iframe class="w-full aspect-video" loading="lazy" allowfullscreen title="Product video" src="https://www.youtube-nocookie.com/embed/' . esc_attr( $video ) . '"></iframe>';
	}
	$article = rgh_linkify_source_urls( $article );
	include __DIR__ . ( $breakdown ? '/editorial-breakdown.php' : '/editorial-review.php' );
} elseif ( 'page' === $view ) {
	?>
	<main class="mx-auto w-full max-w-4xl flex-1 py-section px-gutter-md">
	<h1 class="font-headline text-headline-lg mb-gutter-lg"><?= is_404() ? 'Page not found' : esc_html( get_the_title() ) ?></h1>
	<div class="copy bg-white border border-light-outline-variant rounded-md p-gutter-lg">
	<?php if ( is_404() ) : ?>
	<a href="<?= esc_url( home_url( '/' ) ) ?>">Browse the latest reviews</a>
	<?php else : the_post(); the_content(); endif; ?>
	</div></main>
	<?php
} else {
	$sort = in_array( $_GET['order_by'] ?? '', array( 'best', 'split', 'latest' ), true ) ? $_GET['order_by'] : ( 'top' === $view ? 'best' : 'latest' );
	$categories = get_categories( array( 'include' => array_keys( rgh_category_defs() ) ) ) ?: get_categories();
	$pagination = '';
	if ( 'home' === $view ) {
		$latest = rgh_featured_ids( rgh_reviews( 'latest', 5 ) );
		$best = rgh_reviews( 'best', 4, array( 'post__in' => $latest ) );
		include __DIR__ . '/editorial-hero.php';
		$heading = 'Latest owner breakdowns';
		$ids = rgh_reviews( $sort, 3 );
	} else {
		echo '<main class="flex-1 pt-section">';
		$heading = array( 'wishlist' => 'Wishlist', 'top' => 'Best Rated', 'deals' => 'Best Deals' )[ $view ] ?? 'Reviews';
		$args = array();
		if ( is_archive() || is_search() ) {
			$heading = is_search() ? 'Results for “' . get_search_query( false ) . '”' : wp_strip_all_tags( get_the_archive_title() );
			$args = array_intersect_key( $GLOBALS['wp_query']->query, array_flip( array( 'cat', 'category_name', 's', 'tag', 'author', 'author_name', 'year', 'monthnum', 'day' ) ) );
		}
		if ( 'wishlist' === $view ) {
			$args['post__in'] = wp_parse_id_list( (string) ( $_COOKIE['rgh_saved'] ?? '' ) ) ?: array( 0 );
		}
		$ids = rgh_reviews( $sort, -1, $args );
		if ( 'deals' === $view ) {
			$ids = array_values( array_filter( $ids, fn( $id ) => rgh_extract_buy_link( get_post_field( 'post_content', $id ) ) ) );
		}
		$num = max( 1, absint( $_GET['review_page'] ?? get_query_var( 'paged' ) ) );
		$pagination = paginate_links( array( 'base' => add_query_arg( 'review_page', '%#%' ), 'format' => '', 'total' => ceil( count( $ids ) / 12 ), 'current' => $num ) ) ?: '';
		$ids = array_slice( $ids, 12 * ( $num - 1 ), 12 );
	}
	include __DIR__ . '/editorial-feed.php';
}
include __DIR__ . '/editorial-footer.php';
