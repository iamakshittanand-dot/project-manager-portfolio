<?php
/**
 * Header Template
 *
 * Outputs <head>, font preloads, site navigation.
 *
 * @package AutomatLife
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <?php /* ── PERFORMANCE: DNS prefetch & preconnect ── */ ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <?php /* ── PERFORMANCE: Preload critical font (Inter) ── */ ?>
  <link rel="preload"
        href="https://fonts.gstatic.com/s/inter/v13/UcCO3FwrK3iLTeHuS_fvQtMwCp50KnMw2boKoduKmMEVuLyfAZ9hiJ-Ek-_EeA.woff2"
        as="font"
        type="font/woff2"
        crossorigin>

  <?php /* ── SEO Meta ── */ ?>
  <meta name="description" content="<?php echo esc_attr( get_bloginfo( 'description' ) ); ?>">
  <meta name="theme-color" content="#05050d">

  <?php /* ── Open Graph ── */ ?>
  <meta property="og:site_name" content="<?php bloginfo( 'name' ); ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?php echo esc_url( get_permalink() ); ?>">
  <meta property="og:title" content="<?php wp_title( '|', true, 'right' ); ?><?php bloginfo( 'name' ); ?>">
  <meta property="og:description" content="<?php echo esc_attr( get_bloginfo( 'description' ) ); ?>">
  <?php if ( has_post_thumbnail() ) : ?>
  <meta property="og:image" content="<?php echo esc_url( get_the_post_thumbnail_url( null, 'automatlife-hero' ) ); ?>">
  <?php endif; ?>

  <?php /* ── Twitter Card ── */ ?>
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:site" content="@automatlife">

  <?php /* ── Favicon / App Icons ── */ ?>
  <link rel="icon" type="image/svg+xml" href="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/favicon.svg">
  <link rel="apple-touch-icon" href="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/apple-touch-icon.png">

  <?php wp_head(); ?>

  <?php /* ── Inline critical CSS for above-the-fold (performance) ── */ ?>
  <style>
    /* Critical: prevent flash of unstyled content */
    html { background: #05050d; }
    #site-header { min-height: 72px; }
    .hero { min-height: 100vh; }
  </style>

  <?php /* ── Remove no-js class via inline script (tiny, non-blocking) ── */ ?>
  <script>document.documentElement.classList.remove('no-js');</script>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- =============================================
     SKIP TO CONTENT (Accessibility)
     ============================================= -->
<a class="sr-only" href="#main-content"><?php esc_html_e( 'Skip to content', 'automatlife' ); ?></a>

<!-- =============================================
     SITE HEADER / NAVIGATION
     ============================================= -->
<header id="site-header" role="banner" aria-label="<?php esc_attr_e( 'Site header', 'automatlife' ); ?>">
  <div class="container nav-inner">

    <!-- LOGO -->
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" aria-label="<?php esc_attr_e( 'AutomatLife — Home', 'automatlife' ); ?>" rel="home">
      <div class="site-logo__mark" aria-hidden="true">
        <!-- Inline SVG logo mark — replace with custom logo if needed -->
        <svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <path d="M10 2L3 6v8l7 4 7-4V6L10 2z" stroke="white" stroke-width="1.5" stroke-linejoin="round"/>
          <path d="M10 2v12M3 6l7 4 7-4" stroke="white" stroke-width="1.5" stroke-linejoin="round"/>
        </svg>
      </div>
      <span class="site-logo__text">
        Automat<span>Life</span>
      </span>
    </a>

    <!-- PRIMARY NAVIGATION -->
    <nav class="primary-nav" id="primary-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'automatlife' ); ?>">
      <?php
      if ( has_nav_menu( 'primary' ) ) :
        wp_nav_menu( array(
          'theme_location'  => 'primary',
          'menu_class'      => '',
          'container'       => false,
          'items_wrap'      => '%3$s',
          'walker'          => new AutomatLife_Nav_Walker(),
          'fallback_cb'     => false,
        ) );
      else :
        // Fallback hardcoded nav if no menu assigned
      ?>
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'automatlife' ); ?></a>

      <!-- Services Dropdown -->
      <div class="nav-dropdown">
        <button class="nav-dropdown__trigger" aria-haspopup="true" aria-expanded="false" aria-controls="services-menu">
          <?php esc_html_e( 'Services', 'automatlife' ); ?>
          <svg class="chevron" viewBox="0 0 10 6" fill="none" aria-hidden="true">
            <path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
          </svg>
        </button>
        <div class="nav-dropdown__menu" id="services-menu" role="menu">
          <a href="<?php echo esc_url( home_url( '/services/website-chatbot/' ) ); ?>" role="menuitem">
            <span class="dd-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
              </svg>
            </span>
            <span class="dd-text">
              <strong><?php esc_html_e( 'Website Chatbot', 'automatlife' ); ?></strong>
              <span><?php esc_html_e( 'AI-powered 24/7 support', 'automatlife' ); ?></span>
            </span>
          </a>
          <a href="<?php echo esc_url( home_url( '/services/business-automations/' ) ); ?>" role="menuitem">
            <span class="dd-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="16 3 21 3 21 8"/>
                <line x1="4" y1="20" x2="21" y2="3"/>
                <polyline points="21 16 21 21 16 21"/>
                <line x1="15" y1="15" x2="21" y2="21"/>
              </svg>
            </span>
            <span class="dd-text">
              <strong><?php esc_html_e( 'Business Automations', 'automatlife' ); ?></strong>
              <span><?php esc_html_e( 'Streamline your workflows', 'automatlife' ); ?></span>
            </span>
          </a>
          <a href="<?php echo esc_url( home_url( '/services/content-creator-zone/' ) ); ?>" role="menuitem">
            <span class="dd-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polygon points="23 7 16 12 23 17 23 7"/>
                <rect x="1" y="5" width="15" height="14" rx="2" ry="2"/>
              </svg>
            </span>
            <span class="dd-text">
              <strong><?php esc_html_e( 'Content Creator Zone', 'automatlife' ); ?></strong>
              <span><?php esc_html_e( 'AI reels & growth systems', 'automatlife' ); ?></span>
            </span>
          </a>
        </div>
      </div>

      <a href="<?php echo esc_url( home_url( '/testimonials/' ) ); ?>"><?php esc_html_e( 'Testimonials', 'automatlife' ); ?></a>
      <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'Blog', 'automatlife' ); ?></a>
      <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'automatlife' ); ?></a>
      <?php endif; ?>
    </nav>

    <!-- NAV ACTIONS (CTA Buttons) -->
    <div class="nav-actions">
      <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn--outline btn--sm">
        <?php esc_html_e( 'Book Demo', 'automatlife' ); ?>
      </a>
      <a href="<?php echo esc_url( home_url( '/get-started/' ) ); ?>" class="btn btn--primary btn--sm">
        <?php esc_html_e( 'Get Started', 'automatlife' ); ?>
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true">
          <path d="M3 7h8M7 3l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </a>
    </div>

    <!-- HAMBURGER TOGGLE (Mobile) -->
    <button class="nav-toggle" id="nav-toggle" aria-controls="mobile-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle mobile menu', 'automatlife' ); ?>">
      <span></span>
      <span></span>
      <span></span>
    </button>

  </div><!-- .nav-inner -->
</header><!-- #site-header -->

<!-- =============================================
     MOBILE NAVIGATION DRAWER
     ============================================= -->
<nav class="mobile-nav" id="mobile-nav" role="navigation" aria-label="<?php esc_attr_e( 'Mobile navigation', 'automatlife' ); ?>" aria-hidden="true">
  <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'automatlife' ); ?></a>

  <!-- Services sub-links in mobile -->
  <a href="<?php echo esc_url( home_url( '/services/website-chatbot/' ) ); ?>">
    &nbsp;&nbsp;↳ <?php esc_html_e( 'Website Chatbot', 'automatlife' ); ?>
  </a>
  <a href="<?php echo esc_url( home_url( '/services/business-automations/' ) ); ?>">
    &nbsp;&nbsp;↳ <?php esc_html_e( 'Business Automations', 'automatlife' ); ?>
  </a>
  <a href="<?php echo esc_url( home_url( '/services/content-creator-zone/' ) ); ?>">
    &nbsp;&nbsp;↳ <?php esc_html_e( 'Content Creator Zone', 'automatlife' ); ?>
  </a>

  <a href="<?php echo esc_url( home_url( '/testimonials/' ) ); ?>"><?php esc_html_e( 'Testimonials', 'automatlife' ); ?></a>
  <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'Blog', 'automatlife' ); ?></a>
  <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'automatlife' ); ?></a>

  <div class="mobile-cta">
    <a href="<?php echo esc_url( home_url( '/get-started/' ) ); ?>" class="btn btn--primary">
      <?php esc_html_e( 'Get Started Free', 'automatlife' ); ?>
    </a>
  </div>
</nav><!-- .mobile-nav -->

<!-- =============================================
     MAIN CONTENT BEGINS
     ============================================= -->
<main id="main-content" role="main" tabindex="-1">
