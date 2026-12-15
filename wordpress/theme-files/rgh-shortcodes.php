<?php
/**
 * ReviewGeekHub dynamic homepage shortcodes.
 * Pulls real posts/categories instead of the static HTML the homepage started with.
 */
defined( 'ABSPATH' ) || exit;

function rgh_category_defs() {
	// One flat accent treatment for every category tile (matches the site's single-accent
	// brand system) - only the glyph differs per category, not the color.
	$tint = '--rgh-orange-tint';
	$ink  = '--rgh-orange-dk';
	return array(
		24 => array( 'tint' => $tint, 'ink' => $ink, 'desc' => 'Compare phones, laptops and electronics using owner feedback, expert reviews, performance insights and common complaints.', 'icon' => '<rect x="4" y="4" width="16" height="11" rx="1.5"/><path d="M2 19h20l-2-4H4z"/>' ),
		25 => array( 'tint' => $tint, 'ink' => $ink, 'desc' => 'Compare appliances and kitchen products using owner feedback, reliability insights and everyday usability.', 'icon' => '<path d="M3 11l9-7 9 7"/><path d="M5 10v9h14v-9"/>' ),
		26 => array( 'tint' => $tint, 'ink' => $ink, 'desc' => 'Discover headphones and earbuds with sound, comfort, battery life and noise-cancelling feedback from owners and expert reviews.', 'icon' => '<path d="M4 13a8 8 0 0116 0"/><rect x="2" y="13" width="5" height="7" rx="1.5"/><rect x="17" y="13" width="5" height="7" rx="1.5"/>' ),
		27 => array( 'tint' => $tint, 'ink' => $ink, 'desc' => 'Compare watches and fitness trackers using owner feedback on comfort, tracking, battery life and everyday reliability.', 'icon' => '<rect x="6" y="4" width="12" height="16" rx="3"/><circle cx="12" cy="17" r="1" fill="currentColor" stroke="none"/>' ),
		28 => array( 'tint' => $tint, 'ink' => $ink, 'desc' => 'Compare fitness equipment and accessories using owner experiences, durability feedback and independent product research.', 'icon' => '<path d="M4 12h4M16 12h4M8 8v8M16 8v8M8 12h8"/>' ),
		29 => array( 'tint' => $tint, 'ink' => $ink, 'desc' => 'Explore hiking, camping and outdoor equipment reviews, including durability, comfort and reported real-world performance.', 'icon' => '<path d="M12 3v3M12 18v3M4.2 4.2l2.1 2.1M17.7 17.7l2.1 2.1M3 12h3M18 12h3M4.2 19.8l2.1-2.1M17.7 6.3l2.1-2.1"/><circle cx="12" cy="12" r="4"/>' ),
	);
}

/** Best available photo for a category — the highest-scored post's featured image. */
function rgh_category_photo( $term_id ) {
	$q = new WP_Query( array(
		'post_type'      => 'post',
		'posts_per_page' => 1,
		'cat'            => $term_id,
		'meta_key'       => 'rehub_review_overall_score',
		'orderby'        => 'meta_value_num',
		'order'          => 'DESC',
		'no_found_rows'  => true,
		'fields'         => 'ids',
	) );
	if ( empty( $q->posts ) ) { return ''; }
	$post_id = $q->posts[0];
	return has_post_thumbnail( $post_id ) ? get_the_post_thumbnail_url( $post_id, 'medium' ) : '';
}

function rgh_get_categories_data() {
	$defs = rgh_category_defs();
	$out  = array();
	foreach ( $defs as $term_id => $meta ) {
		$term = get_term( $term_id, 'category' );
		if ( ! $term || is_wp_error( $term ) ) { continue; }
		$out[] = array_merge( $meta, array(
			'id'    => $term_id,
			'name'  => $term->name,
			'count' => (int) $term->count,
			'link'  => get_term_link( $term_id, 'category' ),
			'photo' => rgh_category_photo( $term_id ),
		) );
	}
	return $out;
}

function rgh_gauge( $score, $extra_class = '' ) {
	$pct = round( (float) $score * 10 );
	return '<div class="gauge ' . esc_attr( $extra_class ) . '" style="--pct:' . $pct . '"><span>' . number_format( (float) $score, 1 ) . '</span></div>';
}

/** 5-star display converted from our 0-10 Consensus Score scale. */
function rgh_stars_html( $score_out_of_10 ) {
	$pct = max( 0, min( 100, ( (float) $score_out_of_10 / 10 ) * 100 ) );
	$stars = str_repeat( '&#9733;', 5 ); // ★
	return '<span class="stars"><span class="base">' . $stars . '</span><span class="fill" style="width:' . $pct . '%">' . $stars . '</span></span>';
}

function rgh_review_count( $post_id ) {
	$rates = get_post_meta( $post_id, 'post_user_raitings', true );
	if ( ! empty( $rates['criteria'][0]['count'] ) ) {
		return (int) $rates['criteria'][0]['count'];
	}
	return 0;
}

/**
 * Some pipeline-published posts store chip labels truncated straight out of a pros/cons
 * sentence, which can leave a trailing dash or colon baked into the label itself (e.g.
 * "Limited control options -"). Strip that before pairing the label with our own
 * separator, or the two collide into something like "options -: mixed".
 */
function rgh_clean_chip_label( $label ) {
	return rtrim( trim( $label ), " \t\n\r\0\x0B-\xe2\x80\x93\xe2\x80\x94:" );
}

/** Icon+label+sentiment mini-stat row — used on the Featured card. */
function rgh_mini_stats_html( $post_id, $max = 3 ) {
	$chips = get_post_meta( $post_id, '_rgh_aspect_chips', true );
	if ( empty( $chips ) ) { return ''; }
	$html = '';
	foreach ( array_slice( $chips, 0, $max ) as $c ) {
		$dot = ( $c['sentiment'] === 'good' ) ? 'good' : 'mixed';
		$html .= '<div class="mini-stat"><span class="dot ' . $dot . '"></span><div><div class="lbl">' . esc_html( rgh_clean_chip_label( $c['label'] ) ) . '</div><div class="sub">' . esc_html( $c['sentiment'] ) . '</div></div></div>';
	}
	return $html;
}

function rgh_aspect_chips_html( $post_id, $max = 3 ) {
	$chips = get_post_meta( $post_id, '_rgh_aspect_chips', true );
	if ( empty( $chips ) ) { return ''; }
	$html = '';
	foreach ( array_slice( $chips, 0, $max ) as $c ) {
		$dot = ( $c['sentiment'] === 'good' ) ? 'good' : 'mixed';
		$html .= '<div class="aspect-chip"><span class="dot ' . $dot . '"></span>' . esc_html( rgh_clean_chip_label( $c['label'] ) ) . ': ' . esc_html( $c['sentiment'] ) . '</div>';
	}
	return $html;
}

function rgh_thumb_style( $post_id ) {
	if ( has_post_thumbnail( $post_id ) ) {
		$url = get_the_post_thumbnail_url( $post_id, 'medium' );
		return 'background-image:url(' . esc_url( $url ) . ');background-size:cover;background-position:center';
	}
	return 'background:linear-gradient(135deg,#FF5A36,#E2431F)';
}

/** Related post ids for the current review: same category, best-scored first, backfilled with latest if too few are scored. */
function rgh_related_post_ids( $post_id, $limit = 4 ) {
	$cat_ids = wp_get_post_categories( $post_id );
	if ( empty( $cat_ids ) ) { return array(); }

	$scored = new WP_Query( array(
		'post_type'      => 'post',
		'posts_per_page' => $limit,
		'post__not_in'   => array( $post_id ),
		'category__in'   => $cat_ids,
		'meta_key'       => 'rehub_review_overall_score',
		'orderby'        => 'meta_value_num',
		'order'          => 'DESC',
		'no_found_rows'  => true,
		'fields'         => 'ids',
	) );
	$ids = $scored->posts;

	if ( count( $ids ) < $limit ) {
		$rest = new WP_Query( array(
			'post_type'      => 'post',
			'posts_per_page' => $limit - count( $ids ),
			'post__not_in'   => array_merge( array( $post_id ), $ids ),
			'category__in'   => $cat_ids,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'no_found_rows'  => true,
			'fields'         => 'ids',
		) );
		$ids = array_merge( $ids, $rest->posts );
	}
	return $ids;
}

/** Shared sidebar card renderer — a small "photo + title + rating" link list, used by both Similar Products and Latest Reviews. */
function rgh_render_post_card_list( $ids, $heading ) {
	if ( empty( $ids ) ) { return ''; }
	ob_start();
	echo '<div class="rgh-home"><div class="side-card rgh-mini-list">';
	echo '<h4>' . esc_html( $heading ) . '</h4>';
	foreach ( $ids as $id ) {
		$score = get_post_meta( $id, 'rehub_review_overall_score', true );
		$count = rgh_review_count( $id );
		echo '<a href="' . esc_url( get_permalink( $id ) ) . '" class="mini-list-item">';
		echo '<div class="thumb">';
		if ( has_post_thumbnail( $id ) ) {
			echo get_the_post_thumbnail( $id, 'thumbnail', array( 'loading' => 'lazy', 'alt' => esc_attr( get_the_title( $id ) ) ) );
		} else {
			echo '<div class="thumb-fallback" style="' . esc_attr( rgh_thumb_style( $id ) ) . '"></div>';
		}
		echo '</div>';
		echo '<div class="body"><div class="name">' . esc_html( get_the_title( $id ) ) . '</div>';
		if ( $score !== '' && $score !== false ) {
			echo '<div class="rating-line">' . rgh_stars_html( $score ) . '<span class="rating-num">' . number_format( (float) $score, 1 ) . '</span>';
			if ( $count > 0 ) { echo '<span class="rating-count">(' . number_format( $count ) . ')</span>'; }
			echo '</div>';
		}
		echo '</div></a>';
	}
	echo '</div></div>';
	return ob_get_clean();
}

/** [rgh_similar_products] — sidebar card of reviews related to the one being read, real photos + rating. */
add_shortcode( 'rgh_similar_products', function () {
	$post_id = get_the_ID();
	if ( ! $post_id ) { return ''; }
	return rgh_render_post_card_list( rgh_related_post_ids( $post_id, 4 ), 'Similar Products' );
} );

/** [rgh_recent_posts] — sidebar card of the latest reviews sitewide, same photo+rating treatment (replaces the unstyled core "Latest Posts" block). */
add_shortcode( 'rgh_recent_posts', function () {
	$exclude = is_singular( 'post' ) ? array( get_the_ID() ) : array();
	$q = new WP_Query( array(
		'post_type'      => 'post',
		'posts_per_page' => 4,
		'post__not_in'   => $exclude,
		'orderby'        => 'date',
		'order'          => 'DESC',
		'no_found_rows'  => true,
		'fields'         => 'ids',
	) );
	return rgh_render_post_card_list( $q->posts, 'Latest Reviews' );
} );

/** [rgh_categories] — the homepage "Browse by category" row: horizontal icon+name+description cards. */
add_shortcode( 'rgh_categories', function () {
	$cats = rgh_get_categories_data();
	if ( empty( $cats ) ) { return ''; }
	ob_start();
	echo '<div class="category-row">';
	foreach ( $cats as $c ) {
		echo '<a href="' . esc_url( $c['link'] ) . '" class="category">';
		echo '<div class="cat-icon" style="background:var(' . esc_attr( $c['tint'] ) . ');color:var(' . esc_attr( $c['ink'] ) . ')"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">' . $c['icon'] . '</svg></div>';
		echo '<div><strong>' . esc_html( $c['name'] ) . '</strong><span>' . esc_html( $c['desc'] ) . '</span></div>';
		echo '</a>';
	}
	echo '</div>';
	return ob_get_clean();
} );

/**
 * [rgh_hero_verdict] — the reference's dark "Editor's pick" hero card, backed by the site's
 * real single highest-scored post (the reference itself shows one static example, not a
 * tabbed set) - real photo, real score, real title/excerpt, no invented copy.
 */
add_shortcode( 'rgh_hero_verdict', function () {
	$q = new WP_Query( array(
		'post_type'      => 'post',
		'posts_per_page' => 1,
		'meta_key'       => 'rehub_review_overall_score',
		'orderby'        => 'meta_value_num',
		'order'          => 'DESC',
		'no_found_rows'  => true,
	) );
	if ( ! $q->have_posts() ) { return ''; }
	$q->the_post();

	$id     = get_the_ID();
	$score  = get_post_meta( $id, 'rehub_review_overall_score', true );
	$cats   = get_the_category();
	$kind   = ! empty( $cats ) ? $cats[0]->name : 'Review';
	$title  = str_replace( ' — what owners say', '', get_the_title() );
	$img    = has_post_thumbnail( $id ) ? get_the_post_thumbnail_url( $id, 'large' ) : '';
	$dek    = wp_trim_words( get_the_excerpt(), 24 );
	$link   = get_permalink();
	wp_reset_postdata();

	ob_start();
	?>
	<a class="rgh-vc" href="<?php echo esc_url( $link ); ?>">
		<div class="rgh-vc-photo">
			<span class="rgh-vc-kind">Editor's pick</span>
			<?php if ( $img ) : ?>
				<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy">
			<?php endif; ?>
		</div>
		<div class="rgh-vc-meta">
			<div>
				<div class="rgh-vc-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
				<h3><?php echo esc_html( $title ); ?></h3>
				<p><?php echo esc_html( $dek ); ?></p>
			</div>
			<div class="rgh-vc-scorebox">
				<span class="rgh-vc-label">Consensus</span>
				<div class="rgh-vc-score"><?php echo number_format( (float) $score, 1 ); ?><small>/10</small></div>
			</div>
		</div>
	</a>
	<?php
	return ob_get_clean();
} );

/**
 * [rgh_reviews_grid limit="9"] — filter chips (All + real categories) over a grid of review
 * cards. Replaces the reference's mocked "% of reviewers positive" bar with a real aspect-chip
 * highlight, since this site doesn't store a per-post agreement percentage.
 */
add_shortcode( 'rgh_reviews_grid', function ( $atts ) {
	$atts = shortcode_atts( array( 'limit' => 9 ), $atts );

	// Scoped to the site's 6 curated categories rather than a literal "latest by date" query -
	// the content pipeline auto-creates a fresh one-off category per product (e.g. "cordless
	// stick vacuum cleaner"), so an unscoped query mostly returns posts that don't share a
	// category with anything else, making the filter chips filter almost everything down to
	// zero. Nothing is hidden site-wide (the Reviews/category archives still show everything) -
	// this just keeps the homepage spotlight's filters meaningful.
	$cats      = rgh_get_categories_data();
	$cat_ids   = wp_list_pluck( $cats, 'id' );
	$q = new WP_Query( array(
		'post_type'      => 'post',
		'posts_per_page' => (int) $atts['limit'],
		'category__in'   => $cat_ids,
		'orderby'        => 'date',
		'order'          => 'DESC',
		'no_found_rows'  => true,
	) );
	if ( ! $q->have_posts() ) { return ''; }

	ob_start();
	echo '<div class="filters" role="group" aria-label="Filter reviews">';
	echo '<button class="chip" type="button" data-filter="all" data-active="1">All</button>';
	foreach ( $cats as $c ) {
		echo '<button class="chip" type="button" data-filter="cat-' . (int) $c['id'] . '" data-active="0">' . esc_html( $c['name'] ) . '</button>';
	}
	echo '</div>';

	echo '<div class="review-grid">';
	while ( $q->have_posts() ) {
		$q->the_post();
		$id       = get_the_ID();
		$score    = get_post_meta( $id, 'rehub_review_overall_score', true );
		$post_cats = get_the_category();
		$cat_id   = ! empty( $post_cats ) ? $post_cats[0]->term_id : 0;
		$cat_name = ! empty( $post_cats ) ? $post_cats[0]->name : '';
		$chips    = get_post_meta( $id, '_rgh_aspect_chips', true );
		?>
		<article class="review-card" data-filter="cat-<?php echo (int) $cat_id; ?>">
			<div class="card-img">
				<span class="card-tag"><?php echo esc_html( $cat_name ); ?></span>
				<?php if ( has_post_thumbnail( $id ) ) : ?>
					<?php echo get_the_post_thumbnail( $id, 'medium_large', array( 'loading' => 'lazy', 'alt' => esc_attr( get_the_title() ) ) ); ?>
				<?php else : ?>
					<div style="width:100%;height:100%;<?php echo esc_attr( rgh_thumb_style( $id ) ); ?>"></div>
				<?php endif; ?>
			</div>
			<div class="card-body">
				<?php if ( '' !== $score && false !== $score ) : ?>
				<div class="card-top">
					<b class="mini-score"><?php echo number_format( (float) $score, 1 ); ?></b>
					<span class="mini-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
				</div>
				<?php endif; ?>
				<h3><a href="<?php the_permalink(); ?>"><?php echo esc_html( get_the_title() ); ?></a></h3>
				<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
				<?php if ( ! empty( $chips ) ) : ?>
					<div class="aspect-chips" style="margin-bottom:14px">
						<?php foreach ( array_slice( $chips, 0, 2 ) as $c ) : $dot = ( 'good' === $c['sentiment'] ) ? 'good' : 'mixed'; ?>
							<div class="aspect-chip"><span class="dot <?php echo esc_attr( $dot ); ?>"></span><?php echo esc_html( rgh_clean_chip_label( $c['label'] ) ); ?></div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
				<div class="card-footer">
					<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
					<a class="read" href="<?php the_permalink(); ?>">Read review &rarr;</a>
				</div>
			</div>
		</article>
		<?php
	}
	echo '</div>';
	wp_reset_postdata();
	?>
	<script>
	(function(){
		var script = document.currentScript;
		var grid = script.closest('.rgh-home') || document;
		var chips = grid.querySelectorAll('.filters .chip');
		var cards = grid.querySelectorAll('.review-grid .review-card');
		chips.forEach(function(chip){
			chip.addEventListener('click', function(){
				chips.forEach(function(c){ c.setAttribute('data-active', c === chip ? '1' : '0'); });
				var f = chip.getAttribute('data-filter');
				cards.forEach(function(card){
					card.hidden = f !== 'all' && card.getAttribute('data-filter') !== f;
				});
			});
		});
	})();
	</script>
	<?php
	return ob_get_clean();
} );

/** [rgh_method_dark] — the reference's dark "How we curate" card: copy + numbered steps, plus a funnel sidebar of real evidence sources. */
add_shortcode( 'rgh_method_dark', function () {
	ob_start();
	?>
	<div class="method">
		<div class="method-grid">
			<div>
				<div class="kicker" style="color:var(--rgh-orange)">How we curate</div>
				<h2>We don't just review the thing. We analyse the people who experienced it.</h2>
				<p class="method-copy">Every review starts with real-world evidence. We look for repeated praise, repeated complaints and differences between sources before turning the evidence into something useful.</p>
				<ol class="steps">
					<li class="step"><h3>Collect</h3><p>Pull ratings and written reviews from every major source for a product.</p></li>
					<li class="step"><h3>Analyse</h3><p>Find the patterns, not the one loud opinion.</p></li>
					<li class="step"><h3>Score</h3><p>Turn it into one score out of 10 and a plain verdict.</p></li>
				</ol>
			</div>
			<div class="method-art funnel">
				<div class="source"><div class="source-icon">A</div><div><b>Amazon &amp; retailers</b><span>Verified owner ratings</span></div></div>
				<div class="source"><div class="source-icon">R</div><div><b>Reddit &amp; forums</b><span>Long-term, honest discussion</span></div></div>
				<div class="source"><div class="source-icon">&#9654;</div><div><b>YouTube</b><span>Hands-on tests and comments</span></div></div>
				<div class="source total"><div class="source-icon"><img src="<?php echo esc_url( home_url( '/wp-content/uploads/branding/reviewgeekhub-icon.svg' ) ); ?>" alt="" width="20" height="20"></div><div><b>ReviewGeekHub</b><span>Consensus, not hype</span></div></div>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
} );

/** [rgh_popular_categories] — sidebar list version, real counts + photos. */
add_shortcode( 'rgh_popular_categories', function () {
	$cats = rgh_get_categories_data();
	usort( $cats, function ( $a, $b ) { return $b['count'] <=> $a['count']; } );
	$cats = array_slice( $cats, 0, 4 );
	ob_start();
	foreach ( $cats as $c ) {
		echo '<a href="' . esc_url( $c['link'] ) . '" class="side-link">';
		if ( $c['photo'] ) {
			echo '<div class="ico"><img src="' . esc_url( $c['photo'] ) . '" alt="' . esc_attr( $c['name'] ) . '"></div>';
		} else {
			echo '<div class="ico" style="background:var(' . esc_attr( $c['tint'] ) . ');color:var(' . esc_attr( $c['ink'] ) . ')"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">' . $c['icon'] . '</svg></div>';
		}
		echo '<div><div>' . esc_html( $c['name'] ) . '</div><div class="meta">' . intval( $c['count'] ) . ' breakdowns</div></div>';
		echo '<svg class="chev" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 6l6 6-6 6"/></svg>';
		echo '</a>';
	}
	return ob_get_clean();
} );

/** [rgh_featured] — highest-scoring real post, "Most Recommended" card. */
/**
 * [rgh_featured] — the reference's dark "Featured experience" card (image left, content
 * right, signal-grid of 3 real stats, big score + CTA). Picks the #2 highest-scored post
 * (rank #1 is already shown in the hero card) so the two don't repeat the same product.
 */
add_shortcode( 'rgh_featured', function () {
	$q = new WP_Query( array(
		'post_type'      => 'post',
		'posts_per_page' => 1,
		'offset'         => 1,
		'meta_key'       => 'rehub_review_overall_score',
		'orderby'        => 'meta_value_num',
		'order'          => 'DESC',
		'no_found_rows'  => true,
	) );
	if ( ! $q->have_posts() ) { return ''; }
	$q->the_post();
	$id     = get_the_ID();
	$score  = get_post_meta( $id, 'rehub_review_overall_score', true );
	$count  = rgh_review_count( $id );
	$title  = str_replace( ' — what owners say', '', get_the_title() );
	$img    = has_post_thumbnail( $id ) ? get_the_post_thumbnail_url( $id, 'large' ) : '';
	$dek    = wp_trim_words( get_the_excerpt(), 32 );
	$chips  = get_post_meta( $id, '_rgh_aspect_chips', true );

	ob_start();
	?>
	<article class="featured">
		<div class="featured-image">
			<?php if ( $img ) : ?>
				<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy">
			<?php endif; ?>
		</div>
		<div class="featured-content">
			<div class="kicker">Most recommended &middot; This month</div>
			<h2><?php echo esc_html( $title ); ?></h2>
			<div class="scoreline">
				<span class="big-score"><?php echo number_format( (float) $score, 1 ); ?></span>
				<span class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
				<?php if ( $count > 0 ) : ?><span class="review-count"><?php echo esc_html( number_format( $count ) ); ?>+ owner reviews analysed</span><?php endif; ?>
			</div>
			<p class="featured-intro"><?php echo esc_html( $dek ); ?></p>
			<?php if ( ! empty( $chips ) ) : ?>
			<div class="signal-grid">
				<?php foreach ( array_slice( $chips, 0, 3 ) as $c ) : $is_good = ( 'good' === $c['sentiment'] ); ?>
					<div class="signal"><span><?php echo esc_html( rgh_clean_chip_label( $c['label'] ) ); ?></span><b class="<?php echo $is_good ? 'good' : 'mixed'; ?>"><?php echo $is_good ? 'Excellent' : 'Mixed'; ?></b></div>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
			<a class="cta" href="<?php the_permalink(); ?>">Read the full breakdown <span>&rarr;</span></a>
		</div>
	</article>
	<?php
	wp_reset_postdata();
	return ob_get_clean();
} );

/** [rgh_latest_reviews limit="4"] — latest real posts, review-row list. */
add_shortcode( 'rgh_latest_reviews', function ( $atts ) {
	$atts = shortcode_atts( array( 'limit' => 4 ), $atts );
	$q = new WP_Query( array(
		'post_type'      => 'post',
		'posts_per_page' => (int) $atts['limit'],
		'orderby'        => 'date',
		'order'          => 'DESC',
		'no_found_rows'  => true,
	) );
	if ( ! $q->have_posts() ) { return ''; }

	ob_start();
	echo '<div class="review-list">';
	while ( $q->have_posts() ) {
		$q->the_post();
		$id     = get_the_ID();
		$score  = get_post_meta( $id, 'rehub_review_overall_score', true );
		$count  = rgh_review_count( $id );
		$cats   = get_the_category();
		$cat    = ! empty( $cats ) ? $cats[0]->name : '';
		$title = get_the_title();
		?>
		<div class="review-row">
			<div class="review-thumb-sm" style="<?php echo esc_attr( rgh_thumb_style( $id ) ); ?>"></div>
			<div class="review-body">
				<div class="eyebrow"><?php echo esc_html( strtoupper( $cat ) ); ?></div>
				<h3><a href="<?php the_permalink(); ?>"><?php echo esc_html( $title ); ?></a></h3>
				<div class="rating-line">
					<?php echo rgh_stars_html( $score ); ?>
					<span class="rating-num"><?php echo number_format( (float) $score, 1 ); ?></span>
					<?php if ( $count > 0 ) : ?><span class="rating-count">(<?php echo number_format( $count ); ?> reviews)</span><?php endif; ?>
				</div>
				<p><?php echo esc_html( get_the_excerpt() ); ?></p>
			</div>
			<div class="review-meta">
				<a href="<?php the_permalink(); ?>" class="read">Read breakdown &rarr;</a>
				<span class="date"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
			</div>
		</div>
		<?php
	}
	echo '</div>';
	wp_reset_postdata();
	return ob_get_clean();
} );

/**
 * Renders a full review-list page (title, optional intro, paginated rows) driven by
 * WordPress's own main query - used by home.php (the Reviews posts-page) and
 * category.php (category archives), replacing the theme's dated "communitylist"
 * loop (deal-score thumbs, heart icon, no rating) with the same row component the
 * homepage already uses.
 */
function rgh_render_review_index( $title, $intro = '' ) {
	ob_start();
	echo '<div class="rgh-home rgh-index">';
	echo '<div class="rgh-page-header"><h1>' . esc_html( $title ) . '</h1>';
	if ( $intro ) { echo '<p>' . esc_html( $intro ) . '</p>'; }
	echo '</div>';

	if ( have_posts() ) {
		echo '<div class="review-list">';
		while ( have_posts() ) {
			the_post();
			$id    = get_the_ID();
			$score = get_post_meta( $id, 'rehub_review_overall_score', true );
			$count = rgh_review_count( $id );
			$cats  = get_the_category();
			$cat   = ! empty( $cats ) ? $cats[0]->name : '';
			?>
			<div class="review-row">
				<div class="review-thumb-sm" style="<?php echo esc_attr( rgh_thumb_style( $id ) ); ?>"></div>
				<div class="review-body">
					<?php if ( $cat ) : ?><div class="eyebrow"><?php echo esc_html( strtoupper( $cat ) ); ?></div><?php endif; ?>
					<h3><a href="<?php the_permalink(); ?>"><?php echo esc_html( get_the_title() ); ?></a></h3>
					<?php if ( $score !== '' && $score !== false ) : ?>
					<div class="rating-line">
						<?php echo rgh_stars_html( $score ); ?>
						<span class="rating-num"><?php echo number_format( (float) $score, 1 ); ?></span>
						<?php if ( $count > 0 ) : ?><span class="rating-count">(<?php echo number_format( $count ); ?> reviews)</span><?php endif; ?>
					</div>
					<?php endif; ?>
					<p><?php echo esc_html( get_the_excerpt() ); ?></p>
				</div>
				<div class="review-meta">
					<a href="<?php the_permalink(); ?>" class="read">Read breakdown &rarr;</a>
					<span class="date"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
				</div>
			</div>
			<?php
		}
		echo '</div>';
		echo '<div class="rgh-pagination">';
		rehub_pagination();
		echo '</div>';
	} else {
		echo '<p>No reviews here yet.</p>';
	}

	echo '</div>';
	return ob_get_clean();
}

/** [rgh_best_rated limit="10"] — all reviews sorted by Consensus Score, same row markup. */
add_shortcode( 'rgh_best_rated', function ( $atts ) {
	$atts = shortcode_atts( array( 'limit' => 10 ), $atts );
	$q = new WP_Query( array(
		'post_type'      => 'post',
		'posts_per_page' => (int) $atts['limit'],
		'meta_key'       => 'rehub_review_overall_score',
		'orderby'        => 'meta_value_num',
		'order'          => 'DESC',
		'no_found_rows'  => true,
	) );
	if ( ! $q->have_posts() ) { return '<p>No rated reviews yet.</p>'; }

	ob_start();
	echo '<div class="review-list">';
	while ( $q->have_posts() ) {
		$q->the_post();
		$id    = get_the_ID();
		$score = get_post_meta( $id, 'rehub_review_overall_score', true );
		$count = rgh_review_count( $id );
		$cats  = get_the_category();
		$cat   = ! empty( $cats ) ? $cats[0]->name : '';
		?>
		<div class="review-row">
			<div class="review-thumb-sm" style="<?php echo esc_attr( rgh_thumb_style( $id ) ); ?>"></div>
			<div class="review-body">
				<div class="eyebrow"><?php echo esc_html( strtoupper( $cat ) ); ?></div>
				<h3><a href="<?php the_permalink(); ?>"><?php echo esc_html( get_the_title() ); ?></a></h3>
				<div class="rating-line">
					<?php echo rgh_stars_html( $score ); ?>
					<span class="rating-num"><?php echo number_format( (float) $score, 1 ); ?></span>
					<?php if ( $count > 0 ) : ?><span class="rating-count">(<?php echo number_format( $count ); ?> reviews)</span><?php endif; ?>
				</div>
				<p><?php echo esc_html( get_the_excerpt() ); ?></p>
			</div>
			<div class="review-meta">
				<a href="<?php the_permalink(); ?>" class="read">Read breakdown &rarr;</a>
				<span class="date"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
			</div>
		</div>
		<?php
	}
	echo '</div>';
	wp_reset_postdata();
	return ob_get_clean();
} );
