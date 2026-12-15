<?php
defined( 'ABSPATH' ) || exit;

function rgh_view_url( $view ) {
	$paths = array( 'home' => '/', 'reviews' => '/reviews/', 'top' => '/best-rated/', 'categories' => '/categories/' );
	return isset( $paths[ $view ] ) ? home_url( $paths[ $view ] ) : add_query_arg( 'rgh', $view, home_url( '/' ) );
}

add_filter( 'template_include', function ( $template ) {
	if ( is_embed() || is_attachment() || ( is_singular() && ! is_singular( array( 'page', 'post' ) ) ) ) {
		return $template;
	}
	add_action( 'wp_enqueue_scripts', function () {
		foreach ( array( 'parent-style', 'rgh-site', 'rgh-fonts', 'rehub_style', 'rhstyle', 'rhslidingpanel', 'rhcompare', 'rhajaxsearch', 'rhelementor' ) as $handle ) {
			wp_dequeue_style( $handle );
		}
		foreach ( array( 'css', 'js' ) as $ext ) {
			$file = "/editorial.$ext";
			$enqueue = 'css' === $ext ? 'wp_enqueue_style' : 'wp_enqueue_script';
			$enqueue( 'rgh-editorial', get_stylesheet_directory_uri() . $file, array(), filemtime( __DIR__ . $file ), 'css' === $ext ? 'all' : true );
		}
	}, PHP_INT_MAX );
	return __DIR__ . '/editorial-template.php';
}, 99 );

function rgh_reviews( $sort, $limit, $args = array() ) {
	$args += array( 'fields' => 'ids', 'posts_per_page' => $limit, 'post_status' => 'publish', 'has_password' => false );
	if ( 'best' === $sort ) {
		$args['meta_key'] = 'rehub_review_overall_score';
		$args['orderby'] = 'meta_value_num';
	} elseif ( 'split' === $sort ) {
		// Rank by the proportion of aspects that received mixed feedback.
		$args['posts_per_page'] = -1;
		$args['meta_key'] = '_rgh_aspect_chips';
		$ranks = array();
		foreach ( get_posts( $args ) as $id ) {
			$chips = get_post_meta( $id, '_rgh_aspect_chips', true );
			if ( $chips ) {
				$ranks[ $id ] = count( array_diff( array_column( $chips, 'sentiment' ), array( 'good' ) ) ) / count( $chips );
			}
		}
		arsort( $ranks );
		return array_slice( array_keys( $ranks ), 0, $limit > 0 ? $limit : null );
	}
	return get_posts( $args );
}

function rgh_product( $id ) {
	$original = rgh_original_review( get_post_field( 'post_content', $id ) );
	$meta = static fn( $key ) => $original[ $key ] ?? get_post_meta( $id, '_rgh_' . $key, true );
	$lines = static fn( $key ) => array_values( array_filter( array_map( 'trim', explode( "\n", (string) $meta( $key ) ) ) ) );
	$count = (int) $meta( 'review_count' ) ?: rgh_review_count( $id );
	$score = $meta( 'score' ) ?: get_post_meta( $id, 'rehub_review_overall_score', true );
	$title = get_the_title( $id );
	$verdict = trim( (string) $meta( 'verdict' ) );
	$sentences = preg_split( '/(?<=[.!?])\s+/', $verdict, 2 );
	$buy = rgh_extract_buy_link( get_post_field( 'post_content', $id ) );
	return array(
		'original' => $original,
		'title' => $title,
		'short' => rgh_clean_product_name( $id ) ?: $title,
		'category' => get_the_category( $id )[0]->name ?? 'Reviews',
		'url' => get_permalink( $id ),
		'date' => get_the_date( 'M j, Y', $id ),
		'image' => get_the_post_thumbnail_url( $id, 'large' ) ?: wp_get_attachment_image_url( $meta( 'gallery' )[0] ?? 0, 'large' ),
		'score' => is_numeric( $score ) ? number_format( $score, 1 ) : '—',
		'score_label' => $count ? 'Owner consensus' : 'Editorial score',
		'count' => $count ? number_format_i18n( $count ) . ' reviews' : 'Expert analysis',
		'verdict' => $verdict,
		'first' => $sentences[0] ?: 'Review overview',
		'detail' => $sentences[1] ?? $meta( 'sources' ),
		'summary' => wp_trim_words( get_post_field( 'post_excerpt', $id ) ?: $verdict, 30 ),
		'pros' => $lines( 'pros' ),
		'cons' => $lines( 'cons' ),
		'chips' => $meta( 'aspect_chips' ) ?: array(),
		'sources' => $meta( 'sources' ),
		'buy' => $buy,
		'price' => $meta( 'price' ) ?: ( $buy ? 'Check price' : ( $count ? number_format_i18n( $count ) . ' reviews' : 'Expert analysis' ) ),
	);
}

// The original collection predates the review meta box. Extract only the
// known sections of its HTML so we can retain credits and any extra notes.
function rgh_original_review( $html ) {
	if ( ! str_contains( $html, 'consensus-callout' ) ) { return array(); }
	preg_match( '~class="gauge"[^>]*><span>([\d.]+)~', $html, $score );
	preg_match( '~from ([\d,]+) reviews\s*(?:·|[-–—|])\s*([^<]+)~u', html_entity_decode( $html, ENT_QUOTES | ENT_HTML5, 'UTF-8' ), $basis );
	preg_match( '~class="verdict".*?<p>(.*?)</p>~s', $html, $summary );
	preg_match_all( '~class="dot (\w+)"></span>([^<]+)~', $html, $matches, PREG_SET_ORDER );
	$chips = array();
	foreach ( $matches as $match ) {
		$chips[] = array( 'label' => explode( ' — ', $match[2] )[0], 'sentiment' => $match[1] );
	}
	$data = array(
		'score' => $score[1] ?? '',
		'review_count' => str_replace( ',', '', $basis[1] ?? '' ),
		'sources' => $basis[2] ?? '',
		'verdict' => wp_strip_all_tags( $summary[1] ?? '' ),
		'aspect_chips' => $chips,
	);
	foreach ( array( 'pros' => 'What owners praise', 'cons' => 'Common complaints' ) as $key => $heading ) {
		if ( preg_match( "~<h3>$heading</h3>\s*<ul>(.*?)</ul>~s", $html, $list ) ) {
			preg_match_all( '~<li>(.*?)</li>~s', $list[1], $points );
			$data[ $key ] = wp_strip_all_tags( implode( "\n", $points[1] ) );
			$html = str_replace( $list[0], '', $html );
		}
	}
	$data['article'] = preg_replace( array(
		'~<div class="consensus-callout">.*?</div></div>\s*</div>~s',
		'~<div class="aspect-chips">.*?</div></div>~s',
		'~<div class="verdict">.*?</p></div>~s',
	), '', $html );
	return $data;
}

function rgh_featured_ids( $latest ) {
	$featured = array();
	foreach ( array( 'Osprey Atmos AG 65', 'Sony WH-1000XM', 'Arlo Smart Security Camera', 'Samsung Galaxy Z Fold 8', 'Anker Soundcore Liberty 4' ) as $name ) {
		$match = rgh_reviews( 'latest', 1, array( 's' => $name, 'search_columns' => array( 'post_title' ) ) );
		if ( $match ) { $featured[] = $match[0]; }
	}
	return array_slice( array_values( array_unique( array_merge( $featured, $latest ) ) ), 0, 5 );
}

/** Keep the numeric rating readable while the surrounding arc fills. */
function rgh_score_dial( $score ) {
	$percent = max( 0, min( 100, (float) $score * 10 ) );
	?>
	<span class="score-dial">
		<svg viewBox="0 0 80 80" aria-hidden="true" fill="none" stroke-width="4">
			<circle cx="40" cy="40" r="36" stroke="currentColor" opacity=".18"/>
			<circle cx="40" cy="40" r="36" pathLength="100" stroke="currentColor" stroke-linecap="round"
				stroke-dasharray="<?= (int) $percent ?> 100" transform="rotate(-90 40 40)"/>
		</svg>
		<?= esc_html( $score ) ?><span class="sr-only"> out of 10</span>
	</span>
	<?php
}

function rgh_review_actions( $id, $related, $breakdown ) {
	$compare = add_query_arg( 'products', implode( ',', array_merge( array( $id ), $related ) ), rgh_view_url( 'compare' ) );
	$alternate = add_query_arg( 'breakdown', $breakdown ? 0 : 1, get_permalink( $id ) );
	?>
	<div class="review-actions flex flex-wrap gap-2">
		<button class="pill" data-save="<?= (int) $id ?>" type="button">Save to wishlist</button>
		<a class="pill" href="<?= esc_url( $compare ) ?>">Compare</a>
		<a class="pill" href="<?= esc_url( $alternate ) ?>"><?= $breakdown ? 'Read review' : 'Owner breakdown' ?></a>
	</div>
	<?php
}
