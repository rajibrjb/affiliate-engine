<?php defined( 'ABSPATH' ) || exit; ?>
  <footer class="bg-masthead text-on-masthead py-section">
    <div class="mx-auto flex max-w-7xl flex-col gap-gutter-lg px-gutter-md md:flex-row md:items-center md:justify-between lg:px-page-margin">
      <div class="flex flex-col gap-gutter-xs max-w-md">
        <span class="font-headline text-headline-sm text-on-masthead">ReviewGeekHub</span>
        <p class="font-body text-body-sm text-light-inverse-on-surface/80">
          We read and summarize real owner reviews from Amazon, Reddit, YouTube, and REI. Merchant links are affiliate links, clearly disclosed on every post.
        </p>
      </div>
      <div class="flex flex-wrap items-center gap-gutter-lg">
        <a href="<?= esc_url( home_url( "/about/" ) ) ?>" class="font-label text-label-md text-light-inverse-on-surface/80 hover:text-on-masthead">About</a>
        <a href="<?= esc_url( home_url( '/affiliate-disclosure/' ) ) ?>" class="font-label text-label-md text-light-inverse-on-surface/80 hover:text-on-masthead">Affiliate Disclosure</a>
        <a href="<?= esc_url( home_url( '/privacy-policy/' ) ) ?>" class="font-label text-label-md text-light-inverse-on-surface/80 hover:text-on-masthead">Privacy Policy</a>
        <a href="<?= esc_url( home_url( '/terms-of-use/' ) ) ?>" class="font-label text-label-md text-light-inverse-on-surface/80 hover:text-on-masthead">Terms</a>
        <a href="<?= esc_url( home_url( '/contact/' ) ) ?>" class="font-label text-label-md text-light-inverse-on-surface/80 hover:text-on-masthead">Contact</a>
      </div>
    </div>
  </footer>
<?php wp_footer(); ?>
</body></html>