<?php defined( 'ABSPATH' ) || exit; ?>
<?php $categories = get_categories( array( 'include' => array_keys( rgh_category_defs() ) ) ) ?: get_categories(); ?>
  <main class="flex-1 py-section">
    <div class="mx-auto max-w-7xl px-gutter-md lg:px-page-margin flex flex-col gap-gutter-xl">
      <!-- Page Header -->
      <div class="flex flex-col gap-gutter-sm border-b-2 border-light-on-surface pb-gutter-md md:flex-row md:items-end md:justify-between">
        <div>
          <span class="rounded-sm bg-light-tertiary-container px-2.5 py-0.5 font-label text-label-sm uppercase text-light-on-tertiary-container">All Categories · <?= esc_html( array_sum( wp_list_pluck( $categories, 'count' ) ) ) ?> Breakdowns</span>
          <h1 class="mt-2 font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">
            Browse by product category
          </h1>
          <p class="font-body text-body-md text-light-on-surface-variant max-w-prose">
            Explore consensus scores, recurring owner complaints, and top-rated picks across every major hardware and gear category.
          </p>
        </div>
        <div class="flex flex-wrap gap-gutter-xs">
          <button data-filter type="button" class="cat-filter rounded-full bg-light-primary px-4 py-1.5 font-label text-label-md text-light-on-primary">All (<?= esc_html( count( $categories ) ) ?>)</button>
          <button data-filter type="button" class="cat-filter rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-4 py-1.5 font-label text-label-md text-light-on-surface hover:border-light-primary">Tech &amp; Audio</button>
          <button data-filter type="button" class="cat-filter rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-4 py-1.5 font-label text-label-md text-light-on-surface hover:border-light-primary">Home &amp; Outdoor</button>
        </div>
      </div>

      <!-- Category Directory Grid -->
      <div class="grid grid-cols-1 gap-gutter-lg md:grid-cols-2 lg:grid-cols-3">

<?php foreach ( $categories as $term ) :
 $leader = rgh_reviews( 'best', 1, array( 'cat' => $term->term_id ) );
 if ( ! $leader ) {
    $leader = rgh_reviews( 'latest', 1, array( 'cat' => $term->term_id, 'meta_key' => 'rehub_review_overall_score', 'orderby' => 'meta_value_num' ) );
 }
 if ( ! $leader ) {
    $leader = rgh_reviews( 'latest', 1, array( 'cat' => $term->term_id ) );
 }
 if ( ! $leader ) { continue; }
 $p = rgh_product( $leader[0] );
 if ( 'Headphones' === $term->name ) {
    $p['image'] = get_stylesheet_directory_uri() . '/editorial-headphones.png';
 }
 $group = preg_match( '/home|kitchen|outdoor|trail|garden|fitness/i', $term->name ) ? 2 : 1;
?>
        <article data-group="<?= (int) $group ?>" class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest overflow-hidden flex flex-col justify-between hover:border-light-primary transition-colors duration-state-change ease-state-change">
          <div class="relative h-44 bg-masthead">
            <?php if ( $p['image'] ) : ?><img src="<?= esc_url( $p['image'] ) ?>" alt=""  class="h-full w-full object-cover opacity-85"><?php endif; ?>
            <div class="absolute inset-0 bg-gradient-to-t from-masthead via-masthead/40 to-transparent"></div>
            <div class="absolute bottom-3 left-4 right-4 flex items-center justify-between">
              <span class="rounded-sm bg-light-tertiary-container px-2.5 py-0.5 font-label text-label-sm uppercase text-light-on-tertiary-container"><?= esc_html( $term->count ) ?> Breakdowns</span>
              <span class="rounded-full bg-light-primary-container px-2.5 py-0.5 font-mono text-mono-sm text-light-on-primary-container tabular-nums">Top <?= esc_html( $p['score'] ) ?></span>
            </div>
          </div>
          <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1 justify-between">
            <div>
              <h2 class="font-headline text-headline-md text-light-on-surface"><?= esc_html( $term->name ) ?></h2>
              <p class="mt-1 font-body text-body-md text-light-on-surface-variant"><?= esc_html( wp_strip_all_tags( $term->description ?: ( rgh_category_defs()[ $term->term_id ]['desc'] ?? '' ) ) ) ?></p>
            </div>
            <div class="border-t border-light-surface-container pt-gutter-sm flex items-center justify-between">
              <span class="font-body text-body-sm text-light-on-surface-variant"><?= esc_html( $p['short'] ) ?></span>
              <a href="<?= esc_url( get_category_link( $term ) ) ?>" class="font-label text-label-md text-light-primary hover:underline">Explore →</a>
            </div>
          </div>
        </article>
<?php endforeach; ?>
</div></div></main>