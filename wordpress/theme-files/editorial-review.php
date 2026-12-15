<?php defined( 'ABSPATH' ) || exit; ?>
  <main class="flex-1 py-section">
    <div class="mx-auto max-w-7xl px-gutter-md lg:px-page-margin">
      <!-- Breadcrumb -->
      <nav aria-label="Breadcrumb" class="mb-gutter-md flex items-center gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
        <a href="<?= esc_url( rgh_view_url( 'home' ) ) ?>" class="hover:text-light-primary">Home</a>
        <span aria-hidden="true">/</span>
        <a href="<?= esc_url( rgh_view_url( 'categories' ) ) ?>" class="hover:text-light-primary"><?= esc_html( $p['category'] ) ?></a>
        <span aria-hidden="true">/</span>
        <span class="font-label text-label-md text-light-on-surface"><?= esc_html( $p['short'] ) ?></span>
      </nav>

      <!-- Article Header -->
      <header class="mb-gutter-xl flex flex-col gap-gutter-md border-b border-light-outline-variant pb-gutter-lg">
        <div class="flex flex-wrap items-center gap-gutter-sm">
          <span class="rounded-sm bg-light-tertiary-container px-2.5 py-1 font-label text-label-sm uppercase text-light-on-tertiary-container">Product Review · <?= esc_html( $p['category'] ) ?></span>
          <span class="font-body text-body-sm text-light-on-surface-variant"><?= esc_html( $p['date'] ) ?></span>
        </div>

        <h1 class="font-headline text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance max-w-4xl">
<?= esc_html( $p['title'] ) ?>
        </h1>

        <p class="font-body text-body-lg text-light-on-surface-variant max-w-3xl text-pretty">
<?= esc_html( $p['summary'] ) ?>
        </p>
      </header>

      <!-- 8/4 Editorial Article + Sidebar -->
      <div class="grid grid-cols-1 gap-gutter-xl lg:grid-cols-12">
        <!-- Main Review Body (8 Cols) -->
        <article class="lg:col-span-8 flex flex-col gap-gutter-lg">
          <!-- Hero Image -->
          <div class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest">
            <?php if ( $p['image'] ) : ?><img src="<?= esc_url( $p['image'] ) ?>" alt=""  class="h-96 w-full object-cover"><?php endif; ?>
          </div>
<?php rgh_review_actions( $id, $related, $breakdown ); ?>
          <!-- Two-Minute Verdict Box -->
          <section class="rounded-md bg-masthead p-gutter-lg text-on-masthead flex flex-col gap-gutter-md">
            <div class="flex flex-wrap items-center justify-between gap-gutter-md">
              <div class="flex items-center gap-gutter-md">
                <?php rgh_score_dial( $p['score'] ); ?>
                <div>
                  <span class="font-label text-label-sm uppercase text-light-inverse-primary"><?= esc_html( $p['score_label'] ) ?> verdict</span>
                  <h2 class="font-headline text-headline-md text-on-masthead"><?= esc_html( $p['first'] ) ?></h2>
                </div>
              </div>
              <span class="rounded-full bg-light-tertiary-container px-3 py-1 font-label text-label-md text-light-on-tertiary-container"><?= esc_html( $p['count'] ) ?></span>
            </div>
            <p class="font-body text-body-md text-light-inverse-on-surface/90">
<?= esc_html( $p['detail'] ) ?>
            </p>
          </section>

          <!-- Pros & Cons Grid -->
          <div class="grid grid-cols-1 gap-gutter-md md:grid-cols-2">
            <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-sm">
              <h3 class="font-headline text-headline-sm text-success">Reasons to buy</h3>
              <ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-on-surface-variant">
<?php foreach ( $p['pros'] as $point ) : ?><li>• <?= esc_html( $point ) ?></li><?php endforeach; ?>
              </ul>
            </div>
            <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-sm">
              <h3 class="font-headline text-headline-sm text-light-tertiary">Reasons to avoid</h3>
              <ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-on-surface-variant">
<?php foreach ( $p['cons'] as $point ) : ?><li>• <?= esc_html( $point ) ?></li><?php endforeach; ?>
              </ul>
            </div>
          </div>

          <!-- Editorial Review Sections -->
          <section class="flex flex-col gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
<div class="copy"><?= $article ?></div>
          </section>
        </article>

        <!-- Right 4 Cols Sidebar -->
        <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
<?php include __DIR__ . '/editorial-sidebar.php'; ?>
        </aside>
      </div>
    </div>
  </main>
