<?php defined( 'ABSPATH' ) || exit; ?>
<?php if ( $p['buy'] ) : ?>
          <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between">
              <h2 class="font-headline text-headline-sm text-light-on-surface">Where to buy</h2>
              <span class="font-body text-body-sm text-light-on-surface-variant">Affiliate disclosed</span>
            </div>
            <div class="flex flex-col gap-gutter-sm">
              <a rel="sponsored nofollow" href="<?= esc_url( $p['buy'] ) ?>" class="flex items-center justify-between rounded border border-light-outline-variant bg-light-surface-container-low px-4 py-3 hover:border-light-primary">
                <div>
                  <p class="font-title text-title-md text-light-on-surface"><?= esc_html( wp_parse_url( $p['buy'], PHP_URL_HOST ) ) ?></p>
                  <p class="font-body text-body-sm text-success">Check availability</p>
                </div>
                <span class="font-score text-score-md text-light-primary tabular-nums"><?= esc_html( $p['price'] ) ?></span>
              </a>
            </div>
          </div>
<?php endif; ?>
<?php if ( $related ) : ?>
          <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-md">
            <h2 class="font-headline text-headline-sm text-light-on-surface">More breakdowns</h2>
<?php foreach ( $related as $other ) : $p = rgh_product( $other ); ?>
            <a href="<?= esc_url( $p['url'] ) ?>" class="flex items-center justify-between rounded bg-light-surface-container-low px-4 py-3 hover:bg-light-surface-container">
              <div>
                <p class="font-title text-title-md text-light-on-surface"><?= esc_html( $p['short'] ) ?></p>
                <p class="font-body text-body-sm text-light-on-surface-variant"><?= esc_html( $p['count'] ) ?></p>
              </div>
              <span class="font-score text-score-md text-light-primary tabular-nums"><?= esc_html( $p['score'] ) ?></span>
            </a>
<?php endforeach; ?>
</div>
<?php endif; ?>
