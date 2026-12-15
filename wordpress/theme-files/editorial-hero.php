<?php defined( 'ABSPATH' ) || exit; ?>
  <main class="flex-1 editorial-home">
    <!-- Asymmetric Hero Bento Mosaic (TechGuide-inspired layout + TechRadar score clarity) -->
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant py-gutter-lg">
      <div class="mx-auto max-w-7xl px-gutter-md lg:px-page-margin">
        <div class="grid grid-cols-1 gap-gutter-md lg:grid-cols-12">
          <!-- Lead Featured Verdict (7 Cols) -->
<?php if ( $latest ) : $p = rgh_product( $latest[0] ); ?>
          <a href="<?= esc_url( $p['url'] ) ?>" class="group relative overflow-hidden rounded-md bg-masthead lg:col-span-7 min-h-96 flex flex-col justify-end">
            <?php if ( $p['image'] ) : ?><img src="<?= esc_url( $p['image'] ) ?>" alt=""  class="absolute inset-0 h-full w-full object-cover opacity-85 transition-transform duration-surface-enter group-hover:scale-105"><?php endif; ?>
            <div class="absolute inset-0 bg-gradient-to-t from-masthead via-masthead/60 to-transparent"></div>
            <div class="relative z-10 p-gutter-lg flex flex-col gap-gutter-sm">
              <h1 class="font-headline text-title-lg text-on-masthead">Product Reviews &amp; Real Owner Insights</h1>
              <div class="flex flex-wrap items-center gap-gutter-sm">
                <span class="rounded-sm bg-light-tertiary-container px-2.5 py-1 font-label text-label-sm uppercase text-light-on-tertiary-container"><?= esc_html( $p['category'] ) ?></span>
                <span class="rounded-full bg-light-primary-container px-3 py-1 font-mono text-mono-sm text-light-on-primary-container tabular-nums"><?= esc_html( $p['score'] ) ?> <?= esc_html( $p['score_label'] ) ?> · <?= esc_html( $p['count'] ) ?></span>
              </div>
              <h2 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-masthead text-balance">
<?= esc_html( $p['title'] ) ?>
              </h2>
              <p class="font-body text-body-md text-light-inverse-on-surface/90 max-w-prose">
<?= esc_html( $p['summary'] ) ?>
              </p>
            </div>
          </a>
          <!-- Right 2x2 Mosaic Tiles (5 Cols) -->
          <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2 lg:col-span-5">
<?php foreach ( array_slice( $latest, 1, 4 ) as $id ) : $p = rgh_product( $id ); ?>
            <a href="<?= esc_url( $p['url'] ) ?>" class="group relative overflow-hidden rounded-md bg-masthead min-h-48 flex flex-col justify-end">
              <?php if ( $p['image'] ) : ?><img src="<?= esc_url( $p['image'] ) ?>" alt=""  class="absolute inset-0 h-full w-full object-cover opacity-80 transition-transform duration-surface-enter group-hover:scale-105"><?php endif; ?>
              <div class="absolute inset-0 bg-gradient-to-t from-masthead via-masthead/55 to-transparent"></div>
              <div class="relative z-10 p-gutter-md flex flex-col gap-gutter-xs">
                <div class="flex items-center justify-between gap-2">
                  <span class="rounded-sm bg-light-tertiary-container px-2 py-0.5 font-label text-label-sm uppercase text-light-on-tertiary-container"><?= esc_html( $p['category'] ) ?></span>
                  <span class="rounded-full bg-light-primary-container px-2.5 py-0.5 font-mono text-mono-sm text-light-on-primary-container tabular-nums"><?= esc_html( $p['score'] ) ?></span>
                </div>
                <h2 class="font-headline text-headline-sm text-on-masthead"><?= esc_html( $p['short'] ) ?></h2>
              </div>
            </a>
<?php endforeach; ?>
</div>
<?php endif; ?>
        </div>
      </div>
    </section>

    <!-- TechRadar-Inspired "Top Consensus & Deals" Strip -->
    <section id="top-deals" class="py-section">
      <div class="mx-auto max-w-7xl px-gutter-md lg:px-page-margin">
        <div class="mb-gutter-md flex items-center justify-between border-b-2 border-light-on-surface pb-gutter-xs">
          <h2 class="font-headline text-headline-md text-light-on-surface">Top rated picks</h2>
          <a href="<?= esc_url( rgh_view_url( 'deals' ) ) ?>" class="font-label text-label-lg text-light-primary hover:underline">See all deals →</a>
        </div>

        <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2 lg:grid-cols-4">
<?php foreach ( $best as $id ) : $p = rgh_product( $id ); ?>
          <div class="consensus-card rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-md flex flex-col justify-between gap-gutter-sm">
            <div class="flex items-center justify-between">
              <span class="font-label text-label-sm uppercase text-light-tertiary"><?= esc_html( $p['category'] ) ?></span>
              <span class="rounded-full bg-light-primary px-2.5 py-0.5 font-mono text-mono-sm text-light-on-primary tabular-nums"><?= esc_html( $p['score'] ) ?></span>
            </div>
            <div class="product-line">
              <?php if ( $p['image'] ) : ?><img src="<?= esc_url( $p['image'] ) ?>" alt="" width="52" height="52"><?php endif; ?>
              <h3 class="font-title text-title-md text-light-on-surface"><?= esc_html( $p['short'] ) ?></h3>
            </div>
            <div class="flex items-center justify-between border-t border-light-surface-container pt-gutter-sm">
              <?php if ( $p['buy'] ) : ?>
              <a class="merchant-link" rel="sponsored nofollow" href="<?= esc_url( $p['buy'] ) ?>"><?= esc_html( $p['price'] ) ?> ↗</a>
              <?php else : ?>
              <span class="font-mono text-mono-sm text-light-on-surface-variant"><?= esc_html( $p['count'] ) ?></span>
              <?php endif; ?>
              <a href="<?= esc_url( add_query_arg( 'breakdown', 1, $p['url'] ) ) ?>" class="font-label text-label-md text-light-primary hover:underline">Breakdown →</a>
            </div>
          </div>
<?php endforeach; ?>
        </div>
      </div>
    </section>
