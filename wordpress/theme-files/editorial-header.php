<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@600;700&amp;family=Open+Sans:wght@400;600;700&amp;family=JetBrains+Mono:wght@600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>.material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }</style>
</head>

<body <?php body_class( 'bg-light-surface text-light-on-surface font-body antialiased min-h-screen flex flex-col' ); ?>>
<?php wp_body_open(); ?>
  <!-- Top Crimson Utility Strip (TechGuide-inspired) -->
  <div class="bg-light-tertiary text-light-on-tertiary">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-gutter-md px-gutter-md py-1.5 lg:px-page-margin">
      <div class="flex items-center gap-gutter-sm">
        <span class="material-symbols-outlined text-body-sm" aria-hidden="true">verified</span>
        <span class="font-label text-label-sm uppercase">Real owner consensus from Amazon, Reddit, YouTube &amp; REI</span>
      </div>
      <div class="hidden sm:flex items-center gap-gutter-md">
        <span class="font-mono text-mono-sm tabular-nums">Updated Weekly</span>
      </div>
    </div>
  </div>

  <!-- Dark Navy Masthead & Category Nav (TechRadar-inspired) -->
  <header class="sticky top-0 z-30 bg-masthead text-on-masthead shadow-md">
    <div class="mx-auto flex max-w-7xl flex-col gap-gutter-sm px-gutter-md py-gutter-md lg:px-page-margin">
      <!-- Top Row: Brand, Search, Utility Pills -->
      <div class="flex flex-wrap items-center justify-between gap-gutter-md">
        <a href="<?= esc_url( home_url( '/' ) ) ?>" class="flex items-center gap-gutter-sm shrink-0">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-sm bg-light-tertiary-container text-light-on-tertiary-container">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">fact_check</span>
          </span>
          <div class="flex flex-col">
            <span class="font-headline text-headline-sm text-on-masthead leading-none">ReviewGeekHub</span>
            <span class="font-label text-label-sm text-light-inverse-primary">THE OWNER CONSENSUS EXPERTS</span>
          </div>
        </a>

        <!-- Global Search -->
        <form role="search" class="flex w-full order-last md:order-none md:flex-1 md:max-w-md items-center rounded-full bg-light-surface-container-lowest px-4 py-1.5 text-light-on-surface" action="<?= esc_url( home_url( '/' ) ) ?>">
          <span class="material-symbols-outlined text-light-on-surface-variant mr-2" aria-hidden="true">search</span>
          <input name="s" value="<?= esc_attr( get_search_query( false ) ) ?>" type="search" aria-label="Search reviews and guides" placeholder="Search reviews..." class="w-full border-0 bg-transparent p-0 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:ring-0">
          <button type="submit" class="ml-2 rounded-full bg-light-primary px-4 py-1 font-label text-label-md text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change ease-state-change">Search</button>
        </form>

        <!-- Utility Buttons -->
        <div class="flex items-center gap-gutter-sm">
          <a href="<?= esc_url( rgh_view_url( 'wishlist' ) ) ?>" id="te-wishlist-btn" aria-label="wishlist" class="inline-flex items-center gap-1.5 rounded-full border border-light-outline bg-masthead px-3.5 py-1.5 text-on-masthead hover:bg-light-inverse-surface transition-colors duration-state-change ease-state-change">
            <span class="material-symbols-outlined text-title-md text-light-inverse-primary" aria-hidden="true">bookmark</span>
            <span class="font-label text-label-md hidden sm:inline">Wishlist</span>
            <span id="te-wishlist-count" class="rounded-full bg-light-primary-container px-2 py-0.5 font-mono text-label-sm text-light-on-primary-container tabular-nums">0</span>
          </a>

          <a href="<?= esc_url( rgh_view_url( 'compare' ) ) ?>" id="te-compare-btn" aria-label="compare" class="inline-flex items-center gap-1.5 rounded-full border border-light-outline bg-masthead px-3.5 py-1.5 text-on-masthead hover:bg-light-inverse-surface transition-colors duration-state-change ease-state-change">
            <span class="material-symbols-outlined text-title-md text-light-inverse-primary" aria-hidden="true">compare_arrows</span>
            <span class="font-label text-label-md hidden sm:inline">Compare</span>
            <span id="te-compare-count" class="rounded-full bg-light-tertiary-container px-2 py-0.5 font-mono text-label-sm text-light-on-tertiary-container tabular-nums">0</span>
          </a>
        </div>
      </div>

      <!-- Bottom Row: Category Navigation -->
      <nav aria-label="Primary navigation" class="flex items-center gap-gutter-lg overflow-x-auto border-t border-light-outline/40 pt-gutter-sm">
        <a <?php if ( $view === 'home' ) echo 'aria-current="page"'; ?> href="<?= esc_url( rgh_view_url( 'home' ) ) ?>" class="font-label text-label-lg text-light-inverse-on-surface/80 hover:text-on-masthead pb-1 shrink-0">Home</a>
        <a <?php if ( $view === 'reviews' ) echo 'aria-current="page"'; ?> href="<?= esc_url( rgh_view_url( 'reviews' ) ) ?>" class="font-label text-label-lg text-light-inverse-on-surface/80 hover:text-on-masthead pb-1 shrink-0">Reviews</a>
        <a <?php if ( $view === 'top' ) echo 'aria-current="page"'; ?> href="<?= esc_url( rgh_view_url( 'top' ) ) ?>" class="font-label text-label-lg text-light-inverse-on-surface/80 hover:text-on-masthead pb-1 shrink-0">Top Consensus</a>
        <a <?php if ( $view === 'categories' ) echo 'aria-current="page"'; ?> href="<?= esc_url( rgh_view_url( 'categories' ) ) ?>" class="font-label text-label-lg text-light-inverse-on-surface/80 hover:text-on-masthead pb-1 shrink-0">Categories</a>
        <a <?php if ( $view === 'compare' ) echo 'aria-current="page"'; ?> href="<?= esc_url( rgh_view_url( 'compare' ) ) ?>" class="font-label text-label-lg text-light-inverse-on-surface/80 hover:text-on-masthead pb-1 shrink-0">Compare</a>
        <a <?php if ( $view === 'deals' ) echo 'aria-current="page"'; ?> href="<?= esc_url( rgh_view_url( 'deals' ) ) ?>" class="font-label text-label-lg text-light-inverse-on-surface/80 hover:text-on-masthead pb-1 shrink-0">Best Deals</a>
      </nav>
    </div>
  </header>
