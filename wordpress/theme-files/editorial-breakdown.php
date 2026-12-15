<?php defined( 'ABSPATH' ) || exit; ?>
  <main class="flex-1">
    <!-- Breadcrumb & Product Verdict Header -->
    <section class="border-b border-light-outline-variant bg-light-surface-container-lowest py-gutter-xl">
      <div class="mx-auto max-w-7xl px-gutter-md lg:px-page-margin">
        <nav aria-label="Breadcrumb" class="mb-gutter-md flex items-center gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
          <a href="<?= esc_url( rgh_view_url( 'home' ) ) ?>" class="hover:text-light-primary">Home</a>
          <span aria-hidden="true">/</span>
          <a href="<?= esc_url( rgh_view_url( 'categories' ) ) ?>" class="hover:text-light-primary"><?= esc_html( $p['category'] ) ?></a>
          <span aria-hidden="true">/</span>
          <span class="font-label text-label-md text-light-on-surface"><?= esc_html( $p['short'] ) ?></span>
        </nav>

        <div class="grid grid-cols-1 items-start gap-gutter-xl lg:grid-cols-12">
          <!-- Product Studio Visual -->
          <div class="lg:col-span-5">
            <div class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-md">
              <?php if ( $p['image'] ) : ?><img src="<?= esc_url( $p['image'] ) ?>" alt=""  class="h-80 w-full rounded object-cover"><?php endif; ?>
            </div>
          </div>

          <!-- Verdict & Consensus Score -->
          <div class="lg:col-span-7 flex flex-col gap-gutter-md">
            <div class="flex flex-wrap items-center gap-gutter-sm">
              <span class="rounded-sm bg-light-tertiary-container px-2.5 py-1 font-label text-label-sm uppercase text-light-on-tertiary-container"><?= esc_html( $p['category'] ) ?></span>
              <span class="font-body text-body-sm text-light-on-surface-variant"><?= esc_html( $p['date'] ) ?></span>
            </div>

            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">
<?= esc_html( $p['title'] ) ?>
            </h1>

            <!-- Consensus Score Card -->
            <div class="rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg flex flex-col gap-gutter-md sm:flex-row sm:items-center sm:justify-between">
              <div class="flex items-center gap-gutter-md">
                <?php rgh_score_dial( $p['score'] ); ?>
                <div class="flex flex-col gap-gutter-xs">
                  <span class="font-title text-title-lg text-light-on-surface"><?= esc_html( $p['score_label'] ) ?></span>
                  <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums"><?= esc_html( $p['count'] ) ?> · <?= esc_html( $p['sources'] ) ?></span>
                </div>
              </div>
              <div class="flex flex-wrap gap-gutter-xs">
<?php foreach ( array_slice( $p['chips'], 0, 3 ) as $chip ) : ?>
<span class="aspect-chip"><span class="dot <?= esc_attr( $chip['sentiment'] ) ?>"></span><?= esc_html( $chip['label'] . ' · ' . $chip['sentiment'] ) ?></span>
<?php endforeach; ?>
              </div>
            </div>

            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
<?= esc_html( $p['verdict'] ) ?>
            </p>

            <!-- Action Row -->
<?php rgh_review_actions( $id, $related, $breakdown ); ?>
          </div>
        </div>
      </div>
    </section>

    <!-- Main Content: 8/4 Split -->
    <section class="py-section">
      <div class="mx-auto grid max-w-7xl grid-cols-1 gap-gutter-xl px-gutter-md lg:grid-cols-12 lg:px-page-margin">
        <!-- Left 8 Cols -->
        <div class="lg:col-span-8 flex flex-col gap-gutter-lg">

<div class="flex flex-wrap gap-2 border-b border-light-outline-variant pb-2 font-label text-label-lg">All Sources · <?= esc_html( $p['sources'] ) ?></div>
          <div id="panel-src-all"  class="flex flex-col gap-gutter-lg">
            <!-- Aspect Sentiment Bars -->
            <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-md">
              <h2 class="font-headline text-headline-md text-light-on-surface">Aspect sentiment across owners</h2>
              <div class="flex flex-col gap-gutter-md">

<?php foreach ( $p['chips'] as $chip ) : ?>
                <div class="flex flex-col gap-gutter-xs">
                  <div class="flex items-center justify-between">
                    <span class="font-title text-title-md text-light-on-surface"><?= esc_html( $chip['label'] ) ?></span>
                    <span data-sentiment="<?= esc_attr( $chip['sentiment'] ) ?>" class="font-mono text-mono-sm tabular-nums" ><?= esc_html( $chip['sentiment'] ) ?></span>
                  </div>

<?php if ( isset( $chip['percentage'] ) ) : ?>
<progress aria-label="<?= esc_attr( $chip['label'] ) ?>" class="w-full" max="100" value="<?= (int) $chip['percentage'] ?>"></progress>
<?php endif; ?>
</div>
<?php endforeach; ?>
              </div>
            </div>

            <!-- Praise vs Complaints -->
            <div class="grid grid-cols-1 gap-gutter-lg md:grid-cols-2">
              <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-md">
                <div class="flex items-center gap-gutter-sm">
                  <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-success-container text-on-success-container">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">thumb_up</span>
                  </span>
                  <h3 class="font-headline text-headline-sm text-light-on-surface">What owners praise</h3>
                </div>
                <ul class="flex flex-col gap-gutter-md">
<?php foreach ( $p['pros'] as $point ) : ?><li>• <?= esc_html( $point ) ?></li><?php endforeach; ?>
                </ul>
              </div>

              <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-md">
                <div class="flex items-center gap-gutter-sm">
                  <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-warning-container text-on-warning-container">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">balance</span>
                  </span>
                  <h3 class="font-headline text-headline-sm text-light-on-surface">Common complaints &amp; splits</h3>
                </div>
                <ul class="flex flex-col gap-gutter-md">
<?php foreach ( $p['cons'] as $point ) : ?><li>• <?= esc_html( $point ) ?></li><?php endforeach; ?>
                </ul>
              </div>
            </div>
          </div>
<div class="copy"><?= $article ?></div>
        </div>

        <!-- Right 4 Cols -->
        <aside id="where-to-buy" class="lg:col-span-4 flex flex-col gap-gutter-lg">
<?php include __DIR__ . '/editorial-sidebar.php'; ?>
        </aside>
      </div>
    </section>
  </main>
