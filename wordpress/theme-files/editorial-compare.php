<?php defined( 'ABSPATH' ) || exit; ?>
  <main class="flex-1 py-section">
    <div class="mx-auto max-w-7xl px-gutter-md lg:px-page-margin flex flex-col gap-gutter-xl">
      <!-- Page Title & Summary -->
      <div class="flex flex-col gap-gutter-sm border-b-2 border-light-on-surface pb-gutter-md md:flex-row md:items-end md:justify-between">
        <div>
          <span class="rounded-sm bg-light-tertiary-container px-2.5 py-0.5 font-label text-label-sm uppercase text-light-on-tertiary-container">Side-by-Side Consensus</span>
          <h1 class="mt-2 font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">
Compare products
          </h1>
          <p class="font-body text-body-md text-light-on-surface-variant">
Compare owner feedback, scores and trade-offs across reviews.
          </p>
        </div>
        <a href="<?= esc_url( rgh_view_url( 'reviews' ) ) ?>" class="font-label text-label-lg text-light-primary hover:underline shrink-0">← Browse reviews</a>
      </div>

      <!-- 3-Column Product Comparison Header Cards -->
      <div class="grid grid-cols-1 gap-gutter-md md:grid-cols-3">

<?php foreach ( $products as $index => $p ) : ?>
        <article class="rounded-md <?= $index === 0 ? 'border-2 border-light-primary' : 'border border-light-outline-variant' ?> bg-light-surface-container-lowest p-gutter-lg flex flex-col justify-between gap-gutter-md">
          <div class="flex flex-col gap-gutter-sm">
            <div class="flex items-center justify-between">
              <span class="rounded-sm bg-light-tertiary-container px-2.5 py-0.5 font-label text-label-sm uppercase text-light-on-tertiary-container"><?= esc_html( $p['category'] ) ?></span>
              <span class="rounded-full bg-light-primary px-3 py-1 font-score text-score-md text-light-on-primary tabular-nums"><?= esc_html( $p['score'] ) ?></span>
            </div>
            <?php if ( $p['image'] ) : ?><img src="<?= esc_url( $p['image'] ) ?>" alt=""  class="h-44 w-full rounded bg-light-surface-container-low object-cover"><?php endif; ?>
            <h2 class="font-headline text-headline-sm text-light-on-surface"><?= esc_html( $p['short'] ) ?></h2>
            <p class="font-body text-body-sm text-light-on-surface-variant"><?= esc_html( $p['first'] ) ?> · <?= esc_html( $p['count'] ) ?></p>
          </div>
          <div class="flex items-center justify-between border-t border-light-surface-container pt-gutter-sm">
            <?php if ( $p['buy'] ) : ?>
            <a class="text-light-primary font-label text-label-lg" rel="sponsored nofollow" href="<?= esc_url( $p['buy'] ) ?>"><?= esc_html( $p['price'] ) ?></a>
            <?php else : ?>
            <span class="font-mono text-mono-sm"><?= esc_html( $p['score'] ) ?> / 10</span>
            <?php endif; ?>
            <a href="<?= esc_url( add_query_arg( 'breakdown', 1, $p['url'] ) ) ?>" class="rounded-full bg-light-primary px-4 py-1.5 font-label text-label-md text-light-on-primary hover:bg-light-primary-container">Read breakdown</a>
          </div>
        </article>

<?php endforeach; ?>
</div>
<form class="flex flex-wrap gap-2 my-4" action="<?= esc_url( home_url( '/' ) ) ?>">
<input type="hidden" name="rgh" value="compare">
<?php for ( $i = 0; $i < 3; $i++ ) : ?>
<select class="min-w-0 flex-1 rounded-md" name="products[]" aria-label="Product <?= $i + 1 ?>">
<option value="">Choose product</option>
<?php foreach ( $options as $option ) : ?>
<option value="<?= (int) $option ?>" <?php selected( $ids[$i] ?? 0, $option ); ?>><?= esc_html( get_the_title( $option ) ) ?></option>
<?php endforeach; ?>
</select>
<?php endfor; ?>
<button class="pill">Compare</button>
</form>
      <!-- Aspect-by-Aspect Comparison Matrix -->
      <section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest overflow-hidden">
        <div class="bg-masthead px-gutter-lg py-gutter-md text-on-masthead">
          <h2 class="font-headline text-headline-sm text-on-masthead">Score and feedback matrix</h2>
        </div>

        <div class="divide-y divide-light-outline-variant">

<?php foreach ( array( 'score' => 'Score', 'count' => 'Evidence base', 'pros' => 'Reported strengths', 'cons' => 'Reported drawbacks' ) as $field => $label ) : ?>
          <div class="grid grid-cols-1 gap-gutter-md p-gutter-lg md:grid-cols-4 items-center">
            <div class="font-title text-title-md text-light-on-surface"><?= esc_html( $label ) ?></div>

<?php foreach ( $products as $p ) : ?>
<div class="text-body-md"><strong class="md:hidden"><?= esc_html( $p['short'] ) ?> · </strong>
<span class="<?= $field === 'pros' ? 'bg-success-container' : ( $field === 'cons' ? 'bg-warning-container' : 'bg-light-surface-container' ) ?> rounded-md px-2 py-1"><?= esc_html( is_array( $p[$field] ) ? ( $p[$field][0] ?? '—' ) : $p[$field] ) ?></span></div>
<?php endforeach; ?>
</div>
<?php endforeach; ?>
        </div>
      </section>
    </div>
  </main>
