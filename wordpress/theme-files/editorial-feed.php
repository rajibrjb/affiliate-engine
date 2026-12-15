<?php defined( 'ABSPATH' ) || exit; ?>
    <section id="latest-breakdowns" class="pb-section-lg">
      <div class="mx-auto grid max-w-7xl grid-cols-1 gap-gutter-xl px-gutter-md lg:grid-cols-12 lg:px-page-margin">
        <!-- Left 8 Cols: Latest Owner Breakdowns -->
        <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
          <div class="flex flex-wrap items-center justify-between gap-gutter-md border-b-2 border-light-on-surface pb-gutter-xs">
            <?php if ( 'home' === $view ) : ?>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface"><?= esc_html( $heading ) ?></h2>
            <?php else : ?>
            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface"><?= esc_html( $heading ) ?></h1>
            <?php endif; ?>
            <div  aria-label="Feed filter" class="inline-flex items-center gap-1 rounded-full bg-light-surface-container p-1">

<?php foreach ( array( 'latest' => 'Latest', 'best' => 'Best Rated', 'split' => 'Most Split' ) as $key => $label ) : ?>
<a <?= $sort === $key ? 'aria-current="true"' : '' ?> class="rounded-full px-4 py-1.5 font-label text-label-md <?= $sort === $key ? 'bg-white shadow-sm' : '' ?>" href="<?= esc_url( add_query_arg( "order_by", $key, remove_query_arg( "review_page" ) ) . '#latest-breakdowns' ) ?>"><?= esc_html( $label ) ?></a>
<?php endforeach; ?>
            </div>
          </div>

          <!-- Horizontal Editorial Story Cards -->
          <div class="flex flex-col gap-gutter-md">

<?php if ( ! $ids ) echo 'wishlist' === $view && 'latest' === $sort
	? '<p>Your wishlist is empty. Open a review and choose “Save to wishlist” to add it here.</p>'
	: '<p>No reviews found.</p>'; ?>
<?php foreach ( $ids as $id ) : $p = rgh_product( $id ); ?>
            <article class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-md grid grid-cols-1 gap-gutter-md sm:grid-cols-12 items-center hover:border-light-primary transition-colors duration-state-change ease-state-change">
              <a tabindex="-1" aria-hidden="true" href="<?= esc_url( $p['url'] ) ?>" class="sm:col-span-4 overflow-hidden rounded bg-light-surface-container-low">
                <?php if ( $p['image'] ) : ?><img src="<?= esc_url( $p['image'] ) ?>" alt=""  class="h-40 w-full object-cover"><?php endif; ?>
              </a>
              <div class="sm:col-span-8 flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between gap-2">
                  <span class="font-label text-label-sm uppercase text-light-tertiary"><?= esc_html( $p['category'] ) ?> · <?= esc_html( $p['date'] ) ?></span>
                  <span class="rounded-full bg-light-secondary-container px-2.5 py-0.5 font-mono text-mono-sm text-light-on-secondary-container tabular-nums"><?= esc_html( $p['score'] ) ?></span>
                </div>
                <h3 class="font-headline text-headline-sm text-light-on-surface"><a href="<?= esc_url( $p['url'] ) ?>"><?= esc_html( $p['title'] ) ?></a></h3>
                <p class="font-body text-body-md text-light-on-surface-variant">
<?= esc_html( $p['summary'] ) ?>
                </p>
                <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                  <div class="flex flex-wrap gap-1.5">
<?= rgh_aspect_chips_html( $id, 2 ) ?>

                  </div>
                  <a href="<?= esc_url( add_query_arg( 'breakdown', 1, $p['url'] ) ) ?>" class="font-label text-label-md text-light-primary hover:underline">Read breakdown →</a>
                </div>
              </div>
            </article>
<?php endforeach; ?>
<nav class="flex flex-wrap gap-2" aria-label="Review pages"><?= wp_kses_post( $pagination ) ?></nav>
          </div>
        </div>

        <!-- Right 4 Cols: Categories & Digest Sidebar -->
        <aside id="categories-rail" class="lg:col-span-4 flex flex-col gap-gutter-lg">
          <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-md">
            <h2 class="font-headline text-headline-sm text-light-on-surface border-b border-light-surface-container pb-gutter-xs">Browse categories</h2>
            <ul class="flex flex-col gap-gutter-xs">
<?php foreach ( $categories as $term ) : ?>
              <li><a href="<?= esc_url( get_category_link( $term ) ) ?>" class="flex items-center justify-between rounded px-2 py-2 hover:bg-light-surface-container-low"><span class="font-title text-title-md text-light-on-surface"><?= esc_html( $term->name ) ?></span><span class="font-mono text-mono-sm text-light-on-surface-variant"><?= esc_html( $term->count ) ?> reviews</span></a></li>
<?php endforeach; ?>
            </ul>
          </div>

          <div class="rounded-md bg-masthead p-gutter-lg text-on-masthead flex flex-col gap-gutter-md">
            <span class="font-label text-label-sm uppercase text-light-inverse-primary">Review updates</span>
            <h3 class="font-headline text-headline-sm text-on-masthead">Get the latest breakdowns in your feed</h3>
              <a href="<?= esc_url( get_feed_link() ) ?>" class="rounded-full bg-light-tertiary-container px-5 py-2.5 font-label text-label-lg text-light-on-tertiary-container hover:bg-light-tertiary transition-colors duration-state-change ease-state-change">Subscribe via RSS</a>
          </div>
        </aside>
      </div>
    </section>
  </main>
